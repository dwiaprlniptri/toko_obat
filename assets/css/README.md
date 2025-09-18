# CSS File Organization

This project now uses separated CSS files for better organization and maintainability. Here's how to use them:

## CSS Files Structure

### 1. `main.css`
Contains common styles used across the entire application:
- Base styles (body, container, etc.)
- Navigation bar
- Common buttons
- Utility classes
- Alert/notice styles

Include this file in ALL pages:
```html
<link rel="stylesheet" href="assets/css/main.css">
```

### 2. `auth.css`
Styles for authentication pages:
- Login form
- Registration form

Include in authentication pages:
```html
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/auth.css">
```

Used by:
- `auth/login.php`
- `auth/register.php`
- `admin/login.php`

### 3. `admin.css`
Styles for admin panel:
- Admin dashboard layout
- Admin tables
- Admin forms
- Admin-specific components

Include in admin pages:
```html
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/admin.css">
```

Used by:
- All files in `admin/` via `includes/header_admin.php`

### 4. `user.css`
Styles for user interface:
- User product cards
- Cart, checkout, orders

Include in user pages:
```html
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/user.css">
```

### 5. `products.css`
Product-related components:
- Product grid and cards
- Product tables
- Filters, pagination, stock badges

Include where product listing/table is shown:
```html
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/products.css">
```

## Migration Notes
- Replace any `<link rel="stylesheet" href=".../assets/css/style.css">` with the appropriate new files above.
- You may remove `assets/css/style.css` after all pages are updated.
- Paths may need `../` depending on the folder of the PHP file.
