# PFMS DATABASE SCHEMA - Complete Database Design

## Document Information
- **Project**: KingSmart Farm - Poultry Farm Management System Module
- **Version**: 1.0.0
- **Date**: November 11, 2025
- **Status**: Design Phase

---

## 📋 TABLE OF CONTENTS

1. [Schema Overview](#schema-overview)
2. [Core Production Tables](#core-production-tables)
3. [Feed Management Tables](#feed-management-tables)
4. [Health Management Tables](#health-management-tables)
5. [Inventory Tables](#inventory-tables)
6. [Sales & Distribution Tables](#sales-distribution-tables)
7. [Financial Tables](#financial-tables)
8. [Relationships & Constraints](#relationships-constraints)
9. [Indexes & Performance](#indexes-performance)
10. [Data Dictionary](#data-dictionary)

---

## 1. SCHEMA OVERVIEW

### 1.1 Database Structure

```
PFMS Database Schema (25 Main Tables + Extensions)
├── PRODUCTION MODULE (8 tables)
│   ├── poultry_farms
│   ├── poultry_houses
│   ├── production_cycles
│   ├── poultry_batches
│   ├── daily_production_records
│   ├── egg_collections
│   ├── mortality_records
│   └── harvest_records
│
├── FEED MODULE (4 tables)
│   ├── poultry_feeds
│   ├── feed_formulations
│   ├── feed_ingredients
│   └── feed_issuances
│
├── HEALTH MODULE (4 tables)
│   ├── poultry_health_records
│   ├── vaccination_schedules
│   ├── medication_records
│   └── disease_outbreaks
│
├── INVENTORY MODULE (5 tables)
│   ├── poultry_warehouses
│   ├── poultry_inventory
│   ├── inventory_transactions
│   ├── stock_adjustments
│   └── inventory_categories
│
├── SALES MODULE (6 tables)
│   ├── poultry_customers
│   ├── poultry_orders
│   ├── poultry_order_items
│   ├── poultry_invoices
│   ├── poultry_invoice_items
│   └── poultry_payments
│
└── FINANCIAL MODULE (4 tables + Extensions)
    ├── batch_costs
    ├── cost_allocations
    ├── poultry_budgets
    └── poultry_financial_summaries
```

### 1.2 Naming Conventions

- **Table Names**: Lowercase with underscores (snake_case)
- **Prefix**: All PFMS tables prefixed with `poultry_` or related
- **Primary Keys**: `id` (BIGINT UNSIGNED AUTO_INCREMENT)
- **Foreign Keys**: `{table_name}_id` format
- **Timestamps**: `created_at`, `updated_at`, `deleted_at` (soft deletes)
- **User Tracking**: `created_by`, `updated_by`, `deleted_by`

---

## 2. CORE PRODUCTION TABLES

### 2.1 poultry_farms

**Purpose**: Store farm locations and configuration

```sql
CREATE TABLE poultry_farms (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    location TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    total_capacity INT DEFAULT 0,
    farm_type ENUM('broiler', 'layer', 'mixed') NOT NULL,
    manager_id BIGINT UNSIGNED,
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    established_date DATE,
    contact_person VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(255),
    physical_address TEXT,
    postal_address TEXT,
    description TEXT,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (manager_id) REFERENCES employees(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_farm_type (farm_type),
    INDEX idx_status (status),
    INDEX idx_manager (manager_id)
