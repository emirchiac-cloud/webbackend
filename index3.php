<?php 


 $html="
    
    <label> Enter a date </label><br>
    <input name='date1' type='date'>
    
    <br>
    
    
    
    <button name='print' type='submit'>
    print what day date falls on
    </button>
    
   
    

    
    
    </form>
    
    ";
echo $html;

if(isset($_POST["date"])){
    
    $date=$_POST["date"];
    


    
    
    echo"Day it falls on is $date";
    
}

?>