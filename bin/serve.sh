#!/bin/bash
# Starts the local development server for this project on http://localhost:8080.
cd "$(dirname "$0")/.." || exit 1
export PHP_CLI_SERVER_WORKERS=8
exec /opt/homebrew/opt/php/bin/php -d memory_limit=512M -d max_execution_time=120 bin/wp --path=public server --host=localhost --port=8080
