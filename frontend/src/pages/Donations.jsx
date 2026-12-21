import { useState } from 'react'
import { useT } from '../lib/i18n'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import NotFound from './NotFound'
import { nl2br } from '../lib/text'

// support-bia/donations.blade.php + its route closure (data: GET /api/v1/pages/donations)
const DONATIONS_CSS = `
.donations-hero { background: linear-gradient(135deg, #F8F2EA 0%, #EDE3D5 50%, #F0E8D8 100%); }
.section-label { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.2em; color: #D87C2E; text-transform: uppercase; }
.section-heading { font-family: 'Cormorant Garamond', serif; font-weight: 700; color: #2C2520; line-height: 1.15; }
.body-text { font-family: 'Inter', sans-serif; font-weight: 400; color: #5B524A; line-height: 1.75; }
.orange-divider { width: 60px; height: 2px; background: linear-gradient(to right, #D87C2E, rgba(216,124,46,0.2)); }
.bank-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(216,124,46,0.12);
    box-shadow: 0 4px 20px rgba(44, 37, 32, 0.02);
    transition: all 0.3s ease;
}
.bank-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(216, 124, 46, 0.06);
    border-color: rgba(216, 124, 46, 0.25);
}
.copy-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    background: #FFFBF7;
    border: 1px solid rgba(216, 124, 46, 0.2);
    border-radius: 6px;
    font-size: 11px;
    font-family: 'Inter', sans-serif;
    font-weight: 500;
    color: #D87C2E;
    cursor: pointer;
    transition: all 0.2s ease;
}
.copy-btn:hover {
    background: #D87C2E;
    color: #fff;
    border-color: #D87C2E;
}
`

const HIDE = { display: 'none' }
/** str_replace(' ', '', $iban) */
const noSpaces = (v) => String(v ?? '').split(' ').join('')

/** A bank card: x-data="{ copied: null }" shared by the card's copy buttons. */
function BankCard({ children }) {
  const [copied, setCopied] = useState(null)
  const t = useT()
  const CopyBtn = ({ id, text }) => (
    <button onClick={() => navigator.clipboard.writeText(String(text ?? '')).then(() => { setCopied(id); setTimeout(() => setCopied(null), 2000) })} className="copy-btn">
      <span style={copied !== id ? undefined : HIDE}>{t('site.donations_page.copy')}</span>
      <span style={copied === id ? undefined : HIDE} className="text-[#2c963f]">{t('site.donations_page.copied')}</span>
    </button>
  )
  return (
    <div className="bank-card p-8 flex flex-col justify-between">
      {children(CopyBtn)}
    </div>
  )
}

export default function Donations() {
  const t = useT()
  const { data, loading, error } = useApi('/pages/donations')
  const s = data?.settings

  useHead({ title: s?.hero_title, description: s?.hero_desc })

  if (error && error.status === 404) return <NotFound />
  if (loading || !s) return <div className="page-loading">…</div>

  return (
    <>
      <style>{DONATIONS_CSS}</style>

      {/* ─── HERO BANNER ─── */}
      <section className="donations-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 text-center relative overflow-hidden">
        <div className="absolute inset-0 pointer-events-none"></div>
        <div className="relative z-10 max-w-3xl mx-auto">
          <p className="section-label mb-2">{s.hero_label}</p>
          <h1 className="section-heading text-4xl sm:text-6xl mb-3">{s.hero_title} <span style={{ fontStyle: 'italic', color: '#D87C2E' }}>{s.hero_title_italic}</span></h1>
          <div className="orange-divider mx-auto mb-4"></div>
          <p className="body-text text-base sm:text-lg max-w-2xl mx-auto">{nl2br(s.hero_desc)}</p>
        </div>
      </section>

      {/* ─── INTRO SECTION ─── */}
      <section className="bg-[#FDFBF7] pt-6 pb-4 px-4">
        <div className="max-w-[1000px] mx-auto">
          <div className="bg-[#FFFBF7] rounded-3xl p-6 md:p-8 border border-[rgba(216,124,46,0.15)] relative overflow-hidden">
            <div className="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
              <span className="font-serif text-9xl text-[#D87C2E]">“</span>
            </div>
            <p className="font-cormorant text-2xl md:text-3xl font-medium text-[#2C2520] italic leading-relaxed mb-4">
              {nl2br(s.intro_quote)}
            </p>
            <div className="flex items-center gap-3">
              <div className="w-8 h-[1px] bg-[#D87C2E]"></div>
              <span className="font-inter text-xs font-semibold uppercase tracking-wider text-[#D87C2E]">{nl2br(s.intro_note)}</span>
            </div>
          </div>
        </div>
      </section>

      {/* ─── BANK DETAILS GRID ─── */}
      <section className="bg-[#FFFBF7] pt-4 pb-8 px-4 md:px-8">
        <div className="max-w-[1200px] mx-auto">
          <div className="text-center mb-6">
            <p className="section-label mb-2">{s.transfer_methods}</p>
            <h2 className="section-heading text-3xl sm:text-4xl mb-2">{s.bank_accounts}</h2>
            <div className="orange-divider mx-auto"></div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">

            {/* NEPAL */}
            <BankCard>{(CopyBtn) => (
              <div>
                <div className="flex items-center justify-between mb-6">
                  <div className="flex items-center gap-3">
                    <span className="text-3xl">🇳🇵</span>
                    <h3 className="font-cormorant text-2xl font-bold text-[#2C2520]">{s.nepal_country}</h3>
                  </div>
                  <span className="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{t('site.donations_page.local_int')}</span>
                </div>
                <dl className="space-y-4 font-inter text-sm">
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.nepal.acc_name_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.nepal_acc_name}</dd>
                  </div>
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.nepal.bank_name_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.nepal_bank_name}</dd>
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.nepal.acc_num_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1">{s.nepal_acc_num}</dd>
                    </div>
                    <CopyBtn id="acc" text={s.nepal_acc_num} />
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.nepal.swift_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1">{s.nepal_swift}</dd>
                    </div>
                    <CopyBtn id="swift" text={s.nepal_swift} />
                  </div>
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.nepal.address_label')}</dt>
                    <dd className="text-[#5B524A] mt-1">{nl2br(s.nepal_address_val)}</dd>
                  </div>
                </dl>
              </div>
            )}</BankCard>

            {/* SWITZERLAND */}
            <BankCard>{(CopyBtn) => (
              <div>
                <div className="flex items-center justify-between mb-6">
                  <div className="flex items-center gap-3">
                    <span className="text-3xl">🇨🇭</span>
                    <h3 className="font-cormorant text-2xl font-bold text-[#2C2520]">{s.swiss_country}</h3>
                  </div>
                  <span className="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{t('site.donations_page.europe')}</span>
                </div>
                <dl className="space-y-4 font-inter text-sm">
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.switzerland.holder_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.swiss_holder}</dd>
                  </div>
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.switzerland.bank_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.swiss_bank}</dd>
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.switzerland.iban_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1 text-xs break-all">{s.swiss_iban}</dd>
                    </div>
                    <CopyBtn id="iban" text={noSpaces(s.swiss_iban)} />
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.switzerland.acc_num_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1">{s.swiss_acc_num}</dd>
                    </div>
                    <CopyBtn id="acc" text={s.swiss_acc_num} />
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.switzerland.swift_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1">{s.swiss_swift}</dd>
                    </div>
                    <CopyBtn id="swift" text={s.swiss_swift} />
                  </div>
                </dl>
              </div>
            )}</BankCard>

            {/* GERMANY */}
            <BankCard>{(CopyBtn) => (
              <div>
                <div className="flex items-center justify-between mb-6">
                  <div className="flex items-center gap-3">
                    <span className="text-3xl">🇩🇪</span>
                    <h3 className="font-cormorant text-2xl font-bold text-[#2C2520]">{s.germany_country}</h3>
                  </div>
                  <span className="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{t('site.donations_page.europe')}</span>
                </div>
                <dl className="space-y-4 font-inter text-sm">
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.germany.assoc_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.germany_assoc}</dd>
                  </div>
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.germany.bank_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.germany_bank}</dd>
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.germany.iban_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1 text-xs break-all">{s.germany_iban}</dd>
                    </div>
                    <CopyBtn id="iban" text={noSpaces(s.germany_iban)} />
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.germany.bic_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1">{s.germany_bic}</dd>
                    </div>
                    <CopyBtn id="bic" text={s.germany_bic} />
                  </div>
                </dl>
              </div>
            )}</BankCard>

            {/* AUSTRIA */}
            <BankCard>{(CopyBtn) => (
              <div>
                <div className="flex items-center justify-between mb-6">
                  <div className="flex items-center gap-3">
                    <span className="text-3xl">🇦🇹</span>
                    <h3 className="font-cormorant text-2xl font-bold text-[#2C2520]">{s.austria_country}</h3>
                  </div>
                  <span className="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{t('site.donations_page.europe')}</span>
                </div>
                <dl className="space-y-4 font-inter text-sm">
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.austria.rep_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.austria_rep}</dd>
                    <dd className="text-xs text-[#8A7860] italic mt-0.5">{s.austria_rep_sub}</dd>
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.austria.email_label')}</dt>
                      <dd className="text-[#2C2520] font-medium mt-1">{s.austria_email}</dd>
                    </div>
                    <CopyBtn id="email" text={s.austria_email} />
                  </div>
                  <div>
                    <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.austria.acc_name_label')}</dt>
                    <dd className="text-[#2C2520] font-medium mt-1">{s.austria_acc_name}</dd>
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.austria.iban_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1 text-xs break-all">{s.austria_iban}</dd>
                    </div>
                    <CopyBtn id="iban" text={noSpaces(s.austria_iban)} />
                  </div>
                  <div className="flex justify-between items-start">
                    <div>
                      <dt className="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{t('site.donations_page.banks.austria.swift_label')}</dt>
                      <dd className="text-[#2C2520] font-mono font-medium mt-1">{s.austria_swift}</dd>
                    </div>
                    <CopyBtn id="swift" text={s.austria_swift} />
                  </div>
                </dl>
              </div>
            )}</BankCard>

          </div>
        </div>
      </section>

      {/* ─── BIA ABOUT INFO ─── */}
      <section className="bg-white pt-6 pb-10 px-4 md:px-8">
        <div className="max-w-[900px] mx-auto border-t border-[rgba(216,124,46,0.15)] pt-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-10 items-start">
            <div className="md:col-span-1">
              <h3 className="font-cormorant text-3xl font-bold text-[#2C2520] mb-4">{s.about_title}</h3>
              <div className="orange-divider"></div>
            </div>
            <div className="md:col-span-2 space-y-4">
              <p className="body-text text-sm">
                {nl2br(s.about_p1)}
              </p>
              <p className="body-text text-sm">
                {nl2br(s.about_p2)}
              </p>
            </div>
          </div>
        </div>
      </section>
    </>
  )
}
