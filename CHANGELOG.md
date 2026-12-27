# Changelog

## 1.26.0 - 2026-12-27
- Added: `InstagramHosts` names the hosts of Instagram's pictures and pages. The page read, the picture of an imported post and the story download pass them to Browser Worker. Nothing is refused by them yet; what is downloaded and answered stays the same.

## 1.25.14 - 2026-12-26
- Changed: Hexa Core is declared as required.
- Changed: Every package it needs now names a minimum version: browser-worker, browser-console, human-behavior, social-automation, facebook.
- Changed: Declared as optional: anthropic, nordvpn.
- Added: `OWNS.md` lists what only this package may contain.

## 1.25.13 - 2026-11-28
- Changed: Route Instagram oEmbed and remote image reads through Hexa Core's guarded HTTP client.

## 1.25.12 - 2026-11-07
- Fixed: Instagram's "broken or removed" page no longer marks an account private; it stays unreadable and is retried, because Instagram also shows it to a reader that reads too fast (IG-2026-11-07-02).

## 1.25.11 - 2026-11-07
- Changed: The account check takes up to 2,000 accounts per run (was capped at 300), so a long following list is checked in one run.

## 1.25.10 - 2026-11-07
- Changed: An account that shows the logged-out reader only Instagram's "profile may be broken or removed" page, even on a new IP, is reported private (private or removed account) instead of unreadable (IG-2026-11-07-01).

## 1.25.9 - 2026-11-06
- Changed: The logged-out post reader reads a photo post's photo and caption from the embed page itself when Instagram leaves out the post data (IG-2026-11-06-04).

## 1.25.8 - 2026-11-06
- Changed: The logged-out public reader skips the human-behavior wait between actions; JPN's reader paces it (IG-2026-11-06-03).

## 1.25.7 - 2026-11-06
- Changed: The logged-out public reader has no read limit; only logged-in sessions are limited (IG-2026-11-06-02).

## 1.25.6 - 2026-11-06
- Changed: The logged-out public reader counts its read limits per exit IP, so a new NordVPN machine starts its own budget (IG-2026-11-06-01).

## 1.25.5 - 2026-11-04
- Changed: Account audits judge the posts read from a partly refused account: a pass flags it, anything else stays unreadable so it is tried again (IG-2026-11-04-01).

## 1.25.4 - 2026-11-02
- Changed: Retain observed publication dates in account-post action evidence so consumers can recover dates omitted by public post embeds.

## 1.25.3 - 2026-11-02
- Changed: Keep account discovery inconclusive when undated usable posts prevent proof of recent activity (IG-2026-11-02-01).

## 1.25.2 - 2026-11-01
- Changed: Final Feature suite: 71 tests, 541 assertions, zero errors.
- Changed: Exercise every efficient read and every human recipe for counting, repeat safety, skip or list inputs, shared stops and highlight minimum gaps.
- Changed: Preserve failure diagnostics for every human action before successful-output shaping or only-part filtering.

## 1.25.1 - 2026-11-01
- Added: Add table-driven human task lifecycle fixtures for counting, duplicate reports, stop diagnostics and highlight minimum-gap refusal.
- Changed: The new isolated settings schema includes the settings model type field.

## 1.25.0 - 2026-11-01
- Changed: Read explicitly selected source-account highlight items through the shared efficient action; keep that account in human navigation.

## 1.24.2 - 2026-11-01
- Changed: Require distinct stable keys per target for publication lists; support per-target captions without bypassing receipt binding.

## 1.24.1 - 2026-11-01
- Fixed: Correct optional JSON defaults in the generic action command; add single/list command coverage.
- Changed: Complete Instagram Feature suite: 41 tests, 290 assertions, no errors.

## 1.24.0 - 2026-11-01
- Changed: Complete the task-action entry point for single/list targets and optional synchronous readback. Wrap the existing Facebook official publisher with the same receipt and shared-limit runner. Import only toolbox-verified approval envelopes; reject legacy background publication.

## 1.23.0 - 2026-11-01
- Added: Add read-only inbox/thread transport in efficient and human modes, and receipt-gated human sends in existing exact threads.

## 1.22.0 - 2026-11-01
- Added: Add shared story reads and cached CDN downloads with source identity; add human-only highlight actions and reject legacy background edits.

## 1.21.1 - 2026-11-01
- Changed: Declare honest human account-post links/pinned coverage and owner-aware search/grid navigation.

## 1.21.0 - 2026-11-01
- Added: Add human transport through a network-generic Social Automation bridge; verified receipt gates for follow, unfollow and like; local list add; remove unrestricted follow; explicit logged-in fallback for inconclusive public embeds and session-busy stop mapping.

## 1.20.0 - 2026-11-01
- Added: Phase 1 action engine: explicit sessions, shared Human Behavior limits, persistent JSON results, post output parts, links-only account posts, profiles and classified tags. Legacy reader transport and Browser Worker failure distinctions preserved. Test doubles now receive BrowserProxyConfigWriter.

## 1.19.1 - 2026-11-01
- Changed: Account checks (`InstagramFollowAuditService`) hand the judge each post's full caption (up to Instagram's 2,200 characters, was 600) and its slide count (`media_count`).

## 1.19.0 - 2026-11-01
- Added: New `instagram:post <link or id>`: one post or reel, every slide, the caption and the comments. Logged in through `--profile` (media and comment data, up to `--comments`, 20); `--logged-out` reads the public embed through the public reader profile, with only the comments the embed carries. Service method `InstagramScraperService::readPost()`.
- Changed: The public post read (`publicPostSlides()`) also returns the owner's name, location, like and comment counts, embed comments and each video slide's address.

## 1.18.1 - 2026-10-27
- Changed: Link each profile to its own saved Instagram scanner list, with its current name and account count.

## 1.18.0 - 2026-10-27
- Added: Add named website profiles, a responsive dashboard, profile creation/notes, searchable locations and hosts, and saved complete website catalogs.
- Added: Add a generic website-source contract. Website owners supply their canonical account, desktop, region and timezone; browser and proxy ownership stays with existing services.
- Changed: Preserve catalog data on refresh failure and hide a previous site's snapshot when the linked website changes.
- Added: Add read-only JSON listing, explicit website refresh and profile-save commands. Existing Instagram reading and publication behavior is retained.
