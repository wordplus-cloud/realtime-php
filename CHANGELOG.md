# Changelog

## 1.2.1 - 2026-12-27

Every name that worked in 1.2.0 still works.

### Look at your live streams

- **Set `quality` if your hosts shouldn't choose a larger picture.** Since 1.2.0 the studio lets a host choose up to
  Ultra HD, and those release notes didn't say what it costs. A viewer of a picture above Full HD with Standard detail
  counts for more than one, up to five, toward the viewers your plan includes and in credits. Give `streamToken()`
  or your rule a `quality` of `720p`, `1080p` or `1440p` to set the most a host may choose. A host who chooses nothing
  streams as before, in Full HD with Standard detail, where a viewer counts for one.

  | The host streams in | A viewer counts |
  |---|---|
  | HD, Standard detail | 0.5 |
  | HD, High detail, or Full HD, Standard detail | 1 |
  | Full HD, High detail, or 1440p, Standard detail | 1.67 |
  | 1440p, High detail | 2.5 |
  | Ultra HD, Standard detail | 3.33 |
  | Ultra HD, High detail | 5 |

### Fixed

- **Adding a person to a call** turned off the camera and the microphone of both people in it, as the call went on as a
  group call. They stay as they were.
- The docs said that a host sends up to 1080p at most.

## 1.2.0 - 2026-12-27

Every name that worked in 1.1.0 still works.

### Security

- **A webhook delivery is taken once.** A signed delivery was taken again, whole, for as long as its time was within the
  5 minutes either side, so anyone who caught one could send its events to your handlers again. Each delivery is now known
  by its signature, kept for 10 minutes, and a copy is answered `401` (`replayed_signature`). WordPlus Cloud signs each try
  anew, so a delivery tried again after a `500` is taken. The deliveries are kept in a folder of the server by default
  (`FileDeliveries`), or in the store given as `webhook_deliveries` (a `DeliveryStore`), one every server shares where
  several of them take the webhook. In Laravel they go in the default cache store, or the one
  `WORDPLUS_REALTIME_WEBHOOK_DELIVERIES` names (`Laravel\CacheDeliveries`). A store that fails is answered `500`
  (`store_failed`), so the delivery comes again.

### New

- **Fewer requests.** `batch()` sends its events in as few requests as WordPlus Cloud takes, 100 parts to a request, not
  one an event, each event still given its own ids, and an event it would refuse throws before anything is sent.
  `histories( [ $room => [ 'after' => …, 'limit' => … ] ] )` reads the history of many rooms in one request, 100 rooms to
  a request, and asks a realtime server from before it room by room.
- **Occupancy.** A room's `occupancy` says when your webhook hears `room.occupied` and `room.vacated`: at once (the
  default, as before), never (`false`), or a number of seconds, up to 60, the vacated waits for the room to fill again,
  neither said for a page that comes back within them, as a reload or the next page of your app does. A Laravel channel
  takes it as its third argument.
- **`user( $id )->refresh()`** tells WordPlus Cloud now what the next identity of the user would carry, their entry in your
  directory and whether they hide, so their open pages follow at once rather than when their identity is renewed, up to 6
  hours later. Call it when a user renames, changes their picture or turns "Hide my status" on or off. A realtime server
  from before it answers `http_404`.
- **Browser files.** The browser files are those of `@wordplus/realtime` 1.3.0: calls that hold on a weak or changing
  connection, with the picture and the microphone back by themselves once it is clear.

## 1.1.0 - 2026-11-18

Every name that worked in 1.0.2 still works.

### New

- **Group calls moderated as in Better Messages.** The calls route takes a host's Ban (for the minutes given, or until
  the call ends), Mute and Allow Microphone held until the call ends, the rules (Mute Everyone, Lock, Broadcast Mode),
  Ask to turn on a camera or microphone and End for Everyone, and everyone's raised hand (`['hand' => …]`). Make
  Listener and its promotion from the call screen now hold until the call ends, while a mute stays once. Every group
  call token carries `acts` and a `member` proof, and the room answer `acts`, so the screen offers only what both this
  package and WordPlus Cloud take. On a call: `ban()`, `unban()`, `bans()`, `unmute()`, `rules()`, `hand()`,
  `lowerHands()` and `ask()`, `mute( …, [ 'hold' => true ] )` and `permit( …, [ 'hold' => true ] )` (no hold by
  default, as before), each taking `'by'`. The `call.moderated` webhook tells your server of each act.
- **You decide who may call.** `callToken()`, `groupCallToken()` and `streamToken()` make the token for a route of your
  own that decides who may call, join or watch. Also `toEveryone()`, `room( $name )->removeEveryone()`,
  `->recheck( $user )` and `->recheckEveryone()`.
- **Spotlight.** A host puts people in the spotlight for everyone through the calls route (up to four; a fifth is refused
  as `spotlight_full`), and takes everyone out by naming nobody. Also on a call: `letSpeak()`, `makeListener()`,
  `spotlightOn()`, `spotlightOff()` and `mute( $user )`.
- **Rooms of two people.** `calls( 'support:{pair}' )` and `room( 'chat:{pair}' )` let in the two people the name holds and
  nobody else, with no rule to write. `room( 'chat:7' )` with only a name is that one room, with `emit()` and `remove()`.
- **The same words as the other packages.** `app` is the name of the app's key (`site` still works), `new Realtime( [ 'app' => ... ] )`
  and `$realtime->app()`. `history` takes `[ 'last' => 50, 'seconds' => 120 ]` (`days` still works). `user( $id )->emit()` as
  a room has it, `except` among any emit's options, and a stream's `remove()`.
- **Bytes in events.** `new Binary( $bytes )` anywhere in an event's data sends bytes, sealed with the rest; a page gets a
  `Uint8Array`.
- **A command.** `vendor/bin/wordplus-realtime init` writes the keys into `.env` with a local key made for the app, changing
  nothing already there, and `check [address]` says whether the keys and routes work and what to fix.
- **Laravel.** The config file sets `rooms_worker`, `headers`, `token_ttl` and `call_token_ttl`, and `hasKeysUsing()` says
  who may have keys. The facade names every method an app calls (`streams()`, `head()`, `mayJoin()` and more), so editors
  know them.
- **Browser files.** The browser files are the newest of `@wordplus/realtime`, with the call screens, effects and streams of its 1.2.0:
  the group call screen offers the moderation above, and `noiseDefault: 'auto'` in the page's call screen settings turns
  AI Noise Removal on for people who never chose (`'off'` stays the default).
- A name no rule owns is said once in the log, with what to declare.

### Changed

- Call and stream tokens say when they were signed to the millisecond (`ms`, beside `iat`), as room tokens do, so someone removed from a call and let back in within the same second gets in once the cloud reads it.
- The directory hash follows the day, so an app whose users keep reconnecting no longer keeps an entry sealed weeks ago.
- A room's `history` takes any number, rounded down: `20.0`, which a config file may hand over, no longer keeps no history.

### Fixed

- A name, user or call id with a newline at its end was accepted (`order:42\n` reached the rule as `42`); it is now refused,
  as the other servers refuse it.
