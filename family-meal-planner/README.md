# Family Meal Planner

A Laravel 12 term project that helps a family plan lunches and dinners and maintain a shopping list for each plan.

## Features

- Laravel 12 with MySQL or MariaDB
- Laravel UI Bootstrap authentication
- `admin` and `member` roles
- Meal plan CRUD with validation
- Shopping item CRUD with validation
- Admin panel for meal plans, shopping items, and users
- Cascading deletion from a meal plan to its shopping items
- 57 English-only seed food records from the project food catalog
- Spoonacular recipe lookup by seed food name with local fallback
- Clean MVC structure with models, views, controllers, form requests, and middleware

## Requirements

- PHP 8.2 or newer
- Composer 2
- Node.js and npm
- MySQL or MariaDB

## Installation

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `family_meal_planner`, then update the `DB_*` values in `.env`.

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Member | member@example.com | password |

## Optional API Setup

The recipe lookup uses Spoonacular. Add a free key to `.env`:

```env
SPOONACULAR_API_KEY=your_spoonacular_api_key
```

If the key is missing or the API is unavailable, the app returns a local seed suggestion instead of an error.

## Main Routes

| Route | Purpose |
|---|---|
| `/` | Public home page |
| `/meal-plans` | Member meal plan list |
| `/meal-plans/create` | Create a meal plan and use recipe lookup |
| `/shopping-items` | Shopping list |
| `/admin` | Admin dashboard |

## Data Model

- `users`: id, name, email, password, role, timestamps
- `meal_plans`: id, user_id, title, meal_type, cuisine, planned_date, budget, servings, is_cooked, notes, image_path, timestamps
- `shopping_items`: id, meal_plan_id, name, quantity, unit, category, is_bought, timestamps

Relationships:

- `users` has many `meal_plans`
- `meal_plans` has many `shopping_items`

## Testing

```bash
php artisan test
```

## Notes

Do not commit `vendor`, `node_modules`, or a real `.env` file. Keep `.env.example` as the deployment template.
