# TempahKu

**Online appointment booking for small businesses: customers pick a service and a free time slot, and the owner manages everything from a simple dashboard.**

*Tempah* means "book" in Malay. TempahKu is a demo of the kind of booking system a clinic, salon, barber or tuition centre in Malaysia can use to stop juggling bookings across WhatsApp chats and a paper diary. The demo is set up as **Klinik Sihat Demo**, a fictional family clinic in Putrajaya.

![Landing page with service list](docs/screenshots/01-landing.png)

| Choosing a date and time slot | Admin dashboard |
| --- | --- |
| ![Slot picker](docs/screenshots/02-slot-picker.png) | ![Admin dashboard](docs/screenshots/03-admin-dashboard.png) |

![Bookings list with filters and inline status updates](docs/screenshots/04-admin-bookings.png)

---

## Features

### For customers
- **Service menu** showing each service's duration and price in RM.
- **Real availability.** Time slots are worked out from opening hours, lunch or Friday-prayer breaks, holidays and existing bookings, and each slot is long enough for the chosen service.
- **Three-step booking**: service → date and time → details (name, phone, optional email and notes). Works well on a phone.
- **Instant confirmation** with a booking reference (e.g. `TK-7XK2QP`) and a **"Confirm via WhatsApp"** button that opens `wa.me` with a pre-filled message to the business.
- **Manage my booking**: look up a booking with its reference and phone number, then cancel it online up to a set cut-off before the appointment.
- Malaysian phone numbers are accepted in any format (`012-345 6789`, `+60 12 345 6789`, ...) and stored the same way.

### For the business owner (admin)
- **Dashboard** with today's schedule, upcoming and pending counts, this month's revenue from completed visits, and a 7-day load chart.
- **Bookings list** with search (name, phone, reference), filters (status, service, date range), pagination and one-click status changes: *pending, confirmed, completed, cancelled, no-show*.
- **Services CRUD.** A service that already has bookings is hidden from customers instead of deleted, so booking history stays intact.
- **Availability**: weekly opening hours with an optional break per day, plus blocked dates for public holidays or leave.
- **Email notifications**: the customer gets a booking receipt with a link to manage the booking, and admins get a new-booking alert. These go to the log by default and work with any SMTP provider.

### Under the hood
- **No double-booking.** Each booking takes an atomic lock for that day and re-checks the slot inside a database transaction, so two people submitting the same slot at the same moment cannot both get it.
- **Signed URLs** for the customer booking pages, so nobody can browse other people's bookings by guessing references.
- **Rate limiting** on booking, lookup and login.
- **Feature tests** for slot calculation, booking, double-booking, cancellation and admin access control.

## Tech stack

| | |
| --- | --- |
| Backend | PHP 8.3, Laravel 13 |
| Frontend | Blade templates, Tailwind CSS v4 (browser CDN build, so no Node/npm build step) |
| Database | SQLite by default, MySQL-ready (Docker Compose includes MySQL 8.4) |
| Auth | Laravel session auth with a custom login and `admin` middleware |
| Mail | Laravel Notifications (`log` mailer by default) |
| Tests | PHPUnit 12 feature and unit tests, Laravel Pint for code style, GitHub Actions CI |

## Architecture notes

```
app/
├── Services/SlotService.php        # Works out free slots for a service on a date
├── Services/BookingService.php     # Creates and cancels bookings (lock + transaction + notifications)
├── Enums/BookingStatus.php         # Status enum with labels, badge colours and "blocks a slot" rules
├── Support/PhoneNumber.php         # Malaysian phone normalisation and formatting
├── Http/Requests/                  # Form requests: all validation lives here
├── Http/Middleware/EnsureUserIsAdmin.php
├── Notifications/                  # BookingReceived (customer), NewBookingAlert (admin)
└── Models/                         # Service, Booking, BusinessHour, BlockedDate, User
config/tempahku.php                 # Business profile and booking rules (all overridable in .env)
```

- **Slot calculation** (`SlotService`) steps through the day's opening hours at a fixed interval (30 minutes by default). It keeps a start time only if the whole appointment, `[start, start + duration)`, fits before closing, misses the break, does not overlap any non-cancelled booking, and respects the minimum notice. The business is treated as **one resource** (one doctor or one chair), so a booking for any service blocks that time.
- **Controllers stay thin.** Validation sits in Form Requests and business rules sit in the two service classes, so the same rules apply to the web UI, the tests and any future API.
- **Money** is stored as integer sen (`price_cents`), and each booking keeps a copy of the price at the time it was made, so later price changes do not rewrite history.
- **Booking rules can be configured** from `.env`: `BOOKING_SLOT_INTERVAL`, `BOOKING_MIN_NOTICE`, `BOOKING_MAX_DAYS_AHEAD`, `BOOKING_CANCEL_CUTOFF_HOURS`. So can the business profile: `BUSINESS_NAME`, `BUSINESS_WHATSAPP`, and so on. You can rebrand it for a salon without touching code.

## Getting started

Requirements: PHP 8.3+ (with `pdo_sqlite`), Composer. Node.js is **not** needed.

```bash
git clone https://github.com/syazwanisaifuddin/tempahku.git
cd tempahku

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Open <http://localhost:8000> for the customer booking site.

The seeder creates 6 clinic services, Malaysian-style opening hours (with a longer Friday break), upcoming public holidays, and about 140 sample bookings from two weeks ago to ten days ahead, so the dashboard has data to show.

To reset the demo data at any time:

```bash
php artisan migrate:fresh --seed
```

### Demo login

| URL | Email | Password |
| --- | --- | --- |
| <http://localhost:8000/login> | `admin@example.com` | `password` |

### Using MySQL instead of SQLite

Set these values in `.env`, then run `php artisan migrate --seed`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tempahku
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### Optional: Docker

```bash
docker compose up --build
```

This starts the app on <http://localhost:8000> with a MySQL 8.4 container. It runs the migrations and seeds the demo data on first boot. The image uses `artisan serve` to keep the demo simple. For production, use PHP-FPM behind Nginx or Caddy.

### Emails

With the default `MAIL_MAILER=log`, booking emails are written to `storage/logs/laravel.log`. To send real emails, set the `MAIL_*` SMTP values in `.env` (Mailtrap, Gmail SMTP, Amazon SES, etc.).

## Running tests

```bash
php artisan test
```

```
Tests:    44 passed (144 assertions)
```

The tests cover:
- **Slot calculation**: opening hours, breaks, service duration at closing time, overlap with existing bookings, cancelled bookings freeing a slot, closed days, holidays, the booking window and minimum notice.
- **Booking**: a successful booking with notifications, the confirmation page and WhatsApp link, signed-URL protection, **double-booking prevention** (same slot, and overlap from a longer service), and input validation.
- **Cancellation**: lookup by reference and phone, cancelling online (the slot becomes free again), the cut-off window, and completed bookings.
- **Admin access**: guests are redirected to login, non-admins get 403, admins can open every page, plus login/logout, status changes, filters, services CRUD, and opening hours and holidays.

To check code style:

```bash
vendor/bin/pint --test
```

## Possible next steps

- Multiple staff or rooms (each with their own calendar)
- Online payment / deposit (e.g. ToyyibPay, Billplz, Stripe FPX)
- WhatsApp Business API or SMS reminders the day before
- Bahasa Melayu translation (`lang/ms`)

## License

[MIT](LICENSE) © 2026 Nurul Syazwani Saifuddin
