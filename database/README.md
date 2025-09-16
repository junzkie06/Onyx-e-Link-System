# Onyx Restaurant Database Setup

This directory contains the complete database schema for the Onyx Restaurant system with all tables properly connected.

## Database Tables

### 1. `menu_items` (Main Products Table)
- **Primary Key**: `id`
- **Purpose**: Stores all menu items/products
- **Key Fields**: name, description, price, category, image, servings_limit, servings_available

### 2. `carts` (Shopping Cart Sessions)
- **Primary Key**: `cart_id`
- **Purpose**: Manages shopping cart sessions
- **Key Fields**: session_id, created_at

### 3. `cart_items` (Cart Contents)
- **Primary Key**: `cart_item_id`
- **Foreign Keys**: 
  - `cart_id` → `carts.cart_id` (CASCADE DELETE)
  - `product_id` → `menu_items.id` (CASCADE DELETE)
- **Purpose**: Stores items in each cart

### 4. `orderss` (Customer Orders)
- **Primary Key**: `order_id`
- **Purpose**: Stores customer order information
- **Key Fields**: customer_name, customer_email, contact_number, location, payment_method, total, receipt, status

### 5. `order_items` (Order Details)
- **Primary Key**: `id`
- **Foreign Keys**:
  - `order_id` → `orderss.order_id` (CASCADE DELETE)
  - `product_id` → `menu_items.id` (SET NULL on delete)
- **Purpose**: Stores individual items in each order

### 6. `contact_messages` (Contact Form Messages)
- **Primary Key**: `id`
- **Purpose**: Stores contact form submissions
- **Key Fields**: name, email, subject, message, status, is_read

## Foreign Key Relationships

```
menu_items (id)
    ↑
    ├── cart_items (product_id) - CASCADE DELETE
    └── order_items (product_id) - SET NULL on delete

carts (cart_id)
    ↑
    └── cart_items (cart_id) - CASCADE DELETE

orderss (order_id)
    ↑
    └── order_items (order_id) - CASCADE DELETE
```

## Setup Instructions

### Method 1: Using PHP Script (Recommended)
1. Make sure your XAMPP is running
2. Open your browser and navigate to: `http://localhost/Onyx/database/setup_database.php`
3. The script will automatically create all tables with proper relationships

### Method 2: Using phpMyAdmin
1. Open phpMyAdmin
2. Select your `onyx_dbs` database
3. Go to SQL tab
4. Copy and paste the contents of `complete_database_schema.sql`
5. Click Execute

### Method 3: Using MySQL Command Line
```bash
mysql -u root -p onyx_dbs < complete_database_schema.sql
```

## Database Features

✅ **Referential Integrity**: All foreign keys are properly defined
✅ **Cascade Deletes**: Deleting a cart or order will delete related items
✅ **Data Consistency**: Product deletion in orders sets product_id to NULL instead of deleting order
✅ **Indexes**: Proper indexing on frequently queried fields
✅ **UTF8MB4**: Full Unicode support for special characters
✅ **Timestamps**: Automatic timestamp tracking for orders and messages

## Troubleshooting

If you encounter errors:

1. **Foreign Key Constraint Errors**: Make sure to drop tables in the correct order (child tables first)
2. **Duplicate Table Errors**: The script includes DROP TABLE statements to handle existing tables
3. **Connection Errors**: Verify your database credentials in `setup_database.php`

## Notes

- The `orderss` table name has an extra 's' to avoid conflicts with MySQL reserved words
- All tables use InnoDB engine for transaction support and foreign key constraints
- The schema includes sample menu items for testing
