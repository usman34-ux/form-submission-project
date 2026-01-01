<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        .containor{
            max width: 80%;
            background-color: grey;
            margin: auto;
            padding: 23px;

        }
    </style>
    <div class="containor">
     <h1> lets learn about  php</h1>
        your party status is here:
        <?php
$age =18;
if ($age>18){
    echo "you can go to the party";
}
elseif($age==7){
    echo "you are 7 years old";
}
else{
    echo "you can not go to the party";
}
//array
$language = array("python","c++" ,"java");
echo count($language);
echo $language[0];

//loops
$a =0;
while ($a <= 10) {
     echo "<br>the value of a is ";
     echo $a;
     $a++;
}
//itrating array using in php
$a=0;
while ($a < count($language)) {
     echo "<br>the value of language is ";
     echo $language[$a];
     $a++;
}
// do while 
$a =0;
do {
     echo "<br>the value of a is ";
     echo $a;
     $a++;
     
}while ($a <= 5);
//for loop
for ($a=0; $a < 5; $a++) { 
    echo "<br>the value of a from the for loop is";
    echo $a;
}
//for each loop
foreach ($language as $key => $usman) {
    echo "<br> the value  of  from each is";
    echo $usman;

}
//functions
function print6(){
    echo "<br> function: hello there";
}
print6();
function print_number($number){
echo "<br>your number is";
echo $number;
}
print_number(45);
print_number(6789);
print_number(5678);
?>
    </div>
</body>
</html>