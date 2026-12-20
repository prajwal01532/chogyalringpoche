<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

/**
 * Media list (App\Livewire\Media + livewire/media.blade.php) and media detail
 * (the /media/{type}/{index} closure in routes/web.php + media-detail.blade.php).
 */
class MediaController extends Controller
{
    /** GET /api/v1/pages/media */
    public function page()
    {
        $settings = SiteContent::getAllSettings();

        // Same as the @php $getSetting closure at the top of livewire/media.blade.php
        $getSetting = function ($key, $default = null) use ($settings) {
            $transKey = "site.media_page.{$key}";
            if (App::getLocale() === 'zh' && Lang::has($transKey)) {
                return __($transKey);
            }

            return $settings[$key] ?? $default;
        };

        $podcasts = [
            ['title' => $getSetting('podcast_0_title', __('site.media_page.podcasts.0.title')), 'duration' => '34:12', 'img' => 'meditation-practice.png'],
            ['title' => $getSetting('podcast_1_title', __('site.media_page.podcasts.1.title')), 'duration' => '41:08', 'img' => 'philosophy-practice.png'],
            ['title' => $getSetting('podcast_2_title', __('site.media_page.podcasts.2.title')), 'duration' => '27:16', 'img' => 'compassion-practice.png'],
            ['title' => $getSetting('podcast_3_title', __('site.media_page.podcasts.3.title')), 'duration' => '32:45', 'img' => 'meditation-practice-2.png'],
        ];

        $retreats = [
            ['title' => $getSetting('retreat_0_title', __('site.media_page.retreats.0.title')), 'duration' => '46:00', 'place' => $getSetting('retreat_0_place', __('site.media_page.retreats.0.place')), 'kind' => $getSetting('retreat_0_kind', __('site.media_page.retreats.0.kind')), 'img' => 'herosection.png'],
            ['title' => $getSetting('retreat_1_title', __('site.media_page.retreats.1.title')), 'duration' => '58:15', 'place' => $getSetting('retreat_1_place', __('site.media_page.retreats.1.place')), 'kind' => $getSetting('retreat_1_kind', __('site.media_page.retreats.1.kind')), 'img' => 'philosophy-practice.png'],
            ['title' => $getSetting('retreat_2_title', __('site.media_page.retreats.2.title')), 'duration' => '1:12:09', 'place' => $getSetting('retreat_2_place', __('site.media_page.retreats.2.place')), 'kind' => $getSetting('retreat_2_kind', __('site.media_page.retreats.2.kind')), 'img' => 'meditation-practice.png'],
            ['title' => $getSetting('retreat_3_title', __('site.media_page.retreats.3.title')), 'duration' => '35:47', 'place' => $getSetting('retreat_3_place', __('site.media_page.retreats.3.place')), 'kind' => $getSetting('retreat_3_kind', __('site.media_page.retreats.3.kind')), 'img' => 'compassion-practice.png'],
        ];

        $albums = [
            ['title' => $getSetting('album_0_title', __('site.media_page.albums.0.title')), 'meta' => $getSetting('album_0_meta', __('site.media_page.albums.0.meta'))],
            ['title' => $getSetting('album_1_title', __('site.media_page.albums.1.title')), 'meta' => $getSetting('album_1_meta', __('site.media_page.albums.1.meta'))],
            ['title' => $getSetting('album_2_title', __('site.media_page.albums.2.title')), 'meta' => $getSetting('album_2_meta', __('site.media_page.albums.2.meta'))],
            ['title' => $getSetting('album_3_title', __('site.media_page.albums.3.title')), 'meta' => $getSetting('album_3_meta', __('site.media_page.albums.3.meta'))],
        ];

        $tracks = [
            ['n' => 1, 'title' => $getSetting('track_0_title', __('site.media_page.tracks.0.title')), 'duration' => '03:12'],
            ['n' => 2, 'title' => $getSetting('track_1_title', __('site.media_page.tracks.1.title')), 'duration' => '09:18'],
            ['n' => 3, 'title' => $getSetting('track_2_title', __('site.media_page.tracks.2.title')), 'duration' => '12:45'],
            ['n' => 4, 'title' => $getSetting('track_3_title', __('site.media_page.tracks.3.title')), 'duration' => '10:22'],
            ['n' => 5, 'title' => $getSetting('track_4_title', __('site.media_page.tracks.4.title')), 'duration' => '07:23'],
            ['n' => 6, 'title' => $getSetting('track_5_title', __('site.media_page.tracks.5.title')), 'duration' => '13:00'],
        ];

        return response()->json([
            'hero_image' => $getSetting('media_hero_image'), // null → /images/herosection.png (frontend copy of public/images)
            'hero_place' => $getSetting('media_hero_place', __('site.media_page.retreats.0.place')),
            'hero_label' => $getSetting('hero_label', __('site.media_page.hero_label')),
            'hero_title' => $getSetting('hero_title', __('site.media_page.hero_title')), // HTML ({!! !!})
            'hero_desc' => $getSetting('hero_desc', __('site.media_page.hero_desc')),
            'listen_btn' => $getSetting('listen_btn', __('site.media_page.listen_btn')),
            'watch_btn' => $getSetting('watch_btn', __('site.media_page.watch_btn')),
            'podcasts_label' => $getSetting('podcasts_label', __('site.media_page.podcasts_label')),
            'podcasts_desc' => $getSetting('podcasts_desc', __('site.media_page.podcasts_desc')),
            'retreats_label' => $getSetting('retreats_label', __('site.media_page.retreats_label')),
            'retreats_desc' => $getSetting('retreats_desc', __('site.media_page.retreats_desc')),
            'albums_label' => $getSetting('albums_label', __('site.media_page.albums_label')),
            'albums_desc' => $getSetting('albums_desc', __('site.media_page.albums_desc')),
            'podcasts' => $podcasts,
            'retreats' => $retreats,
            'albums' => $albums,
            'tracks' => $tracks,
            // "Now playing" card: retreat 0
            'now_playing' => [
                'title' => $getSetting('retreat_0_title', __('site.media_page.retreats.0.title')),
                'place' => $getSetting('retreat_0_place', __('site.media_page.retreats.0.place')),
                'kind' => $getSetting('retreat_0_kind', __('site.media_page.retreats.0.kind')),
            ],
            'quote_text' => $getSetting('quote_text', __('site.media_page.quote_text')), // HTML ({!! !!})
            'quote_author' => $getSetting('quote_author', __('site.media_page.quote_author')),
        ]);
    }

    /** GET /api/v1/media/{type}/{index} — same data and 404 rules as the web route closure. */
    public function show($type, $index)
    {
        if (!in_array($type, ['podcast', 'retreat', 'album'])) {
            abort(404);
        }

        $settings = SiteContent::all()->pluck('value', 'key')->toArray();
        $imageKeys = SiteContent::where('type', 'image')->pluck('key')->toArray();
        foreach ($imageKeys as $key) {
            if (isset($settings[$key])) {
                $settings[$key] = SiteContent::getValue($key);
            }
        }

        $getSetting = function ($key, $default = null) use ($settings) {
            return $settings[$key] ?? $default;
        };

        $mediaItem = null;
        $relatedMedia = [];

        if ($type === 'podcast') {
            $titleKey = "podcast_{$index}_title";
            if (!isset($settings[$titleKey]) && $index > 3) {
                abort(404);
            }

            $podcasts = [
                ['title' => $getSetting('podcast_0_title', '10 Root Downfalls You Have Never Heard Of'), 'duration' => '34:12', 'img' => 'meditation-practice.png', 'desc' => 'Chogyal Rinpoche discusses moral restraint, karma, and key spiritual reflections from Chapter 13 of the Jewel Ornament of Liberation.', 'youtube_id' => 'RlouTu3c1pc'],
                ['title' => $getSetting('podcast_1_title', 'Moral Ethics Explained: Protecting the Precepts'), 'duration' => '41:08', 'img' => 'philosophy-practice.png', 'desc' => 'Chogyal Rinpoche explains moral ethics, receiving and protecting precepts, and integrating Buddhist ethics into daily life.', 'youtube_id' => 'StSRoQ90D80'],
                ['title' => $getSetting('podcast_2_title', 'Why Inner Purity Matters More Than Appearance'), 'duration' => '27:16', 'img' => 'compassion-practice.png', 'desc' => 'A profound teaching on inner transformation, mind purity, and cultivating genuine altruism over superficial appearances.', 'youtube_id' => 'fEbXwrAou7k'],
                ['title' => $getSetting('podcast_3_title', 'Bardo Days 8-12: Why Death Becomes Terrifying'), 'duration' => '32:45', 'img' => 'meditation-practice-2.png', 'desc' => 'An essential lesson from the Bardo Thödol on navigating fear, understanding visions of awareness, and preparing the mind for liberation.', 'youtube_id' => 'tvYhPOn1Itg'],
            ];

            $mediaItem = (object) [
                'type' => 'podcast',
                'type_label' => 'Spiritual Podcast',
                'title' => $settings[$titleKey] ?? ($podcasts[$index]['title'] ?? 'Mindfulness Teaching'),
                'duration' => $podcasts[$index]['duration'] ?? '34:12',
                'image' => 'images/' . ($podcasts[$index]['img'] ?? 'meditation-practice.png'),
                'description' => $podcasts[$index]['desc'] ?? 'A powerful teaching by Chogyal Rinpoche on cultivating awareness, emotional stability, and compassionate wisdom in everyday life.',
                'youtube_id' => $podcasts[$index]['youtube_id'] ?? 'RlouTu3c1pc',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            ];

            for ($i = 0; $i < 4; $i++) {
                if ($i != $index) {
                    $relatedMedia[] = (object) [
                        'title' => $settings["podcast_{$i}_title"] ?? ($podcasts[$i]['title'] ?? 'Mindfulness Teaching'),
                        'duration' => $podcasts[$i]['duration'] ?? '34:12',
                        'image' => 'images/' . ($podcasts[$i]['img'] ?? 'meditation-practice.png'),
                        'url' => '/media/podcast/' . $i,
                    ];
                }
            }
        } elseif ($type === 'retreat') {
            $titleKey = "retreat_{$index}_title";
            if (!isset($settings[$titleKey]) && $index > 3) {
                abort(404);
            }

            $retreats = [
                ['title' => $getSetting('retreat_0_title', 'The Downfalls That Lead to Hell Realms'), 'duration' => '46:00', 'place' => $getSetting('retreat_0_place', __('site.media_page.retreats.0.place')), 'kind' => $getSetting('retreat_0_kind', __('site.media_page.retreats.0.kind')), 'img' => 'herosection.png', 'desc' => 'A recorded teaching from Chapter 13 of the Jewel Ornament. Chogyal Rinpoche guides practitioners through moral restraint and deep inner awareness.', 'youtube_id' => 'nEzsoHvG224'],
                ['title' => $getSetting('retreat_1_title', '58 Wrathful Deities in the Bardo: Fear or Enlightenment?'), 'duration' => '58:15', 'place' => $getSetting('retreat_1_place', __('site.media_page.retreats.1.place')), 'kind' => $getSetting('retreat_1_kind', __('site.media_page.retreats.1.kind')), 'img' => 'philosophy-practice.png', 'desc' => 'Recorded live during a Bardo Thödol retreat. Rinpoche discusses the 58 wrathful deities, fear, and recognizing the primordial nature of mind.', 'youtube_id' => 'ppatvDomwXE'],
                ['title' => $getSetting('retreat_2_title', 'Why Your Intention Matters More Than Rules'), 'duration' => '1:12:09', 'place' => $getSetting('retreat_2_place', __('site.media_page.retreats.2.place')), 'kind' => $getSetting('retreat_2_kind', __('site.media_page.retreats.2.kind')), 'img' => 'meditation-practice.png', 'desc' => 'A teaching on intention and motivation in Mahayana Buddhism. Rinpoche outlines how pure motivation transforms every daily action into spiritual practice.', 'youtube_id' => 'TcAH0D89yrs'],
                ['title' => $getSetting('retreat_3_title', 'What Happens on the 7th Day After Death?'), 'duration' => '35:47', 'place' => $getSetting('retreat_3_place', __('site.media_page.retreats.3.place')), 'kind' => $getSetting('retreat_3_kind', __('site.media_page.retreats.3.kind')), 'img' => 'compassion-practice.png', 'desc' => 'A profound session on the Bardo of dying, explaining visions of light and awareness on the seventh day.', 'youtube_id' => 'obsc_z15s4A'],
            ];

            $mediaItem = (object) [
                'type' => 'retreat',
                'type_label' => 'Filmed Retreat / Teaching',
                'title' => $settings[$titleKey] ?? ($retreats[$index]['title'] ?? 'Retreat Teaching'),
                'duration' => $retreats[$index]['duration'] ?? '46:00',
                'image' => 'images/' . ($retreats[$index]['img'] ?? 'herosection.png'),
                'description' => $retreats[$index]['desc'] ?? 'A profound filmed retreat teaching by Chogyal Rinpoche. Watch and listen to guidelines on meditation, lineage practices, and spiritual growth.',
                'place' => $settings["retreat_{$index}_place"] ?? ($retreats[$index]['place'] ?? 'Kathmandu'),
                'kind' => $settings["retreat_{$index}_kind"] ?? ($retreats[$index]['kind'] ?? 'Meditation'),
                'youtube_id' => $retreats[$index]['youtube_id'] ?? 'nEzsoHvG224',
                'video_url' => 'https://www.youtube.com/watch?v=' . ($retreats[$index]['youtube_id'] ?? 'nEzsoHvG224'),
            ];

            for ($i = 0; $i < 4; $i++) {
                if ($i != $index) {
                    $relatedMedia[] = (object) [
                        'title' => $settings["retreat_{$i}_title"] ?? ($retreats[$i]['title'] ?? 'Retreat Teaching'),
                        'duration' => $retreats[$i]['duration'] ?? '46:00',
                        'image' => 'images/' . ($retreats[$i]['img'] ?? 'herosection.png'),
                        'url' => '/media/retreat/' . $i,
                    ];
                }
            }
        } elseif ($type === 'album') {
            $titleKey = "album_{$index}_title";
            if (!isset($settings[$titleKey]) && $index > 3) {
                abort(404);
            }

            $albums = [
                ['title' => $getSetting('album_0_title', 'Visions of Light & Awareness'), 'meta' => $getSetting('album_0_meta', __('site.media_page.albums.0.meta')), 'desc' => 'A sacred compilation of Bardo teachings and reflections spoken and chanted by Chogyal Rinpoche.', 'youtube_id' => 'obsc_z15s4A'],
                ['title' => $getSetting('album_1_title', '58 Deities & Sacred Chants'), 'meta' => $getSetting('album_1_meta', __('site.media_page.albums.1.meta')), 'desc' => 'Sacred lineage recitations and mantras dedicated to transforming fear into wisdom.', 'youtube_id' => 'ppatvDomwXE'],
                ['title' => $getSetting('album_2_title', 'Moral Ethics & Precept Recitations'), 'meta' => $getSetting('album_2_meta', __('site.media_page.albums.2.meta')), 'desc' => 'A collection of lineage prayers and moral ethics recitations from Chogyal Rinpoche.', 'youtube_id' => 'StSRoQ90D80'],
                ['title' => $getSetting('album_3_title', 'Purity of Mind & Inner Wisdom'), 'meta' => $getSetting('album_3_meta', __('site.media_page.albums.3.meta')), 'desc' => 'Spoken word teachings and gentle reflections on inner purity and mind training.', 'youtube_id' => 'fEbXwrAou7k'],
            ];

            $mediaItem = (object) [
                'type' => 'album',
                'type_label' => 'Sacred Chants Album',
                'title' => $settings[$titleKey] ?? ($albums[$index]['title'] ?? 'Sacred Chants'),
                'duration' => $settings["album_{$index}_meta"] ?? ($albums[$index]['meta'] ?? '6 Tracks'),
                'image' => 'images/meditation-practice.png',
                'description' => $albums[$index]['desc'] ?? 'A collection of sacred chants and sounds by Chogyal Rinpoche to uplift the spirit and calm the mind.',
                'youtube_id' => $albums[$index]['youtube_id'] ?? 'obsc_z15s4A',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
            ];

            for ($i = 0; $i < 4; $i++) {
                if ($i != $index) {
                    $relatedMedia[] = (object) [
                        'title' => $settings["album_{$i}_title"] ?? ($albums[$i]['title'] ?? 'Sacred Chants'),
                        'duration' => $settings["album_{$i}_meta"] ?? ($albums[$i]['meta'] ?? '6 Tracks'),
                        'image' => 'images/meditation-practice.png',
                        'url' => '/media/album/' . $i,
                    ];
                }
            }
        }

        // image / related[].image are public paths like "images/foo.png" (asset() on the Blade side).
        return response()->json([
            'item' => $mediaItem,
            'related' => $relatedMedia,
        ]);
    }
}
