
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "Hotel";
$conn = mysqli_connect($host,$username,$password,$database);

if($conn)
{

            if(isset($_POST['login']))
            {

                $email=$_POST['email'];

                $password=$_POST['password'];

                $sql="SELECT * FROM admin WHERE email='$email' AND password='$password'";

                $result=mysqli_query($conn,$sql);
                 
                if(mysqli_num_rows($result)>0)
                {    session_start();

                    $_SESSION['user'] = $email;
                    $_SESSION['is_admin'] = true;

                    header("Location:desbord.php");
                    exit();
                }

                else

                {

                    echo "Invalid Login";

                }
            }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THE HOTEL ROYAL Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(
                rgba(0,0,0,0.65),
                rgba(0,0,0,0.65)
            ),
            url("hotel1.jpg");

            background-size: cover;
            background-position: center;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 380px;
            padding: 40px;
            background: rgba(0, 0, 0, 0.75);
            border: 1px solid #d4af37;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.5);
            text-align: center;
        }

        h1 {
            color: #d4af37;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #ddd;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .login-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
        }

        .login-tabs a {
            flex: 1;
            padding: 12px 8px;
            border: 1px solid #d4af37;
            border-radius: 7px;
            color: #d4af37;
            background: rgba(0,0,0,0.35);
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .login-tabs a.active,
        .login-tabs a:hover {
            background: #d4af37;
            color: #111;
            box-shadow: 0 0 12px rgba(212,175,55,0.45);
        }

        .input-box {
            text-align: left;
            margin-bottom: 20px;
        }

        .input-box label {
            color: #d4af37;
            font-size: 14px;
            display: block;
            margin-bottom: 7px;
        }

        .input-box input {
            width: 100%;
            padding: 12px;
            border: 1px solid #777;
            border-radius: 7px;
            outline: none;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 15px;
        }

        .input-box input:focus {
            border-color: #d4af37;
            box-shadow: 0 0 8px rgba(212,175,55,0.5);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .remember {
            color: #ddd;
        }

        .remember input {
            margin-right: 5px;
        }

        .forgot {
            color: #d4af37;
            text-decoration: none;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            background: #d4af37;
            color: black;
            border: none;
            border-radius: 7px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #f1c94a;
            transform: scale(1.03);
        }

        .register {
            color: #ddd;
            margin-top: 25px;
            font-size: 14px;
        }

        .register a {
            color: #d4af37;
            text-decoration: none;
            font-weight: bold;
        }

        .register a:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;
            color: #888;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="login-box">

        <h1>THE ROYAL HOTEL</h1>

        <div class="login-tabs">
            <a href="login1.php" class="active">LOGIN</a>
            <a href="admin.php">ADMIN LOGIN</a>
        </div>

        <form  method="POST">

            <div class="input-box">
                <label>Username / Email</label>
                <input 
                    type="email"
                    name="email"
                    placeholder="Enter your username"
                    required
                >
            </div>

            <div class="input-box">
                <label>Password</label>
                <input 
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="login-btn" name="login">
                LOGIN
            </button>

        </form>

        <div class="footer">
            © 2026 Hotel Luxury | All Rights Reserved
        </div>

    </div>

</body>
</html>




