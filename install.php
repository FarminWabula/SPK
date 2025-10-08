<?php

echo "===========================================\n";
echo "SPK MOORA - Laravel Installation Script\n";
echo "===========================================\n\n";

if (file_exists('.env') && filesize('.env') > 0) {
    echo "✓ .env file found\n";
} else {
    echo "✗ .env file not found or empty\n";
    echo "Please make sure .env file exists and configured\n";
    exit(1);
}

echo "\n1. Checking PHP version...\n";
$phpVersion = PHP_VERSION;
echo "   PHP Version: $phpVersion\n";
if (version_compare($phpVersion, '8.2.0', '<')) {
    echo "   ✗ PHP 8.2 or higher is required for Laravel 11\n";
    exit(1);
}
echo "   ✓ PHP version is compatible\n";

echo "\n2. Checking required extensions...\n";
$required = ['pdo', 'pdo_pgsql', 'mbstring', 'openssl', 'json'];
$missing = [];
foreach ($required as $ext) {
    if (extension_loaded($ext)) {
        echo "   ✓ $ext\n";
    } else {
        echo "   ✗ $ext (missing)\n";
        $missing[] = $ext;
    }
}

if (!empty($missing)) {
    echo "\n   Please install missing extensions: " . implode(', ', $missing) . "\n";
    exit(1);
}

echo "\n3. Checking write permissions...\n";
$dirs = ['storage/framework', 'storage/logs', 'bootstrap/cache'];
foreach ($dirs as $dir) {
    if (is_writable($dir)) {
        echo "   ✓ $dir\n";
    } else {
        echo "   ✗ $dir (not writable)\n";
        echo "   Run: chmod -R 775 $dir\n";
    }
}

echo "\n4. Checking vendor directory...\n";
if (is_dir('vendor')) {
    echo "   ✓ Vendor directory exists\n";
} else {
    echo "   ✗ Vendor directory not found\n";
    echo "   Please run: composer install\n";
    exit(1);
}

echo "\n5. Checking APP_KEY...\n";
$env = file_get_contents('.env');
if (preg_match('/^APP_KEY=(.+)$/m', $env, $matches) && !empty($matches[1])) {
    echo "   ✓ APP_KEY is set\n";
} else {
    echo "   ✗ APP_KEY is not set\n";
    echo "   Please run: php artisan key:generate\n";
}

echo "\n6. Checking database connection...\n";
if (preg_match('/^DB_HOST=(.+)$/m', $env, $matches) && !empty($matches[1])) {
    echo "   ✓ Database configuration found\n";
    echo "   Make sure Supabase database is accessible\n";
} else {
    echo "   ✗ Database configuration incomplete\n";
}

echo "\n===========================================\n";
echo "Installation Check Complete!\n";
echo "===========================================\n\n";

echo "Next steps:\n";
echo "1. Run: composer install (if not done)\n";
echo "2. Run: npm install\n";
echo "3. Run: npm run build\n";
echo "4. Run: php artisan serve\n";
echo "5. Access: http://localhost:8000\n\n";

echo "Default login:\n";
echo "- Admin: admin / password\n";
echo "- Guru BK: guru_bk / password\n\n";
