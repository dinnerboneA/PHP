<?php

//var_dump($_SERVER["REQUEST_METHOD"]);
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = htmlspecialchars($_POST["firstname"]);
    $lastname = htmlspecialchars($_POST["lastname"]);
    $favouritepet = htmlspecialchars($_POST["favouritepet"]);

    if(empty($firstname)){
        exit();
        header("location: ../index.php");
    }

    $a = "Hello";
    $b = "World!";
    $c = $a . " " . $b;
    echo $c;
    echo "<br>";

    $d = 12;
    $e = 4;
    echo $f = $d + $e;
    echo "<br>";

    echo $f = 2;
    echo "<br>";

    echo $f += 2;
    echo "<br>";

    echo "is 4 = 4";
    echo "<br>";

    if ($e == $f ){
        echo "This statement is true";
        echo "<br>";


    }




    echo "These are the data submitted by user.";
    echo "<br>";
    echo $firstname;
    echo "<br>";
    echo $lastname;
    echo "<br>";
    echo $favouritepet;

    
}
else{
    header("location: ../index.php");
}

