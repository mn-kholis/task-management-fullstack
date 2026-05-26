# Task Management System

## Tech Stack
- Laravel
- MySQL
- Vanilla JavaScript
- Bootstrap

## Features
- JWT Authentication
- REST API
- Task CRUD
- Seeder Database
- Frontend Dashboard

## Backend Setup

cd backend

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan db:seed

php artisan serve

## Frontend Setup

Run frontend using Live Server
or:

php -S localhost:5500

## API Endpoints

POST /api/auth/login
GET /api/tasks
POST /api/tasks
DELETE /api/tasks/{id}