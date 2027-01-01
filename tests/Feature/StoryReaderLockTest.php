<?php

namespace hexa_package_instagram\Tests\Feature;

use hexa_package_instagram\Actions\Mode;
use hexa_package_instagram\Support\StoryReaderLock;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * Verifies the caller-scoped story and Highlight reader lock: JPN calls are locked to their
 * configured reader session in data-only mode, while non-JPN callers are unaffected.
 */
class StoryReaderLockTest extends TestCase
{
    /** Refuses a JPN story or Highlight read from any session other than the configured reader. */
    public function test_jpn_story_read_refused_from_wrong_session(): void
    {
        config(['instagram.story_reader_locks' => ['jpn' => ['session' => 'jpn-scout', 'allow_human' => false]]]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('configured reader session (jpn-scout)');
        StoryReaderLock::assertAllowed('read_stories', 'jpn-miami', Mode::Efficient, 'jpn');
    }

    /** Refuses a JPN Highlight read when no reader session is configured. */
    public function test_jpn_highlight_read_refused_when_no_reader_configured(): void
    {
        config(['instagram.story_reader_locks' => ['jpn' => ['session' => '', 'allow_human' => false]]]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('require a configured reader session');
        StoryReaderLock::assertAllowed('read_highlights', 'jpn-scout', Mode::Efficient, 'jpn');
    }

    /** Refuses human viewer mode for JPN story and Highlight reads. */
    public function test_jpn_human_viewer_mode_refused_for_story_actions(): void
    {
        config(['instagram.story_reader_locks' => ['jpn' => ['session' => 'jpn-scout', 'allow_human' => false]]]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('cannot use human viewer mode');
        StoryReaderLock::assertAllowed('read_highlights', 'jpn-scout', Mode::Human, 'jpn');
    }

    /** Allows a JPN story or Highlight read from the configured reader session in data-only mode. */
    public function test_jpn_story_read_allowed_from_configured_reader_in_efficient_mode(): void
    {
        config(['instagram.story_reader_locks' => ['jpn' => ['session' => 'jpn-scout', 'allow_human' => false]]]);

        StoryReaderLock::assertAllowed('read_stories', 'jpn-scout', Mode::Efficient, 'jpn');
        StoryReaderLock::assertAllowed('download_story', 'jpn-scout', Mode::Efficient, 'jpn');
        StoryReaderLock::assertAllowed('read_highlights', 'jpn-scout', Mode::Efficient, 'jpn');
        $this->assertTrue(true);
    }

    /** Leaves non-JPN callers completely unaffected without requiring any new setting. */
    public function test_non_jpn_caller_is_unchanged(): void
    {
        config(['instagram.story_reader_locks' => ['jpn' => ['session' => 'jpn-scout', 'allow_human' => false]]]);

        StoryReaderLock::assertAllowed('read_stories', 'instagram-main', Mode::Human, null);
        StoryReaderLock::assertAllowed('read_highlights', 'other-profile', Mode::Human, 'other-app');
        StoryReaderLock::assertAllowed('read_post', 'instagram-public', Mode::Efficient, 'jpn');
        $this->assertTrue(true);
    }
}
