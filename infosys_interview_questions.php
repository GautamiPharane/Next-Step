<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Infosys Interview Questions | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

/* ================= BASIC ================= */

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
    border:2px solid #2563eb;
}

.logo h2{
    color:#fff;
    font-size:28px;
}

.logo p{
    color:#d1d5db;
    font-size:13px;
}

nav ul{
    display:flex;
    list-style:none;
}

nav ul li{
    margin-left:28px;
}

nav ul li a{
    color:#fff;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    transition:.3s;
}

nav ul li a:hover{
    color:#60a5fa;
}

/* ================= HERO ================= */

.interview-hero{
    width:100%;
    min-height:250px;
    background:linear-gradient(135deg,#020617,#172554,#075985);
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:35px 20px;
}

.interview-hero-content{
    max-width:900px;
    width:100%;
}

.infosys-icon{
    width:70px;
    height:70px;
    object-fit:contain;
    background:#fff;
    padding:8px;
    border-radius:12px;
    margin-bottom:12px;
}

.interview-hero h1{
    color:#fff;
    font-size:42px;
    margin-bottom:10px;
}

.interview-hero h1 span{
    color:#60a5fa;
}

.interview-hero p{
    color:#cbd5e1;
    font-size:17px;
    line-height:28px;
}

/* ================= PAGE TITLE ================= */

.page-title{
    width:90%;
    max-width:1100px;
    margin:45px auto 25px;
    text-align:center;
}

.page-title .icon{
    font-size:38px;
    color:#007cc3;
    margin-bottom:10px;
}

.page-title h2{
    color:#003b73;
    font-size:34px;
    margin-bottom:10px;
}

.page-title p{
    color:#64748b;
    font-size:16px;
    line-height:26px;
}

/* ================= QUESTIONS ================= */

.questions-container{
    width:90%;
    max-width:1100px;
    margin:30px auto 80px;
}

/* QUESTION BOX */

.question-box{
    background:#fff;
    margin-bottom:18px;
    border-radius:16px;
    border-left:5px solid #007cc3;
    box-shadow:0 7px 22px rgba(0,0,0,.08);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 28px rgba(0,0,0,.13);
}

/* QUESTION BUTTON */

.question-btn{
    width:100%;
    border:0;
    background:#fff;
    padding:23px 27px;
    text-align:left;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:15px;
}

.question-btn:hover{
    background:#f8fbff;
}

.question-number{
    min-width:55px;
    height:30px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#007cc3;
    color:#fff;
    border-radius:20px;
    font-size:11px;
    font-weight:bold;
}

.category-badge{
    min-width:145px;
    text-align:center;
    background:#e0f2fe;
    color:#0369a1;
    padding:7px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.4px;
}

.question-text{
    flex:1;
    color:#003b73;
    font-size:18px;
    font-weight:700;
    line-height:1.5;
}

.arrow{
    color:#007cc3;
    font-size:18px;
    transition:.3s;
}

/* ANSWER */

.answer{
    display:none;
    padding:0 30px 25px 30px;
    border-top:1px solid #e2e8f0;
    background:#f8fbff;
}

.answer h4{
    color:#007cc3;
    font-size:17px;
    margin:20px 0 8px;
}

.answer p{
    color:#475569;
    font-size:15px;
    line-height:1.8;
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
    max-width:1100px;
    margin:0 auto 70px;
    background:linear-gradient(135deg,#003b73,#007cc3);
    color:#fff;
    padding:45px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 12px 30px rgba(0,0,0,.18);
}

.preparation i{
    font-size:45px;
    margin-bottom:15px;
}

.preparation h2{
    font-size:30px;
    margin-bottom:12px;
}

.preparation p{
    color:#e0f2fe;
    line-height:1.8;
    font-size:16px;
}

/* ================= BACK ================= */

.back{
    text-align:center;
    margin:40px 0 80px;
}

.back a{
    display:inline-block;
    background:#003b73;
    color:#fff;
    text-decoration:none;
    padding:14px 30px;
    border-radius:30px;
    font-weight:bold;
    transition:.3s;
}

.back a:hover{
    background:#007cc3;
    transform:translateY(-3px);
}

/* ================= FOOTER ================= */

footer{
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#0f172a);
    color:#fff;
    padding:65px 8% 25px;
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
    margin-bottom:8px;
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
    padding-left:7px;
}

.copy{
    border-top:1px solid rgba(255,255,255,.2);
    margin-top:35px;
    padding-top:22px;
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
    background:#007cc3;
    color:#fff;
    font-size:20px;
    cursor:pointer;
    display:none;
    z-index:999;
    box-shadow:0 8px 20px rgba(0,0,0,.25);
}

#topBtn:hover{
    background:#003b73;
}

/* ================= RESPONSIVE ================= */

@media(max-width:992px){

    header{
        padding:0 25px;
    }

    nav ul li{
        margin-left:14px;
    }

    nav ul li a{
        font-size:14px;
    }
}

@media(max-width:768px){

    header{
        height:auto;
        min-height:90px;
        padding:12px 20px;
        flex-direction:column;
        gap:10px;
    }

    body{
        padding-top:145px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
        gap:5px;
    }

    nav ul li{
        margin:4px 7px;
    }

    .interview-hero h1{
        font-size:32px;
    }

    .question-btn{
        flex-wrap:wrap;
        padding:20px;
    }

    .category-badge{
        min-width:auto;
    }

    .question-text{
        width:100%;
        flex-basis:70%;
        font-size:17px;
    }

    .answer{
        padding:0 22px 22px;
    }

    .preparation{
        padding:30px 20px;
    }
}

@media(max-width:576px){

    .logo img{
        width:55px;
        height:55px;
    }

    .logo h2{
        font-size:23px;
    }

    .logo p{
        font-size:11px;
    }

    .interview-hero{
        min-height:220px;
    }

    .infosys-icon{
        width:58px;
        height:58px;
    }

    .interview-hero h1{
        font-size:27px;
    }

    .interview-hero p{
        font-size:14px;
    }

    .page-title h2{
        font-size:27px;
    }

    .question-btn{
        gap:9px;
        padding:17px;
    }

    .question-number{
        min-width:48px;
        font-size:10px;
    }

    .category-badge{
        font-size:10px;
        padding:6px 9px;
    }

    .question-text{
        flex-basis:100%;
        font-size:16px;
    }

    .arrow{
        margin-left:auto;
    }

}

</style>

</head>

<body>


<!-- ================= HEADER ================= -->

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

<div class="interview-hero-content">

<img src="image/infosys.jpg"
alt="Infosys"
class="infosys-icon">

<h1>
Infosys <span>Interview Questions</span>
</h1>

<p>
Prepare for Infosys technical, coding, database,
programming and HR interviews.
</p>

</div>

</section>


<!-- ================= PAGE TITLE ================= -->

<section class="page-title">

<div class="icon">
<img src="image/infosys logo.webp" width="50">
</div>

<h2>Top 50 Infosys Interview Questions</h2>

<p>
Click on any question to view its detailed answer.
</p>

</section>


<!-- ================= QUESTIONS ================= -->

<div class="questions-container">


<!-- 01 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">01</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is Binary Search?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Binary Search is an efficient searching algorithm used
on sorted data. It repeatedly divides the search range
into two halves and compares the middle element with
the target value.
</p>

<p>
Its time complexity is <b>O(log n)</b>.
</p>

</div>

</div>


<!-- 02 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">02</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is the difference between Array and Linked List?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
An Array stores elements in contiguous memory locations,
while a Linked List stores elements as nodes connected
using links.
</p>

<ul>
<li>Array provides fast random access.</li>
<li>Linked List allows easier insertion and deletion.</li>
<li>Array usually requires contiguous memory.</li>
</ul>

</div>

</div>


<!-- 03 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">03</span>

<span class="category-badge">DSA</span>

<span class="question-text">
Explain Stack and Queue.
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A Stack follows LIFO (Last In First Out), while a Queue
follows FIFO (First In First Out).
</p>

<p>
Stack operations include push and pop. Queue operations
include enqueue and dequeue.
</p>

</div>

</div>


<!-- 04 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">04</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What are BFS and DFS?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
BFS stands for Breadth First Search and explores a graph
level by level using a queue. DFS stands for Depth First
Search and explores deeply before backtracking.
</p>

</div>

</div>


<!-- 05 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">05</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is Dynamic Programming?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Dynamic Programming solves complex problems by breaking
them into smaller overlapping subproblems and storing
previous results to avoid repeated calculations.
</p>

</div>

</div>


<!-- 06 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">06</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What are the four principles of OOP?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
The four major OOP principles are:
</p>

<ul>
<li>Encapsulation</li>
<li>Inheritance</li>
<li>Polymorphism</li>
<li>Abstraction</li>
</ul>

</div>

</div>


<!-- 07 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">07</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Encapsulation?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Encapsulation means combining data and methods inside
a class and controlling direct access to the data.
It improves security and maintainability.
</p>

</div>

</div>


<!-- 08 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">08</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Inheritance?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Inheritance allows one class to acquire properties and
behaviour from another class. It promotes code reuse.
</p>

</div>

</div>


<!-- 09 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">09</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Polymorphism?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Polymorphism means one interface can have multiple forms.
It can be achieved through method overloading and
method overriding depending on the programming language.
</p>

</div>

</div>


<!-- 10 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">10</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Abstraction?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Abstraction hides unnecessary implementation details and
shows only the essential features of an object.
</p>

</div>

</div>


<!-- 11 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">11</span>

<span class="category-badge">JAVA</span>

<span class="question-text">
What is JVM?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
JVM stands for Java Virtual Machine. It executes Java
bytecode and provides platform independence.
</p>

</div>

</div>


<!-- 12 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">12</span>

<span class="category-badge">JAVA</span>

<span class="question-text">
What is the difference between JDK, JRE and JVM?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<ul>
<li><b>JVM:</b> Executes Java bytecode.</li>
<li><b>JRE:</b> Provides environment to run Java applications.</li>
<li><b>JDK:</b> Provides tools to develop Java applications.</li>
</ul>

</div>

</div>


<!-- 13 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">13</span>

<span class="category-badge">JAVA</span>

<span class="question-text">
What is Exception Handling?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Exception handling is used to handle runtime errors
without abruptly terminating the program. Java provides
try, catch, finally and throw mechanisms.
</p>

</div>

</div>


<!-- 14 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">14</span>

<span class="category-badge">PYTHON</span>

<span class="question-text">
What are Python lists and tuples?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A list is mutable, meaning its elements can be changed.
A tuple is immutable after creation.
</p>

</div>

</div>


<!-- 15 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">15</span>

<span class="category-badge">PYTHON</span>

<span class="question-text">
What is a Python dictionary?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A dictionary stores data as key-value pairs. It is useful
when values need to be accessed using unique keys.
</p>

</div>

</div>


<!-- 16 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">16</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What is a SQL JOIN?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A JOIN combines rows from two or more tables based on
a related column.
</p>

<p>
Common joins include INNER JOIN, LEFT JOIN, RIGHT JOIN
and FULL OUTER JOIN.
</p>

</div>

</div>


<!-- 17 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">17</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What is Normalization?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Normalization organizes database tables to reduce data
redundancy and improve data integrity.
</p>

</div>

</div>


<!-- 18 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">18</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What are ACID properties?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
ACID stands for Atomicity, Consistency, Isolation and
Durability. These properties ensure reliable database
transactions.
</p>

</div>

</div>


<!-- 19 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">19</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What is an Index in SQL?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
An index is a database structure that can improve the
speed of data retrieval. However, indexes also require
storage and can add overhead to data modification.
</p>

</div>

</div>


<!-- 20 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">20</span>

<span class="category-badge">SQL</span>

<span class="question-text">
Difference between DELETE, DROP and TRUNCATE?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<ul>
<li><b>DELETE:</b> Removes selected rows.</li>
<li><b>TRUNCATE:</b> Removes all rows from a table.</li>
<li><b>DROP:</b> Removes the table itself.</li>
</ul>

</div>

</div>


<!-- 21 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">21</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is REST API?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
REST API is an architectural approach for communication
between applications over HTTP using resources and
standard HTTP methods such as GET, POST, PUT and DELETE.
</p>

</div>

</div>


<!-- 22 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">22</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is HTTP and HTTPS?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
HTTP transfers data between a client and server.
HTTPS uses TLS encryption to protect communication
between them.
</p>

</div>

</div>


<!-- 23 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">23</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is MVC architecture?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
MVC separates an application into Model, View and
Controller. This separation improves organization,
maintenance and testing.
</p>

</div>

</div>


<!-- 24 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">24</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is session management?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Session management maintains information about a user
across multiple requests, such as authentication state.
</p>

</div>

</div>


<!-- 25 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">25</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is authentication and authorization?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Authentication verifies who a user is, while authorization
determines what an authenticated user is allowed to access.
</p>

</div>

</div>


<!-- 26 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">26</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is Cloud Computing?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Cloud computing provides computing resources such as
servers, storage and databases over the internet on demand.
</p>

</div>

</div>


<!-- 27 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">27</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is scalability?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Scalability is the ability of a system to handle increased
workload by adding resources or improving existing resources.
</p>

</div>

</div>


<!-- 28 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">28</span>

<span class="category-badge">OS</span>

<span class="question-text">
What is a Process and Thread?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A process is an independent program execution unit.
A thread is a smaller execution unit within a process
that shares resources with other threads of that process.
</p>

</div>

</div>


<!-- 29 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">29</span>

<span class="category-badge">OS</span>

<span class="question-text">
What is Deadlock?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Deadlock occurs when processes are waiting indefinitely
for resources held by each other.
</p>

</div>

</div>


<!-- 30 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">30</span>

<span class="category-badge">OS</span>

<span class="question-text">
What is Multithreading?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Multithreading allows multiple threads to execute
concurrently within a process, which can improve
responsiveness and resource utilization.
</p>

</div>

</div>


<!-- 31 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">31</span>

<span class="category-badge">SOFTWARE</span>

<span class="question-text">
What is SDLC?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
SDLC stands for Software Development Life Cycle.
It includes planning, analysis, design, development,
testing, deployment and maintenance.
</p>

</div>

</div>


<!-- 32 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">32</span>

<span class="category-badge">SOFTWARE</span>

<span class="question-text">
What is Agile methodology?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Agile is an iterative development approach that focuses
on continuous delivery, customer feedback and adapting
to changing requirements.
</p>

</div>

</div>


<!-- 33 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">33</span>

<span class="category-badge">GIT</span>

<span class="question-text">
What is Git?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Git is a distributed version control system used to track
changes in source code and collaborate with developers.
</p>

</div>

</div>


<!-- 34 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">34</span>

<span class="category-badge">GIT</span>

<span class="question-text">
What is a Git branch?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A branch is an independent line of development in Git.
It allows developers to work on features without directly
changing the main branch.
</p>

</div>

</div>


<!-- 35 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">35</span>

<span class="category-badge">TESTING</span>

<span class="question-text">
What is Unit Testing?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Unit testing tests individual functions or components
in isolation to verify that they behave as expected.
</p>

</div>

</div>


<!-- 36 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">36</span>

<span class="category-badge">TESTING</span>

<span class="question-text">
What is Regression Testing?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Regression testing verifies that existing functionality
continues to work correctly after code changes.
</p>

</div>

</div>


<!-- 37 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">37</span>

<span class="category-badge">SECURITY</span>

<span class="question-text">
What is SQL Injection?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
SQL Injection is a security vulnerability where malicious
input can alter an application's database query.
Prepared statements and parameterized queries help prevent it.
</p>

</div>

</div>


<!-- 38 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">38</span>

<span class="category-badge">SECURITY</span>

<span class="question-text">
What is Cross-Site Scripting?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Cross-Site Scripting (XSS) occurs when untrusted content
is executed as script in a user's browser. Output encoding,
input validation and appropriate security policies help
reduce the risk.
</p>

</div>

</div>


<!-- 39 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">39</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
What is Load Balancing?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Load balancing distributes incoming requests across
multiple servers to improve availability, performance
and scalability.
</p>

</div>

</div>


<!-- 40 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">40</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
What is Caching?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Caching stores frequently accessed data temporarily so
future requests can be served faster and reduce load
on backend systems.
</p>

</div>

</div>


<!-- 41 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">41</span>

<span class="category-badge">PROJECT</span>

<span class="question-text">
Explain your final-year project.
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Explain the project objective, technologies used,
your responsibilities, database design, major features,
challenges and final outcome.
</p>

</div>

</div>


<!-- 42 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">42</span>

<span class="category-badge">PROJECT</span>

<span class="question-text">
What was your role in the project?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Clearly explain the modules you developed, technologies
you used, problems you solved and how your contribution
helped complete the project.
</p>

</div>

</div>


<!-- 43 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">43</span>

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-text">
How do you debug a difficult problem?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
First reproduce the issue, inspect logs and error messages,
identify the root cause, test a solution and verify that
the fix does not introduce new problems.
</p>

</div>

</div>


<!-- 44 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">44</span>

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-text">
How do you optimize a slow application?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Profile the application first, identify bottlenecks and
then optimize database queries, algorithms, network calls,
caching and resource usage where appropriate.
</p>

</div>

</div>


<!-- 45 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">45</span>

<span class="category-badge">HR</span>

<span class="question-text">
Tell me about yourself.
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Give a short professional introduction covering your
education, technical skills, important projects,
achievements and career goals.
</p>

</div>

</div>


<!-- 46 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">46</span>

<span class="category-badge">HR</span>

<span class="question-text">
Why do you want to join Infosys?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Explain your interest in technology, learning opportunities,
professional growth and the type of work you want to
contribute to at Infosys.
</p>

</div>

</div>


<!-- 47 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">47</span>

<span class="category-badge">HR</span>

<span class="question-text">
Why should we hire you?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Highlight your relevant technical skills, problem-solving
ability, communication, willingness to learn and how you
can contribute to the organization.
</p>

</div>

</div>


<!-- 48 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">48</span>

<span class="category-badge">HR</span>

<span class="question-text">
What are your strengths and weaknesses?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Mention genuine strengths relevant to the role and one
realistic weakness. Explain the steps you are taking to
improve the weakness.
</p>

</div>

</div>


<!-- 49 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">49</span>

<span class="category-badge">HR</span>

<span class="question-text">
Where do you see yourself in five years?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Describe a realistic career direction, skills you want
to develop and the responsibilities you hope to take on
as you gain experience.
</p>

</div>

</div>


<!-- 50 -->

<div class="question-box">

<button class="question-btn">

<span class="question-number">50</span>

<span class="category-badge">HR</span>

<span class="question-text">
Are you comfortable working in a team?
</span>

<span class="arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Explain your teamwork experience and give a brief example
of how you communicated, shared responsibilities and
helped the team achieve its goal.
</p>

</div>

</div>


</div>


<!-- ================= PREPARATION ================= -->

<section class="preparation">

<i class="fa-solid fa-rocket"></i>

<h2>
Ready for Your Infosys Interview?
</h2>

<p>
Practice these questions, understand the concepts,
prepare your project explanation and improve your
technical and communication skills.
</p>

</section>


<!-- ================= BACK ================= -->

<div class="back">

<a href="infosys.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Infosys Company

</a>

</div>


<!-- ================= FOOTER ================= -->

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


<!-- ================= SCRIPT ================= -->

<script>

/* QUESTION ANSWER OPEN/CLOSE */

const questions =
document.querySelectorAll(".question-btn");

questions.forEach(function(button){

    button.addEventListener("click",function(){

        const currentBox =
        this.parentElement;

        const isOpen =
        currentBox.classList.contains("active");

        /* Close all other answers */

        document.querySelectorAll(".question-box")
        .forEach(function(box){

            box.classList.remove("active");

        });

        /* Open clicked question */

        if(!isOpen){

            currentBox.classList.add("active");

        }

    });

});


/* SCROLL TOP BUTTON */

const topBtn =
document.getElementById("topBtn");

window.addEventListener("scroll",function(){

    if(window.scrollY > 250){

        topBtn.style.display="block";

    }
    else{

        topBtn.style.display="none";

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
```
