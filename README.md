# Pulse — Uptime Monitoring Platform

Pulse is a full-stack uptime monitoring application for tracking the availability and response time of websites and web services. It performs scheduled health checks, records incidents and response history, sends notifications when status changes, and provides public status pages.

The project is built with Laravel and demonstrates a practical, production-oriented architecture using queues, events, listeners, policies, REST APIs, Livewire, and automated testing.

## Key Features

- Create, update, and delete HTTP monitors
- Configure custom monitoring intervals
- Perform scheduled uptime and response-time checks
- Record HTTP status codes, response times, and error messages
- Detect and track downtime incidents
- Automatically open incidents on failure and close them after recovery
- Send queued email notifications for `UP` and `DOWN` transitions
- Support generic and Slack-compatible webhook notifications
- Display public status pages for selected monitors
- Provide a REST API protected by Laravel Sanctum
- Restrict monitor access through Laravel policies
- Protect public URLs and webhook destinations with server-side URL validation
- Rate-limit authentication and API requests
- Paginate monitor checks and incidents

## Technology Stack

### Backend

- PHP 8.3+
- Laravel 13
- Laravel Eloquent ORM
- Laravel Sanctum authentication
- Laravel Queue and Scheduler
- Laravel Events and Notifications
- Laravel Policies and Form Requests
- SQLite for local development and testing

### Frontend

- Blade templates
- Livewire 4
- Volt 1
- Tailwind CSS 4
- Vite 8

### Testing and Quality

- Pest 4
- PHPUnit 12
- Mockery
- Laravel Pint
- SQLite in-memory test database

## Project Structure

The Laravel application is located in the `pulse/` directory:

```text
pulse/
├── app/
│   ├── Console/Commands/       # Scheduled monitor dispatch command
│   ├── Events/                 # Domain events such as status changes
│   ├── Http/                   # Controllers, requests, resources, and API code
│   ├── Jobs/                   # Queued monitor checks
│   ├── Listeners/              # Status-change and notification handlers
│   ├── Livewire/               # Interactive frontend components
│   ├── Models/                 # Eloquent models
│   ├── Notifications/          # Queued email notifications
│   ├── Policies/               # Authorization rules
│   └── Services/               # URL validation and notification logic
├── database/
│   ├── factories/              # Test data factories
│   ├── migrations/             # Database schema
│   └── seeders/                # Optional seed data
├── resources/views/            # Blade and Livewire views
├── routes/                     # Web, API, console, and scheduled routes
└── tests/                      # Pest/PHPUnit unit and feature tests
```

## How Monitoring Works

```mermaid
flowchart LR
    A[Laravel Scheduler] --> B[Dispatch due monitors]
    B --> C[Queue CheckMonitorJob]
    C --> D[Validate target URL]
    D --> E[Send HTTP health request]
    E --> F[Store check result]
    F --> G{Status changed?}
    G -->|No| H[Continue monitoring]
    G -->|Yes| I[Dispatch status event]
    I --> J[Open or close incident]
    I --> K[Send webhooks]
    I --> L[Queue email notification]
```

1. Laravel runs the `pulse:dispatch-checks` command every minute.
2. The command finds active monitors whose next check is due.
3. Each due monitor creates a `CheckMonitorJob` in the queue.
4. The queue worker validates the URL and makes an HTTP request.
5. The resulting status, status code, response time, and error are stored in the database.
6. The monitor's latest status and check time are updated.
7. If the status changes, Laravel dispatches a `MonitorStatusChanged` event.
8. Listeners open or close incidents and queue notifications.

Only status transitions generate status-change notifications. Repeated failures or repeated successful checks do not create duplicate notifications.

## Core Domain Models

- **User** — owns monitors and notification preferences.
- **Monitor** — contains the target URL, interval, active state, and latest status.
- **Check** — records an individual health-check result.
- **Incident** — represents a continuous period of downtime.
- **NotificationPreference** — stores email, webhook, and Slack webhook settings.
- **StatusPage** — groups monitors into a public status page.

## REST API

The API uses Laravel Sanctum bearer-token authentication.

| Method | Endpoint | Description |
|---|---|---|
| `POST` | `/api/register` | Register a user |
| `POST` | `/api/login` | Authenticate and return a token |
| `POST` | `/api/logout` | Revoke the current token |
| `GET` | `/api/monitors` | List the user's monitors |
| `POST` | `/api/monitors` | Create a monitor |
| `GET` | `/api/monitors/{id}` | Retrieve a monitor |
| `PUT` | `/api/monitors/{id}` | Update a monitor |
| `DELETE` | `/api/monitors/{id}` | Delete a monitor |
| `GET` | `/api/monitors/{id}/checks` | Get paginated check history |
| `GET` | `/api/monitors/{id}/incidents` | Get paginated incidents |

Monitor resources are protected by policies so users can only access their own monitors.

## Security Considerations

- Sanctum authentication for API access
- Authorization policies for monitor operations
- Password hashing with Laravel's configured hasher
- Server-side URL validation before external HTTP requests
- Blocked private, loopback, link-local, and otherwise unsafe network targets
- Webhook URL validation before notification delivery
- Authentication and API rate limiting
- Validation of incoming monitor and account data
- CSRF protection for state-changing web routes

## Local Development

### Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- SQLite

### Installation

```bash
cd pulse

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

Configure the application URL and database settings in `.env`. SQLite can be used by creating the database file:

```bash
touch database/database.sqlite
```

For local frontend development:

```bash
npm run dev
```

Start the Laravel development server:

```bash
php artisan serve
```

The app will normally be available at `http://127.0.0.1:8000`.

## Running Scheduled Checks and the Queue

The scheduler and queue workers must remain active for monitoring and notifications.

```bash
# Run scheduled tasks continuously
php artisan schedule:work

# Process monitor and notification jobs continuously
php artisan queue:work
```

For an all-in-one development process, the project also provides:

```bash
composer dev
```

This starts the application server, queue listener, logs, and Vite development server.

## Email Configuration

The default `.env.example` configuration writes emails to Laravel logs:

```dotenv
MAIL_MAILER=log
```

For real email delivery, configure an SMTP provider or Laravel-supported mail service and set the matching environment variables.

## Testing

The test suite uses Pest and PHPUnit with an isolated in-memory SQLite database.

Run all tests:

```bash
composer test
```

Or run Laravel's test command directly:

```bash
php artisan test
```

Run a specific test file:

```bash
php artisan test tests/Feature/ApiPaginationTest.php
```

The test suite covers areas including:

- API pagination
- Monitor ownership policies
- URL validation
- Incident duration calculation
- Check interval behavior
- Duplicate notification prevention
- Overlapping check prevention
- Check history pruning
- API rate limits

## Code Quality

Format PHP files with Laravel Pint:

```bash
./vendor/bin/pint
```

## Environment Overview

During tests, Laravel uses:

- SQLite in-memory database
- Array cache and sessions
- Synchronous queue processing
- Array mail transport
- Testing-specific environment settings

This keeps automated tests isolated, fast, and independent of external services.

## License

This project is developed for learning and portfolio purposes.
