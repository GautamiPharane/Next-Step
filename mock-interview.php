<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mock Interview | NEXT STEP</title>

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

/*================ HERO SECTION ================*/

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
color:#dbeafe;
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

/*================ MOCK INTERVIEW QUESTIONS ================*/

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
font-size:16px;
line-height:28px;
color:#555;
}

/*================ MOCK INTERVIEW TIPS ================*/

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
color:#555;
line-height:28px;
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

🎤 NEXT STEP MOCK INTERVIEW

</span>

<h1>

Mock Interview Preparation

</h1>

<p>

Take a complete mock interview, improve communication skills and evaluate your interview performance with industry-level questions.

</p>

<div class="hero-btn">

<a href="#questions" class="btn1">

<i class="fa-solid fa-play"></i>

Start Mock Interview

</a>

<a href="#tips" class="btn2">

<i class="fa-solid fa-lightbulb"></i>

Interview Tips

</a>

</div>

</div>

</section>


<!--================ MOCK INTERVIEW QUESTIONS ================-->

<section class="question-section" id="questions">

<h2>Professional Mock Interview Questions</h2>

<div class="accordion">

<div class="acc-item">
<button class="acc-btn">
1. Tell me about yourself.
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Introduce yourself professionally, including your education, technical skills, projects and career goals.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
2. Why do you want to join our company?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Explain your interest in the company, its values and how your goals align with the organization.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
3. What makes you the right candidate for this role?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Highlight your technical skills, projects, achievements and willingness to learn.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
4. Explain your Final Year Project.
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Discuss the objective, technologies used, your role, challenges faced and project outcome.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
5. Describe a difficult problem you solved.
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Explain the situation, your approach, the solution and what you learned.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
6. Tell me about a time you worked in a team.
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Describe your responsibilities, collaboration and contribution to the team's success.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
7. What are your strengths?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Mention strengths that are relevant to the job with practical examples.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
8. What is your biggest weakness?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Mention a genuine weakness and explain how you are improving it.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
9. How do you handle pressure and deadlines?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Explain your planning, prioritization and time management skills.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
10. Describe a leadership experience.
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Share an example where you led a team or took initiative successfully.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
11. How do you resolve conflicts in a team?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Explain how you communicate, understand different viewpoints and reach a solution.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
12. Where do you see yourself in the next five years?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Discuss your professional growth, learning goals and career aspirations.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
13. How do you keep your technical knowledge updated?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Mention online courses, certifications, documentation, projects and continuous learning.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
14. If you don't know the answer to a question, what will you do?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Explain that you will stay calm, think logically and answer honestly instead of guessing.
</div>
</div>

<div class="acc-item">
<button class="acc-btn">
15. Do you have any questions for us?
<i class="fa-solid fa-plus"></i>
</button>
<div class="acc-content">
Ask thoughtful questions about the role, team, learning opportunities or company culture.
</div>
</div>

</div><!--================ MOCK INTERVIEW TIPS ================-->

<section class="tips" id="tips">

<h2>Professional Mock Interview Tips</h2>

<div class="tips-box">

<div class="tip">

<i class="fa-solid fa-user-tie"></i>

<h3>Dress Professionally</h3>

<p>Wear formal attire and maintain a professional appearance throughout the interview.</p>

</div>

<div class="tip">

<i class="fa-solid fa-comments"></i>

<h3>Communicate Clearly</h3>

<p>Speak confidently, maintain eye contact and answer every question in a structured manner.</p>

</div>

<div class="tip">

<i class="fa-solid fa-brain"></i>

<h3>Think Before You Answer</h3>

<p>Take a few seconds to organize your thoughts before giving your response.</p>

</div>

<div class="tip">

<i class="fa-solid fa-award"></i>

<h3>Be Honest & Confident</h3>

<p>Be truthful about your skills and experience while showing confidence in your abilities.</p>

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
Practice mock interviews, improve communication skills and build interview confidence.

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

</section>
