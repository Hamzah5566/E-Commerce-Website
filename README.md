# SellitZA

A consumer-to-consumer marketplace for buying and selling second-hand goods in South Africa.
Anyone can register, list a product with photographs and a price, browse by category, message a
seller about a listing, and check out. Administrators get a dashboard covering users, listings
and orders.

Built with PHP and MySQL, no framework. **This was the first website I ever built.**

> **Note on the live site:** SellitZA was hosted on InfinityFree while the project was
> running. That hosting subscription has ended, so there is no public URL to visit any
> more — the project runs locally, and the screenshots here were taken from the live site.

<p align="center">
  <img src="docs/screenshots/03-homepage.png" width="410">
  <img src="docs/screenshots/04-electronics.png" width="410">
</p>
<p align="center">
  <img src="docs/screenshots/06-cart.png" width="410">
  <img src="docs/screenshots/07-checkout.png" width="410">
</p>

---

## Features

### Buying
- Browse seven product categories, or search titles and descriptions from the home page.
- Add items to a persistent cart and check out with delivery details and a payment method.
- Every checkout produces an order reference, and a confirmation page showing what was bought.
- Track past orders under **My Orders**.

### Selling
- List a product with a photograph, price, optional discounted price, category and description.
- Manage and remove your own listings.
- Receive and read messages from interested buyers.
- See the orders placed against your listings.

### Messaging
- A dialog on any listing opens a conversation with that seller about that specific product,
  backed by a small JSON API rather than a full page reload.

### Administration
- Dashboard with counts of users, listings and orders.
- Manage user accounts, remove listings, and review orders placed today and overall.
- Access is granted by the `role` column on the user record.

---

## Tech stack

| Layer | Technology |
|---|---|
| Language | PHP 8.1+ |
| Database | MySQL / MariaDB via PDO |
| Front end | Hand-written HTML, CSS and vanilla JavaScript |
| Autoloading | PSR-4, with a Composer-free fallback for shared hosting |
| Server | Apache (XAMPP locally) |

No framework and no front-end build step. Everything here is written by hand.

---

## Architecture

```
sellitza/
├── public/                  Web root - the only directory a browser can reach
│   ├── index.php            Home: category grid, latest listings, search
│   ├── category.php         One page serving all seven categories
│   ├── cart.php  checkout.php  order-confirmation.php
│   ├── login.php  register.php  logout.php  profile.php
│   ├── add-product.php  my-listings.php  my-orders.php  messages.php
│   ├── admin.php  faq.php  not-found.php
│   ├── api/messages.php     JSON endpoint for the seller conversation dialog
│   ├── assets/css/app.css   One stylesheet for the whole site
│   ├── assets/js/app.js     Account menu and message dialog
│   └── uploads/             User-uploaded images (git-ignored)
│
├── src/                     Application code, never served directly
│   ├── Database.php         Shared PDO connection
│   ├── Auth.php             Sessions, login state, route guards
│   ├── Repository/          One class per table: Product, Cart, Order, User, Message
│   └── Support/             Categories, Html escaping, View renderer, Upload validation
│
├── templates/
│   ├── layout/              Shared header and footer
│   └── pages/               One view per page
│
├── config/config.example.php   Copy to config.local.php and fill in
├── database/schema.sql         Table definitions
└── bootstrap.php               Autoloading, error handling, session start
```

Each file in `public/` is a thin controller: it handles the request, calls a repository, and
hands data to a view. SQL lives only in `src/Repository/`, and markup lives only in
`templates/`.

<p align="center">
  <img src="docs/diagrams/er-diagram.png" width="480">
</p>
<p align="center"><sub>Entity relationship diagram</sub></p>

---

## Getting started

### Prerequisites
- PHP 8.1 or newer with `pdo_mysql`
- MySQL or MariaDB
- Apache, or PHP's built-in server for a quick look

### Setup

1. **Clone**
   ```bash
   git clone https://github.com/Hamzah5566/E-Commerce-Website.git
   cd E-Commerce-Website
   ```

2. **Create the database**
   ```bash
   mysql -u root -p -e "CREATE DATABASE sellitza;"
   mysql -u root -p sellitza < database/schema.sql
   ```

3. **Add your credentials**
   ```bash
   cp config/config.example.php config/config.local.php
   ```
   Edit `config/config.local.php` with your database host, name, user and password.
   This file is git-ignored and must never be committed.

4. **Run it**
   ```bash
   php -S localhost:8000 -t public
   ```
   Then open <http://localhost:8000>.

   Under Apache or XAMPP, point the document root at the `public/` directory rather than the
   project root. Serving the project root would expose `src/` and `config/` to the browser.

5. **Make yourself an administrator**

   Register through the site, then run:
   ```sql
   UPDATE users SET role = 'admin' WHERE Email = 'you@example.com';
   ```

---

## Security

The choices below are deliberate, and were verified by running the application:

- **Credentials are never committed.** The database password lives in `config/config.local.php`,
  which is git-ignored. `config/config.example.php` shows the shape with placeholder values.
- **Every query is a prepared statement**, with `PDO::ATTR_EMULATE_PREPARES` disabled so
  parameters are sent separately from the SQL rather than interpolated.
- **Passwords are hashed** with `password_hash()` and checked with `password_verify()`. Failed
  logins do not reveal whether it was the email or the password that was wrong.
- **All output is escaped** through a single `Html::e()` helper, so a product title containing
  `<script>` renders as text.
- **Uploads are validated by content**, not by the filename or the browser-supplied MIME type.
  The stored filename is randomly generated, and `.htaccess` disables PHP execution inside the
  uploads directory.
- **Ownership is enforced in the query.** Deleting a listing or a cart line is scoped to the
  owner's id, so changing an id in a form does not let one user affect another's data.
- **Sessions are regenerated on login** to prevent session fixation.
- **`src/` and `config/` sit outside the web root**, so they cannot be requested directly.

The published database schema contains table definitions only. The original export included
live user rows and password hashes, which are not in this repository.

---

## Screenshots

### Buying

| | | |
|:---:|:---:|:---:|
| <img src="docs/screenshots/03-homepage.png" width="250"><br><sub>Home and categories</sub> | <img src="docs/screenshots/04-electronics.png" width="250"><br><sub>Category listing</sub> | <img src="docs/screenshots/05-automotive.png" width="250"><br><sub>Automotive</sub> |
| <img src="docs/screenshots/06-cart.png" width="250"><br><sub>Cart</sub> | <img src="docs/screenshots/07-checkout.png" width="250"><br><sub>Checkout</sub> | <img src="docs/screenshots/08-order-confirmation.png" width="250"><br><sub>Order confirmed</sub> |

### Selling and accounts

| | | |
|:---:|:---:|:---:|
| <img src="docs/screenshots/01-login.png" width="250"><br><sub>Log in</sub> | <img src="docs/screenshots/02-signup.png" width="250"><br><sub>Sign up</sub> | <img src="docs/screenshots/09-add-product.png" width="250"><br><sub>List a product</sub> |
| <img src="docs/screenshots/10-manage-listings.png" width="250"><br><sub>Manage listings</sub> | <img src="docs/screenshots/11-faq.png" width="250"><br><sub>FAQ</sub> | |

### Responsive

| | | |
|:---:|:---:|:---:|
| <img src="docs/screenshots/20-tablet-home.png" width="200"><br><sub>Tablet</sub> | <img src="docs/screenshots/21-mobile-home.png" width="140"><br><sub>Mobile home</sub> | <img src="docs/screenshots/22-mobile-add-product.png" width="140"><br><sub>Mobile listing form</sub> |

---

## About this project

**This is the first website I ever built.** It was a full-stack university project: I designed
the database, wrote every page, and deployed it to shared hosting on InfinityFree, where it ran
as a live site.

That hosting subscription has since ended, so there is no public URL to visit any more. The
project runs locally instead — follow the [Getting started](#getting-started) steps above and it
comes up on `localhost`. The screenshots below were captured from the site while it was live.

It has since been restructured. The version I originally submitted worked, but it was organised
the way a first PHP project usually is: every page was a standalone file that opened its own
database connection and carried its own copy of the header, the stylesheet and the JavaScript.
The clearest symptom was the category pages. `Automotive.php`, `Clothing.php`,
`Dailyessentials.php`, `Electronics.php`, `Jewelry.php`, `Toys.php` and `h&b.php` came to 2,618
lines between them and differed only in the category id inside a single query.

The rewrite kept the behaviour and changed the shape:

| | Before | After |
|---|---|---|
| Category pages | 7 files, 2,618 lines | 1 file, ~60 lines |
| CSS | ~215 lines repeated per page | 1 stylesheet |
| Database credentials | Hardcoded in a committed file | Git-ignored local config |
| SQL | Spread through the page files | Confined to `src/Repository/` |
| Web root | Project root, exposing everything | `public/` only |

### What I would do differently next

- **Add a test suite.** The rewrite was verified by exercising the running application, which
  caught several real mismatches against the schema. Those checks should be automated.
- **Introduce a router** so URLs read as `/category/electronics` rather than `category.php?c=`.
  The `.htaccess` does this for one route; it should be general.
- **Add CSRF tokens** to the forms that change state.
- **Support cart quantities.** The schema has no quantity column, so every cart line is one
  item.

## Licence

Released under the MIT Licence. See [LICENSE](LICENSE).
