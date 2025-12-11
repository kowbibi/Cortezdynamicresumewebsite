<?php
// Base path configuration for local XAMPP environment
// Automatically detect the base path relative to document root
$scriptPath = str_replace('\\', '/', dirname(dirname(__FILE__)));
$docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

// Get the path relative to document root
$basePath = str_replace($docRoot, '', $scriptPath);
$basePath = str_replace('//', '/', '/' . trim($basePath, '/'));

// Define base URL path (relative to document root)
if (!defined('BASE_PATH')) {
    define('BASE_PATH', $basePath);
}

// Helper function to get full URL path
function base_url($path = '') {
    $path = ltrim($path, '/');
    $base = BASE_PATH;
    if ($base === '/') {
        return '/' . $path;
    }
    return BASE_PATH . ($path ? '/' . $path : '');
}
?>

