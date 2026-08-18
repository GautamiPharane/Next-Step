<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Amazon Interview Questions | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",Arial,sans-serif;
    scroll-behavior:smooth;
}

body{
    background:#f4f8fc;
    color:#333;
    padding-top:90px;
}

/* ================= HEADER ================= */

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
    width:65px;
    height:65px;
    border-radius:50%;
    object-fit:cover;
    margin-right:15px;
}

.logo h2{
    color:white;
    font-size:28px;
}

.logo p{
    color:#cbd5e1;
    font-size:13px;
}

nav ul{
    display:flex;
    list-style:none;
}

nav ul li{
    margin-left:25px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
}

nav ul li a:hover{
    color:#60a5fa;
}

/* ================= HERO ================= */

.interview-hero{
    width:100%;
    min-height:230px;
    background:#111827;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:30px 20px;
}

.hero-content{
    max-width:900px;
}

.company-icon{
    width:65px;
    height:65px;
    object-fit:contain;
    background:white;
    padding:8px;
    border-radius:10px;
    margin-bottom:12px;
}

.interview-hero h1{
    color:white;
    font-size:40px;
    margin-bottom:10px;
}

.interview-hero h1 span{
    color:#60a5fa;
}

.interview-hero p{
    color:#cbd5e1;
    font-size:17px;
}

/* ================= TITLE ================= */

.page-title{
    text-align:center;
    padding:45px 20px 25px;
}

.page-title i{
    font-size:40px;
    color:#ff9900;
    margin-bottom:12px;
}

.page-title h2{
    font-size:35px;
    color:#0f4c81;
    margin-bottom:10px;
}

.page-title p{
    color:#64748b;
    font-size:16px;
}

/* ================= QUESTIONS ================= */

.questions-container{
    width:90%;
    max-width:1050px;
    margin:25px auto 70px;
}

/* QUESTION */

.question-box{
    background:white;
    margin-bottom:18px;
    border-radius:15px;
    border-left:5px solid #ff9900;
    box-shadow:0 7px 22px rgba(0,0,0,.09);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    transform:translateY(-2px);
}

/* CLICKABLE QUESTION */

.question{
    padding:22px 25px;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
}

.question-left{
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

.number{
    background:#ff9900;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.category{
    background:#fff3d6;
    color:#c56a00;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.question h3{
    color:#12395b;
    font-size:18px;
    line-height:1.5;
}

.arrow{
    font-size:18px;
    color:#ff9900;
    transition:.3s;
}

/* ANSWER */

.answer{
    display:none;
    padding:0 25px 25px;
    border-top:1px solid #e5e7eb;
}

.answer h4{
    color:#ff9900;
    margin:20px 0 8px;
    font-size:17px;
}

.answer p{
    color:#475569;
    line-height:1.7;
    font-size:15px;
}

.answer ul{
    margin:10px 0 0 20px;
    color:#475569;
    line-height:1.8;
}

.question-box.active .answer{
    display:block;
}

.question-box.active .arrow{
    transform:rotate(180deg);
}

/* ================= PREPARATION ================= */

.preparation{
    width:90%;
    max-width:1050px;
    margin:0 auto 60px;
    background:linear-gradient(135deg,#111827,#334155);
    color:white;
    padding:45px;
    border-radius:22px;
    text-align:center;
}

.preparation i{
    font-size:42px;
    margin-bottom:15px;
}

.preparation h2{
    font-size:30px;
    margin-bottom:12px;
}

.preparation p{
    color:#dbeafe;
    line-height:1.7;
}

/* ================= BACK ================= */

.back{
    text-align:center;
    margin:40px 0 70px;
}

.back a{
    display:inline-block;
    background:#0f4c81;
    color:white;
    text-decoration:none;
    padding:14px 28px;
    border-radius:30px;
    font-weight:bold;
}

.back a:hover{
    background:#2563eb;
}

/* ================= FOOTER ================= */

footer{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    padding:60px 8% 25px;
}

.footer-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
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
}

.footer-container a{
    display:block;
    text-decoration:none;
    margin-bottom:8px;
}

.footer-container a:hover{
    color:#60a5fa;
}

.copy{
    border-top:1px solid rgba(255,255,255,.2);
    margin-top:30px;
    padding-top:20px;
    text-align:center;
    color:#cbd5e1;
}

/* ================= TOP BUTTON ================= */

#topBtn{
    position:fixed;
    right:25px;
    bottom:25px;
    width:52px;
    height:52px;
    border:none;
    border-radius:50%;
    background:#ff9900;
    color:white;
    font-size:20px;
    cursor:pointer;
    display:none;
    z-index:999;
}

/* ================= RESPONSIVE ================= */

@media(max-width:992px){

    header{
        padding:0 25px;
    }

    nav ul li{
        margin-left:12px;
    }

}

@media(max-width:768px){

    body{
        padding-top:135px;
    }

    header{
        height:auto;
        min-height:125px;
        padding:10px 15px;
        flex-direction:column;
        gap:8px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
    }

    nav ul li{
        margin:4px 8px;
    }

    .interview-hero h1{
        font-size:30px;
    }

    .page-title h2{
        font-size:28px;
    }

    .question{
        padding:18px;
    }

    .answer{
        padding:0 18px 20px;
    }

}

@media(max-width:576px){

    .logo img{
        width:50px;
        height:50px;
    }

    .logo h2{
        font-size:22px;
    }

    .logo p{
        font-size:10px;
    }

    .interview-hero{
        min-height:200px;
    }

    .interview-hero h1{
        font-size:26px;
    }

    .interview-hero p{
        font-size:14px;
    }

}

</style>
</head>

<body>

<!-- ================= HEADER ================= -->

<header>

<div class="logo">

<img src="image/logo.jpeg" alt="NEXT STEP">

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
<li><a href="interview.php">Interview Practice</a></li>
<li><a href="feedback.php">Feedback</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</nav>

</header>


<!-- ================= HERO ================= -->

<section class="interview-hero">

<div class="hero-content">

<img src="image/Amazon.png"
class="company-icon"
alt="Amazon">

<h1>
Amazon <span>Interview Questions</span>
</h1>

<p>
Prepare for Amazon technical, coding, system design and HR interviews.
</p>

</div>

</section>


<!-- ================= PAGE TITLE ================= -->

<section class="page-title">

<i class="fa-brands fa-amazon"></i>

<h2>Top 50 Amazon Interview Questions</h2>

<p>
Click on any question to view the detailed answer.
</p>

</section>


<!-- ================= QUESTIONS ================= -->

<div class="questions-container">


<!-- 01 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">01</span>
<span class="category">DSA</span>

<h3>What is Binary Search?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Binary Search is an efficient searching algorithm used on a
sorted array. It repeatedly divides the search space into two
halves and eliminates the half that cannot contain the target.
</p>

<h4>Time Complexity</h4>

<p>
The time complexity is O(log n).
</p>

</div>

</div>


<!-- 02 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">02</span>
<span class="category">DSA</span>

<h3>What is the difference between Array and Linked List?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
An array stores elements in contiguous memory locations,
while a linked list stores elements in separate nodes connected
using pointers or references.
</p>

<h4>Key Difference</h4>

<ul>
<li>Array provides fast random access.</li>
<li>Linked List allows easier insertion and deletion.</li>
<li>Arrays generally use contiguous memory.</li>
</ul>

</div>

</div>


<!-- 03 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">03</span>
<span class="category">DSA</span>

<h3>Explain BFS and DFS.</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
BFS stands for Breadth First Search and explores nodes level
by level. DFS stands for Depth First Search and explores as
deep as possible before backtracking.
</p>

<h4>Applications</h4>

<ul>
<li>BFS can be used for shortest paths in unweighted graphs.</li>
<li>DFS can be used for graph traversal and cycle detection.</li>
</ul>

</div>

</div>


<!-- 04 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">04</span>
<span class="category">OOP</span>

<h3>What are the four principles of OOP?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
The four major principles of Object-Oriented Programming are
Encapsulation, Inheritance, Polymorphism and Abstraction.
</p>

<ul>
<li>Encapsulation – wrapping data and methods together.</li>
<li>Inheritance – acquiring properties from another class.</li>
<li>Polymorphism – one interface with multiple implementations.</li>
<li>Abstraction – hiding unnecessary implementation details.</li>
</ul>

</div>

</div>


<!-- 05 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">05</span>
<span class="category">SQL</span>

<h3>What are SQL JOINs?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
SQL JOINs are used to combine data from two or more tables
based on a related column.
</p>

<ul>
<li>INNER JOIN</li>
<li>LEFT JOIN</li>
<li>RIGHT JOIN</li>
<li>FULL OUTER JOIN</li>
</ul>

</div>

</div>


<!-- 06 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">06</span>
<span class="category">SQL</span>

<h3>What are ACID properties?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
ACID properties ensure reliable database transactions.
</p>

<ul>
<li>Atomicity</li>
<li>Consistency</li>
<li>Isolation</li>
<li>Durability</li>
</ul>

</div>

</div>


<!-- 07 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">07</span>
<span class="category">AWS</span>

<h3>What is AWS?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Amazon Web Services is a cloud computing platform that provides
services such as compute, storage, databases, networking and
security.
</p>

</div>

</div>


<!-- 08 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">08</span>
<span class="category">SYSTEM DESIGN</span>

<h3>What is Load Balancing?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Load balancing distributes incoming requests across multiple
servers. It improves availability, performance and scalability.
</p>

</div>

</div>


<!-- 09 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">09</span>
<span class="category">SYSTEM DESIGN</span>

<h3>What is Caching?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Caching stores frequently accessed data in a faster storage
layer so that future requests can be served more quickly.
</p>

</div>

</div>


<!-- 10 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">10</span>
<span class="category">HR</span>

<h3>Tell me about yourself.</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Give a short professional introduction including your education,
technical skills, projects, achievements and career goals.
Keep the answer structured and relevant to the position.
</p>

</div>

</div>


<!-- 11 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">11</span>
<span class="category">HR</span>

<h3>Why do you want to work at Amazon?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Explain your interest in Amazon's technology, customer-focused
culture, innovation and the opportunity to solve large-scale
engineering problems.
</p>

</div>

</div>


<!-- 12 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">12</span>
<span class="category">HR</span>

<h3>What are your strengths?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Mention strengths that are relevant to the job, such as
problem solving, communication, teamwork, adaptability and
continuous learning. Give a short example.
</p>

</div>

</div>


<!-- 13 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">13</span>
<span class="category">PROJECT</span>

<h3>Explain your final-year project.</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Explain the project's objective, technologies used, your role,
major challenges, solution and final outcome.
</p>

</div>

</div>


<!-- 14 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">14</span>
<span class="category">SECURITY</span>

<h3>What is SQL Injection?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
SQL Injection is a security vulnerability where malicious SQL
input can manipulate database queries. Parameterized queries
and prepared statements are common prevention techniques.
</p>

</div>

</div>


<!-- 15 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">15</span>
<span class="category">SOFTWARE</span>

<h3>What is Git?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Git is a distributed version control system used to track
source-code changes and collaborate with other developers.
</p>

</div>

</div>


<!-- 16 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">16</span>
<span class="category">OS</span>

<h3>What is a Process and Thread?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
A process is an independent program execution unit, while a
thread is a smaller execution unit within a process.
Threads belonging to the same process generally share memory.
</p>

</div>

</div>


<!-- 17 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">17</span>
<span class="category">DSA</span>

<h3>What is Dynamic Programming?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Dynamic Programming solves problems by breaking them into
overlapping subproblems and storing previously calculated
results to avoid repeated computation.
</p>

</div>

</div>


<!-- 18 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">18</span>
<span class="category">SYSTEM DESIGN</span>

<h3>What is Microservices Architecture?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Microservices architecture divides an application into small,
independently deployable services. Each service generally
focuses on a specific business capability.
</p>

</div>

</div>


<!-- 19 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">19</span>
<span class="category">TESTING</span>

<h3>What is Unit Testing?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
Unit testing verifies individual functions, methods or
components independently to detect defects early.
</p>

</div>

</div>


<!-- 20 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<div class="question-left">

<span class="number">20</span>
<span class="category">PROBLEM SOLVING</span>

<h3>How would you debug a production issue?</h3>

</div>

<i class="fa-solid fa-chevron-down arrow"></i>

</div>

<div class="answer">

<h4>Answer</h4>

<p>
First identify the impact and reproduce the problem if possible.
Then inspect logs and monitoring data, identify the root cause,
apply a safe fix, test it and monitor the system after deployment.
</p>

</div>

</div>


</div>


<!-- ================= PREPARATION ================= -->

<section class="preparation">

<i class="fa-solid fa-rocket"></i>

<h2>Ready for Your Amazon Interview?</h2>

<p>
Practice the questions, understand the concepts and prepare
clear explanations for your projects and technical decisions.
</p>

</section>


<!-- ================= BACK ================= -->

<div class="back">

<a href="amazon.php">
<i class="fa-solid fa-arrow-left"></i>
Back to Amazon Company
</a>

</div>


<!-- ================= FOOTER ================= -->

<footer>

<div class="footer-container">

<div>
<h2>NEXT STEP</h2>
<p>Your Journey to a Successful Career Starts Here.</p>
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

<p>
<i class="fa-solid fa-envelope"></i>
nextstep@gmail.com
</p>

<p>
<i class="fa-solid fa-location-dot"></i>
Kolhapur, Maharashtra
</p>

</div>

</div>

<div class="copy">
Copyright © 2026 NEXT STEP | All Rights Reserved.
</div>

</footer>


<!-- ================= TOP BUTTON ================= -->

<button id="topBtn">
<i class="fa-solid fa-arrow-up"></i>
</button>


<script>

/* ================= QUESTION ANSWER ================= */

function toggleAnswer(question){

    let box = question.parentElement;

    box.classList.toggle("active");

}


/* ================= SCROLL TOP ================= */

let topBtn = document.getElementById("topBtn");

window.onscroll = function(){

    if(document.documentElement.scrollTop > 250){

        topBtn.style.display = "block";

    }else{

        topBtn.style.display = "none";

    }

};

topBtn.onclick = function(){

    window.scrollTo({
        top:0,
        behavior:"smooth"
    });

};

</script>

</body>
</html>
```
