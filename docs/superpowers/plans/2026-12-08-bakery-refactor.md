# CauVang Bakery Refactor Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild the CauVang Bakery PHP site as a small plain-PHP MVC app (single front controller, PDO repositories, view templates) and restyle every storefront page except Home/Menu in the approved "style A", without losing any working feature.

**Architecture:** `public/index.php` is the only entry point; `app/bootstrap.php` loads config, a hand-written PSR-4 autoloader (`App\` → `app/`) and helpers. A `Router` maps `METHOD path` to `[Controller::class, 'action']`; controllers call repositories (all SQL, prepared statements only) and services (cart cookie, VNPay, MoMo) and return `View::render(...)` output inside `views/layouts/site.php` or `views/layouts/admin.php`.

**Tech Stack:** PHP 8.2.12 (`D:/xampp/php/php.exe`), MariaDB 10.4 (XAMPP, db `bakery`), PDO, plain CSS (existing `Bakery.css` variables), SB Admin (admin), Morris.js (admin chart, existing CDN), Ionicons (existing CDN). No Composer, no framework, no Carbon.

**Spec:** `docs/superpowers/specs/2026-12-08-bakery-refactor-design.md`

## Status

- Task 0 and Task 1 are done on local branch `refactor/mvc` (commit `b919271`, reviewed). Resume execution from Task 2 on that branch.
- Baseline screenshots live in `.superpowers/sdd/2026-12-08-bakery-refactor/baseline/` (git-ignored), with the capture script `shots.sh` next to them.
- MySQL must be running (XAMPP Control Panel → MySQL → Start) before tests, smoke or the dev server.

## Global Constraints

- Run with: `D:/xampp/php/php.exe -S localhost:8000 -t public public/router.php` (MySQL from XAMPP running).
- PHP 8.2; `declare(strict_types=1);` in every new `app/` file. Namespace `App\` maps to `app/`.
- Every SQL statement lives in `app/Repositories/*` and uses PDO prepared statements; numeric route params are cast to `int`.
- Every value printed in a view goes through `e()`; prices go through `money()` → format `35.000đ`.
- No inline `style="..."`, no Bootstrap/W3.CSS classes and no jQuery on storefront pages. Admin keeps SB Admin + its libraries.
- Home and Menu must look identical to the screenshots taken in Task 0 — any visual difference is a bug, except the nav label "Contract Us" → "Contact Us" (spec 6.3).
- `money()` takes `int`: cast aggregates (`SUM()`, computed totals) with `(int)` before passing them.
- Database schema is not changed. Cart cookie stays `cart` = JSON `[{"id":<int>,"num":<int>}]`, 30 days, path `/`.
- UI copy stays English; fix typos ("Contact Us", "Send"). Order statuses written by new code: `Pending`.
- Session keys after login: `user_id`, `role_id`, `name` only. Never store the password in session.
- `/admin/*` routes are registered in a group that accepts middleware, but **no** auth middleware is attached (security is out of scope).
- VNPay/MoMo keys keep their current values; return/redirect URL becomes `http://localhost:8000/checkout/result`. Never print key values in output or logs.
- Timezone: `date_default_timezone_set('Asia/Ho_Chi_Minh')` in bootstrap; use `DateTimeImmutable`.
- Config DB name is overridable with env var `BAKERY_DB` (tests and smoke use `bakery_test`).
- Each milestone ends with: all tests green, smoke green, a commit, a stop for the owner's approval, then `git push`.

## Review Focus

1. **Cart cookie containing ids of deleted products or malformed JSON** → cart page/checkout silently skip unknown ids; malformed cookie = empty cart, no warning. (Task 5 tests)
2. **Checkout with an empty cart (e.g. second tab after ordering)** → redirect to `/cart` with flash "Your cart is empty.", no order row created. (Task 6 test)
3. **Unknown or non-numeric ids** (`/product/999`, `/product/abc`, `/orders/999`) → 404 page in the site layout, not a PHP warning. (Task 2 + Task 5 + Task 6 tests)
4. **Vietnamese text** (`Bánh su kem`, names with diacritics) in feedback, signup and checkout → stored and shown unchanged (utf8mb4 end to end). (Task 1 + Task 9 tests)
5. **MoMo test API unreachable or returning no `payUrl`** → order is kept, user lands on `/checkout/result?status=failed&order=<id>` with a failure message, no fatal error. (Task 7 test)

---

## File Structure

```
public/index.php, public/router.php
public/assets/css/bakery.css            (moved from public/frontend/Bakery.css, + style-A components)
public/assets/js/bakery.js              (moved from public/frontend/Bakery.js)
public/assets/admin/css/styles.css, public/assets/admin/js/scripts.js, datatables-simple-demo.js
public/images/*                          (moved from image/)
app/bootstrap.php                        config + autoloader + helpers + timezone + session
app/helpers.php                          e(), money(), url(), asset(), redirect(), flash(), take_flashes(), old()
app/Core/Database.php, Router.php, View.php, HttpException.php
app/Repositories/CategoryRepository.php, ProductRepository.php, OrderRepository.php,
                 UserRepository.php, FeedbackRepository.php
app/Services/Cart.php, VnPay.php, MoMo.php
app/Controllers/{Home,Menu,Product,Cart,Checkout,Auth,Account,Feedback,Order}Controller.php
app/Controllers/Admin/{Dashboard,Category,Product,Order,User,Feedback,Statistics}Controller.php
app/routes.php                           all route definitions
config/config.php, config/vnpay.php, config/momo.php
views/layouts/site.php, views/layouts/admin.php
views/partials/site-header.php, site-footer.php, page-hero.php, flashes.php, admin-sidebar.php
views/site/*.php, views/admin/*.php, views/errors/404.php
tests/run.php, tests/TestCase helpers in tests/lib.php, tests/*Test.php
tools/smoke.php
```

---

## Milestone 1 — Skeleton, Home, Menu

### Task 0: Baseline screenshots

**Status:** done. **Files:** `.superpowers/sdd/2026-12-08-bakery-refactor/baseline/{home,menu,menu-choux}-{1280,375}.png` + `shots.sh` (git-ignored; 15 MB is too heavy for the repo).

- [ ] **Step 1:** Serve the *old* site: `D:/xampp/php/php.exe -S localhost:8001 -t .` and open `http://localhost:8001/index.php?quanly=home`, `?quanly=menu`, `?quanly=menusorted&id=1` in the browser pane at 1280px and 375px width.
- [x] **Step 2:** Capture with headless Chrome (window 1280 and 375 wide) into the baseline folder above; re-capture the new site later with `bash shots.sh http://localhost:8000 <outdir>` using the same sizes. Stop the server.

### Task 1: Test harness, config, autoloader, Database, helpers

**Status:** done (`b919271` on `refactor/mvc`).

**Files:**
- Create: `app/bootstrap.php`, `app/helpers.php`, `app/Core/Database.php`, `config/config.php`, `tests/run.php`, `tests/lib.php`, `tests/HelpersTest.php`, `tests/DatabaseTest.php`

**Interfaces:**
- Produces:
  - `config/config.php` returns `['db' => ['host'=>'127.0.0.1','port'=>3306,'name'=>getenv('BAKERY_DB') ?: 'bakery','user'=>'root','pass'=>'','charset'=>'utf8mb4'], 'base_url' => '', 'debug' => true]`
  - `App\Core\Database::connection(): PDO` (lazy singleton; `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES=false`); `Database::setConnection(?PDO $pdo): void` for tests.
  - helpers: `e(mixed $v): string`, `money(int $vnd): string`, `url(string $path = '/'): string`, `asset(string $path): string` (→ `/assets/...`), `redirect(string $path): never`, `flash(string $type, string $message): void`, `take_flashes(): array<array{type:string,message:string}>`, `old(string $key, string $default=''): string`.
  - test lib: `test(string $name, callable $fn)`, `assert_same(mixed $expected, mixed $actual, string $msg='')`, `assert_true(bool $c, string $msg='')`, `test_db(): PDO` (connects to `bakery_test`, which `tests/run.php` drops/creates and imports from `db/bakery.sql` once per run via `D:/xampp/mysql/bin/mysql.exe`).
  - `tests/run.php` runs every `tests/*Test.php`, prints `PASS`/`FAIL name: message`, exits 1 on any failure.

- [ ] **Step 1: Write failing tests** in `tests/HelpersTest.php`:
  - `money(35000)` === `'35.000đ'`; `money(0)` === `'0đ'`; `money(1250000)` === `'1.250.000đ'`
  - `e('<b>"Bánh"</b>')` === `'&lt;b&gt;&quot;Bánh&quot;&lt;/b&gt;'`; `e(null)` === `''`
  - `asset('css/bakery.css')` === `'/assets/css/bakery.css'`
  - `flash('success','Saved'); take_flashes()` === `[['type'=>'success','message'=>'Saved']]`, and a second `take_flashes()` === `[]`
  
  and `tests/DatabaseTest.php`: with `BAKERY_DB=bakery_test`, `Database::connection()->query('select count(*) from category')->fetchColumn()` == 6; inserting and selecting `'Bánh su kem'` into `category` round-trips unchanged.
- [ ] **Step 2:** Run `D:/xampp/php/php.exe tests/run.php` → FAIL (files missing).
- [ ] **Step 3:** Implement `config/config.php`, `app/helpers.php`, `app/Core/Database.php`, `app/bootstrap.php` (requires config, registers `spl_autoload_register` for `App\` → `app/`, requires helpers, sets timezone, `session_start()` if not CLI-without-session, `error_reporting(E_ALL)` + `display_errors` when `debug`).
- [ ] **Step 4:** Run tests → PASS.
- [ ] **Step 5:** Commit `feat: bootstrap, PDO database, helpers and test runner`.

### Task 2: Router, View, front controller, 404, smoke script

**Files:**
- Create: `app/Core/Router.php`, `app/Core/View.php`, `app/Core/HttpException.php`, `app/routes.php`, `tests/fixtures/hello.php`, `public/index.php`, `public/router.php`, `views/layouts/site.php`, `views/partials/site-header.php`, `views/partials/site-footer.php`, `views/partials/flashes.php`, `views/errors/404.php`, `tools/smoke.php`, `tests/RouterTest.php`, `tests/ViewTest.php`

**Interfaces:**
- Consumes: Task 1 bootstrap/helpers.
- Produces:
  - `Router::get(string $path, array|callable $handler): void`, `Router::post(...)`, `Router::group(string $prefix, array $middleware, callable $define): void`, `Router::match(string $method, string $path): ?array{handler: array|callable, params: array<string,string>, middleware: list<callable>}`, `Router::dispatch(string $method, string $uri): void` (strips query string; runs middleware then handler; echoes returned string; throws `HttpException(404)` when no match).
  - Path params `{id}` match `[0-9]+` only (so `/product/abc` → no match → 404).
  - `HttpException(int $status, string $message = '')`; `public/index.php` catches it and renders `errors/404` with status 404.
  - `View::render(string $view, array $data = [], ?string $layout = 'site'): string` — renders `views/{$view}.php` with `extract($data)`, then the layout with `$content` and `$title`.
  - Site layout = old `header.php` + `footer.php` markup, links rewritten to new URLs (see spec 5.3), CSS/JS via `asset()`, jQuery/Popper/Bootstrap JS removed, nav cart badge count from `App\Services\Cart` (Task 5; until then show 0).
  - `tools/smoke.php [base_url]`: does **not** follow redirects; list of `[path, expectedStatus, expectedText]`; GETs each, fails on status mismatch, missing text, or body containing `Warning:`, `Notice:`, `Fatal error`, `Deprecated:`. Exit 1 on failure. Later tasks append rows.
- [ ] **Step 1: Write failing tests** `tests/RouterTest.php`: `match('GET','/product/12')` returns params `['id'=>'12']`; `match('GET','/product/abc')` === null; `match('POST','/product/12')` === null when only GET registered; group `/admin` with middleware `[$mw]` → `match('GET','/admin/orders')['middleware']` === `[$mw]`; trailing slash `/menu/` matches `/menu`. `tests/ViewTest.php`: rendering a fixture view `tests/fixtures/hello.php` with `['name'=>'<x>']` and `$layout = null` returns `Hello &lt;x&gt;`.
- [ ] **Step 2:** Run tests → FAIL.
- [ ] **Step 3:** Implement Router, View, HttpException, `public/index.php` (require bootstrap, routes, dispatch), `public/router.php` (`return false` for existing files under `public/`, else include `index.php`), layout/partials, 404 view (style: section-title "Page not found" + link home), smoke script with row `['/does-not-exist', 404, 'Page not found']`.
- [ ] **Step 4:** Run tests → PASS. Start server with `BAKERY_DB=bakery_test`, run `D:/xampp/php/php.exe tools/smoke.php http://localhost:8000` → PASS.
- [ ] **Step 5:** Commit `feat: router, views, front controller and smoke script`.

### Task 3: Move assets; port Home and Menu

**Files:**
- Move: `public/frontend/Bakery.css` → `public/assets/css/bakery.css`, `public/frontend/Bakery.js` → `public/assets/js/bakery.js`, `image/*` → `public/images/*`, `public/admin/*` → `public/assets/admin/*` (git mv; old copies deleted in Task 13 only if still referenced — here they are moved).
- Create: `app/Repositories/CategoryRepository.php`, `app/Repositories/ProductRepository.php`, `app/Controllers/HomeController.php`, `app/Controllers/MenuController.php`, `views/site/home.php`, `views/site/menu.php`, `tests/CatalogRepositoryTest.php`
- Modify: `app/routes.php`, `tools/smoke.php`; image/url paths inside `bakery.css` (`./image/` → `/images/`)

**Interfaces:**
- Produces:
  - `CategoryRepository(PDO $db)`: `all(): array` (ordered by id), `find(int $id): ?array`, `create(string $name): int`, `update(int $id, string $name): void`, `delete(int $id): void`.
  - `ProductRepository(PDO $db)`: `allWithCategory(?int $categoryId = null): array` (cols `id,title,price,discount,thumbnail,description,updated_at,category_id,category_name`), `find(int $id): ?array` (same cols), `findMany(array $ids): array<int,array>` keyed by id (empty input → `[]`, no query), `create(array $data): int`, `update(int $id, array $data): void`, `delete(int $id): void`. `$data` keys: `title, price, discount, thumbnail, description, category_id`; create/update set `created_at`/`updated_at` to now.
  - Routes: `GET /` and `GET /home` → `HomeController::index`; `GET /menu` → `MenuController::index` (optional `?category={id}`; heading "All Products" or "{Category name} Category" exactly as before; unknown category → 404).
- [ ] **Step 1: Write failing tests** `tests/CatalogRepositoryTest.php` on `test_db()`: `all()` count 6, first name `Choux`; `allWithCategory()` count == `select count(*) from product`; `allWithCategory(1)` every row `category_id === 1`; `find(999999)` === null; `findMany([])` === `[]`; `findMany([id1,id2])` keys === `[id1,id2]`; create/update/delete product round-trip including title `Bánh su kem`.
- [ ] **Step 2:** Run tests → FAIL.
- [ ] **Step 3:** Implement repositories, controllers, `views/site/home.php` (old `frontend/home.php` markup, links rewritten to `/menu`, `/menu?category=N`, `/product/N`; the broken `index.php?quanly=1` link → `/menu?category=4`), `views/site/menu.php` (one view for both old menu pages; markup identical to old output, values via `e()`/number format unchanged as in old page: `number_format(..., 0, ',', '.')` with no suffix, links to `/product/{id}`, filter buttons → `/menu?category={id}`).
- [ ] **Step 4:** Tests PASS. Smoke rows: `['/', 200, 'CauVang Bakery']`, `['/menu', 200, 'All Products']`, `['/menu?category=1', 200, 'Choux Category']`, `['/menu?category=999', 404, 'Page not found']` → PASS. Compare `/`, `/menu`, `/menu?category=1` at 1280px and 375px against Task 0 screenshots → identical.
- [ ] **Step 5:** Commit `feat: port home and menu to new structure`.

**🛑 Milestone 1 checkpoint:** show the owner the running site + screenshot comparison; on approval `git push`.

---

## Milestone 2 — Shopping

### Task 4: Style-A CSS components and page-hero partial

**Files:**
- Modify: `public/assets/css/bakery.css` (append a `/* === Components (style A) === */` section)
- Create: `views/partials/page-hero.php`, `views/site/styleguide.php` (dev-only page at `GET /_styleguide` when `debug`)

**Interfaces:**
- Produces CSS classes (built only on existing variables; no new colours):
  - `.page-hero` (background `url(/images/hero background 2.jpg)` cover, padding like `.hero`), `.page-hero--strip` (short band, bottom padding 90px), `.page-hero__script` (Shadows Into Light, `--dark-orange`), `.page-hero__title` (Rubik 600, `--champagne-pink`, inner `.span` `--deep-saffron`).
  - `.page-body` (cream `--isabelline` background), `.card` (white, `--shadow-1`, padding 30px, max-width modifiers `.card--narrow` 480px / `.card--wide` 960px, centered), `.card--overlap` (negative top margin 70px over a strip hero).
  - `.form-field` (label + `input`/`textarea`/`select`), `.form-row` (2-column grid, 1 column below the existing small breakpoint), `.radio-group`, `.form-actions`.
  - `.table` (Rubik uppercase header, cream row borders, `.table__thumb` 56px, `.num` right-aligned), `.table-scroll` (horizontal scroll wrapper on mobile), `.total` (Rubik, `--deep-saffron` amount), `.btn-link-danger` (text button, `--cinnabar`), `.alert`, `.alert--success`, `.alert--error`.
  - `views/partials/page-hero.php` vars: `$script` (string), `$title` (string, may contain one `<span class="span">` part via `$titleAccent`), `$variant` (`'full'|'strip'`), `$slot` (optional HTML rendered inside the hero, used by form pages).
  - `views/partials/flashes.php` renders `take_flashes()` as `.alert` blocks; included at top of every `.card`.
- [ ] **Step 1:** Build `/_styleguide` showing: full hero with a narrow form card (all field types, radio group, two-column row), strip hero with an overlapping wide card containing a table (thumb, numbers, delete link) and total, success + error alerts.
- [ ] **Step 2:** Check `/_styleguide` at 1280px and 375px in the browser pane against mockups `.superpowers/brainstorm/531-1796700977/content/feedback-layout.html` (option A) and `style-applied.html`; table scrolls horizontally at 375px; `/` and `/menu` still identical to baseline.
- [ ] **Step 3:** Commit `feat: style A components`.

### Task 5: Cart service, product page, cart page

**Files:**
- Create: `app/Services/Cart.php`, `app/Controllers/ProductController.php`, `app/Controllers/CartController.php`, `views/site/product.php`, `views/site/cart.php`, `tests/CartTest.php`
- Modify: `app/routes.php`, `views/partials/site-header.php` (badge = `Cart::fromCookie(...)->count()`), `tools/smoke.php`, `public/assets/css/bakery.css` (product detail layout using existing variables)

**Interfaces:**
- Produces:
  - `Cart::fromCookie(?string $json): Cart` (malformed JSON or non-list → empty; entries with non-positive id/num dropped; duplicate ids merged), `add(int $productId, int $num = 1): void`, `remove(int $productId): void`, `items(): array<int,int>` (id → num), `count(): int` (sum of nums), `isEmpty(): bool`, `toCookie(): string` (JSON list `[{"id":..,"num":..}]`), `lines(ProductRepository $products): array{lines: list<array{product: array, num: int, total: int}>, total: int}` (unit price = `discount`; unknown ids skipped).
  - `Cart::save(Cart $cart): void` → `setcookie('cart', $cart->toCookie(), time()+30*24*3600, '/')`; `Cart::clear(): void`.
  - Routes: `GET /product/{id}` (404 if not found), `GET /cart`, `POST /cart/add` (fields `id`, `num` default 1; redirect back to `/product/{id}` with flash "Added to cart."), `POST /cart/remove` (field `id`; redirect `/cart`).
  - Product page: plain `<form method="post" action="/cart/add">` (no JS), image + category + title + prices + description (`description` column; if empty, no placeholder lorem text) + "Add to cart" button; strip hero not used — product page keeps the menu section look (`section section-divider white`) with a two-column card. *(Builder call: spec groups product with shopping pages; this keeps it visually close to Menu.)*
  - Cart page: strip hero "Almost there" / "Your **Cart**", overlapping wide card, table columns thumb · Product · Qty · Price · Total · remove (each remove is a small POST form), total, "Checkout" button → `/checkout`; empty cart shows "Your cart is empty." + link to `/menu`.
- [ ] **Step 1: Write failing tests** `tests/CartTest.php`: `fromCookie('not json')->isEmpty()`; `fromCookie('[{"id":2,"num":1},{"id":2,"num":3}]')->items()` === `[2=>4]`; `add(5); add(5,2); items()` === `[5=>3]`; `remove(5)` → empty; `toCookie()` of `[2=>1]` === `'[{"id":2,"num":1}]'`; `count()` sums nums; `lines()` with a cart holding an existing product (num 2) and id 999999 → one line, `total === 2 * discount`.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement Cart, controllers, views, routes.
- [ ] **Step 4:** Tests PASS. Smoke rows: `['/product/1', 200, 'Add to cart']` (use an id present in dump), `['/product/999999', 404, 'Page not found']`, `['/product/abc', 404, 'Page not found']`, `['/cart', 200, 'Your cart is empty']`. Browser check: add two products, remove one, badge updates.
- [ ] **Step 5:** Commit `feat: product page and cookie cart`.

### Task 6: Orders, checkout (COD), order detail

**Files:**
- Create: `app/Repositories/OrderRepository.php`, `app/Controllers/CheckoutController.php`, `app/Controllers/OrderController.php`, `views/site/checkout.php`, `views/site/order.php`, `tests/OrderRepositoryTest.php`
- Modify: `app/routes.php`, `tools/smoke.php`

**Interfaces:**
- Consumes: `Cart` (Task 5), `ProductRepository`, `UserRepository::find` is **not** needed yet — prefill comes from the logged-in user later (Task 8 adds it).
- Produces:
  - `OrderRepository(PDO $db)`: `create(array $order, array $lines): int` — one transaction; `$order` keys `user_id (?int), fullname, email, phone_number, address, note`; sets `order_date` = now, `status` = `'Pending'`, `total_money` = sum of line totals; `$lines` = `list<array{product_id:int, num:int, price:int}>`, each detail row `total_money = num * price` (fixes the old VNPay bug of writing the order total per line). Returns new order id via `lastInsertId()` (replaces old lookup by `order_date`).
  - `find(int $id): ?array`, `lines(int $orderId): array` (`title, thumbnail, num, price, total_money`), `forUser(int $userId): array` (newest first), `all(): array` (newest first), `update(int $id, array $data): void` (keys `fullname, email, phone_number, address, status`), `delete(int $id): void` (details first, one transaction), `between(DateTimeImmutable $from, DateTimeImmutable $to): array` (by `order_date`, ascending).
  - Routes: `GET /checkout` (empty cart → redirect `/cart` + flash "Your cart is empty."), `POST /checkout` (validate required `fullname,email,phone_number,address`, `payment ∈ {cod,vnpay,momo}`; on error re-render with flash error and `old()` values; on success create order, `Cart::clear()`, then COD → redirect `/orders/{id}` with flash "Thank you! Your order #{id} has been placed."; vnpay/momo → Task 7), `GET /orders/{id}` (404 if missing).
  - Checkout page: strip hero "Almost done" / "Check **Out**", wide overlapping card with two columns: left shipping form (Name, Email, Phone Number, Address, Note) + Payment Methods radio (COD default, VNPay, MoMo — values `cod`, `vnpay`, `momo`); right order summary table + total + "Complete order" button.
  - Order page: strip hero "Your order" / "Order **#{id}**", card with customer info, status, table (Product · Qty · Price · Total), total.
- [ ] **Step 1: Write failing tests** `tests/OrderRepositoryTest.php`: create with 2 lines (`num 2 price 35000`, `num 1 price 20000`) → `find(id)['total_money'] === 90000`, `status === 'Pending'`, `lines(id)` totals `[70000, 20000]`; `user_id` null allowed; `forUser(2)` only returns that user's orders; `delete(id)` removes order and details; `between(now-1day, now+1day)` contains the new order; create with fullname `Nguyễn Văn Á` round-trips.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement repository, controllers, views, routes.
- [ ] **Step 4:** Tests PASS. Smoke rows: `['/checkout', 302 → '/cart']` (smoke supports expected redirect target), `['/orders/999999', 404, 'Page not found']`. Add a smoke **flow** (cookie jar): POST `/cart/add` id=1 → POST `/checkout` with valid fields + `payment=cod` → follows to `/orders/{id}` containing `Thank you`; then GET `/checkout` → redirect `/cart` (empty cart, Review Focus 2).
- [ ] **Step 5:** Commit `feat: checkout with COD and order detail page`.

### Task 7: VNPay, MoMo and the result page

**Files:**
- Create: `config/vnpay.php`, `config/momo.php`, `app/Services/VnPay.php`, `app/Services/MoMo.php`, `views/site/checkout-result.php`, `tests/PaymentTest.php`
- Modify: `app/Controllers/CheckoutController.php`, `app/routes.php`, `tools/smoke.php`

**Interfaces:**
- Produces:
  - `config/vnpay.php` returns `['tmn_code'=>…, 'hash_secret'=>…, 'url'=>…, 'api_url'=>…, 'return_url'=>'http://localhost:8000/checkout/result', 'expire_minutes'=>15, 'bank_code'=>'NCB', 'locale'=>'vn']` — `tmn_code/hash_secret/url/api_url` copied verbatim from `api/config_vnp.php`.
  - `config/momo.php` returns `['endpoint'=>'https://test-payment.momo.vn/v2/gateway/api/create', 'partner_code'=>…, 'access_key'=>…, 'secret_key'=>…, 'redirect_url'=>'http://localhost:8000/checkout/result', 'ipn_url'=>'http://localhost:8000/checkout/result']` — keys copied verbatim from `api/checkout-form.php`.
  - `VnPay(array $config)`: `paymentUrl(int $orderId, int $amountVnd, string $ip, DateTimeImmutable $now): string` — same algorithm as old code: params `vnp_Version 2.1.0, vnp_Command pay, vnp_CurrCode VND, vnp_Amount = amount*100, vnp_TxnRef = (string)$orderId, vnp_OrderInfo 'Thanh toán đơn hàng #'.$orderId, vnp_OrderType billpayment, vnp_CreateDate/ExpireDate (Ymdhis, +expire_minutes), vnp_BankCode, vnp_Locale, vnp_IpAddr, vnp_ReturnUrl`; `ksort`, urlencode pairs, `vnp_SecureHash = hash_hmac('sha512', hashdata, secret)` appended. `static isSuccess(array $query): bool` → `($query['vnp_ResponseCode'] ?? '') === '00'`; `static orderId(array $query): ?int` from `vnp_TxnRef`.
  - `MoMo(array $config, ?callable $httpPost = null)`: `createPayment(int $orderId, int $amountVnd): ?string` — returns `payUrl` or `null` on transport error / missing `payUrl`; MoMo `orderId` = `$orderId.'-'.time()`, `requestId` = same, `requestType captureWallet`, signature `hash_hmac('sha256', rawHash, secret)` with rawHash field order exactly as old code; `$httpPost(string $url, string $json): ?string` default = curl with 5s timeouts. `static isSuccess(array $query): bool` → `(string)($query['resultCode'] ?? '') === '0'`; `static orderId(array $query): ?int` = integer prefix of `orderId`.
  - Checkout POST for `vnpay`: create order → redirect to `paymentUrl(...)`. For `momo`: create order (old code didn't — builder call so the result page can link the order) → `createPayment`; null → redirect `/checkout/result?status=failed&order={id}`.
  - `GET /checkout/result`: determines gateway by presence of `vnp_ResponseCode` / `resultCode` / `status`; renders style-A full hero card: success "Payment successful" or failure "Payment failed or cancelled", order number, link "View your order" → `/orders/{id}` (if order exists). Does **not** change order status.
- [ ] **Step 1: Write failing tests** `tests/PaymentTest.php` with fake config (`hash_secret 'SECRET'`, `url 'https://pay.test/vpcpay.html'`): URL starts with `https://pay.test/vpcpay.html?`; parsed query has `vnp_Amount === '9000000'` for 90000đ, `vnp_TxnRef === '42'`, `vnp_ReturnUrl` = config value; recomputing sha512 over the sorted params (minus hash) equals `vnp_SecureHash`; `VnPay::isSuccess(['vnp_ResponseCode'=>'00'])` true, `'24'` false; MoMo with fake `$httpPost` returning `'{"payUrl":"https://momo.test/pay"}'` → `'https://momo.test/pay'`; returning `null` or `'{}'` → `null`; `MoMo::orderId(['orderId'=>'42-1700000000'])` === 42; `MoMo::isSuccess(['resultCode'=>'0'])` true.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement configs, services, controller branches, result view.
- [ ] **Step 4:** Tests PASS. Smoke rows: `['/checkout/result?vnp_ResponseCode=00&vnp_TxnRef=1', 200, 'Payment successful']`, `['/checkout/result?status=failed&order=1', 200, 'Payment failed']`. Browser: place a VNPay order → lands on sandbox page; place a MoMo order → lands on MoMo test page (or failure page if MoMo test endpoint is down — note which).
- [ ] **Step 5:** Commit `feat: VNPay and MoMo payments with result page`.

**🛑 Milestone 2 checkpoint:** owner tries the full shopping flow; on approval `git push`.

---

## Milestone 3 — Accounts and feedback

### Task 8: Users, login, logout, signup

**Files:**
- Create: `app/Repositories/UserRepository.php`, `app/Controllers/AuthController.php`, `views/site/login.php`, `views/site/signup.php`, `tests/UserRepositoryTest.php`
- Modify: `app/routes.php`, `views/partials/site-header.php` (logged in: name → `/account` + Logout POST button; else "Login"), `app/Controllers/CheckoutController.php` (prefill + `user_id` from session), `tools/smoke.php`

**Interfaces:**
- Produces:
  - `UserRepository(PDO $db)`: `findByCredentials(string $name, string $password): ?array` (exact match on `name` and stored `password`, `deleted` null/0), `find(int $id): ?array`, `nameExists(string $name, ?int $exceptId = null): bool`, `create(array $data): int` (keys `name,email,phone_number,address,password`; `role_id` 2; timestamps), `updateProfile(int $id, array $data): void` (keys `name,email,phone_number,address` + `password` only when non-empty), `updateAdmin(int $id, array $data): void` (keys `name,email,phone_number,address,role_id`), `all(): array`, `delete(int $id): void`, `roles(): array`.
  - helper `current_user_id(): ?int` in `app/helpers.php` (reads `$_SESSION['user_id']`).
  - Routes: `GET/POST /login` (fields `name`, `password`; wrong → flash "Wrong username or password." and stay; success: `session_regenerate_id(true)`, set `user_id, role_id, name`; role 1 → `/admin`, else `/` ), `POST /logout` (clear those keys → `/`), `GET/POST /signup` (fields Name, Password, Email, Phone Number, Address — all required; duplicate name → flash error; success → `/login` with flash "Account created. Please sign in.").
  - Login/Signup views: full page-hero with narrow form card (mockup `style-applied.html` left).
- [ ] **Step 1: Write failing tests** `tests/UserRepositoryTest.php`: create user `Lê Thị Bánh` / `pw1` → `findByCredentials('Lê Thị Bánh','pw1')['role_id'] === 2`; wrong password → null; `nameExists` true for it, false with `exceptId` = its id; `updateProfile` with empty password keeps old password; `updateAdmin` sets `role_id` 1.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement.
- [ ] **Step 4:** Tests PASS. Smoke rows `['/login', 200, 'Sign In']`, `['/signup', 200, 'Sign Up']`; smoke flow: signup new random user → login → header shows name → logout. Wrong-password flow shows the error text.
- [ ] **Step 5:** Commit `feat: login, logout and signup`.

### Task 9: Account page and feedback page

**Files:**
- Create: `app/Repositories/FeedbackRepository.php`, `app/Controllers/AccountController.php`, `app/Controllers/FeedbackController.php`, `views/site/account.php`, `views/site/feedback.php`, `tests/FeedbackRepositoryTest.php`
- Modify: `app/routes.php`, `tools/smoke.php`

**Interfaces:**
- Produces:
  - `FeedbackRepository(PDO $db)`: `create(array $data): int` (keys `firstname,lastname,email,phone_number,subject_name,note`; `status` 0; timestamps), `all(): array` (newest first), `delete(int $id): void`.
  - Routes: `GET/POST /account` (not logged in → redirect `/login` with flash "Please sign in first."; form Update Info: Name, Password (blank = keep), Email, Phone Number, Address; below: "Your Orders" table Order ID · Address · Order Date · Status · Total · "Detail" → `/orders/{id}`), `GET/POST /feedback` (fields First name, Last name, Email, Phone, Subject, Message — all required; success → `/feedback` with flash "Thank you for your feedback!").
  - Feedback view = mockup option A: full hero, script "We'd love to hear from you", title "Send Us **Feedback**", narrow card with `.form-row` First/Last name, `.form-row` Email/Phone, Subject, Message, "Send". Account view: strip hero + wide overlapping card with the form and the orders table.
- [ ] **Step 1: Write failing tests** `tests/FeedbackRepositoryTest.php`: create with `note` `'Bánh ngon quá!'` → `all()[0]['note'] === 'Bánh ngon quá!'` and `status == 0`; delete removes it.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement.
- [ ] **Step 4:** Tests PASS. Smoke rows `['/feedback', 200, 'Send Us']`, `['/account', 302 → '/login']`; smoke flow: POST feedback with Vietnamese text → flash shown; logged-in GET `/account` shows "Your Orders". Browser check feedback page at 1280px/375px vs mockup A.
- [ ] **Step 5:** Commit `feat: account and feedback pages`.

**🛑 Milestone 3 checkpoint:** owner review; on approval `git push`.

---

## Milestone 4 — Admin

### Task 10: Admin layout, dashboard, categories

**Files:**
- Create: `views/layouts/admin.php`, `views/partials/admin-sidebar.php`, `app/Controllers/Admin/DashboardController.php`, `app/Controllers/Admin/CategoryController.php`, `app/Controllers/Admin/StatisticsController.php` (only `range()` here), `tests/StatisticsRangeTest.php`, `views/admin/dashboard.php`, `views/admin/categories/index.php`, `views/admin/categories/form.php`
- Modify: `app/routes.php`, `tools/smoke.php`

**Interfaces:**
- Consumes: `CategoryRepository`, `OrderRepository::between`.
- Produces:
  - Admin layout = old `admin/layout/header.php` + `footer.php` with asset paths via `asset('admin/...')`, sidebar links to new URLs, News link removed, Logout = POST `/logout`. Remove the Bootstrap 4 CSS/JS that is loaded on top of SB Admin **only if** pages look the same without it (check each admin page); otherwise keep and note it.
  - Routes inside `Router::group('/admin', [], ...)`: `GET /admin` (dashboard), `GET /admin/chart-data?range=7d|30d|90d|1y` (JSON `[{date, revenue}]` from `between` over `StatisticsController::range()` — see Task 12 for its contract and test, which move here; default `1y`; replaces `admin/module/thongke.php` and keeps the Morris chart working), `GET /admin/categories`, `GET /admin/categories/create`, `POST /admin/categories`, `GET /admin/categories/{id}/edit`, `POST /admin/categories/{id}`, `POST /admin/categories/{id}/delete`.
  - Delete buttons become small POST forms with `onsubmit="return confirm('Delete?')"` (replaces `$.post('ajax.php')`). Deleting a category that still has products → catch the FK `PDOException` and flash "This category still has products." (old code would fatal).
- [ ] **Step 1:** Write `tests/StatisticsRangeTest.php` (Task 12's assertions), run → FAIL, implement `StatisticsController::range()` → PASS. Then implement layout, controllers, views, routes.
- [ ] **Step 2:** Smoke rows: `['/admin', 200, 'Dashboard']`, `['/admin/chart-data?range=7d', 200, '[']`, `['/admin/categories', 200, 'Choux']`; flow: create category "Test Cat" → edit → delete; delete category 1 → error flash shown, category still listed.
- [ ] **Step 3:** Browser: dashboard chart renders; layout matches the old admin.
- [ ] **Step 4:** Commit `feat: admin layout, dashboard and categories`.

### Task 11: Admin products, orders, users, feedback

**Files:**
- Create: `app/Controllers/Admin/{Product,Order,User,Feedback}Controller.php`, `views/admin/products/{index,form}.php`, `views/admin/orders/{index,form}.php`, `views/admin/users/{index,form}.php`, `views/admin/feedback/index.php`
- Modify: `app/routes.php`, `tools/smoke.php`

**Interfaces:**
- Consumes: `ProductRepository`, `CategoryRepository::all`, `OrderRepository::{all,find,lines,update,delete}`, `UserRepository::{all,find,updateAdmin,delete,roles}`, `FeedbackRepository::{all,delete}`.
- Produces routes (same pattern as categories): products `index/create/store/edit/update/delete` (fields Title, Price, Discount, Thumbnail URL, Description (keep the Summernote editor as the old page did), Category select); orders `index/edit/update/delete` (edit fields Full name, Phone, Email, Address, Status select with the old page's options; edit page also shows the order lines); users `index/edit/update/delete` (Name, Email, Phone, Address, Role select); feedback `index/delete`. Product delete that hits an FK (product in an order) → flash "This product is in existing orders." instead of fatal.
- [ ] **Step 1:** Implement.
- [ ] **Step 2:** Smoke rows: `/admin/products` contains a known product title, `/admin/orders` 200 `Orders`, `/admin/users` contains `admin`, `/admin/feedback` 200 `Feedback`; flows: create → edit → delete product; edit order status → listed with new status.
- [ ] **Step 3:** Commit `feat: admin products, orders, users and feedback`.

### Task 12: Admin statistics

**Files:**
- Create: `views/admin/statistics.php`
- Modify: `app/Controllers/Admin/StatisticsController.php` (add the page action; `range()` and its test already exist from Task 10)
- Modify: `app/routes.php`, `views/partials/admin-sidebar.php`, `tools/smoke.php`

**Interfaces:**
- Produces: `StatisticsController::range(string $key, DateTimeImmutable $now): array{from: DateTimeImmutable, to: DateTimeImmutable, label: string}` (static, pure): `7d`→7 days "Last 7 Days", `30d`→30 "Last 30 Days", `90d`→90 "Last 90 Days", `1y`→365 "Last 365 Days"; unknown → `7d`. `GET /admin/statistics?range=…` renders the old table (No · Order ID · Order Date · Total Money) + "Total Revenue" exactly like the four old pages, money via `money()`. Sidebar's four links point to the four ranges.
- [ ] **Step 1: (moved to Task 10)** the `range()` test: `range('30d', new DateTimeImmutable('2026-12-08 10:00'))['from']->format('Y-m-d H:i')` === `'2026-11-08 10:00'`, label `'Last 30 Days'`; `range('bogus', …)['label']` === `'Last 7 Days'`.
- [ ] **Step 2:** Implement the page action + view + sidebar links. **Step 3:** Full tests PASS; smoke rows for all four ranges (`Last 7 Days` … `Last 365 Days`).
- [ ] **Step 5:** Commit `feat: unified admin statistics page`.

**🛑 Milestone 4 checkpoint:** owner clicks through admin; on approval `git push`.

---

## Milestone 5 — Cleanup

### Task 13: Remove old code, docs

**Files:**
- Delete: `frontend/`, `admin/`, `api/`, `db/config.php`, `db/connectdb.php`, `db/dbhelper.php`, `db/user.php`, `db/utility.php`, `dbhelper.php`, `config.php`, `utility.php`, `cookie.php`, `header.php`, `footer.php`, `index.php` (root), `dashboard.txt`, `carbon/`, and now-empty `public/frontend/`, `public/admin/`, `image/`
- Create: `README.md`
- Modify: `.claude/skills/project-conventions/SKILL.md`, `.claude/agents/security-reviewer.md` (paths), `.claude/hooks/protect-files.php` (drop the `carbon/` and `api/config_vnp.php` rules, protect `config/vnpay.php` + `config/momo.php` instead)

- [ ] **Step 1:** `git grep -n -E "quanly=|qladmin=|dbhelper|carbon|config_vnp|cookie\.php|/ChuyenDeThucTap/"` outside `docs/` → no hits; then delete the files above.
- [ ] **Step 2:** README (Vietnamese): requirements (XAMPP PHP 8.2 + MySQL), import `db/bakery.sql`, run command, test command `D:/xampp/php/php.exe tests/run.php`, smoke command, folder map, admin login note, "security is a known TODO" list from spec §2.
- [ ] **Step 3:** Update project-conventions skill to describe the new structure, routing, repositories, helpers, and rules.
- [ ] **Step 4:** Full verification: `tests/run.php` PASS, smoke PASS (all rows + flows), browser pass over every page at 1280px and 375px, Home/Menu vs baseline identical.
- [ ] **Step 5:** Commit `chore: remove legacy code, add README`.

**🛑 Milestone 5 checkpoint:** final review by owner; on approval `git push`.
