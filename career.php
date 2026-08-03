<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Career Guidance | NextStep</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#F8FAFC;
}

/*================ HEADER ================*/

header{
width:100%;
height:85px;
background:#0F172A;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 70px;
position:sticky;
top:0;
z-index:1000;
}

.logo{
font-size:32px;
font-weight:bold;
color:#fff;
}

.logo span{
color:#2563EB;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:30px;
}

nav ul li a{
text-decoration:none;
color:#fff;
font-size:17px;
transition:.3s;
}

nav ul li a:hover{
color:#60A5FA;
}

.login-btn{
background:#2563EB;
padding:12px 28px;
border-radius:8px;
text-decoration:none;
color:#fff;
}

.login-btn:hover{
background:#1D4ED8;
}

/*================ HERO ================*/

.hero{
width:90%;
margin:70px auto;
display:flex;
justify-content:space-between;
align-items:center;
}

.hero-text{
width:48%;
}

.hero-text h1{
font-size:60px;
line-height:75px;
color:#0F172A;
}

.hero-text span{
color:#2563EB;
}

.hero-text p{
font-size:18px;
color:#64748B;
line-height:30px;
margin:25px 0;
}

.hero-btn{
display:inline-block;
padding:15px 35px;
background:#2563EB;
color:#fff;
text-decoration:none;
border-radius:10px;
}

.hero-btn:hover{
background:#1D4ED8;
}

.hero-image{
width:45%;
}

.hero-image img{
width:100%;
}

</style>

</head>

<body>

<header>

<div class="logo">
<span>N</span> NextStep
</div>

<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="career.php">Career</a></li>
<li><a href="#">Courses</a></li>
<li><a href="#">Roadmap</a></li>
<li><a href="#">Resources</a></li>
<li><a href="#">Contact</a></li>
</ul>
</nav>

<a href="#" class="login-btn">Login</a>

</header>

<section class="hero">

<div class="hero-text">

<h1>
Choose Your
<span>Dream Career</span>
</h1>

<p>
Explore career roadmaps, salary packages, top companies, required skills and professional courses.
</p>

<a href="#" class="hero-btn">
Explore Careers
</a>

</div>

<div class="hero-image">

<img src="image/career_page.png" alt="Career" heigth=70% width=70%>

</div>

</section><!-- ================= SEARCH SECTION ================= -->

<style>

.search-section{
width:90%;
margin:20px auto 70px;
}

.search-box{
background:#fff;
padding:25px;
border-radius:18px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
display:flex;
gap:15px;
align-items:center;
}

.search-box input{
flex:1;
height:55px;
padding:0 20px;
font-size:17px;
border:1px solid #ddd;
border-radius:10px;
outline:none;
}

.search-box input:focus{
border:1px solid #2563EB;
}

.search-box button{
height:55px;
padding:0 35px;
background:#2563EB;
color:#fff;
border:none;
border-radius:10px;
font-size:17px;
cursor:pointer;
transition:.3s;
}

.search-box button:hover{
background:#1D4ED8;
}

</style>

<section class="search-section">

<div class="search-box">

<input type="text" placeholder="Search your dream career...">

<button>

<i class="fa-solid fa-magnifying-glass"></i>
Search

</button>

</div>

</section><!-- ================= POPULAR CAREER SECTION ================= -->

<style>

.career-section{
    width:90%;
    margin:70px auto;
}

.career-title{
    text-align:center;
    font-size:42px;
    color:#0F172A;
    margin-bottom:15px;
}

.career-subtitle{
    text-align:center;
    color:#64748B;
    font-size:18px;
    margin-bottom:40px;
}

.career-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.career-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.career-card:hover{
    transform:translateY(-10px);
}

.career-card img{
    width:100%;
    height:190px;
    object-fit:cover;
}

.career-card h3{
    padding:18px 18px 10px;
    color:#0F172A;
}

.career-card p{
    padding:0 18px;
    color:#64748B;
    line-height:25px;
}

.career-card a{
    display:inline-block;
    margin:20px 18px;
    padding:12px 28px;
    background:#2563EB;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
}

.career-card a:hover{
    background:#1D4ED8;
}

</style>

<section class="career-section">

<h2 class="career-title">Popular Career Paths</h2>

<p class="career-subtitle">
Choose your dream career and start your professional journey.
</p>

<div class="career-grid">

<div class="career-card">
<img src="image/software Development.jpg">
<h3>Software Development</h3>
<p>HTML, CSS, JavaScript, PHP, MySQL, React & Full Stack Development.</p>
<a href="software_development.php">Explore</a>
</div>

<div class="career-card">
<img src="image/Artificial Intelligence.jpg">
<h3>Artificial Intelligence</h3>
<p>Machine Learning, Deep Learning, Python and Generative AI.</p>
<a href="artificial_intelligence.php">Explore</a>
</div>

<div class="career-card">
<img src="image/Cyber Security.jpg">
<h3>Cyber Security</h3>
<p>Network Security, Ethical Hacking and Cyber Defence.</p>
<a href="cyber_security.php">Explore</a>
</div>

<div class="career-card">
<img src="image/Data science.jpg">
<h3>Data Science</h3>
<p>Data Analytics, Python, SQL, Power BI and Machine Learning.</p>
<a href="data_science.php">Explore</a>
</div>

<div class="career-card">
<img src="image/Cloud Computing.jpg">
<h3>Cloud Computing</h3>
<p>AWS, Azure, Google Cloud Platform and DevOps.</p>
<a href="cloud_computing.php">Explore</a>
</div>

<div class="career-card">
<img src="image/Mechanical Engineering.jpg">
<h3>Mechanical Enginerring</h3>
<p>CAD,CAM,Robotics,Manufacturing,Automation and Design.</p>
<a href="mechanical_engineering.php">Explore</a>
</div>

<div class="career-card">
<img src="image/civil eng.jpg">
<h3>Civil Enginerring</h3>
<p>Construction,Structural Desing surveying and Infrastructure.</p>
<a href="civil_engineering.php">Explore</a>
</div>

<div class="career-card">
<img src="image/Government Jobs.jpg">
<h3>Goverment Jobs</h3>
<p>UPS,MPSC,SCC,BANKING,Railway,Defence,and Police Exams.</p>
<a href="goverment_jobs.php">Explore</a>
</div>

</div>

</section><!-- ================= STATISTICS & WHY CHOOSE ================= -->

<style>

.stats{
width:90%;
margin:80px auto;
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
}

.stat-card{
background:#fff;
padding:35px;
border-radius:18px;
text-align:center;
box-shadow:0 8px 20px rgba(0,0,0,.08);
transition:.3s;
}

.stat-card:hover{
transform:translateY(-10px);
}

.stat-card i{
font-size:45px;
color:#2563EB;
margin-bottom:15px;
}

.stat-card h2{
font-size:35px;
color:#0F172A;
margin-bottom:10px;
}

.stat-card p{
font-size:18px;
color:#64748B;
}

/*================ WHY CHOOSE =================*/

.why-section{
width:90%;
margin:80px auto;
}

.why-title{
text-align:center;
font-size:42px;
color:#0F172A;
margin-bottom:45px;
}

.why-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
}

.why-card{
background:#fff;
padding:30px;
border-radius:18px;
text-align:center;
box-shadow:0 8px 20px rgba(0,0,0,.08);
transition:.3s;
}

.why-card:hover{
transform:translateY(-10px);
}

.why-card i{
font-size:42px;
color:#2563EB;
margin-bottom:18px;
}

.why-card h3{
margin-bottom:15px;
color:#0F172A;
}

.why-card p{
line-height:25px;
color:#64748B;
}

</style>

<section class="stats">

<div class="stat-card">
<i class="fa-solid fa-user-graduate"></i>
<h2>50K+</h2>
<p>Students Guided</p>
</div>

<div class="stat-card">
<i class="fa-solid fa-book-open"></i>
<h2>100+</h2>
<p>Career Options</p>
</div>

<div class="stat-card">
<i class="fa-solid fa-building"></i>
<h2>500+</h2>
<p>Top Companies</p>
</div>

<div class="stat-card">
<i class="fa-solid fa-award"></i>
<h2>95%</h2>
<p>Success Rate</p>
</div>

</section>

<section class="why-section">

<h2 class="why-title">Why Choose NextStep?</h2>

<div class="why-grid">

<div class="why-card">
<i class="fa-solid fa-road"></i>
<h3>Career Roadmap</h3>
<p>Step-by-step roadmap to achieve your dream career.</p>
</div>

<div class="why-card">
<i class="fa-solid fa-graduation-cap"></i>
<h3>Expert Courses</h3>
<p>Industry-ready courses designed by professionals.</p>
</div>

<div class="why-card">
<i class="fa-solid fa-indian-rupee-sign"></i>
<h3>Salary Guide</h3>
<p>Know fresher and experienced salary packages.</p>
</div>

<div class="why-card">
<i class="fa-solid fa-briefcase"></i>
<h3>Top Companies</h3>
<p>Explore companies and job opportunities for every career.</p>
</div>

</div>

</section><!-- ================= CALL TO ACTION & FOOTER ================= -->

<style>

.cta-section{
width:90%;
margin:80px auto;
background:linear-gradient(135deg,#2563EB,#1E40AF);
padding:60px;
border-radius:20px;
text-align:center;
color:#fff;
}

.cta-section h2{
font-size:42px;
margin-bottom:20px;
}

.cta-section p{
font-size:18px;
line-height:30px;
margin-bottom:30px;
}

.cta-btn{
display:inline-block;
padding:15px 35px;
background:#fff;
color:#2563EB;
text-decoration:none;
font-size:18px;
font-weight:bold;
border-radius:10px;
transition:.3s;
}

.cta-btn:hover{
background:#E2E8F0;
}

footer{
margin-top:80px;
background:#0F172A;
color:#fff;
padding:60px 10%;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:30px;
}

.footer-box h3{
margin-bottom:20px;
font-size:24px;
}

.footer-box p{
line-height:28px;
color:#CBD5E1;
}

.footer-box ul{
list-style:none;
}

.footer-box ul li{
margin:12px 0;
}

.footer-box ul li a{
text-decoration:none;
color:#CBD5E1;
transition:.3s;
}

.footer-box ul li a:hover{
color:#60A5FA;
}

.social{
margin-top:20px;
}

.social a{
display:inline-block;
width:45px;
height:45px;
line-height:45px;
text-align:center;
background:#2563EB;
color:#fff;
border-radius:50%;
margin-right:10px;
font-size:18px;
transition:.3s;
}

.social a:hover{
background:#60A5FA;
}

.copy{
margin-top:40px;
padding-top:20px;
border-top:1px solid #334155;
text-align:center;
color:#CBD5E1;
}

</style>

<section class="cta-section">

<h2>Start Your Career Journey Today</h2>

<p>
Build your future with professional courses, career roadmaps,
top companies and placement preparation.
</p>

<a href="#" class="cta-btn">Get Started</a>

</section>

<footer>

<div class="footer-grid">

<div class="footer-box">

<h3>NextStep</h3>

<p>
AI Career Guidance & Placement Portal that helps students
choose the right career path.
</p>

<div class="social">

<a href="#"><i class="fab fa-facebook-f"></i></a>

<a href="#"><i class="fab fa-instagram"></i></a>

<a href="#"><i class="fab fa-linkedin-in"></i></a>

<a href="#"><i class="fab fa-github"></i></a>

</div>

</div>

<div class="footer-box">

<h3>Quick Links</h3>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="career.php">Career</a></li>
<li><a href="#">Courses</a></li>
<li><a href="#">Roadmap</a></li>
</ul>

</div>

<div class="footer-box">

<h3>Resources</h3>

<ul>
<li><a href="#">Resume Builder</a></li>
<li><a href="#">Interview Questions</a></li>
<li><a href="#">Top Companies</a></li>
<li><a href="#">Career Blog</a></li>
</ul>

</div>

<div class="footer-box">

<h3>Contact</h3>

<p>Email : info@nextstep.com</p>
<p>Phone : +91 9876543210</p>
<p>Pune, Maharashtra</p>

</div>

</div>

<div class="copy">

© 2026 NextStep | AI Career Guidance & Placement Portal | All Rights Reserved.

</div>

</footer>

</body>
</html>