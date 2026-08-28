<?php 
$html="

    <form method='POST' action=''>
    <label> Enter Items (comma-separated) </label><br>
    <input name='items' type='text' placeholder='Apples, Bread, Milk, Eggs'>
    
    <br>
    
    <label> Enter Price Per Item </label><br>
    <input name='price' type='number' step='0.01'>
    
    <br>
    
    <button name='calculate' type='submit'>
    calculate total
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["items"])){
    
    $itemsInput = $_POST["items"];
    $pricePerItem = $_POST["price"];
    
    $itemsArray = explode(",", $itemsInput);
    $itemCount = count($itemsArray);
    
    $subtotal = $itemCount * $pricePerItem;
    $tax = $subtotal * 0.08;
    $total = $subtotal + $tax;
    
    $formattedTotal = number_format($total, 2);
    
    echo "You bought $itemCount items. Total cost (with 8% tax): \$$formattedTotal";
    
}
?>