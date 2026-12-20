#!/bin/zsh
# Copies the site's translations (lang/en/site.php, lang/zh/site.php) into the React frontend
# as frontend/src/i18n/{en,zh}.json. Run it after changing a translation.
cd "$(dirname "$0")/.."
PHP=${PHP:-/Applications/XAMPP/xamppfiles/bin/php}
for l in en zh; do
  $PHP -r '$o=[]; foreach (glob("lang/'$l'/*.php") as $f) { $o[basename($f, ".php")] = include $f; } echo json_encode($o, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);' > frontend/src/i18n/$l.json
  echo "frontend/src/i18n/$l.json"
done
