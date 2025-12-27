# Seawear Studio - Custom Marine Wear Website & Dashboard

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=flat-square)
![Filament](https://img.shields.io/badge/Filament-4.0-1F3674?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square)

## 🌊 About Seawear Studio

Seawear Studio is a modern web application for a studio specializing in **custom marine wear** for sailors, boat owners, and yacht crews. The project features a beautiful public-facing website and a powerful admin dashboard built with **Laravel 12** and **Filament 4**.

**Mission:** Blend function and style to create clothing that is practical yet aesthetically pleasing, inspired by sun, salt, and the sea.

---

## ✨ Features

### 🌐 Public Website
- **Home Page** - Studio presentation with featured works gallery
- **About Us** - Studio history, mission, team presentation
- **Services** - Complete list of services with descriptions
- **Contact Form** - Client request submission with queued email notifications

### 📊 Admin Dashboard (Filament 4)
- **ClientRequest Management** - Full CRUD operations
- **Search & Filters** - Search by email, filter by status and request type
- **Status Tracking** - Pending, In Progress, Completed
- **Email Notifications** - Automatic notifications to admin and clients
- **Responsive Design** - Works on all devices

### 🎨 Design Features
- **Marine-inspired color palette** - Blue gradients and sea-inspired aesthetics
- **Responsive layout** - Mobile-first design approach
- **Clean, professional UI** - Easy navigation and excellent UX
- **Tailwind CSS** - Modern utility-first CSS framework

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Node.js 18+ (for frontend assets)
- Composer

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd seawear
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Copy .env file**
```bash
cp .env.example .env
```

4. **Generate app key**
```bash
php artisan key:generate
```

5. **Configure database**
Update `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seawear
DB_USERNAME=root
DB_PASSWORD=
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Build assets**
```bash
npm run build
```

8. **Create admin user (optional)**
```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')]);
```

9. **Start the application**

For development with queue listening:
```bash
npm run dev
php artisan serve
php artisan queue:listen
```

Or use the combined dev script:
```bash
composer run dev
```

The application will be available at `http://localhost:8000`

---

## 📁 Project Structure

```
seawear/
├── app/
│   ├── Models/
│   │   ├── ClientRequest.php
│   │   └── User.php
│   ├── Http/
│   │   └── Controllers/
│   │       └── ContactController.php
│   ├── Mail/
│   │   ├── ClientRequestReceived.php
│   │   └── AdminNotificationNewRequest.php
│   └── Filament/
│       └── Resources/
│           └── ClientRequests/
│               ├── ClientRequestResource.php
│               ├── Schemas/
│               ├── Tables/
│               └── Pages/
├── database/
│   ├── migrations/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── pages/
│   │   │   ├── home.blade.php
│   │   │   ├── about.blade.php
│   │   │   ├── services.blade.php
│   │   │   └── contact.blade.php
│   │   └── emails/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── routes/
│   └── web.php
├── config/
└── public/
```

---

## 🔧 Configuration

### Mail Configuration
The application uses queued email notifications. Configure your mail driver in `.env`:

```env
# For development (using log driver)
MAIL_MAILER=log

# For production (using SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

### Queue Configuration
By default, the application uses the `database` queue driver. Jobs are stored in the `jobs` table.

To process queued jobs:
```bash
php artisan queue:listen
```

---

## 📧 Email Templates

The application includes email templates for:

1. **Client Request Confirmation** (`resources/views/emails/client-request-received.blade.php`)
   - Sent to the client after form submission
   - Contains request details and confirmation message

2. **Admin Notification** (`resources/views/emails/admin-notification.blade.php`)
   - Sent to admin email when a new request is received
   - Includes link to admin dashboard

---

## 🌐 Routes

### Public Routes
- `GET /` - Home page
- `GET /about` - About Us page
- `GET /services` - Services page
- `GET /contact` - Contact form page
- `POST /contact` - Submit contact form

### Admin Routes (Filament)
- `GET /admin` - Admin dashboard (requires authentication)
- `GET /admin/client-requests` - List all client requests
- `GET /admin/client-requests/create` - Create new request
- `GET /admin/client-requests/{id}/edit` - Edit request
- `DELETE /admin/client-requests/{id}` - Delete request

---

## 🎨 Styling

The project uses **Tailwind CSS** for styling with a custom marine-inspired color palette:

### Color Palette
- **Primary Blue**: `#3B82F6` - Main brand color
- **Cyan/Teal**: `#06B6D4` - Accent colors
- **Gradients**: Blue → Cyan → Teal combinations

All styles are defined in `resources/css/app.css` using Tailwind utilities.

---

## 📱 Responsive Design

The website is fully responsive and optimized for:
- Mobile devices (320px+)
- Tablets (768px+)
- Desktops (1024px+)
- Large screens (1280px+)

---

## ✅ Features Checklist

- [x] Public website pages (Home, About, Services, Contact)
- [x] Contact form with validation
- [x] Queued email notifications
- [x] Filament admin dashboard
- [x] ClientRequest CRUD
- [x] Search and filtering
- [x] Status management
- [x] Responsive design
- [x] Marine-themed styling
- [x] Mobile menu
- [x] Form validation
- [x] Database migrations

---

## 🚀 Improvements & Enhancements

The following improvements have been added beyond the basic requirements:

### Admin Dashboard Enhancements
- ✅ Status badges with color coding
- ✅ Advanced filtering by status and request type
- ✅ Searchable email column
- ✅ Sortable columns for better data management
- ✅ Created_at timestamp display

### Website Enhancements
- ✅ Professional navigation with mobile menu
- ✅ Hero sections with gradient backgrounds
- ✅ Team presentation on About page
- ✅ Detailed service descriptions with icons
- ✅ FAQ section on Contact page
- ✅ Call-to-action sections throughout
- ✅ Professional footer with contact info
- ✅ Smooth animations and transitions

### Code Quality
- ✅ Proper error handling and validation
- ✅ Clean, commented code
- ✅ Separation of concerns
- ✅ Reusable components
- ✅ Type safety where applicable

---

## 🔐 Security

- ✅ CSRF protection on forms
- ✅ Input validation and sanitization
- ✅ Email verification
- ✅ Database migrations with proper types
- ✅ Environment variable protection

---

## 📝 Environment Variables

Key environment variables to configure:

```env
APP_NAME="Seawear Studio"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=seawear
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@seawear.studio
MAIL_FROM_NAME="Seawear Studio"

# Queue
QUEUE_CONNECTION=database
```

---

## 🧪 Testing

Run tests with:
```bash
php artisan test
```

---

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Filament Documentation](https://filamentphp.com)
- [Tailwind CSS Documentation](https://tailwindcss.com)

---

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

---

## 👥 Support

For questions or issues, please create an issue in the repository or contact hello@seawear.studio

---

**Built with ❤️ by Seawear Studio Team**


We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
