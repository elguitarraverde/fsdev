mkdir -p Plugins/Broken
printf 'name = Broken\nversion = 1\nmin_version = 2025\nrequire = MissingPlugin\n' > Plugins/Broken/facturascripts.ini
status=0
cli plugins:enable >errors.log 2>&1 || status=$?
test "$status" = 1
grep -F Broken errors.log
state Broken 0
cli plugins:disable
status=0
php -d allow_url_fopen=0 vendor/bin/fsdev plugins:install >errors.log 2>&1 || status=$?
test "$status" = 1
grep -F catálogo errors.log
