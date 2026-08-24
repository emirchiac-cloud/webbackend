<?php 


 $html="
    
    <form method='POST' action=''>
    <label> Enter Name </label><br>
    <input name='name' type='string'>
    <br>
    <label> Enter DOB </label><br>
    <input name='date' type='date'><br>
    
    
    <button name='print' type='submit'>
    print
    </button>
    
   
    

    
    
    </form>
    
    ";
echo $html;

if(isset($_POST["name"])){
    
   $name=$_POST["name"];
    $dob=$_POST["date"];
    $date=new DateTime($dob);
        $today=new DateTime('today');
    $diff=$date->diff($today);
    
    echo"hi lol $name your age is $diff->y";
    
}

?>