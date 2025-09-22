<?php
$logged=0;
$invalid=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    include 'server.php';
    $email=$_POST['email'];
    $pass=$_POST['pass'];
    $sql="SELECT * FROM signin WHERE email='$email' AND pass='$pass' ";
    $result=mysqli_query($con,$sql);
        if($result){
            $num=mysqli_num_rows($result);
            if($num>0){
                $logged=1;
                session_start();
                $SESSION['email']=$email;
                header('Location:index.php');
            }
            else{
                    $invalid=1;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="icon" type="image/x-icon" href="images (1).png">
    <script>
        function formvalidation(){
            let x=document.forms["form2"]["email"].value;
            let y=document.forms["form2"]["pass"].value;
            if(x==""||y==""){
                alert("Username and Password must be filled ");
                return false;
            }
        }
        </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(to right, #4facfe, #00f2fe);
        }
        .container {
            display: flex;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 600px;
        }
        .left, .right {
            flex: 1;
            padding: 20px;
        }
        .left {
            background: #f1f1f1;
            border-radius: 10px 0 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .right {
            text-align: right;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 16px;
        }
        .sub {
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .sub:hover {
            background: #0056b3;
        }
        .logged-message {
             font-size: 20px; 
             color: red; 
             font-weight: bold; 
             font-size: small;
             text-align: center; 
}

    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <h2>Welcome Back!</h2>
            <p>Enter your details to log in</p>
        </div>
        <div class="right">
            <h2>Login</h2>
            <form action="login.php" method="POST" id="form2" name="form2" onsubmit="return formvalidation()">
                <label for="username">Username</label>
                <input type="text" id="email" name="email" placeholder="email">

                <label for="password">Password</label>
                <input type="password" id="pass" name="pass" >
                <br>
                <?php
    if($invalid){
        echo "<p class='logged-message'>Invalid username or password</p>";
    }
    ?>
    <?php
    if($logged){
        echo "<p class='logged-message'>Successfully logged</p>";

    }
    ?>

                <button type="submit" class="sub">Login</button><br><br>
                <a href="index.php" class="btn btn-success" style="text-decoration: none;"> ← Back</a>
            </form>
        </div>
    </div>
</body>
</html>