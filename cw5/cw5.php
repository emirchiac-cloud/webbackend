<?php 
$html="

    <form method='POST' action=''>
    <label> Enter Your Birth Year </label><br>
    <input name='year' type='number' min='1900' max='2025'>
    
    <br>
    
    <button name='check' type='submit'>
    check my year
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["year"])){
    
    $year = $_POST["year"];
    
    if($year % 4 == 0 && ($year % 100 != 0 || $year % 400 == 0)){
        $leapMessage = "$year was a Leap Year!";
    } else {
        $leapMessage = "$year was not a Leap Year.";
    }
    
    if($year >= 1997 && $year <= 2012){
        $generation = "Gen Z";
    } elseif($year >= 1981 && $year <= 1996){
        $generation = "Millennial";
    } elseif($year >= 1965 && $year <= 1980){
        $generation = "Gen X";
    } elseif($year >= 1946 && $year <= 1964){
        $generation = "Baby Boomer";
    } else {
        $generation = "an unlisted";
    }
    
    echo "$leapMessage Based on your birth year, you belong to the $generation generation.";
    
}
?>