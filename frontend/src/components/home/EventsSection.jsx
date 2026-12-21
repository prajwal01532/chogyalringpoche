import { useEffect, useRef, useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../../lib/api'
import { useT } from '../../lib/i18n'
import { hoverStyle, useXShow } from './util'
import { nl2br } from '../../lib/text'

const MONTHS = [
  ['all', 'All Months'], ['January', 'January'], ['February', 'February'], ['March', 'March'], ['April', 'April'],
  ['May', 'May'], ['June', 'June'], ['July', 'July'], ['August', 'August'], ['September', 'September'],
  ['October', 'October'], ['November', 'November'], ['December', 'December'],
]

const PILL_STYLE = { fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.08em', textTransform: 'uppercase', cursor: 'pointer', display: 'flex', alignItems: 'center', gap: '6px' }

// hero.blade.php — Upcoming Sessions and Events (Hero.php: setMonth / setCategory / loadMoreEvents)
export default function EventsSection({ s, initial }) {
  const t = useT()
  const navigate = useNavigate()
  const [selectedCategory, setSelectedCategory] = useState('all')
  const [selectedMonth, setSelectedMonth] = useState('all')
  const [eventsLimit, setEventsLimit] = useState(2)
  const [list, setList] = useState(initial)
  const [open, setOpen] = useState(false)
  const dropdownRef = useRef(null)
  const reqId = useRef(0)
  const monthMenuStyle = useXShow(open)

  // A fresh page load (e.g. after a language change) resets the component, like Livewire
  useEffect(() => {
    setList(initial)
    setSelectedCategory('all')
    setSelectedMonth('all')
    setEventsLimit(2)
  }, [initial])

  // @click.outside="open = false"
  useEffect(() => {
    const onDoc = (e) => { if (dropdownRef.current && !dropdownRef.current.contains(e.target)) setOpen(false) }
    document.addEventListener('click', onDoc)
    return () => document.removeEventListener('click', onDoc)
  }, [])

  const load = (category, month, limit) => {
    const id = ++reqId.current
    setSelectedCategory(category)
    setSelectedMonth(month)
    setEventsLimit(limit)
    api.get('/home/events', { params: { category, month, limit } })
      .then((data) => { if (id === reqId.current) setList(data) })
      .catch(() => { /* keep the current list */ })
  }

  const setCategory = (category) => load(category.toLowerCase(), selectedMonth, 2)
  const setMonth = (month) => load(selectedCategory, month, 2)
  const loadMoreEvents = () => load(selectedCategory, selectedMonth, eventsLimit + 5)

  const pillClass = (cat) => 'px-3.5 py-1.5 rounded-full transition-all duration-200 ' + (selectedCategory === cat ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-transparent text-[#6B5F56] hover:text-[#D87C2E]')
  const events = list?.items || []

  return (
    <section className="relative bg-[#FDFBF7] pt-3 sm:pt-10 pb-2 sm:pb-10 px-4 sm:px-6 md:px-12 lg:px-16 overflow-hidden">

      {/* Prayer flags banner image */}
      <div className="absolute -top-4 sm:-top-8 left-0 pointer-events-none select-none z-10" style={{ width: '750px', height: '260px', opacity: 0.75 }}>
        <img src="/images/banner.png" alt="Tibetan Prayer Flags" style={{ width: '100%', height: '100%', objectFit: 'contain', objectPosition: 'left top' }} />
      </div>

      <div className="max-w-[1300px] mx-auto relative z-20">
        <div className="flex flex-col lg:flex-row gap-8 lg:gap-12">

          {/* Left Column: Heading and info (shifted DOWN with top padding) */}
          <div className="w-full lg:w-5/12 flex flex-col justify-between pt-6 sm:pt-12 pb-2 mb-4 lg:mb-0">
            <div>

              <h2 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(32px, 4vw, 44px)', fontWeight: 400, color: '#2C2520', lineHeight: 1.25 }} className="mb-2 sm:mb-4">
                {s.events_label} <span className="hidden lg:inline"><br /></span>{s.events_heading_line2}<br />
                <span style={{ color: '#D87C2E', fontStyle: 'italic' }}>{s.events_heading_highlight}</span>
              </h2>

              <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 400, lineHeight: 1.6, color: '#6B5F56', maxWidth: '320px' }} className="mb-3 sm:mb-6">
                {nl2br(s.events_subtext)}
              </p>
            </div>

            <div>
              <Link to="/events" style={{ display: 'inline-flex', alignItems: 'center', justifyContent: 'center', height: '40px', borderRadius: '20px', border: '1px solid rgba(216, 124, 46,0.4)', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase', transition: 'all 0.3s', padding: '0 20px' }} {...hoverStyle({ backgroundColor: '#D87C2E', color: '#FFF' }, { backgroundColor: 'transparent', color: '#D87C2E' })}>
                {s.events_button_text}
              </Link>
            </div>
          </div>

          {/* Right Column: Timeline and event cards */}
          <div className="w-full lg:w-7/12">

            {/* Filters Row */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[rgba(216, 124, 46,0.15)] pb-3 mb-6 sm:mb-8 gap-3">

              {/* Month Dropdown Select */}
              <div className="relative shrink-0" ref={dropdownRef}>
                <button
                  onClick={() => setOpen(!open)}
                  type="button"
                  style={{ display: 'flex', alignItems: 'center', gap: '8px', background: '#fff', padding: '6px 14px', borderRadius: '8px', border: '1px solid rgba(216, 124, 46,0.3)', fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 600, color: '#D87C2E', cursor: 'pointer' }}
                  className="shadow-sm hover:border-[#D87C2E] transition-all"
                >
                  <span className="text-[#8E7E73] font-normal text-xs">Month:</span>
                  <span>{selectedMonth === 'all' ? 'All Months' : selectedMonth}</span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" className={'transition-transform duration-200 ' + (open ? 'rotate-180' : '')}><polyline points="6 9 12 15 18 9" /></svg>
                </button>

                {/* Floating Month Menu */}
                <div
                  className="absolute left-0 top-full mt-2 w-44 bg-white rounded-xl shadow-xl border border-[#D87C2E]/20 py-2 z-50 max-h-60 overflow-y-auto"
                  style={monthMenuStyle}
                >
                  {MONTHS.map(([key, label]) => (
                    <button
                      key={key}
                      type="button"
                      onClick={() => { setMonth(key); setOpen(false) }}
                      className={'w-full text-left px-4 py-2 text-xs font-semibold transition-colors flex items-center justify-between ' + (selectedMonth === key ? 'text-[#D87C2E] bg-[#F8F2EA] font-bold' : 'text-[#6B5F56] hover:bg-[#F8F2EA]/50')}
                    >
                      <span>{label}</span>
                      {selectedMonth === key && (
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3"><polyline points="20 6 9 17 4 12" /></svg>
                      )}
                    </button>
                  ))}
                </div>
              </div>

              {/* Category Tags */}
              <div className="flex items-center gap-2 sm:gap-4 flex-wrap">
                {/* All Activity */}
                <button type="button" onClick={() => setCategory('all')} style={PILL_STYLE} className={pillClass('all')}>
                  {t('site.events.all_activity')}
                </button>
                {/* Yoga: lotus/person icon */}
                <button type="button" onClick={() => setCategory('yoga')} style={PILL_STYLE} className={pillClass('yoga')}>
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none"><path d="M6 4C6.39556 4 6.78224 3.8827 7.11114 3.66294C7.44004 3.44318 7.69638 3.13082 7.84776 2.76537C7.99913 2.39992 8.03874 1.99778 7.96157 1.60982C7.8844 1.22186 7.69392 0.865492 7.41421 0.585787C7.13451 0.306082 6.77814 0.115601 6.39018 0.0384303C6.00222 -0.0387401 5.60009 0.000866562 5.23463 0.152242C4.86918 0.303617 4.55682 0.559962 4.33706 0.88886C4.1173 1.21776 4 1.60444 4 2C4 2.53043 4.21071 3.03914 4.58579 3.41421C4.96086 3.78929 5.46957 4 6 4ZM6 1C6.19778 1 6.39112 1.05865 6.55557 1.16853C6.72002 1.27841 6.84819 1.43459 6.92388 1.61732C6.99957 1.80004 7.01937 2.00111 6.98079 2.19509C6.9422 2.38907 6.84696 2.56726 6.70711 2.70711C6.56725 2.84696 6.38907 2.9422 6.19509 2.98079C6.00111 3.01937 5.80004 2.99957 5.61732 2.92388C5.43459 2.84819 5.27841 2.72002 5.16853 2.55557C5.05865 2.39112 5 2.19778 5 2C5 1.73478 5.10536 1.48043 5.29289 1.29289C5.48043 1.10536 5.73478 1 6 1ZM12 5.5C12 5.63261 11.9473 5.75979 11.8536 5.85355C11.7598 5.94732 11.6326 6 11.5 6H6.5V7.67L9.69687 9.04063C9.7868 9.07915 9.86345 9.1432 9.91733 9.22485C9.97121 9.30651 9.99995 9.40217 10 9.5V12.5C10 12.6326 9.94732 12.7598 9.85355 12.8536C9.75979 12.9473 9.63261 13 9.5 13C9.36739 13 9.24021 12.9473 9.14645 12.8536C9.05268 12.7598 9 12.6326 9 12.5V9.83L6.09688 8.58563L1.33437 12.875C1.23575 12.9637 1.10593 13.0096 0.973484 13.0025C0.841036 12.9955 0.716807 12.9361 0.628125 12.8375C0.539443 12.7389 0.493573 12.6091 0.500606 12.4766C0.507638 12.3442 0.566998 12.2199 0.665625 12.1313L5.5 7.7775V6H0.5C0.367392 6 0.240215 5.94732 0.146447 5.85355C0.0526785 5.75979 0 5.63261 0 5.5C0 5.36739 0.0526785 5.24022 0.146447 5.14645C0.240215 5.05268 0.367392 5 0.5 5H11.5C11.6326 5 11.7598 5.05268 11.8536 5.14645C11.9473 5.24022 12 5.36739 12 5.5Z" fill="currentColor" /></svg>
                  {t('site.events.yoga')}
                </button>
                {/* Retreat: mountain/tent icon */}
                <button type="button" onClick={() => setCategory('retreat')} style={PILL_STYLE} className={pillClass('retreat')}>
                  <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none"><path d="M11.5581 7.08813C11.5075 7.05875 11.4519 7.03063 11.3944 7.00313C11.4519 6.97563 11.5075 6.9475 11.5581 6.91813C11.8447 6.75517 12.0963 6.53713 12.2983 6.27656C12.5003 6.01599 12.6488 5.71804 12.7351 5.39986C12.8215 5.08167 12.8441 4.74955 12.8016 4.4226C12.7591 4.09565 12.6524 3.78033 12.4875 3.49481C12.3227 3.20928 12.103 2.95918 11.8411 2.75891C11.5792 2.55864 11.2802 2.41215 10.9615 2.32788C10.6427 2.24361 10.3105 2.22322 9.9838 2.26788C9.65714 2.31254 9.34254 2.42138 9.05811 2.58812C9.00749 2.6175 8.95499 2.65062 8.90311 2.6875C8.90811 2.625 8.91124 2.5625 8.91124 2.5C8.91124 1.83696 8.64784 1.20107 8.179 0.732233C7.71016 0.263392 7.07428 0 6.41124 0C5.7482 0 5.11231 0.263392 4.64347 0.732233C4.17463 1.20107 3.91124 1.83696 3.91124 2.5C3.91124 2.55875 3.91124 2.62125 3.91936 2.6875C3.86749 2.65188 3.81499 2.6175 3.76436 2.58812C3.47993 2.42138 3.16533 2.31254 2.83867 2.26788C2.51201 2.22322 2.17974 2.24361 1.861 2.32788C1.54225 2.41215 1.24332 2.55864 0.981413 2.75891C0.719509 2.95918 0.499806 3.20928 0.334952 3.49481C0.170099 3.78033 0.0633508 4.09565 0.0208543 4.4226C-0.0216422 4.74955 0.000952125 5.08167 0.0873365 5.39986C0.173721 5.71804 0.322189 6.01599 0.524193 6.27656C0.726197 6.53713 0.977748 6.75517 1.26436 6.91813C1.31499 6.9475 1.37061 6.97563 1.42811 7.00313C1.37061 7.03063 1.31499 7.05875 1.26436 7.08813C0.977748 7.25108 0.726197 7.46912 0.524193 7.72969C0.322189 7.99026 0.173721 8.28821 0.0873365 8.60639C0.000952125 8.92458 -0.0216422 9.2567 0.0208543 9.58365C0.0633508 9.9106 0.170099 10.2259 0.334952 10.5114C0.499806 10.797 0.719509 11.0471 0.981413 11.2473C1.24332 11.4476 1.54225 11.5941 1.861 11.6784C2.17974 11.7626 2.51201 11.783 2.83867 11.7384C3.16533 11.6937 3.47993 11.5849 3.76436 11.4181C3.81499 11.3888 3.86749 11.3556 3.91936 11.3188C3.91436 11.3813 3.91124 11.4438 3.91124 11.5031C3.91124 12.1662 4.17463 12.8021 4.64347 13.2709C5.11231 13.7397 5.7482 14.0031 6.41124 14.0031C7.07428 14.0031 7.71016 13.7397 8.179 13.2709C8.64784 12.8021 8.91124 12.1662 8.91124 11.5031C8.91124 11.4444 8.90811 11.3819 8.90311 11.3188C8.95499 11.3544 9.00749 11.3888 9.05811 11.4181C9.43681 11.6375 9.8667 11.7531 10.3044 11.7531C10.5243 11.7528 10.7432 11.7238 10.9556 11.6669C11.4332 11.5389 11.8621 11.2721 12.1881 10.9003C12.5141 10.5285 12.7226 10.0684 12.787 9.57817C12.8515 9.08793 12.7692 8.58957 12.5505 8.14612C12.3317 7.70267 11.9864 7.33405 11.5581 7.08687V7.08813ZM4.91124 7.00313C4.91124 6.70645 4.99921 6.41644 5.16403 6.16977C5.32885 5.9231 5.56312 5.73084 5.83721 5.61731C6.1113 5.50377 6.4129 5.47407 6.70387 5.53195C6.99484 5.58983 7.26212 5.73269 7.4719 5.94246C7.68168 6.15224 7.82454 6.41952 7.88241 6.71049C7.94029 7.00146 7.91059 7.30306 7.79706 7.57715C7.68352 7.85124 7.49126 8.08551 7.24459 8.25033C6.99792 8.41515 6.70791 8.50313 6.41124 8.50313C6.01341 8.50313 5.63188 8.34509 5.35058 8.06379C5.06927 7.78248 4.91124 7.40095 4.91124 7.00313ZM9.55811 3.45375C9.72871 3.35526 9.91703 3.29133 10.1123 3.26562C10.3076 3.23991 10.5061 3.25292 10.6964 3.30391C10.8866 3.35489 11.065 3.44285 11.2213 3.56277C11.3776 3.68269 11.5087 3.83222 11.6072 4.00281C11.7057 4.17341 11.7696 4.36173 11.7953 4.55703C11.821 4.75233 11.808 4.95079 11.757 5.14106C11.706 5.33133 11.6181 5.5097 11.4982 5.66598C11.3782 5.82226 11.2287 5.95338 11.0581 6.05188C10.6662 6.27875 9.89499 6.435 8.86061 6.50125C8.75149 5.97209 8.47388 5.49253 8.06936 5.13438C8.64436 4.27063 9.16624 3.68062 9.55811 3.45375ZM6.41124 1.00312C6.80906 1.00312 7.19059 1.16116 7.4719 1.44246C7.7532 1.72377 7.91124 2.1053 7.91124 2.50312C7.91124 2.95563 7.66124 3.7025 7.20124 4.63188C6.68856 4.46021 6.13391 4.46021 5.62124 4.63188C5.16124 3.7025 4.91124 2.95563 4.91124 2.50312C4.91124 2.1053 5.06927 1.72377 5.35058 1.44246C5.63188 1.16116 6.01341 1.00312 6.41124 1.00312ZM1.21499 4.00313C1.31345 3.83246 1.44457 3.68287 1.60086 3.56289C1.75715 3.44291 1.93555 3.3549 2.12586 3.30388C2.31618 3.25286 2.51467 3.23984 2.71002 3.26556C2.90537 3.29127 3.09373 3.35522 3.26436 3.45375C3.65624 3.68062 4.17811 4.27063 4.75311 5.13438C4.34824 5.49302 4.0706 5.97329 3.96186 6.50313C2.92749 6.43688 2.15624 6.28063 1.76436 6.05438C1.59345 5.95591 1.44363 5.8247 1.32349 5.66827C1.20335 5.51183 1.11524 5.33323 1.06422 5.1427C1.01319 4.95217 1.00024 4.75344 1.02611 4.5579C1.05198 4.36235 1.11616 4.17383 1.21499 4.00313ZM3.26436 10.5525C2.91983 10.7514 2.51039 10.8053 2.12612 10.7023C1.74184 10.5994 1.41421 10.348 1.2153 10.0034C1.01639 9.65891 0.962486 9.24946 1.06546 8.86519C1.16842 8.48092 1.41983 8.15329 1.76436 7.95438C2.15624 7.7275 2.92749 7.57125 3.96186 7.505C4.07098 8.03416 4.34859 8.51372 4.75311 8.87187C4.17811 9.73562 3.65624 10.3256 3.26436 10.5525ZM6.41124 13.0031C6.01341 13.0031 5.63188 12.8451 5.35058 12.5638C5.06927 12.2825 4.91124 11.9009 4.91124 11.5031C4.91124 11.0506 5.16124 10.3038 5.62124 9.37438C6.13391 9.54604 6.68856 9.54604 7.20124 9.37438C7.66124 10.3038 7.91124 11.0506 7.91124 11.5031C7.91124 11.9009 7.7532 12.2825 7.4719 12.5638C7.19059 12.8451 6.80906 13.0031 6.41124 13.0031ZM11.6075 10.0031C11.509 10.1738 11.3779 10.3234 11.2216 10.4434C11.0653 10.5633 10.8869 10.6514 10.6966 10.7024C10.5063 10.7534 10.3078 10.7664 10.1125 10.7407C9.9171 10.715 9.72874 10.651 9.55811 10.5525C9.16624 10.3256 8.64436 9.73562 8.06936 8.87187C8.47423 8.51323 8.75187 8.03296 8.86061 7.50313C9.89499 7.56938 10.6662 7.72562 11.0581 7.95187C11.229 8.05034 11.3788 8.18155 11.499 8.33798C11.6191 8.49442 11.7072 8.67302 11.7583 8.86355C11.8093 9.05408 11.8222 9.25281 11.7964 9.44835C11.7705 9.6439 11.7063 9.83242 11.6075 10.0031ZM14.4967 4.2525C14.4991 5.43756 14.2589 6.61057 13.7911 7.69938C13.7364 7.81738 13.6378 7.90941 13.5164 7.95594C13.3949 8.00247 13.2601 7.99984 13.1405 7.9486C13.021 7.89736 12.9261 7.80156 12.876 7.68151C12.8259 7.56146 12.8246 7.42663 12.8723 7.30563C13.2843 6.34047 13.4967 5.30191 13.4967 4.2525C13.4967 3.20309 13.2843 2.16453 12.8723 1.19937C12.8442 1.13869 12.8285 1.07297 12.8262 1.00612C12.8239 0.93926 12.8351 0.872625 12.859 0.810157C12.883 0.747689 12.9192 0.690659 12.9656 0.642443C13.0119 0.594227 13.0675 0.555806 13.129 0.529455C13.1905 0.503104 13.2566 0.489358 13.3235 0.489033C13.3904 0.488708 13.4567 0.501809 13.5184 0.527561C13.5802 0.553313 13.6361 0.591192 13.6829 0.638954C13.7298 0.686717 13.7666 0.743393 13.7911 0.805625C14.2589 1.89443 14.4991 3.06744 14.4967 4.2525Z" fill="currentColor" /></svg>
                  Retreat
                </button>
                {/* Seminar: open book / speech icon */}
                <button type="button" onClick={() => setCategory('seminar')} style={PILL_STYLE} className={pillClass('seminar')}>
                  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="11" viewBox="0 0 15 11" fill="none"><path d="M7.99671 7.8575C8.78052 7.36932 9.38401 6.63913 9.71588 5.77742C10.0477 4.91571 10.0899 3.96936 9.83606 3.08153C9.58218 2.19371 9.04606 1.41273 8.30879 0.856736C7.57153 0.300745 6.67325 0 5.74984 0C4.82643 0 3.92814 0.300745 3.19088 0.856736C2.45362 1.41273 1.91749 2.19371 1.66362 3.08153C1.40974 3.96936 1.45193 4.91571 1.7838 5.77742C2.11566 6.63913 2.71915 7.36932 3.50296 7.8575C2.21234 8.28 1.05109 9.06938 0.117338 10.1806C0.0319712 10.2822 -0.00956708 10.4134 0.00186091 10.5456C0.0132889 10.6777 0.0767471 10.7999 0.178275 10.8853C0.279803 10.9707 0.411085 11.0122 0.54324 11.0008C0.675394 10.9894 0.797596 10.9259 0.882963 10.8244C2.13734 9.32688 3.86609 8.5025 5.74671 8.5025C7.62734 8.5025 9.35609 9.32688 10.6142 10.8244C10.6996 10.9259 10.8218 10.9894 10.9539 11.0008C11.0861 11.0122 11.2174 10.9707 11.3189 10.8853C11.4204 10.7999 11.4839 10.6777 11.4953 10.5456C11.5067 10.4134 11.4652 10.2822 11.3798 10.1806C10.4455 9.06938 9.28421 8.28 7.99671 7.8575ZM2.49671 4.2525C2.49671 3.60971 2.68732 2.98136 3.04444 2.4469C3.40155 1.91244 3.90913 1.49588 4.50299 1.24989C5.09685 1.00391 5.75032 0.939546 6.38076 1.06495C7.01119 1.19035 7.59029 1.49988 8.04481 1.9544C8.49933 2.40892 8.80886 2.98802 8.93427 3.61846C9.05967 4.24889 8.99531 4.90236 8.74932 5.49622C8.50334 6.09008 8.08678 6.59766 7.55232 6.95478C7.01786 7.31189 6.3895 7.5025 5.74671 7.5025C4.88506 7.50151 4.05899 7.15878 3.44971 6.5495C2.84043 5.94022 2.49771 5.11415 2.49671 4.2525ZM11.9567 1.6025C12.313 2.44055 12.4967 3.34185 12.4967 4.2525C12.4967 5.16315 12.313 6.06445 11.9567 6.9025C11.9182 6.99264 11.8541 7.06949 11.7724 7.12349C11.6906 7.1775 11.5947 7.20627 11.4967 7.20625C11.4139 7.20632 11.3325 7.18583 11.2596 7.14664C11.1867 7.10745 11.1246 7.05077 11.079 6.9817C11.0334 6.91262 11.0057 6.83331 10.9983 6.75087C10.9909 6.66844 11.0041 6.58546 11.0367 6.50938C11.3403 5.79568 11.4967 5.02807 11.4967 4.2525C11.4967 3.47693 11.3403 2.70932 11.0367 1.99562C10.9846 1.87363 10.983 1.73591 11.0325 1.61278C11.0819 1.48965 11.1782 1.39119 11.3001 1.33906C11.4221 1.28693 11.5599 1.2854 11.683 1.3348C11.8061 1.38421 11.9046 1.4805 11.9567 1.6025ZM14.4967 4.2525C14.4991 5.43756 14.2589 6.61057 13.7911 7.69938C13.7364 7.81738 13.6378 7.90941 13.5164 7.95594C13.3949 8.00247 13.2601 7.99984 13.1405 7.9486C13.021 7.89736 12.9261 7.80156 12.876 7.68151C12.8259 7.56146 12.8246 7.42663 12.8723 7.30563C13.2843 6.34047 13.4967 5.30191 13.4967 4.2525C13.4967 3.20309 13.2843 2.16453 12.8723 1.19937C12.8442 1.13869 12.8285 1.07297 12.8262 1.00612C12.8239 0.93926 12.8351 0.872625 12.859 0.810157C12.883 0.747689 12.9192 0.690659 12.9656 0.642443C13.0119 0.594227 13.0675 0.555806 13.129 0.529455C13.1905 0.503104 13.2566 0.489358 13.3235 0.489033C13.3904 0.488708 13.4567 0.501809 13.5184 0.527561C13.5802 0.553313 13.6361 0.591192 13.6829 0.638954C13.7298 0.686717 13.7666 0.743393 13.7911 0.805625C14.2589 1.89443 14.4991 3.06744 14.4967 4.2525Z" fill="currentColor" /></svg>
                  Seminar
                </button>
              </div>
            </div>

            {/* Timeline Container (Dynamic Events) */}
            {/* padding-left increased from 80px to 100px to add breathing room between the dotted line and the cards */}
            <div className="relative" style={{ paddingLeft: '100px' }}>

              {/* Vertical Timeline Line */}
              <div style={{ position: 'absolute', left: '74px', top: '16px', bottom: 0, width: 0, borderLeft: '2px dotted #D87C2E', opacity: 0.5 }}></div>

              {events.length > 0 ? events.map((event) => (
                <div className="relative mb-12" key={event.id}>
                  {/* Date Column */}
                  <div style={{ position: 'absolute', left: '-110px', top: '4px', display: 'flex', flexDirection: 'column', alignItems: 'center', width: '64px' }}>
                    <div style={{ background: '#fff', borderRadius: '8px', border: '1px solid rgba(216, 124, 46,0.15)', boxShadow: '0 2px 10px rgba(0,0,0,0.03)', padding: '8px', display: 'flex', flexDirection: 'column', alignItems: 'center', width: '100%' }}>
                      <span style={{ fontFamily: "'Inter', sans-serif", fontSize: '9px', fontWeight: 700, color: '#8E7E73', textTransform: 'uppercase' }}>{event.day}</span>
                      <span style={{ fontFamily: "'Inter', sans-serif", fontSize: '20px', fontWeight: 700, color: '#D87C2E', lineHeight: 1, marginTop: '4px' }}>{event.date}</span>
                    </div>
                  </div>
                  {/* Circle: recalculated so it lands on the dotted line (which sits at 74px from the padding edge) regardless of the container's padding-left value: 74px - 100px = -26px */}
                  <div style={{ position: 'absolute', left: 'calc(74px - 100px)', top: '22px', width: '10px', height: '10px', borderRadius: '50%', background: '#D87C2E', border: '2px solid #FDFBF7', boxShadow: '0 1px 4px rgba(0,0,0,0.1)', zIndex: 10, transform: 'translateX(-50%)' }}></div>
                  {/* Event Card (Compact Horizontal Layout: Image Left, Text Right) */}
                  <div className="bg-white rounded-xl p-3 sm:p-4 border border-[rgba(216, 124, 46,0.1)] shadow-[0_4px_24px_rgba(0,0,0,0.03)] hover:shadow-[0_8px_32px_rgba(216, 124, 46,0.06)] transition-all duration-300 flex flex-row items-center gap-3 sm:gap-4 cursor-pointer group" onClick={() => navigate(event.url)}>
                    {/* Left: Image Thumbnail */}
                    <div className="relative w-24 sm:w-36 h-24 sm:h-28 rounded-lg overflow-hidden shrink-0">
                      {event.image_url && (
                        <img src={event.image_url} alt={event.title} className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                      )}
                      <span style={{ position: 'absolute', top: '6px', left: '6px', background: '#2C2520', color: '#fff', fontFamily: "'Inter', sans-serif", fontSize: '7px', fontWeight: 700, textTransform: 'uppercase', padding: '2px 6px', borderRadius: '4px' }}>{event.category}</span>
                    </div>

                    {/* Right: Text & Details */}
                    <div className="flex flex-col justify-between flex-grow min-w-0 py-0.5">
                      <div>
                        <h4 style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 700, color: '#2C2520' }} className="group-hover:text-[#D87C2E] transition-colors duration-200 line-clamp-1">{event.title}</h4>
                        <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '12px', color: '#8E7E73', marginTop: '2px', lineHeight: 1.4 }} className="line-clamp-2">{nl2br(event.description)}</p>
                      </div>
                      <div className="flex items-center justify-between mt-2 flex-wrap gap-1.5">
                        <div style={{ display: 'flex', alignItems: 'center', gap: '4px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 500, color: '#6B5F56' }}>
                          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" style={{ color: '#D87C2E', flexShrink: 0 }}><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>
                          <span className="truncate max-w-[120px] sm:max-w-none">{event.location}</span>
                        </div>
                        <Link to={event.url} onClick={(e) => e.stopPropagation()} style={{ display: 'inline-flex', alignItems: 'center', gap: '4px', fontFamily: "'Inter', sans-serif", fontSize: '9px', fontWeight: 700, color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase' }} className="hover:gap-1.5 transition-all ml-auto">
                          {t('site.events.view_details')}
                          <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                        </Link>
                      </div>
                    </div>
                  </div>
                </div>
              )) : (
                <div className="text-center py-12">
                  <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', color: '#8E7E73' }}>{t('site.events.no_events')}</p>
                </div>
              )}

            </div>

            {/* View More Trigger */}
            {list?.has_more ? (
              <div className="flex justify-center mt-4 sm:mt-10">
                <button
                  onClick={loadMoreEvents}
                  type="button"
                  style={{ display: 'inline-flex', alignItems: 'center', gap: '6px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.15em', color: '#D87C2E', textTransform: 'uppercase', background: 'none', border: 'none', cursor: 'pointer', transition: 'color 0.3s' }}
                  {...hoverStyle({ color: '#8E7E73' }, { color: '#D87C2E' })}
                >
                  {t('site.events.view_more')}
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><polyline points="6 9 12 15 18 9" /></svg>
                </button>
              </div>
            ) : (
              <div className="flex justify-center mt-4 sm:mt-10">
                <Link to="/events" style={{ display: 'inline-flex', alignItems: 'center', gap: '6px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.15em', color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase', transition: 'color 0.3s' }} {...hoverStyle({ color: '#8E7E73' }, { color: '#D87C2E' })}>
                  VIEW ALL EVENTS
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </Link>
              </div>
            )}

          </div>

        </div>
      </div>

    </section>
  )
}
