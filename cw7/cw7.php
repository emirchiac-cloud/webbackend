<?php 
$html="

    <form method='POST' action=''>
    <label> Enter A New Password </label><br>
    <input name='password' type='password'>
    
    <br>
    
    <button name='submit' type='submit'>
    set password
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["password"])){
    
    $password = $_POST["password"];
    
    if(strlen($password) < 8){
        echo "Password is too short! Must be at least 8 characters.";
    } else {
        
        $expireDate = new DateTime();
        $expireDate->modify('+90 days');
        $formattedExpire = $expireDate->format("F j, Y");
        
        echo "Password set successfully! Your password will expire on $formattedExpire.";
        
    }
    
}
?>