<?php
$membership = array("Free", "Premium", "Unlimited");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Membership Form</title>
</head>
<body>

<h2>Membership Registration</h2>

<form action="output.php" method="post">
  <label>Full Name:</label><br>
  <input type="text" name="fullname"><br><br>

  <label>Email:</label><br>
  <input type="text" name="email"><br><br>

  <label>Password:</label><br>
  <input type="password" name="password"><br><br>

  <label>Confirm Password:</label><br>
  <input type="password" name="confirm_password"><br><br>

  <label>Membership Type:</label><br>
  <select name="membership_type">
    <option value="">-- Select Membership --</option>

    <?php
      foreach ($membership as $type) {
        echo "<option value='$type'>$type</option>";
      }
    ?>
  </select><br><br>

  <input type="submit" name="submit" value="Submit">
</form>

</body>
</html>
