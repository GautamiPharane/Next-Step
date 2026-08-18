
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Coding Practice | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>/*================ RESET ================*/

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
scroll-behavior:smooth;
}

body{
background:#f5f8fc;
color:#333;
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
box-shadow:0 5px 20px rgba(0,0,0,.3);
}

.logo{
display:flex;
align-items:center;
}

.logo img{
width:70px;
height:70px;
border-radius:50%;
margin-right:15px;
}

.logo h2{
color:#fff;
font-size:30px;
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
padding-bottom:5px;
}

nav ul li a:hover{
color:#2563eb;
border-bottom:2px solid #2563eb;
}

/*================ HERO SECTION ================*/

.hero{
padding:90px 8%;
background:linear-gradient(135deg,#0B3D91,#2563eb);
text-align:center;
color:#fff;
}

.hero h1{
font-size:55px;
margin-bottom:20px;
}

.hero p{
font-size:20px;
max-width:900px;
margin:auto;
line-height:34px;
opacity:.95;
}

.hero-btn{
margin-top:35px;
display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;
}

.btn1,
.btn2{
padding:15px 35px;
border-radius:50px;
text-decoration:none;
font-weight:bold;
transition:.3s;
}

.btn1{
background:#fff;
color:#0B3D91;
}

.btn1:hover{
background:#dbeafe;
}

.btn2{
background:transparent;
border:2px solid #fff;
color:#fff;
}

.btn2:hover{
background:#fff;
color:#0B3D91;
}

/*================ SEARCH ================*/

.search-section{
padding:50px 8%;
background:#eef5ff;
}

.search-box{
max-width:750px;
margin:auto;
display:flex;
background:#fff;
border-radius:50px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.search-box input{
flex:1;
padding:18px 25px;
border:none;
outline:none;
font-size:18px;
}

.search-box button{
width:80px;
background:#2563eb;
color:#fff;
border:none;
font-size:22px;
cursor:pointer;
transition:.3s;
}

.search-box button:hover{
background:#0B3D91;
}/*================ CODING CATEGORIES ================*/

.coding-section{
padding:80px 8%;
background:#ffffff;
}

.coding-section h2{
text-align:center;
font-size:42px;
color:#0B3D91;
margin-bottom:15px;
}

.coding-section .sub-title{
text-align:center;
font-size:18px;
color:#666;
margin-bottom:60px;
}

.coding-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.coding-card{
background:#fff;
padding:35px 30px;
text-align:center;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
border-top:5px solid #2563eb;
transition:.4s;
}

.coding-card:hover{
transform:translateY(-12px);
box-shadow:0 20px 35px rgba(37,99,235,.20);
}

.coding-card i{
font-size:55px;
color:#2563eb;
margin-bottom:20px;
}

.coding-card h3{
font-size:24px;
color:#0B3D91;
margin-bottom:15px;
}

.coding-card p{
font-size:15px;
color:#555;
line-height:28px;
margin-bottom:25px;
}

.coding-card a{
display:inline-block;
padding:12px 28px;
background:#2563eb;
color:#fff;
text-decoration:none;
border-radius:30px;
font-weight:bold;
transition:.3s;
}

.coding-card a:hover{
background:#0B3D91;
}

/*================ DIFFICULTY LEVEL ================*/

.level-section{
padding:80px 8%;
background:#eef5ff;
}

.level-section h2{
text-align:center;
font-size:40px;
color:#0B3D91;
margin-bottom:45px;
}

.level-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.level-card{
background:#fff;
padding:35px;
border-radius:18px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.3s;
}

.level-card:hover{
transform:translateY(-10px);
}

.level-card i{
font-size:55px;
color:#2563eb;
margin-bottom:20px;
}

.level-card h3{
font-size:24px;
color:#0B3D91;
margin-bottom:15px;
}

.level-card p{
font-size:15px;
line-height:28px;
color:#555;
margin-bottom:25px;
}

.level-card a{
display:inline-block;
padding:12px 28px;
background:#2563eb;
color:#fff;
text-decoration:none;
border-radius:30px;
font-weight:bold;
transition:.3s;
}

.level-card a:hover{
background:#0B3D91;
}/*================ CODING QUESTIONS ================*/

.question-section{
padding:80px 8%;
background:#f8fbff;
}

.question-section h2{
text-align:center;
font-size:42px;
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
box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.acc-btn{
width:100%;
padding:22px 25px;
background:#fff;
border:none;
display:flex;
justify-content:space-between;
align-items:center;
font-size:18px;
font-weight:600;
cursor:pointer;
transition:.3s;
text-align:left;
}

.acc-btn:hover{
background:#eef5ff;
}

.acc-btn i{
color:#2563eb;
font-size:18px;
}

.acc-content{
display:none;
padding:20px 25px;
background:#f8fbff;
border-top:1px solid #e5e7eb;
line-height:30px;
color:#555;
}

/*================ CODING TIPS ================*/

.tips{
padding:80px 8%;
background:#eef5ff;
}

.tips h2{
text-align:center;
font-size:42px;
color:#0B3D91;
margin-bottom:45px;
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
box-shadow:0 10px 25px rgba(0,0,0,.08);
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
color:#0B3D91;
margin-bottom:15px;
}

.tip p{
line-height:28px;
color:#555;
}

/*================ FOOTER ================*/

footer{
background:#0f172a;
color:#fff;
padding:70px 8% 25px;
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

.footer-container p{
color:#cbd5e1;
line-height:28px;
}

.footer-container a{
display:block;
color:#cbd5e1;
text-decoration:none;
margin-bottom:12px;
transition:.3s;
}

.footer-container a:hover{
color:#60a5fa;
padding-left:8px;
}

.copy{
text-align:center;
margin-top:30px;
padding-top:20px;
border-top:1px solid rgba(255,255,255,.2);
color:#cbd5e1;
}

/*================ RESPONSIVE ================*/

@media(max-width:992px){

header{
padding:0 25px;
}

nav ul li{
margin-left:18px;
}

.hero h1{
font-size:42px;
}

}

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
font-size:34px;
}

.hero p{
font-size:17px;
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

.coding-grid,
.level-grid,
.tips-box{
grid-template-columns:1fr;
}

}<body>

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
<li><a href="resume-builder.php">Resume</a></li>
<li><a href="interview.php">Interview</a></li>
<li><a href="feedback.php">Feedback</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>

</nav>

</header>

<!--================ HERO ================-->

<section class="hero">

<h1>Coding Practice</h1>

<p>

Improve your coding skills by solving interview coding questions asked in top companies like Google, Amazon, Microsoft, Infosys, TCS and Accenture.

</p>

<div class="hero-btn">

<a href="#coding" class="btn1">Start Coding</a>

<a href="#questions" class="btn2">View Questions</a>

</div>

</section>

<!--================ SEARCH ================-->

<section class="search-section">

<div class="search-box">

<input type="text" placeholder="Search Coding Questions...">

<button>

<i class="fa-solid fa-magnifying-glass"></i>

</button>

</div>

</section>

<!--================ CODING CATEGORIES ================-->

<section class="coding-section" id="coding">

<h2>Coding Languages</h2>

<p class="sub-title">

Choose your programming language and start practice.

</p>

<div class="coding-grid">

<div class="coding-card">

<i class="fa-solid fa-c"></i>

<h3>C Programming</h3>

<p>Practice basic to advanced C programming coding questions.</p>

<a href="c-coding.php">Practice</a>

</div>

<div class="coding-card">

<i class="fa-solid fa-code"></i>

<h3>C++</h3>

<p>Practice OOP, STL and competitive programming questions.</p>

<a href="cpp-coding.php">Practice</a>

</div>

<div class="coding-card">

<i class="fa-brands fa-java"></i>

<h3>Java</h3>

<p>Practice Java coding questions with solutions.</p>

<a href="java-coding.php">Practice</a>

</div>

<div class="coding-card">

<i class="fa-brands fa-python"></i>

<h3>Python</h3>

<p>Practice Python interview coding questions.</p>

<a href="python-coding.php">Practice</a>

</div>

<div class="coding-card">

<i class="fa-brands fa-php"></i>

<h3>PHP</h3>

<p>Practice PHP backend coding interview questions.</p>

<a href="php-coding.php">Practice</a>

</div>

<div class="coding-card">

<i class="fa-brands fa-js"></i>

<h3>JavaScript</h3>

<p>Practice JavaScript coding and DOM questions.</p>

<a href="javascript-coding.php">Practice</a>

</div>

</div>

</section>

<!--================ DIFFICULTY LEVEL ================-->

<section class="level-section">

<h2>Select Difficulty Level</h2>

<div class="level-grid">

<div class="level-card">

<i class="fa-solid fa-seedling"></i>

<h3>Easy</h3>

<p>Basic coding questions for beginners.</p>

<a href="easy.php">Start</a>

</div>

<div class="level-card">

<i class="fa-solid fa-fire"></i>

<h3>Medium</h3>

<p>Intermediate coding questions for placement preparation.</p>

<a href="medium.php">Start</a>

</div>

<div class="level-card">

<i class="fa-solid fa-trophy"></i>

<h3>Hard</h3>

<p>Advanced coding interview questions asked by top companies.</p>

<a href="hard.php">Start</a>

</div>

</div>

</section>

<!--================ CODING QUESTIONS ================-->

<section class="question-section" id="questions">

<h2>Popular Coding Questions</h2>

<div class="accordion">

<div class="acc-item">

<button class="acc-btn">

Write a program to reverse a string.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Use loops or built-in string functions to reverse the given string.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

Write a program to check palindrome.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Compare the original string with the reversed string.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

Find the largest number in an array.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Traverse the array and compare every element with the maximum value.

</div>

</div>

<div class="acc-item">

<button class="acc-btn">

Write Fibonacci series program.

<i class="fa-solid fa-plus"></i>

</button>

<div class="acc-content">

Generate the series using loops or recursion.

</div>

</div>

</div>

</section><!--================ CODING TIPS ================-->

<section class="tips">

<h2>Coding Interview Tips</h2>

<div class="tips-box">

<div class="tip">

<i class="fa-solid fa-code"></i>

<h3>Practice Daily</h3>

<p>
Solve at least 2 to 3 coding problems every day to improve your logic.
</p>

</div>

<div class="tip">

<i class="fa-solid fa-lightbulb"></i>

<h3>Think Before Coding</h3>

<p>
Understand the problem carefully before writing the solution.
</p>

</div>

<div class="tip">

<i class="fa-solid fa-clock"></i>

<h3>Improve Speed</h3>

<p>
Try solving coding questions within the given time limit.
</p>

</div>

<div class="tip">

<i class="fa-solid fa-laptop-code"></i>

<h3>Build Projects</h3>

<p>
Real projects improve your coding confidence during interviews.
</p>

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
Practice coding daily and crack top company interviews.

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

button.addEventListener("click", () => {

const content = button.nextElementSibling;

const icon = button.querySelector("i");

if(content.style.display==="block"){

content.style.display="none";

icon.classList.remove("fa-minus");

icon.classList.add("fa-plus");

}

else{

document.querySelectorAll(".acc-content").forEach(item=>{

item.style.display="none";

});

document.querySelectorAll(".acc-btn i").forEach(i=>{

i.classList.remove("fa-minus");

i.classList.add("fa-plus");

});

content.style.display="block";

icon.classList.remove("fa-plus");

icon.classList.add("fa-minus");

}

});

});

</script>

</body>

</html>