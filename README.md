# TaskFlow

A Trello/Jira-inspired project and task management web application built with **Laravel**, **MySQL**, and **Blade**.

## Features
- Authentication with Laravel Breeze
- Full CRUD for projects and tasks with ownership checks (`403`)
- Task status updates (`todo`, `in_progress`, `done`), priority levels, and due dates
- Task search by title and filtering by status and priority
- Multi-account task comments (comment/project owners can delete)
- Dashboard with project/task counters, overdue tasks, and recent tasks

## Preview
![](./docs/Screenshot5.png)
![](./docs/Screenshot4.png)
![](./docs/Screenshot3.png)
![](./docs/Screenshot1.png)
![](./docs/Screenshot2.png)

## Installation
1. Clone the repository and enter the project folder
2. `composer install`
3. `cp .env.example .env` and configure your MySQL database (`MAIL_MAILER=log` for local dev)
4. `php artisan key:generate`
5. `php artisan migrate`
6. `npm install && npm run build`
7. `php artisan serve`
