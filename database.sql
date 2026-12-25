CREATE DATABASE IF NOT EXISTS smartbite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartbite;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS recommendation_history;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS user_preferences;
DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(80) NOT NULL,
 last_name VARCHAR(80) NOT NULL DEFAULT '',
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 phone VARCHAR(40) DEFAULT '',
 location VARCHAR(120) DEFAULT '',
 about TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE recipes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(180) NOT NULL,
 cuisine VARCHAR(80) NOT NULL DEFAULT 'Indian',
 meal_type VARCHAR(40) NOT NULL DEFAULT 'Dinner',
 diet VARCHAR(40) NOT NULL DEFAULT 'Vegetarian',
 ingredients TEXT NOT NULL,
 calories INT NOT NULL DEFAULT 0,
 price DECIMAL(8,2) NOT NULL DEFAULT 0,
 cooking_time INT NOT NULL DEFAULT 30,
 spice_level VARCHAR(30) NOT NULL DEFAULT 'Medium',
 instructions TEXT NOT NULL,
 image_url VARCHAR(500) DEFAULT '',
 created_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FULLTEXT KEY recipe_search (name, ingredients, instructions),
 FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE user_preferences (
 user_id INT PRIMARY KEY,
 diet VARCHAR(40) DEFAULT 'Vegetarian',
 cuisine VARCHAR(80) DEFAULT 'Any Indian',
 meal VARCHAR(40) DEFAULT 'Any Meal',
 budget DECIMAL(8,2) DEFAULT 100,
 calories VARCHAR(40) DEFAULT 'Below 400',
 spice VARCHAR(30) DEFAULT 'Medium',
 ingredients TEXT,
 cooking_time VARCHAR(40) DEFAULT 'Any',
 servings INT DEFAULT 2,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE favorites (
 user_id INT NOT NULL,
 recipe_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(user_id, recipe_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
);
CREATE TABLE recommendation_history (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 recipe_id INT NOT NULL,
 score DECIMAL(7,5) DEFAULT 0,
 reason VARCHAR(255) DEFAULT '',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
);
CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 recipe_id INT NOT NULL,
 rating TINYINT NOT NULL,
 review_text TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY one_review_per_user (user_id, recipe_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
);

-- Demo admin. Password: Admin@123 (the hash is generated at first login/setup by install.php if needed)
INSERT INTO recipes (name,cuisine,meal_type,diet,ingredients,calories,price,cooking_time,spice_level,instructions,image_url) VALUES
('Vegetable Dosa','South Indian','Breakfast','Vegetarian','rice, urad dal, onion, carrot, capsicum, oil',280,50,20,'Medium','Soak and grind rice and urad dal. Ferment the batter. Spread on a hot pan, add vegetables, cook until crisp and serve.',''),
('Paneer Butter Masala','North Indian','Dinner','Vegetarian','paneer, tomato, onion, butter, cream, spices',420,140,35,'Medium','Cook onion and tomato with spices. Blend into a smooth gravy. Add paneer, butter and cream, simmer and serve.',''),
('Tomato Rice','South Indian','Lunch','Vegetarian','rice, tomato, onion, ginger, garlic, spices',330,45,25,'Medium','Temper spices, sauté onion and tomato, add washed rice and water, then cook until fluffy.',''),
('Egg Bhurji','North Indian','Breakfast','Eggetarian','egg, onion, tomato, chilli, coriander',290,55,15,'Medium','Sauté onion, tomato and chilli. Add beaten eggs and scramble until cooked. Finish with coriander.',''),
('Chana Masala','North Indian','Lunch','Vegan','chickpeas, tomato, onion, ginger, garlic, spices',360,70,30,'Medium','Cook chickpeas until tender. Prepare a spiced onion-tomato masala, add chickpeas and simmer.',''),
('Vegetable Pulao','North Indian','Lunch','Vegetarian','rice, carrot, peas, beans, onion, spices',390,65,30,'Medium','Sauté whole spices and vegetables, add rice and water, cover and cook until done.',''),
('Masala Idli','South Indian','Snacks','Vegetarian','idli, onion, tomato, curry leaves, mustard seeds',240,35,15,'Medium','Cube idlis. Temper mustard seeds and curry leaves, sauté onion and tomato, toss idli cubes with spices.',''),
('Palak Paneer','North Indian','Dinner','Vegetarian','spinach, paneer, onion, tomato, garlic',380,120,30,'Medium','Blanch and blend spinach. Cook onion, tomato and garlic, add spinach and paneer, then simmer.',''),
('Lemon Rice','South Indian','Lunch','Vegan','rice, lemon, peanuts, curry leaves, turmeric',300,35,15,'Medium','Prepare a tempering with mustard seeds, peanuts and curry leaves. Mix with cooked rice, turmeric and lemon juice.',''),
('Oats Upma','South Indian','Breakfast','Vegan','oats, carrot, peas, onion, mustard seeds',260,40,15,'Medium','Temper mustard seeds, sauté vegetables, add oats and water, cook until soft and fluffy.',''),
('Mango Lassi','Any Indian','Dessert','Vegetarian','mango, yogurt, milk, cardamom',220,45,5,'Low','Blend ripe mango with yogurt, milk and cardamom until smooth. Serve chilled.',''),
('Andhra Tomato Pappu','Andhra','Lunch','Vegetarian','toor dal, tomato, onion, green chilli, turmeric',340,50,30,'Medium','Pressure cook dal with tomato and turmeric. Mash, simmer with seasoning and serve with rice.','');
