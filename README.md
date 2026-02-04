# BookyPlatform

منصة حجز الخدمات المتخصصة في سوريا - A specialized service booking platform for Syria

## 📋 Overview

BookyPlatform is a comprehensive service booking platform that connects users with service providers across various categories in Syria. The platform allows users to browse services, book appointments, and manage their profiles, while providers can manage their business profiles, schedules, and bookings.

## 🚀 Features

### 👤 User Features
- **User Registration & Authentication** with JWT tokens
- **Profile Management** (personal information, location)
- **Service Discovery** with advanced search and filtering
- **Booking Management** (create, view, confirm, cancel bookings)
- **Location-based Services** with governorate/city/area hierarchy
- **Secure Password Management**

### 🏢 Provider Features
- **Provider Registration** with business profile creation
- **Service Management** (categories, pricing, duration)
- **Schedule Management** (create and manage time slots)
- **Booking Management** (confirm, cancel, complete bookings)
- **Dashboard Statistics** (revenue, bookings, ratings)
- **Profile Customization** (business details, descriptions)

### 🔧 System Features
- **Role-based Access Control** (Users vs Providers)
- **RESTful API** with comprehensive endpoints
- **Data Validation** with Arabic error messages
- **Database Migrations** with proper relationships
- **Seed Data** for testing and development
- **Logging & Error Handling**

## 🛠 Tech Stack

- **Backend**: Laravel 11
- **Authentication**: JWT (tymon/jwt-auth)
- **Database**: MySQL
- **API Documentation**: RESTful endpoints
- **Validation**: Laravel Form Requests
- **Logging**: Laravel Log System

## 📁 Project Structure

```
BookyPlatform/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── SharedController.php
│   │   │   │   ├── User/
│   │   │   │   └── Provider/
│   │   │   └── Auth/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   └── Middleware/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── routes/
│   ├── api.php
│   ├── auth_api.php
│   ├── user_api.php
│   └── provider_api.php
└── storage/
    └── logs/
```

## 🗄 Database Schema

### Core Tables
- **users** - User authentication and basic info
- **provider_profiles** - Provider business information
- **services** - Available service categories
- **areas/cities/governorates** - Location hierarchy
- **slots** - Provider available time slots
- **bookings** - User booking records
- **reviews** - Service ratings and feedback

### Key Relationships
- Users → ProviderProfiles (1:1)
- ProviderProfiles → Services (Many:1)
- ProviderProfiles → Slots (1:Many)
- Slots → Bookings (1:1)
- Users → Bookings (1:Many)

## 🚀 Installation

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Laravel 11

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd BookyPlatform
```

2. **Install dependencies**
```bash
composer install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database configuration**
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookyplatform
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Run migrations**
```bash
php artisan migrate
```

6. **Seed the database**
```bash
php artisan db:seed
```

7. **Start the development server**
```bash
php artisan serve
```

## 📚 API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication Endpoints
```
POST /api/auth/register     - User registration
POST /api/auth/login        - User login
POST /api/auth/logout       - User logout
POST /api/auth/refresh      - Refresh token
GET  /api/auth/me          - Get current user
```

### Profile Management (Unified)
```
GET    /api/profile           - Get profile (User/Provider)
PUT    /api/profile           - Update profile
POST   /api/profile/image     - Update profile image
PUT    /api/profile/password  - Change password
PUT    /api/profile/deactivate- Deactivate account
DELETE /api/profile           - Delete account
```

### Service Discovery
```
GET /api/categories                    - Get all categories
GET /api/services/search              - Search services
GET /api/services/with-providers      - Services with providers
GET /api/providers                    - Get all providers
```

### Location Services
```
GET /api/governorates                 - Get governorates
GET /api/governorates/{id}/cities     - Get cities by governorate
GET /api/cities/{id}/areas           - Get areas by city
```

### User Bookings
```
GET    /api/user/bookings             - Get user bookings
POST   /api/user/bookings             - Create booking
GET    /api/user/bookings/{id}        - Get booking details
PUT    /api/user/bookings/{id}/confirm- Confirm booking
PUT    /api/user/bookings/{id}/cancel - Cancel booking
```

### Provider Management
```
GET    /api/provider/profile          - Get provider profile
PUT    /api/provider/profile          - Update provider profile
GET    /api/provider/dashboard        - Get dashboard stats
GET    /api/provider/bookings         - Get provider bookings
PUT    /api/provider/bookings/{id}/confirm   - Confirm booking
PUT    /api/provider/bookings/{id}/complete   - Complete booking
GET    /api/provider/slots            - Get provider slots
POST   /api/provider/slots            - Create slot
```

## 🔐 Authentication

The API uses JWT (JSON Web Tokens) for authentication:

1. **Login** to get JWT token
2. **Include token** in Authorization header:
   ```
   Authorization: Bearer <jwt_token>
   ```
3. **Protected endpoints** require valid token

## 📝 Validation Rules

### User Registration
- **Phone**: Syrian phone numbers only (starts with 09 or +963)
- **Email**: Valid email format, unique
- **Date of Birth**: Must be before 2009
- **Role**: 'U' (User) or 'P' (Provider)
- **Area**: Must exist in areas table

### Profile Updates
- **Users**: Can update phone, date_of_birth, area_id, password
- **Providers**: Can update business profile details (title, description, price, duration)

## 🧪 Testing

### Seed Data
The application includes comprehensive seed data:
- **Services**: Various service categories
- **Providers**: One provider per service
- **Slots**: Up to 10 slots per provider
- **Locations**: Governorates, cities, and areas

### Test Accounts
After seeding, you'll have test providers and users available for testing.

## 📊 Business Logic

### Booking Flow
1. **User browses** available services and providers
2. **User selects** an available time slot
3. **System creates** booking with 'pending' status
4. **Provider confirms** or cancels the booking
5. **Booking status** updates accordingly

### Slot Management
- **Available**: 'A' - Open for booking
- **Booked**: 'B' - Currently booked
- **Unbooked**: 'U' - Previously booked, now available
- **Completed**: 'C' - Session completed

### Revenue Calculation
- **Provider revenue** = Completed bookings × Service price
- **Dashboard statistics** show real-time data

## 🔧 Development Commands

### Database Operations
```bash
php artisan migrate:fresh --seed  # Fresh database with seed data
php artisan db:seed              # Run seeders only
php artisan migrate:rollback    # Rollback last migration
```

### Cache & Config
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### Maintenance
```bash
php artisan schedule:run         # Run scheduled tasks
php artisan queue:work          # Process background jobs
```

## 🐛 Troubleshooting

### Common Issues

1. **JWT Token Issues**
   - Clear config: `php artisan config:clear`
   - Regenerate key: `php artisan jwt:secret`

2. **Database Connection**
   - Check .env database credentials
   - Ensure MySQL service is running

3. **Route Errors**
   - Clear routes: `php artisan route:clear`
   - Check route cache

4. **Permission Issues**
   - Set proper permissions for storage directory
   - Run: `chmod -R 775 storage/`

### Logging
Check application logs for debugging:
```bash
tail -f storage/logs/laravel.log
```

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Make your changes
4. Test thoroughly
5. Submit pull request

## 📄 License

This project is licensed under the MIT License.

## 📞 Support

For support and questions, please contact the development team.

---

**BookyPlatform** - Connecting services with communities in Syria 🇸🇾
