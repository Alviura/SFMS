<?php
/**
 * KingSmart Farm - Production Readiness Verification Script
 * 
 * This script verifies that all production requirements are met
 * before deploying to the live server.
 * 
 * Run this BEFORE uploading to production!
 * 
 * Usage: php verify_production_ready.php
 */

echo "🔍 KingSmart Farm - Production Readiness Verification\n";
echo "====================================================\n\n";

$checks = [];
$warnings = [];
$errors = [];
$critical = [];

// Check 1: Frontend Assets Built
echo "Checking frontend assets...\n";
if (file_exists(__DIR__ . '/public/build/manifest.json')) {
    $checks[] = "✅ Frontend assets built (public/build exists)";
} else {
    $critical[] = "❌ CRITICAL: Frontend assets not built! Run 'npm run build'";
}

// Check 2: .env.production file
echo "Checking environment files...\n";
if (file_exists(__DIR__ . '/.env.production')) {
    $checks[] = "✅ .env.production template exists";
} else {
    $errors[] = "❌ .env.production file missing";
}

// Check 3: Security files
echo "Checking security configurations...\n";
if (file_exists(__DIR__ . '/public/.htaccess')) {
    $htaccess = file_get_contents(__DIR__ . '/public/.htaccess');
    if (strpos($htaccess, 'Force HTTPS') !== false) {
        $checks[] = "✅ .htaccess with HTTPS enforcement exists";
    } else {
        $warnings[] = "⚠️ .htaccess exists but HTTPS not enforced";
    }
} else {
    $errors[] = "❌ public/.htaccess missing";
}

// Check 4: Helper scripts
echo "Checking deployment helper scripts...\n";
$helpers = [
    'create_storage_link.php',
    'export_database.bat',
    'clear_cache.php',
    'production_optimize.php'
];

foreach ($helpers as $helper) {
    if (file_exists(__DIR__ . '/' . $helper)) {
        $checks[] = "✅ Helper script: $helper";
    } else {
        $warnings[] = "⚠️ Helper script missing: $helper";
    }
}

// Check 5: Documentation
echo "Checking documentation...\n";
$docs = [
    'ZEALOTAGRIWORKS_DEPLOYMENT_GUIDE.md',
    'QUICK_DEPLOYMENT_CHECKLIST.md',
    'DO_NOT_UPLOAD_TO_PRODUCTION.txt',
    'PRODUCTION_READY_SUMMARY.md'
];

foreach ($docs as $doc) {
    if (file_exists(__DIR__ . '/' . $doc)) {
        $checks[] = "✅ Documentation: $doc";
    } else {
        $warnings[] = "⚠️ Documentation missing: $doc";
    }
}

// Check 6: Vendor directory
echo "Checking dependencies...\n";
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    $checks[] = "✅ Composer dependencies installed (vendor/ exists)";
} else {
    $critical[] = "❌ CRITICAL: vendor/ directory missing! Run 'composer install --no-dev'";
}

// Check 7: Storage structure
echo "Checking storage structure...\n";
$storageDirs = [
    'storage/app',
    'storage/app/public',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs'
];

$storageOk = true;
foreach ($storageDirs as $dir) {
    if (!file_exists(__DIR__ . '/' . $dir)) {
        $storageOk = false;
        $errors[] = "❌ Missing directory: $dir";
    }
}

if ($storageOk) {
    $checks[] = "✅ Storage directory structure complete";
}

// Check 8: Bootstrap cache
echo "Checking bootstrap cache...\n";
if (file_exists(__DIR__ . '/bootstrap/cache')) {
    $checks[] = "✅ Bootstrap cache directory exists";
} else {
    $errors[] = "❌ bootstrap/cache directory missing";
}

// Check 9: Database migrations
echo "Checking database migrations...\n";
$migrations = glob(__DIR__ . '/database/migrations/*.php');
if (count($migrations) > 0) {
    $checks[] = "✅ Database migrations present (" . count($migrations) . " files)";
} else {
    $errors[] = "❌ No database migrations found";
}

// Check 10: Routes files
echo "Checking routes...\n";
$routes = ['web.php', 'api.php', 'poultry.php', 'admin-dashboard.php'];
$routesOk = true;
foreach ($routes as $route) {
    if (!file_exists(__DIR__ . '/routes/' . $route)) {
        $routesOk = false;
        $errors[] = "❌ Missing route file: routes/$route";
    }
}

if ($routesOk) {
    $checks[] = "✅ All route files present";
}

// Check 11: Config files
echo "Checking configuration files...\n";
$configs = ['app.php', 'database.php', 'session.php', 'cache.php'];
$configsOk = true;
foreach ($configs as $config) {
    if (!file_exists(__DIR__ . '/config/' . $config)) {
        $configsOk = false;
        $errors[] = "❌ Missing config file: config/$config";
    }
}

if ($configsOk) {
    $checks[] = "✅ Core configuration files present";
}

// Check 12: Key application files
echo "Checking key application files...\n";
$keyFiles = [
    'artisan',
    'composer.json',
    'composer.lock',
    'public/index.php'
];

$filesOk = true;
foreach ($keyFiles as $file) {
    if (!file_exists(__DIR__ . '/' . $file)) {
        $filesOk = false;
        $critical[] = "❌ CRITICAL: Missing key file: $file";
    }
}

if ($filesOk) {
    $checks[] = "✅ All key application files present";
}

// Check 13: Node modules (should NOT exist for upload)
echo "Checking for files that should NOT be uploaded...\n";
if (file_exists(__DIR__ . '/node_modules')) {
    $warnings[] = "⚠️ node_modules/ directory exists (exclude from upload)";
} else {
    $checks[] = "✅ node_modules/ not present (good for production)";
}

if (file_exists(__DIR__ . '/.git')) {
    $warnings[] = "⚠️ .git/ directory exists (exclude from upload)";
} else {
    $checks[] = "✅ .git/ not present (good for production)";
}

// Check 14: .env file (should NOT exist in repo)
if (file_exists(__DIR__ . '/.env')) {
    $warnings[] = "⚠️ .env file exists (DO NOT upload this file!)";
}

// Print Results
echo "\n\n";
echo "📊 VERIFICATION RESULTS\n";
echo "====================================================\n\n";

// Critical Issues
if (!empty($critical)) {
    echo "🚨 CRITICAL ISSUES (Must fix before deployment):\n";
    foreach ($critical as $item) {
        echo "   $item\n";
    }
    echo "\n";
}

// Errors
if (!empty($errors)) {
    echo "❌ ERRORS (Should be fixed):\n";
    foreach ($errors as $item) {
        echo "   $item\n";
    }
    echo "\n";
}

// Warnings
if (!empty($warnings)) {
    echo "⚠️ WARNINGS (Review recommended):\n";
    foreach ($warnings as $item) {
        echo "   $item\n";
    }
    echo "\n";
}

// Successful Checks
if (!empty($checks)) {
    echo "✅ PASSED CHECKS:\n";
    foreach ($checks as $item) {
        echo "   $item\n";
    }
    echo "\n";
}

// Overall Status
$totalChecks = count($checks) + count($warnings) + count($errors) + count($critical);
$passedChecks = count($checks);
$readinessScore = $totalChecks > 0 ? round(($passedChecks / $totalChecks) * 100) : 0;

echo "====================================================\n";
echo "📈 Overall Readiness Score: $readinessScore% ($passedChecks/$totalChecks checks passed)\n";
echo "====================================================\n\n";

// Final Verdict
if (!empty($critical)) {
    echo "🚫 DEPLOYMENT BLOCKED\n";
    echo "Critical issues must be resolved before deployment.\n\n";
    exit(1);
} elseif (count($errors) > 3) {
    echo "⚠️ NOT RECOMMENDED FOR DEPLOYMENT\n";
    echo "Multiple errors detected. Fix errors before deploying.\n\n";
    exit(1);
} elseif ($readinessScore >= 90) {
    echo "🎉 READY FOR PRODUCTION DEPLOYMENT!\n";
    echo "Your system meets all production requirements.\n\n";
    echo "📋 Next Steps:\n";
    echo "1. Run: export_database.bat\n";
    echo "2. Create deployment package (ZIP)\n";
    echo "3. Follow: QUICK_DEPLOYMENT_CHECKLIST.md\n";
    echo "4. Upload and configure on production server\n\n";
    exit(0);
} elseif ($readinessScore >= 75) {
    echo "✅ MOSTLY READY FOR DEPLOYMENT\n";
    echo "Minor issues detected. Review warnings before deploying.\n\n";
    exit(0);
} else {
    echo "⚠️ NOT READY FOR DEPLOYMENT\n";
    echo "Multiple issues need attention before going live.\n\n";
    exit(1);
}
