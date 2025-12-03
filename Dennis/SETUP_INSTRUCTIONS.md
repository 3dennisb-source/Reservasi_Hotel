# Setup Instructions

## Quick Start Guide

### 1. Install Dependencies

```bash
composer install
```

### 2. Environment Setup

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 3. Database Configuration

Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_xyz
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database:

```sql
CREATE DATABASE hotel_xyz;
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Default Users

```bash
php artisan db:seed
```

This will create:
- Admin: admin@hotelxyz.com / password
- Staff: staff@hotelxyz.com / password
- Guest: guest@hotelxyz.com / password

### 6. Create Storage Link

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public` for file uploads.

### 7. Configure Mail (Optional)

For email notifications, configure SMTP in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@hotelxyz.com
MAIL_FROM_NAME="Hotel XYZ"
```

### 8. Configure WhatsApp (Optional)

For WhatsApp notifications, add your API credentials:

```env
WHATSAPP_API_URL=https://api.whatsapp.com/v1/messages
WHATSAPP_API_KEY=your_api_key
```

### 9. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Features Testing

### Test AI Chatbot
1. Login to the system
2. Navigate to "Chatbot" in the sidebar
3. Try asking questions like:
   - "What rooms are available?"
   - "Tell me about your hotel"
   - "How do I make a reservation?"

### Test Image Cropping
1. Go to Rooms > Add Room
2. Upload an image
3. Use the crop tool to adjust the image
4. Click "Crop Image" before submitting

### Test Early Warning System
1. Create a reservation with check-in date tomorrow
2. Run the command:
   ```bash
   php artisan reservations:check-warnings
   ```
3. Check notifications table or user email

## Production Deployment

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Run `php artisan view:cache`
5. Set up cron job for scheduled tasks:
   ```bash
   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
   ```

## Troubleshooting

### Storage Link Issue
If images don't display, ensure the storage link exists:
```bash
php artisan storage:link
```

### Permission Issues
On Linux/Mac, ensure storage and cache directories are writable:
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Connection Error
- Verify database credentials in `.env`
- Ensure MySQL service is running
- Check database exists

### Chatbot Not Working
- Verify OpenRouter API key in `.env`
- Check internet connection
- Review logs: `storage/logs/laravel.log`

