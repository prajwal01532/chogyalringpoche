// Local HTTPS for testing on phones and other computers on the same Wi-Fi.
//
// Browsers only allow the microphone (voice messages) on secure pages: https, or localhost on the same
// machine. `php artisan serve` is plain http, so phones opening http://192.168.x.x:8000 get the microphone
// blocked. This puts an https address in front of it:
//
//   1. php artisan serve --host=0.0.0.0 --port=8000     (as usual)
//   2. npm run dev:https                                  (this script)
//   3. On the phone open  https://<this computer's IP>:8443  → "Not private" warning → Advanced → Proceed
//
// The certificate is self-signed (made here with openssl, kept in storage/dev-https/), which is why the
// browser warns once. The live site (https://chogyalrinpoche.com) needs none of this.

import https from 'node:https';
import http from 'node:http';
import os from 'node:os';
import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const DIR = path.join(ROOT, 'storage', 'dev-https');
const HTTPS_PORT = Number(process.env.HTTPS_PORT || 8443);
const TARGET_PORT = Number(process.env.TARGET_PORT || 8000);

// This computer's network addresses (the ones phones can reach)
const ips = Object.values(os.networkInterfaces()).flat()
    .filter((i) => i && i.family === 'IPv4' && !i.internal).map((i) => i.address);

// A certificate for those addresses; made again when they change (e.g. another Wi-Fi)
fs.mkdirSync(DIR, { recursive: true });
fs.writeFileSync(path.join(DIR, '.gitignore'), '*\n');
const keyFile = path.join(DIR, 'key.pem'), certFile = path.join(DIR, 'cert.pem'), forFile = path.join(DIR, 'for.txt');
const wanted = ['localhost', '127.0.0.1', ...ips].join(',');
if (!fs.existsSync(certFile) || !fs.existsSync(keyFile) || (fs.existsSync(forFile) ? fs.readFileSync(forFile, 'utf8') : '') !== wanted) {
    const conf = path.join(DIR, 'openssl.cnf');
    fs.writeFileSync(conf, [
        '[req]', 'distinguished_name = dn', 'x509_extensions = ext', 'prompt = no',
        '[dn]', 'CN = Chogyal Rinpoche local dev',
        '[ext]', 'subjectAltName = ' + ['DNS:localhost', 'IP:127.0.0.1', ...ips.map((ip) => 'IP:' + ip)].join(', '),
        'basicConstraints = CA:FALSE', 'keyUsage = digitalSignature, keyEncipherment', 'extendedKeyUsage = serverAuth', '',
    ].join('\n'));
    execFileSync('openssl', ['req', '-x509', '-newkey', 'rsa:2048', '-nodes', '-sha256', '-days', '825',
        '-keyout', keyFile, '-out', certFile, '-config', conf], { stdio: 'ignore' });
    fs.writeFileSync(forFile, wanted);
}

const server = https.createServer({ key: fs.readFileSync(keyFile), cert: fs.readFileSync(certFile) }, (req, res) => {
    const upstream = http.request({
        host: '127.0.0.1',
        port: TARGET_PORT,
        method: req.method,
        path: req.url,
        headers: {
            ...req.headers,
            // Laravel trusts these from 127.0.0.1 (bootstrap/app.php), so it builds https:// links
            'x-forwarded-proto': 'https',
            'x-forwarded-host': req.headers.host || '',
            'x-forwarded-port': String(HTTPS_PORT),
            'x-forwarded-for': req.socket.remoteAddress || '',
        },
    }, (r) => {
        res.writeHead(r.statusCode || 502, r.headers);
        r.pipe(res);
    });
    upstream.on('error', () => {
        if (!res.headersSent) res.writeHead(502, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end(`The site is not running on port ${TARGET_PORT}. Start it with: php artisan serve --host=0.0.0.0 --port=${TARGET_PORT}`);
    });
    req.pipe(upstream);
});

server.listen(HTTPS_PORT, '0.0.0.0', () => {
    console.log(`\nHTTPS for other devices (microphone works here), forwarding to http://127.0.0.1:${TARGET_PORT}:`);
    for (const ip of ips) console.log(`  https://${ip}:${HTTPS_PORT}`);
    console.log(`  https://localhost:${HTTPS_PORT}`);
    console.log('\nThe first time, the browser says the connection is not private (self-signed certificate):');
    console.log('choose Advanced → Proceed / "visit this website". Press Ctrl+C to stop.\n');
});
