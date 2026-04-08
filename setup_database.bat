@echo off
echo Setting up database...
echo.

echo Running migrations...
php artisan migrate --force
echo.

echo Seeding database with 75 items and users...
php artisan db:seed --class=InventoryAndSalesSeeder
echo.

echo Done!
pause

