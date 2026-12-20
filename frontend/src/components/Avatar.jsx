// student/partials/avatar.blade.php — profile picture in a circle, or the first letter of the name.
export default function Avatar({ student, size, extra = {} }) {
  if (student?.avatar_url) {
    return (
      <img src={student.avatar_url} alt="" width={size} height={size}
        style={{ width: size + 'px', height: size + 'px', borderRadius: '9999px', objectFit: 'cover', flex: 'none', display: 'block', ...extra }} />
    )
  }
  return (
    <span aria-hidden="true"
      style={{ width: size + 'px', height: size + 'px', borderRadius: '9999px', flex: 'none', display: 'inline-flex', alignItems: 'center', justifyContent: 'center', background: '#EFE4D6', color: '#C36720', fontFamily: "'Inter', sans-serif", fontWeight: 700, fontSize: Math.round(size * 0.42) + 'px', ...extra }}>
      {student?.initial}
    </span>
  )
}
