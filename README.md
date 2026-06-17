# Shopify CSV Import System

## Overview

This application imports Shopify product data from a CSV file and creates products in Shopify using GraphQL API integration.

The system processes uploads asynchronously using Laravel Queues and provides a dashboard to monitor import status and errors.

---

## Features

### CSV Upload

* Upload Shopify-compatible CSV files
* File validation
* Secure file storage

### Background Processing

* Queue-based processing using Laravel Jobs
* Retry mechanism for failed jobs
* Error handling and logging

### Product Import

* Parse CSV records
* Save products in local database
* Update existing products using SKU
* Prevent duplicate product creation

### Shopify Integration

* GraphQL API integration
* Product creation in Shopify
* Shopify Product ID mapping
* Collection assignment support

### Dashboard

* View import history
* Import status tracking
* Failed record tracking
* Error message display
* Import statistics

---

## Technologies Used

* Laravel 12
* MySQL
* Shopify GraphQL API
* Laravel Queues
* Bootstrap 5

---

## Database Structure

### uploads

Stores uploaded CSV files.

### products

Stores imported products and Shopify Product IDs.

### import_records

Tracks success and failure of imported products.

### error_logs

Stores processing errors.

---

## Setup Instructions

### Clone Repository

```bash
git clone <repository-url>
```

### Install Dependencies

```bash
composer install
```

### Configure Environment

Create .env file and update:

```env
DB_DATABASE=shopify_import_system
DB_USERNAME=root
DB_PASSWORD=

SHOPIFY_STORE_URL=your-store.myshopify.com
SHOPIFY_ACCESS_TOKEN=your-token
SHOPIFY_COLLECTION_ID=your-collection-id
```

### Generate Application Key

```bash
php artisan key:generate
```

### Run Migrations

```bash
php artisan migrate
```

### Create Storage Link

```bash
php artisan storage:link
```

### Start Queue Worker

```bash
php artisan queue:work
```

### Start Application

```bash
php artisan serve
```

---

## Testing Instructions

1. Open application
2. Upload sample CSV file
3. Verify upload record creation
4. Verify products are imported
5. Verify products are created in Shopify
6. Verify dashboard statistics update
7. Verify Shopify Product IDs are saved

---

## Design Decisions

### Queue Processing

Used Laravel Queues to process large CSV files asynchronously and prevent request timeout issues.

### SKU-Based Updates

Used SKU as the unique identifier and implemented updateOrCreate() to avoid duplicate products.

### Import Tracking

Implemented import_records table to track success and failure of each product import.

### GraphQL Integration

Implemented Shopify GraphQL API for product creation as a bonus feature.

---

## Author

Pratik Alle
