<?php declare(strict_types=1);

use Elguitarraverde\Fsdev\ApplicationFactory;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

require getcwd() . '/vendor/autoload.php';

$app = ApplicationFactory::create();
$run = static function (array $arguments, int $expected) use ($app): string {
    $input = new ArrayInput($arguments);
    $input->setInteractive(false);
    $output = new BufferedOutput();
    if ($app->run($input, $output) !== $expected) {
        throw new RuntimeException($output->fetch());
    }
    return $output->fetch();
};

$run(['command' => 'unknown-command'], 1);
$json = $run(['command' => 'list', '--format' => 'json'], 0);
$list = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
if (!in_array('about', array_column($list['commands'], 'name'), true)
    || strpos($run(['command' => 'about'], 0), '2026.85') === false) {
    throw new RuntimeException('Unexpected console output');
}
