<?php
include("connection.php");

$message="";

if(isset($_POST['register']))
{
    $name=$_POST['name'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $role=$_POST['role'];

    if($password==$password)
    {
        $sql="INSERT INTO user(name,username,email,password,role)
        VALUES('$name','$username','$email','$password','$role')";

        if(mysqli_query($conn,$sql))
        {
            $message="Registration Successful!";
        }
        else
        {
            $message="Registration Failed!";
        }
    }
    else
    {
        $message="Password does not match!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Next Step | Register</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
    margin:0;
    padding-top:90px;
    font-family:'Poppins',sans-serif;
   background:linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),url("image/register.jpg");
	background-size:cover;
	background-position:center;
	background-repeat:no-repeat;
	bacground-attachment:fixed;
	min-height:100vh;
	
}
header{

position:fixed;

top:0;

left:0;

width:100%;

height:90px;

background:#000;

display:flex;

justify-content:space-between;

align-items:center;

padding:0 70px;

z-index:9999;

box-shadow:0 5px 20px rgba(0,0,0,.6);

}

.logo{

display:flex;

align-items:center;

}

.logo img{

width:80px;

height:80px;

border-radius:50%;

object-fit:cover;

margin-right:15px;

border:3px solid #2563eb;

}

.logo h2{

font-size:34px;

color:white;

}

.logo p{

font-size:15px;

color:#d1d5db;

}

nav ul{

display:flex;

list-style:none;

}

nav ul li{

margin-left:35px;

}

nav ul li a{

color:white;

text-decoration:none;

font-size:17px;

transition:.4s;

}

nav ul li a:hover{

color:#3b82f6;

}


.container{
    width:1000px;
    margin:60px auto;
    display:flex;
    background:(255,255,255,0.92);
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,.25);
}

.left{
width:50%;
background:linear-gradient(135deg,#2563eb,#06b6d4);
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
padding:40px;
color:#fff;
text-align:center;
}

.left img{
width:250px;
margin-bottom:20px;
}

.left h1{
font-size:38px;
margin-bottom:15px;
}

.left p{
font-size:17px;
line-height:28px;
}

.right{
width:50%;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
background:#fff;
}

.register-box{
width:100%;
max-width:380px;
}

.register-box h2{
text-align:center;
font-size:32px;
margin-bottom:20px;
color:#2563eb;
}

.message{
background:#e8f5e9;
color:green;
padding:10px;
border-radius:8px;
margin-bottom:15px;
text-align:center;
}

/* ================================
   INPUT BOX
================================ */

.input-box {
    position: relative;
    width: 100%;
    margin-bottom: 18px;
}


/* ================================
   LEFT ICONS
   User / Username / Email / Lock
================================ */

.input-box > i:first-child {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #2563eb;
    font-size: 17px;
    z-index: 2;
}


/* ================================
   INPUT & SELECT
================================ */

.input-box input,
.input-box select {
    width: 100%;
    box-sizing: border-box;
    padding: 14px 50px 14px 45px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
    background: #fff;
}


/* ================================
   INPUT FOCUS
================================ */

.input-box input:focus,
.input-box select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 8px rgba(37, 99, 235, 0.3);
}


/* ================================
   PASSWORD EYE ICON
   RIGHT SIDE
================================ */

.input-box > .fa-eye,
.input-box > .fa-eye-slash {
    position: absolute;
    left: auto;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #888;
    font-size: 16px;
    cursor: pointer;
    z-index: 10;
}


/* ================================
   EYE HOVER
================================ */

.input-box > .fa-eye:hover,
.input-box > .fa-eye-slash:hover {
    color: #2563eb;
}

.btn{
width:100%;
padding:15px;
border:none;
border-radius:10px;
background:#2563eb;
color:#fff;
font-size:17px;
cursor:pointer;
transition:.3s;
}

.btn:hover{
background:#1d4ed8;
}

.login-link{
margin-top:20px;
text-align:center;
}

.login-link a{
text-decoration:none;
color:#2563eb;
font-weight:bold;
}

@media(max-width:900px){

.container{
width:95%;
height:auto;
flex-direction:column;
}

.left,
.right{
width:100%;
padding:30px;
}

.left img{
width:180px;
}

.left h1{
font-size:30px;
}

.register-box{
max-width:100%;
}

}
/*==============================
        HEADER
==============================*/


body{
        margin:0;
    padding-top:90px;
    font-family:'Poppins',sans-serif;
    linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),url("image/register.jpg");
	background-size:cover;
	background-position:center;
	background-repeat:no-repeat;
	bacground-attachment:fixed;
	min-height:100vh;

}

/* Header */

header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:90px;
    background:#000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 70px;
    z-index:1000;
    box-shadow:0 5px 20px rgba(0,0,0,.5);
}

/* Logo */

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:70px;
    height:70px;
    border-radius:50%;
    margin-right:15px;
    object-fit:cover;
    border:2px solid #3b82f6;
}

.logo h2{
    color:#fff;
    font-size:30px;
    margin-bottom:5px;
}

.logo p{
    color:#d1d5db;
    font-size:14px;
}

/* Navigation */

nav ul{
    display:flex;
    list-style:none;
}

nav ul li{
    margin-left:35px;
}

nav ul li a{
    color:#fff;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    position:relative;
    transition:.3s;
}

nav ul li a::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-6px;
    width:0;
    height:2px;
    background:#3b82f6;
    transition:.3s;
}

nav ul li a:hover,
nav ul li a.active{
    color:#3b82f6;
}

nav ul li a:hover::after,
nav ul li a.active::after{
    width:100%;
}

/*==============================
        FOOTER
==============================*/


footer{

background:#000;

color:#fff;

padding:70px 8% 30px;
margin-top:60px;


}

.footer-container{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(250px,1fr));

gap:40px;

}

.footer-container h2,
.footer-container h3{

margin-bottom:20px;

}

.footer-container p{

line-height:28px;

color:#cbd5e1;

}

.footer-container a{

display:block;

text-decoration:none;

color:#cbd5e1;

margin-bottom:12px;

transition:.3s;

}

.footer-container a:hover{

color:#3b82f6;

padding-left:8px;

}

.copy{

border-top:1px solid #333;

margin-top:30px;

padding-top:20px;

text-align:center;

color:#cbd5e1;

}

/*==============================
        RESPONSIVE
==============================*/

@media(max-width:992px){

    header{
        padding:0 25px;
    }

    nav ul li{
        margin-left:18px;
    }

    .logo h2{
        font-size:25px;
    }

}

@media(max-width:768px){

    header{
        position:relative;
        height:auto;
        flex-direction:column;
        padding:20px;
    }

    body{
        padding-top:0;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
        margin-top:20px;
    }

    nav ul li{
        margin:10px;
    }

    .footer-container{
        text-align:center;
    }
}
</style>

</head>
<body>
<header>

    <div class="logo">

        <img src="image/logo.jpeg" alt="Logo">

        <div>

            <h2>NEXT STEP</h2>

            <p>Your Journey to a Successful Career</p>

        </div>

    </div>

    <nav>

        <ul>

            <li><a href="index.php">Home</a></li>

            <li><a href="career.php">Career</a></li>

            <li><a href="company.php">Company</a></li>

            <li><a href="resume-builder.php">Resume Builder</a></li>

            <li><a href="interview.php">Interview Practice</a></li>

            <li><a href="feedback.php">Feedback</a></li>
             <li><a href="logout.php">Logout</a></li>
        </ul>

    </nav>

</header>


<div class="container">

<div class="left">

<img src="image/logo.jpeg" alt="Register">

<h1>Next Step</h1>

<p>

Create your account and start your career journey.

</p>

</div>

<div class="right">

<div class="register-box">

<h2>Register</h2>

<?php

if($message!="")
{
echo "<div class='message'>$message</div>";
}

?>

<form method="post">

<div class="input-box">

<i class="fa fa-user"></i>

<input
type="text"
name="name"
placeholder="Full Name"
required>

</div>

<div class="input-box">

<i class="fa fa-user-circle"></i>

<input
type="text"
name="username"
placeholder="Username"
required>

</div>

<div class="input-box">

<i class="fa fa-envelope"></i>

<input
type="email"
name="email"
pattern="[a-zA-Z0-9.%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
placeholder="Enter your email"
required 
title="enter a vaild email address">				

</div>

<!-- PASSWORD -->

<div class="input-box">

    <i class="fa fa-lock"></i>
	

    <input
        type="password"
        name="password"
        id="password"
        pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8,}"
        placeholder="Enter your Password"
        required
        title="Password must contain at least 8 characters, 1 uppercase letter, 1 lowercase letter and 1 number">

    <i class="fa-solid fa-eye"
       id="togglePassword"
       onclick="togglePassword()"></i>

</div>


<!-- CONFIRM PASSWORD -->

<div class="input-box">

    <i class="fa fa-lock"></i>

    <input
        type="password"
        name="cpassword"
        id="cpassword"
        placeholder="Enter your Confirm Password"
        required
        title="Please confirm your password">

    <i class="fa-solid fa-eye"
       id="togglecPassword"
       onclick="togglecPassword()"></i>

</div>


<script>

// PASSWORD EYE

function togglePassword() {

    const password = document.getElementById("password");
    const eye = document.getElementById("togglePassword");

    if (password.type === "password") {

        password.type = "text";

        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}


// CONFIRM PASSWORD EYE

function toggleCPassword() {

    const password = document.getElementById("cpassword");
    const eye = document.getElementById("toggleCPassword");

    if (password.type === "password") {

        password.type = "text";

        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}

</script>

<div class="input-box">

<select name="role" required>

<option value="">Select Role</option>

<option value="student">Student</option>

<option value="admin">Admin</option>

</select>

</div>

<button
type="submit"
name="register"
class="btn">

Register

</button>

<div class="login-link">

Already have an account?

<a href="index.php">

Login

</a>

</div>

</form>

</div>

</div>

</div>


<footer>

<div class="footer-container">

<div>

<h2>NEXT STEP</h2>

<p>

Your Journey to a Successful Career Starts Here.

</p>

</div>

<div>

<h3>Quick Links</h3>

<a href="index.php">Home</a>

<a href="career.php">Career</a>

<a href="company.php">Company</a>

<a href="resume-builder.php">Resume Builder</a>

<a href="interview.php">Interview Practice</a>

<a href="feedback.php">Feedback</a>

</div>

<div>

<h3>Contact</h3>

<p>Email : nextstep@gmail.com</p>

<p>Kolhapur, Maharashtra</p>

</div>

</div>



<p class="copy">

Copyright © 2026 NEXT STEP | All Rights Reserved.

</p>

</footer>
</body>

</html>