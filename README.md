# CCS Solutions — Developer Handover

**For Jinuka and Rasidu: Please read this README before modifying the dashboard or website.**

This repository is the development source snapshot of the CCS Solutions workshop management system from the `.lk` production deployment. It contains the Laravel dashboard, public website, supporting frontend assets and a reference export of the SQLite database schema.

- Repository: https://github.com/kanilkanchana/ccs-dashboard
- Production website: https://ccssolutions.lk
- Production dashboard: https://admin.ccssolutions.lk/ccs
- Main branch: `main`
- Source snapshot: 29 November 2026

The repository is for development and review, not a live hosting backup. Work locally, use a separate branch, and submit a pull request. Do not make changes directly on the production server.

> **Scope:** This handover describes the known project workflow and the files identified in the source export. It is an orientation guide, not a line-by-line audit. Confirm actual route mappings, database relationships, configuration values and runtime behavior in the cloned source before changing them.

## 1. Technology and architecture

| Layer | Technology / purpose |
| --- | --- |
| Backend | Laravel 13, PHP 8.4 |
| Dashboard UI | Blade templates, HTML, CSS, JavaScript; additional TypeScript/frontend build assets |
| Public website | HTML, CSS, JavaScript, images, videos and Laravel-connected features |
| Database | SQLite, accessed through Laravel |
| Dependencies | Composer; frontend tooling where project manifests are available |
| PDF documents | Separate `ccs-care-pdf` component |
| Notifications | Gmail OAuth and YCloud WhatsApp API integration |
| Production hosting | Hostinger, Linux, separate website and admin entry points |

Typical request flow:

```text
Staff dashboard / customer website
            |
       HTTP request
            |
      Laravel routes
            |
  Authentication / role / validation checks
            |
        Controller
            |
      Business services
            |
 Laravel database connection (SQLite)
            |
   Blade view / API response / document
```

Not every endpoint uses every layer. Start at the actual route and follow its controller, service calls and database queries. The repository is not a static dashboard design: the pages are connected to real workshop operations.

## 2. Repository structure

```text
ccs-dashboard/
├── README.md
├── .gitignore
├── ccs-admin-app/                 # Main Laravel application
│   ├── app/
│   │   ├── Console/Commands/       # CLI tasks
│   │   ├── Http/
│   │   │   ├── Controllers/       # Request handling
│   │   │   ├── Middleware/        # Access and application guards
│   │   │   └── Requests/          # Request validation classes
│   │   ├── Models/                # Laravel models
│   │   ├── Providers/             # Service registration / boot
│   │   └── Services/              # Business logic
│   ├── bootstrap/
│   ├── config/                   # Database, auth and integrations
│   ├── database/
│   │   ├── migrations/            # Database structure changes
│   │   ├── seeders/               # Seed data and setup
│   │   └── data/                  # Catalogue data
│   ├── lang/                     # Translation files
│   ├── resources/
│   │   ├── views/
│   │   │   ├── ccs/               # Workshop dashboard pages
│   │   │   ├── auth/              # Authentication pages
│   │   │   ├── customer/          # Customer portal
│   │   │   └── developer/         # Restricted developer tools
│   │   └── js/                   # Frontend source and route helpers
│   ├── routes/                   # Laravel route definitions
│   ├── public/                   # Laravel public assets
│   │   └── ccs-ui/                # Dashboard CSS and JS
│   ├── tests/
│   ├── ccs-care-pdf/              # PDF component
│   ├── composer.json
│   ├── composer.lock
│   ├── artisan
│   └── .env.example
├── public_html/                  # Public website deployment copy
│   ├── admin/                     # Deployed admin entry/assets
│   ├── assets/                    # Website assets
│   ├── public/                    # Additional deployed assets/copies
│   ├── index.html                 # Website homepage
│   ├── models.html
│   ├── offers.html
│   ├── videos.html
│   ├── contact.html
│   ├── login.html
│   ├── portal.html
│   ├── warranty.html
│   └── style.css / app.js         # Website styling and behavior
└── docs/
    └── database-schema.sql        # Schema only; no live DB records
```

Runtime directories such as `storage/` may need to be recreated locally.

### Which copy should be edited?

Use `ccs-admin-app/app/`, `ccs-admin-app/resources/`, `ccs-admin-app/routes/` and `ccs-admin-app/config/` as the starting point for Laravel development. Use `ccs-admin-app/public/ccs-ui/` for dashboard assets and `public_html/` for the deployed website source.

The export also includes older update packages, versioned CSS/JS, duplicate controllers and Blade files at the application root, `CCS-Website-Content-v97/`, `live-dashboard-update/` and installer scripts. These are historical or deployment-related copies; do not assume they are active. Check the route, view includes and loaded assets first. Do not run old installer, backup, restore or purge scripts. Some may target more than one domain.

`public_html/admin/` and `public_html/public/` are deployment copies. Changing a copied asset alone may not update the canonical source. Record any mirror synchronization required by a change rather than blindly editing all copies.

## 3. Dashboard module and file reference

All paths in the table below are relative to `ccs-admin-app/`. These are starting points, not exhaustive lists of every dependency.

| Module | Relevant files |
| --- | --- |
| Main dashboard / overview | `resources/views/ccs/dashboard.blade.php`, `app/Services/CcsV2Overview.php`, `app/Http/Controllers/CcsAdminController.php` |
| Shared layout and navigation | `resources/views/ccs/layout.blade.php`, `resources/views/ccs/partials/sidebar.blade.php`, `public/ccs-ui/` |
| Customers | `resources/views/ccs/customers.blade.php`, `resources/views/ccs/customer-show.blade.php`, `app/Services/CcsDirectoryQueries.php`, `app/Services/CcsCustomerCode.php` |
| Vehicles | `resources/views/ccs/vehicles.blade.php`, `app/Http/Controllers/CcsVehicleSearchController.php`, `app/Http/Controllers/CcsDirectoryController.php` |
| Job cards | `resources/views/ccs/jobs.blade.php`, `app/Http/Controllers/CcsAdminController.php`, `app/Services/CcsJobBillingGate.php`, `app/Services/CcsJobCardPaper.php` |
| Battery job cards | `resources/views/ccs/battery-job-card.blade.php`, `app/Http/Controllers/CcsBatteryController.php` |
| POS / checkout | `resources/views/ccs/pos.blade.php`, `app/Http/Controllers/CcsBillingController.php`, `app/Services/CcsRegisteredPos.php`, `app/Services/CcsPosCheckoutR20.php` |
| Invoice / payment | `resources/views/ccs/invoice.blade.php`, `app/Services/CcsInvoiceInput.php`, `app/Services/CcsPaymentService.php`, `app/Services/CcsPaymentDisplayR22.php`, `app/Services/CcsPaymentReversal.php` |
| Credit ledger | `resources/views/ccs/credit-ledger-management.blade.php`, `app/Http/Controllers/CcsPaymentOverviewController.php` |
| Stock and parts | `resources/views/ccs/stock.blade.php`, `app/Http/Controllers/CcsStockController.php`, `app/Services/CcsStockService.php`, `app/Services/CcsPartRequirements.php` |
| Warranty and claims | `resources/views/ccs/warranties.blade.php`, `resources/views/ccs/claims.blade.php`, `app/Http/Controllers/CcsWarrantyController.php`, `app/Http/Controllers/CcsClaimController.php`, `app/Services/CcsStockWarrantyService.php` |
| Staff / settings | `resources/views/ccs/settings.blade.php`, `app/Http/Controllers/CcsSettingsController.php`, `app/Http/Controllers/CcsTechnicianController.php`, `app/Services/CcsEmployeeNames.php` |
| Website CMS | `resources/views/ccs/website-content.blade.php`, `app/Http/Controllers/CcsWebsiteContentController.php`, `app/Services/CcsWebsiteContent.php` |
| Website requests | `resources/views/ccs/website-inbox.blade.php`, `app/Http/Controllers/CcsWebsiteInboxController.php`, `app/Services/CcsWebsiteIntake.php` |
| Notifications / checkout delivery | `app/Services/CcsNotificationAutomation.php`, `app/Services/CcsGmailDelivery.php`, `app/Services/CcsYCloud.php`, `app/Http/Controllers/CcsInvoiceDeliveryR21Controller.php` |
| Backup, audit and developer tools | `resources/views/ccs/audit.blade.php`, `resources/views/ccs/backups.blade.php`, `resources/views/developer/`, `app/Services/CcsSqliteBackup.php` |

Before changing any screen, locate the current Blade view and its included partials, identify the CSS/JS files actually loaded, and inspect the corresponding route and backend validation.

## 4. Main workshop business logic

### Customer → vehicle → job card → POS → invoice

```text
Register or find customer
          ↓
Select the customer's exact vehicle
          ↓
Create repair job / job card
          ↓
Assign an active technician and update job status
          ↓
Job Ready (or eligible Completed job, not yet billed)
          ↓
Select the job in POS
          ↓
Create or reopen its invoice draft
          ↓
Finalize invoice and record payment / outstanding balance
          ↓
Complete the linked job for billing
          ↓
Issue applicable warranties and customer notifications
```

This is the intended workflow established for the latest dashboard updates. Preserve these rules:

- POS requires a registered customer, the correct vehicle and an eligible unbilled job. Do not reintroduce unrestricted direct sales.
- An existing draft should be reopened rather than creating duplicate invoices.
- Finalized invoices, including credit sales, must not reappear as unbilled jobs.
- Completing an invoice must affect the linked job, not another vehicle or another customer's job.
- Manual job status options are Received, New Enquiry, Testing, Ready, Delivered and Closed. Internal Completed status may still be used by billing.
- The technician picker should use active, non-archived technician records. Historical assignments must remain readable.

Relevant code: `CcsJobBillingGate.php`, `CcsRegisteredPos.php`, `CcsBillingController.php`, `CcsPosCheckoutR20.php`, `CcsEmployeeNames.php` and the corresponding views/routes.

### Payments and credit

The invoice total, amount tendered, amount applied, change and outstanding balance are separate values.

| Example | Invoice total | Tendered | Applied | Change | Outstanding |
| --- | ---: | ---: | ---: | ---: | ---: |
| Full payment with change | 2,000 | 5,000 | 2,000 | 3,000 | 0 |
| Partial payment | 2,000 | 1,000 | 1,000 | 0 | 1,000 |

Amounts are in LKR. These examples illustrate a simple invoice without prior payments or adjustments. Use the current payment service for actual calculations; do not calculate balances only in JavaScript. Preserve payment history, credit accounting, reversals and server-side validation.

### Inventory, warranty and claims

Stock management covers parts, purchases, serial/barcode information and stock-related warranties. Review `CcsStockService.php`, `CcsStockWarrantyService.php`, `CcsPartRequirements.php`, `CcsWarrantyController.php` and the migrations before altering stock movements or warranty eligibility.

Warranty issuance, expiry dates, claims and reminders are linked to workshop records. Do not reset warranty dates, duplicate warranty records or overwrite existing serial information during UI changes.

### Staff and permissions

The intended role design is:

| Role | Intended access |
| --- | --- |
| Owner | Full management, including security and integration settings |
| Manager | Operational functions, overview/charts and website content; restricted sensitive management settings |
| Cashier | Job cards, POS, credit/sales, vehicles, stock, warranties, customers and website requests |
| Technician | Staff/personnel record for job assignment, not a general dashboard login |

Check `app/Http/Middleware/CcsStaffGuard.php`, `app/Services/CcsCashierRules.php`, `app/Services/CcsHumanRules.php`, `app/Http/Controllers/CcsSettingsController.php` and route middleware. A hidden menu item is not sufficient access control. Keep backend permissions, audit logs and last-owner/self-account protections intact. Developer-only maintenance functions must remain restricted.

## 5. Routes and backend navigation

Start with `routes/web.php` and `bootstrap/app.php`. Inspect included route files and use Laravel's route list to find the actual endpoint:

| Route file | Area |
| --- | --- |
| `routes/auth.php` | Authentication |
| `routes/ccs_admin.php` | Core workshop dashboard |
| `routes/ccs_billing.php` | POS, invoices and payments |
| `routes/ccs_warranty.php` | Warranty and claims |
| `routes/ccs_customer_portal.php` | Customer portal |
| `routes/ccs_website.php` | Website integration |
| `routes/ccs_website_content.php` | CMS content |
| `routes/ccs_gmail.php` | Gmail integration |
| `routes/ccs_ycloud.php` | WhatsApp integration |
| `routes/ccs_notification_automation.php` | Notification automation |
| `routes/ccs_warranty_reminders.php` | Warranty reminders |
| `routes/ccs_developer.php` | Restricted developer tools |
| `routes/ccs_human_rules.php` | Business rule controls |
| `routes/console.php` | CLI entry points |

After safe local configuration:

```bash
php artisan route:list --path=ccs
```

Preserve route names, form actions, HTTP methods, CSRF protection and authorization. Verify both success and validation-error paths after changing forms, dialogs or JavaScript submission behavior.

## 6. Database connection and structure

Laravel uses SQLite for this deployment. The key files are:

- `config/database.php`: database connection configuration.
- `.env.example`: safe local configuration template.
- `database/migrations/`: table and column definitions.
- `database/seeders/`: seed data; inspect before running.
- `database/data/ccs-catalogue-v110.json`: catalogue data.
- `docs/database-schema.sql` (repository root): reference structure exported from production.

The following is a conceptual business relationship map, not a verified SQL foreign-key diagram:

```text
Customer ── Vehicle ── Repair job ── Invoice ── Payment
               |                         |
               |                    Invoice items
               |                         |
               └──────── Warranty / serial / claim
                                         |
                                   Stock / parts

Staff / technician ── Repair job
Website request ───── Workshop intake
Website content ───── Public website
Invoice / job / warranty ── Notification workflow
```

Exact columns, keys, indexes, constraints and table names must be checked in the SQL schema and migrations. Some application operations may use the query builder rather than separate Eloquent models.

The database file containing live customers, vehicle records, invoices, payment history and staff accounts is not intended to be included in this repository. Create an independent local SQLite database; never connect a development instance to the production database.

## 7. Website and dashboard integration

Start in `public_html/`:

| File / folder | Purpose |
| --- | --- |
| `index.html`, `style.css`, `app.js` | Main website and interactions |
| `models.html`, `vehicles-data.js`, `catalog.js` | Vehicle catalogue |
| `offers.html`, `videos.html`, `contact.html` | Public content and enquiries |
| `login.html`, `login.js`, `portal.html`, `portal-auth.js` | Customer login and portal UI |
| `warranty.html` | Warranty-facing page |
| `assets/` | Website images, videos and other assets |
| `public/website/` | Additional deployed website copy |
| `.htaccess` | Hosting rewrite / access configuration |

Relevant Laravel backend entry points include `CcsWebsitePublicController.php`, `CcsWebsiteContentController.php`, `CcsWebsiteInboxController.php`, `CcsWebsiteIntake.php`, `CcsWebsiteContent.php` and the website routes.

The intended integration flow is:

```text
Public website form / customer request
    → Laravel website endpoint
    → validation and database storage
    → dashboard Website Requests / Inbox
    → staff handling

Dashboard Website Content / CMS
    → Laravel content service
    → content storage / public endpoint
    → website renders updated content
```

Check the actual frontend fetch calls, endpoint URLs, authentication and cross-origin rules. Existing copies may refer to production URLs or earlier integrations. Configure local endpoints before using login, booking, contact, portal or other data-changing actions. Do not hard-code production credentials or bypass customer verification.

## 8. Email, WhatsApp and scheduled tasks

The integration code includes Gmail OAuth delivery, YCloud WhatsApp delivery, invoice sending, customer email verification and warranty reminders.

| Area | Files to review |
| --- | --- |
| Gmail | `app/Services/CcsGmailDelivery.php`, `app/Services/CcsNotificationGmail.php`, `config/ccs_gmail.php`, `routes/ccs_gmail.php` |
| WhatsApp | `app/Services/CcsYCloud.php`, `app/Http/Controllers/CcsYCloudController.php`, `routes/ccs_ycloud.php` |
| Automation | `app/Services/CcsNotificationAutomation.php`, `app/Services/CcsWarrantyExpiryReminders.php` |
| Checkout | `app/Services/CcsInvoiceContactR21.php`, `app/Http/Controllers/CcsInvoiceDeliveryR21Controller.php` |
| Customer verification | `app/Services/CcsCustomerEmailOtp.php`, `app/Http/Controllers/CustomerEmailOtpController.php` |
| PDF | `app/Services/CcsCarePdf.php`, `ccs-care-pdf/` |

The production automation commands include `ccs:notification-automation --send` and `ccs:warranty-reminders --send`. Do not run these sending commands or enable production cron jobs from a development copy.

At the handover, the YCloud Utility template approval and Authentication template permission issues were still unresolved. Do not assume that an API submission is a confirmed delivery. Keep customer consent, recipient validation and delivery-state handling intact.

The invoice delivery flow uses the customer's stored contact information and consent; customer portal OTP verification is a separate security flow. Do not remove portal verification as part of invoice UI changes.

## 9. Local development setup (Windows PowerShell)

### Requirements

Git, PHP 8.4 CLI, Composer 2, SQLite/PDO SQLite and other PHP extensions required by `composer.json`. Node.js/npm may be needed for frontend builds if the package manifests are available.

Clone the repository using your own authorized GitHub account:

```powershell
git clone https://github.com/kanilkanchana/ccs-dashboard.git
cd ccs-dashboard\ccs-admin-app

php -v
php -m
composer --version
```

Before running installation scripts, inspect `composer.json`, application providers, configuration files and any hard-coded production URLs or credentials. Ensure that startup cannot access production data or send real notifications. Do not run historical deployment installers.

Create local-only files:

```powershell
Copy-Item .env.example .env

New-Item -ItemType Directory -Force `
  storage\app\private,storage\app\public,storage\framework\cache\data,storage\framework\sessions,storage\framework\views,storage\logs,bootstrap\cache | Out-Null

if (!(Test-Path database\database.sqlite)) {
    New-Item -ItemType File database\database.sqlite | Out-Null
}

(Resolve-Path database\database.sqlite).Path
```

Run `Copy-Item` only for a new local setup; do not overwrite an existing working `.env`.

Edit the local `.env`. Set `DB_DATABASE` to the absolute path of the new local file (use forward slashes on Windows), for example:

```dotenv
APP_NAME="CCS Solutions"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_KEY=

DB_CONNECTION=sqlite
DB_DATABASE="C:/projects/ccs-dashboard/ccs-admin-app/database/database.sqlite"

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
MAIL_MAILER=log
FILESYSTEM_DISK=local
```

Do not populate real Gmail, WhatsApp, payment or other API credentials. Review custom notification settings and keep outbound integrations disabled; `MAIL_MAILER=log` does not by itself disable custom API-based sending.

After reviewing the application startup and confirming the configuration points only to local resources:

```powershell
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan route:list --path=ccs
php artisan serve --host=127.0.0.1 --port=8000
```

Inspect the route list for the dashboard login URL. The expected starting URL is `http://127.0.0.1:8000/ccs`, subject to local route configuration.

If fresh migrations fail or do not reproduce the production schema, compare them with `docs/database-schema.sql`. Do not blindly import the schema on top of a migrated database. Document missing migrations and agree on a local-only fix.

For an initial test account, inspect `database/seeders/DatabaseSeeder.php` and `app/Console/Commands/CreateCcsOwner.php`, then use the verified local setup procedure. Never reuse production accounts or run destructive reset commands. Use synthetic test data only; review existing test fixtures first.

If frontend build files are needed, check whether `package.json` and a compatible lockfile are present. Use the scripts declared there, rather than assuming a build command works. Prebuilt assets and the PDF component have separate deployment requirements.

To preview static website pages, from the repository root:

```powershell
php -S 127.0.0.1:8080 -t public_html
```

Open `http://127.0.0.1:8080`. Use this only for local preview after reviewing endpoint settings. PHP's built-in server does not implement Apache `.htaccess` rules, so full website-to-dashboard integration may require a local virtual host or a development proxy. A clean clone and complete local startup have not yet been tested as part of this handover.

## 10. How to modify the dashboard safely

Example: redesign the POS screen.

1. Create a feature branch.
2. Inspect `resources/views/ccs/pos.blade.php` and its partials.
3. Identify the styles/scripts that the page actually loads from `public/ccs-ui/`.
4. Preserve fields, IDs used by scripts, form method/action, CSRF and validation behavior.
5. Follow `routes/ccs_billing.php` to the actual backend handler.
6. If the feature changes business logic, update the relevant service/controller and add regression tests.
7. Test on a local database with synthetic customers, vehicles and jobs, including draft reopening and partial payment.
8. Document any required asset mirror changes or migration in the pull request.

For layout-only tasks, avoid changing business calculations, access rules, database tables or notification behavior.

## 11. GitHub collaboration workflow

Each developer should use their own GitHub account and repository access. Keep the repository private.

```bash
git switch main
git pull --ff-only origin main
git switch -c feature/dashboard-ui
```

Use meaningful branch names, such as `feature/jinuka-dashboard-ui` or `feature/rasidu-workshop-ui`. Review changes before committing:

```bash
git status
git diff
git add path/to/changed-file
git commit -m "Improve dashboard UI"
git push -u origin feature/dashboard-ui
```

Replace the example branch and file path with your own. Open a pull request against `main`. Include screenshots, files changed, test results, any database changes and deployment notes. Obtain review before merging. Merging a pull request is not authorization to deploy to `.lk`.

## 12. Regression checklist before a pull request

- [ ] Staff login, logout and role restrictions still work.
- [ ] Customer/vehicle selection stays linked to the correct record.
- [ ] Job cards can be created and assigned to active technicians.
- [ ] Only eligible, unbilled jobs appear in POS.
- [ ] Drafts reopen without duplicate invoices.
- [ ] Full, excess and partial cash payments calculate correctly.
- [ ] Finalizing an invoice updates only the associated job.
- [ ] Stock and warranty/claim behavior remain correct.
- [ ] Website forms and CMS work with local endpoints.
- [ ] Invoice preview, PDF and email/WhatsApp interfaces work without real sending.
- [ ] Desktop/mobile layouts, navigation and dialogs work.
- [ ] Unauthorized direct URL/POST access is rejected.
- [ ] No live credentials, records, backups or private uploads are staged.

Where practical, add automated tests. The export includes tests under `tests/Website/`, `tests/WhatsApp/` and `tests/CustomerCare/`; inspect their configuration before running them. Verify that tests cannot use production resources.

## 13. Security and deployment rules

The repository is a shared development codebase. The complete private hosting backup is kept separately and is not a GitHub artifact.

Never commit actual `.env` files, production SQLite databases, customer records, invoices, private uploads, API keys, OAuth tokens, access tokens or backup archives. The initial source export used filename exclusions and a limited secret scan, not a comprehensive security audit. Review legacy files, fixtures, installer scripts and hard-coded configuration before wider sharing. If a secret is discovered, report it immediately and rotate it through the authorized owner.

Do not run destructive database or developer maintenance actions on production. Do not change `.lk` hosting, DNS, cron, security settings, or deployment folders without approval. The `.store` environment is outside this handover.

Before an authorized production deployment, prepare a reviewed release, obtain a fresh private backup, identify exact files/migrations to change, test the release and prepare a rollback plan. Keep production data and credentials intact.

---

**Jinuka and Rasidu:** Please first read the architecture, module map and business rules above, clone the repository, configure a local database and confirm the dashboard runs. Review the relevant routes and services before making any UI or backend changes. Keep your work in a separate branch and submit a pull request for review.
