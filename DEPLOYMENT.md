# JUROBRIX deployment notes

JUROBRIX is a legacy Roblox-style revival project. Keep the existing page layout and game-era behavior intact when making changes.

## Before going live

1. Create a new, empty MySQL database and a database user with access only to that database.
2. Import `database/fresh.sql` into that empty database. **This script drops tables with matching names. Never import it into a database that contains data you need.**
3. Configure the environment variables below in the hosting control panel. Do not commit a real `.env` file or paste passwords into source code.
4. Make sure the web server uses HTTPS and points its document root at the project root.
5. Confirm that the PHP runtime has PDO MySQL, MySQLi, OpenSSL, JSON, and the extensions required by the bundled application.
6. Configure the reCAPTCHA keys before enabling public registration.
7. Test registration, login, logout, avatar thumbnails, catalog browsing, inventory, messaging, and game joining on a staging copy before opening the site.

## Environment variables

Required database settings:

- `JUROBRIX_DB_HOST`
- `JUROBRIX_DB_NAME`
- `JUROBRIX_DB_USER`
- `JUROBRIX_DB_PASSWORD`

Required for public registration with reCAPTCHA:

- `JUROBRIX_RECAPTCHA_SITE_KEY`
- `JUROBRIX_RECAPTCHA_SECRET_KEY`

Optional Discord notifications:

- `JUROBRIX_DISCORD_WEBHOOK_URL`

The application does not automatically load `.env` files. Set variables using the hosting provider's environment/secrets interface or a private server-level configuration.

## Fresh database notes

`database/fresh.sql` creates the legacy application tables without importing old user accounts, sessions, inventory, messages, or forum content. It keeps only the basic badge/category seed records and a default online site setting. This is a clean starting dataset, not a complete schema redesign. The application still has legacy queries and should be migrated table-by-table with backups and compatibility tests.

## Security notes

- The old hardcoded maintenance bypass endpoint is disabled. Change the `sitesettings.offline` value through the database when intentionally taking the site offline or bringing it back.
- Discord webhook credentials that were previously committed in source must be revoked and replaced in Discord. Removing a token from the latest file does not remove it from Git history.
- Database connection failures are logged server-side and no longer display raw connection details to visitors.
- Use HTTPS in production so the session cookie receives the Secure attribute.
- Keep database backups private and test restores before major schema changes.

## Current limitations

This repository is a large legacy application with many PHP endpoints and no discovered automated test suite or Composer manifest. Some routes still use older database patterns and need individual review. A clean database alone does not make every feature production-ready. Complete the remaining audit on a staging environment before inviting users.
