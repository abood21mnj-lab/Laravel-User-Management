# Laravel and Application Functions Used

## Backend

| Function or method | Location | Purpose | Documentation |
|---|---|---|---|
| `Route::resource` | `routes/web.php` | Registers standard CRUD routes | https://laravel.com/docs/13.x/controllers#resource-controllers |
| `Validator::make` | `UserController@index` | Validates and rejects list query parameters | https://laravel.com/docs/13.x/validation |
| `$request->validate` | `UserController` | Validates request data before persistence | https://laravel.com/docs/13.x/validation#form-request-validation |
| `Rule::unique()->ignore` | `UserController@update` | Allows the current user's unchanged email or phone | https://laravel.com/docs/13.x/validation#forcing-a-unique-rule-to-ignore-a-given-id |
| `where` and `orWhere` | `UserController@index` | Performs prefix search by name or email | https://laravel.com/docs/13.x/queries#where-clauses |
| `orderByDesc` | `UserController@index` | Provides deterministic newest-first ordering | https://laravel.com/docs/13.x/queries#ordering-grouping-limit-and-offset |
| `paginate` | `UserController@index` | Limits large result sets to a page | https://laravel.com/docs/13.x/pagination |
| `withQueryString` | `UserController@index` | Preserves search and filter parameters in pagination links | https://laravel.com/docs/13.x/pagination#displaying-pagination-results |
| Implicit route model binding | `UserController` | Resolves users and returns 404 for missing users | https://laravel.com/docs/13.x/routing#implicit-binding |
| `User::create` and `update` | `UserController` | Persists validated user data with mass-assignment protection | https://laravel.com/docs/13.x/eloquent#inserting-and-updating-models |
| Hashed cast | `app/Models/User.php` | Hashes passwords when assigned and hides them from serialization | https://laravel.com/docs/13.x/eloquent-mutators#attribute-casting |
| `report` | `UserController` | Reports database exceptions while returning a safe message | https://laravel.com/docs/13.x/errors#reporting-exceptions |
| `now` | `UserController@ban` | Records the ban timestamp | https://laravel.com/docs/13.x/helpers#method-now |
| `@csrf` and `@method` | Blade forms | Protects state-changing requests and supports PUT/PATCH/DELETE | https://laravel.com/docs/13.x/blade#forms |

## Frontend

| Function or method | Location | Purpose |
|---|---|---|
| `DOMContentLoaded` | `public/js/app.js` | Starts automatic filter behavior after the page is ready |
| `addEventListener('input')` | `public/js/app.js` | Detects search text changes |
| `setTimeout` | `public/js/app.js` | Debounces search requests by 250ms |
| `requestSubmit` | `public/js/app.js` | Submits the filter form without a search button |
| `addEventListener('change')` | `public/js/app.js` | Applies status and page-size changes immediately |

The frontend uses a small public JavaScript file loaded by the shared Blade
layout. This keeps the current application functional without requiring a
pre-built Vite manifest.

