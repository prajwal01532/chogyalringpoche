<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogPost;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        BlogPost::truncate();

        $posts = [
            [
                'title' => 'The Architecture of Stillness: Finding Space in a Chaotic World',
                'slug' => 'architecture-of-stillness-finding-space-in-chaotic-world',
                'category' => 'Mindfulness',
                'author' => 'Chogyal Rinpoche',
                'image_path' => 'images/meditation-practice.png',
                'excerpt' => 'In a world driven by constant acceleration, the practice of stillness is not a retreat from reality, but the ultimate act of clarity. Discover how to create space for your mind to breathe.',
                'content' => '<p>In our modern societies, we are continuously prompted to move, produce, and react. The mind becomes like a turbulent lake, stirred by the endless winds of notifications, expectations, and obligations. When the lake is turbulent, we cannot see the bottom. Only when the water becomes still does the depth reveal itself.</p><p>Stillness is not merely the absence of movement; it is the presence of clear awareness. It is the capacity to sit amidst the noise and remain anchored in the present moment. By cultivating just ten minutes of silence each morning, we create a sanctuary within ourselves.</p><p>To practice the architecture of stillness, start by observing your breath. Let go of the need to control or modify it. Simply witness the inhalation and exhalation. As thoughts arise, acknowledge them like clouds passing in the sky, and gently bring your focus back to the breath. Through consistency, the space between thoughts expands, revealing a profound sense of inner peace.</p>',
                'reading_time' => '6 min',
                'is_featured' => true,
                'published_at' => '2026-07-01',
                'is_active' => true,
            ],
            [
                'title' => 'Compassion in Action: Bridging Contemplative Wisdom with Social Impact',
                'slug' => 'compassion-in-action-bridging-contemplative-wisdom-with-social-impact',
                'category' => 'Social Action',
                'author' => 'Chogyal Rinpoche',
                'image_path' => 'images/compassion-practice.png',
                'excerpt' => 'How can ancient spiritual teachings inform our approach to modern humanitarian crises? Exploring the synergy between inner development and external service.',
                'content' => '<p>True compassion is not a passive sentiment. It is a dynamic force that compels us to act for the well-being of others. When we witness suffering, our natural human response is empathy. However, without training, empathy can lead to burnout. Compassion, on the other hand, is boundless because it is rooted in wisdom and selflessness.</p><p>At the BIA Foundation, we have sought to ground this philosophy in tangible work. By providing training and employment to people with disabilities in Nepal, we show that spiritual realization must go hand in hand with physical action. It is not enough to pray for others; we must become the hands and feet of our aspirations.</p><p>When you combine mindfulness with action, your daily work becomes a form of practice. Every interaction is an opportunity to express kindness, every challenge is a lesson in patience, and every success is a victory for the collective community.</p>',
                'reading_time' => '8 min',
                'is_featured' => false,
                'published_at' => '2026-07-05',
                'is_active' => true,
            ],
            [
                'title' => 'Buddhism Meets Analytical Psychology: The Union of Mind and Soul',
                'slug' => 'buddhism-meets-analytical-psychology-union-of-mind-and-soul',
                'category' => 'Psychology',
                'author' => 'Chogyal Rinpoche',
                'image_path' => 'images/philosophy-practice.png',
                'excerpt' => 'A deep dive into the fascinating parallels between Carl Jung’s analytical psychology and the Buddhist teachings on the nature of the mind.',
                'content' => '<p>For centuries, both Eastern and Western traditions have attempted to map the labyrinth of human consciousness. While Buddhism approaches the mind through introspection and meditation, Western psychology has developed analytical tools to explore the unconscious.</p><p>Carl Jung was deeply influenced by Eastern philosophy. His concept of the collective unconscious shares striking similarities with the Buddhist view of the storehouse consciousness (Alayavijnana). Both concepts recognize that we carry deep-seated archetypes and karmic tendencies that influence our behavior without our conscious awareness.</p><p>By bringing these two frameworks together, we can develop a more holistic path to healing. Integrating shadow work with loving-kindness meditation allows us to face our personal wounds with compassion, transforming psychological suffering into spiritual insight.</p>',
                'reading_time' => '10 min',
                'is_featured' => false,
                'published_at' => '2026-07-10',
                'is_active' => true,
            ],
            [
                'title' => 'The Art of Mindful Listening in a Divided World',
                'slug' => 'art-of-mindful-listening-in-divided-world',
                'category' => 'Mindfulness',
                'author' => 'Chogyal Rinpoche',
                'image_path' => 'images/meditation-practice-2.png',
                'excerpt' => 'In an era of polarized debates, listening has become a lost art. Learn how deep, compassionate listening can heal relationships and foster understanding.',
                'content' => '<p>We live in a world where everyone wants to speak, but few want to listen. Real communication is not about preparing your counterargument while the other person is talking. It is about offering your presence, without judgment or filters.</p><p>Mindful listening requires us to quiet our own internal monologue. It means listening not just to the words being spoken, but to the emotions and needs underlying those words. When we listen with a heart of compassion, we create a safe space for the speaker to express their truth.</p><p>Next time you find yourself in a difficult conversation, try to pause before responding. Take a conscious breath, notice any defensiveness arising within you, and focus entirely on understanding the other person\'s perspective. This simple shift can de-escalate conflict and pave the way for true connection.</p>',
                'reading_time' => '5 min',
                'is_featured' => false,
                'published_at' => '2026-07-12',
                'is_active' => true,
            ],
            [
                'title' => 'Transforming Anger: The Path of the Bodhisattva',
                'slug' => 'transforming-anger-path-of-the-bodhisattva',
                'category' => 'Buddhist Wisdom',
                'author' => 'Chogyal Rinpoche',
                'image_path' => 'images/projects/repa_retreat.png',
                'excerpt' => 'Anger is a powerful and destructive emotion, but it also contains the raw energy of clarity. Discover Buddhist methods for transforming anger into wisdom.',
                'content' => '<p>Anger is like a wild fire; it burns the forest of our positive karma and hurts those around us. Traditional Buddhist teachings compare anger to holding a hot coal with the intent of throwing it at someone else; you are the one who gets burned first.</p><p>However, suppressing anger is not the answer. Suppressed anger only festers and manifests as resentment or depression. Instead, the path of the Bodhisattva teaches us to look directly at the nature of anger. When we examine anger with mindfulness, we see that it is not solid. It is a temporary cloud of energy arising from unmet needs or perceived threats.</p><p>By applying the antidote of patience and meditating on loving-kindness, we can cool the flames of anger. We begin to understand that the person causing us harm is also suffering and acting out of ignorance. This realization transforms our anger into active compassion, allowing us to respond with wisdom rather than react blindly.</p>',
                'reading_time' => '7 min',
                'is_featured' => false,
                'published_at' => '2026-07-14',
                'is_active' => true,
            ],
            [
                'title' => 'Living from the Heart: Daily Rituals for Cultivating Loving-Kindness',
                'slug' => 'living-from-the-heart-daily-rituals-for-cultivating-loving-kindness',
                'category' => 'Compassion',
                'author' => 'Chogyal Rinpoche',
                'image_path' => 'images/chogyal-rinpoche-compassion.png',
                'excerpt' => 'A practical guide to incorporating Metta (loving-kindness) meditation into your daily routine to expand your capacity for love and acceptance.',
                'content' => '<p>Loving-kindness is the wish for all beings to be happy and free from suffering. It is not an abstract concept; it is a muscular habit of the heart that we must train daily. Just as we exercise our physical bodies, we must exercise our capacity for love.</p><p>A simple daily ritual is the Metta meditation. Sit comfortably, close your eyes, and generate a feeling of love and safety within yourself. Begin by wishing yourself well: "May I be happy, may I be healthy, may I live with ease." Then, gradually expand this wish to a loved one, a neutral person, a difficult person, and eventually to all sentient beings across the world.</p><p>When you start your day with this orientation, it alters how you view the world. The grocery clerk, the driver in traffic, and the difficult colleague are no longer obstacles; they are fellow travelers searching for happiness. Living from the heart shifts your entire life from a stance of self-protection to one of open contribution.</p>',
                'reading_time' => '6 min',
                'is_featured' => false,
                'published_at' => '2026-07-16',
                'is_active' => true,
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }
    }
}
