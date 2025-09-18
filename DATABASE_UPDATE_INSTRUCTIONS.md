# Database Update Instructions

To enable the new payment features, you need to add two new columns to the `orders` table.

## Manual Database Update

1. Open phpMyAdmin or your MySQL client
2. Select the `toko_obat` database
3. Go to the `orders` table
4. Click on "Structure" tab
5. Click "Add column" and add the following columns:

### Column 1: payment_method
- **Name:** payment_method
- **Type:** VARCHAR(50)
- **Default:** cod
- **Position:** After `status`

### Column 2: payment_status
- **Name:** payment_status
- **Type:** ENUM
- **Values:** 'pending','processing','completed','failed','refunded'
- **Default:** pending
- **Position:** After `payment_method`

## Alternative: SQL Command
If you prefer to use SQL commands, run this in your MySQL client:

```sql
USE toko_obat;
ALTER TABLE orders 
ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cod' AFTER status,
ADD COLUMN payment_status ENUM('pending','processing','completed','failed','refunded') DEFAULT 'pending' AFTER payment_method;
```

## Note
The application will work without these columns (it will use the fallback), but adding them will enable full payment tracking functionality.
