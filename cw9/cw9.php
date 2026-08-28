<?php 
$html="

    <form method='POST' action=''>
    <label> Enter Participant Names (comma-separated) </label><br>
    <input name='names' type='text' placeholder='Alice, Bob, Charlie, Diana'>
    
    <br>
    
    <button name='draw' type='submit'>
    pick a winner
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["names"])){
    
    $namesInput = $_POST["names"];
    
    $namesArray = explode(",", $namesInput);
    
    $winnerIndex = array_rand($namesArray);
    $winner = trim($namesArray[$winnerIndex]);
    
    $drawTime = date("F j, Y \a\\t g:i A");
    
    echo "Winner: $winner! (Drawn on $drawTime)";
    
}
?>