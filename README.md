<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Captcha Configuration

This application supports two captcha modes for login and register forms: **offline** and **online** (Google reCAPTCHA v2).

### Configuration

#### 1. Set Captcha Mode

Add the following to your `.env` file:

```env
CAPTCHA_MODE=offline
```

or

```env
CAPTCHA_MODE=online
```

**Available modes:**
- `offline`: Uses local captcha (math calculation or image captcha based on `mews/captcha` package)
- `online`: Uses Google reCAPTCHA v2

**Default:** `offline`

#### 2. Configure Google reCAPTCHA v2 (for online mode)

If you're using `online` mode, you need to add your Google reCAPTCHA keys to `.env`:

```env
RECAPTCHA_SITE_KEY=your_site_key_here
RECAPTCHA_SECRET_KEY=your_secret_key_here
```

**How to get reCAPTCHA keys:**
1. Visit [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin)
2. Register your site and select reCAPTCHA v2
3. Copy the Site Key and Secret Key
4. Add them to your `.env` file

#### 3. Enable/Disable Captcha on Specific Forms

You can control which forms have captcha enabled by editing `config/captcha_mode.php`:

```php
'enabled_on' => [
    'login',      // Enable captcha on login form
    'register',   // Enable captcha on register form
],
```

To disable captcha on a specific form, simply remove it from the array.

### How It Works

- **Offline Mode**: 
  - Randomly displays either a math captcha (e.g., "Berapa 5 + 3?") or an image captcha
  - No external API calls required
  - Works completely offline

- **Online Mode**:
  - Displays Google reCAPTCHA v2 checkbox widget ("I'm not a robot")
  - Verifies user response with Google's API
  - Requires internet connection

### Notes

- After changing `.env` values, run `php artisan config:clear` to clear the configuration cache
- The captcha validation is automatically handled in the login and register controllers
- Error messages are displayed if captcha validation fails

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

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
