<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Microsoft Interview Questions | NEXT STEP</title>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"><style>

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
    color:white;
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
    min-height:220px;
    background:#0b1220;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:30px 20px;
}

.interview-hero-content{
    width:100%;
    max-width:900px;
}

.microsoft-icon{
    width:65px;
    height:65px;
    object-fit:contain;
    background:white;
    padding:8px;
    border-radius:10px;
    margin-bottom:12px;
}

.interview-hero h1{
    font-size:40px;
    color:white;
    font-weight:700;
}

.interview-hero h1 span{
    color:#60a5fa;
}

.interview-hero p{
    color:#cbd5e1;
    font-size:16px;
    margin-top:10px;
}

/* ================= PAGE TITLE ================= */

.page-title{
    width:90%;
    max-width:1050px;
    margin:45px auto 25px;
    text-align:center;
}

.page-title .icon{
    font-size:42px;
    color:#0078d4;
    margin-bottom:12px;
}

.page-title h2{
    font-size:36px;
    color:#003b73;
    margin-bottom:12px;
}

.page-title p{
    color:#64748b;
    font-size:16px;
    line-height:1.7;
}

/* ================= QUESTIONS ================= */

.questions-container{
    width:90%;
    max-width:1050px;
    margin:30px auto 70px;
}

/* QUESTION BOX */

.question-box{
    background:white;
    margin-bottom:18px;
    border-radius:15px;
    border-left:5px solid #0078d4;
    box-shadow:0 7px 22px rgba(0,0,0,.08);
    overflow:hidden;
    transition:.3s;
}

.question-box:hover{
    box-shadow:0 12px 30px rgba(0,0,0,.13);
}

/* CLICKABLE QUESTION */

.question{
    padding:23px 28px;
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
    flex:1;
}

.category-badge{
    background:#e0f2fe;
    color:#0078d4;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
    white-space:nowrap;
}

.question-number{
    background:#0078d4;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:bold;
    white-space:nowrap;
}

.question h3{
    color:#003b73;
    font-size:18px;
    line-height:1.5;
    font-weight:700;
}

.question-icon{
    color:#0078d4;
    font-size:18px;
    transition:.3s;
}

.question.active .question-icon{
    transform:rotate(180deg);
}

/* ================= ANSWER ================= */

.answer{
    display:none;
    background:#f8fbff;
    border-top:1px solid #e2e8f0;
    padding:25px 30px 28px;
}

.answer.show{
    display:block;
    animation:answerOpen .3s ease;
}

@keyframes answerOpen{

    from{
        opacity:0;
        transform:translateY(-8px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

.answer-title{
    color:#0078d4;
    font-size:17px;
    font-weight:700;
    margin-bottom:10px;
}

.answer p{
    color:#475569;
    font-size:15px;
    line-height:1.8;
    margin-bottom:12px;
}

.answer ul{
    padding-left:22px;
    color:#475569;
}

.answer li{
    margin-bottom:8px;
    line-height:1.6;
}

/* ================= PREPARATION ================= */

.preparation{
    width:90%;
    max-width:1050px;
    margin:0 auto 60px;
    background:linear-gradient(135deg,#003b73,#0078d4);
    color:white;
    padding:45px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 12px 30px rgba(0,0,0,.18);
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
    line-height:1.8;
    color:#e0f2fe;
}

/* ================= BACK ================= */

.back{
    text-align:center;
    margin:40px 0 75px;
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
        gap:5px;
    }

    nav ul li{
        margin:5px 7px;
    }

    .interview-hero h1{
        font-size:32px;
    }

    .page-title h2{
        font-size:28px;
    }

    .question{
        align-items:flex-start;
    }

    .question-left{
        flex-wrap:wrap;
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
        min-height:200px;
    }

    .interview-hero h1{
        font-size:27px;
    }

    .interview-hero p{
        font-size:14px;
    }

    .question{
        padding:20px;
    }

    .question-left{
        display:block;
    }

    .category-badge,
    .question-number{
        display:inline-block;
        margin-bottom:8px;
    }

    .question h3{
        font-size:16px;
    }

    .answer{
        padding:22px;
    }

    .preparation{
        padding:30px 20px;
    }

}

</style></head><body>
<!-- ================= HEADER ================= --><header>
<div class="logo">
<img src="image/logo.jpeg" alt="NEXT STEP Logo">
<div><h2>NEXT STEP</h2
><p>Your Journey to a Successful Career</p></div>
</div>
<nav><ul>
<li><a href="home.php">Home</a></li>
<li><a href="career.php">Career</a></li>
<li><a href="company.php">Company</a></li>
<li><a href="resume-builder.php">Resume Builder</a></li>
<li><a href="interview.php">Interview Practice</a></li><li>
<a href="feedback.php">Feedback</a></li>
<li><a href="logout.php">Logout</a></li></ul></nav></header>
<!-- ================= HERO ================= -->
<section class="interview-hero"><div class="interview-hero-content">
<img src="image/Microsoft.png"
alt="Microsoft"
class="microsoft-icon">

<h1>
Microsoft <span>Interview Questions</span>
</h1>
<p>
Prepare for Microsoft technical, coding and HR interviews.
</p></div></section>

<!-- ================= PAGE TITLE ================= -->
<section class="page-title"><div class="icon">
<img src="icon/windows.png" width="50">
</div>
<h2>Top 50 Microsoft Interview Questions</h2><p>
Click on any question to view the answer.
</p></section>
<!-- ================= QUESTIONS ================= -->
<div class="questions-container"><!-- 01 --><div class="question-box"><div class="question" onclick="toggleAnswer(1)"><div class="question-left"><span class="category-badge">DSA</span>

<span class="question-number">Q01</span>

<h3>What is Binary Search and what is its time complexity?</h3></div><i id="icon1" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer1" class="answer"><div class="answer-title">Answer</div><p>
Binary Search is an efficient searching algorithm that works
on a sorted array. It repeatedly divides the search space into
two halves.
</p><ul>
<li>Best/Average/Worst Time Complexity: O(log n)</li>
<li>Space Complexity: O(1) for iterative implementation</li>
<li>The array must be sorted.</li>
</ul></div></div><!-- 02 --><div class="question-box"><div class="question" onclick="toggleAnswer(2)"><div class="question-left"><span class="category-badge">DSA</span>

<span class="question-number">Q02</span>

<h3>What is the difference between an Array and a Linked List?</h3></div><i id="icon2" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer2" class="answer"><div class="answer-title">Answer</div><p>
An Array stores elements in contiguous memory locations,
while a Linked List stores elements as connected nodes.
</p><ul>
<li>Array provides fast random access.</li>
<li>Linked List allows efficient insertion and deletion when the node position is known.</li>
<li>Array usually requires contiguous memory.</li>
<li>Linked List uses additional memory for pointers.</li>
</ul></div></div><!-- 03 --><div class="question-box"><div class="question" onclick="toggleAnswer(3)"><div class="question-left"><span class="category-badge">DSA</span>

<span class="question-number">Q03</span>

<h3>Explain BFS and DFS.</h3></div><i id="icon3" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer3" class="answer"><div class="answer-title">Answer</div><p>
BFS stands for Breadth First Search and DFS stands for
Depth First Search. Both are graph traversal algorithms.
</p><ul>
<li>BFS generally uses a Queue.</li>
<li>DFS generally uses a Stack or Recursion.</li>
<li>BFS is useful for shortest paths in unweighted graphs.</li>
<li>DFS is useful for traversal, cycle detection and backtracking.</li>
</ul></div></div><!-- 04 --><div class="question-box"><div class="question" onclick="toggleAnswer(4)"><div class="question-left"><span class="category-badge">DSA</span>

<span class="question-number">Q04</span>

<h3>What is a Binary Search Tree?</h3></div><i id="icon4" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer4" class="answer"><div class="answer-title">Answer</div><p>
A Binary Search Tree is a binary tree where values smaller
than a node are generally placed on the left and larger values
are placed on the right.
</p><p>
Searching, insertion and deletion can have O(log n) average
time complexity in a balanced BST, while the worst case can
be O(n).
</p></div></div><!-- 05 --><div class="question-box"><div class="question" onclick="toggleAnswer(5)"><div class="question-left"><span class="category-badge">DSA</span>

<span class="question-number">Q05</span>

<h3>What is Dynamic Programming?</h3></div><i id="icon5" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer5" class="answer"><div class="answer-title">Answer</div><p>
Dynamic Programming is a problem-solving technique used when
a problem contains overlapping subproblems and optimal
substructure.
</p><ul>
<li>Memoization uses a top-down approach.</li>
<li>Tabulation uses a bottom-up approach.</li>
<li>It can reduce repeated calculations and improve performance.</li>
</ul></div></div><!-- 06 --><div class="question-box"><div class="question" onclick="toggleAnswer(6)"><div class="question-left"><span class="category-badge">OOP</span>

<span class="question-number">Q06</span>

<h3>Explain the four main principles of OOP.</h3></div><i id="icon6" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer6" class="answer"><div class="answer-title">Answer</div><p>
The four main principles of Object-Oriented Programming are:
</p><ul>
<li><b>Encapsulation:</b> Bundling data and methods together.</li>
<li><b>Inheritance:</b> Reusing properties and methods from another class.</li>
<li><b>Polymorphism:</b> One interface with different implementations.</li>
<li><b>Abstraction:</b> Hiding unnecessary implementation details.</li>
</ul></div></div><!-- 07 --><div class="question-box"><div class="question" onclick="toggleAnswer(7)"><div class="question-left"><span class="category-badge">OOP</span>

<span class="question-number">Q07</span>

<h3>What is the difference between an Abstract Class and an Interface?</h3></div><i id="icon7" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer7" class="answer"><div class="answer-title">Answer</div><p>
An abstract class can contain both implemented and abstract
members, while an interface primarily defines a contract that
implementing classes must follow.
</p><p>
The exact capabilities vary by programming language. In modern
C#, interfaces can also contain certain default implementations.
</p></div></div><!-- 08 --><div class="question-box"><div class="question" onclick="toggleAnswer(8)"><div class="question-left"><span class="category-badge">OOP</span>

<span class="question-number">Q08</span>

<h3>What is Polymorphism?</h3></div><i id="icon8" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer8" class="answer"><div class="answer-title">Answer</div><p>
Polymorphism means the same interface or method call can
produce different behavior depending on the object or context.
</p><ul>
<li>Compile-time polymorphism can be achieved using method overloading.</li>
<li>Runtime polymorphism can be achieved using method overriding.</li>
</ul></div></div><!-- 09 --><div class="question-box"><div class="question" onclick="toggleAnswer(9)"><div class="question-left"><span class="category-badge">OOP</span>

<span class="question-number">Q09</span>

<h3>What is Inheritance?</h3></div><i id="icon9" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer9" class="answer"><div class="answer-title">Answer</div><p>
Inheritance allows a class to reuse and extend the properties
and behavior of another class.
</p><p>
It promotes code reuse and helps model relationships between
classes.
</p></div></div><!-- 10 --><div class="question-box"><div class="question" onclick="toggleAnswer(10)"><div class="question-left"><span class="category-badge">OOP</span>

<span class="question-number">Q10</span>

<h3>What is Encapsulation?</h3></div><i id="icon10" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer10" class="answer"><div class="answer-title">Answer</div><p>
Encapsulation means combining data and related methods inside
a class and controlling access to the internal state.
</p><p>
Access modifiers such as private, protected and public help
control how members are accessed.
</p></div></div><!-- 11 --><div class="question-box"><div class="question" onclick="toggleAnswer(11)"><div class="question-left"><span class="category-badge">SQL</span>

<span class="question-number">Q11</span>

<h3>What are SQL JOINs?</h3></div><i id="icon11" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer11" class="answer"><div class="answer-title">Answer</div><p>
SQL JOINs combine rows from two or more tables using a related
column.
</p><ul>
<li>INNER JOIN returns matching records.</li>
<li>LEFT JOIN returns all records from the left table and matching records from the right.</li>
<li>RIGHT JOIN returns all records from the right table and matching records from the left.</li>
<li>FULL JOIN returns matching and non-matching records from both tables where supported.</li>
</ul></div></div><!-- 12 --><div class="question-box"><div class="question" onclick="toggleAnswer(12)"><div class="question-left"><span class="category-badge">SQL</span>

<span class="question-number">Q12</span>

<h3>What are ACID properties?</h3></div><i id="icon12" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer12" class="answer"><div class="answer-title">Answer</div><p>
ACID properties ensure reliable database transactions.
</p><ul>
<li><b>Atomicity:</b> A transaction is completed fully or not at all.</li>
<li><b>Consistency:</b> Data remains valid according to defined rules.</li>
<li><b>Isolation:</b> Concurrent transactions are controlled.</li>
<li><b>Durability:</b> Committed changes survive failures.</li>
</ul></div></div><!-- 13 --><div class="question-box"><div class="question" onclick="toggleAnswer(13)"><div class="question-left"><span class="category-badge">SQL</span>

<span class="question-number">Q13</span>

<h3>What is Database Indexing?</h3></div><i id="icon13" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer13" class="answer"><div class="answer-title">Answer</div><p>
An index is a database structure that helps the database find
rows faster without scanning the entire table.
</p><p>
Indexes can improve read performance, but they require storage
and can increase the cost of INSERT, UPDATE and DELETE operations.
</p></div></div><!-- 14 --><div class="question-box"><div class="question" onclick="toggleAnswer(14)"><div class="question-left"><span class="category-badge">SQL</span>

<span class="question-number">Q14</span>

<h3>What is Normalization?</h3></div><i id="icon14" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer14" class="answer"><div class="answer-title">Answer</div><p>
Normalization is the process of organizing database tables
to reduce unnecessary data duplication and improve data integrity.
</p><ul>
<li>1NF removes repeating groups.</li>
<li>2NF removes partial dependency.</li>
<li>3NF removes transitive dependency.</li>
</ul></div></div><!-- 15 --><div class="question-box"><div class="question" onclick="toggleAnswer(15)"><div class="question-left"><span class="category-badge">SQL</span>

<span class="question-number">Q15</span>

<h3>What is the difference between DELETE, DROP and TRUNCATE?</h3></div><i id="icon15" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer15" class="answer"><div class="answer-title">Answer</div><ul>
<li><b>DELETE:</b> Removes selected rows and can use a WHERE condition.</li>
<li><b>TRUNCATE:</b> Removes all rows from a table.</li>
<li><b>DROP:</b> Removes the table structure and its data.</li>
</ul><p>
Transaction behavior and identity-reset behavior can vary
depending on the database system.
</p></div></div><!-- 16 --><div class="question-box"><div class="question" onclick="toggleAnswer(16)"><div class="question-left"><span class="category-badge">MICROSOFT TECHNOLOGY</span>

<span class="question-number">Q16</span>

<h3>What is Microsoft .NET?</h3></div><i id="icon16" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer16" class="answer"><div class="answer-title">Answer</div><p>
.NET is Microsoft's development platform for building web,
desktop, cloud, mobile and other applications.
</p><p>
Modern .NET is cross-platform and supports languages such as
C#, F# and Visual Basic.
</p></div></div><!-- 17 --><div class="question-box"><div class="question" onclick="toggleAnswer(17)"><div class="question-left"><span class="category-badge">MICROSOFT TECHNOLOGY</span>

<span class="question-number">Q17</span>

<h3>What is C#?</h3></div><i id="icon17" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer17" class="answer"><div class="answer-title">Answer</div><p>
C# is a modern, strongly typed, object-oriented programming
language developed by Microsoft and widely used with .NET.
</p></div></div><!-- 18 --><div class="question-box"><div class="question" onclick="toggleAnswer(18)"><div class="question-left"><span class="category-badge">MICROSOFT TECHNOLOGY</span>

<span class="question-number">Q18</span>

<h3>What is ASP.NET Core?</h3></div><i id="icon18" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer18" class="answer"><div class="answer-title">Answer</div><p>
ASP.NET Core is a cross-platform framework for building
modern web applications, REST APIs and backend services.
</p><ul>
<li>Cross-platform</li>
<li>High performance</li>
<li>Built-in dependency injection</li>
<li>Middleware-based request pipeline</li>
</ul></div></div><!-- 19 --><div class="question-box"><div class="question" onclick="toggleAnswer(19)"><div class="question-left"><span class="category-badge">MICROSOFT TECHNOLOGY</span>

<span class="question-number">Q19</span>

<h3>What is Entity Framework?</h3></div><i id="icon19" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer19" class="answer"><div class="answer-title">Answer</div><p>
Entity Framework Core is an Object-Relational Mapper (ORM)
for .NET applications.
</p><p>
It allows developers to work with databases using .NET objects
instead of writing every SQL statement manually.
</p></div></div><!-- 20 --><div class="question-box"><div class="question" onclick="toggleAnswer(20)"><div class="question-left"><span class="category-badge">MICROSOFT TECHNOLOGY</span>

<span class="question-number">Q20</span>

<h3>What is LINQ?</h3></div><i id="icon20" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer20" class="answer"><div class="answer-title">Answer</div><p>
LINQ stands for Language Integrated Query. It allows developers
to query collections and data sources using a consistent syntax
inside .NET languages such as C#.
</p></div></div><!-- 21 --><div class="question-box"><div class="question" onclick="toggleAnswer(21)"><div class="question-left"><span class="category-badge">AZURE</span>

<span class="question-number">Q21</span>

<h3>What is Microsoft Azure?</h3></div><i id="icon21" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer21" class="answer"><div class="answer-title">Answer</div><p>
Microsoft Azure is Microsoft's cloud computing platform.
It provides services for computing, storage, databases,
networking, AI and application hosting.
</p></div></div><!-- 22 --><div class="question-box"><div class="question" onclick="toggleAnswer(22)"><div class="question-left"><span class="category-badge">AZURE</span>

<span class="question-number">Q22</span>

<h3>What is Azure App Service?</h3></div><i id="icon22" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer22" class="answer"><div class="answer-title">Answer</div><p>
Azure App Service is a managed platform for hosting web apps,
APIs and backend applications without managing the underlying
servers directly.
</p></div></div><!-- 23 --><div class="question-box"><div class="question" onclick="toggleAnswer(23)"><div class="question-left"><span class="category-badge">AZURE</span>

<span class="question-number">Q23</span>

<h3>What is Azure Virtual Machine?</h3></div><i id="icon23" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer23" class="answer"><div class="answer-title">Answer</div><p>
An Azure Virtual Machine provides a virtualized computer in the
cloud. It gives users control over the operating system,
software and configuration.
</p></div></div><!-- 24 --><div class="question-box"><div class="question" onclick="toggleAnswer(24)"><div class="question-left"><span class="category-badge">AZURE</span>

<span class="question-number">Q24</span>

<h3>What is Azure SQL Database?</h3></div><i id="icon24" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer24" class="answer"><div class="answer-title">Answer</div><p>
Azure SQL Database is a fully managed relational database
service based on Microsoft SQL Server technology.
</p></div></div><!-- 25 --><div class="question-box"><div class="question" onclick="toggleAnswer(25)"><div class="question-left"><span class="category-badge">AZURE</span>

<span class="question-number">Q25</span>

<h3>What is Azure Functions?</h3></div><i id="icon25" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer25" class="answer"><div class="answer-title">Answer</div><p>
Azure Functions is a serverless compute service that allows
developers to execute code in response to events without
managing application servers.
</p></div></div><!-- 26 --><div class="question-box"><div class="question" onclick="toggleAnswer(26)"><div class="question-left"><span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">Q26</span>

<h3>How would you design a scalable web application?</h3></div><i id="icon26" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer26" class="answer"><div class="answer-title">Answer</div><p>
A scalable web application can use stateless application
servers behind a load balancer, caching, database optimization,
horizontal scaling and asynchronous processing.
</p></div></div><!-- 27 --><div class="question-box"><div class="question" onclick="toggleAnswer(27)"><div class="question-left"><span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">Q27</span>

<h3>How would you design a URL Shortener?</h3></div><i id="icon27" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer27" class="answer"><div class="answer-title">Answer</div><p>
A URL shortener maps a short unique identifier to a long URL.
The system needs an API, database, unique ID generation,
redirection logic and caching for frequently accessed URLs.
</p></div></div><!-- 28 --><div class="question-box"><div class="question" onclick="toggleAnswer(28)"><div class="question-left"><span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">Q28</span>

<h3>What is Load Balancing?</h3></div><i id="icon28" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer28" class="answer"><div class="answer-title">Answer</div><p>
Load balancing distributes incoming network or application
traffic across multiple servers so that no single server
becomes overloaded.
</p></div></div><!-- 29 --><div class="question-box"><div class="question" onclick="toggleAnswer(29)"><div class="question-left"><span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">Q29</span>

<h3>What is Caching?</h3></div><i id="icon29" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer29" class="answer"><div class="answer-title">Answer</div><p>
Caching stores frequently accessed data in a faster storage
layer so future requests can be served more quickly.
</p><p>
It can reduce database load and improve application response time.
</p></div></div><!-- 30 --><div class="question-box"><div class="question" onclick="toggleAnswer(30)"><div class="question-left"><span class="category-badge">SYSTEM DESIGN</span>

<span class="question-number">Q30</span>

<h3>What is Microservices Architecture?</h3></div><i id="icon30" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer30" class="answer"><div class="answer-title">Answer</div><p>
Microservices architecture divides an application into small,
independently deployable services that communicate through
well-defined interfaces.
</p></div></div><!-- 31 --><div class="question-box"><div class="question" onclick="toggleAnswer(31)"><div class="question-left"><span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">Q31</span>

<h3>What is a Process and Thread?</h3></div><i id="icon31" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer31" class="answer"><div class="answer-title">Answer</div><p>
A process is an independent running program with its own
address space. A thread is a unit of execution within a process
and shares resources with other threads of that process.
</p></div></div><!-- 32 --><div class="question-box"><div class="question" onclick="toggleAnswer(32)"><div class="question-left"><span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">Q32</span>

<h3>What is Deadlock?</h3></div><i id="icon32" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer32" class="answer"><div class="answer-title">Answer</div><p>
Deadlock occurs when processes or threads wait indefinitely
for resources held by each other.
</p><ul>
<li>Mutual exclusion</li>
<li>Hold and wait</li>
<li>No preemption</li>
<li>Circular wait</li>
</ul></div></div><!-- 33 --><div class="question-box"><div class="question" onclick="toggleAnswer(33)"><div class="question-left"><span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">Q33</span>

<h3>What is Multithreading?</h3></div><i id="icon33" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer33" class="answer"><div class="answer-title">Answer</div><p>
Multithreading means executing multiple threads within a
process. It can improve responsiveness and allow concurrent
work when tasks are independent.
</p></div></div><!-- 34 --><div class="question-box"><div class="question" onclick="toggleAnswer(34)"><div class="question-left"><span class="category-badge">OPERATING SYSTEM</span>

<span class="question-number">Q34</span>

<h3>What is a Race Condition?</h3></div><i id="icon34" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer34" class="answer"><div class="answer-title">Answer</div><p>
A race condition occurs when multiple threads access shared
data concurrently and the final result depends on the timing
of their execution.
</p><p>
Synchronization mechanisms such as locks can help prevent
unsafe concurrent access.
</p></div></div><!-- 35 --><div class="question-box"><div class="question" onclick="toggleAnswer(35)"><div class="question-left"><span class="category-badge">SECURITY</span>

<span class="question-number">Q35</span>

<h3>What is SQL Injection?</h3></div><i id="icon35" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer35" class="answer"><div class="answer-title">Answer</div><p>
SQL Injection is a security vulnerability where untrusted input
is interpreted as part of a SQL query.
</p><ul>
<li>Use parameterized queries.</li>
<li>Validate and constrain input.</li>
<li>Use least-privilege database accounts.</li>
</ul></div></div><!-- 36 --><div class="question-box"><div class="question" onclick="toggleAnswer(36)"><div class="question-left"><span class="category-badge">SECURITY</span>

<span class="question-number">Q36</span>

<h3>What is Cross-Site Scripting?</h3></div><i id="icon36" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer36" class="answer"><div class="answer-title">Answer</div><p>
Cross-Site Scripting (XSS) occurs when an application allows
attacker-controlled content to execute as script in another
user's browser.
</p><p>
Output encoding, input validation and appropriate security
policies help reduce XSS risks.
</p></div></div><!-- 37 --><div class="question-box"><div class="question" onclick="toggleAnswer(37)"><div class="question-left"><span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">Q37</span>

<h3>What is Git?</h3></div><i id="icon37" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer37" class="answer"><div class="answer-title">Answer</div><p>
Git is a distributed version-control system used to track
changes in source code and collaborate with other developers.
</p><ul>
<li>Repository</li>
<li>Commit</li>
<li>Branch</li>
<li>Merge</li>
<li>Pull and Push</li>
</ul></div></div><!-- 38 --><div class="question-box"><div class="question" onclick="toggleAnswer(38)"><div class="question-left"><span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">Q38</span>

<h3>What is CI/CD?</h3></div><i id="icon38" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer38" class="answer"><div class="answer-title">Answer</div><p>
CI means Continuous Integration, where code changes are
frequently integrated and tested. CD automates delivery or
deployment of software through a repeatable pipeline.
</p></div></div><!-- 39 --><div class="question-box"><div class="question" onclick="toggleAnswer(39)"><div class="question-left"><span class="category-badge">SOFTWARE ENGINEERING</span>

<span class="question-number">Q39</span>

<h3>Explain Agile methodology.</h3></div><i id="icon39" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer39" class="answer"><div class="answer-title">Answer</div><p>
Agile is an iterative software development approach where
teams deliver software in small increments and continuously
adapt based on feedback.
</p><p>
Scrum is one popular Agile framework that uses concepts such
as sprints, product backlog and reviews.
</p></div></div><!-- 40 --><div class="question-box"><div class="question" onclick="toggleAnswer(40)"><div class="question-left"><span class="category-badge">TESTING</span>

<span class="question-number">Q40</span>

<h3>What is Unit Testing?</h3></div><i id="icon40" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer40" class="answer"><div class="answer-title">Answer</div><p>
Unit testing tests a small, isolated unit of code such as a
method or function.
</p><p>
It helps detect defects early and makes refactoring safer.
</p></div></div><!-- 41 --><div class="question-box"><div class="question" onclick="toggleAnswer(41)"><div class="question-left"><span class="category-badge">TESTING</span>

<span class="question-number">Q41</span>

<h3>What is Regression Testing?</h3></div><i id="icon41" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer41" class="answer"><div class="answer-title">Answer</div><p>
Regression testing verifies that existing functionality still
works after code changes, bug fixes or new features.
</p></div></div><!-- 42 --><div class="question-box"><div class="question" onclick="toggleAnswer(42)"><div class="question-left"><span class="category-badge">PROBLEM SOLVING</span>

<span class="question-number">Q42</span>

<h3>How would you debug a production issue?</h3></div><i id="icon42" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer42" class="answer"><div class="answer-title">Answer</div><p>
First understand the impact and collect evidence from logs,
metrics and traces. Then reproduce the issue if possible,
identify the root cause, apply a safe fix and verify the result.
</p></div></div><!-- 43 --><div class="question-box"><div class="question" onclick="toggleAnswer(43)"><div class="question-left"><span class="category-badge">PROBLEM SOLVING</span>

<span class="question-number">Q43</span>

<h3>Describe a difficult technical problem you solved.</h3></div><i id="icon43" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer43" class="answer"><div class="answer-title">Answer</div><p>
Use the STAR structure: explain the Situation, Task, Action
and Result. Focus on your own contribution, technical reasoning,
trade-offs and measurable outcome.
</p></div></div><!-- 44 --><div class="question-box"><div class="question" onclick="toggleAnswer(44)"><div class="question-left"><span class="category-badge">PROJECT</span>

<span class="question-number">Q44</span>

<h3>Explain your final-year project.</h3></div><i id="icon44" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer44" class="answer"><div class="answer-title">Answer</div><p>
Explain the project's objective, architecture, technologies,
database, your responsibilities, major challenges and final
result.
</p><p>
Keep the explanation structured and be ready to explain any
technical decision you mention.
</p></div></div><!-- 45 --><div class="question-box"><div class="question" onclick="toggleAnswer(45)"><div class="question-left"><span class="category-badge">PROJECT</span>

<span class="question-number">Q45</span>

<h3>What challenges did you face during your project?</h3></div><i id="icon45" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer45" class="answer"><div class="answer-title">Answer</div><p>
Choose a real challenge. Explain how you identified the cause,
what solutions you considered, why you selected one solution
and what result you achieved.
</p></div></div><!-- 46 --><div class="question-box"><div class="question" onclick="toggleAnswer(46)"><div class="question-left"><span class="category-badge">HR</span>

<span class="question-number">Q46</span>

<h3>Tell me about yourself.</h3></div><i id="icon46" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer46" class="answer"><div class="answer-title">Answer</div><p>
Give a short professional introduction covering your education,
technical skills, important projects, strengths and career goal.
Keep it relevant to the role.
</p></div></div><!-- 47 --><div class="question-box"><div class="question" onclick="toggleAnswer(47)"><div class="question-left"><span class="category-badge">HR</span>

<span class="question-number">Q47</span>

<h3>Why do you want to work at Microsoft?</h3></div><i id="icon47" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer47" class="answer"><div class="answer-title">Answer</div><p>
A strong answer should connect your technical interests and
career goals with Microsoft's products, engineering culture,
learning opportunities and the role you are applying for.
</p></div></div><!-- 48 --><div class="question-box"><div class="question" onclick="toggleAnswer(48)"><div class="question-left"><span class="category-badge">HR</span>

<span class="question-number">Q48</span>

<h3>Why should Microsoft hire you?</h3></div><i id="icon48" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer48" class="answer"><div class="answer-title">Answer</div><p>
Highlight relevant technical skills, problem-solving ability,
communication, teamwork and willingness to learn. Support your
claims with examples from projects or practical experience.
</p></div></div><!-- 49 --><div class="question-box"><div class="question" onclick="toggleAnswer(49)"><div class="question-left"><span class="category-badge">HR</span>

<span class="question-number">Q49</span>

<h3>What are your strengths and weaknesses?</h3></div><i id="icon49" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer49" class="answer"><div class="answer-title">Answer</div><p>
Choose strengths relevant to the job and give examples.
For weaknesses, choose a genuine area you are actively
improving and explain the steps you are taking.
</p></div></div><!-- 50 --><div class="question-box"><div class="question" onclick="toggleAnswer(50)"><div class="question-left"><span class="category-badge">HR</span>

<span class="question-number">Q50</span>

<h3>Where do you see yourself in five years?</h3></div><i id="icon50" class="fa-solid fa-chevron-down question-icon"></i>

</div><div id="answer50" class="answer"><div class="answer-title">Answer</div><p>
Describe realistic professional growth. Mention how you want
to strengthen your technical skills, take greater responsibility,
contribute to projects and grow into a dependable technology
professional.
</p></div></div></div><!-- ================= PREPARATION ================= --><section class="preparation"><i class="fa-solid fa-rocket"></i>

<h2>Ready for Your Microsoft Interview?</h2><p>
Practice these questions, understand the concepts, solve coding
problems and prepare clear explanations for your projects and
technical decisions.
</p></section><!-- ================= BACK ================= --><div class="back"><a href="microsoft.php"><i class="fa-solid fa-arrow-left"></i>

Back to Microsoft Company

</a></div><!-- ================= FOOTER ================= --><footer><div class="footer-container"><div><h2>NEXT STEP</h2><p>
Your Journey to a Successful Career Starts Here.
</p></div><div><h3>Quick Links</h3><a href="home.php">Home</a>

<a href="career.php">Career</a>

<a href="company.php">Company</a>

<a href="resume-builder.php">Resume Builder</a>

<a href="interview.php">Interview Practice</a>

<a href="feedback.php">Feedback</a>

</div><div><h3>Contact</h3><p>
<i class="fa-solid fa-envelope"></i>
nextstep@gmail.com
</p><p>
<i class="fa-solid fa-location-dot"></i>
Kolhapur, Maharashtra
</p></div></div><div class="copy">Copyright © 2026 NEXT STEP | All Rights Reserved.

</div></footer><!-- ================= TOP BUTTON ================= --><button id="topBtn"><i class="fa-solid fa-arrow-up"></i>

</button><!-- ================= JAVASCRIPT ================= --><script>

/* QUESTION ANSWER TOGGLE */

function toggleAnswer(number){

    let answer =
    document.getElementById("answer" + number);

    let icon =
    document.getElementById("icon" + number);

    let question =
    answer.previousElementSibling;


    if(answer.classList.contains("show")){

        answer.classList.remove("show");

        question.classList.remove("active");

    }
    else{

        answer.classList.add("show");

        question.classList.add("active");

    }

}


/* SCROLL TOP BUTTON */

let topBtn =
document.getElementById("topBtn");

window.onscroll = function(){

    if(document.documentElement.scrollTop > 250){

        topBtn.style.display = "block";

    }
    else{

        topBtn.style.display = "none";

    }

};


topBtn.onclick = function(){

    window.scrollTo({

        top:0,

        behavior:"smooth"

    });

};

</script></body></html>