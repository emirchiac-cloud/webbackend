<?php

echo "What Day Was It?";

echo '<form method="POST" action="">
        <label for="selected_date">Pick a date:</label>
        <input type="date" id="selected_date" name="selected_date" required>
        <button type="submit">Find Day</button>
      </form>';

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["selected_date"])) {

    $dateInput = $_POST["selected_date"];

    $date = new DateTime($dateInput);

    $dayName = $date->format("l");
    $formattedDate = $date->format("F j, Y");

    echo "$formattedDate fell on a $dayName.";
}
?>