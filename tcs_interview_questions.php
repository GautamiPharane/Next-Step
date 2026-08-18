<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TCS Interview Questions | NEXT STEP</title>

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
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
    margin-right:15px;
    border:2px solid #2563eb;
}

.logo h2{
    color:#fff;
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
    background:#071a35;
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

.tcs-icon{
    width:65px;
    height:65px;
    object-fit:contain;
    background:white;
    padding:8px;
    border-radius:10px;
    margin-bottom:12px;
}

.interview-hero h1{
    font-size:38px;
    font-weight:700;
    color:#fff;
}

.interview-hero h1 span{
    color:#38bdf8;
}

.interview-hero p{
    margin-top:10px;
    color:#cbd5e1;
    font-size:16px;
    line-height:25px;
}

/* ================= PAGE TITLE ================= */

.page-title{
    text-align:center;
    padding:45px 20px 25px;
}

.page-title .icon{
    font-size:42px;
    color:#0070c9;
    margin-bottom:10px;
}

.page-title h2{
    color:#0f4c81;
    font-size:34px;
    margin-bottom:12px;
}

.page-title p{
    color:#64748b;
    font-size:16px;
    line-height:26px;
}

/* ================= SEARCH ================= */

.search-box{
    width:90%;
    max-width:900px;
    margin:10px auto 35px;
    position:relative;
}

.search-box i{
    position:absolute;
    left:18px;
    top:50%;
    transform:translateY(-50%);
    color:#0070c9;
    font-size:18px;
}

.search-box input{
    width:100%;
    padding:16px 20px 16px 50px;
    border:1px solid #dbeafe;
    border-radius:35px;
    outline:none;
    font-size:16px;
    background:#fff;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.search-box input:focus{
    border-color:#0070c9;
}

/* ================= QUESTIONS ================= */

.questions-container{
    width:90%;
    max-width:1050px;
    margin:0 auto 80px;
}

.question-box{
    background:#fff;
    margin-bottom:18px;
    border-radius:16px;
    border-left:5px solid #0070c9;
    box-shadow:0 7px 22px rgba(0,0,0,.09);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,.14);
}

/* CLICKABLE QUESTION */

.question{
    padding:23px 28px;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:15px;
}

.question:hover{
    background:#f8fbff;
}

.question-number{
    min-width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#0070c9;
    color:white;
    border-radius:50%;
    font-size:13px;
    font-weight:bold;
}

.category{
    min-width:125px;
    text-align:center;
    background:#e0f2fe;
    color:#0369a1;
    padding:7px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
}

.question-text{
    flex:1;
    color:#003b73;
    font-size:18px;
    font-weight:700;
    line-height:1.5;
}

.question-arrow{
    color:#0070c9;
    font-size:18px;
    transition:.3s;
}

.question-box.active .question-arrow{
    transform:rotate(180deg);
}

/* ANSWER */

.answer{
    display:none;
    padding:0 28px 25px 28px;
    border-top:1px solid #e5e7eb;
    background:#f8fbff;
}

.question-box.active .answer{
    display:block;
}

.answer-title{
    color:#0070c9;
    font-size:15px;
    font-weight:bold;
    margin:20px 0 8px;
}

.answer p{
    color:#475569;
    font-size:15px;
    line-height:1.8;
}

/* ================= PREPARATION ================= */

.preparation{
    width:90%;
    max-width:1050px;
    margin:0 auto 70px;
    background:linear-gradient(135deg,#003b73,#0070c9);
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
    font-size:30px;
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
    background:#0070c9;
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
    margin-bottom:10px;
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
    background:#0070c9;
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

    .question{
        align-items:flex-start;
        flex-wrap:wrap;
        padding:20px;
    }

    .question-text{
        width:calc(100% - 70px);
    }

    .category{
        order:4;
        margin-left:57px;
    }

    .question-arrow{
        margin-left:auto;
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
        font-size:27px;
    }

    .question{
        gap:10px;
    }

    .question-number{
        min-width:38px;
        height:38px;
    }

    .category{
        margin-left:48px;
        min-width:auto;
    }

    .question-text{
        font-size:16px;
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

<img src="image/tcs.jpg"
alt="TCS"
class="tcs-icon">

<h1>
TCS <span>Interview Questions</span>
</h1>

<p>
Prepare for TCS technical, coding, SQL, aptitude,
project and HR interviews.
</p>

</div>

</section>


<!-- ================= PAGE TITLE ================= -->

<section class="page-title">

<div class="icon">
<img src="image/TCS.jpg" width="50">

</div>

<h2>Top 50 TCS Interview Questions</h2>

<p>
Click on any question to view its answer.
</p>

</section>


<!-- ================= SEARCH ================= -->

<div class="search-box">

<i class="fa-solid fa-magnifying-glass"></i>

<input
type="text"
id="searchInput"
placeholder="Search TCS interview question...">

</div>


<!-- ================= QUESTIONS ================= -->

<div class="questions-container" id="questionContainer">


<!-- 01 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">01</span>

<span class="category">DSA</span>

<span class="question-text">
What is Binary Search and what is its time complexity?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Binary Search is an efficient searching algorithm used on
sorted data. It repeatedly divides the search range into
two halves. Its time complexity is O(log n), while its
space complexity is O(1) for the iterative approach.
</p>

</div>

</div>


<!-- 02 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">02</span>

<span class="category">DSA</span>

<span class="question-text">
What is the difference between an Array and a Linked List?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
An array stores elements in contiguous memory locations and
provides fast index-based access. A linked list stores
elements as nodes connected using links. Arrays are better
for random access, while linked lists can provide efficient
insertion and deletion at known positions.
</p>

</div>

</div>


<!-- 03 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">03</span>

<span class="category">DSA</span>

<span class="question-text">
What is a Stack?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A Stack is a linear data structure that follows the LIFO
principle, meaning Last In First Out. Common operations are
push, pop and peek. Stacks are used in recursion, function
calls, expression evaluation and undo operations.
</p>

</div>

</div>


<!-- 04 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">04</span>

<span class="category">DSA</span>

<span class="question-text">
What is a Queue?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A Queue is a linear data structure that follows FIFO,
which means First In First Out. Elements are inserted from
the rear and removed from the front. Queues are commonly
used in scheduling and breadth-first search.
</p>

</div>

</div>


<!-- 05 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">05</span>

<span class="category">DSA</span>

<span class="question-text">
Explain BFS and DFS.
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
BFS explores a graph level by level and normally uses a
queue. DFS explores as deeply as possible before backtracking
and commonly uses recursion or a stack. Both have O(V+E)
complexity for a graph represented with adjacency lists.
</p>

</div>

</div>


<!-- 06 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">06</span>

<span class="category">OOP</span>

<span class="question-text">
What are the four main principles of OOP?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
The four main principles are Encapsulation, Abstraction,
Inheritance and Polymorphism. These principles help developers
build reusable, maintainable and modular software.
</p>

</div>

</div>


<!-- 07 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">07</span>

<span class="category">OOP</span>

<span class="question-text">
What is Encapsulation?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Encapsulation means combining data and methods into a single
unit such as a class and controlling access to the internal
data. It improves security and maintainability.
</p>

</div>

</div>


<!-- 08 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">08</span>

<span class="category">OOP</span>

<span class="question-text">
What is Inheritance?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Inheritance allows one class to acquire properties and
behaviors of another class. It supports code reuse and
represents an IS-A relationship.
</p>

</div>

</div>


<!-- 09 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">09</span>

<span class="category">OOP</span>

<span class="question-text">
What is Polymorphism?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Polymorphism means one interface or method can have different
implementations. It can be achieved through method overloading
and method overriding depending on the programming language.
</p>

</div>

</div>


<!-- 10 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">10</span>

<span class="category">OOP</span>

<span class="question-text">
What is Abstraction?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Abstraction hides unnecessary implementation details and
exposes only the required functionality. Abstract classes
and interfaces are common ways of achieving abstraction.
</p>

</div>

</div>


<!-- 11 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">11</span>

<span class="category">SQL</span>

<span class="question-text">
What is a SQL JOIN?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A JOIN combines rows from two or more tables based on a
related column. Common types include INNER JOIN, LEFT JOIN,
RIGHT JOIN and FULL OUTER JOIN.
</p>

</div>

</div>


<!-- 12 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">12</span>

<span class="category">SQL</span>

<span class="question-text">
What is the difference between DELETE, DROP and TRUNCATE?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
DELETE removes selected rows and can use a WHERE condition.
TRUNCATE removes all rows while keeping the table structure.
DROP removes the table structure and its data.
</p>

</div>

</div>


<!-- 13 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">13</span>

<span class="category">SQL</span>

<span class="question-text">
What is Normalization?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Normalization is the process of organizing database tables
to reduce data redundancy and improve data integrity.
Common normal forms include 1NF, 2NF and 3NF.
</p>

</div>

</div>


<!-- 14 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">14</span>

<span class="category">SQL</span>

<span class="question-text">
What is a Primary Key?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A primary key uniquely identifies each record in a table.
It must contain unique values and cannot contain NULL values.
</p>

</div>

</div>


<!-- 15 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">15</span>

<span class="category">SQL</span>

<span class="question-text">
What is an Index in a database?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
An index is a database structure that improves the speed
of data retrieval. It can make SELECT queries faster but
may require additional storage and can increase write cost.
</p>

</div>

</div>


<!-- 16 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">16</span>

<span class="category">JAVA</span>

<span class="question-text">
What is JVM?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
JVM stands for Java Virtual Machine. It executes Java bytecode
and provides platform independence by allowing the same bytecode
to run on different operating systems with compatible JVMs.
</p>

</div>

</div>


<!-- 17 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">17</span>

<span class="category">JAVA</span>

<span class="question-text">
What is the difference between JDK, JRE and JVM?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
JVM executes Java bytecode. JRE provides the JVM and required
runtime libraries. JDK contains the JRE plus development tools
such as the Java compiler.
</p>

</div>

</div>


<!-- 18 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">18</span>

<span class="category">JAVA</span>

<span class="question-text">
What is Exception Handling?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Exception handling is a mechanism for handling runtime errors
without abruptly terminating the program. In Java it commonly
uses try, catch, finally and throw.
</p>

</div>

</div>


<!-- 19 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">19</span>

<span class="category">JAVA</span>

<span class="question-text">
What is Multithreading?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Multithreading allows multiple threads to execute concurrently
within a process. It can improve responsiveness and resource
utilization for suitable workloads.
</p>

</div>

</div>


<!-- 20 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">20</span>

<span class="category">JAVA</span>

<span class="question-text">
What is the difference between == and equals() in Java?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
For objects, == compares references, while equals() is intended
to compare object content when the class overrides it appropriately.
For primitive values, == compares the actual values.
</p>

</div>

</div>


<!-- 21 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">21</span>

<span class="category">WEB</span>

<span class="question-text">
What is HTML?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
HTML stands for HyperText Markup Language. It is used to
structure content on web pages using elements such as headings,
paragraphs, forms, links and images.
</p>

</div>

</div>


<!-- 22 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">22</span>

<span class="category">WEB</span>

<span class="question-text">
What is CSS?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
CSS stands for Cascading Style Sheets. It controls the visual
appearance and layout of HTML elements, including colors,
spacing, typography and responsive design.
</p>

</div>

</div>


<!-- 23 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">23</span>

<span class="category">WEB</span>

<span class="question-text">
What is JavaScript?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
JavaScript is a programming language widely used to add
interactivity and dynamic behavior to web applications.
</p>

</div>

</div>


<!-- 24 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">24</span>

<span class="category">WEB</span>

<span class="question-text">
What is Responsive Web Design?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Responsive web design allows a website to adapt to different
screen sizes and devices using flexible layouts, CSS media
queries and responsive components.
</p>

</div>

</div>


<!-- 25 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">25</span>

<span class="category">WEB</span>

<span class="question-text">
What is an API?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
API stands for Application Programming Interface. It defines
how different software components communicate and exchange
data or functionality.
</p>

</div>

</div>


<!-- 26 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">26</span>

<span class="category">CLOUD</span>

<span class="question-text">
What is Cloud Computing?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Cloud computing provides computing resources such as servers,
storage, databases and networking over the internet on demand.
</p>

</div>

</div>


<!-- 27 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">27</span>

<span class="category">CLOUD</span>

<span class="question-text">
What is SaaS, PaaS and IaaS?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
IaaS provides infrastructure such as virtual machines.
PaaS provides a platform for application development and
deployment. SaaS provides ready-to-use software over the internet.
</p>

</div>

</div>


<!-- 28 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">28</span>

<span class="category">CLOUD</span>

<span class="question-text">
What are the benefits of Cloud Computing?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Major benefits include scalability, flexibility, availability,
pay-as-you-go pricing and access to managed infrastructure
and services.
</p>

</div>

</div>


<!-- 29 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">29</span>

<span class="category">CLOUD</span>

<span class="question-text">
What is Virtualization?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Virtualization creates virtual versions of computing resources
such as servers or operating systems. It allows better resource
utilization and isolation.
</p>

</div>

</div>


<!-- 30 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">30</span>

<span class="category">CLOUD</span>

<span class="question-text">
What is Load Balancing?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Load balancing distributes incoming requests across multiple
servers. It helps improve availability, performance and
scalability.
</p>

</div>

</div>


<!-- 31 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">31</span>

<span class="category">OS</span>

<span class="question-text">
What is a Process and a Thread?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A process is an independent program in execution with its own
resources. A thread is a smaller execution unit within a process
and shares many resources with other threads of that process.
</p>

</div>

</div>


<!-- 32 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">32</span>

<span class="category">OS</span>

<span class="question-text">
What is Deadlock?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Deadlock occurs when processes wait indefinitely for resources
held by one another. The classic necessary conditions are
mutual exclusion, hold and wait, no preemption and circular wait.
</p>

</div>

</div>


<!-- 33 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">33</span>

<span class="category">OS</span>

<span class="question-text">
What is a Race Condition?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A race condition occurs when multiple threads or processes
access shared data concurrently and the final result depends
on the timing of execution.
</p>

</div>

</div>


<!-- 34 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">34</span>

<span class="category">OS</span>

<span class="question-text">
What is Virtual Memory?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Virtual memory allows an operating system to use secondary
storage as an extension of RAM. It enables programs to use
more address space than the available physical memory.
</p>

</div>

</div>


<!-- 35 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">35</span>

<span class="category">NETWORKING</span>

<span class="question-text">
What is the difference between HTTP and HTTPS?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
HTTP transfers data without TLS encryption. HTTPS uses TLS
to encrypt communication between the client and server and
also provides server authentication.
</p>

</div>

</div>


<!-- 36 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">36</span>

<span class="category">NETWORKING</span>

<span class="question-text">
What is DNS?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
DNS stands for Domain Name System. It translates human-readable
domain names into IP addresses so clients can locate servers.
</p>

</div>

</div>


<!-- 37 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">37</span>

<span class="category">NETWORKING</span>

<span class="question-text">
What is an IP Address?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
An IP address identifies a device or network interface on an
IP network. IPv4 uses 32-bit addresses, while IPv6 uses
128-bit addresses.
</p>

</div>

</div>


<!-- 38 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">38</span>

<span class="category">SECURITY</span>

<span class="question-text">
What is SQL Injection?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
SQL Injection is a security vulnerability where untrusted input
can alter a database query. Prepared statements, parameterized
queries and proper input handling are important defenses.
</p>

</div>

</div>


<!-- 39 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">39</span>

<span class="category">SECURITY</span>

<span class="question-text">
What is Cross-Site Scripting?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Cross-Site Scripting, or XSS, occurs when malicious script is
injected into content that is delivered to other users. Output
encoding, input validation and suitable security policies help
reduce the risk.
</p>

</div>

</div>


<!-- 40 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">40</span>

<span class="category">TESTING</span>

<span class="question-text">
What is Unit Testing?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Unit testing tests small individual units of software,
such as functions or methods, in isolation. It helps detect
bugs early and makes refactoring safer.
</p>

</div>

</div>


<!-- 41 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">41</span>

<span class="category">TESTING</span>

<span class="question-text">
What is Regression Testing?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Regression testing verifies that existing functionality still
works after changes, bug fixes or new feature development.
</p>

</div>

</div>


<!-- 42 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">42</span>

<span class="category">PROJECT</span>

<span class="question-text">
Explain your final-year project.
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Explain the project objective, problem statement, technologies
used, database, your individual role, important features,
challenges faced and the final result. Keep the explanation
structured and concise.
</p>

</div>

</div>


<!-- 43 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">43</span>

<span class="category">PROJECT</span>

<span class="question-text">
What was the biggest challenge in your project?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Choose a genuine technical challenge and explain the situation,
your analysis, the solution you implemented and the result.
This demonstrates problem-solving ability.
</p>

</div>

</div>


<!-- 44 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">44</span>

<span class="category">AGILE</span>

<span class="question-text">
What is Agile methodology?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Agile is an iterative software development approach focused
on frequent delivery, customer feedback and adapting to
changing requirements. Scrum is a commonly used Agile framework.
</p>

</div>

</div>


<!-- 45 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">45</span>

<span class="category">GIT</span>

<span class="question-text">
What is Git?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Git is a distributed version control system used to track
source-code changes. It supports commits, branches, merging
and collaboration.
</p>

</div>

</div>


<!-- 46 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">46</span>

<span class="category">HR</span>

<span class="question-text">
Tell me about yourself.
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Give a short professional introduction covering your education,
technical skills, projects, achievements and career interests.
Keep the answer relevant to the role.
</p>

</div>

</div>


<!-- 47 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">47</span>

<span class="category">HR</span>

<span class="question-text">
Why do you want to join TCS?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
A strong answer can mention your interest in technology,
large-scale projects, continuous learning, professional growth
and the opportunity to work with diverse teams. Connect these
points to your own career goals.
</p>

</div>

</div>


<!-- 48 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">48</span>

<span class="category">HR</span>

<span class="question-text">
Why should we hire you?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Highlight your relevant technical skills, problem-solving
ability, communication, willingness to learn and project
experience. Support your claims with specific examples.
</p>

</div>

</div>


<!-- 49 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">49</span>

<span class="category">HR</span>

<span class="question-text">
What are your strengths and weaknesses?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Mention strengths that are relevant to the job and provide
examples. For a weakness, choose something genuine that you
are actively improving and explain what you are doing about it.
</p>

</div>

</div>


<!-- 50 -->

<div class="question-box">

<div class="question" onclick="toggleAnswer(this)">

<span class="question-number">50</span>

<span class="category">HR</span>

<span class="question-text">
Where do you see yourself in five years?
</span>

<span class="question-arrow">
<i class="fa-solid fa-chevron-down"></i>
</span>

</div>

<div class="answer">

<div class="answer-title">Answer</div>

<p>
Explain that you want to grow into a skilled technology
professional, take greater responsibility, contribute to
important projects and continuously improve your technical
and professional skills.
</p>

</div>

</div>


</div>


<!-- ================= PREPARATION ================= -->

<section class="preparation">

<i class="fa-solid fa-rocket"></i>

<h2>Ready for Your TCS Interview?</h2>

<p>
Practice these questions, understand the concepts,
prepare your projects and develop clear technical
and HR answers before the interview.
</p>

</section>


<!-- ================= BACK ================= -->

<div class="back">

<a href="tcs.php">

<i class="fa-solid fa-arrow-left"></i>

Back to TCS Company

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

/* ================= QUESTION ANSWER ================= */

function toggleAnswer(element){

    let box = element.parentElement;

    box.classList.toggle("active");

}


/* ================= SEARCH ================= */

document.getElementById("searchInput").addEventListener("keyup",function(){

    let searchValue =
    this.value.toLowerCase();

    let questions =
    document.querySelectorAll(".question-box");

    questions.forEach(function(box){

        let text =
        box.innerText.toLowerCase();

        if(text.includes(searchValue)){

            box.style.display="block";

        }
        else{

            box.style.display="none";

        }

    });

});


/* ================= TOP BUTTON ================= */

let topBtn =
document.getElementById("topBtn");

window.onscroll=function(){

    if(document.documentElement.scrollTop > 250){

        topBtn.style.display="block";

    }
    else{

        topBtn.style.display="none";

    }

};


topBtn.onclick=function(){

    window.scrollTo({

        top:0,

        behavior:"smooth"

    });

};

</script>

</body>

</html>
```
