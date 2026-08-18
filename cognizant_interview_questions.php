<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cognizant Interview Questions | NEXT STEP</title>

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
    border:2px solid #2563eb;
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
    margin-left:30px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    transition:.3s;
}

nav ul li a:hover{
    color:#3b82f6;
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
    padding:35px 20px;
}

.interview-hero-content{
    width:100%;
    max-width:900px;
}

.cognizant-icon{
    width:70px;
    height:70px;
    object-fit:contain;
    background:white;
    padding:8px;
    border-radius:12px;
    margin-bottom:15px;
}

.interview-hero h1{
    font-size:40px;
    color:white;
    font-weight:700;
}

.interview-hero h1 span{
    color:#00a3e0;
}

.interview-hero p{
    margin-top:10px;
    color:#cbd5e1;
    font-size:17px;
    line-height:26px;
}

/* ================= PAGE TITLE ================= */

.page-title{
    text-align:center;
    width:90%;
    max-width:1000px;
    margin:55px auto 35px;
}

.page-title .icon{
    font-size:42px;
    color:#00a3e0;
    margin-bottom:15px;
}

.page-title h2{
    font-size:38px;
    color:#003b73;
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
    margin:20px auto 80px;
}

/* QUESTION BOX */

.question-box{
    background:white;
    margin-bottom:20px;
    border-radius:16px;
    border-left:5px solid #00a3e0;
    box-shadow:0 7px 22px rgba(0,0,0,.09);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,.14);
}

/* QUESTION BUTTON */

.question-button{
    width:100%;
    border:none;
    background:white;
    padding:22px 25px;
    display:flex;
    align-items:center;
    gap:15px;
    text-align:left;
    cursor:pointer;
}

/* CATEGORY */

.category-badge{
    flex-shrink:0;
    background:#e0f2fe;
    color:#0078a8;
    padding:6px 13px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.5px;
}

/* NUMBER */

.question-number{
    flex-shrink:0;
    background:#00a3e0;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:bold;
}

/* QUESTION TEXT */

.question-text{
    flex:1;
    color:#003b73;
    font-size:18px;
    font-weight:700;
    line-height:1.5;
}

/* ARROW */

.question-button i{
    color:#00a3e0;
    font-size:18px;
    transition:.3s;
}

.question-button.active i{
    transform:rotate(180deg);
}

/* ANSWER */

.answer{
    display:none;
    padding:0 30px 25px 30px;
    border-top:1px solid #e5e7eb;
    background:#f8fbff;
}

.answer h4{
    color:#0078a8;
    margin:20px 0 8px;
    font-size:17px;
}

.answer p{
    color:#475569;
    font-size:16px;
    line-height:1.8;
}

/* ================= PREPARATION ================= */

.preparation{
    width:90%;
    max-width:1050px;
    margin:0 auto 70px;
    background:linear-gradient(135deg,#003b73,#00a3e0);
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
    color:#e0f2fe;
}

/* ================= BACK ================= */

.back{
    text-align:center;
    margin:50px 0 80px;
}

.back a{
    display:inline-block;
    background:#003b73;
    color:white;
    text-decoration:none;
    padding:14px 30px;
    border-radius:30px;
    font-weight:bold;
    transition:.3s;
}

.back a:hover{
    background:#00a3e0;
    transform:translateY(-3px);
}

/* ================= FOOTER ================= */

footer{
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#0f172a);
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
    background:#00a3e0;
    color:white;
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
        padding-top:140px;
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
        flex-wrap:wrap;
    }

    .question-text{
        order:3;
        flex-basis:100%;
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
        min-height:210px;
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

    .question-button{
        padding:18px;
    }

    .answer{
        padding:0 20px 20px;
    }

    .preparation{
        padding:30px 20px;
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

<img src="image/cognizant.webp"
alt="Cognizant"
class="cognizant-icon">

<h1>
Cognizant <span>Interview Questions</span>
</h1>

<p>
Prepare for Cognizant technical, coding,
aptitude and HR interviews.
</p>

</div>

</section>


<!-- ================= PAGE TITLE ================= -->

<section class="page-title" id="questions">

<div class="icon">
<img src="icon/university.png" width="50">
</div>

<h2>
Top 50 Cognizant Interview Questions
</h2>

<p>
Click on any question to view its answer.
Practice DSA, OOP, SQL, programming,
system design and HR questions.
</p>

</section>


<!-- ================= QUESTIONS ================= -->

<div class="questions-container">


<!-- Q1 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 01</span>

<span class="question-text">
What is Binary Search and what is its time complexity?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Binary Search is an efficient searching algorithm used
on a sorted array. It repeatedly divides the search space
into two halves. Its time complexity is O(log n).
</p>

</div>

</div>


<!-- Q2 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 02</span>

<span class="question-text">
What is the difference between an Array and a Linked List?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
An Array stores elements in contiguous memory and provides
fast index-based access. A Linked List stores nodes connected
through links. Arrays are better for random access, while
linked lists are useful when frequent insertion and deletion
are required.
</p>

</div>

</div>


<!-- Q3 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 03</span>

<span class="question-text">
Explain BFS and DFS.
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
BFS stands for Breadth First Search and explores a graph
level by level using a queue. DFS stands for Depth First
Search and explores as deeply as possible before backtracking.
Both have O(V + E) complexity for graph traversal.
</p>

</div>

</div>


<!-- Q4 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 04</span>

<span class="question-text">
What is a Binary Search Tree?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A Binary Search Tree is a binary tree where values smaller
than the root are placed on the left and larger values are
placed on the right. Searching, insertion and deletion have
an average complexity of O(log n) in a balanced tree.
</p>

</div>

</div>


<!-- Q5 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 05</span>

<span class="question-text">
What is Dynamic Programming?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Dynamic Programming solves complex problems by breaking
them into overlapping subproblems and storing previously
calculated results. The two common approaches are
memoization and tabulation.
</p>

</div>

</div>


<!-- Q6 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 06</span>

<span class="question-text">
What are the four main principles of OOP?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
The four main principles are Encapsulation, Abstraction,
Inheritance and Polymorphism. They help developers create
reusable, maintainable and organized software.
</p>

</div>

</div>


<!-- Q7 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 07</span>

<span class="question-text">
What is the difference between an Abstract Class and an Interface?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
An abstract class can contain both implemented and abstract
methods, while an interface primarily defines a contract
that implementing classes must follow. The exact capabilities
depend on the programming language.
</p>

</div>

</div>


<!-- Q8 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 08</span>

<span class="question-text">
What is Polymorphism?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Polymorphism means one interface can represent different
forms of behavior. Common examples include method overloading
and method overriding.
</p>

</div>

</div>


<!-- Q9 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 09</span>

<span class="question-text">
What is Inheritance?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Inheritance allows one class to acquire properties and
behaviors of another class. It supports code reuse and
hierarchical relationships between classes.
</p>

</div>

</div>


<!-- Q10 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 10</span>

<span class="question-text">
What is Encapsulation?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Encapsulation combines data and methods inside a class
and controls access to internal data. It helps protect
data and improves maintainability.
</p>

</div>

</div>


<!-- Q11 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 11</span>

<span class="question-text">
What are SQL JOINs?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
SQL JOINs combine rows from multiple tables based on a
related column. Common types include INNER JOIN, LEFT JOIN,
RIGHT JOIN and FULL OUTER JOIN.
</p>

</div>

</div>


<!-- Q12 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 12</span>

<span class="question-text">
What are ACID properties?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
ACID stands for Atomicity, Consistency, Isolation and
Durability. These properties help maintain reliable
database transactions.
</p>

</div>

</div>


<!-- Q13 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 13</span>

<span class="question-text">
What is Database Indexing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
An index is a database structure that helps locate records
faster. It can significantly improve read performance,
although indexes require additional storage and can increase
the cost of data modifications.
</p>

</div>

</div>


<!-- Q14 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 14</span>

<span class="question-text">
What is Normalization?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Normalization organizes database tables to reduce data
redundancy and improve data integrity. Common normal forms
include 1NF, 2NF and 3NF.
</p>

</div>

</div>


<!-- Q15 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 15</span>

<span class="question-text">
What is the difference between DELETE, DROP and TRUNCATE?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
DELETE removes selected rows and can use a WHERE clause.
TRUNCATE removes all rows from a table. DROP removes the
entire database object such as a table.
</p>

</div>

</div>


<!-- Q16 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 16</span>

<span class="question-text">
What is the difference between C and C++?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
C is primarily a procedural programming language, while
C++ supports procedural as well as object-oriented
programming features such as classes, inheritance and
polymorphism.
</p>

</div>

</div>


<!-- Q17 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 17</span>

<span class="question-text">
What is the difference between compile-time and runtime errors?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Compile-time errors are detected while the program is being
compiled, such as syntax or type errors. Runtime errors occur
while the program is executing.
</p>

</div>

</div>


<!-- Q18 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 18</span>

<span class="question-text">
What is Exception Handling?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Exception handling is a mechanism used to handle unexpected
runtime conditions without abruptly terminating the
application. Many languages provide constructs such as
try, catch and finally.
</p>

</div>

</div>


<!-- Q19 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 19</span>

<span class="question-text">
What is Recursion?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Recursion occurs when a function calls itself to solve
smaller instances of the same problem. A proper base case
is required to stop recursive calls.
</p>

</div>

</div>


<!-- Q20 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 20</span>

<span class="question-text">
What is the difference between Stack and Queue?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A Stack follows LIFO, meaning Last In First Out. A Queue
normally follows FIFO, meaning First In First Out.
Stacks are useful for recursion and undo operations,
while queues are useful for scheduling and BFS.
</p>

</div>

</div>


<!-- Q21 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 21</span>

<span class="question-text">
What is REST API?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
REST is an architectural style for designing web APIs.
It commonly uses HTTP methods such as GET, POST, PUT and
DELETE to work with resources.
</p>

</div>

</div>


<!-- Q22 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 22</span>

<span class="question-text">
What is HTTP and HTTPS?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
HTTP is a protocol used for communication between clients
and servers. HTTPS uses TLS encryption to protect data
transmitted between the client and server.
</p>

</div>

</div>


<!-- Q23 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 23</span>

<span class="question-text">
What is JSON?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
JSON stands for JavaScript Object Notation. It is a
lightweight text format commonly used for exchanging
structured data between applications.
</p>

</div>

</div>


<!-- Q24 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 24</span>

<span class="question-text">
What is AJAX?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
AJAX allows a web page to communicate with a server
asynchronously and update parts of the page without
performing a complete page reload.
</p>

</div>

</div>


<!-- Q25 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 25</span>

<span class="question-text">
What is MVC architecture?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
MVC separates an application into Model, View and Controller.
This separation helps organize application logic and improves
maintainability.
</p>

</div>

</div>


<!-- Q26 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">QUESTION 26</span>

<span class="question-text">
How would you design a scalable web application?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A scalable application can use load balancing, caching,
database optimization, horizontal scaling, efficient APIs
and monitoring. The architecture should also handle failures
gracefully.
</p>

</div>

</div>


<!-- Q27 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">QUESTION 27</span>

<span class="question-text">
What is Load Balancing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Load balancing distributes incoming requests across multiple
servers. It helps improve availability, performance and
fault tolerance.
</p>

</div>

</div>


<!-- Q28 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">QUESTION 28</span>

<span class="question-text">
What is Caching?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Caching stores frequently accessed data temporarily so that
future requests can be served faster. It reduces database
load and improves response time.
</p>

</div>

</div>


<!-- Q29 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">QUESTION 29</span>

<span class="question-text">
What is Microservices Architecture?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Microservices architecture divides an application into
small independently deployable services. Each service
usually focuses on a specific business capability.
</p>

</div>

</div>


<!-- Q30 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">QUESTION 30</span>

<span class="question-text">
What is a Monolithic Architecture?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A monolithic application keeps major application components
in a single deployable unit. It can be simpler to develop
initially but may become harder to scale independently.
</p>

</div>

</div>


<!-- Q31 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 31</span>

<span class="question-text">
What is the difference between a Process and a Thread?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A process is an independent program execution environment,
while a thread is a smaller execution unit within a process.
Threads of the same process can share resources.
</p>

</div>

</div>


<!-- Q32 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 32</span>

<span class="question-text">
What is Deadlock?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Deadlock occurs when processes or threads wait indefinitely
for resources held by each other. The four classic conditions
are mutual exclusion, hold and wait, no preemption and
circular wait.
</p>

</div>

</div>


<!-- Q33 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 33</span>

<span class="question-text">
What is Multithreading?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Multithreading allows multiple threads to execute within
a process. It can improve responsiveness and throughput
when used appropriately.
</p>

</div>

</div>


<!-- Q34 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 34</span>

<span class="question-text">
What is a Race Condition?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
A race condition happens when multiple threads access shared
data concurrently and the final result depends on the timing
of their execution. Synchronization mechanisms can help
prevent it.
</p>

</div>

</div>


<!-- Q35 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SECURITY</span>

<span class="question-number">QUESTION 35</span>

<span class="question-text">
What is SQL Injection?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
SQL Injection is a vulnerability where untrusted input
changes the intended SQL query. Parameterized queries,
prepared statements and proper input handling are common
defenses.
</p>

</div>

</div>


<!-- Q36 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SECURITY</span>

<span class="question-number">QUESTION 36</span>

<span class="question-text">
What is Cross-Site Scripting?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Cross-Site Scripting, or XSS, occurs when malicious script
content is injected into a web page viewed by another user.
Output encoding, validation and secure browser policies
help reduce the risk.
</p>

</div>

</div>


<!-- Q37 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">QUESTION 37</span>

<span class="question-text">
What is Git?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Git is a distributed version control system used to track
changes in source code. It supports commits, branches,
merging and collaboration.
</p>

</div>

</div>


<!-- Q38 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">QUESTION 38</span>

<span class="question-text">
What is CI/CD?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
CI/CD refers to practices and automation for integrating,
testing and delivering software changes efficiently.
Continuous Integration focuses on frequent integration,
while Continuous Delivery or Deployment automates release
processes.
</p>

</div>

</div>


<!-- Q39 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">QUESTION 39</span>

<span class="question-text">
What is Agile methodology?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Agile is an iterative approach to software development.
Teams deliver work in small increments, gather feedback
and adapt to changing requirements.
</p>

</div>

</div>


<!-- Q40 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">TESTING</span>

<span class="question-number">QUESTION 40</span>

<span class="question-text">
What is Unit Testing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Unit testing checks individual functions, methods or small
components in isolation. It helps detect defects early
and supports safer code changes.
</p>

</div>

</div>


<!-- Q41 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">TESTING</span>

<span class="question-number">QUESTION 41</span>

<span class="question-text">
What is Regression Testing?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Regression testing verifies that recent changes have not
broken existing functionality. It is commonly performed
after bug fixes, enhancements or major changes.
</p>

</div>

</div>


<!-- Q42 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-number">QUESTION 42</span>

<span class="question-text">
How would you debug a production issue?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
First understand the impact and collect logs and monitoring
data. Reproduce the issue where possible, identify the root
cause, apply a safe fix, test it and monitor the system after
deployment.
</p>

</div>

</div>


<!-- Q43 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROJECT</span>

<span class="question-number">QUESTION 43</span>

<span class="question-text">
Explain your final-year project.
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Explain the project objective, technologies used, your
individual contribution, major challenges, implementation
and final outcome in a clear and structured way.
</p>

</div>

</div>


<!-- Q44 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROJECT</span>

<span class="question-number">QUESTION 44</span>

<span class="question-text">
What challenges did you face during your project?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Choose a genuine technical or project challenge. Explain
the problem, the options you considered, the solution you
implemented and what you learned from the experience.
</p>

</div>

</div>


<!-- Q45 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">PROJECT</span>

<span class="question-number">QUESTION 45</span>

<span class="question-text">
How did you test your project?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Explain the testing approach used in your project, such as
functional testing, validation of user inputs, database
testing, integration testing and testing important edge cases.
</p>

</div>

</div>


<!-- Q46 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 46</span>

<span class="question-text">
Tell me about yourself.
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Give a concise professional introduction covering your
education, technical skills, important projects,
achievements and career goals.
</p>

</div>

</div>


<!-- Q47 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 47</span>

<span class="question-text">
Why do you want to work at Cognizant?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Explain your interest in technology consulting, learning
opportunities, client-focused projects and how your skills
can contribute to Cognizant.
</p>

</div>

</div>


<!-- Q48 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 48</span>

<span class="question-text">
Why should we hire you?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Highlight your technical foundation, problem-solving ability,
communication skills, willingness to learn and examples that
show how you can contribute to the organization.
</p>

</div>

</div>


<!-- Q49 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 49</span>

<span class="question-text">
What are your strengths and weaknesses?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Mention strengths that are relevant to the role and support
them with examples. For a weakness, choose a genuine area
you are actively improving and explain what you are doing
about it.
</p>

</div>

</div>


<!-- Q50 -->

<div class="question-box">

<button class="question-button">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 50</span>

<span class="question-text">
Where do you see yourself in five years?
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>

<div class="answer">

<h4>Answer</h4>

<p>
Describe realistic professional growth goals, stronger
technical expertise, increased responsibility and the value
you want to create for your organization.
</p>

</div>

</div>

</div>


<!-- ================= PREPARATION ================= -->

<section class="preparation">

<i class="fa-solid fa-rocket"></i>

<h2>
Ready for Your Cognizant Interview?
</h2>

<p>
Practice these questions, understand the concepts,
improve your coding skills and prepare clear explanations
for your projects and technical decisions.
</p>

</section>


<!-- ================= BACK ================= -->

<div class="back">

<a href="cognizant.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Cognizant Company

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

/* QUESTION ANSWER TOGGLE */

const questionButtons =
document.querySelectorAll(".question-button");

questionButtons.forEach(function(button){

    button.addEventListener("click",function(){

        const answer =
        this.nextElementSibling;

        const isOpen =
        answer.style.display === "block";

        /* Close all answers */

        document.querySelectorAll(".answer").forEach(function(item){

            item.style.display="none";

        });

        document.querySelectorAll(".question-button").forEach(function(item){

            item.classList.remove("active");

        });

        /* Open clicked answer */

        if(!isOpen){

            answer.style.display="block";

            this.classList.add("active");

        }

    });

});


/* SCROLL TOP BUTTON */

let topBtn =
document.getElementById("topBtn");

window.addEventListener("scroll",function(){

    if(window.scrollY > 250){

        topBtn.style.display="block";

    }else{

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
