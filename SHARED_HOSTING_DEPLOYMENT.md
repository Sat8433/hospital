# Shared Hosting Deployment Guide

This Laravel project has been configured for shared hosting deployment without requiring `npm run dev`.

## Pre-Deployment Checklist

### 1. Build Assets (Already Done)
The production assets have been built and are available in `public/build/`. The Blade templates have been updated to use these static assets instead of Vite.

### 2. Environment Configuration
Copy the production environment template:
```bash
cp env.production .env
```

Update the following values in your `.env` file:
- `APP_URL`: Set to your domain (e.g., `https://yourdomain.com`)
- `APP_KEY`: Generate a new key using `php artisan key:generate`
- Database credentials: Update `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Mail settings: Configure your email settings if needed

## Deployment Steps

### 1. Upload Files
Upload all project files to your shared hosting directory, excluding:
- `node_modules/`
- `.git/`
- `vendor/`
- `storage/logs/*` (keep the directory structure)

### 2. Set Permissions
Ensure the following directories are writable (755):
- `storage/`
- `bootstrap/cache/`

### 3. Install Dependencies
Run these commands via SSH or hosting control panel:
```bash
composer install --optimize-autoloader --no-dev
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Database Migrations
```bash
php artisan migrate --force
```

### 6. Cache Configuration
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. Optimize Production
```bash
php artisan optimize
```

## Important Notes

### Asset URLs
The application now uses static asset URLs instead of Vite:
- CSS: `/build/assets/app-Dem_dfcx.css`
- JS: `/build/assets/app-BXDIKfr3.js`

These files are already built and included in the project.

### Environment Settings
- `APP_DEBUG` is set to `false` for production
- `APP_ENV` is set to `production`
- Error logging is set to `error` level

### Database
The project is configured to use MySQL by default. Update your `.env` file if you need SQLite or other database types.

### Storage
Ensure the `storage` directory is writable. The application uses database sessions and cache for shared hosting compatibility.

## Troubleshooting

### 500 Internal Server Error
1. Check file permissions (755 for directories, 644 for files)
2. Verify `.env` file exists and is properly configured
3. Check that `storage/` and `bootstrap/cache/` are writable

### Assets Not Loading
1. Verify the `public/build/` directory exists and contains the asset files
2. Check that the asset URLs in Blade templates match the actual file names

### Database Connection Issues
1. Verify database credentials in `.env`
2. Ensure the database exists and user has proper permissions
3. Check that database server is accessible from your hosting

## Post-Deployment Maintenance

### Updating Assets
If you make changes to CSS/JS:
1. Run `npm run build` locally
2. Upload the new files from `public/build/` to your hosting
3. Update the asset URLs in Blade templates if filenames change

### Updating Application
1. Upload updated files
2. Run `composer install --optimize-autoloader --no-dev`
3. Run `php artisan migrate --force` (if database changes)
4. Clear caches: `php artisan cache:clear`

## Security Considerations

- Keep your `.env` file secure and never expose it publicly
- Regularly update dependencies with `composer update`
- Use HTTPS in production
- Consider implementing additional security measures like rate limiting

## Support Files Created

- `env.production`: Production environment template
- This deployment guide for reference

The application is now ready for shared hosting deployment without requiring Node.js or `npm run dev` on the server.
