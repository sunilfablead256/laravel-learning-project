
<?php
    $nameErr     = "";
    $emailErr    = "";
    $passwordErr = "";
    $ageErr      = "";
    $name        = "";
    $email       = "";
    $password    = "";
    $age         = "";
    $nameErr     = $emailErr     = $passwordErr     = $ageErr     = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['name'])) {
    $nameErr = "Name is required";
    } else {
    $name = trim($_POST['name']);
    }
    if (empty($_POST['email'])) {
    $emailErr = "Email is required";
    } else {
        $email    = trim($_POST['email']);
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            $emailErr = "Enter email does not have @ symbol";
        }
    }
    if (empty($_POST['password'])) {
    $passwordErr = "Password is required";
    } else {
    $password = trim($_POST['password']);
    }
    if (empty($_POST['age'])) {
    $ageErr = "Age is required";
    } else {
    $age = trim($_POST['age']);
    }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <h2>Registration Form</h2>
    <form action="" method="post">
    <label for="name">Enter your full name:</label>
    <input type="text" id="name" name="name">
    <span style="color:red"><?php echo $nameErr; ?></span>
    <br>
    <label for="email">Enter your email:</label>
    <input type="email" id="email" name="email">
    <span style="color:red"><?php echo $emailErr; ?></span>
    <br>
    <label for="password">Enter your password:</label>
    <input type="password" id="password" name="password">
    <span style="color:red"><?php echo $passwordErr; ?></span>
    <br>
    <label for="age">Enter your age:</label>
    <input type="number" id="age" name="age">
    <span style="color:red"><?php echo $ageErr; ?></span>
    <br>
    <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($ageErr)) {
            echo "<h3>Form submitted successfully!</h3>";
            echo "<p>Name: $name</p>";
            echo "<p>Email: $email</p>";
            echo "<p>Age: $age</p>";
        } else {
            echo "<h4>Please correct the errors in the form.</h4>";
        }
    }
?>