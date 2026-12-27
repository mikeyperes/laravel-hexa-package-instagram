<?php

namespace hexa_package_instagram\Tests\Feature;

use hexa_package_browser_worker\Contracts\BrowserSessionRegistryContract;
use hexa_package_browser_worker\Services\BrowserHttpService;
use hexa_package_instagram\Actions\ActionRequest;
use hexa_package_instagram\Actions\ActionRunner;
use hexa_package_instagram\Services\InstagramImportService;
use hexa_package_instagram\Services\InstagramScraperService;
use hexa_package_instagram\Support\InstagramHosts;
use Mockery;
use Tests\TestCase;

/** Every download this package starts names the hosts it may come from. Nothing is downloaded here. */
final class InstagramHostsTest extends TestCase
{
    /** A one-pixel picture. */
    private const PICTURE = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l9sAAAAASUVORK5CYII=';

    /** @var list<array{0: string, 1: array}> Each address asked for, with its options. */
    private array $asked = [];

    /** Makes the tables and a stand-in for Browser Worker's downloads. */
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        config(['instagram.http_route_profile' => 'example', 'instagram.http_require_route' => true]);
        $http = Mockery::mock(BrowserHttpService::class);
        $http->shouldReceive('headers')->andReturn([]);
        $http->shouldReceive('getHtml')->andReturnUsing(function (string $url, array $options): array {
            $this->asked[] = [$url, $options];

            return ['success' => true, 'status_code' => 200, 'body' => '<meta property="og:image" content="https://scontent-one.cdninstagram.com/a.jpg">', 'headers' => [], 'final_url' => $url, 'error' => null];
        });
        $http->shouldReceive('getBinary')->andReturnUsing(function (string $url, array $options): array {
            $this->asked[] = [$url, $options];

            return ['success' => true, 'status_code' => 200, 'body' => base64_decode(self::PICTURE), 'headers' => ['Content-Type' => ['image/png']], 'error' => null];
        });
        $this->app->instance(BrowserHttpService::class, $http);
        $this->app->forgetInstance(InstagramImportService::class);
    }

    /** An import reads pages of Instagram, then the picture; both keep the package's own route. */
    public function test_an_import_names_the_hosts_of_pages_and_pictures(): void
    {
        $this->assertTrue(app(InstagramImportService::class)->importPost('https://www.instagram.com/p/TEST123/', true)['success']);

        $lists = array_column(array_column($this->asked, 1), 'allowed_hosts');
        $this->assertSame([InstagramHosts::PAGES, InstagramHosts::PAGES, InstagramHosts::PICTURES], $lists);
        foreach ($this->asked as [, $options]) {
            $this->assertSame(['example', true], [$options['route_profile'], $options['require_route']]);
        }
    }

    /** A saved story comes from the picture hosts. */
    public function test_a_saved_story_names_the_picture_hosts(): void
    {
        $sessions = Mockery::mock(BrowserSessionRegistryContract::class);
        $sessions->shouldReceive('all')->andReturn([['profile_id' => 'instagram-public']]);
        $this->app->instance(BrowserSessionRegistryContract::class, $sessions);
        $reader = Mockery::mock(InstagramScraperService::class);
        $reader->shouldReceive('mediaByUrl')->andReturn(['success' => true, 'data' => ['item' => ['owner' => 'test', 'image_url' => 'https://scontent-one.cdninstagram.com/a.png', 'taken_at' => 123]]]);
        $this->app->instance(InstagramScraperService::class, $reader);

        $result = app(ActionRunner::class)->run('download_story', new ActionRequest('instagram-public', ['https://www.instagram.com/stories/test/123/']));

        $this->assertTrue($result->success, json_encode($result));
        $this->assertSame([InstagramHosts::PICTURES, true], [$this->asked[0][1]['allowed_hosts'], $this->asked[0][1]['require_route']]);
    }
}
