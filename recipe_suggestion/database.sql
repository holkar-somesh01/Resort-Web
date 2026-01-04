-- Create Database
CREATE DATABASE IF NOT EXISTS recipe_db;
USE recipe_db;

-- Create Recipes Table
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL
);

-- Insert Sample Recipes
INSERT INTO recipes (title, ingredients, instructions, image) VALUES
('Pasta', 'pasta, tomato, garlic, olive oil, salt', 
 '1. Bring a large pot of salted water to a boil. 
  2. Add pasta and cook until al dente, then drain and set aside. 
  3. Heat olive oil in a pan over medium heat. 
  4. Add minced garlic and sauté until fragrant. 
  5. Add chopped tomatoes and cook for 5-7 minutes until soft. 
  6. Toss the cooked pasta into the sauce, mix well, and serve hot.', 
  NULL),

('Omelette', 'egg, salt, butter, onion', 
 '1. Crack the eggs into a bowl and whisk them with a pinch of salt. 
  2. Finely chop the onion. 
  3. Heat butter in a non-stick pan over medium heat. 
  4. Add chopped onion and sauté until translucent. 
  5. Pour the beaten eggs into the pan and let them set for a few seconds. 
  6. Gently fold the omelette in half and cook for another minute before serving.', 
  NULL),

('Salad', 'lettuce, tomato, cucumber, olive oil', 
 '1. Wash and dry all vegetables thoroughly. 
  2. Chop the lettuce into bite-sized pieces. 
  3. Dice the tomato and cucumber into small chunks. 
  4. In a large bowl, combine the lettuce, tomato, and cucumber. 
  5. Drizzle with olive oil and toss gently to coat. 
  6. Serve fresh as a side or light meal.', 
  NULL),

('Chicken Curry', 'chicken, tomato, onion, garlic, spices, oil', 
 '1. Heat oil in a large pan over medium heat. 
  2. Add chopped onions and sauté until golden brown. 
  3. Add minced garlic and cook for another minute. 
  4. Stir in the spices (such as turmeric, cumin, and chili powder) and mix well. 
  5. Add the chicken pieces and cook until browned on all sides. 
  6. Pour in chopped tomatoes, cover, and simmer for 20-25 minutes until the chicken is tender. Serve hot.', 
  NULL),

('Garlic Bread', 'bread, garlic, butter, parsley', 
 '1. Preheat the oven to 375°F (190°C). 
  2. Melt butter in a small bowl and mix in minced garlic. 
  3. Slice the bread and spread the garlic butter evenly on each piece. 
  4. Sprinkle chopped parsley on top for extra flavor. 
  5. Place the bread on a baking sheet and bake for 10-12 minutes. 
  6. Remove from the oven and serve warm.', 
  NULL),

('Smoothie', 'banana, milk, yogurt, honey', 
 '1. Peel the banana and cut it into slices. 
  2. Add the banana slices to a blender. 
  3. Pour in the milk and add the yogurt. 
  4. Drizzle honey over the ingredients for sweetness. 
  5. Blend on high speed until smooth and creamy. 
  6. Pour into a glass and serve immediately.', 
  NULL);
