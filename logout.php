<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logout | NEXT STEP</title>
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
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#001F54,#003B8E,#0A66FF,#38BDF8);
overflow:hidden;
}

body::before{
content:"";
position:absolute;
width:350px;
height:350px;
background:rgba(255,255,255,.12);
border-radius:50%;
top:-120px;
left:-120px;
}

body::after{
content:"";
position:absolute;
width:300px;
height:300px;
background:rgba(255,255,255,.08);
border-radius:50%;
bottom:-100px;
right:-100px;
}

.container{
position:relative;
width:550px;
background:rgba(255,255,255,.96);
padding:50px;
border-radius:30px;
text-align:center;
box-shadow:0 25px 60px rgba(0,0,0,.35);
animation:popup .8s ease;
z-index:1;
}

@keyframes popup{

0%{
transform:scale(.5);
opacity:0;
}

100%{
transform:scale(1);
opacity:1;
}

}

.icon{
width:130px;
height:130px;
margin:auto;
margin-bottom:30px;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#2563eb,#0ea5e9);
box-shadow:0 15px 35px rgba(37,99,235,.45);
animation:rotate 2s infinite alternate;
}

.icon i{
font-size:65px;
color:#fff;
}

@keyframes rotate{

0%{
transform:rotate(-8deg) scale(1);
}

100%{
transform:rotate(8deg) scale(1.08);
}

}

.container h1{
font-size:42px;
color:#0f172a;
margin-bottom:18px;
}

.container p{
font-size:18px;
line-height:32px;
color:#555;
margin-bottom:35px;
}

.container b{
color:#2563eb;
}
.btn{
display:inline-block;
padding:15px 35px;
margin:10px;
text-decoration:none;
font-size:18px;
font-weight:600;
color:#fff;
border-radius:50px;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
transition:.4s;
box-shadow:0 10px 25px rgba(37,99,235,.35);
}

.btn:hover{
transform:translateY(-6px);
box-shadow:0 18px 35px rgba(37,99,235,.45);
}

.btn i{
margin-right:8px;
}

.btn2{
background:linear-gradient(135deg,#16a34a,#15803d);
}

.btn2:hover{
box-shadow:0 18px 35px rgba(22,163,74,.45);
}

.footer{
margin-top:35px;
padding-top:20px;
border-top:1px solid #ddd;
font-size:15px;
color:#666;
line-height:28px;
}

.footer h3{
color:#2563eb;
margin-bottom:10px;
}

@media(max-width:600px){

.container{
width:92%;
padding:35px 20px;
}

.container h1{
font-size:30px;
}

.container p{
font-size:16px;
line-height:28px;
}

.btn{
display:block;
width:100%;
margin:12px 0;
}

.icon{
width:100px;
height:100px;
}

.icon i{
font-size:50px;
}

}

</style>

</head>

<body>

<div class="container">

<div class="icon">
<i class="fa-solid fa-right-from-bracket"></i>
</div>

<h1>Logout Successful</h1>

<p>
Thank You for using <b>NEXT STEP</b>.<br><br>

You have been successfully logged out.<br>

We hope to see you again soon.<br>

Keep Learning and Keep Growing!
</p>

<a href="home.php" class="btn">
<i class="fa-solid fa-house"></i>
Home
</a>

<a href="index.php" class="btn btn2">
<i class="fa-solid fa-right-to-bracket"></i>
Login Again
</a>

<div class="footer">

<h3>NEXT STEP</h3>

<p>Your Journey to a Successful Career</p>

<p>
<i class="fa-solid fa-envelope"></i>
nextstep@gmail.com
</p>

<p>
<i class="fa-solid fa-location-dot"></i>
Kolhapur, Maharashtra
</p>

<p>© 2026 NEXT STEP | All Rights Reserved.</p>

</div>

</div>

<script>

window.onload=function(){

document.querySelector(".container").style.opacity="1";
document.querySelector(".container").style.transform="scale(1)";

};

</script>

</body>

</html>