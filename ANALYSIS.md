# User Management System - Current Analysis

## 1. Customer and Goal

The company has thousands of users and needs a simple dashboard for Reem,
who is not a programmer. The backend therefore focuses on predictable CRUD
operations, clear validation, separate ban actions, safe password handling,
and consistent responses.

The interface is a server-rendered Blade application. Search and filter
controls submit automatically so Reem does not need to press a search button.

## 2. User Data

| Field | Type | Required | Description |
|---|---|---|---|
| id | BIGINT | Yes | Unique user identifier |
| name | VARCHAR(100) | Yes | User name |
| email | VARCHAR(255) | Yes | Unique email address |
| phone | VARCHAR(30) | Yes | Unique phone number |
| password | VARCHAR(255) | Yes | Stored through Laravel's hashed cast |
| status | VARCHAR | Yes | `active` or `banned` |
| ban_reason | TEXT | No | Current ban reason |
| banned_at | TIMESTAMP | No | Current ban date and time |
| created_at | TIMESTAMP | Automatic | Creation date |
| updated_at | TIMESTAMP | Automatic | Last update date |

The base Laravel migration creates the users table. A follow-up migration adds
the phone and ban-related fields without creating the table a second time.
Email and phone have database-level unique indexes.

## 3. Backend Rules and Validation

### User fields

- `name`: required, string, maximum 100 characters.
- `email`: required, valid email, maximum 255 characters, unique.
- `phone`: required, string, maximum 30 characters, limited to digits, spaces,
  `+`, `-`, and parentheses, and unique.
- `password`: required on creation, minimum 8 characters, optional on update.
- Empty update passwords are removed from the update payload, preserving the
  existing password.

During update, the current user's own email and phone are allowed through
`Rule::unique(...)->ignore($user->id)`.

### Ban operations

Ban and unban are separate routes, not fields in the normal edit form.

- Ban requires a reason with a maximum length of 1000 characters.
- An already banned user cannot be banned again.
- An active user cannot be unbanned.
- Ban sets `status`, `ban_reason`, and `banned_at`.
- Unban sets `status` to `active` and clears the current ban data.

### Search, filters, and pagination

- Search is performed against the beginning of `name` or `email`.
- Search input submits automatically after a 250ms pause while typing.
- Status values are `all`, `active`, and `banned`.
- Changing status or page size submits automatically.
- Allowed page sizes are 10, 20, and 50; invalid values are rejected.
- Unknown query parameters are rejected.
- Results are ordered by newest `created_at`, then newest `id`.
- `withQueryString()` preserves filters while changing pages.

## 4. Routes and Operations

| Method | URL | Operation |
|---|---|---|
| GET | `/users` | List users |
| GET | `/users/create` | Show create form |
| POST | `/users` | Store user |
| GET | `/users/{user}` | Show user |
| GET | `/users/{user}/edit` | Show edit form |
| PUT/PATCH | `/users/{user}` | Update user |
| DELETE | `/users/{user}` | Delete user |
| POST | `/users/{user}/ban` | Ban user |
| PATCH | `/users/{user}/unban` | Unban user |

Implicit route model binding returns the custom 404 page when a user does not
exist. The dashboard intentionally has no authentication requirement because
that is the assignment assumption.

## 5. Response Decisions

- Create: redirect to the list with a success message.
- Update: redirect to user details with a success message.
- Delete: redirect to the list with a success message.
- Ban/unban: redirect to user details with a success message.
- Validation failure: return to the originating form with old input and
  validation errors. Passwords are never returned as old input.
- Invalid list query: redirect to the list with an error message.
- Database write failure: report the query exception and show a safe,
  user-friendly error message.
- Missing user: render the custom 404 page.

Success, failure, and validation messages are rendered centrally through
`resources/views/partials/alerts.blade.php`.

## 6. Security Decisions

- Passwords use Laravel's `hashed` cast and are hidden from serialization.
- Blade escaped output is used for user data.
- All state-changing forms include CSRF protection.
- Mass assignment is restricted with `$fillable`.
- Validation is applied before persistence.
- Database unique constraints protect email and phone if application-level
  validation is bypassed.
- The real `.env` file is local-only and must not be submitted. Submit
  `.env.example` instead.

## 7. Test Coverage

Feature tests cover:

- user creation and password hashing;
- update uniqueness rules;
- ban and unban state transitions;
- invalid filters and page sizes;
- prefix search behavior;
- password privacy;
- the root redirect.

