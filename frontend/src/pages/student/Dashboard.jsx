import { useEffect, useRef, useState } from 'react'
import { Link, Navigate, useLocation, useNavigate } from 'react-router-dom'
import { api } from '../../lib/api'
import { useAuth } from '../../lib/auth'
import { takeFlash } from '../../lib/flash'
import { useT } from '../../lib/i18n'
import { useApi } from '../../lib/useApi'
import { useHead } from '../../lib/useHead'
import Avatar from '../../components/Avatar'
import Notice from '../../components/student/Notice'
import CourseCard from '../../components/student/CourseCard'
import Field, { errorsFrom, rememberIntended } from '../../components/student/Field'

// resources/views/student/courses.blade.php (StudentDashboardController::dashboard, updateAccount, updateAvatar, removeAvatar)
const ICON = {
  grid: '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
  book: '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
  chat: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
  user: '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
  logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
  check: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
  clock: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
  chart: '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
  target: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
  calendar: '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
  compass: '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
  arrow: '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
}

function Svg({ name, size = 18 }) {
  return <svg viewBox="0 0 24 24" width={size} height={size} fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" dangerouslySetInnerHTML={{ __html: ICON[name] }} />
}

const DB_CSS = `
    .db { background: #F7F3EE; color: #2C2520; font-family: 'Inter', sans-serif; min-height: 70vh; }
    .db *, .db *::before, .db *::after { box-sizing: border-box; }
    .db h1, .db h2, .db h3, .db p { margin: 0; }
    .db-shell { max-width: 1440px; margin: 0 auto; padding: 16px; display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
    .db-muted { color: #8A7860; font-size: 13px; }
    .db-error { color: #B42318; font-size: 12px; margin: 0; }

    /* Cards & buttons */
    .db-card { background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 1px 2px rgba(44,37,32,0.04), 0 0 0 1px rgba(44,37,32,0.05); }
    .db-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; text-decoration: none; border: 0; cursor: pointer; white-space: nowrap; transition: background 0.2s, color 0.2s, border-color 0.2s; font-family: inherit; }
    .db-btn-primary { background: #D87C2E; color: #fff; }
    .db-btn-primary:hover { background: #C36720; }
    .db-btn-ghost { background: #fff; color: #6B5F56; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.14); }
    .db-btn-ghost:hover { color: #C36720; box-shadow: inset 0 0 0 1px #D87C2E; }
    .db-link { background: none; border: 0; padding: 0; color: #D87C2E; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; font-family: inherit; }
    .db-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .db-head h2 { font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 600; color: #2C2520; }
    .db-head-page { flex-wrap: wrap; }
    .db-head-link { display: inline-flex; align-items: center; gap: 6px; background: none; border: 0; padding: 0; margin: 0; font: inherit; color: inherit; cursor: pointer; }
    .db-head-link svg { color: #D87C2E; transition: transform 0.2s; }
    .db-head-link:hover { color: #C36720; }
    .db-head-link:hover svg { transform: translateX(3px); }
    .db-head-page h1 { font-family: 'Cormorant Garamond', serif; font-size: 34px; font-weight: 500; }

    /* Sidebar → tab bar on small screens */
    .db-side { display: flex; flex-direction: column; gap: 12px; }
    .db-me { display: none; }
    .db-menu { display: contents; }
    .db-nav { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px; padding: 6px; background: #fff; border-radius: 16px; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); scrollbar-width: none; }
    .db-nav::-webkit-scrollbar { display: none; }
    .db-nav-form { margin: 0; display: contents; }
    .db-nav button { position: relative; min-width: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; padding: 8px 4px; border: 0; border-radius: 12px; background: transparent; color: #6B5F56; font-size: 12px; font-weight: 500; cursor: pointer; font-family: inherit; white-space: nowrap; }
    .db-nav button span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
    .db-nav button:hover { color: #2C2520; background: #F7F3EE; }
    .db-nav button.is-active { background: #FAF0E4; color: #B9601C; font-weight: 600; }
    .db-count { font-style: normal; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; background: #D33A2C; color: #fff; font-size: 11px; font-weight: 700; line-height: 20px; text-align: center; }

    /* Main */
    .db-main { min-width: 0; }
    .db-overview { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
    .db-col, .db-rail { display: flex; flex-direction: column; gap: 16px; min-width: 0; }

    .db-hero { position: relative; overflow: hidden; border-radius: 18px; padding: 24px; color: #2C2520; background: #fff; box-shadow: 0 1px 2px rgba(44,37,32,0.04), 0 0 0 1px rgba(44,37,32,0.05); }
    .db-hero-text { position: relative; z-index: 1; max-width: 560px; }
    .db-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: 30px; font-weight: 500; line-height: 1.1; margin-bottom: 8px; overflow-wrap: anywhere; }
    .db-hero p { font-size: 15px; line-height: 1.5; margin-bottom: 16px; }
    .db-hero h1 { color: #2C2520 !important; }
    .db-hero p { color: #6B5F56 !important; }
    .db-hero-btn { display: inline-flex; align-items: center; gap: 8px; background: #D87C2E; color: #fff; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; transition: background 0.2s; }
    .db-hero-btn:hover { background: #C36720; }

    .db-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .db-stat { display: flex; align-items: center; gap: 10px; background: #fff; border-radius: 16px; padding: 12px; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); min-width: 0; }
    .db-stat[role="button"] { cursor: pointer; }
    .db-stat[role="button"]:hover { box-shadow: 0 0 0 1px #D87C2E; }
    .db-stat strong { display: block; font-size: 18px; font-weight: 700; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .db-stat > div { min-width: 0; }
    .db-stat > div span { display: block; font-size: 12px; color: #8A7860; line-height: 1.3; }
    /* At a glance: the four stats as even rows that fill the panel */
    .db-statcard .db-stats { flex: 1; min-height: 0; display: grid; grid-template-columns: minmax(0, 1fr); grid-auto-rows: 1fr; gap: 0; margin: 0 -20px -20px; }
    .db-statcard .db-stat { background: transparent; border-radius: 0; box-shadow: none; padding: 0 20px; }
    .db-statcard .db-stat + .db-stat { border-top: 1px solid rgba(44,37,32,0.07); }
    .db-statcard .db-stat[role="button"]:hover { box-shadow: none; background: #FAF6F0; }
    .db-stat-icon { flex: none; line-height: 0; width: 38px; height: 38px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; background: #FAF0E4; color: #D87C2E; }

    /* Course cards */
    .db-courses { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
    .db-course { display: flex; flex-direction: column; background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); transition: box-shadow 0.2s, transform 0.2s; }
    .db-course:hover { box-shadow: 0 10px 28px rgba(44,37,32,0.10), 0 0 0 1px rgba(44,37,32,0.05); transform: translateY(-2px); }
    .db-course-img { position: relative; display: block; aspect-ratio: 16 / 9; background: linear-gradient(135deg, #EFE4D6, #E2D2BE); margin: 10px 10px 0; border-radius: 12px; overflow: hidden; }
    .db-course-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .db-chip { position: absolute; left: 10px; top: 10px; background: rgba(255,255,255,0.94); color: #C36720; font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 4px 8px; border-radius: 6px; }
    .db-done-badge { position: absolute; right: 10px; top: 10px; width: 26px; height: 26px; border-radius: 9999px; background: #2F8F5B; color: #fff; display: inline-flex; align-items: center; justify-content: center; }
    .db-course-body { padding: 14px 16px 4px; flex: 1; }
    .db-course-body h3 { font-size: 16px; font-weight: 600; line-height: 1.35; margin-bottom: 4px; }
    .db-course-body h3 a { color: inherit; text-decoration: none; }
    .db-course-body h3 a:hover { color: #C36720; }
    .db-course-meta { font-size: 12px; color: #8A7860; margin-bottom: 12px !important; }
    .db-bar { height: 6px; border-radius: 9999px; background: #F1EAE0; overflow: hidden; }
    .db-bar span { display: block; height: 100%; border-radius: 9999px; background: #D87C2E; }
    .db-course-progress { display: flex; justify-content: space-between; gap: 8px; font-size: 12px; color: #6B5F56; margin-top: 6px; }
    .db-course-progress strong { color: #2C2520; }
    .db-course-sub { font-size: 12px; color: #8A7860; min-height: 18px; margin-top: 2px !important; }
    .db-course-access { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #8A7860; margin-top: 8px !important; }
    .db-course-access.is-warn { color: #B42318; }
    .db-course-actions { display: flex; gap: 8px; padding: 12px 16px 16px; }
    .db-course-actions .db-btn-primary { flex: 1; }

    .db-empty { display: flex; flex-direction: column; align-items: center; gap: 12px; text-align: center; background: #fff; border-radius: 18px; padding: 32px 20px; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); color: #6B5F56; font-size: 14px; }

    .db-reco { display: grid; gap: 12px; grid-template-columns: minmax(0, 1fr); }
    .db-reco-item { display: flex; align-items: center; gap: 12px; background: #fff; border-radius: 16px; padding: 10px; text-decoration: none; color: inherit; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); min-width: 0; }
    .db-reco-item:hover { box-shadow: 0 0 0 1px #D87C2E; }
    .db-reco-item img { flex: none; width: 56px; height: 56px; border-radius: 12px; object-fit: cover; }
    .db-reco-item div { min-width: 0; }
    .db-reco-item strong { display: block; font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .db-reco-item div span { display: block; font-size: 12px; color: #8A7860; }

    /* Right column */
    .db-ring { display: flex; justify-content: center; padding: 4px 0 8px; }
    .db-ring svg { width: 180px; height: 180px; }
    .db-ring-fill { animation: db-ring-in 0.9s ease-out; }
    @keyframes db-ring-in { from { stroke-dashoffset: var(--db-circ); } }
    .db-ring-num { font-size: 30px; font-weight: 700; fill: #2C2520; font-family: 'Inter', sans-serif; }
    .db-ring-sub { font-size: 10px; fill: #8A7860; text-transform: uppercase; letter-spacing: 0.08em; font-family: 'Inter', sans-serif; }
    .db-legend { list-style: none; padding: 12px 0 0; margin: 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-top: 1px solid rgba(44,37,32,0.06); }
    .db-legend li { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 2px; }
    .db-legend li + li { border-left: 1px solid rgba(44,37,32,0.06); }
    .db-legend strong { font-size: 18px; font-weight: 700; }
    .db-legend span { font-size: 11px; color: #8A7860; }
    /* At a glance + Learning progress + Coming soon: one size on every screen */
    .db { --db-panel-h: 384px; --db-panel-w: 300px; }
    .db-panel { height: var(--db-panel-h); display: flex; flex-direction: column; overflow: hidden; }
    /* Orange title band */
    .db-head-band { flex: none; margin: -20px -20px 18px; padding: 14px 20px; background: #fff; border-bottom: 1px solid rgba(44,37,32,0.07); }
    .db-head-band h2 { display: flex; align-items: center; gap: 10px; color: #2C2520 !important; font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 600; letter-spacing: 0; }
    .db-head-band h2 svg { flex: none; width: 30px; height: 30px; padding: 6px; border-radius: 9px; background: #FAF0E4; color: #D87C2E; }
    .db-panel .db-ring { flex: 1; min-height: 0; align-items: center; padding: 0; }
    .db-panel .db-ring svg { width: auto; height: 100%; max-height: 180px; max-width: 100%; }
    .db-panel .db-legend { flex: none; }
    .db-rail-note { flex: none; text-align: center; font-size: 12px; color: #6B5F56; margin-top: 12px !important; }
    /* Coming soon: the list scrolls inside the panel when it is long */
    .db-panel .db-soon { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; margin: 0 -8px -8px; padding: 0 8px 8px; scrollbar-width: thin; scrollbar-color: #E4D6C4 transparent; }
    /* Narrow panels (three across on a tablet): drop the list icons so titles have room */
    .db-panel { container-type: inline-size; }
    @container (max-width: 270px) {
        .db-soon .db-stat-icon { display: none; }
        .db-soon a { padding: 10px 12px; }
        .db-soon strong { font-size: 13px; }
        .db-legend span { font-size: 10px; }
    }
    .db-panel > .db-muted { flex: 1; display: flex; align-items: center; justify-content: center; text-align: center; }

    /* Continue learning strip */
    .db-strip-nav { display: flex; align-items: center; gap: 8px; }
    .db-arrow { width: 34px; height: 34px; border-radius: 9999px; border: 0; background: #fff; color: #C36720; box-shadow: 0 0 0 1px rgba(44,37,32,0.10); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s, color 0.2s, opacity 0.2s; }
    .db-arrow:first-child svg { transform: rotate(180deg); }
    .db-arrow:hover:not(:disabled) { background: #D87C2E; color: #fff; }
    .db-arrow:disabled { opacity: 0.35; cursor: default; }
    .db-strip-wrap { position: relative; }
    .db-strip-wrap::before, .db-strip-wrap::after { content: ''; position: absolute; top: 0; bottom: 14px; width: 28px; z-index: 2; pointer-events: none; opacity: 0; transition: opacity 0.2s; }
    .db-strip-wrap::before { left: 0; background: linear-gradient(90deg, #F7F3EE, rgba(247,243,238,0)); }
    .db-strip-wrap::after { right: 0; background: linear-gradient(270deg, #F7F3EE, rgba(247,243,238,0)); }
    .db-strip-wrap.fade-l::before, .db-strip-wrap.fade-r::after { opacity: 1; }
    .db-strip-track { display: flex; gap: 16px; overflow-x: auto; overflow-y: hidden; overscroll-behavior-x: contain; padding: 4px 2px 14px; margin: -4px -2px 0; scroll-padding: 2px; scrollbar-width: thin; scrollbar-color: #E4D6C4 transparent; outline: none; }
    .db-strip-track::-webkit-scrollbar { height: 6px; }
    .db-strip-track::-webkit-scrollbar-thumb { background: #E4D6C4; border-radius: 9999px; }
    .db-strip-track > .db-course { flex: 0 0 min(84%, 300px); }
    .db-strip-track > .db-course:hover { transform: none; }
    @media (hover: none) { .db-strip-track { scroll-snap-type: x mandatory; } .db-strip-track > .db-course { scroll-snap-align: start; } }

    .db-soon { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
    .db-soon a { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 14px; background: #FAF6F0; text-decoration: none; color: inherit; }
    .db-soon a:hover { background: #F6ECDF; }
    .db-soon .db-stat-icon { background: #fff; width: 40px; height: 40px; }
    .db-soon div { min-width: 0; }
    .db-soon strong { display: block; font-size: 14px; font-weight: 600; overflow-wrap: anywhere; }
    .db-soon div span { display: block; font-size: 12px; color: #8A7860; }

    .db-ended { list-style: none; margin: 0; padding: 8px 20px; }
    .db-ended li { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; padding: 12px 0; border-bottom: 1px solid rgba(44,37,32,0.06); }
    .db-ended li:last-child { border-bottom: 0; }
    .db-ended strong { flex: 1 1 100%; min-width: 0; font-size: 14px; font-weight: 600; }
    .db-ended span { font-size: 12px; color: #8A7860; }

    /* Account: the photo card and the form card are the same size, side by side */
    .db-account { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); align-items: stretch; }
    .db-account > .db-card { display: flex; flex-direction: column; min-height: 460px; overflow: hidden; }
    .db-profile-body { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 6px; padding: 8px 0; }
    .db-profile-body > strong { font-size: 18px; font-weight: 600; margin-top: 8px; }
    .db-profile-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; margin: 12px 0 6px; }
    .db-profile-actions form { margin: 0; }
    .db-form { display: grid !important; gap: 18px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); align-content: start; }
    .db-form .db-head-band { margin-bottom: 2px; }
    .db-form-full { grid-column: 1 / -1; }

    /* ≥ 640px: phones in landscape, small tablets */
    @media (min-width: 640px) {
        .db-shell { padding: 24px; gap: 20px; }
        .db-stats { grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; }
        .db-stat { padding: 14px; }
        .db-stat strong { font-size: 20px; }
        .db-courses { grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        .db-reco { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .db-nav button { flex-direction: row; gap: 8px; padding: 10px 12px; font-size: 14px; }
        .db-ended strong { flex: 1; min-width: 160px; }
        .db-hero h1 { font-size: 36px; }
        .db-hero { padding: 32px; }
    }
    /* ≥ 768px: tablets — Learning progress and Coming soon side by side */
    @media (min-width: 768px) {
        .db-rail { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    /* Laptops: the two right-hand boxes keep the same width as At a glance */
    @media (min-width: 1024px) and (max-width: 1279px) {
        .db-rail { grid-template-columns: repeat(2, var(--db-panel-w)); }
    }
    /* ≥ 900px: account page — photo beside the form */
    @media (min-width: 900px) {
        .db-account { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    /* ≥ 1024px: laptops — real sidebar */
    @media (min-width: 1024px) {
        .db-shell { grid-template-columns: var(--db-panel-w) minmax(0, 1fr); padding: 28px; gap: 24px; }
        .db-side { align-self: start; }
        .db-me { display: flex; align-items: center; gap: 12px; padding: 6px 4px 10px; }
        .db-me div { min-width: 0; }
        .db-me strong { display: block; font-size: 15px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .db-me span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .db-side { gap: 16px; }
        .db-nav button.is-active { box-shadow: inset 3px 0 0 #D87C2E; }
        .db-menu { display: flex; flex-direction: column; height: var(--db-panel-h); background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 1px 2px rgba(44,37,32,0.04), 0 0 0 1px rgba(44,37,32,0.05); }
        .db-menu .db-me { flex: none; padding: 0 20px; height: 58px; background: #fff; border-bottom: 1px solid rgba(44,37,32,0.07); }
        .db-nav { flex: 1; min-height: 0; display: grid; grid-template-columns: minmax(0, 1fr); grid-auto-rows: 1fr; gap: 6px; padding: 12px; box-shadow: none; border-radius: 0; }
        .db-nav button { width: 100%; height: 100%; justify-content: flex-start; padding: 0 16px; font-size: 15px; }
        .db-hero h1 { font-size: 40px; }
        .db-courses-wide { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
    }
    /* ≥ 1280px: large laptops, desktops — sidebar · main · right column */
    @media (min-width: 1280px) {
        .db-overview { grid-template-columns: minmax(0, 1fr) var(--db-panel-w); gap: 24px; align-items: start; }
        .db-rail { display: flex; }
    }
`

const hidden = (show) => (show ? undefined : { display: 'none' })

/** My courses: a strip that scrolls sideways on its own (wheel, trackpad, swipe or arrows) */
function CourseStrip({ data, go, t }) {
  const track = useRef(null)
  const [atStart, setAtStart] = useState(true)
  const [atEnd, setAtEnd] = useState(true)
  const active = data.active

  const upd = () => {
    const e = track.current
    if (!e) return
    setAtStart(e.scrollLeft <= 2)
    setAtEnd(e.scrollLeft + e.clientWidth >= e.scrollWidth - 2)
  }
  const by = (dir) => { const e = track.current; e.scrollBy({ left: dir * e.clientWidth * 0.85, behavior: 'smooth' }) }

  useEffect(() => {
    const e = track.current
    upd()
    if (!e) return
    const ro = new ResizeObserver(() => upd())
    ro.observe(e)
    // Not passive, so it can stop the page scrolling while the strip moves (like Alpine's @wheel)
    const wheel = (ev) => {
      const max = e.scrollWidth - e.clientWidth
      if (max <= 0 || Math.abs(ev.deltaY) <= Math.abs(ev.deltaX)) return
      if ((ev.deltaY < 0 && e.scrollLeft <= 0) || (ev.deltaY > 0 && e.scrollLeft >= max - 1)) return
      ev.preventDefault()
      e.scrollLeft += ev.deltaY
    }
    e.addEventListener('wheel', wheel, { passive: false })
    return () => { ro.disconnect(); e.removeEventListener('wheel', wheel) }
  }, [active.length])

  return (
    <section className="db-strip">
      <div className="db-head">
        <h2><button type="button" className="db-head-link" onClick={() => go('courses')}>{t('site.dashboard.nav_courses')} <Svg name="arrow" size={15} /></button></h2>
        <div className="db-strip-nav">
          {active.length > 1 && (
            <>
              <button type="button" className="db-arrow" onClick={() => by(-1)} disabled={atStart} aria-label="Previous"><Svg name="arrow" size={16} /></button>
              <button type="button" className="db-arrow" onClick={() => by(1)} disabled={atEnd} aria-label="Next"><Svg name="arrow" size={16} /></button>
            </>
          )}
          {active.length > 2 && (
            <button type="button" className="db-link" onClick={() => go('courses')}>{t('site.dashboard.view_all')}</button>
          )}
        </div>
      </div>
      {active.length === 0 ? (
        <div className="db-empty">
          <span className="db-stat-icon"><Svg name="book" size={22} /></span>
          <p>{t('site.courses_page.my_courses_empty')}</p>
          <Link to="/courses" className="db-btn db-btn-primary">{t('site.courses_page.explore_all')}</Link>
        </div>
      ) : (
        <div className={'db-strip-wrap' + (!atStart ? ' fade-l' : '') + (!atEnd ? ' fade-r' : '')}>
          <div className="db-strip-track" ref={track} onScroll={upd} tabIndex="0" aria-label={t('site.dashboard.nav_courses')}>
            {active.map((c) => (
              <CourseCard key={c.slug} c={c} />
            ))}
          </div>
        </div>
      )}
    </section>
  )
}

export default function Dashboard() {
  const t = useT()
  const navigate = useNavigate()
  const location = useLocation()
  const { student: authStudent, ready, setStudent, signOut } = useAuth()
  const { data, error, reload } = useApi(ready && authStudent ? '/me/dashboard' : null)
  const [flash, setFlashState] = useState(() => takeFlash())
  const [tab, setTab] = useState(() => {
    const h = window.location.hash.replace('#', '')
    return ['courses', 'account'].includes(h) ? h : 'overview'
  })
  const [errors, setErrors] = useState({})
  const [name, setName] = useState(null)
  const [currentPassword, setCurrentPassword] = useState('')
  const [password, setPassword] = useState('')
  const [passwordConfirmation, setPasswordConfirmation] = useState('')
  const [uploading, setUploading] = useState(false)
  const [busy, setBusy] = useState(false)
  const fileRef = useRef(null)

  useHead({ title: t('site.account.dashboard_title'), description: t('site.account.dashboard_title') })

  // old('name', $student->name)
  useEffect(() => { if (data && name === null) setName(data.student.name || '') }, [data]) // eslint-disable-line react-hooks/exhaustive-deps

  const go = (next) => { setTab(next); window.history.replaceState(window.history.state, '', '#' + next); window.scrollTo({ top: 0, behavior: 'smooth' }) }

  if (ready && !authStudent) {
    rememberIntended(location.pathname)
    return <Navigate to="/my-courses/sign-in" replace />
  }
  if (!data) {
    if (error && error.status !== 401) return <div className="page-loading">{error.message}</div>
    return <div className="page-loading">…</div>
  }

  const student = data.student
  const stats = data.stats

  // Like the redirect to /my-courses#account after a form: notice on top, the account tab in view
  const afterSave = (res) => {
    setErrors({})
    setFlashState({ account_notice: res.account_notice })
    setStudent(res.student)
    reload()
    setTab('account')
    window.history.replaceState(window.history.state, '', '#account')
    window.requestAnimationFrame(() => document.getElementById('account')?.scrollIntoView())
  }
  const afterError = (err, field) => {
    setErrors(errorsFrom(err, field))
    setFlashState({})
    setTab('account')
    window.history.replaceState(window.history.state, '', '#account')
  }

  const uploadAvatar = async (e) => {
    const input = e.currentTarget
    if (!input.files.length) return
    setUploading(true)
    const form = new FormData()
    form.append('avatar', input.files[0])
    try {
      afterSave(await api.post('/me/avatar', form))
    } catch (err) {
      afterError(err, 'avatar')
    } finally {
      setUploading(false)
      if (fileRef.current) fileRef.current.value = ''
    }
  }

  const removeAvatar = async (e) => {
    e.preventDefault()
    try { afterSave(await api.post('/me/avatar/remove')) } catch (err) { afterError(err, 'avatar') }
  }

  const saveAccount = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      afterSave(await api.post('/me/account', { name, current_password: currentPassword, password, password_confirmation: passwordConfirmation }))
    } catch (err) {
      afterError(err, 'name')
    } finally {
      setCurrentPassword('')
      setPassword('')
      setPasswordConfirmation('')
      setBusy(false)
    }
  }

  const doSignOut = async (e) => {
    e.preventDefault()
    await signOut()
    navigate('/courses')
  }

  const statRows = [
    ['book', t('site.account.stat_courses'), stats.courses, null],
    ['check', t('site.account.stat_lessons_done'), stats.lessons_done, null],
    ['clock', t('site.account.stat_time_left'), stats.time_left, null],
    ['chat', t('site.account.stat_unread'), stats.unread, 'chat'],
  ]

  return (
    <div className="db">
      <div className="db-shell">

        {/* ───────────── Sidebar (tabs on phones) ───────────── */}
        <aside className="db-side">
          {/* Profile + menu: on laptops a box the same size as the others, so the left boxes line up with the right ones */}
          <div className="db-menu">
            <div className="db-me">
              <Avatar student={student} size={44} />
              <div>
                <strong>{student.display_name}</strong>
                <span>{student.email}</span>
              </div>
            </div>

            <nav className="db-nav" aria-label={t('site.account.dashboard_title')}>
              <button type="button" onClick={() => go('overview')} className={tab === 'overview' ? 'is-active' : undefined}><Svg name="grid" /><span>{t('site.dashboard.nav_overview')}</span></button>
              <button type="button" onClick={() => go('courses')} className={tab === 'courses' ? 'is-active' : undefined}><Svg name="book" /><span>{t('site.dashboard.nav_courses')}</span></button>
              <button type="button" onClick={() => go('account')} className={tab === 'account' ? 'is-active' : undefined}><Svg name="user" /><span>{t('site.dashboard.nav_account')}</span></button>
              <form method="POST" onSubmit={doSignOut} className="db-nav-form">
                <button type="submit"><Svg name="logout" /><span>{t('site.courses_page.sign_out')}</span></button>
              </form>
            </nav>
          </div>

          {/* At a glance */}
          <section className="db-card db-panel db-statcard">
            <div className="db-head db-head-band"><h2><Svg name="target" size={18} /><span>{t('site.dashboard.at_a_glance')}</span></h2></div>
            <div className="db-stats">
              {statRows.map(([statIcon, statLabel, statValue, action]) => (
                <div key={statIcon} className="db-stat" {...(action ? {
                  role: 'button', tabIndex: 0,
                  onClick: () => window.dispatchEvent(new CustomEvent('open-chat')),
                  onKeyDown: (e) => { if (e.key === 'Enter') e.currentTarget.click() },
                } : {})}>
                  <span className="db-stat-icon"><Svg name={statIcon} size={20} /></span>
                  <div>
                    <strong>{statValue}</strong>
                    <span>{statLabel}</span>
                  </div>
                </div>
              ))}
            </div>
          </section>
        </aside>

        {/* ───────────── Main ───────────── */}
        <main className="db-main">
          <Notice flash={flash} />

          {/* ═════ Overview ═════ */}
          <div style={hidden(tab === 'overview')} className="db-overview">
            <div className="db-col">
              {/* Welcome */}
              <section className="db-hero">
                <div className="db-hero-text">
                  <h1>{t('site.account.hello', { name: student.display_name })}</h1>
                  {data.continue ? (
                    <>
                      <p>{t('site.dashboard.hero_continue', { course: data.continue.title })}</p>
                      <Link to={'/courses/' + data.continue.slug + '#lessons'} className="db-hero-btn">{t('site.dashboard.continue_learning')} <Svg name="arrow" size={14} /></Link>
                    </>
                  ) : data.active.length > 0 ? (
                    <>
                      <p>{t('site.dashboard.hero_all_done')}</p>
                      <Link to="/courses" className="db-hero-btn">{t('site.courses_page.explore_all')} <Svg name="arrow" size={14} /></Link>
                    </>
                  ) : (
                    <>
                      <p>{t('site.dashboard.hero_start')}</p>
                      <Link to="/courses" className="db-hero-btn">{t('site.courses_page.explore_all')} <Svg name="arrow" size={14} /></Link>
                    </>
                  )}
                </div>
              </section>

              {/* My courses: a strip that scrolls sideways on its own (wheel, trackpad, swipe or arrows) */}
              <CourseStrip data={data} go={go} t={t} />

              {/* Discover */}
              {data.recommended.length > 0 && (
                <section>
                  <div className="db-head">
                    <h2>{t('site.dashboard.recommended')}</h2>
                    <Link to="/courses" className="db-link">{t('site.dashboard.view_all')}</Link>
                  </div>
                  <div className="db-reco">
                    {data.recommended.map((r) => (
                      <Link key={r.slug} to={'/courses/' + r.slug} className="db-reco-item">
                        {r.image_url ? (
                          <img src={r.image_url} alt="" loading="lazy" />
                        ) : (
                          <span className="db-stat-icon"><Svg name="book" size={20} /></span>
                        )}
                        <div>
                          <strong>{r.title}</strong>
                          <span>{r.category}{r.price_label && <> · {r.price_label}</>}</span>
                        </div>
                      </Link>
                    ))}
                  </div>
                </section>
              )}
            </div>

            {/* Right column: Learning progress + Coming soon */}
            <div className="db-rail">
              {/* Learning progress */}
              <section className="db-card db-panel">
                <div className="db-head db-head-band"><h2><Svg name="chart" size={18} /><span>{t('site.dashboard.learning_progress')}</span></h2></div>
                <div className="db-ring">
                  <svg viewBox="0 0 180 180" role="img" aria-label={t('site.dashboard.overall', { percent: data.overall })}>
                    <circle cx="90" cy="90" r="72" fill="none" stroke="#F1EAE0" strokeWidth="14" />
                    {data.overall > 0 && (
                      <circle className="db-ring-fill" cx="90" cy="90" r="72" fill="none" stroke="#D87C2E" strokeWidth="14" strokeLinecap={data.overall >= 100 ? 'butt' : 'round'}
                        strokeDasharray={data.ring.circ} strokeDashoffset={data.ring.offset}
                        style={{ '--db-circ': String(data.ring.circ) }} transform="rotate(-90 90 90)" />
                    )}
                    <text x="90" y="92" textAnchor="middle" className="db-ring-num">{data.overall}%</text>
                    <text x="90" y="112" textAnchor="middle" className="db-ring-sub">{t('site.dashboard.lessons_word')}</text>
                  </svg>
                </div>
                <ul className="db-legend">
                  {['completed', 'in_progress', 'not_started'].map((key) => (
                    <li key={key}>
                      <strong>{data.course_status[key]}</strong>
                      <span>{t('site.dashboard.status_' + key)}</span>
                    </li>
                  ))}
                </ul>
                {data.time_left && (
                  <p className="db-rail-note">{t('site.dashboard.total_left', { time: data.time_left })}</p>
                )}
              </section>

              {/* Coming soon */}
              <section className="db-card db-panel">
                <div className="db-head db-head-band"><h2><Svg name="calendar" size={18} /><span>{t('site.courses_page.coming_soon')}</span></h2></div>
                {data.coming_soon.length === 0 ? (
                  <p className="db-muted">{t('site.account.nothing_coming')}</p>
                ) : (
                  <ul className="db-soon">
                    {data.coming_soon.map((soon) => (
                      <li key={soon.slug}>
                        <Link to={'/courses/' + soon.slug}>
                          <span className="db-stat-icon"><Svg name="calendar" size={18} /></span>
                          <div>
                            <strong>{soon.title}</strong>
                            <span>{soon.opens_in} · {soon.release_label}</span>
                          </div>
                        </Link>
                      </li>
                    ))}
                  </ul>
                )}
              </section>
            </div>
          </div>

          {/* ═════ My courses ═════ */}
          <div style={hidden(tab === 'courses')}>
            <div className="db-head db-head-page">
              <h1>{t('site.dashboard.nav_courses')}</h1>
              <Link to="/courses" className="db-link">{t('site.courses_page.explore_all')} →</Link>
            </div>
            {data.active.length === 0 ? (
              <div className="db-empty">
                <span className="db-stat-icon"><Svg name="book" size={22} /></span>
                <p>{t('site.courses_page.my_courses_empty')}</p>
                <Link to="/courses" className="db-btn db-btn-primary">{t('site.courses_page.explore_all')}</Link>
              </div>
            ) : (
              <div className="db-courses db-courses-wide">
                {data.active.map((c) => (
                  <CourseCard key={c.slug} c={c} />
                ))}
              </div>
            )}

            {data.ended.length > 0 && (
              <section style={{ marginTop: '32px' }}>
                <div className="db-head"><h2>{t('site.account.ended_heading')}</h2></div>
                <ul className="db-card db-ended">
                  {data.ended.map((p) => (
                    <li key={p.slug}>
                      <strong>{p.title}</strong>
                      <span>{p.status}</span>
                      <Link to={'/courses/' + p.slug} className="db-btn db-btn-ghost">{t('site.account.renew')}</Link>
                    </li>
                  ))}
                </ul>
              </section>
            )}
          </div>

          {/* ═════ Account ═════ */}
          <div style={hidden(tab === 'account')} id="account">
            <div className="db-head db-head-page"><h1>{t('site.dashboard.nav_account')}</h1></div>
            <div className="db-account">
              {/* Profile picture */}
              <section className="db-card db-profile">
                <div className="db-head db-head-band"><h2><Svg name="user" size={18} /><span>{t('site.account.avatar_label')}</span></h2></div>
                <div className="db-profile-body">
                  <Avatar student={student} size={112} />
                  <strong>{student.display_name}</strong>
                  <span className="db-muted">{student.email}</span>
                  <span className="db-muted" style={{ fontSize: '12px' }}>{data.member_since}</span>

                  <div className="db-profile-actions">
                    <form method="POST" encType="multipart/form-data" onSubmit={(e) => e.preventDefault()}>
                      <label className="db-btn db-btn-primary" style={{ cursor: 'pointer', position: 'relative', ...(uploading ? { opacity: 0.6 } : {}) }}>
                        {data.has_avatar ? t('site.account.avatar_change') : t('site.account.avatar_upload')}
                        <input ref={fileRef} type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" required
                          style={{ position: 'absolute', inset: 0, opacity: 0, width: '100%', cursor: 'pointer' }}
                          onChange={uploadAvatar} />
                      </label>
                    </form>
                    {data.has_avatar && (
                      <form method="POST" onSubmit={removeAvatar}>
                        <button type="submit" className="db-btn db-btn-ghost">{t('site.account.avatar_remove')}</button>
                      </form>
                    )}
                  </div>
                  <p className="db-muted" style={{ fontSize: '12px', margin: 0 }}>{t('site.account.avatar_help')}</p>
                  {errors.avatar && <p className="db-error">{errors.avatar}</p>}
                </div>
              </section>

              {/* Name & password */}
              <form method="POST" onSubmit={saveAccount} className="db-card db-form">
                <div className="db-head db-head-band db-form-full"><h2><Svg name="target" size={18} /><span>{t('site.account.account_heading')}</span></h2></div>
                <Field name="name" label={t('site.account.name')} value={name ?? ''} onChange={setName} autoComplete="name" formId="acct" error={errors.name} />
                <div style={{ display: 'flex', flexDirection: 'column', gap: '6px' }}>
                  <span style={{ fontSize: '11px', fontWeight: 600, letterSpacing: '0.08em', textTransform: 'uppercase', color: '#8A7860' }}>{t('site.account.email')}</span>
                  <span style={{ padding: '12px 14px', borderRadius: '10px', background: '#FAF6F0', fontSize: '14px', color: '#6B5F56', overflowWrap: 'anywhere' }}>{student.email}</span>
                </div>
                {student.has_password ? (
                  <Field name="current_password" type="password" label={t('site.account.current_password')} value={currentPassword} onChange={setCurrentPassword} autoComplete="current-password" required={false} formId="acct" error={errors.current_password} />
                ) : (
                  <p className="db-muted db-form-full" style={{ fontSize: '12px', margin: 0 }}>{t('site.account.no_password_yet')}</p>
                )}
                <Field name="password" type="password" label={t('site.account.new_password')} value={password} onChange={setPassword} autoComplete="new-password" required={false} help={t('site.account.new_password_help')} formId="acct" error={errors.password} />
                <Field name="password_confirmation" type="password" label={t('site.account.password_confirm')} value={passwordConfirmation} onChange={setPasswordConfirmation} autoComplete="new-password" required={false} formId="acct" error={errors.password_confirmation} />
                <div className="db-form-full db-form-actions">
                  <button type="submit" className="db-btn db-btn-primary">{t('site.account.save')}</button>
                </div>
              </form>
            </div>
          </div>
        </main>
      </div>

      <style>{DB_CSS}</style>
    </div>
  )
}
