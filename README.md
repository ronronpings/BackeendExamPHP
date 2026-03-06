# Event Booking System API (Laravel)

Backend exam project implementing:
- Authentication via Sanctum
- Role-based access (`admin`, `organizer`, `customer`)
- Event and Ticket management
- Booking and mock Payment processing
- Double-booking prevention middleware

## Setup
1. Install dependencies
```bash
composer install
```
2. Prepare environment
```bash
copy .env.example .env
php artisan key:generate
```
3. Configure database in `.env`
4. Run migrations and seeders
```bash
php artisan migrate:fresh --seed
```
5. Start app
```bash
php artisan serve
```

## Seeded Data
- 2 admins
- 3 organizers
- 10 customers
- 5 events
- 15 tickets
- 20 bookings

Default seeded password for organizer/customer:
- `password123`

Admin account examples:
- `admin1@example.com`
- `admin2@example.com`

## API Base URL
`http://127.0.0.1:8000/api/v1`

## Main Endpoints

### Auth
- `POST /register`
- `POST /login`
- `GET /me`
- `POST /logout`

### Events (public read, protected write)
- `GET /events`
- `GET /events/{event}`
- `POST /events` (`admin, organizer`)
- `PUT /events/{event}` (`admin, organizer`)
- `DELETE /events/{event}` (`admin, organizer`)

### Tickets
- `POST /events/{event}/tickets` (`admin, organizer`)
- `PUT /tickets/{ticket}` (`admin, organizer`)
- `DELETE /tickets/{ticket}` (`admin, organizer`)

### Bookings
- `POST /tickets/{ticket}/bookings` (`customer`)
- `GET /bookings` (`customer`)
- `PUT /bookings/{booking}/cancel` (`customer`)

### Payments
- `POST /bookings/{booking}/payment` (`customer`)
- `GET /payments/{payment}` (authenticated, access-controlled)

## Postman Files
Import these files:
- `submission/EventBookingSystem.postman_collection.json`
- `submission/EventBookingSystem.postman_environment.json`

Recommended order in Postman:
1. Login Admin
2. Create Event
3. Create Ticket
4. Login Customer
5. Create Booking
6. Process Payment
7. Get Payment by ID

