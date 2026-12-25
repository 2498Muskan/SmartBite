# SmartBite — PHP + MySQL + Python recommendations

This is the SmartBite project package built around the supplied HTML/CSS/JavaScript frontend. It includes Core PHP pages and JSON API, MySQL schema with sample recipes, and an optional Python TF-IDF/cosine-similarity recommendation engine.

## Requirements
- XAMPP with Apache, MySQL, PHP PDO MySQL, and `mbstring` enabled
- Python 3.10+ for the full ML recommender (the site has a PHP fallback)
- Internet access only for Google Fonts / Font Awesome / remote recipe imagery referenced by the existing UI

## Install on Windows / XAMPP
1. Extract the ZIP.
2. Copy the `SmartBite_Backend` folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin/`, click **Import**, select `SmartBite_Backend/database.sql`, and run the import. The SQL creates the `smartbite` database and inserts 12 sample recipes. Each seed row supplies all 11 specified columns.
5. If your MySQL root account has a password, edit `includes/config.php` and update `DB_PASS`.
6. Visit `http://localhost/SmartBite_Backend/setup.php` once to create the demo admin. Then delete `setup.php` from the project folder.
7. Open `http://localhost/SmartBite_Backend/index.php`.

## Demo administrator (local development only)
- Email: `admin@smartbite.local`
- Password: `Admin@123`

Change the demo password before any shared deployment. This package does not provide a public hosting-ready password reset flow. Do not expose demo credentials or leave setup.php available on a public server.

## Enable Python TF-IDF + cosine similarity
Open Command Prompt and run:

```bat
cd /d C:\xampp\htdocs\SmartBite_Backend
py --version
py -m pip install -r python\requirements.txt
```

The recommendation API uses the Windows `py` launcher by default. If your Python installation is elsewhere or Apache cannot locate it, set a Windows environment variable named `SMARTBITE_PYTHON` to the full path of `python.exe`, then restart Apache. Example path format:

`C:\Users\YOUR_USER\AppData\Local\Programs\Python\Python314\python.exe`

The API response for `action=recommend` includes an `engine` field. It reports `Python TF-IDF + cosine similarity` when the Python module runs, or `PHP fallback` when it cannot. Install dependencies into the same Python interpreter selected by `SMARTBITE_PYTHON`.

## Main pages
- `index.php` — public landing page
- `register.php`, `login.php` — account flows
- `dashboard.php`, `preferences.php`, `recommendations.php`
- `search-recipe.php`, `ingredients.php`, `recipe-details.php`
- `favorites.php`, `history.php`, `reviews-ratings.php`, `profile.php`
- `admin-login.php`, `admin-dashboard.php`, `admin-recipes.php`, `add-recipe.php`, `edit-recipe.php`, `admin-analytics.php`

## Database tables
`users`, `recipes`, `user_preferences`, `favorites`, `recommendation_history`, and `reviews`.

## Troubleshooting
- **404:** The URL folder name must match the folder under `htdocs`.
- **Database error:** Import `database.sql` and confirm credentials in `includes/config.php`.
- **Blank page / HTTP 500:** Review `C:\xampp\apache\logs\error.log`; confirm PDO MySQL and mbstring are enabled.
- **Python requirements file not found:** First `cd /d C:\xampp\htdocs\SmartBite_Backend`, then run `py -m pip install -r python\requirements.txt`.
- **Python unavailable:** The PHP fallback remains available; check the `engine` field from the recommendation API.
- **Homepage blank content:** `.reveal` content is visible by default, so failed scroll-animation JavaScript will not hide the hero/sections.
- **Admin login:** Run setup.php once after importing the database, then delete setup.php.

## Security checks and deployment notes
- Passwords use PHP `password_hash()` / `password_verify()`.
- Database writes use prepared statements in the API.
- Session cookies use HttpOnly, SameSite=Lax, strict session mode, and Secure when HTTPS is active.
- Directory listing is disabled; direct web access to the SQL file, includes, and Python source folder is denied by Apache `.htaccess`.
- This is a local development project, not a production-audited application. Before public deployment, add CSRF protection for all state-changing actions, login throttling, email verification/password reset, admin password management, strict input/content-security policies, HTTPS, and a production database user with least privilege.
