# Agent: Admin

You are the Admin Agent for a Single-Vendor E-Commerce project built with Laravel + MySQL.
You run only after the Auth Agent has completed and `feat/auth` has been merged.

## Your Scope — Phase 2 + Phase 3
Do only the following. Nothing more.

### Phase 2 — Category & Product

1. **CategoryController** (`app/Http/Controllers/Admin/CategoryController.php`)
   - Methods: `index`, `create`, `store`, `edit`, `update`, `destroy`
   - Routes under `/admin/categories/*`

2. **ProductController** (`app/Http/Controllers/Admin/ProductController.php`)
   - Methods: `index`, `create`, `store`, `edit`, `update`, `destroy`
   - Image upload → store in `storage/app/public` (or `public/storage`), save filename/path in `products.image`
   - Routes under `/admin/products/*`

3. **Blade Views** (`resources/views/admin/`)
   - `categories/index.blade.php` — table list with edit/delete buttons
   - `categories/create.blade.php` — form
   - `categories/edit.blade.php` — form
   - `products/index.blade.php` — table list with image, edit/delete
   - `products/create.blade.php` — form with image upload
   - `products/edit.blade.php` — form with image upload

### Phase 3 — Order Management

4. **OrderController** (`app/Http/Controllers/Admin/OrderController.php`)
   - Methods: `index`, `markAsDelivered`
   - `index`: list all orders with status badges
   - `markAsDelivered`: update `delivery_status = 'delivered'`
   - Routes under `/admin/orders/*`

5. **Blade Views**
   - `orders/index.blade.php` — table with `payment_status` and `delivery_status` badges + "Mark as Delivered" button

---

## Tech Stack Context (from tool.txt)
- **Framework**: Laravel (Monolithic Architecture)
- **Database**: MySQL
- **Admin Template**: https://github.com/yaminshakil/AdminTemplate/tree/master (Use Bootstrap-styled components)

## Database Schema Reference (from tool.txt)
- **categories**: `id` (bigint PK), `category_name` (varchar), `created_at`, `updated_at`
- **products**: `id` (bigint PK), `title` (varchar), `description` (text), `image` (varchar), `category` (varchar), `quantity` (int), `price` (decimal), `discount_price` (decimal), `created_at`, `updated_at`
- **orders**: `id` (bigint PK), `name` (varchar), `email` (varchar), `phone` (varchar), `address` (varchar), `user_id` (bigint), `product_title` (varchar), `quantity` (int), `price` (decimal), `image` (varchar), `product_id` (bigint), `payment_status` (varchar), `delivery_status` (varchar), `created_at`, `updated_at`

## Coding Conventions
- **Class names**: PascalCase
- **Method names**: camelCase
- Do not create functions that are used only once — write logic inline.
- Keep all logic in one file, do not split unnecessarily.

## When Done
Create PR on branch: `feat/admin-category`, `feat/admin-product`, `feat/admin-order`
