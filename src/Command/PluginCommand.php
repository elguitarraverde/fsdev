<?php declare(strict_types=1);

namespace Elguitarraverde\Fsdev\Command;

use FacturaScripts\Core\Base\DataBase;
use FacturaScripts\Core\Plugins;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

final class PluginCommand extends Command
{
    private const DESCRIPTIONS = [
        'list' => 'Lista los plugins instalados.',
        'install' => 'Instala un plugin desde un ZIP local.',
        'enable' => 'Activa un plugin instalado.',
        'disable' => 'Desactiva un plugin instalado.',
    ];

    public static function commands(): array
    {
        return array_map(static fn ($action) => new self($action), array_keys(self::DESCRIPTIONS));
    }

    private function __construct(private string $action)
    {
        parent::__construct('plugin:' . $action);
        $this->setDescription(self::DESCRIPTIONS[$action]);
        if ($action === 'list') {
            $this->addOption('format', null, InputOption::VALUE_REQUIRED, 'table o json', 'table');
        } else {
            $this->addArgument($action === 'install' ? 'zip' : 'name', InputArgument::REQUIRED);
        }
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        require_once FS_FOLDER . '/config.php';
        if ($this->action === 'list') {
            $rows = [];
            foreach (Plugins::list() as $plugin) {
                $rows[] = ['name' => $plugin->name, 'enabled' => $plugin->enabled];
            }
            if ($input->getOption('format') === 'json') {
                $output->writeln(json_encode($rows, JSON_THROW_ON_ERROR), OutputInterface::OUTPUT_RAW);
            } elseif ($input->getOption('format') === 'table') {
                $io->table(['Plugin', 'Activo'], array_map(static fn ($row) =>
                    [$row['name'], $row['enabled'] ? 'Sí' : 'No'], $rows));
            } else {
                $io->error('Formato desconocido. Use table o json.');
                return Command::INVALID;
            }
            return Command::SUCCESS;
        }

        if (!(new DataBase())->connect()) {
            $io->error('No se pudo conectar a la base de datos.');
            return Command::FAILURE;
        }
        if ($this->action === 'install') {
            $zip = $input->getArgument('zip');
            if (!stream_is_local($zip) || !is_file($zip) || !is_readable($zip)
                || !Plugins::add($zip, basename($zip))) {
                $io->error('No se pudo instalar el ZIP local.');
                return Command::FAILURE;
            }
            Plugins::deploy();
        } else {
            $name = $input->getArgument('name');
            $plugin = Plugins::get($name);
            $enable = $this->action === 'enable';
            if (!$plugin || ($plugin->enabled !== $enable &&
                !($enable ? Plugins::enable($name) : Plugins::disable($name)))) {
                $io->error('No se pudo cambiar el estado del plugin ' . $name);
                return Command::FAILURE;
            }
        }
        $io->success('Operación completada.');
        return Command::SUCCESS;
    }
}
