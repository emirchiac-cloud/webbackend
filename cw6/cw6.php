<?php 
$html="

    <form method='POST' action=''>
    <label> Paste Your Paragraph Below </label><br>
    <textarea name='paragraph' rows='6' cols='50'></textarea>
    
    <br>
    
    <button name='analyze' type='submit'>
    analyze my text
    </button>
    
    </form>
    
    ";
echo $html;

if(isset($_POST["paragraph"])){
    
    $text = $_POST["paragraph"];
    
    $charCount = strlen($text);
    $wordCount = str_word_count($text);
    $upperText = strtoupper($text);
    
    echo "Total Characters: $charCount <br>";
    echo "Total Words: $wordCount <br>";
    echo "ALL CAPS Version: $upperText";
    
}
?>