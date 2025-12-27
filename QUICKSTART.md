# 🚀 Seawear Studio - Quick Start Guide

Welcome to Seawear Studio! This is a comprehensive guide to get you up and running with the project.

---

## ⚡ First Time Setup (5 minutes)

If you haven't already set up the project, follow these steps:

```bash
# 1. Navigate to project directory
cd seawear

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Update database credentials in .env if needed (default is already set)
# DB_DATABASE=seawear
# DB_USERNAME=hazem
# DB_PASSWORD=Hazem

# 7. Run migrations
php artisan migrate

# 8. Build frontend assets
npm run build
```

---

## 🏃 Running the Application

### Option 1: Quick Start (Recommended for Development)

```bash
# Run both server and queue listener with one command
composer run dev
```

This starts:
- PHP development server (port 8000)
- Queue listener for email processing
- Vite development server for hot module reloading
- Pail logs for debugging

### Option 2: Manual Start

```bash
# Terminal 1: Start the Laravel server
php artisan serve

# Terminal 2: Start the queue listener
php artisan queue:listen --tries=1

# Terminal 3: Start Vite for frontend development
npm run dev
```

---

## 🌐 Accessing the Application

- **Website**: http://localhost:8000
  - Home: `/`
  - About: `/about`
  - Services: `/services`
  - Contact: `/contact`

- **Admin Dashboard**: http://localhost:8000/admin
  - Client Requests: `/admin/client-requests`
  - Requires authentication (see Authentication section)

---

## 🔐 Authentication & Admin Access

### Create First Admin User

```bash
php artisan tinker

# Inside tinker prompt:
>>> App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@seawear.studio',
    'password' => bcrypt('password123'),
]);
>>> exit
```

### Login to Admin Dashboard

1. Go to http://localhost:8000/admin
2. Click "Admin Login" or go to http://localhost:8000/login
3. Enter your credentials
4. Access the Client Requests management panel

---

## 📧 Email Configuration

### For Development (Using Log Driver - Default)

All emails are logged to `storage/logs/laravel.log`

To view sent emails:
```bash
tail -f storage/logs/laravel.log
```

### For Production (Using SMTP)

Update `.env` with your SMTP provider:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=hello@seawear.studio
MAIL_FROM_NAME="Seawear Studio"
```

---

## 📱 Website Features

### Pages Included

1. **Home Page**
   - Hero section with call-to-action
   - Featured works gallery (3 showcase items)
   - Why Choose Us section
   - Call-to-action section

2. **About Us Page**
   - Company journey and history
   - Mission and values
   - Team presentation with 3 team members

3. **Services Page**
   - 6 detailed service offerings
   - Service features and benefits
   - Our process (5-step breakdown)
   - Call-to-action

4. **Contact Page**
   - Contact form with validation
   - Contact information (email, phone, address)
   - FAQ section
   - Form submission handling

### Form Features

- **Real-time validation**
- **Required field indicators**
- **Success/error messages**
- **Mobile-responsive design**
- **Queued email notifications**

---

## 📊 Admin Dashboard Features

### Client Requests Management

#### View All Requests
- Visit `/admin/client-requests`
- See all submitted client requests in a table format

#### Search & Filter
- **Search**: Search by email address
- **Filter by Status**: Pending, In Progress, Completed
- **Filter by Request Type**: Custom Design, Consultation, Bulk Order, Other

#### Status Management
- View current status of each request
- Status badges with color coding:
  - Yellow = Pending
  - Blue = In Progress
  - Green = Completed

#### CRUD Operations
- **Create**: Add new client request manually
- **Read**: View all requests with details
- **Update**: Edit request details and status
- **Delete**: Remove requests (bulk delete available)

#### Columns Displayed
- Name
- Email
- Phone
- Request Type
- Status (with color badge)
- Created At (timestamp)

---

## 🎨 Customization

### Changing Colors

Update the color scheme in `resources/css/app.css`:

```css
/* Primary color */
@apply text-blue-600;

/* Gradient backgrounds */
@apply bg-gradient-to-br from-blue-500 via-cyan-400 to-teal-300;
```

### Updating Site Content

- **Site name**: Update in `resources/views/layouts/app.blade.php`
- **Contact info**: Update footer in `resources/views/layouts/app.blade.php`
- **Services**: Update in `resources/views/pages/services.blade.php`
- **Team members**: Update in `resources/views/pages/about.blade.php`

### Adding New Pages

1. Create view in `resources/views/pages/page-name.blade.php`
2. Add route in `routes/web.php`:
   ```php
   Route::get('/page-name', function () {
       return view('pages.page-name');
   })->name('page-name');
   ```
3. Add navigation link in `resources/views/layouts/app.blade.php`

---

## 🧪 Testing

### Run Tests

```bash
php artisan test
```

### Run Specific Test

```bash
php artisan test tests/Feature/ExampleTest.php
```

---

## 🐛 Debugging

### View Logs

```bash
tail -f storage/logs/laravel.log
```

### Enable Debug Mode

Ensure in `.env`:
```env
APP_DEBUG=true
```

### Tinker Console

```bash
php artisan tinker

# Examples:
>>> App\Models\ClientRequest::all();
>>> App\Models\User::all();
>>> App\Models\ClientRequest::where('status', 'pending')->get();
```

---

## 📦 Database Management

### Reset Database (Clears All Data)

```bash
php artisan migrate:reset
php artisan migrate
```

### Fresh Migration (Reset + Migrate)

```bash
php artisan migrate:fresh
```

### Seed Database (Add Sample Data)

```bash
php artisan db:seed
```

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Configure MAIL_MAILER for email service
- [ ] Set up proper database
- [ ] Run `php artisan migrate --force`
- [ ] Configure your web server (nginx/apache)
- [ ] Set up SSL certificate

### Build Assets for Production

```bash
npm run build
```

---

## 📚 Project Structure Quick Reference

```
seawear/
├── app/
│   ├── Http/Controllers/ContactController.php    # Form handling
│   ├── Mail/                                      # Email templates
│   ├── Models/                                    # Database models
│   └── Filament/Resources/                       # Admin panel
├── resources/
│   ├── views/
│   │   ├── pages/                                # Website pages
│   │   ├── emails/                               # Email templates
│   │   └── layouts/app.blade.php                 # Main layout
│   ├── css/app.css                               # Styling
│   └── js/app.js                                 # Frontend logic
├── routes/web.php                                # URL routes
├── database/migrations/                          # Database schemas
└── storage/logs/laravel.log                      # Application logs
```

---

## ✅ Verification Checklist

After setup, verify everything works:

- [ ] Website loads at http://localhost:8000
- [ ] All pages are accessible (Home, About, Services, Contact)
- [ ] Contact form is visible and functional
- [ ] Admin panel accessible at http://localhost:8000/admin
- [ ] Can view client requests in admin dashboard
- [ ] Database migrations completed (4 tables)
- [ ] Assets compiled successfully
- [ ] No console errors or warnings

---

## 🆘 Troubleshooting

### Port 8000 Already in Use

```bash
# Use different port
php artisan serve --port=8001
```

### Database Connection Error

```bash
# Check .env database settings
# Verify MySQL is running
# Try resetting migrations:
php artisan migrate:fresh
```

### Assets Not Loading

```bash
# Rebuild assets
npm run build

# Clear caches
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### Queue Not Processing Emails

```bash
# Check queue status
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Listen to queue
php artisan queue:listen
```

---

## 📞 Support & Resources

- **Laravel Docs**: https://laravel.com/docs
- **Filament Docs**: https://filamentphp.com
- **Tailwind CSS**: https://tailwindcss.com
- **Project Email**: hello@seawear.studio

---

## 🎉 You're All Set!

Your Seawear Studio project is ready to go. Start building amazing things! 🌊⛵
