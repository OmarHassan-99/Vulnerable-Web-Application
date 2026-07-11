#!/bin/bash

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
