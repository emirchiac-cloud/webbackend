<?php 


 $html="
    
    <form method='POST' action=''>
    <label> Enter Event Name </label><br>
    <input name='name' type='string'>
    <br>
    <label> Enter todays date </label><br>
    <input name='date1' type='date'>
    
    <br>
    
    <label> Enter Event date </label><br>
    <input name='date2' type='date'><br>
    
    
    <button name='print' type='submit'>
    print how many days are left
    </button>
    
   
    

    
    
    </form>
    
    ";
echo $html;

if(isset($_POST["name"])){
    
   $name=$_POST["name"];
    $start=$_POST["date1"];
    $finish=$_POST["date2"];
    
    

$dStart = new DateTime($start);
$dEnd  = new DateTime($finish);
$dDiff = $dStart->diff($dEnd);


    
    
    echo"Days remaining till the even are $dDiff->days";
    
}

?>