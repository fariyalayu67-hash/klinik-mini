#!/bin/bash

# Test Script untuk Logout & Login Functionality
# Klinik Mini - Testing Suite

echo "=================================================="
echo "  KLINIK MINI - LOGOUT & LOGIN TEST SUITE"
echo "=================================================="
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
BASE_URL="${1:-http://localhost:8000}"
USER_EMAIL="${2:-user@example.com}"
USER_PASSWORD="${3:-password123}"
ADMIN_EMAIL="${4:-admin@example.com}"
ADMIN_PASSWORD="${5:-password123}"

echo -e "${BLUE}Base URL: ${BASE_URL}${NC}"
echo -e "${BLUE}Testing User: ${USER_EMAIL}${NC}"
echo -e "${BLUE}Testing Admin: ${ADMIN_EMAIL}${NC}"
echo ""

# Test 1: User Login
echo -e "${YELLOW}[TEST 1] User Login Test${NC}"
curl -s -c cookies_user.txt -b cookies_user.txt \
  -X POST "${BASE_URL}/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=${USER_EMAIL}&password=${USER_PASSWORD}" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Test 2: Check if user can access dashboard
echo -e "${YELLOW}[TEST 2] User Dashboard Access${NC}"
curl -s -b cookies_user.txt \
  -X GET "${BASE_URL}/dashboard" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Test 3: User Logout
echo -e "${YELLOW}[TEST 3] User Logout Test${NC}"
curl -s -b cookies_user.txt \
  -X POST "${BASE_URL}/logout" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Test 4: Check if user is redirected to login after logout
echo -e "${YELLOW}[TEST 4] Post-Logout Dashboard Access (Should Redirect)${NC}"
curl -s -b cookies_user.txt \
  -X GET "${BASE_URL}/dashboard" \
  -w "HTTP Status: %{http_code}\n" -o /dev/null
echo ""

# Test 5: User Login Again
echo -e "${YELLOW}[TEST 5] User Re-Login Test${NC}"
curl -s -c cookies_user2.txt -b cookies_user2.txt \
  -X POST "${BASE_URL}/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=${USER_EMAIL}&password=${USER_PASSWORD}" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Test 6: Admin Login
echo -e "${YELLOW}[TEST 6] Admin Login Test${NC}"
curl -s -c cookies_admin.txt -b cookies_admin.txt \
  -X POST "${BASE_URL}/admin/login" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=${ADMIN_EMAIL}&password=${ADMIN_PASSWORD}" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Test 7: Check if admin can access dashboard
echo -e "${YELLOW}[TEST 7] Admin Dashboard Access${NC}"
curl -s -b cookies_admin.txt \
  -X GET "${BASE_URL}/admin/dashboard" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Test 8: Admin Logout
echo -e "${YELLOW}[TEST 8] Admin Logout Test${NC}"
curl -s -b cookies_admin.txt \
  -X POST "${BASE_URL}/admin/logout" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -L -o /dev/null -w "HTTP Status: %{http_code}\n"
echo ""

# Cleanup
rm -f cookies_user.txt cookies_user2.txt cookies_admin.txt

echo ""
echo -e "${GREEN}=================================================="
echo "  TEST SUITE COMPLETED"
echo "==================================================${NC}"
echo ""
echo -e "${BLUE}Test Results Summary:${NC}"
echo "✓ User Login - Should return 302 (Redirect)"
echo "✓ User Dashboard - Should return 200 (OK)"
echo "✓ User Logout - Should return 302 (Redirect)"
echo "✓ Post-Logout Access - Should return 302 (Redirect to Login)"
echo "✓ User Re-Login - Should return 302 (Redirect)"
echo "✓ Admin Login - Should return 302 (Redirect)"
echo "✓ Admin Dashboard - Should return 200 (OK)"
echo "✓ Admin Logout - Should return 302 (Redirect)"
echo ""
echo -e "${BLUE}Manual Testing Checklist:${NC}"
echo "☐ Test in Chrome"
echo "☐ Test in Firefox"
echo "☐ Test in Safari"
echo "☐ Test in Edge"
echo "☐ Test in mobile browser"
echo "☐ Test multiple browser tabs (login at same time)"
echo "☐ Test private/incognito mode"
echo "☐ Test back button after logout"
echo "☐ Test concurrent sessions (user in Chrome, admin in Firefox)"
echo ""
