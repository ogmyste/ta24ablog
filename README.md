# TA24A Blog

Laravel blog used for the TA24A assignments. It includes public post pages and an administrator-only post manager.

## Requirements

- PHP 8.5 with the extensions required by Laravel
- Composer
- Node.js and npm
- SQLite (or another database configured in `.env`)

## Install and run

1. Clone the repository and enter the directory:

   ```sh
   git clone https://github.com/ogmyste/ta24ablog.git
   cd ta24ablog
   ```

2. Install PHP packages and create the local environment:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

3. Create the SQLite file if needed, then migrate:

   ```sh
   touch database/database.sqlite
   php artisan migrate
   ```

   On Windows Command Prompt, use `type nul > database\database.sqlite`. If your `.env` uses MySQL or PostgreSQL, create that database first and configure its connection values.

4. Install and build frontend assets:

   ```sh
   npm install
   npm run build
   ```

5. Start the local development server:

   ```sh
   composer run dev
   ```

   Open the local URL shown in the terminal.

## Enable an administrator account

Register an account through the app, then grant it administrator access from the project directory:

```sh
php artisan tinker --execute 'App\Models\User::where("email", "you@example.com")->update(["is_admin" => true]);'
```

Only users with `is_admin = true` can open `/admin/posts`, create posts, edit posts, or delete posts. Post details at `/posts/{post}` are public.

## Post routes

The administrator menu links to the resource routes under `/admin/posts`. These use named routes such as `admin.posts.index`, `admin.posts.create`, `admin.posts.store`, `admin.posts.edit`, `admin.posts.update`, and `admin.posts.destroy`. Public post pages use the named route `posts.show`.

## Button example

The primary button is available as the `<x-primary-button>` Blade component and uses Tailwind utility classes to match Bootstrap's primary button states.
