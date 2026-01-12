<?php 
$text = 'HOLY ANGEL UNIVERSITY';
$name = 'krizie lagman';
$remove = ' The quick brown fox jumps over the lazy dog. ';
$phrase = 'It is what it is';
$word = 'Price: $123';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>String_Functions</title>
        <link href = "css/styles.css" rel = "stylesheet" >
    </head>
    <body>
        <h1>Changing the Case of Characters</h1>
    <table>
        <tr>
            <td><strong>Lowercase:</strong> <?= strtolower($text) ?><br></td>
        </tr>
        <tr>
            <td><strong>Uppercase:</strong> <?= strtoupper($name) ?><br></td>
        </tr>
        <tr>
            <td><strong>Capitalize:</strong> <?= ucwords($name) ?><br></td>
        </tr>
    </table>
        <h1>Counting Characters and Words</h1>
    <table>
        <tr>
            <td><strong>Number of Characters:</strong> <?= strlen($text) ?><br></td>
        </tr>
        <tr>
            <td><strong>Numbers of Words: </strong> <?= str_word_count($text) ?><br></td>
        </tr>
    </table>
        <h1>Removing and Replacing Characters</h1>
        <table>
            <tr>
                <td><strong>Remove whitespaces from left: </strong> <?= ltrim($remove, '') ?><br></td>
            </tr>
            <tr>
                <td><strong>Remove whitespaces from right: </strong> <?= rtrim($remove,'') ?><br></td>
            </tr>
            <tr>
                <td><strong>Remove whitespace from left and right: </strong> <?= trim($remove,'') ?><br></td>
            </tr>
            <tr>
                <td><strong>String replace: </strong> <?= str_replace('dog', 'cat', $remove) ?><br></td>
            </tr>
            <tr>
                <td><strong>String ireplace: </strong> <?= str_ireplace('BROWN', 'black', $remove) ?><br></td>
            </tr>
            <tr>
                <td><strong>String Repeat: </strong> <?= str_repeat($remove,2) ?><br></td>
            </tr>
    </table>
        <h1>Other Built-in Functions</h1>
        <table>
            <tr>
                <td><strong>First match (case-sensitive):</strong> <?= strpos($phrase, 'is') ?><br></td>
            </tr>
            <tr>
                <td><strong>First match (not case-sensitive):</strong> <?= stripos($phrase, 'IS', 5 ) ?><br></td>
            </tr>
            <tr>
                <td><strong>Last match(case-sensitive):</strong> <?= strrpos($phrase, 'It') ?><br></td>
            </tr>
            <tr>
                <td><strong>Last match (not case-sensitive):</strong> <?= strripos($phrase, 'It') ?><br></td>
            </tr>
            <tr>
                <td><strong>Text after first match (case-sensitive):</strong> <?= strstr($phrase, 'it') ?><br></td>
            </tr>
            <tr>
                <td><strong>Text after first match (not case-sensitive):</strong> <?= stristr($phrase, 'it') ?><br></td>
            </tr>
            <tr>
                <td><strong>Text between two positions:</strong> <?= substr($phrase, 6,5) ?><br></td>
            </tr>
            <tr>
                <td><strong>Character count using <code>strlen()</code>:</strong> <?= strlen($word) ?><br></td>
            </tr>
            <tr>
                <td><strong>First match of 123 <code>strpos()</code>:</strong> <?= strpos($word, '123') ?><br></td>
            </tr>
        </table>
    </body>
    
</html>
