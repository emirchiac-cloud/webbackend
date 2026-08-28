<?php 
$html="

    <form method='POST' action=''>
    <label> Enter Total Bill Amount </label><br>
    <input name='bill' type='number' step='0.01'>
    
    <br>
    
    <label> Enter Tip Percentage </label><br>
    <input name='tip' type='number' step='1'>
    
    <br>
    
    <label> Enter Number of People </label><br>
    <input name='people' type='number' step='1'>
    
    <br>
    
    <button name='calculate' type='submit'>
    split the bill
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["bill"])){
    
    $bill = $_POST["bill"];
    $tipPercent = $_POST["tip"];
    $people = $_POST["people"];
    
    $tipAmount = $bill * ($tipPercent / 100);
    $grandTotal = $bill + $tipAmount;
    $perPerson = $grandTotal / $people;
    
    $formattedTip = number_format($tipAmount, 2);
    $formattedTotal = number_format($grandTotal, 2);
    $formattedPerPerson = number_format($perPerson, 2);
    
    echo "Total Tip: \$$formattedTip | Grand Total: \$$formattedTotal | Each person pays: \$$formattedPerPerson";
    
}
?>