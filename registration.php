<?php
$name = "";
$phone = "";
$email = "";
$address = "";
$qualification = "";
$password = "";
$confirm = "";
$message = "";
$success = false;
if (isset($_POST['submit']))
{
    // GET FORM VALUES
    $name = trim($_POST['name'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $address = trim($_POST['address'] ?? "");
    $qualification = $_POST['qualification'] ?? "";
    $password = $_POST['password'] ?? "";
    $confirm = $_POST['confirm'] ?? "";
    // VALIDATION
    if(empty($name) || empty($phone) || empty($email) ||
       empty($address) || empty($qualification) ||
       empty($password) || empty($confirm))
    {
        $message = "All fields are required!";
    }
    elseif(!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        $message = "Invalid Name!";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $message = "Phone number must contain 10 digits!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $message = "Invalid Email Address!";
    }
    elseif(strlen($password) < 6)
    {
        $message = "Password must contain at least 6 characters!";
    }
    elseif($password != $confirm)
    {
        $message = "Password and Confirm Password do not match!";
    }
    else
    {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <style>
        body {
            font-family: Arial;
            background-color: pink;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            background-color: purple;
            border: 1px solid gray;
            border-radius: 5px;
        }
        h2 {
            text-align: center;
            color:white;
        }
        label {
            display: block;
            margin-top: 15px;
            color:white;
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        textarea {
            height: 70px;
            resize: vertical;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            cursor: pointer;
            background-color: pink;
            color: blue;
            border: none;
        }
        .message {
            color: red;
            font-size: 13px;
            text-align: center;
        }
        .success {
            color: green;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>STUDENT REGISTRATION FORM</h2>
    <form method="POST" action="">
        <!-- NAME -->
        <label><b>Name:</b></label>
        <input type="text"
               name="name"
               placeholder="Enter your name"
               value="<?php echo htmlspecialchars($name); ?>">
        <!-- PHONE NUMBER -->
        <label><b>Phone Number:</b></label>
        <input type="text"
               name="phone"
               placeholder="Enter your phone number"
               maxlength="10"
               value="<?php echo htmlspecialchars($phone); ?>">
        <!-- EMAIL -->
        <label><b>Email:</b></label>
        <input type="text"
               name="email"
               placeholder="Enter your email"
               value="<?php echo htmlspecialchars($email); ?>">
        <!-- ADDRESS -->
        <label><b>Address:</b></label>
        <textarea name="address"
                  placeholder="Enter your address"><?php echo htmlspecialchars($address); ?></textarea>
        <!-- QUALIFICATION -->
        <label><b>Qualification:</b></label>
        <select name="qualification">
            <option value="">Select Qualification</option>
            <option value="sslc"
                <?php if($qualification == "sslc") echo "selected"; ?>>
                SSLC
            </option>
            <option value="plus two"
                <?php if($qualification == "plus two") echo "selected"; ?>>
                Plus Two
            </option>
            <option value="degree"
                <?php if($qualification == "degree") echo "selected"; ?>>
                Degree
            </option>
            <option value="pg"
                <?php if($qualification == "pg") echo "selected"; ?>>
                Post Graduation
            </option>
        </select>
        <!-- PASSWORD -->
        <label><b>Password:</b></label>
        <input type="password"
               name="password"
               placeholder="Enter your password">
        <!-- CONFIRM PASSWORD -->
        <label><b>Confirm Password:</b></label>
        <input type="password"
               name="confirm"
               placeholder="Confirm your password">
        <!-- REGISTER BUTTON -->
        <button type="submit" name="submit">
            <b>Register</b>
        </button>
    </form>
    <!-- DISPLAY MESSAGE -->
    <?php
    if($message != "")
    {
        echo "<p class='message'>" .
             htmlspecialchars($message) . "</p>";
    }
    if($success)
    {
        echo "<h3 class='success'>Registration Successful!</h3>";
        echo "<b>Name:</b> " . htmlspecialchars($name) . "<br>";
        echo "<b>Phone:</b> " . htmlspecialchars($phone) . "<br>";
        echo "<b>Email:</b> " . htmlspecialchars($email) . "<br>";
        echo "<b>Address:</b> " . nl2br(htmlspecialchars($address)) . "<br>";
        echo "<b>Qualification:</b> " . htmlspecialchars($qualification);
    }
    ?>
</div>
</body>
</html>
