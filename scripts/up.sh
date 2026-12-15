#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
echo "Building and starting vAPI (docker compose)..."
docker compose up -d --build
echo
echo "App:        http://localhost:8888/vapi"
echo "phpMyAdmin: http://localhost:8889"
echo "MySQL:      localhost:3306 (user/pass vapi / vapi123456)"
echo
echo "Import Postman files from ./postman/"
echo "Set Postman env host to localhost:8888"
