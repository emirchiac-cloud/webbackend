<?php 
$html="

    <form method='POST' action=''>
    <label> Enter Target Date </label><br>
    <input name='date1' type='date'>
    
    <br>
    
    <button name='check' type='submit'>
    check if weekday or weekend
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["date1"])){
    
    $target=$_POST["date1"];
    
    $dDate = new DateTime($target);
    $dayName = $dDate->format("l");
    $formattedDate = $dDate->format("F j, Y");
    $dayNumber = $dDate->format("N");
    
    if($dayNumber >= 1 && $dayNumber <= 5){
        echo "$formattedDate is a $dayName, which means it is a Workday!";
    } else {
        echo "$formattedDate is a $dayName, so it is the Weekend!";
    }
    
}
?>