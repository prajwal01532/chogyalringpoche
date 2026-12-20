import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import HeroSection from '../components/home/HeroSection'
import { LifeService, Guidance, ThinkFreely, Compassion } from '../components/home/Sections'
import EventsSection from '../components/home/EventsSection'
import { WisdomLibrary, DiveDeeper } from '../components/home/WisdomLibrary'
import { Newsletter, QuestionEverything } from '../components/home/Newsletter'

// welcome.blade.php → <livewire:components.hero /> (app/Livewire/Components/Hero.php)
// Data: GET /api/v1/pages/home (App\Http\Controllers\Api\V1\HomeController)
export default function Home() {
  useHead({})
  const { data, loading, error } = useApi('/pages/home')

  if (loading || error || !data) return <div className="page-loading">…</div>

  const s = data.settings
  return (
    <div className="w-full bg-[#FDFBF7]">
      <HeroSection s={s} />

      {/* A Life Dedicated to Compassion and Wisdom Section */}
      <LifeService s={s} />

      {/* Guidance for Everyday Life Section */}
      <Guidance s={s} cards={data.guidance_cards} />

      {/* Think Freely Quote Section */}
      <ThinkFreely s={s} />

      {/* Compassion in Action Section */}
      <Compassion s={s} featured={data.featured_initiative} initiatives={data.initiatives} />

      {/* Upcoming Sessions and Events Section */}
      <EventsSection s={s} initial={data.events} />

      {/* ─── WISDOM LIBRARY SECTION ─── */}
      <WisdomLibrary wisdom={data.wisdom} />

      {/* Dive Deeper Banner */}
      <DiveDeeper s={s} />

      {/* Stay Connected Section */}
      <Newsletter s={s} />

      {/* Gap between sections */}
      <div className="bg-[#FDFBF7]" style={{ height: '0px' }}></div>

      {/* Question Everything Quote Section */}
      <QuestionEverything s={s} />

    </div>
  )
}
