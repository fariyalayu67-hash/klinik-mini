<?php
require 'bootstrap/app.php';
$app = app();

$html = view('auth.login_user')->render();

echo "=== TESTING LINKS IN LOGIN USER PAGE ===\n\n";

if (strpos($html, 'href="http://127.0.0.1:8000/register"') !== false) {
    echo "✅ Register Link: Found\n";
} else {
    echo "❌ Register Link: NOT FOUND\n";
    if (strpos($html, '/register') !== false) {
        echo "   But /register path found\n";
    }
}

if (strpos($html, 'href="http://127.0.0.1:8000/forgot-password"') !== false) {
    echo "✅ Forgot Password Link: Found\n";
} else {
    echo "❌ Forgot Password Link: NOT FOUND\n";
    if (strpos($html, '/forgot-password') !== false) {
        echo "   But /forgot-password path found\n";
    }
}

if (strpos($html, 'href="http://127.0.0.1:8000/admin/login"') !== false) {
    echo "✅ Admin Login Link: Found\n";
} else {
    echo "❌ Admin Login Link: NOT FOUND\n";
    if (strpos($html, '/admin/login') !== false) {
        echo "   But /admin/login path found\n";
    }
}

echo "\n=== SAMPLE HTML ===\n";
$lines = explode("\n", $html);
$inLinks = false;
foreach ($lines as $line) {
    if (strpos($line, 'Quick Links') !== false) {
        $inLinks = true;
    }
    if ($inLinks && strpos($line, '</div>') !== false && strpos($line, 'Quick Links') === false) {
        break;
    }
    if ($inLinks) {
        echo $line . "\n";
    }
}
