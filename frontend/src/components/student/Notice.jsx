import { useT } from '../../lib/i18n'

// student/partials/notice.blade.php — pass the page's flash values: <Notice flash={flash} />
// (const [flash] = useState(() => takeFlash()) from lib/flash).
export default function Notice({ flash = {} }) {
  const t = useT()
  return (
    <>
      {flash.account_notice && (
        <div className="p-4 rounded-xl bg-[#FAF3EA] border border-[rgba(216,124,46,0.25)] text-sm text-[#4A4038] mb-6">{flash.account_notice}</div>
      )}
      {flash.sign_in_sent && (
        <div className="p-4 rounded-xl bg-[#FAF3EA] border border-[rgba(216,124,46,0.25)] text-sm text-[#4A4038] mb-6">
          {t('site.courses_page.sign_in_sent', { email: flash.sign_in_sent })}
        </div>
      )}
    </>
  )
}
