

<?php
//modificato config.php in modo che funzioni su ogni directory generalizzando ROOT e BASE_DIR

// Percorso assoluto della cartella principale del progetto
define('ROOT', __DIR__);

// Individua automaticamente il percorso del progetto rispetto ad Apache
$projectRoot = realpath(ROOT);
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

$baseUrl = '';
$custom_css = '';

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

function imageUrl($file, $default = 'default-profile.webp') {
    return BASE_URL . '/img/' . rawurlencode(basename($file ?: $default));
}

define('BASE_URL', rtrim($baseUrl, '/'));
define('DB_HOST', 'localhost');
define('DB_USER', 'books');
define('DB_PASSWORD', 'admin');  //metti la tua password
define('DB_NAME', 'books_and_notes');
define('DB_PORT', 3306);
define('MQTT_PHP_PASSWORD', 'phppassword');
define('MQTT_DYNSEC_USER', 'dynsec_php');
define('MQTT_DYNSEC_PASSWORD', 'newadmin');
define('OPENAI_API_KEY', 'niente_chiave_per_te_2');

// Helper per includere le icone
function icon($name, $section) {
    include ROOT . "/$section/components/$name.php";
}
