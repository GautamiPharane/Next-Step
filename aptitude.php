<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Aptitude Test | NEXT STEP</title>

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
background:linear-gradient(rgba(8,20,45,.85),rgba(8,20,45,.85));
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
font-size:15px;
margin-bottom:25px;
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
background:#28a745;
color:#fff;
padding:12px 28px;
border:none;
border-radius:8px;
cursor:pointer;
font-size:17px;
margin-left:15px;
}

.btn2:hover{
background:#1f8a36;
}

/*================ APTITUDE QUESTIONS ================*/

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
font-size:20px;
color:#2563eb;
}

.acc-content{
display:none;
padding:20px 25px;
background:#f8fbff;
border-top:1px solid #ddd;
}

/*================ APTITUDE TIPS ================*/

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
text-decoration:none;
line-height:28px;
}

.footer-container a{
display:block;
margin-bottom:10px;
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
}/*================ ANIMATION ================*/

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

/*================ SCROLLBAR ================*/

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

/*================ TEXT SELECTION ================*/

::selection{
background:#2563eb;
color:#fff;
}

/*================ BUTTON EFFECT ================*/

.btn1,
.btn2,
.acc-btn{
transition:.3s ease;
}

.btn1:hover,
.btn2:hover{
box-shadow:0 10px 25px rgba(37,99,235,.35);
}

.acc-item:hover{
border-left:5px solid #2563eb;
}

/*================ TIP EFFECT ================*/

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

/*================ FOOTER EFFECT ================*/

.footer-container a::before{
color:#60a5fa;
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

}

/*================ END CSS ================*/

</style>

</head><body>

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

📊 NEXT STEP APTITUDE TEST

</span>

<h1>

Aptitude Interview Preparation

</h1>

<p>

Practice the most frequently asked aptitude questions for placement interviews and improve your problem-solving skills.

</p>

<div class="hero-btn">

<a href="#questions" class="btn1">

<i class="fa-solid fa-play"></i>

Start Practice

</a>

<a href="#tips" class="btn2">

<i class="fa-solid fa-lightbulb"></i>

Aptitude Tips

</a>

</div>

</div>

</section>


<section class="question-section" id="questions">

<h2>Top Aptitude MCQ Test</h2>

<form id="quizForm">

<div class="accordion">

<div class="acc-item">

<button type="button" class="acc-btn">
Question 1
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>What is 25% of 200?</b></p>

<label><input type="radio" name="q1" value="0">25</label><br><br>

<label><input type="radio" name="q1" value="0">40</label><br><br>

<label><input type="radio" name="q1" value="1">50</label><br><br>

<label><input type="radio" name="q1" value="0">75</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 2
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>A shopkeeper buys an item for ?800 and sells it for ?920. Find the profit percentage.</b></p>

<label><input type="radio" name="q2" value="0">10%</label><br><br>

<label><input type="radio" name="q2" value="0">12%</label><br><br>

<label><input type="radio" name="q2" value="1">15%</label><br><br>

<label><input type="radio" name="q2" value="0">20%</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 3
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>The average of 12,18,20,10 and 15 is?</b></p>

<label><input type="radio" name="q3" value="0">14</label><br><br>

<label><input type="radio" name="q3" value="1">15</label><br><br>

<label><input type="radio" name="q3" value="0">16</label><br><br>

<label><input type="radio" name="q3" value="0">17</label>

</div>
</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 4
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>A completes a work in 10 days. How many days are needed for 50% work?</b></p>

<label><input type="radio" name="q4" value="0">3</label><br><br>

<label><input type="radio" name="q4" value="1">5</label><br><br>

<label><input type="radio" name="q4" value="0">6</label><br><br>

<label><input type="radio" name="q4" value="0">8</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 5
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>A car travels at 60 km/h for 3 hours. Distance covered?</b></p>

<label><input type="radio" name="q5" value="0">120 km</label><br><br>

<label><input type="radio" name="q5" value="0">150 km</label><br><br>

<label><input type="radio" name="q5" value="1">180 km</label><br><br>

<label><input type="radio" name="q5" value="0">200 km</label>

</div>
</div>
<div class="acc-item">

<button type="button" class="acc-btn">
Question 6
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>The ratio of boys to girls is 5:4. If there are 20 girls, how many boys are there?</b></p>

<label><input type="radio" name="q6" value="0">20</label><br><br>

<label><input type="radio" name="q6" value="0">22</label><br><br>

<label><input type="radio" name="q6" value="1">25</label><br><br>

<label><input type="radio" name="q6" value="0">30</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 7
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>Find the Simple Interest on ?5,000 at 8% per annum for 2 years.</b></p>

<label><input type="radio" name="q7" value="0">?700</label><br><br>

<label><input type="radio" name="q7" value="0">?750</label><br><br>

<label><input type="radio" name="q7" value="1">?800</label><br><br>

<label><input type="radio" name="q7" value="0">?900</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 8
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>Which formula is used to calculate Compound Interest?</b></p>

<label><input type="radio" name="q8" value="0">SI = PRT / 100</label><br><br>

<label><input type="radio" name="q8" value="1">A = P(1 + R/100)<sup>T</sup></label><br><br>

<label><input type="radio" name="q8" value="0">D = ST</label><br><br>

<label><input type="radio" name="q8" value="0">None of these</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 9
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>What is the probability of getting 6 on a fair dice?</b></p>

<label><input type="radio" name="q9" value="0">1/2</label><br><br>

<label><input type="radio" name="q9" value="0">1/3</label><br><br>

<label><input type="radio" name="q9" value="1">1/6</label><br><br>

<label><input type="radio" name="q9" value="0">1/12</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 10
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>Find the next number in the series: 2, 6, 12, 20, 30, ?</b></p>

<label><input type="radio" name="q10" value="0">36</label><br><br>

<label><input type="radio" name="q10" value="0">40</label><br><br>

<label><input type="radio" name="q10" value="1">42</label><br><br>

<label><input type="radio" name="q10" value="0">44</label>

</div>

</div><div class="acc-item">

<button type="button" class="acc-btn">
Question 11
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>If CAT = DBU, then DOG = ?</b></p>

<label><input type="radio" name="q11" value="1">EPH</label><br><br>

<label><input type="radio" name="q11" value="0">DPH</label><br><br>

<label><input type="radio" name="q11" value="0">FQI</label><br><br>

<label><input type="radio" name="q11" value="0">EPG</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 12
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>Rahul is the son of Priya. Priya is the sister of Amit. How is Amit related to Rahul?</b></p>

<label><input type="radio" name="q12" value="0">Father</label><br><br>

<label><input type="radio" name="q12" value="1">Uncle</label><br><br>

<label><input type="radio" name="q12" value="0">Brother</label><br><br>

<label><input type="radio" name="q12" value="0">Grandfather</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 13
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>If BOOK is coded as CPPL, then PEN is coded as?</b></p>

<label><input type="radio" name="q13" value="1">QFO</label><br><br>

<label><input type="radio" name="q13" value="0">PEO</label><br><br>

<label><input type="radio" name="q13" value="0">RGP</label><br><br>

<label><input type="radio" name="q13" value="0">QEN</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 14
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>A company sold 500 units in January and 700 units in February. What is the increase in sales?</b></p>

<label><input type="radio" name="q14" value="0">100</label><br><br>

<label><input type="radio" name="q14" value="0">150</label><br><br>

<label><input type="radio" name="q14" value="1">200</label><br><br>

<label><input type="radio" name="q14" value="0">250</label>

</div>

</div>

<div class="acc-item">

<button type="button" class="acc-btn">
Question 15
<i class="fa-solid fa-plus"></i>
</button>

<div class="acc-content">

<p><b>How many ways can 3 students be selected from 5 students?</b></p>

<label><input type="radio" name="q15" value="0">5</label><br><br>

<label><input type="radio" name="q15" value="0">8</label><br><br>

<label><input type="radio" name="q15" value="1">10</label><br><br>

<label><input type="radio" name="q15" value="0">15</label>

</div>

</div>

</div>

<div style="text-align:center;margin-top:40px;">

<button type="button" class="btn1" onclick="checkScore()">
Submit Test
</button>

<button type="button" class="btn2" id="retryBtn" onclick="resetTest()" style="display:none;">
Try Again
</button>

</div>

<div id="result"
style="display:none;
max-width:700px;
margin:30px auto;
padding:25px;
background:#ffffff;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.2);
text-align:center;">
</div>

</form>

</section>
</div><!--================ APTITUDE TIPS ================-->

<section class="tips" id="tips">

<h2>Aptitude Preparation Tips</h2>

<div class="tips-box">

<div class="tip">
<i class="fa-solid fa-calculator"></i>
<h3>Practice Daily</h3>
<p>Solve aptitude questions every day to improve speed and accuracy.</p>
</div>

<div class="tip">
<i class="fa-solid fa-clock"></i>
<h3>Manage Time</h3>
<p>Learn to solve questions quickly within the given time.</p>
</div>

<div class="tip">
<i class="fa-solid fa-brain"></i>
<h3>Improve Logic</h3>
<p>Strengthen your logical thinking and problem-solving skills.</p>
</div>

<div class="tip">
<i class="fa-solid fa-chart-line"></i>
<h3>Revise Formulas</h3>
<p>Remember important aptitude formulas before every test.</p>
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
Practice aptitude daily and crack placement interviews.
</p>

</div>

<div>

<h3>Quick Links</h3>

<a href="home.php">Home</a>
<a href="career.php">Career</a>
<a href="company.php">Company</a>
<a href="resume-builder.php">Resume Builder</a>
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

function checkScore(){

let total = 15;
let score = 0;

for(let i=1;i<=15;i++){

let ans=document.querySelector('input[name="q'+i+'"]:checked');

if(ans){

if(ans.value=="1"){

score++;

}

}

}

let wrong=total-score;

let percentage=((score/total)*100).toFixed(2);

let performance="";

if(percentage>=80){

performance="????? Excellent";

}

else if(percentage>=60){

performance="???? Good";

}

else if(percentage>=40){

performance="??? Average";

}

else{

performance="?? Needs Improvement";

}

document.getElementById("result").style.display="block";

document.getElementById("retryBtn").style.display="inline-block";

document.getElementById("result").innerHTML=`

<h2 style="color:#2563eb;">Aptitude Test Result</h2>

<hr>

<p><b>Total Questions :</b> ${total}</p>

<p><b>Correct Answers :</b> ${score}</p>

<p><b>Wrong Answers :</b> ${wrong}</p>

<p><b>Score :</b> ${score}/${total}</p>

<p><b>Percentage :</b> ${percentage}%</p>

<h3 style="color:green;">${performance}</h3>

`;

window.scrollTo({

top:document.getElementById("result").offsetTop-80,

behavior:"smooth"

});

}

function resetTest(){

document.getElementById("quizForm").reset();

document.getElementById("result").style.display="none";

document.getElementById("retryBtn").style.display="none";

window.scrollTo({

top:0,

behavior:"smooth"

});

}

const buttons = document.querySelectorAll(".acc-btn");

buttons.forEach(function(button){

button.addEventListener("click", function(){

const content = this.nextElementSibling;

if(content.style.display === "block"){

content.style.display = "none";

this.querySelector("i").classList.remove("fa-minus");
this.querySelector("i").classList.add("fa-plus");

}else{

content.style.display = "block";

this.querySelector("i").classList.remove("fa-plus");
this.querySelector("i").classList.add("fa-minus");

}

});

});

</script>

</body>

</html>
