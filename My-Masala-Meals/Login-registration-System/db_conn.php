<?php

$sname= getenv('DB_HOST') ?: "localhost";
$unmae= getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";

$db_name = getenv('DB_NAME') ?: "food_recipe_db";

$conn = mysqli_connect($sname, $unmae, $password, $db_name);

if (!$conn) {
	echo "Connection failed!";
}