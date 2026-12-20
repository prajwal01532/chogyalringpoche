<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use App\Support\WebPush;

/** Site-wide data for the React frontend's layout: admin-panel settings (images as URLs) and the push key. */
class SiteController extends Controller
{
    public function show()
    {
        try {
            $vapid = WebPush::publicKey();
        } catch (\Throwable) {
            $vapid = null;
        }

        return response()->json([
            'settings' => SiteContent::getAllSettings(),
            'vapid_public_key' => $vapid,
            'locale' => app()->getLocale(),
        ]);
    }
}
