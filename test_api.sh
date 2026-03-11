#!/bin/bash

BASE_URL="${API_BASE_URL:-http://localhost:8081/api}"
USERNAME="${API_USERNAME}"
PASSWORD="${API_PASSWORD}"

if [ -z "$USERNAME" ] || [ -z "$PASSWORD" ]; then
    echo "Error: API_USERNAME and API_PASSWORD environment variables must be set."
    echo "Usage: API_USERNAME=supervisor API_PASSWORD=your_pass ./test_api.sh"
    exit 1
fi

echo "Testing API Login..."

LOGIN_RESPONSE=$(curl -s -X POST "$BASE_URL/login" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d "{\"username\": \"$USERNAME\", \"password\": \"$PASSWORD\"}")

# Extract token using jq
TOKEN=$(echo "$LOGIN_RESPONSE" | jq -r '.token')

if [ "$TOKEN" == "null" ]; then
    echo "Login Failed!"
    echo "Response: $LOGIN_RESPONSE"
    exit 1
fi

echo "Login Successful! Token: $TOKEN"

echo "--------------------------------------------------"

echo "Testing /api/user..."
USER_RESPONSE=$(curl -s -X GET "$BASE_URL/user" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json")

echo "User Response: $USER_RESPONSE"

echo "--------------------------------------------------"

echo "Testing /api/companies..."
COMPANIES_RESPONSE=$(curl -s -X GET "$BASE_URL/companies" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json")

# Print first 200 chars of companies response to avoid spam
echo "Companies Response (truncated): ${COMPANIES_RESPONSE:0:200}..."

echo "--------------------------------------------------"

echo "Testing /api/companies/001..."
COMPANY_RESPONSE=$(curl -s -X GET "$BASE_URL/companies/001" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json")

echo "Company Response: $COMPANY_RESPONSE"

echo "--------------------------------------------------"
echo "API Verification Complete!"
