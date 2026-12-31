php -r '
$zip = new ZipArchive();
$zip->open("second.zip", ZipArchive::CREATE);
$zip->addFromString("Second/facturascripts.ini", "name = Second\nversion = 1\nmin_version = 2025\n");
$zip->close();'
cli plugin:install second.zip
state Second 0
cli plugin:enable Probe
state Probe 1
state Second 0
cli plugin:list --format=json | php -r '
$list = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
exit(array_column($list, "enabled", "name")["Probe"] === true ? 0 : 1);'
cli plugin:disable Probe
state Probe 0
if cli plugin:enable Unknown; then exit 1; fi
if cli plugin:install missing.zip; then exit 1; fi
