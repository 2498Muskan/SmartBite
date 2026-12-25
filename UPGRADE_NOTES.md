# SmartBite Project Upgrade Notes

## Included in this upgrade
- A shared visual polish stylesheet that preserves the existing lavender/purple + mint theme while improving focus states, card hover feedback, reduced-motion support, and responsive layouts.
- A shared JavaScript helper on the main PHP pages that enables lazy loading for content images and attempts dish-related photo loading in recipe cards that currently show emoji/placeholders or whose image URL fails.
- Accessibility improvements including a skip-to-main-content link and visible keyboard focus.
- Updated `recipe-details.php` from the PDO-compatible corrected version.
- Existing database SQL and configuration are retained; no database migration is required for these shared enhancements.

## Install
1. Back up your current `SmartBite_Backend` folder.
2. Extract this archive so that the `SmartBite_Backend` folder is placed at `C:\xampp\htdocs\SmartBite_Backend`.
3. Keep your existing database named `smartbite` and verify `includes/config.php` credentials if your MySQL root user has a password.
4. Start Apache and MySQL in XAMPP, then open `http://localhost/SmartBite_Backend/`.
5. Use Ctrl+F5 to refresh cached CSS/JavaScript.

## Important notes
- Dish-related photos use an external public image service and require internet access. Image matching is best-effort, not a guarantee of an exact photo for every recipe. For a production deployment, store verified, licensed image URLs in the recipe records or locally in `assets/images/`.
- PHP files were syntax-checked, but this package has not been integration-tested against your local MariaDB data, accounts, or browser environment.
- Your database schema and existing authentication code were not intentionally redesigned. Advanced features such as persistent meal planning, nutrition calculations, ratings workflows, and a true AI model need their own verified database/API integration and should not be represented as complete solely by a visual refresh.
