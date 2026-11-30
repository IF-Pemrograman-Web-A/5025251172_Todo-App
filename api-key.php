<?php
require_once "config.php";

// Check API key configuration
if (!is_string($apiKey) || $apiKey === "") {
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");

    echo json_encode(["error" => "API key is not configured"]);

    exit;
}

$requestApiKey = $_SERVER["HTTP_X_API_KEY"] ?? "";

// Validate API key
if (!is_string($requestApiKey) || !hash_equals($apiKey, $requestApiKey)) {
    http_response_code(401);
    header("Content-Type: application/json; charset=utf-8");

    echo json_encode(["error" => "Invalid or missing API key"]);

    exit;
}

// Process authorized API request
require "api.php";