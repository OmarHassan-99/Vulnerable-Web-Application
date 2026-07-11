#!/bin/bash
 
# Render (and most PaaS hosts) inject the port to listen on via $PORT.
# Fall back to 10000 (Render's default) if it's not set, e.g. local docker run.
export PORT="${PORT:-10000}"
 
# Point Apache at that port instead of the hardcoded 80
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-enabled/000-default.conf
 
# Start the MySQL service
service mysql start
 
# Wait for MySQL to be fully ready
sleep 3
 
# Automatically execute the setup script (index.php) to create the database and tables
php -r '
  $_POST["submit"] = "Enter";
  include "/var/www/html/index.php";
' > /dev/null 2>&1
 
# Source Apache environment variables and start Apache in the foreground
source /etc/apache2/envvars
exec apache2 -D FOREGROUND