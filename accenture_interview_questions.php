<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Accenture Interview Questions | NEXT STEP</title>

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
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
    margin-right:15px;
    border:2px solid #a100ff;
}

.logo h2{
    color:white;
    font-size:30px;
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
    margin-left:28px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    transition:.3s;
}

nav ul li a:hover{
    color:#a100ff;
}

/* ================= HERO ================= */

.interview-hero{
    width:100%;
    min-height:240px;
    background:linear-gradient(135deg,#240046,#5a189a,#a100ff);
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:35px 20px;
}

.interview-hero-content{
    width:100%;
    max-width:900px;
}

.accenture-icon{
    width:65px;
    height:65px;
    object-fit:contain;
    background:white;
    padding:10px;
    border-radius:12px;
    margin-bottom:15px;
}

.interview-hero h1{
    font-size:40px;
    color:white;
    margin-bottom:10px;
}

.interview-hero h1 span{
    color:#e0aaff;
}

.interview-hero p{
    color:#f3e8ff;
    font-size:17px;
    line-height:28px;
}

/* ================= PAGE TITLE ================= */

.page-title{
    width:90%;
    max-width:1100px;
    margin:50px auto 30px;
    text-align:center;
}

.page-title .icon{
    width:60px;
    height:60px;
    margin:0 auto 15px;
    background:#a100ff;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
}

.page-title h2{
    font-size:38px;
    color:#3c096c;
    margin-bottom:12px;
}

.page-title p{
    color:#64748b;
    font-size:17px;
    line-height:28px;
}

/* ================= QUESTIONS ================= */

.questions-container{
    width:90%;
    max-width:1050px;
    margin:30px auto 80px;
}

.question-box{
    background:white;
    margin-bottom:18px;
    border-radius:16px;
    border-left:5px solid #a100ff;
    box-shadow:0 7px 22px rgba(0,0,0,.09);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,.14);
}

.question-button{
    width:100%;
    border:none;
    background:white;
    padding:22px 28px;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:15px;
    text-align:left;
}

.question-button:hover{
    background:#faf5ff;
}

.question-number{
    flex-shrink:0;
    background:#a100ff;
    color:white;
    padding:7px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.category-badge{
    flex-shrink:0;
    background:#f3e8ff;
    color:#7b2cbf;
    padding:7px 13px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
}

.question-text{
    flex:1;
    color:#240046;
    font-size:18px;
    font-weight:700;
    line-height:1.5;
}

.question-button i{
    color:#a100ff;
    font-size:18px;
    transition:.3s;
}

.question-answer{
    display:none;
    background:#faf7ff;
    padding:22px 30px 25px;
    border-top:1px solid #eadcff;
}

.question-answer h4{
    color:#7b2cbf;
    margin-bottom:10px;
    font-size:17px;
}

.question-answer p{
    color:#475569;
    font-size:15px;
    line-height:1.8;
}

/* ================= PREPARATION ================= */

.preparation{
    width:90%;
    max-width:1050px;
    margin:0 auto 70px;
    background:linear-gradient(135deg,#240046,#7b2cbf,#a100ff);
    color:white;
    padding:45px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 12px 30px rgba(0,0,0,.18);
}

.preparation i{
    font-size:45px;
    margin-bottom:18px;
}

.preparation h2{
    font-size:32px;
    margin-bottom:15px;
}

.preparation p{
    line-height:1.8;
    color:#f3e8ff;
}

/* ================= BACK ================= */

.back{
    text-align:center;
    margin:50px 0 80px;
}

.back a{
    display:inline-block;
    background:#3c096c;
    color:white;
    text-decoration:none;
    padding:14px 30px;
    border-radius:30px;
    font-weight:bold;
    transition:.3s;
}

.back a:hover{
    background:#a100ff;
    transform:translateY(-3px);
}

/* ================= FOOTER ================= */

footer{
    background:linear-gradient(135deg,#0f172a,#240046,#0f172a);
    color:white;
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
}

.footer-container a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:11px;
    transition:.3s;
}

.footer-container a:hover{
    color:#d8b4fe;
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
    background:#a100ff;
    color:white;
    font-size:20px;
    cursor:pointer;
    display:none;
    z-index:999;
    box-shadow:0 8px 20px rgba(0,0,0,.25);
}

#topBtn:hover{
    background:#3c096c;
}

/* ================= RESPONSIVE ================= */

@media(max-width:992px){

    header{
        padding:0 25px;
    }

    nav ul li{
        margin-left:15px;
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
        gap:8px;
    }

    nav ul li{
        margin:5px 8px;
    }

    .interview-hero h1{
        font-size:32px;
    }

    .question-button{
        padding:20px;
        flex-wrap:wrap;
    }

    .question-text{
        width:100%;
        flex-basis:70%;
        font-size:16px;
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
        font-size:24px;
    }

    .logo p{
        font-size:11px;
    }

    .interview-hero{
        min-height:220px;
    }

    .interview-hero h1{
        font-size:28px;
    }

    .interview-hero p{
        font-size:14px;
    }

    .page-title h2{
        font-size:28px;
    }

    .category-badge{
        font-size:10px;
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

<div class="interview-hero-content">

<img src="image/Accenture.png"
     alt="Accenture"
     class="accenture-icon">

<h1>
Accenture <span>Interview Questions</span>
</h1>

<p>
Prepare for Accenture technical, coding, aptitude,
project and HR interview rounds.
</p>

</div>

</section>


<!-- ================= PAGE TITLE ================= -->

<section class="page-title">

<div class="icon">

<i class="fa-solid fa-building"></i>

</div>

<h2>
Top 50 Accenture Interview Questions
</h2>

<p>
Click on any question to view its answer and prepare
for your Accenture interview.
</p>

</section>


<!-- ================= QUESTIONS ================= -->

<div class="questions-container">


<!-- 01 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">01</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is Binary Search and what is its time complexity?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Binary Search searches for an element in a sorted array by repeatedly
dividing the search range into two halves. Its time complexity is
O(log n), while the space complexity is O(1) for the iterative approach.
</p>

</div>

</div>


<!-- 02 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">02</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is the difference between an Array and a Linked List?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
An array stores elements in contiguous memory and provides fast
random access. A linked list stores elements using nodes connected
through links. Arrays are better for indexing, while linked lists
are useful when frequent insertion and deletion are required.
</p>

</div>

</div>


<!-- 03 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">03</span>

<span class="category-badge">DSA</span>

<span class="question-text">
Explain BFS and DFS.
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
BFS stands for Breadth First Search and explores nodes level by level,
usually using a queue. DFS stands for Depth First Search and explores
a path deeply before backtracking, usually using recursion or a stack.
</p>

</div>

</div>


<!-- 04 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">04</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is a Binary Search Tree?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
A Binary Search Tree is a tree where values smaller than a node are
placed on the left side and larger values are placed on the right side.
Searching, insertion and deletion can have O(log n) average complexity
in a balanced tree.
</p>

</div>

</div>


<!-- 05 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">05</span>

<span class="category-badge">DSA</span>

<span class="question-text">
What is Dynamic Programming?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Dynamic Programming solves complex problems by breaking them into
overlapping subproblems and storing previously calculated results.
Two common techniques are memoization and tabulation.
</p>

</div>

</div>


<!-- 06 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">06</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What are the four principles of Object-Oriented Programming?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
The four major OOP principles are Encapsulation, Abstraction,
Inheritance and Polymorphism. They help create reusable,
maintainable and modular software.
</p>

</div>

</div>


<!-- 07 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">07</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Encapsulation?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Encapsulation means combining data and methods inside a class and
controlling direct access to internal data. Access modifiers such as
private, protected and public are commonly used for encapsulation.
</p>

</div>

</div>


<!-- 08 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">08</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Polymorphism?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Polymorphism means one interface or method can have different
implementations. Common forms include compile-time polymorphism
through method overloading and runtime polymorphism through overriding.
</p>

</div>

</div>


<!-- 09 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">09</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Inheritance?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Inheritance allows a class to acquire properties and behaviors from
another class. It improves code reuse and supports hierarchical
relationships between classes.
</p>

</div>

</div>


<!-- 10 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">10</span>

<span class="category-badge">OOP</span>

<span class="question-text">
What is Abstraction?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Abstraction hides unnecessary implementation details and exposes only
the important functionality to the user. Abstract classes and
interfaces are common ways to implement abstraction.
</p>

</div>

</div>


<!-- 11 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">11</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What are SQL JOINs?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
SQL JOINs combine records from multiple tables using related columns.
Common joins include INNER JOIN, LEFT JOIN, RIGHT JOIN and FULL JOIN.
</p>

</div>

</div>


<!-- 12 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">12</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What are ACID properties?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
ACID represents Atomicity, Consistency, Isolation and Durability.
These properties help maintain reliable and consistent database
transactions.
</p>

</div>

</div>


<!-- 13 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">13</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What is Database Indexing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
An index is a database structure that helps retrieve records faster.
Indexes can improve SELECT query performance but may require additional
storage and can increase the cost of some INSERT and UPDATE operations.
</p>

</div>

</div>


<!-- 14 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">14</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What is Normalization?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Normalization organizes database tables to reduce data redundancy
and improve data integrity. Common normal forms include 1NF, 2NF,
3NF and BCNF.
</p>

</div>

</div>


<!-- 15 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">15</span>

<span class="category-badge">SQL</span>

<span class="question-text">
What is the difference between DELETE, DROP and TRUNCATE?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
DELETE removes selected rows and can use a WHERE condition.
TRUNCATE removes all rows from a table. DROP removes the table
structure itself along with its data.
</p>

</div>

</div>


<!-- 16 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">16</span>

<span class="category-badge">JAVA</span>

<span class="question-text">
What is the difference between JDK, JRE and JVM?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
JVM executes Java bytecode. JRE provides the JVM and libraries
required to run Java applications. JDK contains the JRE along with
development tools such as the Java compiler.
</p>

</div>

</div>


<!-- 17 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">17</span>

<span class="category-badge">JAVA</span>

<span class="question-text">
What is the difference between == and equals() in Java?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
The == operator compares primitive values or object references,
depending on the operands. The equals() method is generally used
to compare the logical content of objects when it is properly overridden.
</p>

</div>

</div>


<!-- 18 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">18</span>

<span class="category-badge">JAVA</span>

<span class="question-text">
What is Exception Handling?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Exception handling manages unexpected runtime conditions using
mechanisms such as try, catch and finally. It helps applications
handle errors gracefully instead of terminating unexpectedly.
</p>

</div>

</div>


<!-- 19 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">19</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is REST API?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
A REST API is an architectural approach for communication between
client and server using HTTP methods such as GET, POST, PUT and DELETE.
REST APIs commonly exchange data in JSON format.
</p>

</div>

</div>


<!-- 20 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">20</span>

<span class="category-badge">WEB</span>

<span class="question-text">
What is the difference between GET and POST?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
GET is commonly used to retrieve data and sends parameters through
the URL. POST is commonly used to submit data in the request body
and is preferred for operations where sensitive or larger data is sent.
</p>

</div>

</div>


<!-- 21 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">21</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is Cloud Computing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Cloud computing provides computing resources such as servers,
storage and databases over the internet. It allows organizations
to scale resources according to demand.
</p>

</div>

</div>


<!-- 22 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">22</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is the difference between IaaS, PaaS and SaaS?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
IaaS provides infrastructure such as virtual machines and storage.
PaaS provides a platform for application development and deployment.
SaaS provides ready-to-use software applications over the internet.
</p>

</div>

</div>


<!-- 23 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">23</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is Load Balancing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Load balancing distributes incoming requests across multiple servers.
It improves availability, reliability and scalability of applications.
</p>

</div>

</div>


<!-- 24 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">24</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is Auto Scaling?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Auto scaling automatically increases or decreases computing resources
according to workload and demand. It helps maintain performance while
controlling infrastructure cost.
</p>

</div>

</div>


<!-- 25 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">25</span>

<span class="category-badge">CLOUD</span>

<span class="question-text">
What is a Virtual Machine?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
A virtual machine is a software-based computer running on a physical
host system. It provides isolated computing resources and can run
its own operating system.
</p>

</div>

</div>


<!-- 26 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">26</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
How would you design a scalable web application?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
A scalable web application can use load balancing, caching,
horizontal scaling, optimized databases, asynchronous processing
and monitoring to handle increasing traffic.
</p>

</div>

</div>


<!-- 27 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">27</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
What is Caching?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Caching stores frequently accessed data in a faster storage layer.
It reduces database load and improves application response time.
</p>

</div>

</div>


<!-- 28 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">28</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
What is Microservices Architecture?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Microservices architecture divides an application into small,
independently deployable services. Each service focuses on a specific
business capability and communicates through APIs or messaging.
</p>

</div>

</div>


<!-- 29 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">29</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
What is a Message Queue?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
A message queue allows applications to communicate asynchronously.
A producer places messages in a queue and a consumer processes them
later, helping systems handle workloads reliably.
</p>

</div>

</div>


<!-- 30 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">30</span>

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-text">
What is High Availability?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
High availability means designing systems to remain operational
with minimal downtime. Redundancy, failover mechanisms, monitoring
and load balancing are commonly used.
</p>

</div>

</div>


<!-- 31 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">31</span>

<span class="category-badge">OS</span>

<span class="question-text">
What is the difference between a Process and a Thread?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
A process is an independent execution unit with its own memory space.
Threads are smaller execution units within a process and usually share
the process memory.
</p>

</div>

</div>


<!-- 32 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">32</span>

<span class="category-badge">OS</span>

<span class="question-text">
What is Deadlock?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Deadlock occurs when processes wait indefinitely for resources held
by one another. Mutual exclusion, hold and wait, no preemption and
circular wait are the four necessary conditions.
</p>

</div>

</div>


<!-- 33 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">33</span>

<span class="category-badge">OS</span>

<span class="question-text">
What is Multithreading?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Multithreading allows multiple threads to execute within the same
process. It can improve responsiveness and resource utilization
when tasks can run concurrently.
</p>

</div>

</div>


<!-- 34 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">34</span>

<span class="category-badge">SECURITY</span>

<span class="question-text">
What is SQL Injection?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
SQL Injection is an attack where malicious SQL input is inserted
into an application's database query. Prepared statements,
parameterized queries and input validation help prevent it.
</p>

</div>

</div>


<!-- 35 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">35</span>

<span class="category-badge">SECURITY</span>

<span class="question-text">
What is Cross-Site Scripting?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Cross-Site Scripting, or XSS, occurs when untrusted script content
is executed in a user's browser. Output encoding, input validation
and appropriate security policies help prevent XSS.
</p>

</div>

</div>


<!-- 36 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">36</span>

<span class="category-badge">SECURITY</span>

<span class="question-text">
What is Authentication and Authorization?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Authentication verifies who a user is. Authorization determines
what that authenticated user is allowed to access or perform.
</p>

</div>

</div>


<!-- 37 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">37</span>

<span class="category-badge">GIT</span>

<span class="question-text">
What is Git?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Git is a distributed version control system used to track code
changes. It supports commits, branches, merging and collaboration.
</p>

</div>

</div>


<!-- 38 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">38</span>

<span class="category-badge">GIT</span>

<span class="question-text">
What is the difference between Git Merge and Git Rebase?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Git merge combines histories and creates a merge commit when needed.
Git rebase moves commits onto another base and creates a more linear
project history.
</p>

</div>

</div>


<!-- 39 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">39</span>

<span class="category-badge">TESTING</span>

<span class="question-text">
What is Unit Testing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Unit testing tests individual functions or components independently.
It helps developers detect defects early and makes code changes safer.
</p>

</div>

</div>


<!-- 40 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">40</span>

<span class="category-badge">TESTING</span>

<span class="question-text">
What is Regression Testing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Regression testing checks whether existing functionality still works
after code changes, bug fixes or new feature implementation.
</p>

</div>

</div>


<!-- 41 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">41</span>

<span class="category-badge">AGILE</span>

<span class="question-text">
What is Agile methodology?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Agile is an iterative software development approach that emphasizes
continuous feedback, collaboration and frequent delivery of working
software.
</p>

</div>

</div>


<!-- 42 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">42</span>

<span class="category-badge">PROJECT</span>

<span class="question-text">
Explain your final-year project.
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Explain your project's objective, technologies used, your individual
role, database design, important features, challenges faced and the
final result. Keep the explanation structured and concise.
</p>

</div>

</div>


<!-- 43 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">43</span>

<span class="category-badge">PROJECT</span>

<span class="question-text">
What was the biggest challenge in your project?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Choose a genuine technical challenge and explain the problem,
your analysis, the solution you implemented and the final result.
Use a clear problem-solving approach.
</p>

</div>

</div>


<!-- 44 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">44</span>

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-text">
How do you debug a difficult technical problem?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
First reproduce the problem, inspect logs and error messages,
isolate the failing component, identify the root cause, implement
a controlled fix and test the solution before deployment.
</p>

</div>

</div>


<!-- 45 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">45</span>

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-text">
How do you handle a production issue?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Prioritize the impact, communicate with stakeholders, investigate
monitoring and logs, mitigate the issue safely, identify the root
cause and perform a permanent fix followed by verification.
</p>

</div>

</div>


<!-- 46 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">46</span>

<span class="category-badge">HR</span>

<span class="question-text">
Tell me about yourself.
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Give a short professional introduction covering your education,
technical skills, important projects, achievements and career goals.
Keep the answer relevant to the role.
</p>

</div>

</div>


<!-- 47 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">47</span>

<span class="category-badge">HR</span>

<span class="question-text">
Why do you want to work at Accenture?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Explain your interest in technology consulting, diverse projects,
learning opportunities, professional growth and the chance to work
with different clients and technologies.
</p>

</div>

</div>


<!-- 48 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">48</span>

<span class="category-badge">HR</span>

<span class="question-text">
Why should we hire you?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Connect your technical knowledge, problem-solving ability,
communication skills, adaptability and willingness to learn with
the requirements of the position.
</p>

</div>

</div>


<!-- 49 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">49</span>

<span class="category-badge">HR</span>

<span class="question-text">
What are your strengths and weaknesses?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Mention strengths that are useful for the job and provide examples.
For a weakness, choose something genuine that you are actively
working to improve and explain the steps you are taking.
</p>

</div>

</div>


<!-- 50 -->

<div class="question-box">

<button class="question-button">

<span class="question-number">50</span>

<span class="category-badge">HR</span>

<span class="question-text">
Where do you see yourself in five years?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="question-answer">

<h4>Answer</h4>

<p>
Describe a realistic career path where you develop stronger technical
and professional skills, take greater responsibility and contribute
meaningfully to projects and the organization.
</p>

</div>

</div>


</div>


<!-- ================= PREPARATION ================= -->

<section class="preparation">

<i class="fa-solid fa-rocket"></i>

<h2>
Ready for Your Accenture Interview?
</h2>

<p>
Practice these questions, understand the concepts,
work on coding problems and prepare clear explanations
for your projects and technical decisions.
</p>

</section>


<!-- ================= BACK ================= -->

<div class="back">

<a href="accenture.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Accenture Company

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


<!-- ================= JAVASCRIPT ================= -->

<script>

const questionButtons =
document.querySelectorAll(".question-button");

questionButtons.forEach(function(button){

    button.addEventListener("click",function(){

        const answer =
        this.nextElementSibling;

        const icon =
        this.querySelector("i");

        /* Close other answers */

        document.querySelectorAll(".question-answer")
        .forEach(function(item){

            if(item !== answer){

                item.style.display="none";

            }

        });

        document.querySelectorAll(".question-button i")
        .forEach(function(item){

            if(item !== icon){

                item.style.transform="rotate(0deg)";

            }

        });

        /* Open selected answer */

        if(answer.style.display === "block"){

            answer.style.display="none";

            icon.style.transform="rotate(0deg)";

        }
        else{

            answer.style.display="block";

            icon.style.transform="rotate(180deg)";

        }

    });

});


/* ================= TOP BUTTON ================= */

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
