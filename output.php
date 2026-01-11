<?php
if (isset($_POST["submit"])) {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $membership_type = $_POST["membership_type"];

    $errors = [];

    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password) || empty($membership_type)) {
        $errors[] = "All required fields must be filled.";
    }

    $emailPattern = "/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
    

    if (!empty($email)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match($emailPattern, $email)) {
            $errors[] = "Invalid email format. Please enter a valid email like name@example.com";
        }
    }

    if (!empty($password) && !empty($confirm_password) && $password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    if (count($errors) > 0) {
        while (count($errors) < 3) {
            $errors[] = "Please review your inputs and try again.";
        }

        echo "<h2>Validation Errors:</h2>";
        echo "<ul>";
        foreach ($errors as $e) {
            echo "<li>$e</li>";
        }
        echo "</ul>";
        echo "<a href='studentID.php'>Back</a>";
        exit;
    }

    $price = 0;

    if ($membership_type == "Free") {
        $price = 0;
        echo "<h2>Success </h2>";
        echo "You have registered with Free Membership. Total bill is 0 euro/month.<br>";
    }
    elseif ($membership_type == "Premium") {
        $price = 20;
        echo "<h2>Success </h2>";
        echo "You have registered with Premium Membership and total bill is $price euros/month.<br>";
    }
    elseif ($membership_type == "Unlimited") {
        $price = 30;
        echo "<h2>Success </h2>";
        echo "You have registered with Unlimited Membership and total bill is $price euros/month.<br>";
    }

    echo "Check your email \"$email\" for more information.<br>";
}
?>
