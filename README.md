<!-- <p align="center"><a href="https://bikinusaha.id" target="_blank"><img src="https://ikn.go.id/storage/ikn-nusantara-auliaakbar-05.png" width="400" alt="bikinusaha.id Logo"></a></p> -->

## About bikinusaha.id

**bikinusaha.id** is a modern web application that helps users easily build, manage, and grow their business online. Developed using Laravel, it provides a powerful backend infrastructure for scalable and maintainable development.

### Features

- Simple, fast routing engine
- Powerful dependency injection container
- Multiple back-ends for session and cache storage
- Expressive, intuitive database ORM (Eloquent)
- Database agnostic schema migrations
- Robust background job processing
- Real-time event broadcasting with WebSocket

Laravel is accessible, powerful, and provides the tools required for large, robust applications.

---

## Prerequisites

Before you begin, make sure you have the following installed:

- **PHP >= 8.1** and **Composer**
- **Node.js >= 14.0** and **npm**
- **MySQL** or **PostgreSQL** database
- Laravel CLI

---

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/your-repo/bikinusaha.id.git
   cd bikinusaha.id
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Set up your environment variables:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure your database in the `.env` file and run migrations:
   ```bash
   php artisan migrate
   ```

5. Run the development server:
   ```bash
   php artisan serve
   npm run dev
   ```

---

## WebSocket Integration (Optional)

1. Publish BeyondCode WebSocket assets:
   ```bash
   php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="migrations"
   php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="config"
   ```

2. Add the following to your `.env`:
   ```env
   PUSHER_APP_ID=local
   PUSHER_APP_KEY=local
   PUSHER_APP_SECRET=local
   PUSHER_HOST=127.0.0.1
   PUSHER_PORT=6001
   PUSHER_SCHEME=http
   PUSHER_APP_CLUSTER=mt1
   ```

3. Start the WebSocket server:
   ```bash
   php artisan websockets:serve
   ```

---

## Sponsors

Thanks to our core contributors and backers:

- **[Exenesia](http://exenesia.com)**
- **[Dimdevs](https://www.instagram.com/dimdevs_)**

---

## Contributing

We welcome contributions! Please see the [contribution guide](https://laravel.com/docs/contributions) for details.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
