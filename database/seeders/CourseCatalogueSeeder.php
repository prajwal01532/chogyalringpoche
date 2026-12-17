<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

/**
 * The four $9.99 foundational courses from the Course Catalogue & Production Blueprint.
 *
 *   php artisan db:seed --class=CourseCatalogueSeeder
 *
 * Safe to run more than once:
 * - a course that already exists (found by keyword, slug or, for Tummo, by title) is never duplicated and keeps
 *   its title, text, cover and lessons; only the catalogue fields (price, keyword, PDF label, length) are updated;
 * - new courses are created without lessons. Mahasandhi (launch course #2) stays a draft until its videos are added;
 *   the other two are announced as "Coming soon" on the release cadence (one every ~4 weeks) and cannot be bought
 *   before their date, nor while they have no lessons.
 *
 * Runs from the console, so nothing is pushed to the live site automatically; use `php artisan site-sync:push`.
 */
class CourseCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->courses() as $def) {
            $course = Course::where('social_keyword', $def['catalogue']['social_keyword'])->first()
                ?? Course::where('slug', $def['slug'])->first()
                ?? (isset($def['match_title']) ? Course::where('title', 'like', $def['match_title'])->orderBy('id')->first() : null);

            if ($course) {
                $course->fill($def['catalogue'])->save();
                $this->command?->info("Updated catalogue fields: {$course->title}");
                continue;
            }

            Course::create(['slug' => $def['slug']] + $def['create'] + $def['catalogue']);
            $this->command?->info("Created: {$def['create']['title']}");
        }
    }

    private function courses(): array
    {
        $common = [
            'price' => 9.99,
            'currency' => 'USD',
        ];

        return [
            // 1. Tummo — launch course #1 (already on the site: only its catalogue fields are updated)
            [
                'slug' => 'foundations-of-tummo',
                'match_title' => '%Tummo%',
                'catalogue' => $common + [
                    'social_keyword' => 'TUMMO',
                    'duration' => '15 min',
                    'workbook_label' => '8-page PDF practice guide',
                ],
                'create' => [
                    'title' => 'Foundations of Tummo: Vase Breathing & Inner Fire',
                    'category' => 'Vajrayana',
                    'level' => 'beginner',
                    'image_path' => 'images/meditation-practice.png',
                    'excerpt' => 'A clear, structured introduction to Tummo, the Himalayan practice of inner heat. Learn the principles of vase breathing, the central channel and the inner flame through short animated lessons.',
                    'lessons_count' => 4,
                    'format' => 'online',
                    'is_active' => false,
                    'content' => $this->tummoContent(),
                ],
            ],

            // 2. Mahasandhi — launch course #2, a draft until its lessons are added
            [
                'slug' => 'introduction-to-mahasandhi',
                'catalogue' => $common + [
                    'social_keyword' => 'DZOGCHEN',
                    'duration' => '15 min',
                    'workbook_label' => '8-page PDF contemplation guide',
                ],
                'create' => [
                    'title' => 'Introduction to Mahasandhi: Resting in Natural Awareness',
                    'category' => 'Dzogchen',
                    'level' => 'beginner',
                    'image_path' => 'images/think-freely-bg.png',
                    'excerpt' => 'An accessible first step into Mahasandhi (Dzogchen), the Great Perfection. Through calm, open-sky contemplations, discover what it means to rest in awareness as it naturally is.',
                    'lessons_count' => 4,
                    'format' => 'online',
                    'is_active' => false,
                    'content' => $this->mahasandhiContent(),
                ],
            ],

            // 3. Subtle body — "coming soon", first release after the launch
            [
                'slug' => 'nadi-prana-bindu-subtle-body',
                'catalogue' => $common + [
                    'social_keyword' => 'NADI',
                    'duration' => '12 min',
                    'workbook_label' => '6-page illustrated PDF',
                ],
                'create' => [
                    'title' => 'Nadi, Prana & Bindu: Understanding the Subtle Body',
                    'category' => 'Vajrayana',
                    'level' => 'beginner',
                    'image_path' => 'images/philosophy-practice.png',
                    'excerpt' => 'Clean animated diagrams map the channels, winds and essence drops described in Vajrayana. Understand the subtle body that underlies Tummo and other completion-stage practices.',
                    'lessons_count' => 3,
                    'format' => 'online',
                    'release_date' => '2027-01-14',
                    'is_active' => true,
                    'content' => $this->subtleBodyContent(),
                ],
            ],

            // 4. Shamatha — "coming soon", next on the cadence
            [
                'slug' => 'shamatha-stillness',
                'catalogue' => $common + [
                    'social_keyword' => 'SHAMATHA',
                    'duration' => '16 min',
                    'workbook_label' => '7-day PDF practice tracker',
                ],
                'create' => [
                    'title' => 'Shamatha Stillness: Anchoring the Mind Before Insight',
                    'category' => 'Meditation',
                    'level' => 'beginner',
                    'image_path' => 'images/meditation-practice-2.png',
                    'excerpt' => 'Learn calm abiding, the foundation of every Buddhist meditation path. Four guided visual lessons and a 7-day tracker help you build a steady, daily practice.',
                    'lessons_count' => 4,
                    'format' => 'online',
                    'release_date' => '2027-02-11',
                    'is_active' => true,
                    'content' => $this->shamathaContent(),
                ],
            ],
        ];
    }

    private function traditionNote(): string
    {
        return '<p><em>This is an introduction to the principles of the practice. In the Vajrayana tradition, the full practice '
            . 'is received from a qualified teacher with the proper transmission; this course prepares you to understand '
            . 'and approach it.</em></p>';
    }

    private function tummoContent(): string
    {
        return <<<'HTML'
<h2>About this course</h2>
<p>Tummo (gtum mo), "inner heat", is one of the renowned completion-stage practices of the Himalayan Vajrayana tradition. This short course gives you a clear, structured introduction to its principles: how the breath, the channels and the inner flame work together, and why the practice is about transforming the mind, not producing heat.</p>
<h2>What you will learn</h2>
<ul>
<li>The view behind Tummo and its place on the Vajrayana path</li>
<li>The central channel (avadhuti) and the left and right channels</li>
<li>Vase breathing (kumbhaka): the gentle mechanics of drawing, holding and releasing the breath</li>
<li>Visualising the inner flame below the navel, and how to rest afterwards</li>
</ul>
<h2>What is included</h2>
<ul>
<li>4 animated lessons (15 minutes in total)</li>
<li>An 8-page PDF practice guide with diagrams and a simple daily routine</li>
</ul>
<h2>Please practise safely</h2>
<p>Breath retention should always be gentle and never forced. If you are pregnant, or have heart disease, high blood pressure, epilepsy, or a respiratory condition, consult a doctor first and keep to natural breathing.</p>
HTML . $this->traditionNote();
    }

    private function mahasandhiContent(): string
    {
        return <<<'HTML'
<h2>About this course</h2>
<p>Mahasandhi, known in Tibetan as Dzogchen, the "Great Perfection", points directly to the nature of mind: open, clear and aware, like the sky. This course is a calm, accessible first step. Through short contemplative lessons with slow, open-sky imagery, you will explore what it means to stop chasing thoughts and rest in awareness as it already is.</p>
<h2>What you will learn</h2>
<ul>
<li>The difference between ordinary mindfulness and Mahasandhi</li>
<li>Mind and the nature of mind: why thoughts are not the problem</li>
<li>Resting in natural awareness, using the sky as a support</li>
<li>Bringing short moments of open awareness into daily life</li>
</ul>
<h2>What is included</h2>
<ul>
<li>4 animated lessons (15 minutes in total)</li>
<li>An 8-page PDF contemplation guide with reflections for each lesson</li>
</ul>
HTML . $this->traditionNote();
    }

    private function subtleBodyContent(): string
    {
        return <<<'HTML'
<h2>About this course</h2>
<p>Many Vajrayana practices, Tummo among them, work with the subtle body: the channels (nadi), the winds or energies (prana) and the essence drops (bindu). These ideas are often confusing when only read about. This course uses clean, animated line diagrams to show how they fit together, so the practices that rely on them make sense.</p>
<h2>What you will learn</h2>
<ul>
<li>The three principal channels and the main chakras, or channel wheels</li>
<li>The five winds and how breath, mind and prana are connected</li>
<li>Bindu, the essence drops, and their role in the completion stage</li>
</ul>
<h2>What is included</h2>
<ul>
<li>3 animated diagram lessons (12 minutes in total)</li>
<li>A 6-page illustrated PDF to keep beside your practice</li>
</ul>
HTML . $this->traditionNote();
    }

    private function shamathaContent(): string
    {
        return <<<'HTML'
<h2>About this course</h2>
<p>Shamatha, "calm abiding", is the foundation of every Buddhist meditation path. Before insight can arise, the mind needs to settle. These four guided visual lessons teach you how to sit, where to place your attention, and how to work with dullness and agitation, so that a few minutes a day become a stable practice.</p>
<h2>What you will learn</h2>
<ul>
<li>Posture and the seven points of Vairochana</li>
<li>Anchoring attention on the breath and on a visual object</li>
<li>Recognising and gently correcting dullness and agitation</li>
<li>How calm abiding prepares the ground for insight (vipashyana)</li>
</ul>
<h2>What is included</h2>
<ul>
<li>4 guided visual lessons (16 minutes in total)</li>
<li>A 7-day PDF practice tracker to build a daily habit</li>
</ul>
HTML;
    }
}
