

<?php
//modificato config.php in modo che funzioni su ogni directory generalizzando ROOT e BASE_DIR

// Percorso assoluto della cartella principale del progetto
define('ROOT', __DIR__);

// Individua automaticamente il percorso del progetto rispetto ad Apache
$projectRoot = realpath(ROOT);
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

$baseUrl = '';

if ($projectRoot !== false && $documentRoot !== false) {

    // Uniforma i separatori dei percorsi
    $projectRoot = rtrim(str_replace('\\', '/', $projectRoot), '/');
    $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');

    // Se il progetto si trova direttamente nella Document Root
    if (strcasecmp($projectRoot, $documentRoot) === 0) {
        $baseUrl = '';
    }

    // Se il progetto si trova in una sottocartella
    elseif (
        strncasecmp(
            $projectRoot,
            $documentRoot . '/',
            strlen($documentRoot) + 1
        ) === 0
    ) {
        $baseUrl = '/' . substr(
            $projectRoot,
            strlen($documentRoot) + 1
        );
    }
}

define('BASE_URL', rtrim($baseUrl, '/'));

// Helper per includere le icone
function icon($name) {
    include ROOT . "/home/$name.php";
}