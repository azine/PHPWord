<?php

// Analyse each optional PDF writer on the PHP versions that support its renderer.
$root = dirname(__DIR__);
$excludePaths = [];
if (PHP_VERSION_ID < 80200) {
    $excludePaths[] = $root . '/src/PhpWord/Writer/PDF/TCPDF.php';
}
if (PHP_VERSION_ID < 70400) {
    $excludePaths[] = $root . '/src/PhpWord/Writer/PDF/DomPDF.php';
}

return [
    'includes' => [$root . '/phpstan.neon.dist'],
    'parameters' => ['excludePaths' => ['analyse' => $excludePaths]],
];
