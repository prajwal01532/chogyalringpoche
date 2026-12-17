<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SiteContent;
use App\Models\GuidanceCard;
use App\Models\Initiative;
use App\Models\Event;
use App\Models\WisdomItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@rimpoche.com')],
            [
                'name' => env('ADMIN_NAME', 'Chogyal Rinpoche Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            ]
        );

        // 2. Seed Site Content (Settings)
        $siteContents = [
            // About Page
            [
                'key' => 'about_subtitle',
                'value' => 'A Life of Compassion and Wisdom',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_name',
                'value' => 'Chogyal <br /> Rinpoche',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_titles',
                'value' => 'Tulku · Teacher · Humanitarian',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_birth_info',
                'value' => 'Born on March 4, 1985 in Nepal, he was recognized as the reincarnation of the yogi Gatsa Gomchen.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_bio_p1',
                'value' => 'Recognized as a Tulku, Chogyal Rinpoche entered into monastic life at the age of five at the Rumtek Monastery in Sikkim, India. From an early age, he displayed profound compassion, deep wisdom, and an extraordinary dedication to the benefit of all beings.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_bio_p2',
                'value' => 'Under the guidance of his root guru and many great masters, he embarked on a lifelong journey of learning, meditation, and service—carrying forward the ancient lineage with clarity and purpose.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_bio_quote',
                'value' => 'Help Others – Life is Beautiful.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_bio_quote_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_bio_image',
                'value' => 'images/chogyal-rinpoche-compassion.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_heading',
                'value' => 'Monastic Training & Education',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c1_title',
                'value' => 'Rumtek Monastery',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c1_desc',
                'value' => 'Entered monastic life at the age of five.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c1_image',
                'value' => 'images/projects/nepal_buddhist_association.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c2_title',
                'value' => 'Dzongsar & Shri Diwakar Buddhist Institutes',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c2_desc',
                'value' => 'Completed advanced philosophical studies and received the Khenpo degree in 2010.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c2_image',
                'value' => 'images/projects/nepal_buddhist_nunnery.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c3_title',
                'value' => 'Meditation Retreats',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c3_desc',
                'value' => 'Spent around three years traveling and meditating across remote regions of Tibet, including Mount Kailash, under the guidance of his root guru, Repa Tsultrim Tharchin.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_monastic_c3_image',
                'value' => 'images/projects/repa_retreat.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_east_west_title',
                'value' => 'Merging East & West',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_east_west_desc',
                'value' => 'Chogyal Rinpoche studied analytical psychology at the C.G. Jung Institute in Zurich and social psychology at Harvard University. He integrates scientific frameworks with Buddhist mind training to address the challenges of our modern world.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_east_west_link',
                'value' => 'Explore His Teachings',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_east_west_image',
                'value' => 'images/first.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_humanitarian_heading',
                'value' => 'Humanitarian Work',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_bia_title',
                'value' => 'BIA Foundation',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_bia_subtitle',
                'value' => '(Bodhisattvas in Action)',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_bia_desc',
                'value' => 'Supporting handicraft institutes that empower people with disabilities and create sustainable livelihoods in Kathmandu.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_bia_image',
                'value' => 'images/projects/bia_institute.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_orphanage_title',
                'value' => 'Sertshang Orphanage Home',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_orphanage_desc',
                'value' => 'Founded with his father to provide shelter, education, and care for underprivileged children.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_orphanage_image',
                'value' => 'images/orphanage-kids.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_music_title',
                'value' => 'Music Academy, Kalimpong',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_music_desc',
                'value' => 'Nurturing creativity and confidence among disadvantaged youth through music education.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_music_image',
                'value' => 'images/meditation-practice.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_yushu_title',
                'value' => 'Yushu Medical Institute',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_yushu_desc',
                'value' => 'Established after the earthquake in Yushu, China to provide healthcare and relief to the local community.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_yushu_image',
                'value' => 'images/meditation-practice-2.png',
                'type' => 'image',
                'section' => 'about'
            ],
            [
                'key' => 'about_banner_quote',
                'value' => 'Through wisdom, compassion and selfless action, we can create a more peaceful and meaningful world for all.',
                'type' => 'textarea',
                'section' => 'about'
            ],
            [
                'key' => 'about_banner_quote_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'about'
            ],
            [
                'key' => 'about_banner_image',
                'value' => 'images/banner.png',
                'type' => 'image',
                'section' => 'about'
            ],

            // Hero Section
            [
                'key' => 'hero_subtitle',
                'value' => 'A LIFE OF COMPASSION AND WISDOM',
                'type' => 'text',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_title',
                'value' => "Help others,\nLife is beautiful.",
                'type' => 'textarea',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_quote',
                'value' => 'Through wisdom, compassion and selfless action, we can create a more peaceful and meaningful world for all',
                'type' => 'textarea',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_quote_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_image',
                'value' => 'images/herosection.png',
                'type' => 'image',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_cta1_text',
                'value' => 'VIEW EVENTS',
                'type' => 'text',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_cta1_url',
                'value' => '#events',
                'type' => 'text',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_cta2_text',
                'value' => 'WATCH VIDEOS',
                'type' => 'text',
                'section' => 'hero'
            ],
            [
                'key' => 'hero_cta2_url',
                'value' => '#media',
                'type' => 'text',
                'section' => 'hero'
            ],

            // Life Service Section
            [
                'key' => 'life_service_label',
                'value' => 'A LIFE OF SERVICE',
                'type' => 'text',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_title',
                'value' => "A Life Dedicated to\nCompassion and Wisdom",
                'type' => 'textarea',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_paragraph_1',
                'value' => "Chogyal Rinpoche's journey reflects a life shaped by early spiritual calling and years of disciplined practice. From monastic training to deep philosophical study and journeys across the mountains, his path has been one of continuous learning and inner exploration.",
                'type' => 'textarea',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_paragraph_2',
                'value' => "Rooted in the belief that all traditions seek the same essence of happiness, his work today extends beyond teachings—bringing guidance, compassion, and support to those in need.",
                'type' => 'textarea',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_quote',
                'value' => 'The purpose of life is not to chase happiness, but to become the reason for it in someone else life.',
                'type' => 'textarea',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_quote_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_image',
                'value' => 'images/2ded5d369ffc8d87f95f2fcc3db1f5671f209e3a.png',
                'type' => 'image',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_learn_more_text',
                'value' => 'LEARN MORE ABOUT RINPOCHE',
                'type' => 'text',
                'section' => 'life_service'
            ],
            [
                'key' => 'life_service_learn_more_url',
                'value' => '#about',
                'type' => 'text',
                'section' => 'life_service'
            ],

            // Guidance Intro Section
            [
                'key' => 'guidance_subtitle',
                'value' => 'WAYS OF PRACTICE',
                'type' => 'text',
                'section' => 'guidance_intro'
            ],
            [
                'key' => 'guidance_title',
                'value' => "Guidance for\nEveryday Life",
                'type' => 'textarea',
                'section' => 'guidance_intro'
            ],
            [
                'key' => 'guidance_quote',
                'value' => 'The teachings are not just to be understood, but to be lived. In small ways, everyday.',
                'type' => 'textarea',
                'section' => 'guidance_intro'
            ],
            [
                'key' => 'guidance_quote_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'guidance_intro'
            ],
            [
                'key' => 'guidance_desc',
                'value' => 'Simple practices and insights to help<br>you live with awareness, purpose, and peace.',
                'type' => 'textarea',
                'section' => 'guidance_intro'
            ],

            // Quotes Section
            [
                'key' => 'quote_think_freely',
                'value' => "Think freely.\nQuestion what you believe.\nGo beyond your beliefs.",
                'type' => 'textarea',
                'section' => 'quotes'
            ],
            [
                'key' => 'quote_think_freely_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'quotes'
            ],
            [
                'key' => 'quote_think_freely_image',
                'value' => 'images/9840699796f683f4ba0fdc65009c78fab5ee08a5.png',
                'type' => 'image',
                'section' => 'quotes'
            ],

            [
                'key' => 'quote_question_everything_title',
                'value' => 'Question Everything!',
                'type' => 'text',
                'section' => 'quotes'
            ],
            [
                'key' => 'quote_question_everything_line2',
                'value' => 'you will find your truth',
                'type' => 'text',
                'section' => 'quotes'
            ],
            [
                'key' => 'quote_question_everything_line3',
                'value' => 'and then live it',
                'type' => 'text',
                'section' => 'quotes'
            ],
            [
                'key' => 'quote_question_everything_author',
                'value' => 'Chogyal Rinpoche',
                'type' => 'text',
                'section' => 'quotes'
            ],
            [
                'key' => 'quote_question_everything_image',
                'value' => 'images/second.png',
                'type' => 'image',
                'section' => 'quotes'
            ],

            // Newsletter / Stay Connected
            [
                'key' => 'newsletter_title',
                'value' => 'Stay Connected',
                'type' => 'text',
                'section' => 'newsletter'
            ],
            [
                'key' => 'newsletter_subtext',
                'value' => 'Walk the path with us, wherever you are.',
                'type' => 'textarea',
                'section' => 'newsletter'
            ],
            [
                'key' => 'newsletter_disclaimer',
                'value' => 'Only thoughtful updates. No clutter.',
                'type' => 'text',
                'section' => 'newsletter'
            ],
            // Social Links
            [
                'key' => 'social_youtube',
                'value' => 'https://www.youtube.com/channel/UC7mMz8PMEUMsERZXd3dnaRA',
                'type' => 'text',
                'section' => 'socials'
            ],
            [
                'key' => 'social_facebook',
                'value' => 'https://www.facebook.com/chogyal.rinpoche/timeline/',
                'type' => 'text',
                'section' => 'socials'
            ],
            // Footer Details
            [
                'key' => 'footer_heading',
                'value' => 'Walking the path together',
                'type' => 'text',
                'section' => 'footer'
            ],
            [
                'key' => 'footer_text',
                'value' => 'Through teachings and compassion in action, we aspire to create a more mindful, kind and awakened world.',
                'type' => 'textarea',
                'section' => 'footer'
            ],
        ];

        foreach ($siteContents as $content) {
            SiteContent::updateOrCreate(
                ['key' => $content['key']],
                $content
            );
        }

        // 3. Seed Guidance Cards
        $guidanceCards = [
            [
                'title' => 'Meditation',
                'description' => 'Cultivate inner stillness and clarity of mind.',
                'image_path' => 'images/1f8297117b100016290e9021f6a4c9d06f5ec7c7.png',
                'icon_type' => 'mandala',
                'link' => '#meditation',
                'sort_order' => 1
            ],
            [
                'title' => 'Philosophy',
                'description' => 'Explore profound wisdom on life, mind and reality.',
                'image_path' => 'images/5e4e2f3e8e88a378c02fabbcdd46248667d5cf23.png',
                'icon_type' => 'book',
                'link' => '#philosophy',
                'sort_order' => 2
            ],
            [
                'title' => 'Compassion in Action',
                'description' => 'Cultivate inner stillness and clarity of mind.',
                'image_path' => 'images/728b0687994e25411f7d4109d61754598a117ced.jpg',
                'icon_type' => 'heart',
                'link' => '#compassion',
                'sort_order' => 3
            ],
            [
                'title' => 'Meditation',
                'description' => 'Cultivate inner stillness and clarity of mind.',
                'image_path' => 'images/97042f77cf19751f9b66c4e64ee708a703a355dc.png',
                'icon_type' => 'mic',
                'link' => '#meditation-2',
                'sort_order' => 4
            ],
        ];

        GuidanceCard::truncate();
        foreach ($guidanceCards as $card) {
            GuidanceCard::create($card);
        }

        // 4. Seed Initiatives
        $initiatives = [
            [
                'title' => 'BIA INSTITUTE',
                'description' => 'From meditation and education to care and community these initiatives bring the teaching to life.',
                'image_path' => 'images/728b0687994e25411f7d4109d61754598a117ced.jpg',
                'link' => '/project',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Repa Retreat',
                'description' => 'A peaceful sanctuary for meditation, healing, and personal transformation.',
                'image_path' => 'images/1f8297117b100016290e9021f6a4c9d06f5ec7c7.png',
                'link' => '#repa',
                'is_featured' => false,
                'sort_order' => 2
            ],
            [
                'title' => 'Sertshang Home',
                'description' => 'Supporting and empowering orphans and underprivileged youth from rural Nepal.',
                'image_path' => 'images/5e4e2f3e8e88a378c02fabbcdd46248667d5cf23.png',
                'link' => '#sertshang',
                'is_featured' => false,
                'sort_order' => 3
            ],
            [
                'title' => 'Nepal Buddhist Association',
                'description' => 'Uniting diverse Buddhist communities to foster peace, compassion, and culture.',
                'image_path' => 'images/97042f77cf19751f9b66c4e64ee708a703a355dc.png',
                'link' => '#nba',
                'is_featured' => false,
                'sort_order' => 4
            ],
        ];

        Initiative::truncate();
        foreach ($initiatives as $initiative) {
            Initiative::create($initiative);
        }

        // 5. Seed Events
        $events = [
            [
                'title' => 'The Heart of Humanism: Compassion in Action',
                'description' => 'An international teaching on cultivating empathy, ethical living and a more compassionate society.',
                'category' => 'seminar',
                'event_date' => '2026-05-24',
                'location' => 'London, UK',
                'image_path' => 'images/compassion-practice.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Wisdom & Compassion in Daily Life',
                'description' => 'A public talk exploring practical Buddhist mind training and meditation for daily challenges.',
                'category' => 'retreat',
                'event_date' => '2026-06-04',
                'location' => 'Berlin, Germany',
                'image_path' => 'images/herosection.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Emptiness & Interdependence',
                'description' => 'Deep dive into the core Buddhist philosophy of emptiness and its relation to modern scientific paradigms.',
                'category' => 'retreat',
                'event_date' => '2026-06-10',
                'location' => 'Paris, France',
                'image_path' => 'images/philosophy-practice.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Mindful Leadership Workshop',
                'description' => 'Interactive workshop on integrating mindfulness and emotional intelligence into organizational leadership.',
                'category' => 'seminar',
                'event_date' => '2026-06-14',
                'location' => 'Zurich, Switzerland',
                'image_path' => 'images/97042f77cf19751f9b66c4e64ee708a703a355dc.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Repa Retreat Pharping',
                'description' => '3-Day Silent Retreat on Awareness & Compassion',
                'category' => 'retreat',
                'event_date' => '2026-06-01',
                'location' => 'Pharping, Nepal',
                'image_path' => 'images/1f8297117b100016290e9021f6a4c9d06f5ec7c7.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Morning Yoga Session',
                'description' => 'Daily guided yoga & breath practice',
                'category' => 'yoga',
                'event_date' => '2026-06-07',
                'location' => 'BIA Institute Nepal',
                'image_path' => 'images/2ded5d369ffc8d87f95f2fcc3db1f5671f209e3a.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Kathmandu Meditation Weekend',
                'description' => 'Meditation, teachings & heart practices',
                'category' => 'retreat',
                'event_date' => '2026-06-13',
                'location' => 'Kathmandu, Nepal',
                'image_path' => 'images/5e4e2f3e8e88a378c02fabbcdd46248667d5cf23.png',
                'link' => '#',
                'is_active' => true,
            ],
            [
                'title' => 'Green Tara Practice Day',
                'description' => 'One-day practice for healing & compassion',
                'category' => 'retreat',
                'event_date' => '2026-06-21',
                'location' => 'Kathmandu, Nepal',
                'image_path' => 'images/728b0687994e25411f7d4109d61754598a117ced.jpg',
                'link' => '#',
                'is_active' => true,
            ],
        ];

        Event::truncate();
        foreach ($events as $event) {
            Event::create($event);
        }

        // 6. Seed Wisdom Items
        $wisdomItems = [
            [
                'title' => 'The Art of Inner Peace',
                'description' => 'A talk on cultivating stillness, clarity, and compassion in the midst of everyday life',
                'type' => 'video',
                'duration' => '46 min',
                'location' => 'Pharping',
                'image_path' => 'images/herosection.png',
                'link' => '#art-of-inner-peace',
                'is_featured' => true,
                'published_at' => '2026-04-01',
            ],
            [
                'title' => 'From Stressful to Mindful: 3 Simple Practices',
                'description' => 'Simple mindfulness exercises to ground you.',
                'type' => 'video',
                'duration' => '46 min',
                'location' => null,
                'image_path' => 'images/1f8297117b100016290e9021f6a4c9d06f5ec7c7.png',
                'link' => '#stressful-to-mindful',
                'is_featured' => false,
                'published_at' => '2026-04-04',
            ],
            [
                'title' => 'Finding Happiness in Worries as Well',
                'description' => 'Reflections on transforming worries into insights.',
                'type' => 'article',
                'duration' => '7 min',
                'location' => null,
                'image_path' => 'images/5e4e2f3e8e88a378c02fabbcdd46248667d5cf23.png',
                'link' => '#finding-happiness',
                'is_featured' => false,
                'published_at' => '2026-04-03',
            ],
            [
                'title' => 'Compassion in Everyday Choices',
                'description' => 'Short audio reflection on daily actions.',
                'type' => 'audio',
                'duration' => '24 min',
                'location' => null,
                'image_path' => 'images/97042f77cf19751f9b66c4e64ee708a703a355dc.png',
                'link' => '#compassion-choices',
                'is_featured' => false,
                'published_at' => '2026-04-02',
            ],
            [
                'title' => 'Bridging Two Worlds: Buddhism Meets Jungian Psychology',
                'description' => 'Integrating analytical psychology with Buddhist mind training.',
                'type' => 'article',
                'duration' => '9 min',
                'location' => null,
                'image_path' => 'images/philosophy-practice.png',
                'link' => '#bridging-two-worlds',
                'is_featured' => false,
                'published_at' => '2026-04-05',
            ],
            [
                'title' => 'Why We Built Sertshang Home',
                'description' => 'The story behind our orphanage home in Nepal.',
                'type' => 'article',
                'duration' => '6 min',
                'location' => null,
                'image_path' => 'images/projects/nepal_buddhist_nunnery.png',
                'link' => '#why-sertshang',
                'is_featured' => false,
                'published_at' => '2026-04-06',
            ],
            [
                'title' => 'Three Years on Kailash: Lessons from Silence',
                'description' => 'Insights gained during three years of solitary traveling meditation.',
                'type' => 'audio',
                'duration' => '32 min',
                'location' => null,
                'image_path' => 'images/projects/repa_retreat.png',
                'link' => '#three-years-kailash',
                'is_featured' => false,
                'published_at' => '2026-04-07',
            ],
            [
                'title' => 'What a Khenpo Degree Actually Teaches You',
                'description' => 'A review of rigorous traditional scholastic training.',
                'type' => 'article',
                'duration' => '8 min',
                'location' => null,
                'image_path' => 'images/projects/nepal_buddhist_association.png',
                'link' => '#khenpo-degree',
                'is_featured' => false,
                'published_at' => '2026-04-08',
            ]
        ];

        WisdomItem::truncate();
        foreach ($wisdomItems as $item) {
            WisdomItem::create($item);
        }

        // 7. Seed Projects from config
        \App\Models\Project::truncate();
        $projects = config('projects') ?? [];
        foreach ($projects as $slug => $project) {
            \App\Models\Project::create([
                'slug' => $slug,
                'title' => $project['title'],
                'badge' => $project['badge'] ?? null,
                'image' => $project['image'] ?? null,
                'tagline' => $project['tagline'] ?? null,
                'description' => $project['description'] ?? [],
                'details' => $project['details'] ?? [],
            ]);
        }

        // 8. Seed Blog Posts
        $this->call(BlogPostSeeder::class);
    }
}
