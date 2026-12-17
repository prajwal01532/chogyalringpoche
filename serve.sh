#!/bin/zsh
# Run the site locally: ./serve.sh   (stop with Ctrl+C)
# Opens on this Mac at http://127.0.0.1:8000 and on phones/laptops on the same Wi-Fi at http://<this Mac's IP>:8000
cd "$(dirname "$0")"
export PATH=/Applications/XAMPP/xamppfiles/bin:$PATH
export APP_ENV=local              # use .env.local (SQLite), never the production .env
export PHP_CLI_SERVER_WORKERS=6   # several requests at once, so phones don't hang
PORT=${1:-8000}

echo ""
echo "  This Mac:       http://127.0.0.1:$PORT"
for ifc in en0 en1; do
    ip=$(ipconfig getifaddr $ifc 2>/dev/null)
    [ -n "$ip" ] && echo "  Other devices:  http://$ip:$PORT/my-courses/sign-in"
done
echo ""

(sleep 2 && open "http://127.0.0.1:$PORT") &
php artisan serve --host=0.0.0.0 --port="$PORT"
