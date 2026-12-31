<?php declare(strict_types=1);

namespace Elguitarraverde\Fsdev\Command;

use FacturaScripts\Core\Base\DataBase;
use FacturaScripts\Core\Plugins;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class PluginsDisableAll extends Command
{
    protected static $defaultName = 'plugins:disable';
    protected static $defaultDescription = 'Desactiva TODOS los Plugins instalados.';

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        require_once FS_FOLDER . DIRECTORY_SEPARATOR . 'config.php';

        $io = new SymfonyStyle($input, $output);

        if (!(new DataBase())->connect()) {
            $io->error('No se pudo conectar a la base de datos.');
            return Command::FAILURE;
        }

        $plugins = Plugins::list();

        $failed = [];
        foreach ($plugins as $plugin) {
            if (!$plugin->enabled) {
                continue;
            }
            if (!Plugins::disable($plugin->name)) {
                $failed[] = $plugin->name;
            }
        }
        if ($failed) {
            $io->error('No se pudo cambiar el estado de: ' . implode(', ', $failed));
            return Command::FAILURE;
        }

        $io->success('Plugins correctamente desactivados.');

        return Command::SUCCESS;
    }
}
