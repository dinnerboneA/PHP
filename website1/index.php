<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- 
    <main>
        <form action="include/formhandler.php" method="post">
            <label for="firstname">Firstname?</label>
            <input id="firstname" type="text" name="firstname" placeholder="Firstname...">
        
            <label for="lastname">lastname?</label>
            <input id="lastname" type="text" name="lastname" placeholder="Lastname...">

            <label for="favouritepet">Favourite Pet?</label>
            <select id="favouritepet" name="favouritepet">
                <option value="none">None</option>
                <option value="dog">Dog</option>
                <option value="cat">Cat</option>
                <option value="bird">Bird</option>
            </select>
            <button type="submit">Submit</button>
        </form>

--> 
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <input type="number" name="num01" placeholder="First Number">
                <select name="operator">
                    <option value="add">+</option>
                    <option value="subtract">-</option>
                    <option value="multiply">*</option>
                    <option value="divide">/</option>
                </select>
                <input type="number" name="num02" placeholder="Second Number">
                <button>Calculate</button>
            </form>



        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST"){
            // grab data from inputs
            $num01 = filter_input(INPUT_POST,"num01", FILTER_SANITIZE_NUMBER_FLOAT);
            $num02 = filter_input(INPUT_POST,"num02", FILTER_SANITIZE_NUMBER_FLOAT);
            $operator = htmlspecialchars($_POST["operator"]);

            //eorror handlers 
            $errors = false;

            if(empty($num01) || empty($num02) || empty($operator)){
                echo "fill in all the fields!";
                $errors = true;
            }

            if (!is_numeric($num01) || !is_numeric($num02)){
                echo "please Enter numbers Only";
                $errors = true;
            }

            if($errors == false){
                $value = 0;
                switch ($operator){
                    case "add":
                        $value = $num01 + $num02;
                        break;
                    case "subtract":
                        $value = $num01 + $num02;
                        break;
                    case "multiply":
                        $value = $num01 * $num02;
                        break;
                    case "divide":
                        $value = $num01 / $num02;
                        break;
                    default:
                    echo "an error occured, try again";

                }
                echo $value;

            }



        }

        ?>


    </main>
</body>
</html>