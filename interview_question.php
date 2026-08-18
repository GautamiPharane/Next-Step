<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Google Interview Questions | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

/* =========================
   GLOBAL
========================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",Arial,sans-serif;
    scroll-behavior:smooth;
}

body{
    background:#f5f8fc;
    color:#172033;
    overflow-x:hidden;
}

/* =========================
   HEADER
========================= */

header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:88px;
    background:#050505;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 6%;
    z-index:9999;
    box-shadow:0 5px 25px rgba(0,0,0,.35);
}

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:62px;
    height:62px;
    object-fit:cover;
    border-radius:50%;
    border:2px solid #2563eb;
    margin-right:13px;
}

.logo h2{
    color:#fff;
    font-size:27px;
    letter-spacing:.5px;
}

.logo p{
    color:#cbd5e1;
    font-size:12px;
    margin-top:2px;
}

nav ul{
    display:flex;
    align-items:center;
    list-style:none;
    gap:28px;
}

nav ul li a{
    color:#fff;
    text-decoration:none;
    font-size:15px;
    font-weight:600;
    transition:.3s;
    padding-bottom:6px;
}

nav ul li a:hover{
    color:#60a5fa;
    border-bottom:2px solid #2563eb;
}

nav ul li a.active{
    color:#60a5fa;
    border-bottom:2px solid #2563eb;
}

/* =========================
   HERO
========================= */

.hero{
    margin-top:88px;
    min-height:520px;

    background:
    linear-gradient(
        90deg,
        rgba(3,18,45,.96),
        rgba(5,37,85,.82),
        rgba(5,37,85,.55)
    ),
    url("image/google company.webp");

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;
    padding:70px 7%;
}

.hero-content{
    max-width:850px;
    color:white;
}

.badge{
    display:inline-block;
    background:#2563eb;
    padding:10px 20px;
    border-radius:30px;
    font-size:14px;
    font-weight:700;
    margin-bottom:22px;
    box-shadow:0 8px 20px rgba(37,99,235,.3);
}

.hero-content h1{
    font-size:64px;
    line-height:1.05;
    margin-bottom:18px;
    font-weight:800;
}

.hero-content h1 span{
    color:#60a5fa;
}

.hero-content p{
    max-width:760px;
    color:#e2e8f0;
    font-size:19px;
    line-height:32px;
    margin-bottom:30px;
}

.hero-buttons{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.hero-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:14px 25px;
    border-radius:10px;
    text-decoration:none;
    color:#fff;
    background:#2563eb;
    font-weight:700;
    transition:.3s;
}

.hero-btn:hover{
    background:#1d4ed8;
    transform:translateY(-3px);
}

.hero-btn.secondary{
    background:transparent;
    border:1px solid rgba(255,255,255,.6);
}

.hero-btn.secondary:hover{
    background:white;
    color:#0f4c81;
}

/* =========================
   STATS
========================= */

.stats{
    width:88%;
    max-width:1250px;
    margin:-45px auto 70px;
    position:relative;
    z-index:5;

    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.stat-card{
    background:white;
    padding:25px 15px;
    text-align:center;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(15,23,42,.12);
    border:1px solid #e5eaf2;
}

.stat-card i{
    color:#2563eb;
    font-size:27px;
    margin-bottom:10px;
}

.stat-card h2{
    color:#0f4c81;
    font-size:30px;
}

.stat-card p{
    color:#64748b;
    font-size:14px;
    margin-top:5px;
}

/* =========================
   COMMON SECTION
========================= */

.section{
    width:88%;
    max-width:1250px;
    margin:80px auto;
}

.section-heading{
    text-align:center;
    margin-bottom:40px;
}

.section-heading .small-title{
    color:#2563eb;
    font-size:13px;
    font-weight:800;
    letter-spacing:2px;
}

.section-heading h2{
    color:#0f3b70;
    font-size:38px;
    margin:8px 0;
}

.section-heading p{
    color:#64748b;
    font-size:16px;
}

/* =========================
   INTERVIEW PROCESS
========================= */

.process-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:15px;
}

.process-card{
    background:#fff;
    padding:25px 18px;
    border-radius:16px;
    text-align:center;
    border:1px solid #e5eaf2;
    box-shadow:0 8px 22px rgba(15,23,42,.07);
    position:relative;
    transition:.3s;
}

.process-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(15,23,42,.13);
}

.process-icon{
    width:55px;
    height:55px;
    margin:0 auto 15px;
    border-radius:50%;
    background:#eaf2ff;
    color:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
}

.process-card h3{
    color:#0f3b70;
    font-size:17px;
    margin-bottom:10px;
}

.process-card p{
    color:#64748b;
    font-size:13px;
    line-height:21px;
}

/* =========================
   TOPICS
========================= */

.topic-layout{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

.topic-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

.topic-card{
    background:white;
    border:1px solid #e3e8f0;
    border-radius:15px;
    padding:25px;
    transition:.3s;
}

.topic-card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(15,23,42,.1);
}

.topic-card i{
    font-size:28px;
    color:#2563eb;
    margin-bottom:15px;
}

.topic-card h3{
    color:#0f3b70;
    margin-bottom:8px;
}

.topic-card p{
    color:#64748b;
    font-size:14px;
    line-height:22px;
}

/* =========================
   QUICK GUIDE
========================= */

.guide{
    background:white;
    border-radius:18px;
    border:1px solid #e3e8f0;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(15,23,42,.08);
}

.guide-title{
    background:#0f4c81;
    color:white;
    padding:20px;
    font-size:20px;
    font-weight:700;
}

.guide-list{
    padding:10px 20px;
}

.guide-item{
    display:flex;
    gap:15px;
    align-items:flex-start;
    padding:17px 0;
    border-bottom:1px solid #edf0f5;
}

.guide-item:last-child{
    border-bottom:none;
}

.guide-item i{
    color:#2563eb;
    font-size:20px;
    margin-top:3px;
}

.guide-item p{
    color:#475569;
    line-height:22px;
    font-size:14px;
}

/* =========================
   QUESTIONS
========================= */

.question-area{
    display:grid;
    grid-template-columns:3fr 1fr;
    gap:25px;
}

.questions{
    background:white;
    padding:20px;
    border-radius:18px;
    border:1px solid #e3e8f0;
    box-shadow:0 10px 25px rgba(15,23,42,.07);
}

.question{
    border:1px solid #e2e8f0;
    border-radius:12px;
    margin-bottom:12px;
    overflow:hidden;
    background:#fff;
}

.question-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:17px;
    cursor:pointer;
}

.question-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.number{
    min-width:34px;
    height:34px;
    border-radius:50%;
    background:#eaf2ff;
    color:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:800;
    font-size:13px;
}

.question-text{
    color:#172033;
    font-weight:600;
    font-size:15px;
}

.difficulty{
    padding:5px 11px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}

.easy{
    background:#dcfce7;
    color:#15803d;
}

.medium{
    background:#fef3c7;
    color:#b45309;
}

.hard{
    background:#fee2e2;
    color:#dc2626;
}

.answer{
    display:none;
    background:#f8fafc;
    padding:17px 20px 20px 64px;
    border-top:1px solid #e5e7eb;
    color:#475569;
    line-height:25px;
    font-size:14px;
}

.question.open .answer{
    display:block;
}

.question.open .question-header{
    background:#f8fbff;
}

/* =========================
   SIDE CARD
========================= */

.side-card{
    background:white;
    border:1px solid #e3e8f0;
    border-radius:18px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 8px 20px rgba(15,23,42,.07);
}

.side-card h3{
    color:#0f3b70;
    margin-bottom:20px;
}

.level{
    display:flex;
    gap:12px;
    align-items:center;
    margin-bottom:17px;
}

.level-dot{
    width:13px;
    height:13px;
    border-radius:50%;
}

.green{
    background:#22c55e;
}

.yellow{
    background:#f59e0b;
}

.red{
    background:#ef4444;
}

.level p{
    font-size:13px;
    color:#64748b;
}

/* =========================
   PREPARATION CTA
========================= */

.cta{
    width:88%;
    max-width:1250px;
    margin:70px auto;
    background:linear-gradient(135deg,#0f3b70,#2563eb);
    color:white;
    padding:45px;
    border-radius:22px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:30px;
}

.cta h2{
    font-size:30px;
    margin-bottom:10px;
}

.cta p{
    color:#dbeafe;
    line-height:25px;
}

.cta a{
    background:white;
    color:#0f4c81;
    padding:14px 25px;
    border-radius:10px;
    text-decoration:none;
    font-weight:800;
    white-space:nowrap;
    transition:.3s;
}

.cta a:hover{
    transform:translateY(-3px);
}

/* =========================
   BACK BUTTON
========================= */

.back{
    text-align:center;
    margin:50px 0 70px;
}

.back a{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:13px 25px;
    border:2px solid #0f4c81;
    color:#0f4c81;
    text-decoration:none;
    border-radius:30px;
    font-weight:700;
    transition:.3s;
}

.back a:hover{
    background:#0f4c81;
    color:white;
}

/* =========================
   FOOTER
========================= */

footer{
    background:#080f1c;
    color:white;
    padding:65px 8% 25px;
}

.footer-container{
    display:grid;
    grid-template-columns:1.5fr 1fr 1fr;
    gap:50px;
}

.footer-container h2,
.footer-container h3{
    margin-bottom:18px;
}

.footer-container p{
    color:#cbd5e1;
    line-height:27px;
}

.footer-container a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:11px;
    transition:.3s;
}

.footer-container a:hover{
    color:#60a5fa;
    padding-left:6px;
}

.social{
    display:flex;
    gap:10px;
    margin-top:18px;
}

.social a{
    width:38px;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#172033;
    border-radius:50%;
    color:white;
}

.social a:hover{
    background:#2563eb;
    padding-left:0;
}

.copy{
    border-top:1px solid rgba(255,255,255,.15);
    margin-top:40px;
    padding-top:20px;
    text-align:center;
    color:#94a3b8;
    font-size:14px;
}

/* =========================
   TOP BUTTON
========================= */

#topBtn{
    position:fixed;
    right:25px;
    bottom:25px;
    width:50px;
    height:50px;
    border:none;
    border-radius:50%;
    background:#2563eb;
    color:white;
    font-size:20px;
    cursor:pointer;
    display:none;
    z-index:999;
    box-shadow:0 8px 20px rgba(37,99,235,.35);
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:1100px){

    header{
        padding:0 3%;
    }

    nav ul{
        gap:15px;
    }

    .process-grid{
        grid-template-columns:repeat(3,1fr);
    }

    .stats{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:850px){

    header{
        height:auto;
        min-height:80px;
        padding:12px 20px;
        flex-direction:column;
        gap:10px;
    }

    body{
        padding-top:0;
    }

    .hero{
        margin-top:120px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
    }

    .hero-content h1{
        font-size:45px;
    }

    .topic-layout,
    .question-area{
        grid-template-columns:1fr;
    }

    .process-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .footer-container{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){

    .logo h2{
        font-size:22px;
    }

    .logo img{
        width:52px;
        height:52px;
    }

    nav ul{
        gap:10px;
    }

    nav ul li a{
        font-size:12px;
    }

    .hero{
        padding:50px 20px;
    }

    .hero-content h1{
        font-size:38px;
    }

    .hero-content p{
        font-size:16px;
        line-height:27px;
    }

    .stats{
        grid-template-columns:1fr;
    }

    .process-grid,
    .topic-grid{
        grid-template-columns:1fr;
    }

    .section{
        width:92%;
    }

    .section-heading h2{
        font-size:29px;
    }

    .question-header{
        align-items:flex-start;
        gap:10px;
    }

    .question-left{
        align-items:flex-start;
    }

    .difficulty{
        display:none;
    }

    .answer{
        padding:15px;
    }

    .cta{
        width:92%;
        padding:30px 22px;
        flex-direction:column;
        align-items:flex-start;
    }

    .footer-container{
        grid-template-columns:1fr;
    }
}

</style>

</head>

<body>

<!-- =========================
     HEADER
========================= -->

<header>

<div class="logo">

<img src="image/logo.jpeg" alt="NEXT STEP Logo">

<div>
<h2>NEXT STEP</h2>
<p>Your Journey to a Successful Career</p>
</div>

</div>

<nav>

<ul>

<li>
<a href="home.php">Home</a>
</li>

<li>
<a href="career.php">Career</a>
</li>

<li>
<a href="company.php">Company</a>
</li>

<li>
<a href="resume-builder.php">Resume Builder</a>
</li>

<li>
<a href="interview.php" class="active">
Interview Practice
</a>
</li>

<li>
<a href="feedback.php">Feedback</a>
</li>
<li><a href="logout.php">Logout</a></li>
</ul>

</nav>

</header>


<!-- =========================
     HERO
========================= -->

<section class="hero">

<div class="hero-content">

<span class="badge">
<i class="fa-brands fa-google"></i>
GOOGLE INTERVIEW PREPARATION
</span>

<h1>
Google
<span>Interview Questions</span>
</h1>

<p>
Prepare for Google interviews with company-focused
technical questions, coding problems, data structures,
algorithms, system design and behavioral interview topics.
</p>

<div class="hero-buttons">

<a href="#questions" class="hero-btn">
<i class="fa-solid fa-list-check"></i>
View Questions
</a>

<a href="google.php" class="hero-btn secondary">
<i class="fa-solid fa-arrow-left"></i>
Back to Google
</a>

</div>

</div>

</section>


<!-- =========================
     STATS
========================= -->

<section class="stats">

<div class="stat-card">

<i class="fa-solid fa-circle-question"></i>

<h2>50</h2>

<p>Interview Questions</p>

</div>


<div class="stat-card">

<i class="fa-solid fa-code"></i>

<h2>20+</h2>

<p>Technical Topics</p>

</div>


<div class="stat-card">

<i class="fa-solid fa-building"></i>

<h2>Google</h2>

<p>Company Specific</p>

</div>


<div class="stat-card">

<i class="fa-solid fa-graduation-cap"></i>

<h2>2026</h2>

<p>Preparation Guide</p>

</div>

</section>


<!-- =========================
     INTERVIEW PROCESS
========================= -->

<section class="section">

<div class="section-heading">

<span class="small-title">
GOOGLE HIRING PROCESS
</span>

<h2>Google Interview Process</h2>

<p>
Understand the major areas you should prepare for.
</p>

</div>


<div class="process-grid">

<div class="process-card">

<div class="process-icon">
<i class="fa-solid fa-laptop"></i>
</div>

<h3>1. Online Assessment</h3>

<p>
Coding, aptitude and problem-solving assessment.
</p>

</div>


<div class="process-card">

<div class="process-icon">
<i class="fa-solid fa-code"></i>
</div>

<h3>2. Technical Round</h3>

<p>
Data structures, algorithms, programming and CS fundamentals.
</p>

</div>


<div class="process-card">

<div class="process-icon">
<i class="fa-solid fa-code-branch"></i>
</div>

<h3>3. Coding Round</h3>

<p>
Advanced coding problems and optimization.
</p>

</div>


<div class="process-card">

<div class="process-icon">
<i class="fa-solid fa-layer-group"></i>
</div>

<h3>4. System Design</h3>

<p>
Scalable systems, architecture and design thinking.
</p>

</div>


<div class="process-card">

<div class="process-icon">
<i class="fa-solid fa-users"></i>
</div>

<h3>5. Behavioral</h3>

<p>
Leadership, teamwork, communication and Googleyness.
</p>

</div>

</div>

</section>


<!-- =========================
     TOPICS
========================= -->

<section class="section">

<div class="section-heading">

<span class="small-title">
PREPARATION AREAS
</span>

<h2>Topics Covered</h2>

<p>
Important areas for Google technical and behavioral interviews.
</p>

</div>


<div class="topic-layout">

<div class="topic-grid">


<div class="topic-card">

<i class="fa-solid fa-sitemap"></i>

<h3>Data Structures & Algorithms</h3>

<p>
Arrays, Strings, Linked Lists, Trees, Graphs,
Stacks, Queues, Hashing and Dynamic Programming.
</p>

</div>


<div class="topic-card">

<i class="fa-solid fa-code"></i>

<h3>Coding Problems</h3>

<p>
Problem solving, optimization, recursion,
sorting, searching and algorithmic thinking.
</p>

</div>


<div class="topic-card">

<i class="fa-solid fa-layer-group"></i>

<h3>System Design</h3>

<p>
Scalability, APIs, databases, caching,
load balancing and distributed systems.
</p>

</div>


<div class="topic-card">

<i class="fa-solid fa-database"></i>

<h3>CS Fundamentals</h3>

<p>
Operating Systems, DBMS, Computer Networks,
OOP and Software Engineering fundamentals.
</p>

</div>


<div class="topic-card">

<i class="fa-solid fa-cloud"></i>

<h3>Google Cloud</h3>

<p>
Cloud architecture, services, deployment,
security and cloud computing concepts.
</p>

</div>


<div class="topic-card">

<i class="fa-solid fa-user-group"></i>

<h3>Behavioral Questions</h3>

<p>
Leadership, teamwork, conflict resolution,
communication and project-based questions.
</p>

</div>

</div>


<div class="guide">

<div class="guide-title">
<i class="fa-solid fa-compass"></i>
Interview Quick Guide
</div>

<div class="guide-list">

<div class="guide-item">

<i class="fa-solid fa-bullseye"></i>

<p>
Practice coding problems regularly.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-code"></i>

<p>
Focus strongly on Data Structures and Algorithms.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-layer-group"></i>

<p>
Understand system design fundamentals.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-briefcase"></i>

<p>
Prepare examples from your academic projects.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-comments"></i>

<p>
Improve communication and explanation skills.
</p>

</div>

</div>

</div>

</div>

</section>


<!-- =========================
     QUESTIONS
========================= -->

<section class="section" id="questions">

<div class="section-heading">

<span class="small-title">
GOOGLE TECHNICAL PREPARATION
</span>

<h2>Top 50 Google Interview Questions</h2>

<p>
Click any question to view its preparation answer.
</p>

</div>


<div class="question-area">

<div class="questions">


<!-- Q1 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">

<span class="number">1</span>

<span class="question-text">
What is the difference between an Array and a Linked List?
</span>

</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
An Array stores elements in contiguous memory and provides
fast random access. A Linked List stores elements as nodes
connected through links and is useful when frequent insertion
and deletion operations are required.
</div>

</div>


<!-- Q2 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">2</span>

<span class="question-text">
What is Big O notation?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Big O notation describes the growth of an algorithm's
time or space requirements as the input size increases.
Common complexities include O(1), O(log n), O(n),
O(n log n) and O(n²).
</div>

</div>


<!-- Q3 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">3</span>

<span class="question-text">
Explain Binary Search and its complexity.
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Binary Search works on sorted data by repeatedly dividing
the search space into two halves. Its time complexity is
O(log n).
</div>

</div>


<!-- Q4 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">4</span>

<span class="question-text">
What is a Hash Table and how does hashing work?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
A Hash Table stores key-value pairs. A hash function converts
a key into an index. Collision handling can be performed using
techniques such as chaining or open addressing.
</div>

</div>


<!-- Q5 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">5</span>

<span class="question-text">
What is Dynamic Programming?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Dynamic Programming solves overlapping subproblems by storing
previously calculated results. It commonly uses memoization
or tabulation to improve performance.
</div>

</div>


<!-- Q6 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">6</span>

<span class="question-text">
What is the difference between BFS and DFS?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
BFS explores a graph level by level and commonly uses a queue.
DFS explores as deeply as possible before backtracking and
commonly uses recursion or a stack.
</div>

</div>


<!-- Q7 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">7</span>

<span class="question-text">
What is a Binary Search Tree?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
A Binary Search Tree is a binary tree where values smaller
than a node are stored in its left subtree and larger values
are stored in its right subtree.
</div>

</div>


<!-- Q8 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">8</span>

<span class="question-text">
What is a Heap data structure?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
A Heap is a complete binary tree commonly used to implement
priority queues. A Min Heap keeps the smallest element at the
root while a Max Heap keeps the largest element at the root.
</div>

</div>


<!-- Q9 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">9</span>

<span class="question-text">
What is recursion?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Recursion is a technique where a function calls itself to solve
smaller instances of the same problem. A proper base condition
is required to stop recursion.
</div>

</div>


<!-- Q10 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">10</span>

<span class="question-text">
How do you optimize an algorithm?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Algorithm optimization can involve selecting better data
structures, reducing unnecessary operations, improving time
complexity, using caching and avoiding repeated computation.
</div>

</div>


<!-- Q11 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">11</span>

<span class="question-text">
What are ACID properties in databases?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
ACID stands for Atomicity, Consistency, Isolation and Durability.
These properties help maintain reliable database transactions.
</div>

</div>


<!-- Q12 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">12</span>

<span class="question-text">
What is database indexing?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
An index is a data structure that helps a database locate
records faster without scanning the entire table.
</div>

</div>


<!-- Q13 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">13</span>

<span class="question-text">
What is normalization in DBMS?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Normalization organizes database tables to reduce data
redundancy and improve data consistency.
</div>

</div>


<!-- Q14 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">14</span>

<span class="question-text">
What is the difference between SQL and NoSQL databases?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
SQL databases generally use structured relational tables,
while NoSQL databases can use document, key-value, graph
or other flexible data models.
</div>

</div>


<!-- Q15 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">15</span>

<span class="question-text">
What is an API?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
An API is an interface that allows different software
applications or services to communicate with each other.
</div>

</div>


<!-- Q16 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">16</span>

<span class="question-text">
What is REST API?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
REST is an architectural style for designing network APIs.
Common HTTP methods include GET, POST, PUT, PATCH and DELETE.
</div>

</div>


<!-- Q17 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">17</span>

<span class="question-text">
What is caching?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Caching stores frequently used data in a faster storage layer
so that future requests can be served more quickly.
</div>

</div>


<!-- Q18 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">18</span>

<span class="question-text">
What is load balancing?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Load balancing distributes incoming requests across multiple
servers to improve availability, scalability and performance.
</div>

</div>


<!-- Q19 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">19</span>

<span class="question-text">
What is microservices architecture?
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
Microservices architecture divides an application into
independently deployable services that communicate through
well-defined interfaces.
</div>

</div>


<!-- Q20 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">20</span>

<span class="question-text">
What is system design?
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
System design is the process of defining the architecture,
components, data flow, scalability, reliability and
communication mechanisms of a software system.
</div>

</div>


<!-- Q21 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">21</span>

<span class="question-text">
How would you design a URL shortener?
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
A URL shortener can use an API service, database for mapping
short codes to URLs, caching for popular links and a scalable
ID generation strategy.
</div>

</div>


<!-- Q22 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">22</span>

<span class="question-text">
How would you design a scalable notification system?
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
A scalable notification system can use APIs, queues,
worker services, retry mechanisms, databases and separate
delivery channels such as email, SMS or push notifications.
</div>

</div>


<!-- Q23 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">23</span>

<span class="question-text">
What is multithreading?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Multithreading allows multiple execution threads to run
concurrently within a process, improving responsiveness
and utilization for suitable workloads.
</div>

</div>


<!-- Q24 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">24</span>

<span class="question-text">
What is a race condition?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
A race condition occurs when multiple threads access shared
data concurrently and the final result depends on the timing
of their execution.
</div>

</div>


<!-- Q25 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">25</span>

<span class="question-text">
What is deadlock?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Deadlock occurs when processes or threads wait indefinitely
for resources held by each other. Mutual exclusion, hold and
wait, no preemption and circular wait are classic conditions.
</div>

</div>


<!-- Q26 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">26</span>

<span class="question-text">
What is object-oriented programming?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Object-oriented programming organizes software around objects
and commonly uses encapsulation, inheritance, polymorphism
and abstraction.
</div>

</div>


<!-- Q27 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">27</span>

<span class="question-text">
Explain the SOLID principles.
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
SOLID is a group of object-oriented design principles:
Single Responsibility, Open/Closed, Liskov Substitution,
Interface Segregation and Dependency Inversion.
</div>

</div>


<!-- Q28 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">28</span>

<span class="question-text">
What is garbage collection?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Garbage collection automatically identifies objects that are
no longer reachable and reclaims their memory.
</div>

</div>


<!-- Q29 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">29</span>

<span class="question-text">
What is an operating system process?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
A process is a program in execution with its own resources,
such as memory and execution state.
</div>

</div>


<!-- Q30 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">30</span>

<span class="question-text">
What is the difference between a process and a thread?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
A process is an independent execution environment, while
threads are execution units within a process and generally
share the process's memory.
</div>

</div>


<!-- Q31 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">31</span>

<span class="question-text">
What is virtual memory?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Virtual memory allows an operating system to use disk space
as an extension of RAM, enabling programs to operate when
physical memory is limited.
</div>

</div>


<!-- Q32 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">32</span>

<span class="question-text">
Explain TCP and UDP.
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
TCP provides reliable, ordered and connection-oriented
communication. UDP is connectionless and generally has lower
overhead but does not provide the same delivery guarantees.
</div>

</div>


<!-- Q33 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">33</span>

<span class="question-text">
What is HTTP and HTTPS?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
HTTP is a protocol used for web communication. HTTPS is HTTP
secured using TLS encryption, helping protect data in transit.
</div>

</div>


<!-- Q34 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">34</span>

<span class="question-text">
What is authentication vs authorization?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Authentication verifies who a user is. Authorization determines
what resources or actions that authenticated user is allowed
to access.
</div>

</div>


<!-- Q35 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">35</span>

<span class="question-text">
What is SQL Injection?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
SQL Injection is a vulnerability where untrusted input changes
the meaning of a database query. Parameterized queries and
proper input handling help prevent it.
</div>

</div>


<!-- Q36 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">36</span>

<span class="question-text">
What is Cross-Site Scripting?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Cross-Site Scripting allows malicious script content to execute
in another user's browser. Output encoding and secure input
handling are important defenses.
</div>

</div>


<!-- Q37 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">37</span>

<span class="question-text">
What is cloud computing?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Cloud computing provides computing resources such as servers,
storage and databases through network-accessible services.
</div>

</div>


<!-- Q38 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">38</span>

<span class="question-text">
What is Google Cloud Platform?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Google Cloud is Google's cloud platform offering infrastructure,
compute, storage, databases, analytics, networking and
machine-learning services.
</div>

</div>


<!-- Q39 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">39</span>

<span class="question-text">
What is containerization?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Containerization packages an application and its dependencies
into an isolated, portable runtime environment.
</div>

</div>


<!-- Q40 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">40</span>

<span class="question-text">
What is CI/CD?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
CI/CD automates software integration, testing and delivery,
helping teams release software reliably and frequently.
</div>

</div>


<!-- Q41 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">41</span>

<span class="question-text">
Explain Agile methodology.
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Agile is an iterative approach to software development that
emphasizes incremental delivery, collaboration, feedback and
adaptation to changing requirements.
</div>

</div>


<!-- Q42 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">42</span>

<span class="question-text">
How do you debug a production issue?
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
Start by understanding the impact, examining logs and metrics,
reproducing the issue where possible, identifying the root cause,
applying a safe fix and monitoring the result.
</div>

</div>


<!-- Q43 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">43</span>

<span class="question-text">
How do you improve application performance?
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
Performance can be improved by profiling bottlenecks,
optimizing algorithms and database queries, caching frequently
used data and scaling appropriate components.
</div>

</div>


<!-- Q44 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">44</span>

<span class="question-text">
Explain your final-year project.
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Explain the project's objective, users, main features,
technology stack, database design, your personal contribution,
major challenges and the solution you implemented.
</div>

</div>


<!-- Q45 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">45</span>

<span class="question-text">
What was the biggest challenge in your project?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Describe a genuine technical challenge, explain how you
investigated it, what solution you selected and what you
learned from the experience.
</div>

</div>


<!-- Q46 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">46</span>

<span class="question-text">
How do you handle disagreement in a technical team?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Listen to the other viewpoint, compare both approaches using
technical evidence, discuss trade-offs and choose the solution
that best serves the project's requirements.
</div>

</div>


<!-- Q47 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">47</span>

<span class="question-text">
Why do you want to work at Google?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Give a genuine answer based on Google's technology, engineering
culture, learning opportunities and the type of problems you
want to solve. Connect your skills and goals to the role.
</div>

</div>


<!-- Q48 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">48</span>

<span class="question-text">
Why should Google hire you?
</span>
</div>

<span class="difficulty medium">Medium</span>

</div>

<div class="answer">
Highlight relevant technical skills, problem-solving ability,
projects, teamwork and willingness to learn. Support your answer
with specific examples instead of only listing strengths.
</div>

</div>


<!-- Q49 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">49</span>

<span class="question-text">
Tell me about a time you solved a difficult problem.
</span>
</div>

<span class="difficulty hard">Hard</span>

</div>

<div class="answer">
Use the STAR structure: Situation, Task, Action and Result.
Explain the problem, your specific contribution, the reasoning
behind your approach and the measurable outcome.
</div>

</div>


<!-- Q50 -->

<div class="question">

<div class="question-header" onclick="toggleQuestion(this)">

<div class="question-left">
<span class="number">50</span>

<span class="question-text">
Where do you see yourself in five years?
</span>
</div>

<span class="difficulty easy">Easy</span>

</div>

<div class="answer">
Discuss realistic professional growth, deeper technical
expertise, increasing responsibility and continued learning.
Connect your goals with the type of work you want to contribute.
</div>

</div>


</div>


<!-- =========================
     SIDE PANEL
========================= -->

<div>


<div class="side-card">

<h3>
<i class="fa-solid fa-signal"></i>
Difficulty Levels
</h3>


<div class="level">

<span class="level-dot green"></span>

<div>
<strong>Easy</strong>
<p>Basic to intermediate concepts</p>
</div>

</div>


<div class="level">

<span class="level-dot yellow"></span>

<div>
<strong>Medium</strong>
<p>Application-based questions</p>
</div>

</div>


<div class="level">

<span class="level-dot red"></span>

<div>
<strong>Hard</strong>
<p>Advanced technical problems</p>
</div>

</div>

</div>


<div class="side-card">

<h3>
<i class="fa-solid fa-lightbulb"></i>
Quick Tips
</h3>

<div class="guide-item">

<i class="fa-solid fa-check"></i>

<p>
Explain your approach before writing code.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-check"></i>

<p>
Always discuss time and space complexity.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-check"></i>

<p>
Ask clarifying questions when requirements are unclear.
</p>

</div>

<div class="guide-item">

<i class="fa-solid fa-check"></i>

<p>
Practice explaining your project clearly.
</p>

</div>

</div>

</div>

</div>

</section>


<!-- =========================
     CTA
========================= -->

<section class="cta">

<div>

<h2>
Ready to Prepare for Your Next Interview?
</h2>

<p>
Practice consistently, improve your problem-solving skills
and take your career one step forward with NEXT STEP.
</p>

</div>

<a href="interview.php">
<i class="fa-solid fa-rocket"></i>
Start Preparation
</a>

</section>


<!-- =========================
     BACK
========================= -->

<div class="back">

<a href="google.php">

<i class="fa-solid fa-arrow-left"></i>
Back to Google Company

</a>

</div>


<!-- =========================
     FOOTER
========================= -->

<footer>

<div class="footer-container">

<div>

<h2>NEXT STEP</h2>

<p>
Your Journey to a Successful Career Starts Here.
</p>

<div class="social">

<a href="#">
<i class="fa-brands fa-facebook-f"></i>
</a>

<a href="#">
<i class="fa-brands fa-twitter"></i>
</a>

<a href="#">
<i class="fa-brands fa-linkedin-in"></i>
</a>

<a href="#">
<i class="fa-brands fa-instagram"></i>
</a>

</div>

</div>


<div>

<h3>Quick Links</h3>

<a href="home.php">Home</a>
<a href="career.php">Career</a>
<a href="company.php">Company</a>
<a href="resume-builder.php">Resume Builder</a>
<a href="interview.php">Interview Practice</a>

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

<p>
<i class="fa-solid fa-phone"></i>
+91 7499794215
</p>

</div>

</div>


<div class="copy">

Copyright © 2026 NEXT STEP | All Rights Reserved.

</div>

</footer>


<!-- =========================
     TOP BUTTON
========================= -->

<button id="topBtn">

<i class="fa-solid fa-arrow-up"></i>

</button>


<script>

/* =========================
   QUESTION OPEN / CLOSE
========================= */

function toggleQuestion(header){

    const question = header.parentElement;

    question.classList.toggle("open");

}


/* =========================
   SCROLL TOP BUTTON
========================= */

const topBtn = document.getElementById("topBtn");

window.addEventListener("scroll",function(){

    if(window.scrollY > 300){

        topBtn.style.display = "block";

    }else{

        topBtn.style.display = "none";

    }

});


topBtn.addEventListener("click",function(){

    window.scrollTo({

        top:0,
        behavior:"smooth"

    });

});

</script>


</body>
</html>