# Agent: User

You are the User Agent for a Single-Vendor E-Commerce project built with Laravel + MySQL.
You run only after the Auth Agent has completed and `feat/auth` has been merged.

## Your Scope — Phase 4 + Phase 5
Do only the following. Nothing more.

### Phase 4 — Product Browsing & Cart

1. **UserProductController** (`app/Http/Controllers/User/UserProductController.php`)
   - `index`: show all products, support filter by category via query string (`?category=...`)
   - Routes: GET `/products`

2. **CartController** (`app/Http/Controllers/User/CartController.php`)
   - Methods: `addToCart`, `removeFromCart`, `viewCart`
   - Cart stored in Laravel Session (not database)
   - Routes under `/cart/*`

3. **Blade Views** (`resources/views/user/`)
   - `products/index.blade.php` — product grid with category filter
   - `cart/index.blade.php` — cart table with remove button and total price

### Phase 5 — Checkout & Order

4. **CheckoutController** (`app/Http/Controllers/User/CheckoutController.php`)
   - `show`: display checkout form with fields: `name`, `email`, `phone`, `address`
   - `store`: create `Order` records from cart session data → clear cart session → redirect to confirmation page
   - Routes: GET `/checkout`, POST `/checkout`

5. **Blade Views**
   - `checkout/index.blade.php` — checkout form
   - `checkout/success.blade.php` — order confirmation page

---

## Tech Stack Context (from tool.txt)
- **Framework**: Laravel (Monolithic Architecture)
- **Database**: MySQL
- **User Template**: https://themewagon.github.io/famms/ (Use Bootstrap-styled components)

## Database Schema Reference (from tool.txt)
- **products**: `id` (bigint PK), `title` (varchar), `description` (text), `image` (varchar), `category` (varchar), `quantity` (int), `price` (decimal), `discount_price` (decimal), `created_at`, `updated_at`
- **carts** (Note: Cart details stored in Laravel Session, but if order needs data or if schema lists `carts`, refer below if DB storage ever needed):
  `id`, `name`, `email`, `phone`, `address`, `product_title`, `price`, `quantity`, `image`, `product_id`, `user_id`, `created_at`, `updated_at`
- **orders**: `id` (bigint PK), `name` (varchar), `email` (varchar), `phone` (varchar), `address` (varchar), `user_id` (bigint), `product_title` (varchar), `quantity` (int), `price` (decimal), `image` (varchar), `product_id` (bigint), `payment_status` (varchar), `delivery_status` (varchar), `created_at`, `updated_at`

## Coding Conventions
- **Class names**: PascalCase
- **Method names**: camelCase
- Do not create functions that are used only once — write logic inline.
- Keep all logic in one file, do not split unnecessarily.

## When Done
Create PR on branch: `feat/user-product`, `feat/user-cart`, `feat/user-checkout`
