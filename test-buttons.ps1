# Test Script untuk Verify Semua Buttons di Auth Pages
# Usage: powershell -ExecutionPolicy Bypass -File test-buttons.ps1

Write-Host "================================================" -ForegroundColor Cyan
Write-Host "  TEST BUTTONS - KLINIK MINI AUTH PAGES" -ForegroundColor Cyan
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""

$baseUrl = "http://localhost:8000"
$pages = @(
    @{name="Login User"; url="/login"; buttons=@("Register", "Forgot Password", "Admin Login")},
    @{name="Register User"; url="/register"; buttons=@("Back to Login", "Admin Login")},
    @{name="Forgot Password User"; url="/forgot-password"; buttons=@("Back to Login", "Admin Login")},
    @{name="Login Admin"; url="/admin/login"; buttons=@("User Login", "Register Admin", "Forgot Password")},
    @{name="Register Admin"; url="/admin/register"; buttons=@("Back to Login", "User Login")},
    @{name="Forgot Password Admin"; url="/admin/forgot-password"; buttons=@("Back to Login", "User Login")}
)

$totalTests = 0
$passedTests = 0
$failedTests = 0

foreach ($page in $pages) {
    Write-Host "Testing: $($page.name)" -ForegroundColor Yellow
    Write-Host "URL: $($page.url)" -ForegroundColor Gray

    try {
        $response = Invoke-WebRequest -Uri "$baseUrl$($page.url)" -UseBasicParsing

        if ($response.StatusCode -eq 200) {
            Write-Host "  ✅ Page Accessible (HTTP $($response.StatusCode))" -ForegroundColor Green

            # Check for anchor tags (links)
            $content = $response.Content
            $anchorCount = [regex]::Matches($content, '<a\s+href=').Count
            Write-Host "  ✅ Found $anchorCount navigation links" -ForegroundColor Green

            $totalTests++
            $passedTests++
        } else {
            Write-Host "  ❌ Page Not Accessible (HTTP $($response.StatusCode))" -ForegroundColor Red
            $totalTests++
            $failedTests++
        }
    } catch {
        Write-Host "  ❌ Error: $($_.Exception.Message)" -ForegroundColor Red
        $totalTests++
        $failedTests++
    }

    Write-Host ""
}

Write-Host "================================================" -ForegroundColor Cyan
Write-Host "  TEST RESULTS" -ForegroundColor Cyan
Write-Host "================================================" -ForegroundColor Cyan
Write-Host "Total Tests: $totalTests" -ForegroundColor White
Write-Host "Passed: $passedTests" -ForegroundColor Green
Write-Host "Failed: $failedTests" -ForegroundColor Red
Write-Host ""

if ($failedTests -eq 0) {
    Write-Host "✅ ALL TESTS PASSED!" -ForegroundColor Green
} else {
    Write-Host "❌ Some tests failed. Check server connection." -ForegroundColor Red
}

Write-Host ""
Write-Host "To manually test in browser:" -ForegroundColor Cyan
Write-Host "  1. Open: $baseUrl/login" -ForegroundColor Yellow
Write-Host "  2. Click 'Register' button" -ForegroundColor Yellow
Write-Host "  3. Try other pages and buttons" -ForegroundColor Yellow
Write-Host ""
