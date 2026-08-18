<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Coding Practice | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
scroll-behavior:smooth;
}

body{
background:#f4f8ff;
overflow-x:hidden;
padding-top:90px;
}

/*================ HEADER ================*/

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
box-shadow:0 5px 20px rgba(0,0,0,.4);
}

.logo{
display:flex;
align-items:center;
}

.logo img{
width:75px;
height:75px;
border-radius:50%;
margin-right:15px;
}

.logo h2{
color:#fff;
font-size:32px;
font-weight:bold;
}

.logo p{
color:#d1d5db;
font-size:14px;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:35px;
}

nav ul li a{
text-decoration:none;
color:#fff;
font-size:17px;
font-weight:600;
transition:.3s;
}

nav ul li a:hover{
color:#3b82f6;
border-bottom:2px solid #3b82f6;
padding-bottom:5px;
}

/*================ HERO ================*/

.hero{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
text-align:center;
padding:120px 8%;
background:linear-gradient(rgba(8,20,45,.80),rgba(8,20,45,.80)),
url("image/coding-bg.jpg");
background-size:cover;
background-position:center;
background-attachment:fixed;
}

.hero-content{
max-width:900px;
}

.tag{
display:inline-block;
padding:10px 25px;
background:rgba(255,255,255,.15);
border-radius:40px;
color:#fff;
margin-bottom:25px;
font-size:15px;
}

.hero h1{
font-size:60px;
color:#fff;
margin-bottom:25px;
}

.hero p{
font-size:22px;
line-height:36px;
color:#dbeafe;
margin-bottom:40px;
}

.hero-btn{
display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;
}

.btn1{
background:#2563eb;
color:#fff;
text-decoration:none;
padding:16px 35px;
border-radius:40px;
font-weight:bold;
transition:.3s;
}

.btn1:hover{
background:#1d4ed8;
transform:translateY(-5px);
}

.btn2{
background:#fff;
color:#111827;
text-decoration:none;
padding:16px 35px;
border-radius:40px;
font-weight:bold;
transition:.3s;
}

.btn2:hover{
background:#dbeafe;
transform:translateY(-5px);
}

/*================ CODING QUESTIONS ================*/

.question-section{
padding:90px 8%;
background:#f8fbff;
}

.question-section h2{
text-align:center;
font-size:45px;
color:#0B3D91;
margin-bottom:50px;
}

.accordion{
max-width:1000px;
margin:auto;
}

.acc-item{
background:#fff;
margin-bottom:20px;
border-radius:15px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,.10);
transition:.3s;
}

.acc-item:hover{
transform:translateY(-5px);
}

.acc-btn{
width:100%;
background:#fff;
border:none;
padding:22px 25px;
font-size:18px;
font-weight:bold;
display:flex;
justify-content:space-between;
align-items:center;
cursor:pointer;
color:#0B3D91;
transition:.3s;
}

.acc-btn:hover{
background:#eef5ff;
}

.acc-btn i{
color:#2563eb;
font-size:20px;
}

.acc-content{
display:none;
padding:20px 25px;
background:#f8fbff;
border-top:1px solid #e5e7eb;
line-height:30px;
color:#555;
font-size:16px;
}

/*================ CODING TIPS ================*/

.tips{
padding:90px 8%;
background:#eef5ff;
}

.tips h2{
text-align:center;
font-size:42px;
color:#0B3D91;
margin-bottom:50px;
}

.tips-box{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.tip{
background:#fff;
padding:30px;
border-radius:18px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.10);
transition:.3s;
}

.tip:hover{
transform:translateY(-10px);
}

.tip i{
font-size:45px;
color:#2563eb;
margin-bottom:20px;
}

.tip h3{
margin-bottom:15px;
color:#0B3D91;
}

.tip p{
line-height:28px;
color:#555;
}

/*================ FOOTER ================*/

footer{
background:#0f172a;
color:#fff;
padding:70px 8% 30px;
}

.footer-container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:40px;
}

.footer-container h2,
.footer-container h3{
margin-bottom:18px;
}

.footer-container p,
.footer-container a{
color:#cbd5e1;
line-height:28px;
text-decoration:none;
}

.footer-container a{
display:block;
margin-bottom:10px;
transition:.3s;
}

.footer-container a:hover{
color:#60a5fa;
padding-left:6px;
}

.copy{
text-align:center;
margin-top:30px;
padding-top:20px;
border-top:1px solid rgba(255,255,255,.2);
color:#cbd5e1;
}

/*================ RESPONSIVE ================*/

@media(max-width:768px){

header{
flex-direction:column;
height:auto;
padding:15px;
}

body{
padding-top:140px;
}

nav ul{
flex-wrap:wrap;
justify-content:center;
margin-top:15px;
}

nav ul li{
margin:10px;
}

.hero h1{
font-size:38px;
}

.hero p{
font-size:18px;
line-height:30px;
}

.search-box{
flex-direction:column;
border-radius:15px;
}

.search-box button{
width:100%;
height:60px;
}

.tips-box{
grid-template-columns:1fr;
}

}/*================ ANIMATIONS ================*/

@keyframes fadeUp{

0%{
opacity:0;
transform:translateY(50px);
}

100%{
opacity:1;
transform:translateY(0);
}

}

.hero-content{
animation:fadeUp 1s ease-in-out;
}

.question-section,
.tips,
footer{
animation:fadeUp 1.2s ease-in-out;
}

/*================ CUSTOM SCROLLBAR ================*/

::-webkit-scrollbar{
width:10px;
}

::-webkit-scrollbar-track{
background:#eef5ff;
}

::-webkit-scrollbar-thumb{
background:#2563eb;
border-radius:20px;
}

::-webkit-scrollbar-thumb:hover{
background:#0B3D91;
}

/*================ SELECTION ================*/

::selection{
background:#2563eb;
color:#fff;
}

/*================ BUTTON EFFECT ================*/

.btn1,
.btn2,
.acc-btn{
transition:0.3s ease;
}

.btn1:hover,
.btn2:hover{
box-shadow:0 10px 25px rgba(37,99,235,.35);
}

.acc-item:hover{
border-left:5px solid #2563eb;
}

/*================ CARD EFFECT ================*/

.tip{
position:relative;
overflow:hidden;
}

.tip::before{

content:"";

position:absolute;

top:0;
left:-100%;

width:100%;
height:5px;

background:#2563eb;

transition:.5s;

}

.tip:hover::before{
left:0;
}

/*================ FOOTER ICONS ================*/

.footer-container a::before{



color:#60a5fa;

}

/*================ END CSS ================*/
</style>
</head>
<body>

<!--================ HEADER ================-->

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

<li><a href="home.php">Home</a></li>

<li><a href="career.php">Career</a></li>

<li><a href="company.php">Company</a></li>

<li><a href="resume-builder.php">Resume Builder</a></li>

<li><a href="interview.php">Interview</a></li>

<li><a href="feedback.php">Feedback</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>

</nav>

</header>

<!--================ HERO SECTION ================-->

<section class="hero">

<div class="hero-content">

<span class="tag">
💻 NEXT STEP CODING PRACTICE
</span>

<h1>Master Coding Interview Questions</h1>

<p>

Practice the most frequently asked coding interview questions for placement and improve your programming skills.

</p>

<div class="hero-btn">

<a href="#questions" class="btn1">

<i class="fa-solid fa-play"></i>

Start Practice

</a>

<a href="#tips" class="btn2">

<i class="fa-solid fa-lightbulb"></i>

Coding Tips

</a>

</div>

</div>

</section>



<!--================ QUESTIONS ================-->

<section class="question-section" id="questions">

<h2>Popular Coding Interview Questions</h2>

<div class="accordion">

<div class="acc-item">

<button class="acc-btn">

1. Write a Program to Print Hello World.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Print <b>Hello World</b> on the screen.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

2. Write a Program to Swap Two Numbers.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Swap two numbers using and without a third variable.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

3. Write a Program to Check Prime Number.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Check whether a given number is Prime or Not.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

4. Write a Program to Find Factorial.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Find factorial using loop or recursion.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

5. Write a Program for Fibonacci Series.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Print Fibonacci series up to N terms.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

6. Write a Program to Reverse a String.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Reverse a string using loop.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

7. Write a Program to Check Palindrome.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Check whether a number or string is palindrome.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

8. Write a Program to Find Largest Number in an Array.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Find the maximum element in the array.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

9. Write a Program to Check Armstrong Number.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Check whether the entered number is Armstrong Number.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

10. Write a Program to Find Second Largest Number in an Array.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Find the second largest element in the array.

</div>

</div>

</div>

</section><!--================ CODING TIPS ================-->

<section class="tips" id="tips">

<h2>Coding Interview Tips</h2>

<div class="tips-box">

<div class="tip">
<i class="fa-solid fa-code"></i>
<h3>Practice Daily</h3>
<p>Practice coding every day to improve your logical thinking.</p>
</div>

<div class="tip">
<i class="fa-solid fa-lightbulb"></i>
<h3>Understand Logic</h3>
<p>Always understand the logic before writing the program.</p>
</div>

<div class="tip">
<i class="fa-solid fa-clock"></i>
<h3>Manage Time</h3>
<p>Try to solve coding problems within a fixed time limit.</p>
</div>

<div class="tip">
<i class="fa-solid fa-laptop-code"></i>
<h3>Write Clean Code</h3>
<p>Write simple, readable and optimized programs.</p>
</div>

</div>

</section>

<!--================ FOOTER ================-->

<footer>

<div class="footer-container">

<div>

<h2>NEXT STEP</h2>

<p>
Your Journey to a Successful Career Starts Here.
Practice coding daily and crack placement interviews.
</p>

</div>

<div>

<h3>Quick Links</h3>

<a href="home.php">Home</a>
<a href="career.php">Career</a>
<a href="company.php">Company</a>
<a href="interview.php">Interview</a>
<a href="feedback.php">Feedback</a>

</div>

<div>

<h3>Contact</h3>

<p>Email : nextstep@gmail.com</p>
<p>Kolhapur, Maharashtra</p>

</div>

</div>

<p class="copy">
© 2026 NEXT STEP | All Rights Reserved.
</p>

</footer>

<script>

const buttons = document.querySelectorAll(".acc-btn");

buttons.forEach(button => {

button.addEventListener("click", function(){

const content = this.nextElementSibling;
const icon = this.querySelector("i");

document.querySelectorAll(".acc-content").forEach(item => {

if(item !== content){
item.style.display = "none";
}

});

document.querySelectorAll(".acc-btn i").forEach(i => {

if(i !== icon){
i.classList.remove("fa-minus");
i.classList.add("fa-plus");
}

});

if(content.style.display === "block"){

content.style.display = "none";
icon.classList.remove("fa-minus");
icon.classList.add("fa-plus");

}
else{

content.style.display = "block";
icon.classList.remove("fa-plus");
icon.classList.add("fa-minus");

}

});

});

</script>

</body>

</html>