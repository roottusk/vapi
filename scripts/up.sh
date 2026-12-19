#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
echo "Building and starting vAPI (docker compose)..."
echo "Composer packages install in the image and, if needed, on first container start."
docker compose up -d --build
echo
echo "App:        http://localhost:8888/vapi"
echo "phpMyAdmin: http://localhost:8889"
echo "MySQL:      localhost:3306 (user/pass vapi / vapi123456)"
echo "First start may take a minute while Composer installs vapi/vendor."
echo
echo "Import Postman files from ./postman/"
echo "Set Postman env host to localhost:8888"
