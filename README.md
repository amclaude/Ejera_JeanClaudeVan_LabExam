# Plotline

A small PHP login and registration system. It uses OOP, PDO, and SQLite.

## Links

- Figma design: https://www.figma.com/design/1yJ5nQsp6Xx4AlKUgoEc4t/Auth-Page-Design?node-id=0-1&t=MlaIy81duGXlRRaN-1
- Screen recording: [docs/screen-recording.mp4](docs/screen-recording.mp4)

## Requirements

- PHP 8.1 or newer
- PHP extensions: `pdo_sqlite`

## Run

```bash
php -S 127.0.0.1:8000 -t public
```

Open http://127.0.0.1:8000. The database file `storage/app.sqlite` is created on first use.

## Pages

| Page | File | Purpose |
| --- | --- | --- |
| Register | `public/register.php` | Create an account |
| Log in | `public/login.php` | Start a session |
| Home | `public/home.php` | Shows the user name |
| Log out | `public/logout.php` | Ends the session |

## Structure

```
./
  app/
    Database/          PDO connection and table setup
    Repositories/      UserRepository (database queries)
    Validators/        Validator, RegisterValidator, LoginValidator
    Support/           helpers, Session, CSRF token
  bootstrap/           app.php: autoload and session start
  resources/views/     HTML templates
  public/              web root: pages and style.css
  storage/             SQLite file (ignored by git)
```

## Validation

Registration:

- Full name: required, 2 to 60 characters, letters, spaces, `.`, `'`, `-`.
- Email: required, valid format, 254 characters or fewer, not already registered.
- Password: required, 8 to 72 characters, at least one letter and one number.
- Confirm password: required, must match the password.

Login:

- Email: required, valid format.
- Password: required.
- Wrong credentials show one message. It does not say which field was wrong.

## Security

- Passwords use `password_hash()` and `password_verify()`.
- Queries use PDO prepared statements.
- Output uses `htmlspecialchars()` through `e()`.
- Forms use a CSRF token.
- The session ID changes after login.
