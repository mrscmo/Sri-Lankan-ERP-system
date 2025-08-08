<?php
// General system configuration settings

// Base URL of the application
define('BASE_URL', 'http://localhost/sri_lanka_erp');

// Environment setting (development or production)
define('ENVIRONMENT', 'development');

// Enable error reporting for development
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
}

// Other configuration options
define('DEFAULT_LANGUAGE', 'en');
define('TIMEZONE', 'Asia/Colombo');

// Add any additional configuration settings below
?>