<?php

namespace App\Support;

/**
 * The reader's own time zone, so dates and times show as their real local time (stored times are UTC).
 * Every page sets the "site_tz" cookie from the browser (Intl…timeZone); until it exists, the site's display
 * zone (Nepal) is used.
 */
class BrowserTimezone
{
    public const COOKIE = 'site_tz';

    /** Small script for <head>: remembers this browser's time zone in the cookie. */
    public const SCRIPT = "<script>try{var z=Intl.DateTimeFormat().resolvedOptions().timeZone;if(z&&document.cookie.indexOf('site_tz='+encodeURIComponent(z))<0)document.cookie='site_tz='+encodeURIComponent(z)+';path=/;max-age=31536000;samesite=lax'}catch(e){}</script>";

    public static function get(): string
    {
        // The React frontend sends it as a header instead of the cookie
        $tz = request()?->header("X-Timezone") ?: request()?->cookie(self::COOKIE);

        return is_string($tz) && self::valid($tz) ? $tz : config('app.display_timezone', 'UTC');
    }

    /** Accepts every zone name browsers send, old spellings too (Chrome says "Asia/Katmandu"). */
    public static function valid(string $tz): bool
    {
        if ($tz === '' || strlen($tz) > 64) {
            return false;
        }
        try {
            new \DateTimeZone($tz);

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
