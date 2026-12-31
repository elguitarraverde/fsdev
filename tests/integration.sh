#!/usr/bin/env bash
# Run only in a disposable, unconfigured FacturaScripts 2026.85 checkout.
set -euo pipefail
test ! -e config.php
cli() { php vendor/bin/fsdev --no-interaction "$@"; }
cli about | grep -F 2026.85
cli list --format=json | php -r '
$commands = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
exit(in_array("plugins:enable", array_column($commands["commands"], "name"), true) ? 0 : 1);'
cli config:generate
sed -i "s/localhost/127.0.0.1/g;s/3306/${TEST_DB_PORT:-3306}/g" config.php
mkdir -p Plugins/Probe
printf 'name = Probe\nversion = 1\nmin_version = 2025\n' > Plugins/Probe/facturascripts.ini
state() {
    php -r '
    require "vendor/autoload.php";
    define("FS_FOLDER", getcwd());
    require "config.php";
    $plugin = FacturaScripts\Core\Plugins::get($argv[1]);
    exit($plugin && (int) $plugin->enabled === (int) $argv[2] ? 0 : 1);
    ' "$@"
}
cli app:reconstruir
test -d Dinamic
cli cache:clear
cli plugins:enable
state Probe 1
cli plugins:disable
state Probe 0
for testfile in "$(dirname "$0")"/case-*.sh; do
    if [[ -f "$testfile" ]]; then source "$testfile"; fi
done
