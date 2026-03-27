#!/bin/bash

# Teacher Management System - Setup Script

echo "================================"
echo "Teacher Management System Setup"
echo "================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check PHP
echo "Checking PHP installation..."
if ! command -v php &> /dev/null; then
    echo -e "${RED}PHP is not installed${NC}"
    exit 1
fi
echo -e "${GREEN}✓ PHP $(php -v | head -n 1 | awk '{print $2}') found${NC}"

# Check Composer
echo "Checking Composer installation..."
if ! command -v composer &> /dev/null; then
    echo -e "${RED}Composer is not installed${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Composer found${NC}"

# Check Node.js
echo "Checking Node.js installation..."
if ! command -v node &> /dev/null; then
    echo -e "${RED}Node.js is not installed${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Node.js $(node -v) found${NC}"

# Check npm
echo "Checking npm installation..."
if ! command -v npm &> /dev/null; then
    echo -e "${RED}npm is not installed${NC}"
    exit 1
fi
echo -e "${GREEN}✓ npm $(npm -v) found${NC}"

echo ""
echo -e "${YELLOW}Setting up backend...${NC}"
cd backend
composer install
echo -e "${GREEN}✓ Backend dependencies installed${NC}"

echo ""
echo -e "${YELLOW}Setting up frontend...${NC}"
cd ../frontend
npm install
echo -e "${GREEN}✓ Frontend dependencies installed${NC}"

cd ..
echo ""
echo -e "${GREEN}================================${NC}"
echo -e "${GREEN}Setup Complete!${NC}"
echo -e "${GREEN}================================${NC}"
echo ""
echo "Next steps:"
echo "1. Configure database in backend/.env"
echo "2. Run backend: cd backend && php spark serve"
echo "3. Run frontend: cd frontend && npm start"
echo ""
echo "See QUICKSTART.md for detailed setup instructions"
