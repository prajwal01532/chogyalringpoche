// npm run dev — runs the whole site locally with one command:
//   1. the Laravel backend on http://127.0.0.1:8000 (same as ../serve.sh: XAMPP PHP, .env.local / SQLite),
//      unless one is already running there
//   2. the React frontend (Vite) on http://localhost:5173, opened in the browser once the backend answers
// Ctrl+C stops both. `npm run dev:frontend` runs only Vite (for when Laravel runs elsewhere).
import { spawn } from 'node:child_process'
import net from 'node:net'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const here = path.dirname(fileURLToPath(import.meta.url))
const frontendDir = path.resolve(here, '..')
const laravelDir = path.resolve(frontendDir, '..')
const BACKEND_PORT = 8000
const FRONTEND_PORT = Number(process.env.DEV_PORT) || 5173
const children = []

// Checks IPv4 and IPv6: Vite listens on ::1, php artisan serve on 0.0.0.0
const listening = (port, host) => new Promise((resolve) => {
  const sock = net.connect({ port, host })
  sock.once('connect', () => { sock.destroy(); resolve(true) })
  sock.once('error', () => resolve(false))
})
const portInUse = async (port) => (await listening(port, '127.0.0.1')) || (await listening(port, '::1'))

const sleep = (ms) => new Promise((r) => setTimeout(r, ms))

async function backendAnswers() {
  try {
    const res = await fetch(`http://127.0.0.1:${BACKEND_PORT}/api/v1/site`, { headers: { Accept: 'application/json' } })
    return res.ok
  } catch { return false }
}

function run(name, cmd, args, opts) {
  const child = spawn(cmd, args, { stdio: ['ignore', 'pipe', 'pipe'], ...opts })
  const prefix = `[${name}] `
  const pipe = (stream, out) => stream.on('data', (buf) => {
    buf.toString().split('\n').filter(Boolean).forEach((line) => out.write(prefix + line + '\n'))
  })
  pipe(child.stdout, process.stdout)
  pipe(child.stderr, process.stderr)
  child.on('exit', (code) => {
    if (!shuttingDown) { console.log(`\n${prefix}stopped (exit ${code}). Stopping everything.`); shutdown(code || 1) }
  })
  children.push(child)
  return child
}

let shuttingDown = false
function shutdown(code = 0) {
  shuttingDown = true
  children.forEach((c) => { try { c.kill('SIGTERM') } catch { /* already gone */ } })
  setTimeout(() => process.exit(code), 300)
}
process.on('SIGINT', () => shutdown(0))
process.on('SIGTERM', () => shutdown(0))

// 1. Laravel
if (await portInUse(BACKEND_PORT)) {
  console.log(`Laravel already running on http://127.0.0.1:${BACKEND_PORT} — using it.`)
} else {
  console.log(`Starting Laravel on http://127.0.0.1:${BACKEND_PORT} …`)
  run('laravel', 'php', ['artisan', 'serve', '--host=0.0.0.0', `--port=${BACKEND_PORT}`], {
    cwd: laravelDir,
    env: {
      ...process.env,
      PATH: `/Applications/XAMPP/xamppfiles/bin:${process.env.PATH}`,
      APP_ENV: 'local',              // .env.local (SQLite), never the production .env
    },
  })
}

let ok = false
for (let i = 0; i < 60 && !ok; i++) { ok = await backendAnswers(); if (!ok) await sleep(500) }
if (!ok) console.warn(`\n⚠  Laravel is not answering /api/v1/site yet — the site will show "cannot reach the server" until it does.\n`)

// 2. Vite (React)
if (await portInUse(FRONTEND_PORT)) {
  console.error(`\nPort ${FRONTEND_PORT} is already in use (another "npm run dev" still running?). Stop it and try again.`)
  shutdown(1)
} else {
  run('react', process.execPath, [path.join(frontendDir, 'node_modules/vite/bin/vite.js'), '--port', String(FRONTEND_PORT), '--strictPort', '--open', ...process.argv.slice(2)], {
    cwd: frontendDir,
  })
  console.log(`\n  Website (React):  http://localhost:${FRONTEND_PORT}\n  Backend / admin:  http://127.0.0.1:${BACKEND_PORT}/admin\n  Stop with Ctrl+C\n`)
}
