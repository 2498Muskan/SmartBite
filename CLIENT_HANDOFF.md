# SmartBite — Client Handoff

## Included
- Core PHP pages for the user and admin flows
- MySQL schema and sample recipe data (`database.sql`)
- JSON API (`api/index.php`)
- Optional Python TF-IDF/cosine-similarity recommender (`python/recommend.py`)
- Shared CSS/JavaScript polish and image fallback helper

## Local setup (XAMPP)
1. Back up any existing `C:\xampp\htdocs\SmartBite_Backend` folder.
2. Extract this archive and place `SmartBite_Backend` under `C:\xampp\htdocs\`.
3. Start Apache and MySQL.
4. If this is a fresh installation, import `SmartBite_Backend/database.sql` using phpMyAdmin. **This SQL drops and recreates project tables; do not import it over a database containing data you need to keep.** Back up first.
5. Confirm database credentials in `includes/config.php`.
6. Open `http://localhost/SmartBite_Backend/`.
7. For a local demo admin, follow `README.md` and run `setup.php` only as documented; remove `setup.php` afterward. Change the demo password before any shared or public deployment.

## Python recommender (optional)
From Command Prompt: `cd /d C:\xampp\htdocs\SmartBite_Backend` then `py -m pip install -r python\requirements.txt`. The API can fall back to PHP scoring if Python cannot run. Check the API `engine` value to confirm which recommender was used.

## Before client acceptance
Run these checks in the target XAMPP environment: registration; login/logout; save preferences; search recipes; ingredient search; open recipe details; toggle favorites; submit a review; view recommendation history; admin login and recipe CRUD; analytics; Python recommendation engine (if enabled). Confirm image loading with internet access.

## Current verification status
PHP syntax checks pass for the included PHP files in the build environment. The full application has not been integration-tested against the client's local MariaDB database or browser session. External recipe imagery requires internet access and is best-effort; for reliable offline images, store verified image files locally and set the recipe `image_url` values.

## Security / deployment
This package is for local development/demo handoff and has not undergone a production security audit. Before public hosting, implement and test CSRF protection for state-changing requests, login throttling, secure admin credential management, HTTPS, a least-privilege database user, production error handling, and backup/restore procedures. Never expose setup scripts or demo credentials publicly.
