# Hotel XYZ - Room Reservation System

A comprehensive web-based room reservation system for Hotel XYZ with AI chatbot and notification features.

## Features

- **User Authentication**: Login and registration system
- **User Roles**: Admin, Staff, and Guest levels with different permissions
- **Room Management**: Full CRUD operations for rooms with image upload and cropping
- **Reservation Management**: Complete reservation system with status tracking
- **AI Chatbot**: Virtual assistant powered by OpenRouter API
- **Early Warning System**: Automatic notifications via Email and WhatsApp
- **Image Cropping**: Edit and crop images before uploading (like Google Drive/Instagram)
- **Minimalist UI**: Clean and simple design

## Requirements

- PHP >= 8.1
- MySQL >= 5.7
- Composer
- Node.js & NPM (for assets)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd Dennis
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Update .env file**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hotel_xyz
   DB_USERNAME=root
   DB_PASSWORD=your_password

   OPENROUTER_API_KEY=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
   OPENROUTER_API_URL=https://openrouter.ai/api/v1/chat/completions

   MAIL_MAILER=smtp
   MAIL_HOST=your_smtp_host
   MAIL_PORT=587
   MAIL_USERNAME=your_email
   MAIL_PASSWORD=your_password
   MAIL_FROM_ADDRESS=noreply@hotelxyz.com
   MAIL_FROM_NAME="Hotel XYZ"

   WHATSAPP_API_URL=your_whatsapp_api_url
   WHATSAPP_API_KEY=your_whatsapp_api_key
   ```

5. **Create database**
   ```sql
   CREATE DATABASE hotel_xyz;
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Start development server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   - Open browser: `http://localhost:8000`
   - Register a new account or login

## Default User Roles

- **Admin**: Full access to all features
- **Staff**: Can manage rooms and reservations, view users
- **Guest**: Can view rooms, make reservations, use chatbot

## Database Structure

### Tables
- `users`: User accounts with roles
- `rooms`: Room information and availability
- `reservations`: Booking records
- `notifications`: Notification history
- `chat_messages`: Chatbot conversation logs

## Features Details

### AI Chatbot
The chatbot uses OpenRouter API to provide intelligent responses about:
- Room availability
- Room types and amenities
- Reservation inquiries
- Hotel policies
- General information

### Early Warning System
Automatically sends notifications:
- 1 day before check-in (reminder)
- On check-in day (welcome message)
- Via Email and/or WhatsApp (configurable)

### Image Cropping
- Upload images for rooms and user avatars
- Crop images before uploading
- Automatic image optimization

## Scheduled Tasks

To enable early warning notifications, add this to your cron:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

Or manually run:
```bash
php artisan reservations:check-warnings
```

## API Configuration

### OpenRouter API
Already configured with the provided API key. The chatbot uses GPT-3.5-turbo model.

### WhatsApp API
Configure your WhatsApp API provider in `.env` file. Popular options:
- Twilio
- WhatsApp Business API
- Custom provider

### Email Configuration
Configure SMTP settings in `.env` for email notifications.

## Security

- Password hashing
- CSRF protection
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade templating)
- Role-based access control

## License

MIT License

## Support

For issues and questions, please contact the development team.

