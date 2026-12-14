<?php

declare(strict_types=1);

// Foxy runs this script instead of the package manager binary (config.foxy.manager-bin in composer.json).
// It runs pnpm when pnpm is installed and npm otherwise.

$locate = PHP_OS_FAMILY === 'Windows' ? 'where pnpm' : 'command -v pnpm';
$nullDevice = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';

exec($locate . ' 2> ' . $nullDevice, $output, $exitCode);
$manager = $exitCode === 0 ? 'pnpm' : 'npm';

$args = array_map('escapeshellarg', array_slice($argv, 1));
$exitCode = 1;

passthru($manager . ' ' . implode(' ', $args), $exitCode);

exit($exitCode);
