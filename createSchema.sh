#!/bin/bash

# MySQL Database Setup Script
# This script creates the database schema using tables.sql

# Database configuration
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_USER="root"
DB_PASSWORD=""
DB_NAME="bootstrap_mvc"
SQL_FILE="tables.sql"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo "=========================================="
echo "  MySQL Database Schema Setup"
echo "=========================================="
echo ""

# Check if SQL file exists
if [ ! -f "$SQL_FILE" ]; then
    echo -e "${RED}Error: SQL file '$SQL_FILE' not found!${NC}"
    exit 1
fi

echo -e "${YELLOW}Executing SQL file: $SQL_FILE${NC}"
echo ""

# Execute the SQL file
# Using mysql command to run the SQL file
if [ -z "$DB_PASSWORD" ]; then
    # No password
    mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" < "$SQL_FILE"
else
    # With password
    mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p"$DB_PASSWORD" < "$SQL_FILE"
fi

# Check if the command was successful
if [ $? -eq 0 ]; then
    echo ""
    echo -e "${GREEN}✓ Database schema created successfully!${NC}"
    echo ""
    echo "Database: $DB_NAME"
    echo "Host: $DB_HOST:$DB_PORT"
    echo "User: $DB_USER"
    echo ""
else
    echo ""
    echo -e "${RED}✗ Failed to create database schema!${NC}"
    echo -e "${YELLOW}Please check your database credentials and try again.${NC}"
    echo ""
    exit 1
fi

echo "=========================================="
