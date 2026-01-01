<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>this is my first page website</h1>




    <?php
    //constant just 1 line
    define ('pi',4.9);
      echo  "my name is usman";
      echo  "<br>";
      $variable1 =2;
      $var2=5;
      echo $variable1;
      echo $var2;
      echo $variable1 + $var2;
      echo "the value of variable1 + var2 is";
      echo "<br>";
      echo $variable1 + $var2;
      echo "<br>";
            echo "the value of variable1 * var2 is";
      echo "<br>";
      echo $variable1 * $var2;
      echo "<br>";
            echo "the value of variable1 - var2 is";
      echo "<br>";
      echo $variable1 - $var2;
      echo "<br>";
      //Assignment opreator
      $newvar = $variable1;
      //new value jo b add ki usma plus minus etc krny ka liy
      $newvar += 1 ;
      $newvar *= 2 ;
      echo "the value of new variable is  ";
      echo $newvar;
        // html add krny ka liy
       echo "<h1> usman </h1>";
       //comparrisonopreator
       echo "the value of 1== 4 is";
       echo var_dump(1==4);
       echo "<br>";
       echo "the value of 1== 4 is";
       echo var_dump(1!=4);
       echo "<br>";
       echo "the value of 1== 4 is";
       echo var_dump(1>=4);
       echo "<br>";
       echo "the value of 1== 4 is";
       echo var_dump(1<=4);
       echo "<br>";
       //incremenent/decremenent opreator
       //first use then incr/decre
       echo $variable1++;
       echo "<br>";
       echo $variable1;
       echo "<br>";
       //first incremnt then print ya use
       echo ++$variable1;
       echo "<br>";
       echo $variable1;
       echo "<br>";
       //logical opreator
       //and or xor ! not
       //and
       $myvar =(true and true);
       echo var_dump($myvar);
       
       $myvar =(true  or false);
       echo var_dump($myvar);
       
       $myvar =(true xor true);
       echo var_dump($myvar);
       //data types
       //string
       $var ="this is string";
       echo var_dump($var);
       echo "<br>";
         $var =67 ;

       echo var_dump($var);
       $var =67.1;
       echo var_dump($var);

       $var =true;
       echo var_dump($var);
       echo pi;
    ?>
</body>
</html>
