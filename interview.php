<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Interview Practice | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

html{
scroll-behavior:smooth;
}

body{
background:#f4f8ff;
color:#333;
overflow-x:hidden;
}

/*================ HEADER ================*/

header{

position:fixed;

top:0;
left:0;

width:100%;

height:85px;

background:rgba(0,0,0,.9);

display:flex;

justify-content:space-between;

align-items:center;

padding:0 60px;

z-index:9999;

box-shadow:0 5px 20px rgba(0,0,0,.25);

}

body{

padding-top:85px;

}

.logo{

display:flex;

align-items:center;

}

.logo img{

width:65px;

height:65px;

border-radius:50%;

margin-right:15px;

}

.logo h2{

color:#fff;

font-size:30px;

}

.logo p{

color:#ddd;

font-size:13px;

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

font-weight:bold;

transition:.3s;

}

nav ul li a:hover{

color:#4da3ff;

}

/*================ HERO ================*/

.hero{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

text-align:center;

padding:100px 8%;

background:
linear-gradient(rgba(0,25,60,.75),
rgba(0,25,60,.75)),
url("image/interview-bg.jpg");

background-size:cover;

background-position:center;

background-attachment:fixed;

}

.hero-content{

max-width:900px;

animation:fadeUp 1s ease;

}

.tag{

display:inline-block;

padding:10px 25px;

background:rgba(255,255,255,.15);

border-radius:40px;

color:#fff;

margin-bottom:25px;

backdrop-filter:blur(8px);

}

.hero h1{

font-size:65px;

color:#fff;

margin-bottom:20px;

}

.hero p{

font-size:22px;

color:#e4edff;

line-height:36px;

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

padding:16px 38px;

text-decoration:none;

border-radius:50px;

font-size:18px;

font-weight:bold;

transition:.4s;

}

.btn1:hover{

background:#1d4ed8;

transform:translateY(-6px);

}

.btn2{

background:#fff;

color:#111;

padding:16px 38px;

text-decoration:none;

border-radius:50px;

font-size:18px;

font-weight:bold;

transition:.4s;

}

.btn2:hover{

background:#dbeafe;

transform:translateY(-6px);

}

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(40px);

}

to{

opacity:1;

transform:translateY(0);

}

}

/*================ RESPONSIVE ================*/

@media(max-width:768px){

header{

padding:0 20px;

flex-direction:column;

height:auto;

padding-top:15px;

padding-bottom:15px;

}

nav ul{

flex-wrap:wrap;

justify-content:center;

}

nav ul li{

margin:10px;

}

.hero h1{

font-size:42px;

line-height:55px;

}

.hero p{

font-size:18px;

line-height:30px;

}

.search-box{

width:100%;

}

}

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

<li><a href="resume-builder.php">Resume</a></li>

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

🔥 NEXT STEP INTERVIEW PORTAL

</span>

<h1>

Crack Your Dream Job Interview

</h1>

<p>

Prepare for HR, Technical, Coding, Aptitude and Mock Interviews of top companies.

</p>

<div class="hero-btn">

<a href="#practice" class="btn1">

<i class="fa-solid fa-play"></i>

Start Practice

</a>

<a href="download-interview-pdf.php" class="btn2">

<img src="icon/pdf.png" width="50">

Download PDF

</a>

</div>

</div>

</section>

<style>

/*================ INTERVIEW SECTION ================*/

.interview{

padding:90px 8%;

background:#f8fbff;

}

.interview h2{

text-align:center;

font-size:45px;

color:#0B3D91;

margin-bottom:60px;

}

.cards{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(320px,1fr));

gap:35px;

}

.card{

background:#fff;

padding:35px;

border-radius:20px;

text-align:center;

box-shadow:0 15px 35px rgba(0,0,0,.10);

transition:.4s;

border-top:5px solid #2563eb;

}

.card:hover{

transform:translateY(-15px);

box-shadow:0 25px 45px rgba(37,99,235,.25);

}

.card i{

width:90px;

height:90px;

line-height:90px;

border-radius:50%;

background:#2563eb;

color:#fff;

font-size:35px;

margin-bottom:25px;

}

.card h3{

font-size:28px;

color:#0B3D91;

margin-bottom:15px;

}

.card p{

font-size:16px;

line-height:28px;

color:#555;

margin-bottom:25px;

}

.card a{

display:inline-block;

background:#2563eb;

color:#fff;

text-decoration:none;

padding:14px 30px;

border-radius:40px;

font-weight:bold;

transition:.3s;

}

.card a:hover{

background:#0B3D91;

transform:scale(1.05);

}/*================ INTERVIEW TIPS ================*/

.tips{
padding:90px 8%;
background:#eef6ff;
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
box-shadow:0 10px 25px rgba(0,0,0,.1);
transition:.4s;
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
color:#555;
line-height:28px;
}

/*================ COMPANY SECTION ================*/

.companies{
padding:90px 8%;
background:#fff;
}

.companies h2{
text-align:center;
font-size:42px;
color:#0B3D91;
margin-bottom:50px;
}

.company-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:25px;
}

.company-grid a{
display:block;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
color:#fff;
text-decoration:none;
padding:22px;
text-align:center;
border-radius:15px;
font-size:20px;
font-weight:bold;
transition:.4s;
}

.company-grid a:hover{
transform:translateY(-8px);
box-shadow:0 15px 30px rgba(37,99,235,.30);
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
line-height:28px;
color:#cbd5e1;
}

.footer-container a{
display:block;
text-decoration:none;
color:#cbd5e1;
margin-bottom:10px;
transition:.3s;
}

.footer-container a:hover{
color:#60a5fa;
padding-left:8px;
}

.copy{
text-align:center;
margin-top:25px;
padding-top:20px;
border-top:1px solid rgba(255,255,255,.2);
color:#cbd5e1;
font-size:15px;
}

</style>

<!--================ INTERVIEW PRACTICE ================-->

<section class="interview" id="practice">

<h2>Choose Interview Category</h2>

<div class="cards">

<div class="card">

<img src="icon/interview.png" width="50">

<h3>HR Interview</h3>

<p>
Practice self introduction, strengths, weaknesses,
salary discussion, career goals and HR interview questions.
</p>

<a href="hr.php">Start Practice</a>

</div>

<div class="card">

<img src="icon/technical.png" width="50">

<h3>Technical Interview</h3>

<p>
Prepare C, C++, Java, PHP, HTML, CSS,
JavaScript, SQL, DBMS, Operating System
and Computer Networks.
</p>

<a href="technical.php">Start Practice</a>

</div>

<div class="card">

<img src="icon/code.png" width="50">
<h3>Coding Practice</h3>

<p>
Solve coding questions from Easy, Medium
and Hard level with answers and explanations.
</p>

<a href="coding.php">Start Practice</a>

</div>

<div class="card">

<img src="icon/test.png" width="50">

<h3>Aptitude Test</h3>

<p>
Practice Quantitative Aptitude,
Logical Reasoning, Verbal Ability,
Time & Work, Profit & Loss and DI.
</p>

<a href="aptitude.php">Start Practice</a>

</div>

<div class="card">

<img src="icon/resume.png" width="50">
<h3>Resume Interview</h3>

<p>
Learn resume-based interview questions,
resume screening process and recruiter tips.
</p>

<a href="resume_interview.php">Start Practice</a>

</div>

<div class="card">

<img src="icon/video-camera.png" width="50">

<h3>Mock Interview</h3>

<p>
Take a complete mock interview,
improve communication skills
and evaluate your performance.
</p>

<a href="mock-interview.php">Start Practice</a>

</div>

</div>

</section><!--================ INTERVIEW TIPS ================-->

<section class="tips">

<h2>Interview Success Tips</h2>

<div class="tips-box">

<div class="tip">
<img src="icon/interview.png" width="50">
<h3>Be Confident</h3>
<p>Answer confidently and maintain positive body language.</p>
</div>

<div class="tip">
<img src="icon/resume.png" width="50">
<h3>Know Your Resume</h3>
<p>Know every project, internship and skill mentioned in your resume.</p>
</div>

<div class="tip">
<img src="icon/chat.png" width="50">
<h3>Communication</h3>
<p>Speak clearly, listen carefully and explain your answers properly.</p>
</div>

<div class="tip">
<img src="icon/timer.png" width="50">
<h3>Practice Daily</h3>
<p>Practice HR, Technical and Aptitude questions every day.</p>
</div>

</div>

</section>

<!--================ TOP COMPANIES ================-->

<section class="companies">

<h2>Practice for Top Companies</h2>

<div class="company-grid">

<a href="google.php">Google</a>

<a href="microsoft.php">Microsoft</a>

<a href="amazon.php">Amazon</a>

<a href="tcs.php">TCS</a>

<a href="infosys.php">Infosys</a>

<a href="accenture.php">Accenture</a>

</div>

</section>

<!--================ FOOTER ================-->

<footer>

<div class="footer-container">

<div>

<h2>NEXT STEP</h2>

<p>
Your Journey to a Successful Career Starts Here.
Practice interviews and get placement ready.
</p>

</div>

<div>

<h3>Quick Links</h3>

<a href="home.php">Home</a>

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

© 2026 NEXT STEP | All Rights Reserved.

</p>

</footer>

</body>
</html>