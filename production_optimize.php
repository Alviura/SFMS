<?php
/**
 * KingSmart Farm - Production Optimization Script
 * 
 * This script optimizes the Laravel application for production deployment.
 * Run this script AFTER uploading files to production server.
 * 
 * Usage: Visit https://yourdomain.com/production_optimize.php in browser
 * OR run: php production_optimize.php
 * 
 * IMPORTANT: Delete this file after running it!
 */

// Prevent running on local development
if (php_sapi_name() !== 'cli' && (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on')) {
    die('⚠️ This script should only run on HTTPS production servers!');
}

echo "🚀 KingSmart Farm - Production Optimization Script\n";
echo "==================================================\n\n";

// Change to Laravel root directory
$laravelRoot = __DIR__;
chdir($laravelRoot);

$results = [];
$errors = [];

// 1. Clear all caches
echo "1️⃣ Clearing application cache...\n";
try {
    exec('php artisan cache:clear 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Application cache cleared";
    } else {
        $errors[] = "❌ Failed to clear application cache";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error clearing cache: " . $e->getMessage();
}

// 2. Clear config cache
echo "2️⃣ Clearing config cache...\n";
try {
    exec('php artisan config:clear 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Config cache cleared";
    } else {
        $errors[] = "❌ Failed to clear config cache";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error clearing config cache: " . $e->getMessage();
}

// 3. Clear route cache
echo "3️⃣ Clearing route cache...\n";
try {
    exec('php artisan route:clear 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Route cache cleared";
    } else {
        $errors[] = "❌ Failed to clear route cache";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error clearing route cache: " . $e->getMessage();
}

// 4. Clear view cache
echo "4️⃣ Clearing view cache...\n";
try {
    exec('php artisan view:clear 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ View cache cleared";
    } else {
        $errors[] = "❌ Failed to clear view cache";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error clearing view cache: " . $e->getMessage();
}

// 5. Optimize config for production
echo "5️⃣ Optimizing configuration...\n";
try {
    exec('php artisan config:cache 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Configuration cached for production";
    } else {
        $errors[] = "❌ Failed to cache configuration";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error caching config: " . $e->getMessage();
}

// 6. Optimize routes
echo "6️⃣ Optimizing routes...\n";
try {
    exec('php artisan route:cache 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Routes cached for production";
    } else {
        $errors[] = "❌ Failed to cache routes";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error caching routes: " . $e->getMessage();
}

// 7. Optimize views
echo "7️⃣ Optimizing views...\n";
try {
    exec('php artisan view:cache 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Views compiled for production";
    } else {
        $errors[] = "❌ Failed to compile views";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error compiling views: " . $e->getMessage();
}

// 8. Optimize autoloader
echo "8️⃣ Optimizing autoloader...\n";
try {
    exec('composer dump-autoload --optimize 2>&1', $output, $return);
    if ($return === 0) {
        $results[] = "✅ Autoloader optimized";
    } else {
        $errors[] = "⚠️ Composer not available (manual optimization needed)";
    }
} catch (Exception $e) {
    $errors[] = "⚠️ Composer optimization skipped: " . $e->getMessage();
}

// 9. Check storage permissions
echo "9️⃣ Checking storage permissions...\n";
$storageWritable = is_writable($laravelRoot . '/storage');
$bootstrapWritable = is_writable($laravelRoot . '/bootstrap/cache');

if ($storageWritable && $bootstrapWritable) {
    $results[] = "✅ Storage directories are writable";
} else {
    if (!$storageWritable) {
        $errors[] = "❌ storage/ directory is not writable";
    }
    if (!$bootstrapWritable) {
        $errors[] = "❌ bootstrap/cache/ directory is not writable";
    }
}

// 10. Check .env file
echo "🔟 Checking .env configuration...\n";
$envPath = $laravelRoot . '/.env';
if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    
    // Check critical settings
    $checks = [
        'APP_ENV=production' => strpos($envContent, 'APP_ENV=production') !== false,
        'APP_DEBUG=false' => strpos($envContent, 'APP_DEBUG=false') !== false,
        'APP_KEY is set' => strpos($envContent, 'APP_KEY=base64:') !== false && strlen($envContent) > 100,
    ];
    
    foreach ($checks as $check => $result) {
        if ($result) {
            $results[] = "✅ $check";
        } else {
            $errors[] = "❌ $check is not configured correctly";
        }
    }
} else {
    $errors[] = "❌ .env file not found!";
}

// Print results
echo "\n\n";
echo "📊 OPTIMIZATION RESULTS\n";
echo "==================================================\n\n";

if (!empty($results)) {
    echo "✅ SUCCESSFUL OPERATIONS:\n";
    foreach ($results as $result) {
        echo "   $result\n";
    }
    echo "\n";
}

if (!empty($errors)) {
    echo "⚠️ WARNINGS & ERRORS:\n";
    foreach ($errors as $error) {
        echo "   $error\n";
    }
    echo "\n";
}

// Summary
$successCount = count($results);
$errorCount = count($errors);
$total = $successCount + $errorCount;
$percentage = $total > 0 ? round(($successCount / $total) * 100) : 0;

echo "==================================================\n";
echo "Summary: $successCount successful, $errorCount warnings/errors\n";
echo "Optimization Level: $percentage%\n";
echo "==================================================\n\n";

if ($errorCount === 0) {
    echo "🎉 SUCCESS! Your application is fully optimized for production.\n\n";
} elseif ($percentage >= 70) {
    echo "✅ GOOD! Your application is mostly optimized. Review warnings above.\n\n";
} else {
    echo "⚠️ ATTENTION NEEDED! Please fix the errors above before going live.\n\n";
}

echo "📝 NEXT STEPS:\n";
echo "1. Review any warnings or errors above\n";
echo "2. Test your application: visit your domain\n";
echo "3. Run database migrations if needed\n";
echo "4. Create admin user account\n";
echo "5. DELETE this file for security!\n\n";

echo "⚠️ IMPORTANT: Delete production_optimize.php after use!\n";
echo "==================================================\n";
