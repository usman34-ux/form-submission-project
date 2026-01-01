<?php
$insert = false;

if(isset($_POST['name'])){

    $server ="localhost";
    $username = "root";
    $password ="";
    $database = "tripp";

    // Database connect
    $con = mysqli_connect($server,$username,$password,$database);

    if(!$con){
        die("Connection to this database failed due to: " . mysqli_connect_error());
    }

    $name = $_POST['name'] ?? '';
    $father_name = $_POST['father_name'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $desc = $_POST['desc'] ?? '';

    $sql ="INSERT INTO tripp 
    (name, Father_Name, gender, email, phone, other, dt)
    VALUES ('$name', '$father_name', '$gender', '$email', '$phone', '$desc', current_timestamp())";

    if($con->query($sql) === TRUE){
        $insert = true; // form submitted successfully
    } else {
        echo "ERROR: $sql <br> " . $con->error;
    }

    $con->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome to travel form</title>
<link rel="stylesheet" href="style.css">
<style>
    /* Alert Box Style */
    #alertBox {
        position: fixed;
        top: -50px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #4CAF50;
        color: white;
        padding: 15px 30px;
        border-radius: 5px;
        font-weight: bold;
        z-index: 1000;
        transition: top 0.5s ease;
    }
</style>
</head>
<body>
<img class="bg" src ="./bg.jpg" alt="lahore ucp">
<div class="container">
    <h1> Welcome to Lahore Trip Form </h1>
    <p>Enter your details and submit this form to confirm your participation in the trip</p>

    <!-- Alert Box -->
    <?php if($insert): ?>
    <div id="alertBox">Thanks for submitting your form!</div>
    <?php endif; ?>

    <form id="tripForm" action="index.php" method="post" onsubmit="return validateForm()">
        <input type="text" name="name" id="name" placeholder="Enter your name" required>
        <input type="text" name="father_name" id="father_name" placeholder="Enter your father name" required>
        <input type="text" name="gender" id="gender" placeholder="Enter your gender" required>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>
        <input type="text" name="phone" id="phone" placeholder="Enter your phone" required>
        <textarea name="desc" id="desc" placeholder="Enter any other information" required></textarea>
        <button class="btn" type="submit">Submit</button>
    </form>
</div>

<script>
// Alert box slide effect
window.onload = function() {
    var alertBox = document.getElementById('alertBox');
    if(alertBox){
        alertBox.style.top = '20px';
        setTimeout(function(){
            alertBox.style.top = '-50px';
        }, 3000);
    }
};

// Custom JS form validation
function validateForm() {
    var form = document.getElementById('tripForm');
    var fields = ['name','father_name','gender','email','phone','desc'];
    for(var i=0;i<fields.length;i++){
        var field = document.getElementById(fields[i]);
        if(field.value.trim() === ''){
            alert('Please fill all fields before submitting the form.');
            field.focus();
            return false; // stop form submission
        }
    }
    return true; // all fields filled
}
</script>

<script src="./script.js"></script>
</body>
</html>
