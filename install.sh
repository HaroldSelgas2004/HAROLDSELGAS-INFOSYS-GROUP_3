#!/bin/bash

echo "========================================="
echo "BoardingHub Installation Script"
echo "========================================="
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if .env exists
if [ ! -f .env ]; then
    echo -e "${YELLOW}Creating .env file...${NC}"
    cp .env.example .env
    echo -e "${GREEN}✓ .env file created${NC}"
else
    echo -e "${YELLOW}⚠ .env file already exists${NC}"
fi

# Install Composer dependencies
echo ""
echo -e "${YELLOW}Installing Composer dependencies...${NC}"
composer install
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Composer dependencies installed${NC}"
else
    echo -e "${RED}✗ Failed to install Composer dependencies${NC}"
    exit 1
fi

# Install NPM dependencies
echo ""
echo -e "${YELLOW}Installing NPM dependencies...${NC}"
npm install
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ NPM dependencies installed${NC}"
else
    echo -e "${RED}✗ Failed to install NPM dependencies${NC}"
    exit 1
fi

# Generate application key
echo ""
echo -e "${YELLOW}Generating application key...${NC}"
php artisan key:generate
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Application key generated${NC}"
else
    echo -e "${RED}✗ Failed to generate application key${NC}"
    exit 1
fi

# Create storage link
echo ""
echo -e "${YELLOW}Creating storage link...${NC}"
php artisan storage:link
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Storage link created${NC}"
else
    echo -e "${YELLOW}⚠ Storage link may already exist${NC}"
fi

# Set permissions
echo ""
echo -e "${YELLOW}Setting permissions...${NC}"
chmod -R 775 storage bootstrap/cache
echo -e "${GREEN}✓ Permissions set${NC}"

# Build frontend assets
echo ""
echo -e "${YELLOW}Building frontend assets...${NC}"
npm run build
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Frontend assets built${NC}"
else
    echo -e "${RED}✗ Failed to build frontend assets${NC}"
    exit 1
fi

echo ""
echo -e "${GREEN}=========================================${NC}"
echo -e "${GREEN}Installation Complete!${NC}"
echo -e "${GREEN}=========================================${NC}"
echo ""
echo -e "${YELLOW}Next Steps:${NC}"
echo "1. Configure your database in .env file"
echo "2. Run: php artisan migrate --seed"
echo "3. Run: php artisan serve"
echo "4. Visit: http://localhost:8000"
echo ""
echo -e "${YELLOW}Demo Accounts:${NC}"
echo "Landlord: landlord@boardinghub.com / password123"
echo "Tenant: tenant@boardinghub.com / password123"
echo ""
