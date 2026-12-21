// npm run public — serve this Mac's Laravel backend to the internet, for the React site on Vercel.
//
//   Vercel (React) ──https──▶ Cloudflare quick tunnel ──▶ this Mac: Laravel on 127.0.0.1:8010 (.env.local, SQLite)
//
// Data (users, purchases, chat, contact messages) is saved in database/database.sqlite on this Mac.
// The site works only while this command runs and the Mac is awake and online. Ctrl+C stops it.
//
// Settings are passed as environment variables, so .env.local itself stays as it is for local development:
//   APP_DEBUG=false            visitors never see error details
//   APP_URL=<tunnel address>   image, storage and email links point at the public address
//   FRONTEND_URL=<Vercel>      CORS for the React site; emailed links open the React site
import { spawn } from 'node:child_process'
import fs from 'node:fs'
import os from 'node:os'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const PORT = Number(process.env.PUBLIC_PORT) || 8010
const FRONTEND_URLS = process.env.FRONTEND_URL || [
  'https://frontend-2r6m.vercel.app',                                        // public Vercel address (first = used in emails)
  'https://frontend-2r6m-git-main-prajwal01532-gmailcoms-projects.vercel.app', // branch preview address
].join(',')
const CLOUDFLARED = [process.env.CLOUDFLARED, path.join(os.homedir(), 'bin/cloudflared'), 'cloudflared']
  .find((p) => p && (p === 'cloudflared' || fs.existsSync(p)))
const URL_FILE = path.join(root, 'storage/app/public-backend-url.txt')

const children = []
let stopping = false
function stop(code = 0) {
  if (stopping) return
  stopping = true
  children.forEach((c) => { try { c.kill('SIGTERM') } catch { /* gone */ } })
  try { fs.unlinkSync(URL_FILE) } catch { /* none */ }
  setTimeout(() => process.exit(code), 500)
}
process.on('SIGINT', () => stop(0))
process.on('SIGTERM', () => stop(0))

function watch(name, child, onLine) {
  const handle = (buf) => buf.toString().split('\n').filter(Boolean).forEach((line) => {
    if (onLine?.(line) === false) return
    process.stdout.write(`[${name}] ${line}\n`)
  })
  child.stdout.on('data', handle)
  child.stderr.on('data', handle)
  child.on('exit', (code) => { if (!stopping) { console.log(`\n[${name}] stopped (exit ${code}). Stopping everything.`); stop(code || 1) } })
  children.push(child)
}

// 1. Tunnel first: its address is needed for APP_URL
console.log(`Opening a Cloudflare tunnel to http://127.0.0.1:${PORT} …`)
const tunnel = spawn(CLOUDFLARED, ['tunnel', '--no-autoupdate', '--url', `http://127.0.0.1:${PORT}`], { stdio: ['ignore', 'pipe', 'pipe'] })
tunnel.on('error', (e) => { console.error(`Cannot start cloudflared (${e.message}). It is expected at ~/bin/cloudflared.`); stop(1) })

const publicUrl = await new Promise((resolve) => {
  const timer = setTimeout(() => resolve(null), 30000)
  watch('tunnel', tunnel, (line) => {
    const m = line.match(/https:\/\/[a-z0-9-]+\.trycloudflare\.com/)
    if (m) { clearTimeout(timer); resolve(m[0]) }
    // cloudflared is chatty: show only warnings and errors
    return /ERR|WRN|error/i.test(line)
  })
})
if (!publicUrl) { console.error('The tunnel did not report a public address within 30 s.'); stop(1) }

// 2. Laravel with the public settings (--no-reload: so these variables reach the PHP server)
const laravel = spawn('php', ['artisan', 'serve', '--host=127.0.0.1', `--port=${PORT}`, '--no-reload'], {
  cwd: root,
  stdio: ['ignore', 'pipe', 'pipe'],
  env: {
    ...process.env,
    PATH: `/Applications/XAMPP/xamppfiles/bin:${process.env.PATH}`,
    APP_ENV: 'local',
    APP_DEBUG: 'false',
    APP_URL: publicUrl,
    ASSET_URL: publicUrl,
    FRONTEND_URL: FRONTEND_URLS,
    PHP_CLI_SERVER_WORKERS: '8',
  },
})
watch('laravel', laravel, (line) => !/^\s*$/.test(line))

// 3. Wait until the API answers through the tunnel
let ok = false
for (let i = 0; i < 40 && !ok && !stopping; i++) {
  await new Promise((r) => setTimeout(r, 1500))
  try { ok = (await fetch(`${publicUrl}/api/v1/site`, { headers: { Accept: 'application/json' } })).ok } catch { /* DNS not ready yet */ }
}
fs.writeFileSync(URL_FILE, publicUrl + '\n')

const line = '─'.repeat(72)
console.log(`\n${line}
  Backend is ${ok ? 'LIVE' : 'starting (not answering yet — check the messages above)'} at:  ${publicUrl}
  API check:  ${publicUrl}/api/v1/site
  Admin:      ${publicUrl}/admin

  In Vercel → Settings → Environment Variables:
      VITE_API_URL = ${publicUrl}
  then Deployments → ⋯ → Redeploy.  (This address changes every time this command restarts.)

  React site: ${FRONTEND_URLS.split(',')[0]}
  Keep this window open and the Mac awake. Ctrl+C stops the backend.
${line}\n`)
