# Instagram package bug log

## IG-2026-11-07-02 - Public accounts were saved as private and never checked again (high)

- Patched 2026-11-07 in 1.25.12.
- Symptom: during @rabbiteller discovery, 107 of 304 accounts were marked private, including public ones such as @jewessmag; private accounts are skipped on later runs, so they were never checked.
- Cause: 1.25.10 treated Instagram's "profile may be broken or removed" page as a private account. Instagram also shows that page to a logged-out reader that reads too fast, which started once the reader's waits were removed.
- Patch: only an account Instagram reports as private is private; the "broken or removed" page stays unreadable, so the account is retried.
- Guard: `CRITICAL - see BUGLOG.md IG-2026-11-07-02` in `InstagramFollowAuditService`.

## IG-2026-11-06-04 - Most logged-out photo-post reads came back "without its media" (critical)

- Patched 2026-11-06 in 1.25.9.
- Symptom: in six hours of @rabbiteller discovery, 593 of 942 photo-post reads (63%) failed with "Instagram returned the post embed without its media", while reels failed 2 of 652; 86 of 142 accounts in one pass stayed unreadable.
- Cause: `publicPostSlidesJs()` read only the embed's contextJSON, which Instagram now omits for most photo posts; the rendered photo (`img.EmbeddedMediaImage`) and caption were never read.
- Patch: when contextJSON has no media, read the largest photo, caption and owner from the embed HTML (post date comes from the profile feed, JPN-2026-11-02-02).
- Guard: `CRITICAL - see BUGLOG.md IG-2026-11-06-04` in `publicPostSlidesJs()`.

## IG-2026-11-06-03 - The logged-out reader waited like a logged-in person between every read (high)

- Patched 2026-11-06 in 1.25.8.
- Symptom: @rabbiteller discovery read about 8 accounts an hour; every post read waited the human between-task gap meant for logged-in accounts.
- Cause: `ActionRunner` applied `between_tasks_seconds` to every session.
- Patch: the wait is skipped for `instagram.unlimited_sessions`; JPN's reader pauses 2-5 minutes every 15-25 accounts instead.
- Guard: `CRITICAL - see BUGLOG.md IG-2026-11-06-03` in `ActionRunner::run()`.

## IG-2026-11-06-02 - The logged-out reader was held to an account read limit (high)

- Patched 2026-11-06 in 1.25.7.
- Symptom: @rabbiteller discovery stopped repeatedly on "limit_exhausted" (retrieve_post) although `instagram-public` is not logged in to any account.
- Cause: `ActionRunner` applied the per-account human-behavior limits to every session, including the logged-out reader.
- Patch: the limiter is skipped for `instagram.public_reader_profile`; logged-in sessions keep their limits.
- Guard: `CRITICAL - see BUGLOG.md IG-2026-11-06-02` in `ActionRunner::run()`.

## IG-2026-11-06-01 - Changing the reader's IP did not give it a new read budget (high)

- Patched 2026-11-06 in 1.25.6.
- Symptom: @rabbiteller discovery left 44 of 68 accounts unread with "limit_exhausted ... wait_seconds 11244" although the reader had already moved to a fresh NordVPN machine.
- Cause: `SessionActor` counted every read against the session name only; the logged-out reader has no Instagram account, so the limit belongs to the exit IP it reads from.
- Patch: for `instagram.public_reader_profile` the limit key adds the pinned NordVPN machine; other sessions are unchanged.
- Guard: `CRITICAL - see BUGLOG.md IG-2026-11-06-01` in `SessionActor::actorKey()`.

## IG-2026-11-04-01 - A partly refused account discarded the posts that were read (high)

- Patched 2026-11-04 in 1.25.5.
- Symptom: @rabbiteller discovery marked accounts such as @standwithus and @dodgers "Instagram engine read was inconclusive" although most of their posts were read; only one post embed came back without media.
- Cause: `InstagramFollowAuditService::screen()` treated any unsuccessful feed as unreadable and ignored its `partial` posts.
- Patch: partial posts are judged; a match flags the account, any other verdict (including no recent posts) stays unreadable so the next run retries it.
- Guard: `CRITICAL - see BUGLOG.md IG-2026-11-04-01` in `screen()`; `InstagramFollowAuditPartialTest`.

## IG-2026-10-04-01 — Public reads ignored the caller deadline and overstated route evidence (high)

- **Symptom:** fetches/retry pauses continued beyond the JPN caller budget; uncertain-profile messages claimed a second NordVPN server without observed route proof. Carousel extraction always reported one complete media item.
- **Impact:** unbounded recovery and misleading source/coverage reporting.
- **Root cause:** browser JS had only per-fetch timeouts and descriptive settlement messages; first-image extraction erased carousel uncertainty.
- **Patch:** optional caller deadline bounds transport, fetches and every pause/retry. Return explicit deadline exhaustion without inventing a refusal. Uncertain accounts remain unread, with no second-server claim. Preserve carousel/incomplete-media flags through the existing feed normalizer; all-slide reading stays with its existing owner.
- **Guard:** CRITICAL marker in ReadsPublicInstagramFeeds. Fresh-tab Instagram navigation, public-only reads, normal pacing, six-post JPN bounds and immediate Browser Worker 409 distinction remain.

## IG-2026-09-30-02 — A reshared post's owner was missing or wrong, so story discovery never counted it

- **Symptom:** `storyFeeds()` returned `reshared_post` with only `pk` and `code`; the single-item reader filled its
  `owner` with the share sticker's `product_type` (for example `feed`) when the sticker named no user.
- **Impact:** story-based discovery (`storyCandidates()`) counted only mentions, tags and co-authors although its
  docstring promised reshares, so accounts whose posts were reshared were never proposed; callers could read a
  product type as a username.
- **Root cause:** the story JS never read the shared post's owner, and the normalizer fell back to `product_type`.
- **Fix:** 1.15.0: `reshared_post` is `{pk, code, url, owner, owner_id}`; a missing owner is looked up through the
  post's media info (paced, at most `instagram.story_reshare_owner_lookups` per call); the normalizer never uses
  `product_type`; `storyCandidates()` counts reshare owners.
- **Guard:** `CRITICAL — see BUGLOG.md IG-2026-09-30-02` in `ReadsInstagramAccounts` and `InstagramFollowAuditService`.

## IG-2026-09-30-01 — A Browser Worker failure was reported as Instagram refusing the reader

- **Symptom:** `publicProfileFeeds()` and the slide reader returned `blocked: true` with the detail
  "Browser profile ownership conflict." when the Browser Worker refused the run (HTTP 409).
- **Impact:** callers took it for an Instagram refusal: the JPN reader changed NordVPN servers and waited 10, 20
  and 30 minutes in a loop, and the Worker's real reason (runtime not activated) was dropped.
- **Root cause:** any run that returned no page data was treated as "Instagram's page did not load", and only the
  Worker's summary message was kept.
- **Fix:** a Worker 409 is `browser_failed: true`, `blocked: false`, with the Worker's own `detail`.
- **Guard:** `CRITICAL — see BUGLOG.md IG-2026-09-30-01` in `ReadsPublicInstagramFeeds`.

## IG-2026-09-24-01 — Every story after the first failed once the account had a live story

- **Audit:** JPN story run to the city account (#2067 and #2124 after #2109 posted).
- **Symptom:** `choose_image` timed out waiting for a file chooser; nothing was posted.
- **Impact:** Only one story per 24 hours could be posted to an account.
- **Root cause:** With a story live, the "Your story" tray item opens the viewer and the story camera input sits in the header, 9 levels from the "Your story" text; the input finder looked only 4 levels up and returned missing.
- **Patch:** When no input is near "Your story", use the header's story-creator input (the file input accepting PNG/AVIF), which opens Instagram's "Add to your story" editor with or without a live story (verified on the live page; the JPEG-only header input does not open it).
- **Guard:** `storyInputJs()` marked CRITICAL.

## IG-2026-09-23-02 — Posts with long ids were never collected from profile pages

- **Symptom:** @solfli always showed 0 posts found, although its profile shows posts.
- **Impact:** Every post whose link carries Instagram's long post id (posts from private accounts carry the short id plus a suffix) was silently dropped by profile scans and refused by post scans.
- **Root cause:** The profile link reader and `normalizePostUrl()` accepted post ids of 5–20 characters; long ids are 39.
- **Patch:** Post ids of 5–64 characters are accepted. The new `profileFeeds()` reader returns the canonical short id (the post's numeric id in base 64) for such posts.
- **Guard:** `test_profile_feeds_read_a_batch_into_post_scan_shape` (long id → `CB1vrXrJdZR`).

## IG-2026-09-23-01 — Schemeless profile URL was rejected as a username

- **Symptom:** `jpn:add-instagram-account "instagram.com/cluballenby/"` failed with "Enter one valid Instagram username."
- **Impact:** Profile links copied without `https://`, or with a shared-link `?igsh=` query, could not be added to any saved list.
- **Root cause:** `normalizeUsername()` removed the Instagram host only when the URL began with `http://` or `https://`, and it kept query strings.
- **Patch:** The optional scheme, `www.` and `m.` host prefixes, and any query or fragment are removed before the username is validated.
- **Guard:** `test_username_normalization_accepts_schemeless_and_shared_profile_urls`.

## IG-2026-09-17-01 — Connection ownership was duplicated and account identity was optional

- **Symptom:** Instagram login, verification-code entry, screenshots, clicks, logout, proxy diagnostics, and session checks were implemented again inside this package.
- **Impact:** Browser Console and Instagram could disagree about login and route state, while callers could use a valid session for the wrong account.
- **Root cause:** The package inferred connection state with page automation instead of consuming Browser Worker's exact-profile readiness evidence.
- **Patch:** Replace the duplicate controls with one explicit-profile connection service that requires runtime, authentication, account, and actual transport evidence. Human login stays in Browser Console.
- **Guard:** Connection tests cover correct account evidence, a valid session bound to a different expected account, missing account evidence, and actual route reporting.

## IG-2026-09-17-02 — Account bindings could lose concurrent updates

- **Symptom:** Multiple account changes rewrote one JSON setting without serialization.
- **Impact:** Concurrent saves could discard another saved account.
- **Root cause:** Read-modify-write mutations had no lock.
- **Patch:** Serialize account mutations with one bounded application lock.
- **Guard:** Repository tests retain multiple accounts and active-profile changes.

## IG-2026-09-17-03 — Workspaces advertised connection controls that no longer existed

- **Symptom:** The overview and raw workspace still displayed saved-password login, verification-code recovery, screenshots, and a second integrity endpoint after those controls were removed.
- **Impact:** Operators were directed to dead workflows and the overview parsed the new connection response with the old schema.
- **Root cause:** The account page was rebuilt without updating the two diagnostic surfaces.
- **Patch:** Both workspaces now consume the single status endpoint and send human login and route changes to Browser Console.
- **Guard:** View and route tests reject saved-password UI and the duplicate integrity route.

## IG-2026-09-17-04 — Empty default profile caused recursive normalization

- **Symptom:** Resolving the Instagram profile could recurse indefinitely when the configured default profile was empty or normalized to an empty string.
- **Impact:** A malformed or blank deployment setting could prevent every Instagram connection and scan request from resolving a profile.
- **Root cause:** `defaultProfile()` called `normalizeProfile()`, whose empty-value fallback called `defaultProfile()` again.
- **Patch:** Normalize the configured default directly and fall back to `instagram-main` without re-entering the public normalizer.
- **Guard:** Repository tests cover an empty configured default through both normalization and profile resolution.

## IG-2026-11-01-01 - Legacy account writes bypassed shared action limits (high)

- Symptom: background follow, publication and Highlight paths could act without Human Behavior accounting or a bound action receipt.
- Impact: an account could exceed the shared action policy.
- Cause: direct Browser Worker write methods predated the action runner.
- Patch: remove the unrestricted follow command/method, refuse legacy background publication and Highlight writes, and route supported writes through receipt-gated human or official API actions.
- Guard: the action runner validates mode and receipt; the legacy write methods return before dispatch.

## IG-2026-11-01-02 - Preserve failed human evidence across result shaping

- Found: the action lifecycle matrix showed read_account_posts failure diagnostics were discarded when its evidence was reduced to a posts list.
- Fixed: apply profile/posts shapes and selected-part filtering to successful outcomes only; keep structured errors and page state intact for every failed action. Normalize shared profile/network fields on successful human reads.
- Proof: final Instagram Feature suite 71 tests, 541 assertions passed. No live write or held post campaign was run.

## IG-2026-11-02-01 - Undated posts falsely established inactivity (high)

- Symptom: successful public post reads with empty publication dates were reported as inactive.
- Impact: local event sources could be incorrectly screened out without evidence of their latest activity.
- Cause: the recent-post filter treated absent dates as old dates and its empty result unconditionally selected inactive.
- Patch: when no dated post establishes recency and any otherwise usable post is undated, report unreadable with the retained post evidence and a precise missing-date reason.
- Guard: CRITICAL marker before the inactivity decision in InstagramFollowAuditService; known older dates keep their existing behavior.

- Date recovery: account-post action evidence now retains each observed profile-feed publication date. A public embed can omit that field; consumers can use the date from the same post without another network read.
