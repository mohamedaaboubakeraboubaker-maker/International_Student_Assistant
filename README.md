
# International Student Assistant

International Student Assistant is a web application for coordinating university applications for international students. It brings students, application assistants, and administrators into one place to manage applications, supporting documents, messages, and updates.

## What it does

- **Students** create a profile, browse and manage their applications, attach documents, message their assigned assistant, and read notifications.
- **Assistants** review applications assigned to them, update application progress, download student documents, and communicate with students.
- **Administrators** monitor applications, manage users and universities, assign assistants to students, and access application documents.

Access to dashboards and workflows is role-based. After sign-in, the dashboard redirects the user to the area for their role. The application also includes account registration and login, profile management, and English, Turkish, and Arabic message translations.

## How it works

The application is built with Laravel. Routes map requests to controllers; controllers use service classes for application operations and Eloquent models for data access. Blade templates render the interface, styled with Tailwind CSS and built through Vite.

The main records are users, student and assistant profiles, universities, applications, assignments, documents, messages, and notifications. An application links a student to a university and can be assigned to an assistant. Documents are associated with applications, and messages and notifications support communication and status updates. Middleware restricts student, assistant, and administrator routes to the appropriate role.

## Requirements

- PHP 8.3 or later with the extensions required by Laravel 13
- Composer
- Node.js 16 or later and npm 8 or later
- SQLite (the default database configuration), or another database supported by Laravel with matching `.env` settings

## Local setup

1. Clone the repository and enter the project directory.

   ```bash
   git clone <repository-url>
   cd International_Student_Assistant
   ```

2. Install PHP dependencies and create your local environment file.

   ```bash
   composer install
   cp .env.example .env
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

3. Generate the application key and prepare the SQLite database. The default `.env.example` uses SQLite; create the database file if it does not exist.

   ```bash
   php artisan key:generate
   ```

   ```bash
   # Linux/macOS
   touch database/database.sqlite
   ```

   ```powershell
   # PowerShell
   New-Item -ItemType File -Force database/database.sqlite
   ```

   If you use another database, update the `DB_*` variables in `.env` and create that database first.

4. Run migrations, install JavaScript dependencies, and build the frontend assets.

   ```bash
   php artisan migrate --seed
   npm install
   npm run build
   ```

5. Start the application.

   ```bash
   php artisan serve
   ```

   Visit [http://localhost:8000](http://localhost:8000). For frontend development with hot reload, run `npm run dev` in a second terminal.

## Sample data

The database seeder creates sample administrator and assistant accounts. It does not create student or university records. Review `database/seeders/DatabaseSeeder.php` for the local sample account details. Change or remove seeded credentials before deploying or sharing a live instance, and never use development credentials in production.

New accounts can be registered through the application. For local development, use the registration flow to create a student account and complete its profile.

## Tests

Run the automated test suite with:

```bash
php artisan test
```

The tests cover authentication, role-specific dashboards and workflows, profiles, applications, documents, messages, notifications, assignments, universities, and database behavior.

## Project structure

app/                 Models, controllers, middleware, services, and view components
database/migrations/ Database schema
database/seeders/    Local sample data
resources/views/     Blade pages and layouts
resources/css/       Stylesheets
resources/js/        JavaScript entry point
routes/              Web, authentication, and console routes
tests/               Feature and unit tests


## Security and configuration

Keep `.env` local and do not commit secrets or real student data. Configure a production database, mail transport, storage, queue, and cache for the deployment environment. Uploaded documents may contain sensitive personal information; configure access-controlled storage and review retention and privacy requirements before using real student records.

## License

No license file is currently included. Until a license is added, all rights are reserved by the repository owner.
=======
# International_Student_Assistant

