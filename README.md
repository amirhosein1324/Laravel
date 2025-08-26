<p align="center">
  <img src="https://laravel.com/img/logomark.min.svg" alt="Laravel Logo" width="100">
</p>

# Laravel To-Do List

A simple and efficient To-Do List application built with [Laravel](https://laravel.com/). This project is designed to help you manage your daily tasks with ease, leveraging the power and security of Laravel's MVC architecture.

## Features

- User Authentication (register, login, logout)
- Create, Read, Update, Delete (CRUD) tasks
- Mark tasks as completed or pending
- Filter tasks by status
- Responsive and modern UI (Bootstrap or Tailwind CSS)
- RESTful API endpoints for tasks (optional)

## Getting Started

Follow these instructions to get the Laravel To-Do List up and running on your local machine.

### Prerequisites

- PHP >= 8.1
- Composer
- MySQL or other supported database
- Node.js and npm (for frontend assets)

### Installation

1. **Clone the Repository:**
   ```bash
   git clone https://github.com/amirhosein1324/Laravel.git
   cd Laravel
   ```

2. **Install Dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Copy `.env` File:**
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Configure Database:**
   Edit your `.env` file and set the database credentials:
   ```
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

7. **Build Frontend Assets:**
   ```bash
   npm run dev
   ```

8. **Start the Local Server:**
   ```bash
   php artisan serve
   ```

9. Open [http://localhost:8000](http://localhost:8000) in your browser.

### Usage

- **Register** a new account or **Login** if you already have one.
- Add new tasks using the "Add Task" button.
- Edit or delete tasks with the corresponding buttons.
- Mark tasks as completed with a checkbox or button.
- Filter tasks to see all, completed, or pending ones.

### API Endpoints (Optional)

For programmatic access, you may use the RESTful endpoints:

- `GET /api/tasks` - List all tasks
- `POST /api/tasks` - Create new task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task

(Requires authentication; see Laravel documentation for API usage.)

## Contributing

Feel free to fork the repository and submit pull requests! For major changes, please open an issue first to discuss what you would like to change.

## License

This project is open-source and available under the [MIT License](LICENSE).

## Contact

Created by [amirhosein1324](https://github.com/amirhosein1324).  
If you have any questions, feel free to open an issue or contact me on GitHub.
