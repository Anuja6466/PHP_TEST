
<?php
include "db.php";

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=restaurant.csv");

$output = fopen("php://output", "w");

fputcsv($output, array("dish_name", "category", "food_type", "price", "available_date", "description"));

$result = $conn->query("SELECT dish_name, category, food_type, price, available_date, description FROM menu");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>
