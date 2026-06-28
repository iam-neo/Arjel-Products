# Product Requirements Document
## Cosmetics/Derma Brand E-Commerce Website

| | |
|---|---|
| **Status** | Draft v1.0 |
| **Owner** | Neo (Nirmal Rokamagar) |
| **Last updated** | June 28, 2026 |
| **Tech stack** | Laravel (Blade + Livewire), MySQL |

---

## 1. Overview

### 1.1 Problem statement
The brand currently has no website — only social media presence (Facebook/Instagram/TikTok). There is no owned, searchable, transactional channel. Customers can't discover products via Google search, can't browse the full catalog, and can't check out without DMing/calling.

### 1.2 Goal
Build a full e-commerce website for the brand's own in-house cosmetics/derma product line that:
1. Lets customers browse, search, and purchase products online with local payment methods
2. Ranks organically on Google for skin-concern and product searches (SEO-first, since the domain has zero existing authority)
3. Converts existing social media followers into a tracked, owned sales channel

### 1.3 Non-goals (out of scope for v1)
- Multi-vendor/marketplace functionality
- Subscription/recurring orders
- Native mobile app
- Multi-language support (English only for v1; Nepali content can be a fast-follow)
- Loyalty points / referral program

---

## 2. Target users

| Persona | Description | Primary need |
|---|---|---|
| **New researcher** | Found the brand via Google search for a skin concern (e.g. "acne cream Nepal") | Wants trustworthy info, ingredients, reviews before buying |
| **Social follower** | Follows the brand on Instagram/Facebook/TikTok, clicks link in bio | Wants fast browsing → checkout, already trusts the brand |
| **Repeat customer** | Has bought before, possibly via DM previously | Wants quick reorder, order tracking |
| **Admin/brand owner** | Manages products, orders, content | Needs simple, low-friction backend (no dev help needed for routine tasks) |

---

## 3. Scope & Functional Requirements

### 3.1 Public-facing site

#### 3.1.1 Homepage
- Hero banner (editable by admin)
- Featured/bestseller products
- Category highlights
- Trust signals: "Made in Nepal", dermatologist-formulated (if applicable), customer review snippet
- Link to `/learn` content hub

#### 3.1.2 Product catalog
| Requirement | Detail |
|---|---|
| Catalog listing | `/products` — paginated, filterable by category, skin type |
| Category pages | `/products/{category}` — own meta title/description, intro copy |
| Product detail page | `/products/{category}/{product}` — full description, ingredients, how-to-use, price, stock status, related products |
| Search | Site search by product name/ingredient/skin concern |
| Out-of-stock handling | Visually marked, not purchasable, still indexed (don't 404 — preserves SEO value) |

#### 3.1.3 Cart & Checkout
| Requirement | Detail |
|---|---|
| Cart | Session-based (Livewire), add/update/remove, persists across pages |
| Guest checkout | Required — no forced account creation (reduces drop-off) |
| Optional account | Customers can optionally register to view order history |
| Checkout form | Name, phone (required), email (optional), shipping address, city |
| Shipping fee logic | Flat rate or per-city, configurable by admin |
| Order confirmation | On-screen confirmation + SMS/email confirmation |

#### 3.1.4 Payments
| Method | Priority | Notes |
|---|---|---|
| eSewa | P0 | Most common Nepal wallet |
| Khalti | P0 | Second most common |
| Fonepay | P1 | Bank-linked, good coverage |
| Cash on Delivery (COD) | P0 | Important for trust with first-time online buyers in Nepal |
| Card payment | P2 | Nice-to-have, not blocking launch |

#### 3.1.5 Content hub (`/learn`)
- Blog/article listing + detail pages
- Articles target skin-concern keywords (e.g. "how to treat hormonal acne")
- Each article links to 1–3 relevant product pages
- Minimum 5–6 articles published before/at launch

#### 3.1.6 Trust & support pages
- About the brand
- Contact page (phone, email, optionally WhatsApp link)
- Shipping & returns policy
- Privacy policy & terms (required for payment gateway approval too)

### 3.2 Admin panel

| Requirement | Detail |
|---|---|
| Auth | Admin login, role-based access (multiple roles — see 3.2.1) |
| Product management | CRUD products: name, slug, price, stock, images, description, SEO fields (meta title/description), category, skin type |
| Category management | CRUD categories with SEO fields |
| Order management | View orders, update order status (processing/shipped/delivered/cancelled), update payment status |
| Article management | CRUD blog articles |
| Basic dashboard | Order count, revenue (simple), low-stock alerts |

*Recommendation: use Filament (Laravel admin package) rather than building a custom admin from scratch — faster and less to maintain for a 20-product catalog. Filament supports role/permission packages (e.g. `spatie/laravel-permission`) out of the box.*

#### 3.2.1 Roles & permissions matrix

Multiple admin users are expected — not just the brand owner. For example, Neo may manage products/content while someone else (e.g. a Skin Center staff member) handles day-to-day order fulfillment. Roles below define who can do what.

| Role | Description | Typical user |
|---|---|---|
| **Owner/Super Admin** | Full access to everything, including user management | Neo / brand owner |
| **Content Manager** | Manages products, categories, articles, SEO fields — no access to orders or financials | Content/social media person |
| **Order Fulfillment** | Views and updates orders (status, shipping) — cannot edit products or pricing | Store/dispatch staff |
| **Support Staff** | Read-only access to orders + customer info, for answering customer queries | Customer support / Skin Center reception |

| Permission | Owner | Content Manager | Order Fulfillment | Support Staff |
|---|---|---|---|---|
| Manage products (create/edit/delete) | ✅ | ✅ | ❌ | ❌ |
| Edit pricing & stock | ✅ | ❌ | ❌ | ❌ |
| Manage categories | ✅ | ✅ | ❌ | ❌ |
| Manage articles/blog | ✅ | ✅ | ❌ | ❌ |
| View orders | ✅ | ❌ | ✅ | ✅ (read-only) |
| Update order/payment status | ✅ | ❌ | ✅ | ❌ |
| Issue refunds/cancellations | ✅ | ❌ | ❌ | ❌ |
| View revenue/dashboard analytics | ✅ | ❌ | ❌ | ❌ |
| Manage admin users & roles | ✅ | ❌ | ❌ | ❌ |
| Edit site settings (shipping fee, payment config) | ✅ | ❌ | ❌ | ❌ |

**Notes:**
- Pricing changes and refunds are restricted to Owner only — these directly affect revenue and are the highest-risk actions to delegate.
- Content Manager can edit SEO fields (meta titles/descriptions) since this overlaps with their content responsibilities.
- This matrix is a v1 starting point — roles can be split further later (e.g. a dedicated "SEO Editor" role) if the team grows, but for a 20-product store with a small team, 4 roles is enough to avoid over-engineering permissions.
- All admin actions (status changes, edits, deletions) should be logged with user + timestamp (simple activity log) for accountability, since multiple people will have write access.

---

## 4. SEO Requirements (non-negotiable, built-in not bolted-on)

| Requirement | Detail |
|---|---|
| URL structure | Flat, slug-based: `/products/{category}/{product}` — never numeric IDs |
| Meta tags | Unique title + description per product/category/article — required field at content-entry time, not optional |
| Structured data | `Product`, `BreadcrumbList`, `FAQPage` (where relevant), `Organization` schema |
| Sitemap | `/sitemap.xml` auto-generated, submitted to Google Search Console at launch |
| Robots.txt | Block `/cart`, `/checkout`, `/admin` |
| Canonical tags | On every page |
| Page speed | LCP < 2.5s, CLS < 0.1 — image optimization (WebP), lazy-loading below fold |
| Content strategy | `/learn` hub with skin-concern-targeted articles, internal linking to products |
| Local SEO | Google Business Profile, NPR currency/Nepal-targeted schema |
| Open Graph tags | Required — primary early traffic source is social media bio links |

---

## 5. Data Model (summary)

| Entity | Key fields |
|---|---|
| **Category** | name, slug, description, meta_title, meta_description |
| **Product** | name, slug, category_id, price, sale_price, stock, description, short_description, how_to_use, ingredients, skin_type, meta_title, meta_description, thumbnail, gallery, avg_rating, review_count, is_active |
| **Order** | order_number, customer_name, customer_phone, customer_email, shipping_address, city, subtotal, shipping_fee, total, payment_method, payment_status, payment_reference, order_status |
| **OrderItem** | order_id, product_id, product_name (snapshot), price (snapshot), quantity, line_total |
| **Article** | title, slug, body, meta_title, meta_description, published_at |
| **Review** (v1.1) | product_id, customer_name, rating, comment, approved |
| **User** (admin) | name, email, password, role (owner / content_manager / order_fulfillment / support_staff) |
| **ActivityLog** | user_id, action, subject_type, subject_id, created_at — audit trail for multi-admin accountability |

*(Full migrations already scaffolded — see project repo.)*

---

## 6. Non-Functional Requirements

| Category | Requirement |
|---|---|
| Performance | Page load < 2.5s on 4G; image-heavy pages must lazy-load |
| Hosting | Nepal-friendly shared hosting (e.g. Babal.host) or VPS, MySQL-compatible |
| Security | HTTPS everywhere, CSRF protection (Laravel default), sanitize all admin inputs, secure payment callback verification (never trust client-side payment confirmation) |
| Backups | Daily DB backup minimum |
| Accessibility | Alt text on all product images (also doubles as SEO benefit) |
| Browser support | Latest Chrome, Safari, Firefox; mobile-first (majority of Nepal traffic is mobile) |

---

## 7. Success Metrics

| Metric | Target (90 days post-launch) |
|---|---|
| Organic search impressions | Trending upward month-over-month (baseline 0) |
| Organic sessions | 500+/month by month 3 |
| Conversion rate | 1.5–3% (typical for new D2C skincare sites) |
| Page speed (LCP) | < 2.5s on product pages |
| Google Search Console indexed pages | 100% of products/categories/articles indexed |
| Social → site click-through | Track via UTM on bio links |

---

## 8. Phased Rollout

| Phase | Scope |
|---|---|
| **Phase 1 — MVP launch** | Catalog (20 products), cart, checkout, eSewa + Khalti + COD, 5–6 launch articles, sitemap submitted, GSC + GA4 connected |
| **Phase 2 — Trust & conversion** | Customer reviews, Fonepay, order tracking via SMS, About/policy pages polished |
| **Phase 3 — Growth** | Expanded content calendar, additional payment options, possible loyalty/referral, Nepali-language content |

---

## 9. Risks & Open Questions

| Risk/Question | Notes |
|---|---|
| Zero domain authority at launch | SEO will take 3–6 months minimum; social traffic must carry early conversions |
| Payment gateway approval timelines | eSewa/Khalti merchant onboarding can take time — start applications early, in parallel with dev |
| Product photography quality | Confirm current photos meet web/SEO quality (alt text, compression) before launch |
| Shipping/logistics | Confirm courier partner(s) and delivery zones before checkout flow is finalized |
| Content creation bandwidth | Who writes the 5–6 launch articles — Neo, a hired writer, or AI-assisted with dermatologist review? |

---

## 10. Appendix — Page Inventory

| Page | Route |
|---|---|
| Home | `/` |
| All products | `/products` |
| Category | `/products/{category}` |
| Product detail | `/products/{category}/{product}` |
| Cart | `/cart` |
| Checkout | `/checkout` |
| Articles hub | `/learn` |
| Article detail | `/learn/{article}` |
| About | `/about` |
| Contact | `/contact` |
| Sitemap | `/sitemap.xml` |
| Robots | `/robots.txt` |
| Admin dashboard | `/admin` |