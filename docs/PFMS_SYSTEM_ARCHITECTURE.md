# POULTRY FARM MANAGEMENT SYSTEM (PFMS) - COMPREHENSIVE ARCHITECTURE DOCUMENT

## Document Information
- **Project**: KingSmart Farm - Poultry Farm Management System Module
- **Version**: 1.0.0
- **Date**: November 11, 2025
- **Status**: Planning & Design Phase

---

## 📋 TABLE OF CONTENTS

1. [Executive Summary](#executive-summary)
2. [Current System Analysis](#current-system-analysis)
3. [PFMS Requirements Overview](#pfms-requirements-overview)
4. [System Architecture Design](#system-architecture-design)
5. [Database Schema Design](#database-schema-design)
6. [Module Structure](#module-structure)
7. [Integration with Existing Systems](#integration-with-existing-systems)
8. [Business Logic & Workflows](#business-logic-workflows)
9. [Security & Access Control](#security-access-control)
10. [Performance Considerations](#performance-considerations)
11. [API Design](#api-design)

---

## 1. EXECUTIVE SUMMARY

### 1.1 Overview
The Poultry Farm Management System (PFMS) is a comprehensive new department module being added to the existing KingSmart Farm management platform. This system will manage complete broiler and layer farming operations from chick placement through production, sales, and financial accounting.

### 1.2 Strategic Goals
- **Diversification**: Expand farm operations to include poultry production
- **Integration**: Seamlessly integrate with existing dairy farming operations
- **Automation**: Automate production tracking and cost analysis
- **Profitability**: Enable batch-level profitability analysis
- **Scalability**: Support multiple farms, houses, and production cycles

### 1.3 Key Success Metrics
- **Production Efficiency**: Track FCR (Feed Conversion Ratio) and mortality rates
- **Financial Performance**: Real-time profit/loss per batch and cycle
- **Operational Excellence**: Automated daily performance tracking
- **Data Accuracy**: 99.9% accuracy in production and financial records
- **User Adoption**: 100% staff utilization within 3 months

---

## 2. CURRENT SYSTEM ANALYSIS

### 2.1 Existing System Overview

#### Current Modules
```
KingSmart Farm (Existing System)
├── Livestock Management (Dairy Cows)
│   ├── Cow Records
│   ├── Health Management
│   ├── Breeding (Insemination/Calving)
│   └── Weight Tracking
├── Milk Production
│   ├── Collection & Storage
│   ├── Dispatch & Sales
│   └── Quality Management
├── Feed Management
│   ├── Feed Inventory
│   └── Feeding Records
├── Field & Crop Management
│   ├── Field Records
│   ├── Planting & Harvesting
│   └── Equipment Management
├── Employee Management
│   ├── HR Records
│   ├── Attendance & Payroll
│   └── Task Management
├── Financial Management
│   ├── Chart of Accounts
│   ├── General Ledger
│   ├── Journals & Entries
│   ├── Budgets
│   └── Financial Statements
├── Asset Management
│   ├── Fixed Assets
│   ├── Depreciation
│   └── Maintenance
├── Vehicle Management
│   ├── Fleet Tracking
│   ├── Fuel Logs
│   └── Maintenance
└── Insurance Management
    ├── Policies
    ├── Claims
    └── Payments
```

#### Technology Stack
- **Framework**: Laravel 10.x
- **Database**: MySQL 8.0+
- **Frontend**: Blade Templates with AdminLTE
- **Authentication**: Laravel Built-in Auth + User Approval System
- **Authorization**: Role-Based Access Control (RBAC)
- **UI Framework**: Bootstrap 5 + Custom Responsive Dashboard

#### Existing Infrastructure Assets
1. **Authentication & Authorization**
   - User registration with approval workflow
   - Role-based access control (Admin, Farm Manager, Staff)
   - Activity logging system

2. **Financial System** 
   - Complete Chart of Accounts structure
   - Double-entry accounting system
   - General Ledger with automated entries
   - Journal entry management
   - Financial statements generation

3. **Employee Management**
   - Employee records and profiles
   - Attendance tracking
   - Payroll processing
   - Task assignment system

4. **Reporting Infrastructure**
   - Report generation framework
   - Dashboard components
   - Data visualization tools

5. **Asset Management**
   - Asset registration and tracking
   - Depreciation calculations
   - Maintenance scheduling

### 2.2 Integration Opportunities

#### Reusable Components
1. **Employee Management** - Assign staff to poultry operations
2. **Financial System** - Extend for poultry-specific accounts
3. **Asset Management** - Track poultry equipment and infrastructure
4. **Vehicle Management** - Use for poultry product transportation
5. **Insurance System** - Add poultry-specific insurance policies
6. **Reporting Framework** - Create poultry production reports

#### Shared Services
- User authentication and authorization
- Activity logging
- Help center system
- Notification system
- File storage and media management

---

## 3. PFMS REQUIREMENTS OVERVIEW

### 3.1 Functional Requirements

#### Core Production Management
1. **Multi-Farm & Multi-House Management**
   - Support multiple farm locations
   - Multiple houses per farm with capacity tracking
   - House structure definition (pens, sections)

2. **Production Cycle Management**
   - Define production cycles (start/end dates)
   - Track cycle status (Active, Completed, Archived)
   - Batch management for broilers and layers

3. **Broiler Management**
   - Batch registration and placement
   - Daily performance tracking (mortality, feed, weight, FCR)
   - Growth projections and analytics
   - Harvest management and grading

4. **Layer Management**
   - Pullet management through life stages
   - Egg production tracking (daily collection by grade)
   - Flock performance analysis
   - Production percentage calculations

5. **Feed & Nutrition**
   - Feed formulation management
   - Ingredient tracking
   - Daily feed issuance per batch
   - FCR analysis and optimization

6. **Health Management**
   - Vaccination scheduling
   - Medication tracking
   - Disease outbreak management
   - Mortality analysis

7. **Inventory & Warehouse**
   - Multi-warehouse support
   - Categorized inventory (Feed, Meds, Equipment, Packaging)
   - Stock alerts and reorder levels
   - FIFO/LIFO/Weighted Average valuation

8. **Sales & Distribution**
   - Customer management
   - Order processing (Eggs, Broilers, By-products)
   - Pricing schemes (Wholesale, Retail, Contract)
   - Delivery and logistics

#### Financial Requirements
1. **Cost Accounting**
   - Batch-level cost tracking
   - Cost per kg live weight
   - Cost per dozen eggs
   - Profitability analysis per flock

2. **Accounts Payable**
   - Supplier invoice management
   - Payment schedules
   - Vendor statements

3. **Accounts Receivable**
   - Customer invoicing
   - Payment tracking
   - Credit management

4. **Banking & Cash Management**
   - Multiple bank accounts
   - Bank reconciliations
   - Petty cash management

#### Analytics & Reporting
1. **Real-time Dashboards**
   - KPIs: Mortality, FCR, Egg rate, Profit margin
   - Production performance metrics
   - Financial summaries

2. **Custom Reports**
   - Batch performance reports
   - Financial statements (Trial Balance, P&L, Balance Sheet)
   - Comparative analysis
   - Export capabilities (PDF, Excel, CSV)

### 3.2 Non-Functional Requirements

#### Performance
- **Response Time**: < 2 seconds for page loads
- **Concurrent Users**: Support 50+ simultaneous users
- **Data Processing**: Handle 10,000+ daily records
- **Report Generation**: < 5 seconds for standard reports

#### Scalability
- Support 100+ poultry houses
- Manage 50+ simultaneous production batches
- Store 5 years of historical data
- Handle seasonal peak loads

#### Security
- Role-based access control
- Data encryption (at rest and in transit)
- Audit trail for all transactions
- Regular automated backups

#### Usability
- Mobile-responsive interface
- Intuitive navigation
- Context-sensitive help
- Offline data entry capability (future enhancement)

#### Compatibility
- Modern browsers (Chrome, Firefox, Safari, Edge)
- Tablet and mobile device support
- Integration with existing farm modules

---

## 4. SYSTEM ARCHITECTURE DESIGN

### 4.1 Overall Architecture Pattern

**Modular Monolith with Service-Oriented Design**

```
┌─────────────────────────────────────────────────────────────┐
│                    Presentation Layer                        │
│  (Blade Views, JavaScript, CSS, Responsive Dashboard)       │
└───────────────────────────┬─────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────┐
│                   Application Layer                          │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │  Controllers │  │  Middleware  │  │   Requests   │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
└───────────────────────────┬─────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────┐
│                    Service Layer                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │   Poultry    │  │   Finance    │  │  Analytics   │     │
│  │   Services   │  │   Services   │  │   Services   │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │   Inventory  │  │    Sales     │  │   Report     │     │
│  │   Services   │  │   Services   │  │   Services   │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
└───────────────────────────┬─────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────┐
│                    Domain Layer                              │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │   Eloquent   │  │   Business   │  │     DTOs     │     │
│  │    Models    │  │    Rules     │  │              │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
└───────────────────────────┬─────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────┐
│                  Data Access Layer                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │  Repositories│  │   Database   │  │     Cache    │     │
│  │              │  │   (MySQL)    │  │    (Redis)   │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
└─────────────────────────────────────────────────────────────┘
```

### 4.2 PFMS Module Architecture

```
app/Poultry/
├── Controllers/
│   ├── FarmController.php
│   ├── HouseController.php
│   ├── BatchController.php
│   ├── BroilerController.php
│   ├── LayerController.php
│   ├── ProductionRecordController.php
│   ├── EggCollectionController.php
│   ├── PoultryFeedController.php
│   ├── PoultryHealthController.php
│   ├── VaccinationScheduleController.php
│   ├── MortalityRecordController.php
│   ├── PoultryInventoryController.php
│   ├── WarehouseController.php
│   ├── PoultryCustomerController.php
│   ├── PoultryOrderController.php
│   ├── PoultryInvoiceController.php
│   ├── HarvestController.php
│   ├── GradingController.php
│   └── PoultryReportController.php
├── Models/
│   ├── PoultryFarm.php
│   ├── PoultryHouse.php
│   ├── ProductionCycle.php
│   ├── PoultryBatch.php
│   ├── BroilerRecord.php
│   ├── LayerRecord.php
│   ├── DailyProduction.php
│   ├── EggCollection.php
│   ├── EggGrade.php
│   ├── PoultryFeed.php
│   ├── FeedFormulation.php
│   ├── FeedIssuance.php
│   ├── PoultryHealth.php
│   ├── VaccinationSchedule.php
│   ├── MedicationRecord.php
│   ├── MortalityRecord.php
│   ├── PoultryInventory.php
│   ├── PoultryWarehouse.php
│   ├── PoultryCustomer.php
│   ├── PoultryOrder.php
│   ├── PoultryInvoice.php
│   ├── HarvestRecord.php
│   └── GradingRecord.php
├── Services/
│   ├── ProductionService.php
│   ├── BatchManagementService.php
│   ├── FeedService.php
│   ├── HealthService.php
│   ├── InventoryService.php
│   ├── SalesService.php
│   ├── CostAccountingService.php
│   ├── AnalyticsService.php
│   └── ReportingService.php
├── Repositories/
│   ├── PoultryRepository.php
│   ├── BatchRepository.php
│   ├── ProductionRepository.php
│   └── InventoryRepository.php
├── Requests/
│   ├── StoreFarmRequest.php
│   ├── StoreBatchRequest.php
│   ├── StoreProductionRecordRequest.php
│   └── [Other validation requests]
├── Resources/
│   ├── PoultryFarmResource.php
│   ├── BatchResource.php
│   └── ProductionRecordResource.php
└── Events/
    ├── BatchCreated.php
    ├── ProductionRecorded.php
    ├── MortalityThresholdExceeded.php
    └── HarvestCompleted.php
```

### 4.3 Integration Points with Existing System

```
┌─────────────────────────────────────────────────────────────┐
│                    SHARED COMPONENTS                         │
├─────────────────────────────────────────────────────────────┤
│  • User Authentication & Authorization                       │
│  • Role-Based Access Control                                 │
│  • Activity Logging                                          │
│  • Employee Management                                       │
│  • Financial System (Chart of Accounts, Ledger)            │
│  • Asset Management                                          │
│  • Vehicle Management                                        │
│  • Insurance System                                          │
│  • Help Center                                               │
│  • Notification System                                       │
└─────────────────────────────────────────────────────────────┘
                            │
        ┌───────────────────┴───────────────────┐
        │                                       │
┌───────▼──────────┐                   ┌───────▼──────────┐
│  DAIRY FARMING   │                   │  POULTRY FARMING │
│                  │                   │                  │
│ • Cow Management │                   │ • Farm Setup     │
│ • Milk Production│                   │ • Broiler Mgmt   │
│ • Breeding       │                   │ • Layer Mgmt     │
│ • Health Records │                   │ • Egg Collection │
│ • Feed Records   │                   │ • Feed Mgmt      │
└──────────────────┘                   │ • Health & Vac   │
                                       │ • Harvest        │
                                       │ • Sales          │
                                       └──────────────────┘
```

---

## 5. DATABASE SCHEMA DESIGN

### 5.1 Core Poultry Tables

#### 5.1.1 poultry_farms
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
    description TEXT,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (manager_id) REFERENCES employees(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id),
    INDEX idx_farm_type (farm_type),
    INDEX idx_status (status)
);
```

#### 5.1.2 poultry_houses
```sql
CREATE TABLE poultry_houses (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    farm_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    house_number VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    current_occupancy INT DEFAULT 0,
    house_type ENUM('broiler', 'layer', 'brooding', 'growing') NOT NULL,
    length DECIMAL(8, 2),
    width DECIMAL(8, 2),
    height DECIMAL(8, 2),
    area DECIMAL(10, 2),
    number_of_sections INT DEFAULT 1,
    ventilation_type ENUM('natural', 'mechanical', 'hybrid'),
    feeding_system ENUM('manual', 'automatic', 'semi-automatic'),
    watering_system ENUM('manual', 'nipple', 'bell_drinker'),
    status ENUM('available', 'occupied', 'maintenance', 'cleaning') DEFAULT 'available',
    last_cleaning_date DATE,
    last_disinfection_date DATE,
    equipment_details TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (farm_id) REFERENCES poultry_farms(id) ON DELETE CASCADE,
    UNIQUE KEY unique_farm_house (farm_id, house_number),
    INDEX idx_house_type (house_type),
    INDEX idx_status (status)
);
```

#### 5.1.3 production_cycles
```sql
CREATE TABLE production_cycles (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    farm_id BIGINT UNSIGNED NOT NULL,
    cycle_name VARCHAR(255) NOT NULL,
    cycle_number VARCHAR(50) UNIQUE NOT NULL,
    production_type ENUM('broiler', 'layer') NOT NULL,
    start_date DATE NOT NULL,
    expected_end_date DATE,
    actual_end_date DATE,
    status ENUM('planning', 'active', 'completed', 'archived') DEFAULT 'planning',
    total_batches INT DEFAULT 0,
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (farm_id) REFERENCES poultry_farms(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_production_type (production_type),
    INDEX idx_status (status),
    INDEX idx_dates (start_date, expected_end_date)
);
```

#### 5.1.4 poultry_batches
```sql
CREATE TABLE poultry_batches (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_number VARCHAR(50) UNIQUE NOT NULL,
    cycle_id BIGINT UNSIGNED NOT NULL,
    farm_id BIGINT UNSIGNED NOT NULL,
    house_id BIGINT UNSIGNED NOT NULL,
    
    -- Batch Details
    batch_type ENUM('broiler', 'layer') NOT NULL,
    breed VARCHAR(100) NOT NULL,
    source VARCHAR(255),
    supplier_name VARCHAR(255),
    
    -- Quantity
    initial_quantity INT NOT NULL,
    current_quantity INT NOT NULL,
    
    -- Dates
    placement_date DATE NOT NULL,
    expected_harvest_date DATE,
    actual_harvest_date DATE,
    age_at_placement INT DEFAULT 1 COMMENT 'Age in days',
    
    -- Costs
    chick_cost_per_unit DECIMAL(10, 2),
    total_chick_cost DECIMAL(12, 2),
    
    -- Status
    status ENUM('active', 'harvested', 'sold_out', 'terminated') DEFAULT 'active',
    
    -- Performance Tracking
    total_mortality INT DEFAULT 0,
    total_culled INT DEFAULT 0,
    mortality_rate DECIMAL(5, 2) DEFAULT 0,
    
    -- Additional Info
    vaccination_program TEXT,
    notes TEXT,
    
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (cycle_id) REFERENCES production_cycles(id) ON DELETE CASCADE,
    FOREIGN KEY (farm_id) REFERENCES poultry_farms(id) ON DELETE CASCADE,
    FOREIGN KEY (house_id) REFERENCES poultry_houses(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_batch_type (batch_type),
    INDEX idx_status (status),
    INDEX idx_placement_date (placement_date)
);
```

#### 5.1.5 daily_production_records
```sql
CREATE TABLE daily_production_records (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    record_date DATE NOT NULL,
    
    -- Daily Status
    bird_count INT NOT NULL,
     mortality_count INT DEFAULT 0,
    culled_count INT DEFAULT 0,
    mortality_reason TEXT,
    
    -- Feed Consumption
    feed_consumed_kg DECIMAL(10, 2) DEFAULT 0,
    feed_cost DECIMAL(10, 2) DEFAULT 0,
    
    -- Water Consumption
    water_consumed_liters DECIMAL(10, 2) DEFAULT 0,
    
    -- Weight Tracking (for broilers)
    average_weight_grams DECIMAL(8, 2),
    sample_size INT,
    
    -- FCR Calculation
    fcr DECIMAL(5, 3) COMMENT 'Feed Conversion Ratio',
    
    -- Environmental Data
    temperature_celsius DECIMAL(4, 1),
    humidity_percent DECIMAL(4, 1),
    
    -- Health Status
    health_status ENUM('good', 'fair', 'poor', 'disease_outbreak') DEFAULT 'good',
    health_notes TEXT,
    
    -- Recording Info
    recorded_by BIGINT UNSIGNED NOT NULL,
    verified_by BIGINT UNSIGNED,
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id),
    FOREIGN KEY (verified_by) REFERENCES users(id),
    UNIQUE KEY unique_batch_date (batch_id, record_date),
    INDEX idx_record_date (record_date),
    INDEX idx_health_status (health_status)
);
```

#### 5.1.6 egg_collections
```sql
CREATE TABLE egg_collections (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    collection_date DATE NOT NULL,
    collection_time TIME,
    
    -- Egg Counts by Grade
    grade_a_count INT DEFAULT 0,
    grade_b_count INT DEFAULT 0,
    grade_c_count INT DEFAULT 0,
    cracked_count INT DEFAULT 0,
    double_yolk_count INT DEFAULT 0,
    dirty_count INT DEFAULT 0,
    
    -- Total
    total_eggs_collected INT NOT NULL,
    
    -- Weight
    total_weight_kg DECIMAL(10, 2),
    average_weight_grams DECIMAL(6, 2),
    
    -- Production Rate
    production_rate_percent DECIMAL(5, 2),
    
    -- Storage
    stored_in_warehouse_id BIGINT UNSIGNED,
    tray_count INT DEFAULT 0 COMMENT '1 tray = 30 eggs',
    
    -- Quality
    quality_rating ENUM('excellent', 'good', 'fair', 'poor') DEFAULT 'good',
    quality_notes TEXT,
    
    -- Recording
    collected_by BIGINT UNSIGNED NOT NULL,
    verified_by BIGINT UNSIGNED,
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id) ON DELETE CASCADE,
    FOREIGN KEY (stored_in_warehouse_id) REFERENCES poultry_warehouses(id),
    FOREIGN KEY (collected_by) REFERENCES users(id),
    FOREIGN KEY (verified_by) REFERENCES users(id),
    INDEX idx_collection_date (collection_date),
    INDEX idx_batch_date (batch_id, collection_date)
);
```

#### 5.1.7 poultry_feeds
```sql
CREATE TABLE poultry_feeds (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    feed_code VARCHAR(50) UNIQUE NOT NULL,
    feed_name VARCHAR(255) NOT NULL,
    feed_type ENUM('starter', 'grower', 'finisher', 'layer_mash', 'pre_layer', 'custom') NOT NULL,
    suitable_for ENUM('broiler', 'layer', 'both') NOT NULL,
    
    -- Supplier Info
    supplier_name VARCHAR(255),
    supplier_contact VARCHAR(255),
    
    -- Nutrition Info
    protein_percent DECIMAL(5, 2),
    energy_kcal_per_kg DECIMAL(8, 2),
    calcium_percent DECIMAL(5, 2),
    phosphorus_percent DECIMAL(5, 2),
    
    -- Pricing
    cost_per_kg DECIMAL(10, 2) NOT NULL,
    cost_per_bag DECIMAL(10, 2),
    bag_weight_kg DECIMAL(8, 2) DEFAULT 50,
    
    -- Stock
    current_stock_kg DECIMAL(12, 2) DEFAULT 0,
    reorder_level_kg DECIMAL(10, 2) DEFAULT 1000,
    
    -- Status
    status ENUM('active', 'inactive', 'discontinued') DEFAULT 'active',
    
    -- Formulation (for custom feeds)
    formulation_details TEXT,
    ingredients JSON,
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_feed_type (feed_type),
    INDEX idx_suitable_for (suitable_for),
    INDEX idx_status (status)
);
```

#### 5.1.8 feed_issuances
```sql
CREATE TABLE feed_issuances (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    feed_id BIGINT UNSIGNED NOT NULL,
    issuance_date DATE NOT NULL,
    
    -- Quantity
    quantity_kg DECIMAL(10, 2) NOT NULL,
    number_of_bags INT,
    
    -- Cost
    unit_cost DECIMAL(10, 2),
    total_cost DECIMAL(12, 2),
    
    -- Purpose
    feeding_session ENUM('morning', 'afternoon', 'evening', 'supplementary'),
    
    -- Warehouse
    warehouse_id BIGINT UNSIGNED,
    
    -- Recording
    issued_by BIGINT UNSIGNED NOT NULL,
    approved_by BIGINT UNSIGNED,
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id) ON DELETE CASCADE,
    FOREIGN KEY (feed_id) REFERENCES poultry_feeds(id),
    FOREIGN KEY (warehouse_id) REFERENCES poultry_warehouses(id),
    FOREIGN KEY (issued_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    INDEX idx_issuance_date (issuance_date),
    INDEX idx_batch_feed (batch_id, feed_id)
);
```

### 5.2 Additional Database Tables

#### 5.2.1 poultry_health_records
```sql
CREATE TABLE poultry_health_records (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    record_date DATE NOT NULL,
    record_type ENUM('vaccination', 'medication', 'disease', 'inspection') NOT NULL,
    
    -- Health Details
    disease_name VARCHAR(255),
    symptoms TEXT,
    diagnosis TEXT,
    treatment TEXT,
    
    -- Medication Details
    medication_name VARCHAR(255),
    dosage VARCHAR(100),
    administration_method VARCHAR(100),
    withdrawal_period_days INT,
    
    -- Vaccination Details
    vaccine_name VARCHAR(255),
    vaccination_method VARCHAR(100),
    
    -- Impact
    affected_birds INT,
    birds_treated INT,
    birds_culled INT,
    
    -- Cost
    treatment_cost DECIMAL(10, 2),
    
    -- Personnel
    veterinarian_name VARCHAR(255),
    recorded_by BIGINT UNSIGNED NOT NULL,
    
    -- Follow-up
    follow_up_required BOOLEAN DEFAULT FALSE,
    follow_up_date DATE,
    resolution_status ENUM('ongoing', 'resolved', 'chronic') DEFAULT 'ongoing',
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id),
    INDEX idx_record_date (record_date),
    INDEX idx_record_type (record_type),
    INDEX idx_batch_date (batch_id, record_date)
);
```

#### 5.2.2 vaccination_schedules
```sql
CREATE TABLE vaccination_schedules (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    vaccine_name VARCHAR(255) NOT NULL,
    vaccination_date DATE NOT NULL,
    age_in_days INT NOT NULL,
    
    -- Vaccine Details
    vaccine_type VARCHAR(100),
    manufacturer VARCHAR(255),
    batch_number VARCHAR(100),
    expiry_date DATE,
    
    -- Administration
    dosage_per_bird VARCHAR(100),
    administration_method ENUM('injection', 'oral', 'spray', 'drinking_water') NOT NULL,
    total_birds_vaccinated INT,
    
    -- Personnel
    administered_by BIGINT UNSIGNED,
    supervised_by VARCHAR(255),
    
    -- Cost
    cost_per_dose DECIMAL(8, 2),
    total_cost DECIMAL(10, 2),
    
    -- Status
    status ENUM('scheduled', 'completed', 'missed', 'rescheduled') DEFAULT 'scheduled',
    completion_date DATE,
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id) ON DELETE CASCADE,
    FOREIGN KEY (administered_by) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_vaccination_date (vaccination_date),
    INDEX idx_status (status)
);
```

#### 5.2.3 poultry_warehouses
```sql
CREATE TABLE poultry_warehouses (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    warehouse_code VARCHAR(50) UNIQUE NOT NULL,
    warehouse_name VARCHAR(255) NOT NULL,
    farm_id BIGINT UNSIGNED,
    
    -- Location
    location TEXT,
    warehouse_type ENUM('feed', 'medication', 'equipment', 'eggs', 'general') NOT NULL,
    
    -- Capacity
    total_capacity DECIMAL(12, 2) COMMENT 'Capacity in cubic meters or appropriate unit',
    current_utilization DECIMAL(5, 2) DEFAULT 0 COMMENT 'Percentage',
    
    -- Features
    temperature_controlled BOOLEAN DEFAULT FALSE,
    humidity_controlled BOOLEAN DEFAULT FALSE,
    security_level ENUM('basic', 'medium', 'high') DEFAULT 'medium',
    
    -- Management
    manager_id BIGINT UNSIGNED,
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (farm_id) REFERENCES poultry_farms(id) ON DELETE SET NULL,
    FOREIGN KEY (manager_id) REFERENCES employees(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_warehouse_type (warehouse_type),
    INDEX idx_status (status)
);
```

#### 5.2.4 poultry_inventory
```sql
CREATE TABLE poultry_inventory (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    warehouse_id BIGINT UNSIGNED NOT NULL,
    item_code VARCHAR(50) UNIQUE NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category ENUM('feed', 'medication', 'vaccine', 'equipment', 'packaging', 'cleaning', 'other') NOT NULL,
    
    -- Quantity
    current_quantity DECIMAL(12, 2) NOT NULL,
    unit_of_measure VARCHAR(50) NOT NULL,
    reorder_level DECIMAL(10, 2),
    reorder_quantity DECIMAL(10, 2),
    
    -- Pricing
    unit_cost DECIMAL(10, 2),
    total_value DECIMAL(12, 2),
    valuation_method ENUM('FIFO', 'LIFO', 'weighted_average') DEFAULT 'weighted_average',
    
    -- Supplier
    supplier_name VARCHAR(255),
    supplier_contact VARCHAR(255),
    
    -- Tracking
    batch_number VARCHAR(100),
    manufacture_date DATE,
    expiry_date DATE,
    
    -- Status
    status ENUM('in_stock', 'low_stock', 'out_of_stock', 'expired') DEFAULT 'in_stock',
    
    -- Storage
    storage_location VARCHAR(255),
    storage_conditions TEXT,
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (warehouse_id) REFERENCES poultry_warehouses(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_expiry_date (expiry_date)
);
```

#### 5.2.5 inventory_transactions
```sql
CREATE TABLE inventory_transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    inventory_id BIGINT UNSIGNED NOT NULL,
    transaction_type ENUM('receipt', 'issuance', 'adjustment', 'transfer', 'return') NOT NULL,
    transaction_date DATE NOT NULL,
    
    -- Quantity
    quantity DECIMAL(12, 2) NOT NULL,
    unit_cost DECIMAL(10, 2),
    total_cost DECIMAL(12, 2),
    
    -- Balance
    quantity_before DECIMAL(12, 2),
    quantity_after DECIMAL(12, 2),
    
    -- Reference
    reference_type VARCHAR(100) COMMENT 'e.g., batch_id, supplier_invoice, etc.',
    reference_id BIGINT UNSIGNED,
    reference_number VARCHAR(100),
    
    -- From/To (for transfers)
    from_warehouse_id BIGINT UNSIGNED,
    to_warehouse_id BIGINT UNSIGNED,
    
    -- Personnel
    performed_by BIGINT UNSIGNED NOT NULL,
    approved_by BIGINT UNSIGNED,
    
    reason TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (inventory_id) REFERENCES poultry_inventory(id),
    FOREIGN KEY (from_warehouse_id) REFERENCES poultry_warehouses(id),
    FOREIGN KEY (to_warehouse_id) REFERENCES poultry_warehouses(id),
    FOREIGN KEY (performed_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_transaction_type (transaction_type)
);
```

#### 5.2.6 poultry_customers
```sql
CREATE TABLE poultry_customers (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    customer_code VARCHAR(50) UNIQUE NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_type ENUM('wholesale', 'retail', 'contract', 'individual') NOT NULL,
    
    -- Contact
    contact_person VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(255),
    alternative_phone VARCHAR(20),
    
    -- Address
    physical_address TEXT,
    city VARCHAR(100),
    region VARCHAR(100),
    
    -- Business
    business_registration VARCHAR(100),
    tax_id VARCHAR(100),
    
    -- Credit
    credit_limit DECIMAL(12, 2) DEFAULT 0,
    payment_terms_days INT DEFAULT 0,
    current_balance DECIMAL(12, 2) DEFAULT 0,
    
    -- Preferences
    preferred_products TEXT,
    delivery_instructions TEXT,
    
    -- Status
    status ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
    credit_status ENUM('good', 'watch', 'blocked') DEFAULT 'good',
    
    -- Rating
    customer_rating INT DEFAULT 5 COMMENT '1-5 stars',
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_customer_type (customer_type),
    INDEX idx_status (status),
    INDEX idx_credit_status (credit_status)
);
```

#### 5.2.7 poultry_orders
```sql
CREATE TABLE poultry_orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    order_date DATE NOT NULL,
    
    -- Products
    product_type ENUM('eggs', 'live_birds', 'dressed_chicken', 'by_products', 'mixed') NOT NULL,
    
    -- Delivery
    delivery_date DATE,
    delivery_address TEXT,
    delivery_instructions TEXT,
    
    -- Pricing
    subtotal DECIMAL(12, 2) NOT NULL,
    tax_amount DECIMAL(10, 2) DEFAULT 0,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    delivery_charge DECIMAL(10, 2) DEFAULT 0,
    total_amount DECIMAL(12, 2) NOT NULL,
    
    -- Payment
    payment_method ENUM('cash', 'bank_transfer', 'mobile_money', 'credit', 'mixed'),
    payment_status ENUM('pending', 'partial', 'paid') DEFAULT 'pending',
    amount_paid DECIMAL(12, 2) DEFAULT 0,
    balance DECIMAL(12, 2),
    
    -- Status
    order_status ENUM('pending', 'confirmed', 'processing', 'ready', 'delivered', 'cancelled') DEFAULT 'pending',
    fulfillment_status ENUM('pending', 'partial', 'complete') DEFAULT 'pending',
    
    -- Personnel
    sales_person_id BIGINT UNSIGNED,
    processed_by BIGINT UNSIGNED,
    approved_by BIGINT UNSIGNED,
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (customer_id) REFERENCES poultry_customers(id),
    FOREIGN KEY (sales_person_id) REFERENCES users(id),
    FOREIGN KEY (processed_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_order_date (order_date),
    INDEX idx_order_status (order_status),
    INDEX idx_payment_status (payment_status)
);
```

#### 5.2.8 order_items
```sql
CREATE TABLE order_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    
    -- Product
    product_type ENUM('eggs_grade_a', 'eggs_grade_b', 'eggs_grade_c', 'live_broiler', 'live_layer', 'dressed_chicken', 'other') NOT NULL,
    product_description VARCHAR(255),
    
    -- Source
    batch_id BIGINT UNSIGNED COMMENT 'Source batch if applicable',
    inventory_id BIGINT UNSIGNED COMMENT 'Inventory item if applicable',
    
    -- Quantity
    quantity DECIMAL(10, 2) NOT NULL,
    unit_of_measure VARCHAR(50) NOT NULL,
    
    -- Pricing
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    tax_amount DECIMAL(10, 2) DEFAULT 0,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    line_total DECIMAL(12, 2) NOT NULL,
    
    -- Fulfillment
    quantity_fulfilled DECIMAL(10, 2) DEFAULT 0,
    fulfillment_status ENUM('pending', 'partial', 'complete') DEFAULT 'pending',
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES poultry_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id),
    FOREIGN KEY (inventory_id) REFERENCES poultry_inventory(id),
    INDEX idx_product_type (product_type),
    INDEX idx_fulfillment_status (fulfillment_status)
);
```

#### 5.2.9 poultry_invoices
```sql
CREATE TABLE poultry_invoices (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    invoice_date DATE NOT NULL,
    due_date DATE,
    
    -- Amounts
    subtotal DECIMAL(12, 2) NOT NULL,
    tax_amount DECIMAL(10, 2) DEFAULT 0,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    total_amount DECIMAL(12, 2) NOT NULL,
    amount_paid DECIMAL(12, 2) DEFAULT 0,
    balance_due DECIMAL(12, 2) NOT NULL,
    
    -- Payment
    payment_status ENUM('unpaid', 'partial', 'paid', 'overdue') DEFAULT 'unpaid',
    payment_method ENUM('cash', 'bank_transfer', 'mobile_money', 'credit', 'mixed'),
    
    -- Tax
    tax_inclusive BOOLEAN DEFAULT FALSE,
    tax_rate DECIMAL(5, 2) DEFAULT 0,
    
    -- Status
    invoice_status ENUM('draft', 'sent', 'paid', 'cancelled', 'refunded') DEFAULT 'draft',
    
    -- Personnel
    generated_by BIGINT UNSIGNED,
    approved_by BIGINT UNSIGNED,
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES poultry_orders(id),
    FOREIGN KEY (customer_id) REFERENCES poultry_customers(id),
    FOREIGN KEY (generated_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    INDEX idx_invoice_date (invoice_date),
    INDEX idx_due_date (due_date),
    INDEX idx_payment_status (payment_status),
    INDEX idx_invoice_status (invoice_status)
);
```

#### 5.2.10 poultry_payments
```sql
CREATE TABLE poultry_payments (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    payment_number VARCHAR(50) UNIQUE NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    invoice_id BIGINT UNSIGNED,
    payment_date DATE NOT NULL,
    
    -- Amount
    payment_amount DECIMAL(12, 2) NOT NULL,
    
    -- Payment Details
    payment_method ENUM('cash', 'bank_transfer', 'mobile_money', 'cheque', 'other') NOT NULL,
    reference_number VARCHAR(100),
    bank_name VARCHAR(255),
    cheque_number VARCHAR(100),
    
    -- Allocation
    allocated_amount DECIMAL(12, 2),
    unallocated_amount DECIMAL(12, 2),
    
    -- Status
    payment_status ENUM('pending', 'cleared', 'bounced', 'reversed') DEFAULT 'cleared',
    
    -- Personnel
    received_by BIGINT UNSIGNED NOT NULL,
    verified_by BIGINT UNSIGNED,
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (customer_id) REFERENCES poultry_customers(id),
    FOREIGN KEY (invoice_id) REFERENCES poultry_invoices(id),
    FOREIGN KEY (received_by) REFERENCES users(id),
    FOREIGN KEY (verified_by) REFERENCES users(id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_payment_status (payment_status)
);
```

#### 5.2.11 harvest_records
```sql
CREATE TABLE harvest_records (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    harvest_date DATE NOT NULL,
    
    -- Quantity
    birds_harvested INT NOT NULL,
    total_live_weight_kg DECIMAL(10, 2),
    average_weight_kg DECIMAL(6, 3),
    
    -- Processing
    processed_weight_kg DECIMAL(10, 2),
    dressing_percentage DECIMAL(5, 2),
    
    -- Grading
    grade_a_count INT DEFAULT 0,
    grade_a_weight_kg DECIMAL(10, 2) DEFAULT 0,
    grade_b_count INT DEFAULT 0,
    grade_b_weight_kg DECIMAL(10, 2) DEFAULT 0,
    grade_c_count INT DEFAULT 0,
    grade_c_weight_kg DECIMAL(10, 2) DEFAULT 0,
    rejected_count INT DEFAULT 0,
    
    -- Cost
    harvest_cost DECIMAL(10, 2),
    processing_cost DECIMAL(10, 2),
    
    -- Personnel
    supervisor_id BIGINT UNSIGNED,
    recorded_by BIGINT UNSIGNED NOT NULL,
    
    -- Quality
    quality_rating ENUM('excellent', 'good', 'fair', 'poor'),
    quality_notes TEXT,
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id),
    FOREIGN KEY (supervisor_id) REFERENCES users(id),
    FOREIGN KEY (recorded_by) REFERENCES users(id),
    INDEX idx_harvest_date (harvest_date)
);
```

#### 5.2.12 batch_costs
```sql
CREATE TABLE batch_costs (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    batch_id BIGINT UNSIGNED NOT NULL,
    cost_date DATE NOT NULL,
    
    -- Direct Costs
    chick_cost DECIMAL(12, 2) DEFAULT 0,
    feed_cost DECIMAL(12, 2) DEFAULT 0,
    medication_cost DECIMAL(12, 2) DEFAULT 0,
    vaccination_cost DECIMAL(12, 2) DEFAULT 0,
    
    -- Labor Costs
    labor_cost DECIMAL(10, 2) DEFAULT 0,
    
    -- Overhead Costs
    utilities_cost DECIMAL(10, 2) DEFAULT 0,
    equipment_depreciation DECIMAL(10, 2) DEFAULT 0,
    building_depreciation DECIMAL(10, 2) DEFAULT 0,
    maintenance_cost DECIMAL(10, 2) DEFAULT 0,
    transport_cost DECIMAL(10, 2) DEFAULT 0,
    other_overhead DECIMAL(10, 2) DEFAULT 0,
    
    -- Total
    total_direct_cost DECIMAL(12, 2) DEFAULT 0,
    total_overhead_cost DECIMAL(12, 2) DEFAULT 0,
    total_cost DECIMAL(12, 2) DEFAULT 0,
    
    -- Per Unit
    cost_per_bird DECIMAL(10, 2),
    cost_per_kg DECIMAL(10, 2),
    
    -- Recording
    calculated_by BIGINT UNSIGNED,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (batch_id) REFERENCES poultry_batches(id) ON DELETE CASCADE,
    FOREIGN KEY (calculated_by) REFERENCES users(id),
    UNIQUE KEY unique_batch_cost_date (batch_id, cost_date),
    INDEX idx_cost_date (cost_date)
);
```

---

## 6. MODULE STRUCTURE

### 6.1 Controllers

Each controller follows Laravel RESTful conventions and includes:
- Resource methods (index, create, store, show, edit, update, destroy)
- Custom methods for specific business logic
- Request validation
- Authorization checks
- Proper HTTP status codes

**Example Controller Structure:**

```php
// app/Poultry/Controllers/BatchController.php
namespace App\Poultry\Controllers;

class BatchController extends Controller
{
    public function __construct(
        private BatchManagementService $batchService
    ) {}
    
    public function index(Request $request)
    {
        // List all batches with filters
    }
    
    public function create()
    {
        // Show batch creation form
    }
    
    public function store(StoreBatchRequest $request)
    {
        // Create new batch
    }
    
    public function show(PoultryBatch $batch)
    {
        // Show batch details
    }
    
    public function edit(PoultryBatch $batch)
    {
        // Show batch edit form
    }
    
    public function update(UpdateBatchRequest $request, PoultryBatch $batch)
    {
        // Update batch
    }
    
    public function destroy(PoultryBatch $batch)
    {
        // Soft delete batch
    }
    
    // Custom methods
    public function performance(PoultryBatch $batch)
    {
        // Show batch performance metrics
    }
    
    public function costs(PoultryBatch $batch)
    {
        // Show batch cost breakdown
    }
}
```

### 6.2 Models

All models include:
- Eloquent relationships
- Accessors and mutators
- Scopes for common queries
- Fillable/guarded properties
- Soft deletes where appropriate
- Observers for automated actions

**Example Model Structure:**

```php
// app/Poultry/Models/PoultryBatch.php
namespace App\Poultry\Models;

class PoultryBatch extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable = [
        'batch_number', 'cycle_id', 'farm_id', 'house_id',
        'batch_type', 'breed', 'initial_quantity', // ... etc
    ];
    
    protected $casts = [
        'placement_date' => 'date',
        'expected_harvest_date' => 'date',
        'actual_harvest_date' => 'date',
        'mortality_rate' => 'decimal:2',
    ];
    
    // Relationships
    public function cycle()
    {
        return $this->belongsTo(ProductionCycle::class);
    }
    
    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class);
    }
    
    public function house()
    {
        return $this->belongsTo(PoultryHouse::class);
    }
    
    public function dailyRecords()
    {
        return $this->hasMany(DailyProductionRecord::class, 'batch_id');
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    public function scopeBroilers($query)
    {
        return $query->where('batch_type', 'broiler');
    }
    
    // Accessors
    public function getCurrentAgeAttribute()
    {
        return $this->placement_date->diffInDays(now());
    }
    
    // Business Logic
    public function calculateMortalityRate()
    {
        $this->mortality_rate = ($this->total_mortality / $this->initial_quantity) * 100;
        $this->save();
    }
}
```

### 6.3 Services

Services contain business logic separate from controllers and models:

```php
// app/Poultry/Services/ProductionService.php
namespace App\Poultry\Services;

class ProductionService
{
    public function recordDailyProduction(PoultryBatch $batch, array $data)
    {
        // Create daily production record
        $record = $batch->dailyRecords()->create($data);
        
        // Calculate FCR
        $fcr = $this->calculateFCR($batch, $record);
        $record->update(['fcr' => $fcr]);
        
        // Update batch mortality
        $batch->total_mortality += $data['mortality_count'];
        $batch->current_quantity -= $data['mortality_count'];
        $batch->calculateMortalityRate();
        
        // Check thresholds and send alerts
        if ($batch->mortality_rate > 5.0) {
            event(new MortalityThresholdExceeded($batch));
        }
        
        return $record;
    }
    
    private function calculateFCR(PoultryBatch $batch, DailyProductionRecord $record)
    {
        // FCR = Total Feed Consumed / Total Weight Gain
        $totalFeed = $batch->dailyRecords()->sum('feed_consumed_kg');
        $currentWeight = $record->average_weight_grams * $batch->current_quantity / 1000;
        $initialWeight = 0.045 * $batch->initial_quantity; // Assume 45g per chick
        
        $weightGain = $currentWeight - $initialWeight;
        
        return $weightGain > 0 ? $totalFeed / $weightGain : 0;
    }
}
```

---

## 7. INTEGRATION WITH EXISTING SYSTEMS

### 7.1 Financial System Integration

#### Chart of Accounts Extension

```php
// Poultry-specific accounts to be added
'4100' => 'Poultry Sales Revenue',
'4110' => 'Egg Sales - Grade A',
'4120' => 'Egg Sales - Grade B',
'4130' => 'Live Bird Sales',
'4140' => 'Dressed Chicken Sales',

'5100' => 'Poultry Direct Costs',
'5110' => 'Chick Purchase',
'5120' => 'Poultry Feed Costs',
'5130' => 'Medication & Vaccination',

'1400' => 'Poultry Inventory',
'1410' => 'Live Birds Inventory',
'1420' => 'Eggs Inventory',
'1430' => 'Feed Inventory',

'1700' => 'Poultry Fixed Assets',
'1710' => 'Poultry Houses',
'1720' => 'Poultry Equipment',
```

#### Automated Journal Entries

```php
// app/Poultry/Services/FinancialIntegrationService.php
namespace App\Poultry\Services;

class FinancialIntegrationService
{
    public function recordBatchPlacement(PoultryBatch $batch)
    {
        // DR: Live Birds Inventory
        // CR: Accounts Payable / Cash
        
        Journal::create([
            'journal_date' => $batch->placement_date,
            'description' => "Batch {$batch->batch_number} - Chick Purchase",
            'entries' => [
                [
                    'account_id' => '1410', // Live Birds Inventory
                    'debit' => $batch->total_chick_cost,
                    'credit' => 0,
                ],
                [
                    'account_id' => '2100', // Accounts Payable
                    'debit' => 0,
                    'credit' => $batch->total_chick_cost,
                ]
            ]
        ]);
    }
    
    public function recordFeedIssuance(FeedIssuance $issuance)
    {
        // DR: Poultry Feed Costs
        // CR: Feed Inventory
        
        Journal::create([
            'journal_date' => $issuance->issuance_date,
            'description' => "Feed issuance - Batch {$issuance->batch->batch_number}",
            'entries' => [
                [
                    'account_id' => '5120', // Feed Costs
                    'debit' => $issuance->total_cost,
                    'credit' => 0,
                ],
                [
                    'account_id' => '1430', // Feed Inventory
                    'debit' => 0,
                    'credit' => $issuance->total_cost,
                ]
            ]
        ]);
    }
}
```

---

## 8. BUSINESS LOGIC & WORKFLOWS

### 8.1 Production Cycle Workflow

**Broiler Production (6-8 weeks)**:
1. Chick placement
2. Daily production recording (mortality, feed, weight)
3. Health monitoring and vaccination
4. Harvest at optimal weight (2.0-2.5 kg)
5. Sales and distribution
6. Financial closure and analysis

**Layer Production (52+ weeks)**:
1. Pullet placement (18-20 weeks old)
2. Transition to laying phase (4-6 weeks)
3. Peak production (Weeks 24-52: 90%+ production rate)
4. Declining phase (Week 52+)
5. Continuous egg collection and sales
6. Ongoing performance monitoring

### 8.2 Key Business Rules

- **FCR Monitoring**: Alert if FCR exceeds 2.0 for broilers
- **Mortality Threshold**: Alert if daily mortality > 0.5% or cumulative > 5%
- **Production Rate**: Alert if layer production < 70%
- **Feed Stock**: Alert when stock falls below reorder level
- **Vaccination**: Cannot skip scheduled vaccinations
- **Cost Tracking**: All costs must be allocated to specific batches
- **Quality Control**: Grade eggs immediately upon collection

---

## 9. SECURITY & ACCESS CONTROL

### 9.1 Role-Based Access Control

**Roles**:
- **Super Admin**: Full system access
- **Farm Manager**: All poultry operations
- **Poultry Supervisor**: Production management
- **Data Entry Clerk**: Record daily production
- **Sales Officer**: Customer and order management
- **Accountant**: Financial reports (read-only on production)

### 9.2 Permission Matrix

| Function | Super Admin | Farm Manager | Supervisor | Data Entry | Sales | Accountant |
|----------|-------------|--------------|------------|------------|-------|------------|
| Farm Setup | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Batch Management | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ |
| Daily Production | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Health Records | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Feed Management | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Customer Management | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| Sales & Orders | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| Financial Reports | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| System Configuration | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |

### 9.3 Data Security

- **Encryption**: All sensitive data encrypted at rest
- **Audit Trail**: Complete logging of all CRUD operations
- **Password Policy**: Minimum 8 characters, complexity requirements
- **Session Management**: Auto-logout after 30 minutes of inactivity
- **Backup**: Daily automated backups with 30-day retention

---

## 10. PERFORMANCE CONSIDERATIONS

### 10.1 Database Optimization

**Indexing Strategy**:
```sql
-- Critical indexes for performance
CREATE INDEX idx_batch_status_date ON poultry_batches(status, placement_date);
CREATE INDEX idx_daily_records_date ON daily_production_records(batch_id, record_date);
CREATE INDEX idx_egg_collection_date ON egg_collections(batch_id, collection_date);
CREATE INDEX idx_orders_status ON poultry_orders(order_status, order_date);
CREATE INDEX idx_invoices_customer ON poultry_invoices(customer_id, invoice_status);
```

**Query Optimization**:
- Use eager loading for relationships
- Implement pagination on list views
- Cache frequently accessed data (farms, houses, active batches)
- Use database views for complex reports

### 10.2 Caching Strategy

```php
// Cache active batches for dashboard
Cache::remember('active_batches', 300, function () {
    return PoultryBatch::active()
        ->with(['farm', 'house', 'cycle'])
        ->get();
});

// Cache production KPIs
Cache::remember('production_kpis_today', 600, function () {
    return [
        'total_birds' => PoultryBatch::active()->sum('current_quantity'),
        'mortality_today' => DailyProductionRecord::today()->sum('mortality_count'),
        'eggs_collected' => EggCollection::today()->sum('total_eggs_collected'),
    ];
});
```

### 10.3 Performance Targets

- **Page Load**: < 2 seconds
- **Report Generation**: < 5 seconds for standard reports
- **Database Query**: < 100ms average
- **API Response**: < 500ms
- **Concurrent Users**: 50+ without degradation

---

## 11. API DESIGN

### 11.1 RESTful API Endpoints

**Authentication**: Bearer Token (Laravel Sanctum)

#### Farm Management
```
GET    /api/poultry/farms              - List all farms
POST   /api/poultry/farms              - Create farm
GET    /api/poultry/farms/{id}         - Get farm details
PUT    /api/poultry/farms/{id}         - Update farm
DELETE /api/poultry/farms/{id}         - Delete farm
GET    /api/poultry/farms/{id}/houses  - List farm houses
```

#### Batch Management
```
GET    /api/poultry/batches            - List all batches
POST   /api/poultry/batches            - Create batch
GET    /api/poultry/batches/{id}       - Get batch details
PUT    /api/poultry/batches/{id}       - Update batch
DELETE /api/poultry/batches/{id}       - Delete batch
GET    /api/poultry/batches/{id}/performance - Get performance metrics
GET    /api/poultry/batches/{id}/costs - Get cost breakdown
```

#### Production Records
```
GET    /api/poultry/daily-production   - List production records
POST   /api/poultry/daily-production   - Create daily record
GET    /api/poultry/egg-collections    - List egg collections
POST   /api/poultry/egg-collections    - Record egg collection
```

#### Sales
```
GET    /api/poultry/customers          - List customers
POST   /api/poultry/customers          - Create customer
GET    /api/poultry/orders             - List orders
POST   /api/poultry/orders             - Create order
GET    /api/poultry/invoices           - List invoices
POST   /api/poultry/invoices           - Generate invoice
```

#### Analytics
```
GET    /api/poultry/analytics/dashboard - Dashboard KPIs
GET    /api/poultry/analytics/fcr      - FCR trends
GET    /api/poultry/analytics/mortality - Mortality analysis
GET    /api/poultry/analytics/production - Production rates
```

### 11.2 API Response Format

**Success Response**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "batch_number": "BR-2025-001",
    "status": "active",
    "current_quantity": 9850
  },
  "message": "Batch retrieved successfully",
  "meta": {
    "timestamp": "2025-11-11T12:00:00Z"
  }
}
```

**Error Response**:
```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid",
    "details": {
      "initial_quantity": ["The initial quantity field is required"]
    }
  },
  "meta": {
    "timestamp": "2025-11-11T12:00:00Z"
  }
}
```

### 11.3 Webhooks (Future Enhancement)

```
POST /webhooks/batch-created        - Triggered when batch is created
POST /webhooks/mortality-threshold  - Triggered when mortality exceeds threshold
POST /webhooks/harvest-completed    - Triggered when harvest is recorded
POST /webhooks/order-confirmed      - Triggered when order is confirmed
```

---

## 12. CONCLUSION

The Poultry Farm Management System (PFMS) architecture provides a comprehensive, scalable, and integrated solution for managing broiler and layer operations within the KingSmart Farm ecosystem.

### Key Architecture Strengths

1. **Seamless Integration**: Leverages existing infrastructure (auth, employees, financials)
2. **Comprehensive Data Model**: 25+ tables covering all aspects of poultry operations
3. **Service-Oriented Design**: Clean separation of concerns with dedicated service layers
4. **Performance Optimized**: Proper indexing, caching, and query optimization
5. **Secure & Auditable**: RBAC, encryption, and complete audit trails
6. **Scalable**: Supports multiple farms, houses, and production cycles
7. **Financial Accuracy**: Automated journal entries and cost tracking
8. **API-Ready**: RESTful endpoints for mobile/external integrations

### Implementation Readiness

This architecture document provides:
- ✅ Complete database schema with all tables defined
- ✅ Clear module structure and organization
- ✅ Integration points with existing systems documented
- ✅ Business logic and workflows specified
- ✅ Security and performance considerations addressed
- ✅ API design for future extensibility

### Next Steps

1. **Review & Approval**: Stakeholder review of architecture
2. **Database Creation**: Execute migration scripts
3. **Core Development**: Implement modules per roadmap
4. **Integration Testing**: Validate connections with existing system
5. **User Acceptance Testing**: Validate business workflows
6. **Deployment**: Follow implementation roadmap

---

**Document Version**: 1.0  
**Last Updated**: November 11, 2025  
**Document Owner**: Technical Architecture Team  
**Classification**: Internal - Technical Specification  

**Related Documents**:
- PFMS_IMPLEMENTATION_ROADMAP.md
- PFMS_EXECUTIVE_SUMMARY.md
- PFMS_DATABASE_SCHEMA.md (detailed ER diagrams)

---

**END OF DOCUMENT**
