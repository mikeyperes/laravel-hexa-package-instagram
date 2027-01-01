<?php

namespace hexa_package_instagram\Support;

use hexa_package_instagram\Actions\Mode;
use InvalidArgumentException;

/**
 * Enforces caller-scoped story and Highlight reader locks so a locked caller reads only through
 * its configured session and never opens the human story viewer.
 */
final class StoryReaderLock
{
    /** Actions that read Instagram stories or Highlights. */
    public const STORY_ACTIONS = ['read_stories', 'download_story', 'read_highlights'];

    /**
     * Refuses a story or Highlight read when the caller is registered in instagram.story_reader_locks
     * and violates its configured session or viewer-mode restriction. Unregistered callers are unaffected.
     */
    public static function assertAllowed(string $action, string $session, Mode $mode, ?string $caller = null): void
    {
        if (! in_array($action, self::STORY_ACTIONS, true)) {
            return;
        }
        $normalizedCaller = strtolower(trim((string) $caller));
        if ($normalizedCaller === '') {
            return;
        }
        $locks = (array) config('instagram.story_reader_locks', []);
        if (! array_key_exists($normalizedCaller, $locks)) {
            return;
        }

        $rule = is_array($locks[$normalizedCaller]) ? $locks[$normalizedCaller] : ['session' => (string) $locks[$normalizedCaller], 'allow_human' => false];
        $allowHuman = (bool) ($rule['allow_human'] ?? false);
        if ($mode === Mode::Human && ! $allowHuman) {
            throw new InvalidArgumentException(sprintf(
                'Story and Highlight reads for caller "%s" cannot use human viewer mode; data-only reads are required.',
                $normalizedCaller,
            ));
        }

        $allowed = trim((string) ($rule['session'] ?? ''));
        if ($allowed === '') {
            throw new InvalidArgumentException(sprintf(
                'Story and Highlight reads for caller "%s" require a configured reader session.',
                $normalizedCaller,
            ));
        }
        if (strtolower(trim($session)) !== strtolower($allowed)) {
            throw new InvalidArgumentException(sprintf(
                'Story and Highlight reads for caller "%s" may only use the configured reader session (%s), not %s.',
                $normalizedCaller,
                $allowed,
                $session !== '' ? $session : 'empty',
            ));
        }
    }
}
