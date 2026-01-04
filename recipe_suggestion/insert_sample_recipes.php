<?php include 'db_config.php'; ?>

<?php
$sql = "INSERT INTO recipes (title, ingredients, instructions, image) VALUES
('Pasta', 'pasta, tomato, garlic, olive oil, salt', 'Boil pasta, cook tomatoes with garlic, mix.', ''),
('Omelette', 'egg, salt, butter, onion', 'Beat eggs, cook in butter with onion.', ''),
('Salad', 'lettuce, tomato, cucumber, olive oil', 'Chop veggies, mix with olive oil.', '')";

if ($conn->query($sql) === TRUE) {
    echo "Sample recipes inserted!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>