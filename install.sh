#!/bin/bash

# I-Gym Installation Script for Linux/Mac

echo "======================================"
echo "I-Gym Platform Installation Script"
echo "======================================"
echo ""

# Check PHP
echo "Checking PHP installation..."
if ! command -v php &> /dev/null; then
    echo "PHP is not installed. Please install PHP 8.2 or later."
    exit 1
fi

PHP_VERSION=$(php -v | head -n 1 | grep -oE '[0-9]+\.[0-9]+')
echo "✓ PHP $PHP_VERSION found"

# Check Composer
echo "Checking Composer installation..."
if ! command -v composer &> /dev/null; then
    echo "Composer is not installed. Installing Composer..."
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi
echo "✓ Composer found"

# Check Node
echo "Checking Node.js installation..."
if ! command -v node &> /dev/null; then
    echo "Node.js is not installed. Please install Node.js 18 or later."
    exit 1
fi

NODE_VERSION=$(node -v)
echo "✓ Node.js $NODE_VERSION found"

# Check PostgreSQL
echo "Checking PostgreSQL installation..."
if ! command -v psql &> /dev/null; then
    echo "Warning: PostgreSQL is not installed. Please install PostgreSQL 15 or later."
fi

echo ""
echo "======================================"
echo "Setting up Backend (Laravel)"
echo "======================================"

cd backend

echo "Installing backend dependencies..."
composer install

if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env
    php artisan key:generate
    echo "⚠ Please configure your database in .env file"
fi

echo ""
echo "======================================"
echo "Setting up Frontend (React)"
echo "======================================"

cd ../frontend

echo "Installing frontend dependencies..."
npm install

if [ ! -f .env.local ]; then
    echo "Creating .env.local file..."
    echo "VITE_API_URL=http://localhost:8000/api" > .env.local
    echo "VITE_APP_NAME=I-Gym" >> .env.local
fi

echo ""
echo "======================================"
echo "Installation Complete!"
echo "======================================"
echo ""
echo "Next steps:"
echo "1. Configure your database in backend/.env"
echo "2. Run: cd backend && php artisan migrate --seed"
echo "3. Start backend: php artisan serve"
echo "4. Start frontend: cd frontend && npm run dev"
echo ""
echo "Backend URL: http://localhost:8000"
echo "Frontend URL: http://localhost:5173"
echo ""
