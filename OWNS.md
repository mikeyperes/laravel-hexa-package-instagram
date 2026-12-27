# What this package owns

Instagram through a signed-in browser or its public pages: accounts, profiles, reading, posting and follow audits.

- `Schema::create('instagram_action_results'`: its own table `instagram_action_results`.
- `Schema::create('instagram_profiles'`: its own table `instagram_profiles`.
- `Schema::create('instagram_publications'`: its own table `instagram_publications`.

## How to call it

- Call `hexa_package_instagram\Actions\ActionRunner`: runs one action through the limits and approvals and keeps its result.
- Call `hexa_package_instagram\Actions\ActionRequest`: what to do, for which targets, with which browser.
- Call `hexa_package_instagram\Actions\InstagramResult`: the results of a run.
- Call `hexa_package_instagram\Actions\Mode`: how it is done: fast in the background, or like a person.
- Call `hexa_package_instagram\Domains\Config\InstagramConfigRepository`: the saved accounts and settings.
- Call `hexa_package_instagram\Domains\Profiles\Contracts\InstagramProfileSiteSource`: the contract by which a website supplies its records.
- Call `hexa_package_instagram\Models\InstagramPublication`: a story, post or Highlight published through this package.
- Call `hexa_package_instagram\Services\InstagramConnectionService`: whether a browser is signed in and may read.
- Call `hexa_package_instagram\Services\InstagramFollowAuditService`: finds accounts through another account and judges each by given questions.
- Call `hexa_package_instagram\Services\InstagramPublisherService`: publishes from a signed-in browser and remembers it by the caller's key.
- Call `hexa_package_instagram\Services\InstagramScraperService`: reads profiles, posts, stories and lists.
- Call `hexa_package_instagram\Support\InstagramHosts`: the hosts of Instagram's pictures and pages, for a download that is held to them.
- Call `hexa_package_instagram\Support\InstagramImageComposer`: fits a picture whole into a story or post.
- Call `hexa_package_instagram\Support\InstagramUsernameExtractor`: the Instagram names in any pasted text.
- Commands: all start with `instagram:`; the README lists them.
