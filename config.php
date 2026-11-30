
<?php
try {
    // Load environment configuration
    $envPath = __DIR__ . "/.env";
    $env = [];

    if (is_readable($envPath)) {
        $env = parse_ini_file($envPath, false, INI_SCANNER_RAW);

        if ($env === false) {
            throw new RuntimeException("Environment file could not be parsed.");
        }
    }

    // Get environment value
    function getEnvValue(string $key): string
    {
        global $env;

        $value = getenv($key);

        if ($value !== false) {
            return $value;
        }

        return $env[$key] ?? "";
    }

    // Get database configuration
    $host = getEnvValue("DB_HOST");
    $port = getEnvValue("DB_PORT");
    $dbname = getEnvValue("DB_NAME");
    $username = getEnvValue("DB_USER");
    $password = getEnvValue("DB_PASSWORD");
    $sslmode = getEnvValue("DB_SSLMODE");
    $endpoint = getEnvValue("DB_ENDPOINT");

    // Get API key
    $apiKey = getEnvValue("TODO_API_KEY");

    // Validate database configuration
    if ($host === "" || $port === "" || $dbname === "" || $username === "" || $password === "") {
        throw new RuntimeException("Database configuration is incomplete.");
    }

    if ($sslmode === "") {
        $sslmode = "require";
    }

    // Connect to database
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=$sslmode";

    if ($endpoint !== "") {
        $dsn .= ";options=endpoint=$endpoint";
    }

    $pdo = new PDO(
        $dsn,
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);

    if (in_array(basename($_SERVER["SCRIPT_NAME"] ?? ""), ["api.php", "api-key.php"], true)) {
        header("Content-Type: application/json; charset=utf-8");

        echo json_encode(["error" => "Server configuration failed"]);

        exit;
    }

    exit("Server configuration failed.");
}