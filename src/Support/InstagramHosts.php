<?php

namespace hexa_package_instagram\Support;

/**
 * The hosts Instagram itself uses. Whoever downloads from Instagram names them, so a download can be held to them.
 *
 * A name with a dot in front stands for every host under it, as Hexa Core's guarded web client reads it.
 */
final class InstagramHosts
{
    /** Pictures and videos. Every one saved in the 30 days before 2026-12-27 came from the first; the second was last seen in July 2026. */
    public const PICTURES = ['.cdninstagram.com', '.fbcdn.net'];

    /** Pages of accounts and posts. */
    public const PAGES = ['www.instagram.com', 'instagram.com'];
}
