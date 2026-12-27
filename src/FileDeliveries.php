<?php

declare(strict_types=1);

namespace WordPlus\Realtime;

/**
 * The deliveries a webhook took, as empty files in a folder of this server, one a key, each kept for its seconds from when
 * it was made: the default, as the workers of PHP-FPM share no memory. Where several servers take the webhook, give it a
 * store they share (`webhook_deliveries`), such as Redis.
 */
final class FileDeliveries implements DeliveryStore
{
    private readonly string $folder;

    /** @param string|null $folder where the files go: a folder in the system's temporary folder by default */
    public function __construct(?string $folder = null)
    {
        // The folder of this copy of the package and of the user PHP runs as, so another app or user on the server never
        // shares it, nor finds it made by someone else.
        $owner = function_exists('posix_geteuid') ? (string) posix_geteuid() : '';
        $this->folder = rtrim($folder ?? sys_get_temp_dir().DIRECTORY_SEPARATOR.'wordplus-realtime-deliveries-'.substr(sha1(__DIR__."\0".$owner), 0, 16), '/\\');
    }

    public function add(string $key, int $seconds): bool
    {
        if (!is_dir($this->folder) && !@mkdir($this->folder, 0700, true) && !is_dir($this->folder)) {
            throw new \RuntimeException('wordplus-realtime: the folder for webhook deliveries cannot be made: '.$this->folder);
        }

        // About once in 50 calls, the files past their time go.
        if (1 === random_int(1, 50)) {
            $this->sweep($seconds);
        }

        $path = $this->folder.DIRECTORY_SEPARATOR.sha1($key);

        if ($this->create($path)) {
            return true;
        }

        $at = @filemtime($path);

        if (false !== $at && $at + $seconds > time()) {
            return false;
        }

        // Past its time it counts as gone, and is taken again.
        @unlink($path);

        return $this->create($path);
    }

    /** Makes the file, at once or not at all: true when this call made it, false when it was there. */
    private function create(string $path): bool
    {
        $handle = @fopen($path, 'x');

        if (false !== $handle) {
            fclose($handle);

            return true;
        }

        clearstatcache(true, $path);

        if (is_file($path)) {
            return false;
        }

        throw new \RuntimeException('wordplus-realtime: a webhook delivery cannot be kept in '.$this->folder);
    }

    /** Removes the files made more than `$seconds` ago, and only files this store names: 40 hex characters. */
    private function sweep(int $seconds): void
    {
        foreach (@scandir($this->folder) ?: [] as $name) {
            if (40 !== strlen($name) || !ctype_xdigit($name)) {
                continue;
            }

            $at = @filemtime($this->folder.DIRECTORY_SEPARATOR.$name);

            if (false !== $at && $at + $seconds <= time()) {
                @unlink($this->folder.DIRECTORY_SEPARATOR.$name);
            }
        }
    }
}
