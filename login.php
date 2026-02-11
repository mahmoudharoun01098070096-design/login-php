<?php
session_start();

$namerr = $emailrr = $passrr = "";
$nameee = $email = $pass = "";
$_SESSION['message'] = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $nameee = $_POST['name'];
    $email  = $_POST['email'];
    $pass   = $_POST['password'];

    if (empty($nameee)) {
        $namerr = "enter ur name";
    } elseif (!preg_match("/^[A-Z]/", $nameee)) {
        $namerr = "Must start with [A-Z]";
    }

    if (empty($email)) {
        $emailrr = "enter ur email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailrr = "Enter a vaild email";
    }

    if (empty($pass)) {
        $passrr = "enter ur pass";
    } elseif (
        !preg_match('/[a-z]/', $pass) ||
        !preg_match('/[A-Z]/', $pass) ||
        !preg_match('/[!@#$%^&*()?<>]/', $pass)
    ) {
        $passrr = "Must have [A-Z] and [a-z] and special character";
    }

    if (empty($namerr) && empty($emailrr) && empty($passrr)) {
        if ($email == "xmahmoud96x@icloud.com" && $pass == "Aa$1" && $nameee == "Mahmoud") {

            $_SESSION["nameee_login"]  = $nameee;
            $_SESSION["email_login"]  = $email;
            $_SESSION["pass_login"]   = $pass;
            header("Location: profile.php");
        } else {
            $_SESSION['message'] = "invailed email or inncorrect password";
        }
    }
}
?>


<!-- ================================================================================================================================== -->
<!-- ================================================================================================================================== -->
<!-- ================================================================================================================================== -->
<!-- ================================================================================================================================== -->
<!-- ================================================================================================================================== -->


<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="form-container">
        <h1><?php
            if (isset($_SESSION["message"])) {
                echo $_SESSION["message"];
                unset($_SESSION["message"]);
            }
            ?></h1>
        <h2>Log in</h2>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="name">NAME</label>
                <p><?php
                    echo $namerr;
                    ?></p>
                <input type="text" name="name" placeholder="Enter full name" value="<?php echo $nameee ?>">
            </div>

            <div class="form-group">
                <label for="email">EMAIL</label>
                <p><?php
                    echo $emailrr;
                    ?></p>
                <input type="text" name="email" placeholder="example@email.com" value="<?php echo $email ?>">
            </div>

            <div class="form-group">
                <label for="password">PASSWORD</label>
                <p><?php
                    echo $passrr;
                    ?></p>
                <input type="password" name="password" placeholder="Enter ur password" value="<?php echo $pass ?>">
            </div>

            <button type="submit">SUBMIT</button>
        </form>
    </div>
</body>

</html>