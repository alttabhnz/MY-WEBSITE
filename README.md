# My Website - Laravel Authentication

A modern Laravel application with both **traditional username/password authentication** and **Google OAuth login**.

## Features

✅ **Traditional Login** - Username/email and password authentication  
✅ **Google OAuth** - Sign in with Google account  
✅ **User Database** - Persistent user storage  
✅ **Dashboard** - Protected user dashboard  
✅ **Remember Me** - Session persistence option  
✅ **Error Handling** - Comprehensive validation and error messages  

## Tech Stack

- **Laravel 11** - PHP framework
- **MySQL** - Database
- **Socialite** - Google OAuth integration
- **Blade** - Template engine

## Prerequisites

Before you begin, ensure you have:
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js & npm (optional)

## Installation

### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/MY-WEBSITE.git
cd MY-WEBSITE
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Create Environment File
```bash
cp .env.example .env
```

### 4. Generate App Key
```bash
php artisan key:generate
```

### 5. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_website
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Configure Google OAuth

**Get Google OAuth Credentials:**
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials (Web Application)
5. Add authorized redirect URI: `http://127.0.0.1:8000/google/callback`

**Update `.env` file:**
```env
GOOGLE_CLIENT_ID=your_client_id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URL=http://127.0.0.1:8000/google/callback
```

### 8. Start the Development Server
```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

## Usage

### Traditional Login
1. Enter email and password
2. Click "Login"

### Google Login
1. Click "Sign in with Google"
2. Authorize the application
3. Automatically logged in

### Dashboard
View your profile and account information after login.

## Testing

Create a test user:
```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('password123'),
]);
```

Login with `test@example.com` / `password123`

## Routes

**Public:**
- `GET /` - Login page
- `POST /login` - Traditional login
- `GET /google/redirect` - Google login
- `GET /google/callback` - Google callback

**Protected:**
- `GET /dashboard` - User dashboard
- `POST /logout` - Logout

## Contributing

1. Fork the repo
2. Create feature branch (`git checkout -b feature/new-feature`)
3. Commit changes (`git commit -m 'Add new feature'`)
4. Push branch (`git push origin feature/new-feature`)
5. Open Pull Request

## License

MIT License - see LICENSE file for details.

