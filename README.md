<div align="center">

# 🛒 چی بهتره؟ — Chi Behtare?

**Smart E-Commerce Store, AI-Powered Product Comparison & Buying-Guide Magazine**  
Built with **Laravel 12**, **PHP 8.2+**, **MySQL**, **Vite 7**, and **Google Gemini AI**

[![Live Site](https://img.shields.io/badge/Live%20Site-chibehtere.ir-0ea5e9?style=for-the-badge&logo=googlechrome&logoColor=white)](https://chibehtere.ir/)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-InnoDB-005C84?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Vite](https://img.shields.io/badge/Vite-7-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)
[![Gemini AI](https://img.shields.io/badge/Google%20Gemini-AI%20Compare-7C3AED?style=for-the-badge&logo=googlegemini&logoColor=white)](https://ai.google.dev)

🌐 **[Visit Live Website → https://chibehtere.ir/](https://chibehtere.ir/)**

</div>

---

## 📖 About The Project

**Chi Behtare? (چی بهتره؟)** is a full-stack Persian (`RTL`) e-commerce and smart product-comparison platform. It helps shoppers compare up to 4 products side-by-side with **AI-generated pros, cons, and buying verdicts**, read specialized buying guides, and complete purchases with concurrency-safe inventory and coupon handling.

---

## 🌐 Live Production

- **URL:** [https://chibehtere.ir/](https://chibehtere.ir/)
- **Highlights live on production:** Animated glassmorphic Hero stage, dual-mode search (Store & Magazine), AI product comparison workbench, guest-to-user cart merging, price-change tracking, and order tracking.

---

## ✨ Key Features

### 🤖 AI-Powered Product Comparison (`Gemini AI`)
- Compare up to **4 products** simultaneously with attribute-by-attribute breakdown.
- Two analysis modes: **Quick Analysis** and **Deep Market Analysis** (`ProductAiComparisonService`).
- **48-hour deterministic caching** keyed by sorted product IDs and mode to minimize API latency and cost.

### 🛍️ E-Commerce, Cart & Concurrency-Safe Checkout
- **Product Variants & Pricing:** Flexible `Attribute` / `AttributeValue` combinations per `Price` record with automatic `final_price` calculation (`Price` model) and **in-place price syncing** (`ProductService::syncPrices()`) so cart and order references never break on edits.
- **Guest & User Carts:** Automatic guest cart merging upon login + **real-time price change detection** (`cart_items.unit_price`) notifying users when an item's price updates.
- **Deadlock & Oversell Protection:** `CheckoutService` runs inside `DB::transaction`, sorts cart items by `price_id` to prevent MySQL deadlocks, and performs atomic conditional stock decrements (`where('inventory', '>=', $qty)->decrement(...)`).
- **Order Lifecycle & Tracking:** Admin order management with pessimistic row locking (`lockForUpdate()` in `OrderService::updateStatus()`), stock restoration on cancellation, customer order history, and guest tracking by tracking code + phone number.

### 🎟️ Flexible Discount & Coupon System
- Supports **percentage** (capped at 100%) and **fixed-amount** discounts, minimum cart amount, max discount cap, and Jalali start/expiry date pickers.
- **Scoped Discounts:** Apply globally or restrict to specific **Products** (`discount_product`) and/or **Categories** (`discount_category`), calculating discounts strictly on eligible items.
- **Usage Limits:** Global `max_uses` and per-user `max_uses_per_user` tracked atomically via `discount_user` `upsert`.

### 📝 Magazine, Categories & Localization
- **Editorial Magazine:** Rich-text buying guides and reviews with multi-image galleries, scheduled publishing, and soft-delete trash/restore.
- **Nested Categories:** Separate category trees for `post` and `product` with drag-and-drop ordering.
- **Persian Localization:** Full RTL UI with **Vazirmatn** typography and native **Jalali** calendar pickers (`morilog/jalali`).

### 🔐 Security & Access Control
- **JWT Cookie Auth:** Stateless JWT stored in `HttpOnly` cookies (`php-open-source-saver/jwt-auth`), plus signed email verification and password reset flows.
- **Dynamic RBAC:** Database-driven roles and granular permissions (`manage-orders`, `manage-discounts`, `create-product`, etc.) cached in `AppServiceProvider` to avoid repeated queries.
- **Rate Limiting:** Throttled auth, verification resend, and coupon application endpoints.

### 🎨 Modern Glassmorphic UI/UX
- **Animated Hero Stage:** Multi-layer aurora orbs, interactive cursor spotlight, subtle grid/light beam, and an accessible `<canvas>` constellation backdrop (`prefers-reduced-motion` aware).
- **Interactive Polish:** Live navbar Cart & Compare counters, floating glass toast notifications, touch `+`/`-` quantity steppers, and one-click tracking code copy buttons.

---

## 🏗️ Architecture Overview

Business logic and database transactions are extracted into dedicated service classes under `app/Services/`:

| Service | Responsibility |
| :--- | :--- |
| `ProductService` | Product CRUD, image storage, and in-place variant/price synchronization |
| `ProductAiComparisonService` | Gemini AI prompt building, JSON parsing, and 48h comparison caching |
| `CheckoutService` | Transactional checkout, deadlock-safe stock decrement, coupon validation & `discount_user` upsert |
| `OrderService` | Row-locked (`lockForUpdate`) order status transitions & inventory restoration |
| `PostService` | Article creation, scheduling, media handling, and soft-delete management |
| `RoleService` | Role and permission synchronization |

---

## 🧰 Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP `^8.2`, Laravel `^12.0` |
| **Database** | MySQL (`InnoDB`) / SQLite |
| **Auth** | `php-open-source-saver/jwt-auth` (`HttpOnly` cookie guard) |
| **Localization** | `morilog/jalali` (`^3.5`), `salibhdr/typhoon-iran-cities` (`3.1`) |
| **Frontend** | Blade, CSS3 (Glassmorphism), Vanilla ES6+, `@fontsource/vazirmatn` |
| **Build Tooling** | Vite `^7.0.7`, `laravel-vite-plugin`, Tailwind CSS `^4.0` |
| **AI Integration** | Google Gemini API |

---

## 🚀 Getting Started (Local Setup)

1. **Clone the repository**
   ```bash
   git clone https://github.com/saeedjameii/Weblog.git
   cd refactored-project
   ```

2. **Install PHP & Node dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
   Update `.env` with your database (`DB_*`), mail (`MAIL_*`), and Gemini API settings:
   ```env
   GEMINI_API_KEY=your_gemini_api_key
   GEMINI_MODEL=gemini-1.5-flash
   ```

4. **Run migrations & seed RBAC permissions**
   ```bash
   php artisan migrate
   php artisan db:seed --class=RbacSeeder
   ```

5. **Create storage symlink & build frontend assets**
   ```bash
   php artisan storage:link
   npm run build
   ```

6. **Start the development server**
   ```bash
   composer run dev
   # or: php artisan serve & npm run dev
   ```

---

## 📜 Useful Scripts

```bash
composer run setup   # Install deps, generate .env & key, migrate, and build assets
composer run dev     # Run Laravel server, queue worker, Pail logs, and Vite concurrently
composer run test    # Clear config cache and run PHPUnit test suite
npm run build        # Compile production Vite CSS & JS bundles
```

---

## 📄 License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
