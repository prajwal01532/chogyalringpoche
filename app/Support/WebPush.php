<?php

namespace App\Support;

use App\Models\ChatMessage;
use App\Models\PushSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Web Push: wakes the person's browser (phone or computer) so it shows a notification, even when the site is closed.
 *
 * The push carries no data — the service worker (public/sw.js) then asks /push/inbox what is new, as the person
 * who is signed in. So message text never passes through Google/Apple/Mozilla's push servers.
 * Only VAPID is needed: an ES256-signed token proving the push comes from this site. The key pair is created
 * once and kept in storage/app/private/webpush-vapid.json (or set VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY_PEM).
 */
class WebPush
{
    private const KEY_FILE = 'webpush-vapid.json';

    /** Tells the other side of the chat about a new message (after the response has been sent). */
    public static function chatMessage(ChatMessage $message): void
    {
        $query = $message->from_admin
            ? PushSubscription::where('student_id', $message->student_id)
            : PushSubscription::whereNotNull('user_id');

        if (!$query->exists()) {
            return;
        }

        \Illuminate\Support\defer(fn () => self::sendTo($query->get()));
    }

    /** @param iterable<PushSubscription> $subscriptions */
    public static function sendTo(iterable $subscriptions): void
    {
        foreach ($subscriptions as $sub) {
            try {
                $response = Http::timeout(8)
                    ->withHeaders([
                        'TTL' => '86400',
                        'Urgency' => 'high',
                        'Topic' => 'chat',
                        'Authorization' => 'vapid t=' . self::jwt($sub->endpoint) . ', k=' . self::publicKey(),
                    ])
                    ->withBody('', 'application/octet-stream')
                    ->post($sub->endpoint);

                // The browser unsubscribed or the person reset its permissions: forget it
                if (in_array($response->status(), [404, 410], true)) {
                    $sub->delete();
                } elseif (!$response->successful()) {
                    Log::warning('Web push failed', ['status' => $response->status(), 'body' => mb_substr($response->body(), 0, 300)]);
                }
            } catch (\Throwable $e) {
                Log::warning('Web push error: ' . $e->getMessage());
            }
        }
    }

    /** Public key for PushManager.subscribe({ applicationServerKey }), base64url. */
    public static function publicKey(): string
    {
        return self::keys()['public'];
    }

    private static function jwt(string $endpoint): string
    {
        $parts = parse_url($endpoint);
        $audience = $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
        $subject = str_starts_with((string) config('app.url'), 'https://') ? rtrim(config('app.url'), '/') : 'https://chogyalrinpoche.com';

        $unsigned = self::b64(json_encode(['typ' => 'JWT', 'alg' => 'ES256']))
            . '.' . self::b64(json_encode(['aud' => $audience, 'exp' => time() + 12 * 3600, 'sub' => $subject]));

        openssl_sign($unsigned, $der, self::keys()['private'], OPENSSL_ALGO_SHA256);

        return $unsigned . '.' . self::b64(self::derToRaw($der));
    }

    /** openssl gives an ASN.1 DER signature; JWT wants the raw 32-byte r and s. */
    private static function derToRaw(string $der): string
    {
        $offset = 2;                                       // SEQUENCE, length
        $out = '';
        for ($i = 0; $i < 2; $i++) {
            $len = ord($der[$offset + 1]);                 // INTEGER, length
            $int = substr($der, $offset + 2, $len);
            $out .= str_pad(ltrim($int, "\0"), 32, "\0", STR_PAD_LEFT);
            $offset += 2 + $len;
        }

        return $out;
    }

    /** @return array{public: string, private: string} */
    private static function keys(): array
    {
        static $keys = null;
        if ($keys) {
            return $keys;
        }

        if (env('VAPID_PUBLIC_KEY') && env('VAPID_PRIVATE_KEY_PEM')) {
            return $keys = ['public' => env('VAPID_PUBLIC_KEY'), 'private' => str_replace('\n', "\n", env('VAPID_PRIVATE_KEY_PEM'))];
        }

        $disk = Storage::disk('local');
        if ($disk->exists(self::KEY_FILE)) {
            $saved = json_decode($disk->get(self::KEY_FILE), true);
            if (!empty($saved['public']) && !empty($saved['private'])) {
                return $keys = $saved;
            }
        }

        $options = ['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1'];
        $key = openssl_pkey_new($options);
        if ($key === false) {
            // Windows PHP builds often have no openssl.cnf, and then key generation fails:
            // retry with a minimal config file of our own (EC key generation needs nothing from it).
            $cnf = storage_path('app/openssl-minimal.cnf');
            if (!is_file($cnf)) {
                file_put_contents($cnf, "# minimal OpenSSL config for key generation\n");
            }
            $options['config'] = $cnf;
            $key = openssl_pkey_new($options);
        }
        if ($key === false || !openssl_pkey_export($key, $pem, null, $options)) {
            throw new \RuntimeException('Could not create Web Push keys: ' . (openssl_error_string() ?: 'OpenSSL failed'));
        }
        $ec = openssl_pkey_get_details($key)['ec'];
        $keys = [
            'public' => self::b64("\x04" . str_pad($ec['x'], 32, "\0", STR_PAD_LEFT) . str_pad($ec['y'], 32, "\0", STR_PAD_LEFT)),
            'private' => $pem,
        ];
        $disk->put(self::KEY_FILE, json_encode($keys));

        return $keys;
    }

    private static function b64(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
