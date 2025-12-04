# Big Gym - Gym Membership Management System

A modern Laravel-based gym membership management system built with Livewire, Volt, and Tailwind CSS. This project provides a complete solution for managing gym memberships, events, check-ins, and payment processing.

## Features

- **Membership Management**: Multiple subscription tiers (Visit, Student, Regular)
- **Payment Integration**: Integrated with Midtrans payment gateway
- **Event Management**: Create and manage gym events/classes
- **Check-in System**: Track member attendance with real-time check-ins
- **Order Management**: Complete order tracking and payment proof uploads
- **Multi-language Support**: English and Indonesian language support
- **Dark Mode**: Beautiful dark mode support
- **Role-based Access**: Admin and member roles with different permissions
- **Two-Factor Authentication**: Enhanced security with 2FA support
- **Export Functionality**: Export check-ins, events, members, and orders to Excel

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite (default) or MySQL/PostgreSQL
- Midtrans account (for payment processing)

## Installation

```bash
git clone https://github.com/kevintherm/big-gym
cd big-gym
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run dev
```

### Quick Start (Development)

Run all services concurrently:

```bash
composer dev
```

This will start:
- Laravel development server (http://localhost:8000)
- Queue worker
- Log viewer (Pail)
- Vite dev server

### Manual Start

Alternatively, run each service separately:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:listen

# Terminal 3: Vite dev server
npm run dev

# Terminal 4 (Optional): Log viewer
php artisan pail
```

Visit `http://localhost:8000` in your browser.

## Default Credentials

**Admin Account:**
- Email: admin@biggym.com
- Password: password

**Member Account:**
- Email: member@biggym.com
- Password: password

## Payment Flow

1. User selects a membership plan
2. User completes checkout with personal information
3. Order is created with a unique invoice number
4. User uploads payment proof
5. Admin verifies payment
6. Upon approval, subscription is activated automatically

## Testing

```bash
composer test
```

Or
```bash
php artisan test
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## Support

Open an issue in the repository.