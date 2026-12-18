<?php

require_once __DIR__ . '/../db/inegi_config.php';

$fallos = [];
$ejemplo = __DIR__ . '/../db/secretos.example.php';
if (!is_file($ejemplo)) {
    $fallos[] = 'No existe db/secretos.example.php.';
}

$ejemploDatos = is_file($ejemplo) ? require $ejemplo : null;
if (!is_array($ejemploDatos)
    || !array_key_exists('inegi_token', $ejemploDatos)
    || !array_key_exists('ieeh_token', $ejemploDatos)) {
    $fallos[] = 'El archivo de ejemplo no define los dos tokens.';
}

$gitignore = __DIR__ . '/../.gitignore';
$contenidoGitignore = is_file($gitignore) ? (string) file_get_contents($gitignore) : '';
foreach (['cache/*.json', 'db/secretos.php', 'db/api_config.php'] as $entrada) {
    $entradas = preg_split('/\R/', $contenidoGitignore) ?: [];
    if (!in_array($entrada, $entradas, true)) {
        $fallos[] = 'Falta en .gitignore la entrada: ' . $entrada;
    }
}

if ($fallos) {
    fwrite(STDERR, implode("\n", $fallos) . "\n");
    exit(1);
}

echo "Protección de caché y secretos configurada correctamente.\n";
