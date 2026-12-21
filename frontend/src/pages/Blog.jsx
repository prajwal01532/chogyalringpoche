import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { useT } from '../lib/i18n'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import { nl2br } from '../lib/text'

// livewire/blog.blade.php + app/Livewire/Blog.php (GET /api/v1/blogs)
export default function Blog() {
  const t = useT()
  useHead({
    title: 'Spiritual Blogs & Articles - Chogyal Rinpoche',
    description: 'Read inspiring blogs, essays, and spiritual articles on Buddhist philosophy, mind training, and active compassion by Chogyal Rinpoche.',
  })

  const [activeCategory, setCategory] = useState('all')
  const [search, setSearch] = useState('')
  // wire:model.live.debounce.300ms="search"
  const [debounced, setDebounced] = useState('')
  useEffect(() => {
    const id = setTimeout(() => setDebounced(search), 300)
    return () => clearTimeout(id)
  }, [search])

  const { data } = useApi('/blogs', { category: activeCategory, search: debounced })

  if (!data) return <div className="page-loading">…</div>

  const { featured, posts: gridPosts, categories } = data
  const pill = (active) => 'px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer ' + (active ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]')

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-4 md:py-20">
      <div className="max-w-[1200px] mx-auto px-4 sm:px-6">

        {/* Header & Search */}
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-8 pb-4 md:pb-12 border-b border-[rgba(44,37,32,0.08)]">
          <div>
            <span className="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase mb-1.5 md:mb-3">{t('site.blog_page.hero_label')}</span>
            <h1 className="font-['Cormorant_Garamond'] text-3xl md:text-6xl leading-[1.05] text-[#2C2520] font-medium">
              {t('site.blog_page.hero_title')} <span className="italic">{t('site.blog_page.hero_title_italic')}</span>
            </h1>
            <p className="text-xs sm:text-sm text-[#6B5F56] mt-2 md:mt-4 max-w-lg leading-relaxed">
              {t('site.blog_page.hero_desc')}
            </p>
          </div>

          {/* Beautiful Search Box */}
          <div className="w-full md:w-80 relative">
            <input
              type="text"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder={t('site.blog_page.search_placeholder')}
              className="w-full px-4 py-2 sm:py-3 pl-10 sm:pl-12 rounded-xl bg-white border border-[rgba(44,37,32,0.12)] text-xs sm:text-sm text-[#2C2520] placeholder-[#8A7860] focus:outline-none focus:border-[#D87C2E] focus:ring-1 focus:ring-[#D87C2E] transition-all"
            />
            <span className="absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 text-[#8A7860]">
              <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
          </div>
        </div>

        {/* Categories Selector */}
        <div className="flex flex-wrap gap-1.5 sm:gap-3 py-3 md:py-8 overflow-x-auto scrollbar-none">
          <button
            onClick={() => setCategory('all')}
            className={pill(activeCategory === 'all')}
          >
            {t('site.blog_page.all_articles')}
          </button>
          {categories.map((cat) => (
            <button
              key={cat.category}
              onClick={() => setCategory(cat.category)}
              className={pill(activeCategory === cat.category)}
            >
              {cat.name} <span className="text-[10px] opacity-70 ml-1">({cat.count})</span>
            </button>
          ))}
        </div>

        {/* Featured Post Section */}
        {featured && (
          <div className="mb-6 md:mb-16">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:gap-12 items-center bg-[#FAF8F5] rounded-2xl border border-[rgba(44,37,32,0.06)] p-3.5 md:p-8">
              {/* Image */}
              <div className="lg:col-span-7">
                <Link to={`/blogs/${featured.slug}`} className="block overflow-hidden rounded-xl aspect-[16/10] bg-[#2C2520] group shadow-sm">
                  <img
                    src={featured.image_url || undefined}
                    alt={featured.title}
                    className="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 opacity-90"
                  />
                </Link>
              </div>
              {/* Metadata & Details */}
              <div className="lg:col-span-5 flex flex-col justify-between h-full py-1">
                <div>
                  <div className="flex items-center gap-2.5 text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2 md:mb-4">
                    <span>{featured.category_name}</span>
                    <span className="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                    <span className="text-[#8A7860] lowercase">{featured.reading_time}</span>
                  </div>
                  <h2 className="font-['Cormorant_Garamond'] text-xl md:text-4xl leading-tight text-[#2C2520] font-medium hover:text-[#D87C2E] transition-colors mb-2 md:mb-4">
                    <Link to={`/blogs/${featured.slug}`}>{featured.title}</Link>
                  </h2>
                  <p className="text-xs sm:text-sm text-[#6B5F56] leading-relaxed mb-3 md:mb-6">
                    {nl2br(featured.excerpt)}
                  </p>
                </div>
                <div className="flex items-center justify-between border-t border-[rgba(44,37,32,0.08)] pt-2.5 md:pt-5">
                  <div className="flex items-center gap-2.5">
                    <div className="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#EAE3D8] flex items-center justify-center text-[10px] sm:text-[11px] font-bold text-[#D87C2E]">
                      CR
                    </div>
                    <div>
                      <p className="text-xs font-semibold text-[#2C2520]">{featured.author}</p>
                      <p className="text-[10px] text-[#8A7860]">{featured.date}</p>
                    </div>
                  </div>
                  <Link to={`/blogs/${featured.slug}`} className="inline-flex items-center gap-1.5 text-xs font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                    {t('site.blog_page.read_article')}
                    <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                  </Link>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* Secondary Grid */}
        {gridPosts.length > 0 ? (
          <div>
            <span className="block text-[10px] sm:text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-3 md:mb-8">{t('site.blog_page.latest_reflections')}</span>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
              {gridPosts.map((post) => (
                <article key={post.id} className="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                  <div>
                    {/* Post Image */}
                    {post.has_image && (
                      <Link to={`/blogs/${post.slug}`} className="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                        <img
                          src={post.image_url}
                          alt={post.title}
                          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90"
                        />
                      </Link>
                    )}

                    {/* Content */}
                    <div className="p-3.5 md:p-6">
                      <div className="flex items-center gap-2 text-[10px] sm:text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-1.5 md:mb-3">
                        <span>{post.category_name}</span>
                        <span className="w-1 h-1 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                        <span className="text-[#8A7860] lowercase">{post.reading_time}</span>
                      </div>
                      <h3 className="font-['Cormorant_Garamond'] text-lg sm:text-2xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-1.5 md:mb-3">
                        <Link to={`/blogs/${post.slug}`}>{post.title}</Link>
                      </h3>
                      <p className="text-xs text-[#6B5F56] leading-relaxed line-clamp-3">
                        {nl2br(post.excerpt)}
                      </p>
                    </div>
                  </div>

                  {/* Footer */}
                  <div className="px-3.5 pb-3.5 pt-2.5 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between">
                    <span className="text-[10px] text-[#8A7860] font-medium">{post.date}</span>
                    <Link to={`/blogs/${post.slug}`} className="inline-flex items-center gap-1 text-xs font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                      {t('site.blog_page.read')}
                      <svg viewBox="0 0 24 24" className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                    </Link>
                  </div>
                </article>
              ))}
            </div>
          </div>
        ) : !featured ? (
          /* Empty State */
          <div className="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
            <svg className="w-12 h-12 text-[#8A7860] mx-auto mb-4" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 12h-15m0 0l6.75 6.75M4.5 12l6.75-6.75" />
            </svg>
            <h3 className="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2">{t('site.blog_page.empty_title')}</h3>
            <p className="text-sm text-[#6B5F56]">{t('site.blog_page.empty_desc')}</p>
          </div>
        ) : null}

      </div>
    </div>
  )
}
