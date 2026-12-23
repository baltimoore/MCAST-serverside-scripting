<p align="center"><img src="./public/branding/logo-wide.png" alt="KindBahn wide logo"></p>

## About KindBahn

KindBahn is an attempt of a basic kanban board, developed on Laravel 10 and MySQL, as part of a class assignment at MCAST.

## Features


- [x] CRUD boards/projects
- [x] CRUD default and custom columns
- [x] CRUD tasks within the boards along columns
- [x] Drag-and-drop functionality of tasks between columns
- [ ] User authentification and permission management between boards

## Prerequisites

Make sure you have the following on your machine (or wherever you're running this)

- PHP v8.2^
- Node v20.0^
- Composer (for initial package setup)
- a MySQL server

```bash
git clone https://github.com/baltimoore/MCAST-serverside-scripting.git ./KindBahn
cd KindBahn

# https://getcomposer.org/download/
composer install

cp .env.example .env
nvim .env # and set up the link to your db
php artisan key:generate

php artisan migrate
php artisan serve

npm install
npm run dev
```

## License

Laravel engine code is licensed under MIT. Custom code developed specifically for the purposes of the application is licensed under the Unlicense.

AKA, do whatever the hell you want with it.
