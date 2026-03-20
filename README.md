# Mikrotik Monitor

Modern web application for monitoring Mikrotik routers.

## Features

- **Dashboard**: Real-time monitoring overview
- **Resources**: CPU, Memory, Disk, Uptime monitoring
- **Interfaces**: Network interface status
- **Traffic**: Real-time traffic analysis
- **Users**: Active hotspot & PPP users
- **Logs**: System logs
- **Dark/Light Mode**: Toggle theme

## Requirements

- PHP 7.4+
- MySQL 5.7+
- XAMPP/WAMP (or any web server)
- Composer
- Mikrotik Router with API enabled

## Installation

### 1. Setup Database

Import `database.sql` to MySQL:

```bash
mysql -u root -p < database.sql
```

Or use phpMyAdmin.

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure

Edit `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mikrotik_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('ROUTER_IP', '192.168.100.2');
define('ROUTER_PORT', 8728);
define('ROUTER_USER', 'ale');
define('ROUTER_PASS', 'aleal3');
```

### 4. Enable Mikrotik API

```
/ip service set api disabled=no port=8728
/user add name=api_user password=api_password group=full
```

### 5. Access

Open: `http://localhost/Mikrotik-Monitoring`

**Default Login:**
- Username: `admin`
- Password: `aleale`

## File Structure

```
Mikrotik-Monitoring/
├── config.php          # Database & Router config
├── auth.php            # Authentication
├── functions.php       # Helper functions
├── api.php             # Mikrotik API class
├── database.sql        # Database schema
├── composer.json       # PHP dependencies
├── index.php           # Entry point
├── login.php           # Login page
├── logout.php          # Logout handler
├── dashboard.php       # Dashboard
├── resources.php       # Resources page
├── interfaces.php      # Interfaces page
├── traffic.php         # Traffic page
├── users.php           # Users page
├── logs.php            # Logs page
├── get_data.php        # API endpoint
├── set_theme.php       # Theme toggle
├── sidebar.php         # Sidebar component
├── navbar.php          # Navbar component
├── css/
│   └── style.css       # All styles
├── js/
│   ├── app.js          # Common functions
│   └── dashboard.js    # Dashboard logic
└── vendor/             # Composer packages
```

## Troubleshooting

### Cannot connect to router

1. Check API is enabled: `/ip service print`
2. Verify firewall rules
3. Check credentials in config

### Database error

1. Check MySQL is running
2. Verify database credentials
3. Import database.sql

### Charts not showing

1. Check browser console for errors
2. Ensure Highcharts CDN is accessible

## Security

- Password hashing with bcrypt
- CSRF protection
- SQL injection prevention
- Session-based auth

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## License

Open source - Free to use.

## Support

For issues, check:
- Mikrotik Wiki: https://wiki.mikrotik.com
- Mikrotik Forum: https://forum.mikrotik.com
