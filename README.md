# Event Ticketing

A Laravel app where customers browse events, book tickets and pay with Stripe Checkout (test mode). Admins manage events and ticket types, see orders and issue refunds.

**Stack:** Laravel 13 · PHP 8.3+ · MySQL · Blade (Breeze) · Stripe PHP SDK (no Cashier)

## Setup

You need PHP, Composer, Node, MySQL and the [Stripe CLI](https://docs.stripe.com/stripe-cli).

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
# Create a MySQL database called event_ticketing, then fill in DB_* and STRIPE_KEY / STRIPE_SECRET in .env
php artisan migrate --seed
stripe login
stripe listen --print-secret   # copy the whsec_... into STRIPE_WEBHOOK_SECRET in .env
```

In `.env`, also uncomment `PHP_CLI_SERVER_WORKERS=4`. `php artisan serve` handles one request at a time by default, so a checkout, a Stripe redirect and a webhook arriving together would queue behind each other. (Needs the `pcntl` and `posix` PHP extensions; without them it falls back to one worker.)

Then run these 4, each in its own terminal, and keep them all running while you test:

```bash
php artisan serve          # the app → http://127.0.0.1:8000
stripe listen --events checkout.session.completed,checkout.session.expired --forward-to 127.0.0.1:8000/stripe/webhook
php artisan queue:work     # sends confirmation emails
php artisan schedule:work  # expires unpaid orders every minute
```

Without `stripe listen`, payments still succeed on Stripe but the orders stay pending, because the webhook never reaches the app.

Emails are written to `storage/logs/laravel.log` (`MAIL_MAILER=log`).

**Testing with two customers at once:** use a normal window for one and a private/incognito window for the other, so the logins don't share a cookie.

## Test logins

All passwords are `password`.

| Role     | Email                 |
| -------- | --------------------- |
| Admin    | admin@example.com     |
| Customer | customer1@example.com |
| Customer | customer2@example.com |

**Test card:** `4242 4242 4242 4242`, any future expiry date, any CVC.

## Try it

1. Log in as a customer, open an event, choose quantities and click **Book tickets**.
2. Pay on Stripe's page. You return to the order page, and once the webhook arrives the order shows **Paid** with one ticket code per seat.
3. Log in as admin → **Admin → Orders & refunds** → **Refund**.
4. Book again but don't pay: after 15 minutes the order becomes **Expired** and the seats are back on sale.

## Tests

```bash
php artisan test
```

## Database diagram

`events` → `ticket_types` → `order_items` ← `orders` → `tickets`, plus `users` and `webhook_events`.

## Decisions

### Money

All amounts are stored as whole numbers in **paise** (₹1,500 = `150000`), which is also what Stripe uses. No floating-point rounding errors.

### No overselling

- Checkout runs in a database transaction and locks the chosen ticket type rows with `lockForUpdate()`, always in id order so two checkouts can't deadlock.
- While the rows are locked it re-counts stock, checks the per-order limit and calculates the total **from database prices only**. Any price sent by the browser is ignored.
- Stock is never stored as a counter. Available = total − (seats in **paid** orders + seats in **pending orders whose hold hasn't expired**). Releasing seats is just a status change, so the count can't drift.
- Checkout is rate limited to 5 attempts per minute per user.

### The 15-minute hold, and closing the page mid-payment

- Booking creates a **pending** order that holds the seats for 15 minutes. The Stripe session is created only after the transaction commits, so locks are never held during a network call.
- If the customer closes the Stripe page, the hold stays. If they still pay, the webhook marks the order paid, even if their browser never comes back. The return to `success_url` is never treated as proof of payment.
- If they don't pay, `orders:expire` (every minute) marks the order expired and expires the Stripe session, so a late payment is impossible. Stripe sessions must last at least 30 minutes, so Stripe alone can't enforce a 15-minute hold. `checkout.session.expired` is handled as a backup.
- A declined card doesn't release the hold: Stripe Checkout lets the customer retry in the same session.
- If creating the Stripe session fails, the order is expired straight away so the seats come back immediately.

### Webhooks

- The Stripe signature is verified on the raw body first. Anything unsigned or wrongly signed gets a `400`.
- Each event id is saved in `webhook_events` (unique), **in the same transaction** as the order changes. A repeated event is ignored, and if handling fails, the event row rolls back too so Stripe's retry is processed.
- The order row is locked and must still be unpaid, so two different events can't both issue tickets.
- The paid amount and currency must match the order exactly, or the order is not marked paid.
- On success: order → paid, one ticket per seat with a unique code, and a queued confirmation email dispatched **after commit**.

### Late payments (paid after the hold ran out)

The webhook locks the ticket types and re-checks stock. If the seats are still free, the payment is honoured (paid + tickets). If they've been sold to someone else, the payment is **refunded immediately** and the order is marked refunded.

### Refunds

Admins can refund a paid order in full. The order row is locked and its status re-checked inside a transaction, so a double click or two admins refund only once. A Stripe idempotency key (`refund-order-{id}`) is a second guard. Refunded orders stop counting as reserved, so the seats go back on sale.

### Access

- Customers only see their own orders (`OrderPolicy`, `403` otherwise). Admin pages need the `admin` role (`EnsureUserIsAdmin` middleware).
- Only **published** events are visible to customers. Drafts and cancelled events return `404`.

### Known limitation

Orders are payment records, so `orders.user_id` doesn't cascade on delete. Breeze's "Delete account" therefore fails for a customer who has orders. In a real app I'd anonymise the user instead of deleting them.
