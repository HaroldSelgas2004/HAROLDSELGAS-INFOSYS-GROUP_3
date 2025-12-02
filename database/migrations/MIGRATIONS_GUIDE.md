# Database Migrations Guide

## Overview
This document lists all migrations for the Boarding House Management System.

## Migration Files (Execute in Order)

1. `2024_01_01_000001_create_users_table.php` - User authentication and profiles
2. `2024_01_01_000002_create_rooms_table.php` - Room information
3. `2024_01_01_000003_create_tenants_table.php` - Tenant records
4. `2024_01_01_000004_create_payments_table.php` - Payment transactions
5. `2024_01_01_000005_create_maintenance_requests_table.php` - Maintenance tickets
6. `2024_01_01_000006_create_announcements_table.php` - System announcements
7. `2024_01_01_000007_create_messages_table.php` - User messaging

## How to Run Migrations

```bash
# Run all migrations
php artisan migrate

# Run migrations with seeding
php artisan migrate --seed

# Rollback last migration
php artisan migrate:rollback

# Rollback all and re-run
php artisan migrate:fresh

# Rollback all, re-run, and seed
php artisan migrate:fresh --seed
```

## Database Schema Diagram

```
users
├── id (PK)
├── name
├── email (unique)
├── password
├── role (landlord/tenant)
├── phone
├── address
├── avatar
└── timestamps

rooms
├── id (PK)
├── room_number (unique)
├── type (Solo/Duo/Squad)
├── floor
├── capacity
├── occupied
├── rent
├── status (Available/Occupied/Maintenance)
├── description
├── amenities
├── image
└── timestamps

tenants
├── id (PK)
├── user_id (FK → users)
├── room_id (FK → rooms)
├── move_in_date
├── move_out_date
├── monthly_rent
├── payment_status
├── emergency_contact
├── notes
└── timestamps

payments
├── id (PK)
├── tenant_id (FK → tenants)
├── month_year
├── amount
├── due_date
├── paid_date
├── status (Paid/Pending/Overdue)
├── payment_method
├── transaction_id
├── receipt_url
├── notes
└── timestamps

maintenance_requests
├── id (PK)
├── tenant_id (FK → tenants)
├── room_id (FK → rooms)
├── issue
├── description
├── priority (High/Medium/Low)
├── status (Pending/In Progress/Completed)
├── date_submitted
├── date_completed
├── photos (JSON)
├── admin_notes
└── timestamps

announcements
├── id (PK)
├── title
├── message
├── priority (Normal/Important/Urgent)
├── sent_to (All/Specific)
├── date
├── is_active
└── timestamps

messages
├── id (PK)
├── sender_id (FK → users)
├── receiver_id (FK → users)
├── message
├── is_read
└── timestamps
```

## Relationships

- **User** hasOne **Tenant**
- **Tenant** belongsTo **User**
- **Tenant** belongsTo **Room**
- **Tenant** hasMany **Payment**
- **Tenant** hasMany **MaintenanceRequest**
- **Room** hasMany **Tenant**
- **Room** hasMany **MaintenanceRequest**
- **User** hasMany **Message** (as sender)
- **User** hasMany **Message** (as receiver)

## Indexes

All foreign keys are automatically indexed. Additional indexes:
- `users.email` - unique index for login
- `rooms.room_number` - unique index for room identification

## Constraints

- ON DELETE CASCADE: tenants, payments, maintenance_requests, messages
- ON DELETE SET NULL: tenants.room_id (allows room deletion without removing tenant)
