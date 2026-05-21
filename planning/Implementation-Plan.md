Implementation Plan — Single-Vendor E-Commerce Marketplace
This plan outlines the end-to-end implementation of the Single-Vendor E-Commerce Marketplace using Laravel and MySQL. The system provides a customer-facing shop (product browsing, session-based cart, checkout) and an administrative panel (management of categories, products, and orders).

User Review Required
IMPORTANT

The database connection is configured in the .env file with ecommercepro as the database name. Please make sure that your local MySQL server is running and a database named ecommercepro exists.

WARNING

We will modify the default 0001_01_01_000000_create_users_table.php migration file to add a role column (admin / user) directly. Since this is a fresh setup, running php artisan migrate:fresh is safe.

Open Questions
NOTE

Default Templates: We will fetch the templates from the links provided in tool.txt or write optimized blade views based on standard Bootstrap v5 matching the designs if external downloads are slow.
Session Driver: The .env lists SESSION_DRIVER=database by default. We will ensure the database sessions table exists or keep it as database session.
Proposed Changes
Component 1: Database & Project Setup (Phase 1)
Initialize database schemas for category, product, cart (optional/db reference), and order tables.

[MODIFY] 
0001_01_01_000000_create_users_table.php
Add $table->enum('role', ['admin', 'user'])->default('user'); to the users table schema.
[NEW] 
2026_05_22_000001_create_categories_table.php
categories: id (bigint PK), category_name (varchar), timestamps.
[NEW] 
2026_05_22_000002_create_products_table.php
products: id (bigint PK), title (varchar), description (text), image (varchar, nullable), category (varchar), quantity (int), price (decimal, 10,2), discount_price (decimal, 10,2, nullable), timestamps.
[NEW] 
2026_05_22_000003_create_carts_table.php
carts: id (bigint PK), name (varchar, nullable), email (varchar, nullable), phone (varchar, nullable), address (varchar, nullable), product_title (varchar), price (decimal, 10,2), quantity (int), image (varchar, nullable), product_id (bigint), user_id (bigint, nullable), timestamps.
[NEW] 
2026_05_22_000004_create_orders_table.php
orders: id (bigint PK), name (varchar), email (varchar), phone (varchar), address (varchar), user_id (bigint), product_title (varchar), quantity (int), price (decimal, 10,2), image (varchar, nullable), product_id (bigint), payment_status (varchar), delivery_status (varchar), timestamps.
Component 2: Models & Seeders (Phase 1)
Create models and seeder for sample data.

[NEW] 
Category.php
Category model with fillable attributes.
[NEW] 
Product.php
Product model with fillable attributes.
[NEW] 
Order.php
Order model with fillable attributes.
[MODIFY] 
DatabaseSeeder.php
Seed admin user (admin@example.com / password123 with role admin).
Seed categories and products.
Component 3: Authentication & Role Guard (Phase 1.5)
Implement registration, login, logout, and Admin middleware.

[NEW] 
RegisterController.php
Handle GET /register and POST /register.
[NEW] 
LoginController.php
Handle GET /login and POST /login with role-based redirecting.
[NEW] 
LogoutController.php
Handle POST /logout session destruction.
[NEW] 
IsAdmin.php
Check Auth::user()->role === 'admin'.
[MODIFY] 
bootstrap/app.php
Register isAdmin middleware.
[NEW] 
login.blade.php
[NEW] 
register.blade.php
Component 4: Admin Management (Phase 2 & 3)
Provide administrative features for Category, Product, and Order management.

[NEW] 
CategoryController.php
CRUD endpoints for Categories.
[NEW] 
ProductController.php
CRUD endpoints for Products (with file upload).
[NEW] 
AdminOrderController.php
View all orders, mark orders as delivered.
[NEW] Admin views:
resources/views/admin/layout.blade.php (Core Admin layout)
resources/views/admin/dashboard.blade.php (Dashboard view)
resources/views/admin/categories/index.blade.php, create.blade.php, edit.blade.php
resources/views/admin/products/index.blade.php, create.blade.php, edit.blade.php
resources/views/admin/orders/index.blade.php
Component 5: User Front-End (Phase 4 & 5)
Implement user-facing catalog, shopping cart, checkout, and order flow.

[NEW] 
UserProductController.php
View list of products, filter by category.
[NEW] 
CartController.php
Session-based shopping cart management (add, remove, view).
[NEW] 
CheckoutController.php
Order submission, checkout form processing, order success landing.
[NEW] User views:
resources/views/user/layout.blade.php (Core User layout)
resources/views/user/products/index.blade.php
resources/views/user/cart/index.blade.php
resources/views/user/checkout/index.blade.php
resources/views/user/checkout/success.blade.php
Component 6: Routes Mapping & Final Clean Up (Phase 6)
Map routes in routes/web.php and verify code style.

[MODIFY] 
web.php
Register user routes, guest/auth routes, and group admin routes under /admin with auth and isAdmin middleware.
Verification Plan
Automated Tests
We will execute migrations using php artisan migrate:fresh --seed to confirm database tables and seeds install without error.
Run php artisan route:list to verify that routes match the specs and middleware is applied.
Manual Verification
Access /register to sign up a test customer.
Access /login as admin (admin@example.com / password123) to ensure role routing goes to /admin/dashboard and regular user redirects to /.
Test admin area: Add a Category, Add a Product (with image), verify it lists.
Test user shop: Add product to cart, view cart, adjust cart, checkout with details, confirm order.
Test order processing: Log back in as admin, go to Admin Orders, mark order as "delivered", confirm status update.