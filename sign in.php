<?php
$registered=0;
$userexist=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    include 'server.php';
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
    $pass=$_POST['pass'];
    $pnum=$_POST['pnum'];
    $address=$_POST['address'];
    $sql="SELECT * FROM signin WHERE fname='$fname' ";
    $result=mysqli_query($con,$sql);
        if($result){
            $num=mysqli_num_rows($result);
            if($num>0){
                $userexist=1;
            }
            else{
                $sql="INSERT INTO signin (fname,lname,email,pass,pnum,address) VALUES ('$fname','$lname','$email','$pass','$pnum','$address')";
                $result=mysqli_query($con,$sql);
                if($result){
                    $registered=1;
                }
                else{
                    die(mysqli_error($con));
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="icon" type="image/x-icon" href="images (1).png">
    <script>
        function formvalidation(){
            let x=document.forms["form"]["fname"].value;
            let y=document.forms["form"]["pass"].value;
            if(x==""||y==""){
                alert("Name and Password must be filled ");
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
            background-image:url('sign in.jpg');
            background-repeat:no-repeat;
            background-size: cover;
            background-position: center;

        }
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }
        h1 {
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
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 16px;
        }
        textarea {
            height: 80px;
            resize: none;
        }
        .sub {
            margin-top: 15px;
            background: #007bff;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
        }
        .sub:hover {
            background: #0056b3;
        }
        .logged-message {
             font-size: 20px; 
             color: green; 
             font-weight: bold; 
             font-size:small;
             text-align: center; 
}

    </style>
</head>
<body>
    
    <div class="form-container">
        <h1>Sign In</h1>
        <form action="sign in.php" method="POST" id="form" name="form" onsubmit="return formvalidation()">
            <label>First Name</label>
            <input type="text" name="fname" id="fname" placeholder="firstname" class="form-control">

            <label>Last Name</label>
            <input type="text" name="lname" id="lname" placeholder="lastname"class="form-control" >

            <label>Email ID</label>
            <input type="email" name="email" id="email" placeholder="email"class="form-control">

            <label>Password</label>
            <input type="password" name="pass" id="pass" placeholder="password" class="form-control">

            <label>Phone Number</label>
            <input type="tel" name="pnum" id="pnum" placeholder="phone number"class="form-control" >

            <label>Address</label>
            <textarea name="address" id="address" placeholder="address" class="form-control"></textarea>
            <?php
    if($userexist){
        echo "<p class='logged-message'>Already have an account?<a href='login.php'>Login</a></p>";
    }
    ?>
    <?php
    if($registered){
        echo "<p class='logged-message'>You are successfully registered!<a href='login.php'>Login</a></p>";

    }
    ?>
            <button type="submit" class="sub">Submit</button>
            <a href="index.php" class="btn btn-success" style="text-decoration: none;"> ← Back</a>
        </form>
    </div>
</body>
</html>