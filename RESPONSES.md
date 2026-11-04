# Response Design

## Centralized messages

All success and failure messages are stored in the session and rendered in one
place by `resources/views/partials/alerts.blade.php`. Validation errors are
shown in the shared alert and beside the related form field.

## Operation behavior

| Operation | Success response | Failure response |
|---|---|---|
| Create | Redirect to `users.index` with `User created successfully.` | Return to the create form with old input and validation or database error |
| List | Render `users.index` with users and active filters | Redirect to `users.index` with `Invalid search or pagination parameters.` |
| Show | Render `users.show` without the password | Render the custom 404 page when the user is missing |
| Edit | Render `users.edit` | Render the custom 404 page when the user is missing |
| Update | Redirect to `users.show` with `User updated successfully.` | Return to the edit form with old input and validation or database error |
| Delete | Redirect to `users.index` with `User deleted successfully.` | Redirect to `users.index` with a safe failure message |
| Ban | Redirect to `users.show` with `User banned successfully.` | Return to details with validation or operation failure |
| Unban | Redirect to `users.show` with `User unbanned successfully.` | Return to details when the user is not banned or the operation fails |

## Form and frontend behavior

- All state-changing forms use CSRF protection.
- The delete, ban, and unban actions require confirmation in the interface.
- Search submits automatically 250ms after typing stops.
- Status and page-size changes submit immediately.
- Search, status, page size, and page number are preserved during pagination.
- Pagination displays only `Previous` and `Next`; page numbers and arrow icons
  are intentionally hidden.
- The search matches the beginning of the name or email.
- Password fields are never repopulated after a failed request.

## Environment file

The real `.env` file is not part of the submission. It is local runtime
configuration and is ignored by Git. The submitted configuration template is
`.env.example`, which contains no real credentials.
