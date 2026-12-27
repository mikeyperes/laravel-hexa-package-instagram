# laravel-hexa-package-instagram

Works with Instagram through a browser that is signed in on the server, or through public pages without an account: reads profiles, posts, stories and lists, and carries out approved actions. Meta's official connection belongs to `laravel-hexa-package-facebook`; this package only uses it to publish.

## Identity

- Kind: Laravel package, a connector to an outside service
- Version: `1.25.14`
- Composer name: `hexawebsystems/laravel-hexa-package-instagram`
- PHP namespace: `hexa_package_instagram`
- Package slug: `instagram`
- Installed on: https://code.hexawebsystems.com

## Required packages and tools

- PHP `^8.2`.
- `hexawebsystems/laravel-hexa-core` `^11.5.31`: saved keys and settings, page layout, sidebar, permissions and the guarded web client.
- `hexawebsystems/laravel-hexa-package-browser-worker` `^1.13`: the browsers.
- `hexawebsystems/laravel-hexa-package-browser-console` `^1.9`: whether a browser is ready, and signing in by hand.
- `hexawebsystems/laravel-hexa-package-social-automation`: acting like a person through the extension.
- `hexawebsystems/laravel-hexa-package-human-behavior`: limits.
- `hexawebsystems/laravel-hexa-package-facebook`: the official connection.
- Optional: `hexawebsystems/laravel-hexa-package-anthropic` (judging accounts) and `hexawebsystems/laravel-hexa-package-nordvpn` (the browser's route).

The exact versions are in `composer.json`.

## Features

### Actions

Every read and action goes through one runner. It checks the browser, the limits and, for anything that changes Instagram, a stored approval for exactly that action; then it keeps the result. `efficient` reads in the background; `human` clicks through the page. The same work is not repeated within a campaign. Files: `src/Actions/ActionRunner.php`, `src/Transport`.

### Reading

Profiles, newest posts, one post with every slide, current stories, Highlights, tagged accounts, following, followers and messages. A public reader without an account can read posts and has no read limit. When Instagram refuses, the answer says so and is never shown as "nothing there". File: `src/Services/InstagramScraperService.php`.

### Publishing

Through Meta's official connection with `instagram:publish`. The older way from a signed-in browser remains for other packages. A caller's own key stops the same item from being published twice. File: `src/Services/InstagramPublisherService.php`.

### Finding accounts

Looks at who an account follows, or whom its stories name, reads each one and has an AI answer yes-or-no questions about it. File: `src/Services/InstagramFollowAuditService.php`.

### Website profiles

Links a website to its Instagram account and browser and keeps the website's list of places and hosts. Folder: `src/Domains/Profiles`.

### Read-only browsers

A browser on the read-only list is refused everything that changes Instagram.

### Website profiles in detail

Each website profile includes its own saved Instagram scanner list, current account count and exact list/scanner URLs. The source owner supplies this mapping, with no copied membership list.

- Dashboard: `/instagram/profiles`, with a selected profile at `?id=<id>`.
- A profile stores its own name, website source/key, notes, last successful catalog and refresh error in `instagram_profiles`.
- Website facts remain with the website owner. The Instagram package does not import JPN models or duplicate city settings.
- Each source implements `InstagramProfileSiteSource` and is tagged `instagram.profile-sources`. JPN registers its city adapter.
- Locations are the website's saved area/location registry. Hosts include the public author page, public website, Instagram handle and location when available.
- Refreshes read the complete website registry, including all host pages. Failure preserves the previous successful snapshot and its timestamp; empty successful lists remain explicitly empty.
- A website URL change hides the previous site's snapshot until a successful refresh.
- Browser assignments come from the website record and link through the trusted session registry. Profile names and desktop names are independent.
- Login and proxy/VPN providers remain owned by Browser Console and the shared transport packages. No provider-specific credentials or Decodo integration are added.
- Creating a profile saves a missing account binding, preserves the active account, and refuses a desktop already bound to a different Instagram username.
- This dashboard never follows an account, posts, launches a desktop, verifies a login or changes a network route.

#### Commands

```bash
php artisan instagram:profile-save <profile-name> <website-source> <website-record-key> [--notes="..."]
php artisan instagram:profiles [--profile=<profile-name>]
php artisan instagram:profiles [--profile=<profile-name>] --refresh
```

The default listing is read-only and emits safe JSON including saved catalogs. `--refresh` reads the website and replaces its successful snapshot.

### Reading methods for other packages

`InstagramScraperService::profileFeeds($profile, $usernames, $limit)` reads several accounts'
recent posts in one browser session: it opens the first account's profile once, then asks
Instagram's own web data query (`PolarisProfilePostsQuery`) for each account, about 1 second each
with a short random gap. The query id and request tokens are read from Instagram's page on every
run, so they follow Instagram's releases, and the login never leaves the browser. Each post comes
back in `postScan()`'s shape (full-size images of every photo, caption, date, video flag, pinned
flag). An account that can't be read is marked unsuccessful so callers fall back to `profileScan()`.
Each account also returns its numeric `user_id`.

`storyFeeds($profile, [user_id => username, ...])` reads the current stories of up to 20 accounts
per request: each story's own link (`/stories/<user>/<id>/`), full-size image or video, posting and
expiry times, and the accounts, links and hashtags on it. Stories expire after 24 hours and their
media links sooner, so download what you keep right away.

A story that shares a post carries `reshared_post` (`pk`, `code`, `url`, `owner`, `owner_id`); when the share
sticker does not name the owner it is looked up from the post, slowly, up to
`instagram.story_reshare_owner_lookups` (10) posts per call, or per call's `owner_lookups` option.

`followingFeed($profile, $username, $max)` lists the accounts one account follows (username, name,
id, private/verified), 50 per page.

## How it is used

Commands. `--profile=` names the browser; most take `--json`:

- Read: `instagram:profile`, `instagram:posts`, `instagram:post`, `instagram:stories`, `instagram:tagged-accounts`, `instagram:network <following|followers> <account>`, `instagram:highlight show`, `instagram:dm <inbox|read>`.
- Change, each with `--approval=<receipt>` or `--dry-run`: `instagram:act <follow|unfollow|like>`, `instagram:highlight <add|remove|create>`, `instagram:dm send`, `instagram:publish <story|post> <image> --account=`.
- `instagram:approval --file=<file>`: stores an approval and gives its receipt.
- `instagram:run <action>`: any registered action. `instagram:actions [--results]`: the actions, or saved results.
- `instagram:publications`, `instagram:edit`, `instagram:unpublish`: what was published from a browser.
- `instagram:follow-audit <account>`: finds accounts. `instagram:extract-usernames <file>`: names in a pasted text.
- `instagram:profiles [--refresh]` and `instagram:profile-save`: website profiles. `instagram:list-add`: adds an account to a saved list.

Pages, behind Hexa Core's sign-in and role checks; the permissions are `instagram.*` and `settings.instagram*`:

- `GET /instagram` (`instagram.index`), `/instagram/accounts` (`instagram.accounts`), `/instagram/profiles` (`instagram.profiles.index`) and `/instagram/raw` (`instagram.raw`), with their buttons.
- `GET /settings/instagram` (`settings.instagram`), with its tests.

### Setting up a website profile

1. Open **Profiles** to create a named workspace linked to a registered website.
2. The website owner supplies its current Instagram username, browser desktop, region and timezone.
3. Click **Refresh from website** to save the complete current location and host lists.
4. Open the exact desktop in **Browser Console** to manage Instagram login and its network connection.
5. **Accounts**, **Settings** and **Raw Workspace** retain the existing account and diagnostic tools.

### Reading one account

Any caller reads one account through one explicit logged-in browser profile; the caller owns what the results mean.

```bash
php artisan instagram:posts <account> --profile=<profile> [--limit=5] [--allow-public-fallback] [--json]
php artisan instagram:stories <account> --profile=<profile> [--owner-lookups=10] [--json]
php artisan instagram:post <link or id> (--profile=<profile> | --logged-out) [--comments=20] [--json]
```

- `instagram:post` → `{success, message, mode (logged_in|logged_out), profile, post: {code, pk, url, owner, owner_name,
  taken_at, caption, location, like_count, comment_count, slides: [{index, is_video, image_url, video_url}], comments:
  [{owner, text, created_at, likes}], comments_complete}, errors}` through `readPost()`. Logged in, it passes the same
  read gate and reads Instagram's media and comment data (up to `--comments`, 0-50). `--logged-out` reads the post's
  public embed through `instagram.public_reader_profile` (or `--profile`); the embed carries few or no comments, so
  `comments_complete` is false.

- Both first pass `InstagramConnectionService::readGate($profile)` and stop with its exact reason when the profile is
  paused (`browser_worker_paused_profiles`), its Browser Console runtime needs activation, Instagram is not logged in,
  or it has no protected route (direct connection). Nothing is launched, activated or logged in by them.
- `instagram:posts` → `{success, message, account, profile, posts_source (logged_in|public_embed), posts: [{url,
  shortcode, taken_at, caption, image_urls, video ({url, cover_url}|null), mentions, tagged, coauthors}], errors}`
  through `profileFeeds()`. Only with `--allow-public-fallback`, a failed logged-in read of the account falls back to
  its public profile embed through `instagram.public_reader_profile` (`instagram-public`).
- `instagram:stories` → `{success, message, account, profile, stories: [{id, url, taken_at, image_url, video_url,
  reshared_post ({url, code, owner, owner_id}|null), mentions, tagged, links}], errors}` through `accountProfiles()`
  (account id) and `storyFeeds()`. No fallback.
- Reads are paced with a random pause in `instagram.account_reads` (4-9 s) between the reads of one account.
  Service methods: `InstagramScraperService::accountPosts()` and `accountStories()`.

## Settings

The browser accounts and default names are Hexa Core settings, changed on the accounts and settings pages. The optional key for Meta's post preview is saved encrypted there.

In `config/instagram.php`:

- `INSTAGRAM_ENABLED`: default `true`.
- `INSTAGRAM_READ_ONLY_PROFILES`: browsers that may only read.
- `INSTAGRAM_PUBLIC_READER_PROFILE`: the browser without an account. Default `instagram-public`.
- `INSTAGRAM_HTTP_ROUTE_PROFILE` and `INSTAGRAM_HTTP_REQUIRE_ROUTE`: sends the server's own requests through a browser's route, and refuses them without one.
- `INSTAGRAM_FOLLOW_AUDIT_ANSWER_BY`: `chat` (default) or `api`, who answers the questions about accounts.
- `account_reads` and `publishing`: pauses, picture sizes and the longest caption.

## Stored data

- `instagram_action_results`: the result of every action.
- `instagram_publications`: what was published from a browser.
- `instagram_profiles`: website profiles with their last saved places and hosts.

## Extension points

- `hexa_package_instagram\Domains\Profiles\Contracts\InstagramProfileSiteSource`, tagged `instagram.profile-sources`: a website's own package supplies its records.
- `hexa_package_instagram\Actions\Contracts\InstagramAction`: the contract of an action.

## What it calls

`www.instagram.com` through the browser, Meta's post preview, and the packages above.

## Code layout

- `src/Actions`: the actions and their runner. `src/Transport`: the three ways to carry them out.
- `src/Services`: reading, publishing, connection and finding accounts. `src/Domains`: accounts, settings, profiles and the test page.
- `src/Console`, `src/Models`, `src/Support`, `src/Providers`, `resources/views`, `routes`, `config`, `database/migrations`, `tests`.

## Tests

Actions, limits and approvals, sessions, reading, publishing, discovery and settings. Run in the app's root: `php scripts/test-packages.php --package=laravel-hexa-package-instagram`
