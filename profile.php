<?php
session_start();
if($_SESSION["nameee_login"]== "Mahmoud" && $_SESSION["email_login"] == "xmahmoud96x@icloud.com" &&   $_SESSION["pass_login"]=="Aa$1"){
    $name = $_SESSION["nameee_login"];
    $email = $_SESSION["email_login"];
    $pass = $_SESSION["pass_login"];
}else{
    $_SESSION['message'] == 'بطلو سرقه وقله ادب بقا سجل الأول يا حرامي';
    header('Location:login.php');
}


?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            max-width: 600px;
            width: 100%;
            padding: 40px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-header h2 {
            color: #ffffff;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .profile-info {
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #e0e0e0;
            font-weight: 600;
            font-size: 16px;
        }

        .info-value {
            color: #ffffff;
            font-size: 18px;
            font-weight: 500;
            word-break: break-word;
        }

        .logout-btn {
            width: 100%;
            background: linear-gradient(135deg, #d32f2f 0%, #c62828 100%);
            color: white;
            padding: 16px 30px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3);
            letter-spacing: 1px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #c62828 0%, #d32f2f 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(211, 47, 47, 0.4);
        }
    </style>
</head>

<body>
    <div class="profile-container">
        <div class="profile-header">
            <h2>profile</h2>
        </div>

        <div class="profile-info">
            <div class="info-item">
                <span class="info-label">name</span>
                <span class="info-value"><?php echo htmlspecialchars($name); ?></span>
            </div>

            <div class="info-item">
                <span class="info-label">email</span>
                <span class="info-value"><?php echo htmlspecialchars($email); ?></span>
            </div>

            <div class="info-item">
                <span class="info-label">password</span>
                <span class="info-value"><?php echo htmlspecialchars($pass); ?></span>
            </div>
        </div>

        <a href="logout.php" class="logout-btn">logout</a>
    </div>
</body>

</html>
