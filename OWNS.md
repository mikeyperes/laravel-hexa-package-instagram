# What this package owns

Instagram through a signed-in browser or its public pages: accounts, profiles, reading, posting and follow audits.

- `Schema::create('instagram_action_results'`: its own table `instagram_action_results`.
- `Schema::create('instagram_profiles'`: its own table `instagram_profiles`.
- `Schema::create('instagram_publications'`: its own table `instagram_publications`.

## How to call it

- Call `hexa_package_instagram\Actions\ActionRequest`
- Call `hexa_package_instagram\Actions\ActionRunner`
- Call `hexa_package_instagram\Actions\InstagramResult`
- Call `hexa_package_instagram\Actions\Mode`
- Call `hexa_package_instagram\Domains\Config\InstagramConfigRepository`
- Call `hexa_package_instagram\Domains\Profiles\Contracts\InstagramProfileSiteSource`: A website owner supplies its records; Instagram never imports that owner's models.
- Call `hexa_package_instagram\Models\InstagramPublication`: A story, feed post or Highlight published through the package.
- Call `hexa_package_instagram\Services\InstagramConnectionService`
- Call `hexa_package_instagram\Services\InstagramFollowAuditService`: finds accounts through another account (the accounts it follows, or the accounts tagged, mentioned or reshared in its stories and Highlights), reads each candidate's latest posts in the logged-in browser, and has an AI model answer the caller's yes/no criteria for each one.
- Call `hexa_package_instagram\Services\InstagramPublisherService`: publishes stories and feed posts for any caller and remembers them by the caller's key (for example "jpn-event:1979").
- Call `hexa_package_instagram\Services\InstagramScraperService`
- Call `hexa_package_instagram\Support\InstagramImageComposer`: fits a picture whole onto a story (9:16) or feed post (4:5) canvas: the picture is scaled to fit inside the configured box, never cropped, and the rest of the canvas is a blurred, darkened copy.
- Call `hexa_package_instagram\Support\InstagramUsernameExtractor`: pulls Instagram usernames out of any pasted text: a raw HTML dump of a following or followers list, profile links, or plain "@name" lists.
