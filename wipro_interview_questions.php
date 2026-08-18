<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wipro Interview Questions | NEXT STEP</title>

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
    color:#60a5fa;
}

/* ================= HERO ================= */

.interview-hero{
    width:100%;
    min-height:230px;
    background:#0b1220;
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

.wipro-icon{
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
    color:white;
}

.interview-hero h1 span{
    color:#60a5fa;
}

.interview-hero p{
    margin-top:10px;
    color:#cbd5e1;
    font-size:16px;
    line-height:25px;
}

/* ================= PAGE TITLE ================= */

.page-title{
    width:90%;
    max-width:1050px;
    margin:55px auto 30px;
    text-align:center;
}

.page-title .icon{
    width:60px;
    height:60px;
    margin:0 auto 15px;
    background:#0078d4;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
}

.page-title h2{
    color:#003b73;
    font-size:36px;
    margin-bottom:12px;
}

.page-title p{
    color:#64748b;
    font-size:16px;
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
    border-left:5px solid #0078d4;
    box-shadow:0 7px 22px rgba(0,0,0,.09);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,.14);
}

/* ================= QUESTION BUTTON ================= */

.question-button{
    width:100%;
    border:none;
    background:white;
    padding:24px 28px;
    cursor:pointer;
    text-align:left;
}

.question-header{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:12px;
    flex-wrap:wrap;
}

.category-badge{
    background:#e0f2fe;
    color:#0078d4;
    padding:5px 13px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.question-number{
    background:#0078d4;
    color:white;
    padding:5px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:bold;
}

.question-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
}

.question-title h3{
    color:#003b73;
    font-size:19px;
    line-height:1.5;
}

.question-title i{
    color:#0078d4;
    font-size:18px;
    transition:.3s;
}

.question-box.active .question-title i{
    transform:rotate(180deg);
}

/* ================= ANSWER ================= */

.answer{
    display:none;
    padding:0 28px 25px;
}

.question-box.active .answer{
    display:block;
}

.answer-inner{
    background:#f0f7ff;
    border-radius:12px;
    padding:20px 22px;
    border-left:4px solid #0078d4;
}

.answer-label{
    color:#003b73;
    font-size:16px;
    font-weight:700;
    margin-bottom:8px;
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
    background:linear-gradient(135deg,#003b73,#0078d4);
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
    background:#0078d4;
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
    background:#0078d4;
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

    .page-title h2{
        font-size:30px;
    }

    .question-button{
        padding:20px;
    }

    .answer{
        padding:0 20px 20px;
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
        padding:30px 15px;
    }

    .interview-hero h1{
        font-size:27px;
    }

    .interview-hero p{
        font-size:14px;
    }

    .question-title h3{
        font-size:17px;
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

<img src="image/Wipro company logo.webp"
alt="Wipro"
class="wipro-icon">

<h1>
Wipro <span>Interview Questions</span>
</h1>

<p>
Prepare for Wipro technical, coding, SQL,
problem-solving and HR interviews.
</p>

</div>

</section>


<!-- ================= PAGE TITLE ================= -->

<section class="page-title" id="questions">



<img src="image/Wipro.jpg" width="70">

</div>

<h2>
Top 50 Wipro Interview Questions
</h2>

<p>
Practice important technical, programming,
database, project and behavioral questions.
</p>

</section>


<!-- ================= QUESTIONS ================= -->

<div class="questions-container">


<!-- Q1 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 01</span>

</div>

<div class="question-title">

<h3>What is Binary Search and what is its time complexity?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Binary Search is an efficient searching algorithm that works
on a sorted array. It repeatedly divides the search range into
two halves. Its time complexity is O(log n).
</p>

</div>

</div>

</div>


<!-- Q2 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 02</span>

</div>

<div class="question-title">

<h3>What is the difference between an Array and a Linked List?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
An Array stores elements in contiguous memory locations and
provides fast index-based access. A Linked List stores elements
as nodes connected using links. Arrays are better for random
access, while linked lists are useful when frequent insertion
and deletion are required.
</p>

</div>

</div>

</div>


<!-- Q3 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 03</span>

</div>

<div class="question-title">

<h3>Explain BFS and DFS.</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
BFS stands for Breadth First Search and explores a graph
level by level using a queue. DFS stands for Depth First Search
and explores as deeply as possible using recursion or a stack.
Both have O(V + E) complexity for a graph.
</p>

</div>

</div>

</div>


<!-- Q4 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 04</span>

</div>

<div class="question-title">

<h3>What is a Binary Search Tree?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A Binary Search Tree is a binary tree where values smaller
than the node are stored on the left and larger values are
stored on the right. Searching, insertion and deletion can
take O(log n) on a balanced tree.
</p>

</div>

</div>

</div>


<!-- Q5 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">DSA</span>

<span class="question-number">QUESTION 05</span>

</div>

<div class="question-title">

<h3>What is Dynamic Programming?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Dynamic Programming solves complex problems by breaking them
into overlapping subproblems and storing previously calculated
results. Common approaches are memoization and tabulation.
</p>

</div>

</div>

</div>


<!-- Q6 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 06</span>

</div>

<div class="question-title">

<h3>What are the four main principles of OOP?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
The four main principles are Encapsulation, Inheritance,
Polymorphism and Abstraction. These principles help create
reusable, maintainable and flexible software.
</p>

</div>

</div>

</div>


<!-- Q7 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 07</span>

</div>

<div class="question-title">

<h3>What is Encapsulation?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Encapsulation is the process of combining data and methods
inside a class and controlling access to that data. It helps
protect data and improves maintainability.
</p>

</div>

</div>

</div>


<!-- Q8 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 08</span>

</div>

<div class="question-title">

<h3>What is Inheritance?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Inheritance allows a child class to acquire properties and
methods of a parent class. It promotes code reuse and supports
hierarchical relationships.
</p>

</div>

</div>

</div>


<!-- Q9 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 09</span>

</div>

<div class="question-title">

<h3>What is Polymorphism?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Polymorphism means one interface can have multiple forms.
It allows the same method or operation to behave differently
depending on the object or context.
</p>

</div>

</div>

</div>


<!-- Q10 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OOP</span>

<span class="question-number">QUESTION 10</span>

</div>

<div class="question-title">

<h3>What is Abstraction?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Abstraction hides unnecessary implementation details and
shows only the essential features of an object. It reduces
complexity and improves code design.
</p>

</div>

</div>

</div>


<!-- Q11 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 11</span>

</div>

<div class="question-title">

<h3>What are SQL JOINs?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
SQL JOINs combine rows from two or more tables using related
columns. Common types include INNER JOIN, LEFT JOIN,
RIGHT JOIN and FULL JOIN.
</p>

</div>

</div>

</div>


<!-- Q12 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 12</span>

</div>

<div class="question-title">

<h3>What are ACID properties?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
ACID stands for Atomicity, Consistency, Isolation and Durability.
These properties ensure reliable and consistent database
transactions.
</p>

</div>

</div>

</div>


<!-- Q13 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 13</span>

</div>

<div class="question-title">

<h3>What is Database Indexing?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
An index is a database structure that helps the database find
records faster. Indexes can improve SELECT query performance,
although they may increase storage and write overhead.
</p>

</div>

</div>

</div>


<!-- Q14 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 14</span>

</div>

<div class="question-title">

<h3>What is Normalization?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Normalization organizes database tables to reduce data
redundancy and improve data integrity. Common normal forms
include 1NF, 2NF and 3NF.
</p>

</div>

</div>

</div>


<!-- Q15 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SQL</span>

<span class="question-number">QUESTION 15</span>

</div>

<div class="question-title">

<h3>What is the difference between DELETE, DROP and TRUNCATE?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
DELETE removes selected rows and can use a WHERE condition.
TRUNCATE removes all rows from a table. DROP removes the
table itself along with its structure.
</p>

</div>

</div>

</div>


<!-- Q16 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">JAVA</span>

<span class="question-number">QUESTION 16</span>

</div>

<div class="question-title">

<h3>What is the difference between JDK, JRE and JVM?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
JVM executes Java bytecode. JRE provides the JVM and required
libraries to run Java applications. JDK contains the JRE plus
development tools such as the Java compiler.
</p>

</div>

</div>

</div>


<!-- Q17 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">JAVA</span>

<span class="question-number">QUESTION 17</span>

</div>

<div class="question-title">

<h3>What is Exception Handling?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Exception handling manages runtime errors without abruptly
terminating the application. In Java, try, catch, finally,
throw and throws are commonly used.
</p>

</div>

</div>

</div>


<!-- Q18 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 18</span>

</div>

<div class="question-title">

<h3>What is Recursion?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Recursion is a technique where a function calls itself to solve
a smaller version of the same problem. A base condition is
required to stop the recursive calls.
</p>

</div>

</div>

</div>


<!-- Q19 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 19</span>

</div>

<div class="question-title">

<h3>What is the difference between compiler and interpreter?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A compiler translates source code into another form before
execution, while an interpreter executes code through an
interpreter environment. The exact behavior depends on the
programming language and runtime.
</p>

</div>

</div>

</div>


<!-- Q20 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROGRAMMING</span>

<span class="question-number">QUESTION 20</span>

</div>

<div class="question-title">

<h3>What is a HashMap?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A HashMap stores data as key-value pairs and uses hashing
to provide efficient average-case lookup, insertion and
deletion.
</p>

</div>

</div>

</div>


<!-- Q21 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 21</span>

</div>

<div class="question-title">

<h3>What is a Process and Thread?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A process is an independent program execution environment,
while a thread is a smaller execution unit within a process.
Threads in the same process can share resources.
</p>

</div>

</div>

</div>


<!-- Q22 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 22</span>

</div>

<div class="question-title">

<h3>What is Deadlock?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Deadlock occurs when processes or threads wait indefinitely
for resources held by each other. Mutual exclusion, hold and
wait, no preemption and circular wait are the four necessary
conditions.
</p>

</div>

</div>

</div>


<!-- Q23 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 23</span>

</div>

<div class="question-title">

<h3>What is Multithreading?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Multithreading allows multiple threads to execute within
a process. It can improve responsiveness and resource
utilization when tasks can run concurrently.
</p>

</div>

</div>

</div>


<!-- Q24 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 24</span>

</div>

<div class="question-title">

<h3>What is a Race Condition?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A race condition occurs when multiple threads access shared
data concurrently and the final result depends on execution
timing. Synchronization mechanisms can help prevent it.
</p>

</div>

</div>

</div>


<!-- Q25 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">QUESTION 25</span>

</div>

<div class="question-title">

<h3>What is Virtual Memory?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Virtual memory allows an operating system to use disk space
as an extension of physical memory. It enables programs to
use more logical memory than the available RAM.
</p>

</div>

</div>

</div>


<!-- Q26 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 26</span>

</div>

<div class="question-title">

<h3>What is REST API?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
REST is an architectural style for designing network APIs.
REST APIs commonly use HTTP methods such as GET, POST, PUT
and DELETE to work with resources.
</p>

</div>

</div>

</div>


<!-- Q27 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 27</span>

</div>

<div class="question-title">

<h3>What is HTTP?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
HTTP is the protocol used for communication between web
clients and servers. It defines requests, responses, methods
and status codes.
</p>

</div>

</div>

</div>


<!-- Q28 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 28</span>

</div>

<div class="question-title">

<h3>What is the difference between GET and POST?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
GET is commonly used to retrieve resources and its parameters
may appear in the URL. POST is commonly used to submit data
to a server and sends the data in the request body.
</p>

</div>

</div>

</div>


<!-- Q29 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 29</span>

</div>

<div class="question-title">

<h3>What is JSON?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
JSON stands for JavaScript Object Notation. It is a lightweight
text format commonly used to exchange structured data between
applications and APIs.
</p>

</div>

</div>

</div>


<!-- Q30 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">WEB</span>

<span class="question-number">QUESTION 30</span>

</div>

<div class="question-title">

<h3>What is AJAX?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
AJAX is a technique that allows web pages to communicate
with a server asynchronously and update part of a page
without a full page reload.
</p>

</div>

</div>

</div>


<!-- Q31 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">QUESTION 31</span>

</div>

<div class="question-title">

<h3>What is Git?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Git is a distributed version control system used to track
code changes, create branches, collaborate with developers
and manage project history.
</p>

</div>

</div>

</div>


<!-- Q32 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">QUESTION 32</span>

</div>

<div class="question-title">

<h3>What is CI/CD?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
CI means Continuous Integration, where code changes are
frequently integrated and tested. CD automates delivery or
deployment of software through a repeatable pipeline.
</p>

</div>

</div>

</div>


<!-- Q33 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">QUESTION 33</span>

</div>

<div class="question-title">

<h3>Explain Agile methodology.</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Agile is an iterative software development approach that
delivers work in small increments. Teams continuously
collaborate, test, receive feedback and improve the product.
</p>

</div>

</div>

</div>


<!-- Q34 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">TESTING</span>

<span class="question-number">QUESTION 34</span>

</div>

<div class="question-title">

<h3>What is Unit Testing?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Unit testing tests individual functions, methods or components
in isolation. It helps identify defects early and makes code
safer to change.
</p>

</div>

</div>

</div>


<!-- Q35 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">TESTING</span>

<span class="question-number">QUESTION 35</span>

</div>

<div class="question-title">

<h3>What is Regression Testing?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Regression testing verifies that recent code changes have
not broken existing functionality. It is commonly performed
after fixes, enhancements or major changes.
</p>

</div>

</div>

</div>


<!-- Q36 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SECURITY</span>

<span class="question-number">QUESTION 36</span>

</div>

<div class="question-title">

<h3>What is SQL Injection?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
SQL Injection is a security vulnerability where attacker-
controlled input changes the intended SQL query. Parameterized
queries and prepared statements are common protections.
</p>

</div>

</div>

</div>


<!-- Q37 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">SECURITY</span>

<span class="question-number">QUESTION 37</span>

</div>

<div class="question-title">

<h3>What is Cross-Site Scripting?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Cross-Site Scripting, or XSS, occurs when untrusted content
is executed as script in a user's browser. Output encoding,
input validation and appropriate security policies help
reduce the risk.
</p>

</div>

</div>

</div>


<!-- Q38 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">CLOUD</span>

<span class="question-number">QUESTION 38</span>

</div>

<div class="question-title">

<h3>What is Cloud Computing?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Cloud computing provides computing resources such as servers,
storage, databases and networking over the internet. It
supports flexible scaling and pay-as-you-use models.
</p>

</div>

</div>

</div>


<!-- Q39 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">CLOUD</span>

<span class="question-number">QUESTION 39</span>

</div>

<div class="question-title">

<h3>What is a Virtual Machine?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A virtual machine is a software-based computer that runs
an operating system and applications inside an isolated
virtual environment on physical hardware.
</p>

</div>

</div>

</div>


<!-- Q40 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">CLOUD</span>

<span class="question-number">QUESTION 40</span>

</div>

<div class="question-title">

<h3>What is Serverless Computing?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Serverless computing allows developers to run application
logic without managing the underlying servers. The cloud
provider handles infrastructure and scaling.
</p>

</div>

</div>

</div>


<!-- Q41 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROJECT</span>

<span class="question-number">QUESTION 41</span>

</div>

<div class="question-title">

<h3>Explain your final-year project.</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Explain the project's objective, technologies used, your
individual contribution, database or architecture, major
features, challenges and final outcome. Keep the explanation
structured and relevant to the role.
</p>

</div>

</div>

</div>


<!-- Q42 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROJECT</span>

<span class="question-number">QUESTION 42</span>

</div>

<div class="question-title">

<h3>What challenges did you face during your project?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Describe one genuine technical challenge, explain how you
investigated the cause, the solution you implemented and
what you learned from the experience.
</p>

</div>

</div>

</div>


<!-- Q43 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-number">QUESTION 43</span>

</div>

<div class="question-title">

<h3>How would you debug a production issue?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
First understand the impact and reproduce the issue if possible.
Then inspect logs, metrics and recent changes, identify the
root cause, apply a safe fix and verify the result through
testing and monitoring.
</p>

</div>

</div>

</div>


<!-- Q44 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-number">QUESTION 44</span>

</div>

<div class="question-title">

<h3>How do you approach a difficult programming problem?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Understand the requirements, identify constraints, create a
simple solution first, analyze complexity, improve the
algorithm if necessary, test edge cases and explain the
trade-offs clearly.
</p>

</div>

</div>

</div>


<!-- Q45 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">PROBLEM SOLVING</span>

<span class="question-number">QUESTION 45</span>

</div>

<div class="question-title">

<h3>How do you optimize slow code?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
First measure the bottleneck using profiling or monitoring.
Then optimize algorithms, database queries, memory usage or
I/O where needed and verify that the optimization actually
improves performance.
</p>

</div>

</div>

</div>


<!-- Q46 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 46</span>

</div>

<div class="question-title">

<h3>Tell me about yourself.</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Give a short professional introduction covering your
education, important technical skills, projects, achievements
and career goals. Keep it relevant to the position.
</p>

</div>

</div>

</div>


<!-- Q47 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 47</span>

</div>

<div class="question-title">

<h3>Why do you want to work at Wipro?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
A good answer should connect your skills and career goals
with the role, Wipro's technology work, learning opportunities,
professional growth and the contribution you want to make.
</p>

</div>

</div>

</div>


<!-- Q48 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 48</span>

</div>

<div class="question-title">

<h3>Why should we hire you?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Highlight your relevant technical skills, problem-solving
ability, willingness to learn, teamwork and project experience.
Support your points with specific examples rather than only
listing qualities.
</p>

</div>

</div>

</div>


<!-- Q49 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 49</span>

</div>

<div class="question-title">

<h3>What are your strengths and weaknesses?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Choose genuine strengths that are relevant to the job and
give examples. For a weakness, mention something manageable
and explain the concrete steps you are taking to improve it.
</p>

</div>

</div>

</div>


<!-- Q50 -->

<div class="question-box">

<button class="question-button">

<div class="question-header">

<span class="category-badge">HR</span>

<span class="question-number">QUESTION 50</span>

</div>

<div class="question-title">

<h3>Where do you see yourself in five years?</h3>

<i class="fa-solid fa-chevron-down"></i>

</div>

</button>

<div class="answer">

<div class="answer-inner">

<div class="answer-label">Answer</div>

<p>
Describe a realistic goal focused on becoming technically
stronger, taking greater responsibility, contributing to
projects and growing into a role that matches your skills
and interests.
</p>

</div>

</div>

</div>


</div>


<!-- ================= PREPARATION ================= -->

<section class="preparation">

<i class="fa-solid fa-rocket"></i>

<h2>
Ready for Your Wipro Interview?
</h2>

<p>
Practice these questions, understand the concepts,
solve coding problems and prepare clear explanations
for your projects and technical decisions.
</p>

</section>


<!-- ================= BACK ================= -->

<div class="back">

<a href="wipro.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Wipro Company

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

/* QUESTION CLICK */

const questions =
document.querySelectorAll(".question-button");

questions.forEach(function(button){

    button.addEventListener("click",function(){

        const box =
        this.parentElement;

        box.classList.toggle("active");

    });

});


/* SCROLL TOP */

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