<?php declare(strict_types=1);

namespace Elguitarraverde\Fsdev;

use Elguitarraverde\Fsdev\Command\AboutCommand;
use Elguitarraverde\Fsdev\Command\AppReconstructCommand;
use Elguitarraverde\Fsdev\Command\CacheClearCommand;
use Elguitarraverde\Fsdev\Command\ConfigFileCommand;
use Elguitarraverde\Fsdev\Command\DataBaseWipeCommand;
use Elguitarraverde\Fsdev\Command\PluginsDisableAll;
use Elguitarraverde\Fsdev\Command\PluginsEnableAll;
use Elguitarraverde\Fsdev\Command\PluginsInstallAll;
use Elguitarraverde\Fsdev\Command\ScaffoldCommand;
use FacturaScripts\Core\Kernel;

use Symfony\Component\Console\Application;

final class ApplicationFactory
{
    /** Create a console for the current FacturaScripts installation. */
    public static function create(): Application
    {
        if (!defined('FS_FOLDER')) {
            define('FS_FOLDER', getcwd());
        }

        $app = new Application('FacturaScripts', (string) Kernel::version());

        $app->addCommands([
            new AboutCommand(),
            new CacheClearCommand(),
            new ConfigFileCommand(),
            new DataBaseWipeCommand(),
            new AppReconstructCommand(),
            new PluginsInstallAll(),
            new PluginsEnableAll(),
            new PluginsDisableAll(),
            new ScaffoldCommand(),
        ]);
        $app->setAutoExit(false);
        return $app;
    }
}
