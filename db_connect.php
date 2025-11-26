<?php
// db_connect.php
// Loads environment variables from .env (if present) and returns a mysqli connection.

function load_env(): void {
    static $loaded = false;
    if ($loaded) {
        return;
    }

    $envFile = __DIR__ . '/.env';
    if (!file_exists($envFile)) {
        $loaded = true;
        return;
    }

    $vars = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($vars === false) {
        $loaded = true;
        return;
    }

    foreach ($vars as $key => $value) {
        $trimmed = trim($value, "\"' \t\n\r\0\x0B");
        if ($trimmed === '') {
            continue;
        }
        putenv("$key=$trimmed");
        $_ENV[$key] = $trimmed;
        $_SERVER[$key] = $trimmed;
    }

    $loaded = true;
}

function env(string $key, ?string $default = null): ?string {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }
    return $value;
}

function db_connect() {
    load_env();

    $servername = env('DB_HOST', 'localhost');
    $username = env('DB_USERNAME', 'kidtechdb');
    $password = env('DB_PASSWORD', 'StrongPass123!');
    $dbname = env('DB_DATABASE', 'KidTech');
    $port = env('DB_PORT', '3306');

    $conn = new mysqli($servername, $username, $password, $dbname, (int)$port);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
