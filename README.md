1. Install Base Environment (macOS) terminal

Run the following commands in Terminal:
*   **Install Homebrew**: `/bin/bash -c "$(curl -fsSL https://githubusercontent.com)"`
*   **Install PHP 8.4**: `brew install php`
*   **Install Composer**: `brew install composer`
*   **Install GD Library**: `brew install gd`

### 2. Clone and Install Dependencies

Command: 
composer create-project laravel/laravel laravel_developer
cd laravel_developer

### 2.1 Test PHP

 cd Laravel_Developer
 php artisan serve

 Access at: 127.0.0 or http://localhost:8000/users

### 2.2 Auto Create Folder and file 
Laravel User API Setup

This document explains how to set up a basic User API structure in Laravel using Artisan commands. The structure follows best practices for building a clean and maintainable RESTful API.

Command: 
php artisan make:model User -m
php artisan make:controller UserController --api
php artisan make:request StoreUserRequest
php artisan make:request UpdateUserRequest
php artisan make:resource UserResource

### Model & Migration
php artisan make:model User -m
Creates a Model:
app/Models/User.php

php artisan make:controller UserController --api
Creates a Controller:
app/Http/Controllers/UserController.php

php artisan make:request StoreUserRequest
Creates a Form Request:
app/Http/Requests/StoreUserRequest.php

php artisan make:request UpdateUserRequest
Creates a Form Request:
app/Http/Requests/UpdateUserRequest.php

php artisan make:resource UserResource
Creates a Resource:
app/Http/Resources/UserResource.php

### API Controller
Command: php artisan make:controller UserController --api

Creates:
app/Http/Controllers/UserController.php
Includes standard RESTful methods:
index() → Get all users
store() → Create new user
show() → Get single user
update() → Update user
destroy() → Delete user

### 3 Auto Create Folder For Excel
Command: composer requiere maatwebsite/excel

composer dump-autoload -o
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

### 3.1 Composer re-fetches the correct mapping.
Command: composer dump-autoload -o

### 3.2 Launch Project
php artisan serve
Access at: 127.0.0 or http://localhost:8000/users

### 4. Laravel API Structure Overview

# 4.1 Models

The Models in app/Models are responsible for handling database interactions and representing table structures. The User model is the core model of the system, mapped to the users table, and defines fillable fields such as name, email, phone_number, password, and status. It is the most frequently used model in the application.

# 4.2 Controllers

Controllers located in app/Http/Controllers/Api are responsible for handling incoming HTTP requests and executing application logic. The UserController manages all user-related API operations and follows a RESTful structure, including methods such as index, store, show, update, and destroy.

While the controller is currently minimal, it is designed to integrate validation (Requests), database operations (Models), and response formatting (Resources) to form a complete API flow.

# 4.3 Requests

The Requests in app/Http/Requests handle validation logic separately from controllers, ensuring cleaner and more maintainable code.

StoreUserRequest is used when creating a new user and validates required fields while ensuring that email and phone_number are unique.

UpdateUserRequest is used for updating user data. It applies validation only to the fields provided using the sometimes rule and ignores the current user’s ID when checking for uniqueness.

UserRequest serves as a combined validation class that dynamically applies rules based on the HTTP method (e.g., POST for create and others for update) and includes custom validation messages.

# 4.4 Resources

Resources in app/Http/Resources are used to transform model data into structured JSON responses for the frontend. The UserResource ensures that only relevant and safe data is returned, hiding sensitive fields such as passwords.

It formats the response to include id, name, email, phone_number, status, and formatted timestamps like created_at and updated_at.

# 4.5 Providers

Providers in app/Providers act as the bootstrap layer of the Laravel application, registering routes, services, and events.

The RouteServiceProvider maps API routes to routes/api.php and web routes to routes/web.php.

The AppServiceProvider is used for global application configurations.

The AuthServiceProvider handles authorization policies, while the EventServiceProvider manages event and listener registration.

# 4.6 Views

Views in resources/views handle the presentation layer of the application, mainly responsible for rendering HTML content for web-based interfaces.

The users/edit.blade.php file is a Blade template that provides a form for editing an existing user's details. It is typically returned by the edit method in a Web Controller and submits the updated data to the update method.

Other related views, such as index.blade.php (for listing users) and create.blade.php (for creating new users), are also located in this directory and work together to form the full user interface.

# 4.6 API Request Workflow

When a client sends a request, such as POST /api/users, the system processes it through a structured lifecycle.

First, the request is routed by the RouteServiceProvider to the appropriate controller method, such as UserController@store.

Next, Laravel automatically applies validation using a custom Request class like StoreUserRequest. If validation fails, a 422 Unprocessable Entity response is returned immediately.

If validation passes, the controller processes the logic and uses the User model to interact with the database.

Finally, the result is passed to the UserResource, which formats the data into a clean JSON response before sending it back to the client.

Controller: app/Http/Controllers/UserController.php
Model: app/Models/User.php
Form Request: app/Http/Requests/UserRequest.php
Excel Export: app/Exports/UsersExport.php


