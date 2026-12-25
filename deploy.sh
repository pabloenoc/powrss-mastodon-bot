#!/bin/bash
set -e

SERVER="powrss-server"

cd "$(dirname "$0")"

php -l powrss-bot.php
scp powrss-bot.php "$SERVER":.local/bin/powrss-bot.php

echo "Deployed to $SERVER"
