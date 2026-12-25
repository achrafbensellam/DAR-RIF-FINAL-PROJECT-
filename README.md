# DarRif

**Holiday rentals in Al Hoceima, Morocco.** DarRif helps visitors compare homes by neighborhood, amenities and price in Moroccan dirhams (MAD) before they travel. Guests send a booking request, the owner confirms or declines it, and both can follow the reservation in their dashboards.

[Install](#installation) · [Run locally](#run-locally) · [Try a booking](#try-a-booking) · [Features](#features) · [Pricing](#pricing-and-payments) · [Tests](#tests) · [Troubleshooting](#troubleshooting)

![DarRif homepage showing a coastal rental and search fields for neighborhood, dates and guests](docs/images/homepage.jpg)

## Installation

### Requirements

| Tool | What you need |
| --- | --- |
| PHP | **8.4.1 or newer in the 8.x series** for the locked dependencies, including development tools. PHP 8.5 is a good choice. |
| PHP extensions | Enable PDO SQLite, Fileinfo, Mbstring, OpenSSL, DOM and XML. Use PHP ZIP, 7-Zip or unzip so Composer can extract packages. |
| Composer | 2.x |
| Node.js and npm | Node.js 22.12+ or 24.x with npm. Vite also accepts Node.js 20.19+ in the 20.x series. |
| Git | Required to clone the repository. |

The default configuration uses a local SQLite file for application data, sessions, cache and queues. You can run the app without a separate database server.

### 1. Clone the project

```sh
git clone https://github.com/achrafbensellam/DAR-RIF-FINAL-PROJECT-.git DarRif
cd DarRif
```

### 2. Install dependencies and prepare the environment

Run these commands from the project root. If Windows PowerShell blocks `npm.ps1`, use `npm.cmd` in place of `npm`.

```sh
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
composer install
composer check-platform-reqs
npm ci
php artisan key:generate
```

Use `key:generate` only for a new installation. Keep an existing application's key unchanged. The example environment already sets `DB_CONNECTION=sqlite` and `APP_URL=http://localhost:8000`. You can set `APP_NAME=DarRif` in `.env` to customize the application name.

### 3. Create the tables and load demo data

```sh
php artisan migrate --seed
php artisan storage:link
npm run build
```

The [seeder](database/seeders/DatabaseSeeder.php) creates an administrator, 5 owners, 11 clients, 6 neighborhoods, 12 amenities and 30 homes, along with photos, blocked dates, bookings, favorites and reviews.

Run the seeder **once on a new local database**. Running it again can cause duplicate records. To start empty or apply new migrations to an existing installation, use `php artisan migrate` without `--seed`.

## Run locally

After building the frontend, start Laravel in one terminal.

```sh
php artisan serve --host=127.0.0.1 --port=8000
```

Open **[http://localhost:8000](http://localhost:8000)**. Keep the terminal open and use Ctrl+C to stop the server.

For development, use separate terminals in the project root as needed.

| Command | When to run it |
| --- | --- |
| `npm run dev` | Start Vite while editing JavaScript, CSS or Blade views. Keep browsing the Laravel URL on port 8000. |
| `php artisan schedule:work` | Run the booking clock every minute, including when nobody is browsing the site. |
| `npm run build` | Rebuild the static frontend after edits if you prefer to run without Vite. |

## Try a booking

Use the seeded accounts on a **private local installation only**. The [user factory](database/factories/UserFactory.php) assigns the demo password `password`. A self-registered account uses the password you chose.

| Role | Sign-in email | Dashboard |
| --- | --- | --- |
| Client | Generated during seeding | [Client dashboard](http://localhost:8000/client/dashboard) |
| Owner | Generated during seeding | [Owner dashboard](http://localhost:8000/owner/dashboard) |
| Administrator | `admin@darrif.test` | [Admin dashboard](http://localhost:8000/admin/dashboard) |

Find a client and the owner of a specific home in your freshly seeded database.

```sh
php artisan tinker
```

Paste these lines into Tinker one at a time. The first result is the client email. The final list gives the home ID, title, owner email, minimum nights and guest limit.

```php
App\Models\User::where('role', 'client')->value('email');
$home = App\Models\House::where('is_published', true)->where('is_approved', true)->firstOrFail();
[$home->id, $home->title, $home->user->email, $home->min_nights, $home->max_guests];
exit
```

1. **Client**. [Sign in](http://localhost:8000/login) in a regular browser window. Open `/houses/{id}` with the ID from Tinker, or find the home in [Rentals](http://localhost:8000/rentals).
2. **Request**. Choose available dates starting tomorrow or later, respect the minimum stay and guest limit, and review the total. Select **Request to book**. The request appears as **Pending** in [My trips](http://localhost:8000/trips).
3. **Owner**. In a private window, sign in with that home's owner email. Open [Manage bookings](http://localhost:8000/owner/bookings), select the pending request and choose **Confirm booking**. Confirm the decision in the dialog.
4. **Client**. Refresh **My trips** and check the **Confirmed** status, dates and total. Deposit receipt is a separate step.

To try owner onboarding, register a new **Owner** account, sign in and upload a sample proof of ownership. Use the admin dashboard's **Owner approvals** section to review it. Only use fictional documents for demos.

## Features

### Public website

- Browse the homepage gallery, booking guide, featured homes, neighborhood cards, guest reviews and FAQ. Use the footer links to revisit sections.
- Filter neighborhoods within one kilometer of the beach. Search rentals by area, dates and guest count, refine by price and amenities, and sort by price or newest listing.
- Preview a home or open its full gallery, capacity, amenities, host details, reviews and live price breakdown.
- Estimate gross monthly rental income by changing the nightly rate and number of booked nights.

### Client dashboard

- Save and remove [favorite homes](http://localhost:8000/favorites), follow booking alerts and revisit upcoming and past trips.
- Request available dates, add a message for the host and cancel eligible upcoming requests or stays after reviewing the terms.
- Rate and review a completed stay once after checkout.

### Owner dashboard

- Submit ownership documents privately, follow the review status and resubmit when requested.
- Create drafts or request publication. Manage listing descriptions, capacity, amenities, photos, minimum stays, cleaning fees and seasonal rates. Owner edits require another review before publication.
- Block and reopen dates in the [availability calendar](http://localhost:8000/owner/blocked-dates). Review booking requests, confirm or decline them, and record deposit receipts.
- Read [guest reviews](http://localhost:8000/owner/reviews) and manage replies.

### Administration and accounts

- The **Overview** dashboard summarizes activity and pending approvals. **Users** shows account access and presence. Administrators can block or restore access.
- **Owner approvals** and **Houses** support document review and listing moderation. **Bookings** supports cancellation of eligible future stays with a reason. **Reviews** supports comment moderation.
- **Neighborhoods** and **Amenities** let administrators maintain the areas and features available to listings.
- Users can edit their profile and photo, change or reset their password, and request account deletion. Changing email requires the current password. Deletion requires explicit confirmation and is restricted for administrators and accounts with linked records.

## Pricing and payments

DarRif calculates quotes in MAD. Search results show the nightly rate. Open the listing and choose dates for a total that accounts for cleaning and any discounts. **Payments and refunds happen outside the app.** The owner records receipt of the deposit manually. The current version does not charge a platform commission.

| Rule | How it works |
| --- | --- |
| Nightly rate | July and August use the summer rate when set. Other nights use the standard rate. |
| Longer stays | Stays of at least 7 nights receive a 10% discount on the nightly subtotal. For 28 or more nights with a monthly rate, DarRif prorates that rate over 30 days instead of applying the weekly discount. |
| Total and deposit | The cleaning fee is added once. The 30% deposit is part of the total. |
| Availability | Confirmed stays, active pending requests and owner-blocked dates prevent overlapping bookings. |
| Deadlines | Unanswered requests expire after 48 hours. The booking clock marks confirmed stays complete after the checkout date in Casablanca time. |
| Client cancellation | A recorded deposit is refundable when the client cancels at least 14 days before arrival. Later cancellations forfeit it. The host handles any repayment. |

At 349 MAD per night, three nights cost 1,047 MAD. A 122 MAD cleaning fee brings the total to **1,169 MAD**, including a **350.70 MAD** deposit.

## Tests

```sh
php artisan test
php artisan test tests/Feature/Auth/RegistrationTest.php tests/Feature/ProfileTest.php
```

The first command runs the Pest suite. The second targets registration and profile behavior. [PHPUnit configuration](phpunit.xml) selects an in-memory SQLite database for testing.

## Project structure

The backend uses Laravel 13 and Eloquent. Blade renders the pages, with Tailwind CSS, Alpine.js, Motion and Chart.js bundled through Vite.

| Path | Purpose |
| --- | --- |
| [routes/web.php](routes/web.php) | Loads public, account, booking and role-specific routes. |
| [app/Http/Controllers](app/Http/Controllers) | Handles search, profiles, booking decisions and moderation. |
| [app/Models/StayPrice.php](app/Models/StayPrice.php) | Calculates stay prices, discounts and deposits in integer centimes. |
| [app/Services/BookingClock.php](app/Services/BookingClock.php) | Updates expired requests and completed stays on the [booking schedule](routes/booking-schedule.php). |
| [resources/views](resources/views) | Blade layouts, reusable components and dashboards. |
| [resources/js](resources/js) | Search filters, galleries, forms, booking alerts and dashboard interactions. |
| [database](database) | Migrations, factories and demo seeders. |

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Composer reports missing ZIP support | Run `php --ini` to locate the CLI configuration. Enable the ZIP extension or install 7-Zip/unzip. See the Windows example below. |
| SQLite reports “could not find driver” | Run `php -m` and check for `pdo_sqlite`. Enable it for the CLI PHP installation and restart the server. |
| Missing database tables | Confirm the database file exists and run `php artisan migrate`. The default session and cache drivers also need database tables. |
| Missing Vite manifest or styles | Run `npm ci` and `npm run build`, or keep `npm run dev` running. If Vite stopped unexpectedly, check for a stale `public/hot` file. |
| Uploaded images do not appear | Check the `public/storage` link with `php artisan storage:link`. Ownership documents belong in private storage and should stay there. |
| Reset email never arrives | The default `MAIL_MAILER=log` writes local reset messages to `storage/logs/laravel.log`. Keep reset links private. |
| Configuration changes seem ignored | Run `php artisan config:clear` and restart the local server. |

For Windows with XAMPP and Composer installed in their default locations, this PowerShell command enables ZIP for a single install when `php_zip.dll` is available.

```powershell
php -d extension=zip C:\ProgramData\ComposerSetup\bin\composer.phar install
```

Keep `.env`, the SQLite database, uploaded documents and logs out of Git. Do not expose a seeded development instance to the public.
