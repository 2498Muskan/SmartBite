# 🍽️ SmartBite AI – Intelligent Food Recommendation System

SmartBite AI is a web-based food recommendation system designed to help users discover recipes based on their food preferences, available ingredients, dietary requirements and budget.

The project combines a responsive web interface, a Core PHP backend, a MySQL database and a Python-based machine learning recommendation engine. It uses TF-IDF Vectorization and Cosine Similarity to identify relevant recipes without relying on paid AI APIs or external food APIs.

## ✨ Features

### User Module
- Browse recipes and view food details.
- Explore food categories and dietary options.
- Get personalized food recommendations.
- Search for recipes using available ingredients.
- View recipe images and cooking information.
- Access a responsive interface on desktop and mobile.

### Admin Module
- Admin login and dashboard.
- Manage recipe information.
- Add, update and delete food records.
- View food and recipe statistics using Chart.js.

### AI Recommendation Module
- Text preprocessing using Python.
- TF-IDF feature extraction.
- Cosine Similarity for recipe matching.
- Recommendations based on ingredients and food preferences.
- Local processing without paid AI APIs.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Frontend interactions |
| Core PHP | Backend and database operations |
| MySQL | Data storage |
| Python | Recommendation engine |
| Pandas | Dataset processing |
| Scikit-learn | TF-IDF and similarity calculations |
| Chart.js | Dashboard charts |
| XAMPP | Local Apache and MySQL environment |
| phpMyAdmin | Database management |

## 🎨 User Interface

SmartBite uses a mint green and soft lavender color palette with clean typography, responsive layouts and a food-focused design.

## 🏗️ System Architecture

```text
User / Admin
     |
     v
HTML, CSS and JavaScript
     |
     v
Core PHP Backend
     |
     +----------> MySQL Database
     |
     +----------> Python Recommendation Engine
                         |
                         v
                 TF-IDF + Cosine Similarity
                         |
                         v
                 Recommended Recipes
```

## 🧠 How the Recommendation System Works

1. The user provides food preferences or available ingredients.
2. Recipe information is prepared for text processing.
3. TF-IDF converts recipe text into numerical vectors.
4. Cosine Similarity measures how closely the recipes match the input.
5. Recipes are ranked by relevance.
6. The application displays the recommended recipes.

### Example

**Available ingredients:** Rice, onion and tomato.

**Possible recommendation:** Tomato Rice.

The system compares the input with recipe information to identify suitable matches.

## 📂 Project Structure

The main components of the project are:

```text
SmartBite_Backend/
├── Frontend pages (HTML, CSS, JavaScript)
├── Backend scripts (PHP)
├── Python recommendation module
├── Recipe dataset
├── MySQL database scripts
├── Assets and images
└── README.md
```

## ⚙️ Prerequisites

- XAMPP with Apache and MySQL
- PHP (included with XAMPP)
- Python 3
- pip
- A modern web browser
- Git (optional)

## 🗄️ Database Management

MySQL is used to store and manage application data, including recipe details and administrator information. phpMyAdmin can be used to inspect and update the database during local development.

## 🔒 Configuration Notes

- Do not commit real database passwords or API secrets to GitHub.
- Use a dedicated database account and strong password for deployment.
- Keep administrator credentials private.
- Verify that the PHP and Python components are configured to communicate correctly.

## 📸 Screenshots

Add screenshots of the following pages to the repository:

- Home page
- Recipe browsing page
- Food recommendation results
- Admin login
- Admin dashboard

## 🔮 Future Enhancements

- More advanced personalized recommendations
- Nutritional analysis
- Multilingual support
- Meal planning
- Improved ingredient matching
- Cloud deployment
