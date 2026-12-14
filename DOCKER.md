# Run jurobrix on your own computer (Docker)

One command gives you the site, a MySQL database with the tables already loaded,
and a ready-made admin account. Everything stays on your machine.

## 1. Install Docker Desktop (once)

Download Docker Desktop for Windows from https://www.docker.com/products/docker-desktop/
and install it. On Windows 10 it needs WSL 2, which the installer sets up for you
(Windows 10 version 2004 / build 19041 or newer). Restart if it asks, then open
Docker Desktop and wait until it says it is running.

## 2. Start the site

Open PowerShell in this folder (in File Explorer: click the address bar, type
`powershell`, press Enter) and run:

```
docker compose up --build
```

The first run takes several minutes: it downloads images and loads the database.
It is ready when the log goes quiet and mentions Apache "resuming normal operations".

## 3. Open it

Go to **http://www.localhost:8080** in Chrome, Edge or Firefox.
It has to be `www.localhost`, because the site redirects every address to a `www.` one.

Log in with:

- Username: `admin`
- Password: `admin123`

This account only exists on your local copy. Never create it on a real server.

## Everyday commands

| What | Command |
| --- | --- |
| Stop | press `Ctrl+C`, then `docker compose down` |
| Start again | `docker compose up` |
| See errors from the site | `docker compose logs -f web` |
| Wipe the database and start fresh | `docker compose down -v` |
| Database viewer (phpMyAdmin) | `docker compose --profile tools up`, then http://localhost:8081, user `jurobrix`, password `jurobrix_dev_only` |

Your code is shared live with the container, so edit files normally and refresh the page.

## What does not work here

- **Avatar and item rendering, and hosting games.** These call a separate game-server
  service over the network (the `RCC` pieces in `api/web/RCCAPI.php` and
  `Assemblies/`). That service is not part of this setup, so thumbnails are
  placeholders and you cannot start a game server.
- **The hardcoded domain.** `api/web/config.php` sets `$domain` to a production hostname,
  which affects asset URLs in some generated files.
- **Discord notifications** are off unless you set `DISCORD_WEBHOOK_URL` in `docker-compose.yml`.
- **reCAPTCHA** uses Google's public test keys, which always pass.

## Safety notes

The passwords and keys in `docker-compose.yml` are for local development only.
The site and database ports are bound to `127.0.0.1`, so other computers cannot reach them.
