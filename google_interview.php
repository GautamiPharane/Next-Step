<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Google Interview Questions | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

/* =====================================================
   BASIC
===================================================== */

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


/* =====================================================
   HEADER
===================================================== */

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
    padding:0 60px;
    z-index:9999;
    box-shadow:0 5px 20px rgba(0,0,0,.35);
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
    margin-right:14px;
    border:2px solid #4285f4;
}

.logo h2{
    color:#fff;
    font-size:28px;
}

.logo p{
    color:#cbd5e1;
    font-size:13px;
}

nav ul{
    display:flex;
    list-style:none;
    align-items:center;
}

nav ul li{
    margin-left:25px;
}

nav ul li a{
    color:#fff;
    text-decoration:none;
    font-size:15px;
    font-weight:600;
    transition:.3s;
}

nav ul li a:hover{
    color:#4285f4;
}


/* =====================================================
   HERO
===================================================== */

.interview-hero{
    width:100%;
    min-height:240px;

    background:
    linear-gradient(135deg,#07111f,#123b70);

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

.google-icon{
    width:70px;
    height:70px;
    object-fit:contain;
    background:#fff;
    padding:10px;
    border-radius:15px;
    margin-bottom:12px;

    box-shadow:
    0 10px 25px rgba(0,0,0,.25);
}

.interview-hero h1{
    color:#fff;
    font-size:42px;
    line-height:1.2;
    margin-bottom:10px;
}

.interview-hero h1 span{
    color:#60a5fa;
}

.interview-hero p{
    color:#cbd5e1;
    font-size:16px;
    line-height:26px;
}


/* =====================================================
   PAGE TITLE
===================================================== */

.page-title{
    width:90%;
    max-width:1100px;
    margin:55px auto 30px;
    text-align:center;
}

.page-title .icon{
    width:60px;
    height:60px;

    margin:0 auto 15px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#e8f0fe;
    color:#4285f4;

    border-radius:50%;

    font-size:27px;
}

.page-title h2{
    color:#0f4c81;
    font-size:34px;
    margin-bottom:10px;
}

.page-title p{
    color:#64748b;
    font-size:16px;
    line-height:27px;
}


/* =====================================================
   QUESTIONS CONTAINER
===================================================== */

.questions-container{
    width:90%;
    max-width:1050px;
    margin:30px auto 70px;
}


/* =====================================================
   QUESTION BOX
===================================================== */

.question-box{
    background:#fff;

    padding:25px 30px;

    margin-bottom:20px;

    border-radius:16px;

    border-left:5px solid #4285f4;

    box-shadow:
    0 7px 22px rgba(0,0,0,.08);

    cursor:pointer;

    transition:.3s;
}

.question-box:hover{
    transform:translateY(-3px);

    box-shadow:
    0 12px 30px rgba(0,0,0,.13);
}


/* =====================================================
   QUESTION HEADER
===================================================== */

.question-header{
    display:flex;
    align-items:center;
    gap:10px;

    margin-bottom:13px;

    flex-wrap:wrap;
}


/* CATEGORY */

.category-badge{
    display:inline-block;

    background:#e8f0fe;
    color:#1a73e8;

    padding:6px 13px;

    border-radius:20px;

    font-size:11px;

    font-weight:700;

    letter-spacing:.5px;
}


/* NUMBER */

.question-number{
    display:inline-block;

    background:#4285f4;
    color:white;

    padding:6px 13px;

    border-radius:20px;

    font-size:11px;

    font-weight:bold;
}


/* =====================================================
   QUESTION TITLE
===================================================== */

.question-box h3{

    color:#0f4c81;

    font-size:19px;

    line-height:1.5;

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:15px;
}

.question-box h3 i{

    color:#4285f4;

    font-size:16px;

    flex-shrink:0;

    transition:.3s;
}


/* =====================================================
   ANSWER
===================================================== */

.answer{

    display:none;

    margin-top:18px;

    padding:20px;

    background:#f1f7ff;

    border-left:4px solid #4285f4;

    border-radius:10px;

    animation:answerOpen .3s ease;
}

.question-box.active .answer{
    display:block;
}

.question-box.active h3 i{
    transform:rotate(180deg);
}

.answer strong{

    display:block;

    color:#0f4c81;

    font-size:17px;

    margin-bottom:8px;
}

.answer p{

    color:#475569;

    font-size:15px;

    line-height:1.8;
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


/* =====================================================
   PREPARATION
===================================================== */

.preparation{

    width:90%;
    max-width:1050px;

    margin:0 auto 65px;

    background:
    linear-gradient(135deg,#0f4c81,#2563eb);

    color:white;

    padding:45px 35px;

    border-radius:22px;

    text-align:center;

    box-shadow:
    0 12px 30px rgba(0,0,0,.18);
}

.preparation i{

    font-size:43px;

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


/* =====================================================
   BACK BUTTON
===================================================== */

.back{

    text-align:center;

    margin:40px 0 75px;
}

.back a{

    display:inline-block;

    background:#0f4c81;

    color:white;

    text-decoration:none;

    padding:14px 28px;

    border-radius:30px;

    font-weight:bold;

    transition:.3s;
}

.back a:hover{

    background:#2563eb;

    transform:translateY(-3px);
}


/* =====================================================
   FOOTER
===================================================== */

footer{

    background:
    linear-gradient(135deg,#0f172a,#1e293b);

    color:white;

    padding:65px 8% 25px;
}

.footer-container{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(230px,1fr));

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

    border-top:
    1px solid rgba(255,255,255,.2);

    margin-top:35px;

    padding-top:22px;

    text-align:center;

    color:#cbd5e1;

    font-size:14px;
}


/* =====================================================
   TOP BUTTON
===================================================== */

#topBtn{

    position:fixed;

    right:25px;

    bottom:25px;

    width:52px;

    height:52px;

    border:none;

    border-radius:50%;

    background:#4285f4;

    color:white;

    font-size:20px;

    cursor:pointer;

    display:none;

    z-index:999;

    box-shadow:
    0 8px 20px rgba(0,0,0,.25);

    transition:.3s;
}

#topBtn:hover{

    background:#0f4c81;

    transform:translateY(-4px);
}


/* =====================================================
   RESPONSIVE
===================================================== */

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

        padding:12px 15px;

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

    .interview-hero{

        min-height:220px;

        padding:25px 15px;
    }

    .interview-hero h1{

        font-size:32px;
    }

    .interview-hero p{

        font-size:14px;

        line-height:22px;
    }

    .page-title h2{

        font-size:28px;
    }

    .question-box{

        padding:22px;
    }

    .question-box h3{

        font-size:17px;
    }

}

@media(max-width:576px){

    .logo img{

        width:52px;

        height:52px;
    }

    .logo h2{

        font-size:23px;
    }

    .logo p{

        font-size:10px;
    }

    .interview-hero h1{

        font-size:27px;
    }

    .google-icon{

        width:58px;

        height:58px;
    }

    .page-title{

        margin-top:40px;
    }

    .page-title h2{

        font-size:25px;
    }

    .question-box{

        padding:18px;
    }

    .question-box h3{

        font-size:16px;
    }

    .answer{

        padding:16px;
    }

    .answer p{

        font-size:14px;
    }

    .preparation{

        padding:30px 20px;
    }

    .preparation h2{

        font-size:25px;
    }

}


/* =====================================================
   END
===================================================== */

</style>

</head>

<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header>

    <div class="logo">

        <img src="image/logo.jpeg"
             alt="NEXT STEP Logo">

        <div>

            <h2>NEXT STEP</h2>

            <p>
                Your Journey to a Successful Career
            </p>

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
                <a href="resume-builder.php">
                    Resume Builder
                </a>
            </li>

            <li>
                <a href="interview.php">
                    Interview Practice
                </a>
            </li>

            <li>
                <a href="feedback.php">
                    Feedback
                </a>
            </li>

            <li><a href="logout.php">Logout</a></li>

        </ul>

    </nav>

</header>



<!-- =====================================================
     HERO
===================================================== -->

<section class="interview-hero">

    <div class="interview-hero-content">

        <img src="image/google logo.png"
             alt="Google"
             class="google-icon">

        <h1>
            Google
            <span>Interview Questions</span>
        </h1>

        <p>
            Prepare for Google technical, coding,
            system design and HR interviews.
        </p>

    </div>

</section>



<!-- =====================================================
     PAGE TITLE
===================================================== -->

<section class="page-title"
         id="questions">

    <div class="icon">

        <img src="icon/google.png" width="50">

    </div>

    <h2>
        Top 50 Google Interview Questions
    </h2>

    <p>
        Click on any question to view its answer.
        Practice important technical, coding,
        system design and behavioral questions.
    </p>

</section>



<!-- =====================================================
     QUESTIONS
===================================================== -->

<div class="questions-container">


<!-- ================= Q1 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            DSA
        </span>

        <span class="question-number">
            QUESTION 01
        </span>

    </div>

    <h3>
        What is Binary Search and what is its time complexity?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Binary Search is a searching algorithm that works
            on a sorted array. It repeatedly divides the search
            range into two halves. If the target is smaller than
            the middle element, the left half is searched;
            otherwise the right half is searched.
            Its time complexity is O(log n).
        </p>

    </div>

</div>



<!-- ================= Q2 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            DSA
        </span>

        <span class="question-number">
            QUESTION 02
        </span>

    </div>

    <h3>
        What is the difference between an Array and a Linked List?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            An array stores elements in contiguous memory and
            provides fast index-based access. A linked list stores
            elements as nodes connected through links. Arrays are
            generally better for random access, while linked lists
            can provide efficient insertion and deletion when the
            node position is known.
        </p>

    </div>

</div>



<!-- ================= Q3 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            DSA
        </span>

        <span class="question-number">
            QUESTION 03
        </span>

    </div>

    <h3>
        Explain BFS and DFS.

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            BFS, or Breadth First Search, explores a graph level
            by level and generally uses a queue. DFS, or Depth
            First Search, explores as deeply as possible before
            backtracking and uses recursion or a stack. Both have
            O(V + E) time complexity for a graph represented using
            adjacency lists.
        </p>

    </div>

</div>



<!-- ================= Q4 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            DSA
        </span>

        <span class="question-number">
            QUESTION 04
        </span>

    </div>

    <h3>
        What is a Binary Search Tree?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            A Binary Search Tree is a binary tree in which values
            smaller than a node are generally stored in the left
            subtree and larger values in the right subtree.
            Searching, insertion and deletion can have O(log n)
            average complexity in a balanced tree.
        </p>

    </div>

</div>



<!-- ================= Q5 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            DSA
        </span>

        <span class="question-number">
            QUESTION 05
        </span>

    </div>

    <h3>
        What is Dynamic Programming?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Dynamic Programming solves complex problems by
            breaking them into smaller overlapping subproblems
            and storing previously calculated results. Two common
            approaches are memoization and tabulation.
        </p>

    </div>

</div>



<!-- ================= Q6 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OOP
        </span>

        <span class="question-number">
            QUESTION 06
        </span>

    </div>

    <h3>
        Explain the four main principles of OOP.

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            The four main principles of Object-Oriented Programming
            are Encapsulation, Abstraction, Inheritance and
            Polymorphism. They help developers create modular,
            reusable and maintainable software.
        </p>

    </div>

</div>



<!-- ================= Q7 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OOP
        </span>

        <span class="question-number">
            QUESTION 07
        </span>

    </div>

    <h3>
        What is the difference between an Abstract Class and an Interface?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            An abstract class can contain both abstract and
            implemented methods and can maintain state. An
            interface mainly defines a contract that implementing
            classes must follow. The exact capabilities depend
            on the programming language.
        </p>

    </div>

</div>



<!-- ================= Q8 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OOP
        </span>

        <span class="question-number">
            QUESTION 08
        </span>

    </div>

    <h3>
        What is Polymorphism?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Polymorphism means allowing the same interface or
            operation to behave differently for different objects.
            Common forms include compile-time polymorphism such
            as method overloading and runtime polymorphism such
            as method overriding.
        </p>

    </div>

</div>



<!-- ================= Q9 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OOP
        </span>

        <span class="question-number">
            QUESTION 09
        </span>

    </div>

    <h3>
        What is Inheritance?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Inheritance allows a class to reuse or extend the
            properties and behavior of another class. It promotes
            code reuse and can represent an "is-a" relationship
            between objects.
        </p>

    </div>

</div>



<!-- ================= Q10 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OOP
        </span>

        <span class="question-number">
            QUESTION 10
        </span>

    </div>

    <h3>
        What is Encapsulation?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Encapsulation combines data and the operations that
            work on that data within a class and controls access
            to internal state. It helps protect data and improves
            maintainability.
        </p>

    </div>

</div>



<!-- ================= Q11 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SQL
        </span>

        <span class="question-number">
            QUESTION 11
        </span>

    </div>

    <h3>
        What are SQL JOINs?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            SQL JOINs combine rows from multiple tables using
            related columns. Common joins include INNER JOIN,
            LEFT JOIN, RIGHT JOIN and FULL OUTER JOIN.
        </p>

    </div>

</div>



<!-- ================= Q12 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SQL
        </span>

        <span class="question-number">
            QUESTION 12
        </span>

    </div>

    <h3>
        What are ACID properties?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            ACID stands for Atomicity, Consistency, Isolation and
            Durability. These properties help database transactions
            remain reliable and correct.
        </p>

    </div>

</div>



<!-- ================= Q13 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SQL
        </span>

        <span class="question-number">
            QUESTION 13
        </span>

    </div>

    <h3>
        What is Database Indexing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            A database index is a data structure that helps the
            database find rows faster for certain queries.
            Indexes can improve read performance but require
            additional storage and can increase the cost of
            insert and update operations.
        </p>

    </div>

</div>



<!-- ================= Q14 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SQL
        </span>

        <span class="question-number">
            QUESTION 14
        </span>

    </div>

    <h3>
        What is Normalization?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Database normalization organizes data into related
            tables to reduce unnecessary duplication and improve
            data integrity. Common normal forms include 1NF,
            2NF and 3NF.
        </p>

    </div>

</div>



<!-- ================= Q15 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SQL
        </span>

        <span class="question-number">
            QUESTION 15
        </span>

    </div>

    <h3>
        What is the difference between DELETE, DROP and TRUNCATE?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            DELETE removes selected rows and can use a WHERE
            condition. TRUNCATE removes all rows from a table
            using a faster bulk operation in many databases.
            DROP removes the table definition itself along with
            its data.
        </p>

    </div>

</div>



<!-- ================= Q16 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SYSTEM DESIGN
        </span>

        <span class="question-number">
            QUESTION 16
        </span>

    </div>

    <h3>
        How would you design a scalable web application?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            A scalable web application can use stateless application
            servers, load balancing, caching, database indexing,
            database replication or partitioning, asynchronous
            processing and monitoring. The design should scale
            horizontally as traffic grows.
        </p>

    </div>

</div>



<!-- ================= Q17 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SYSTEM DESIGN
        </span>

        <span class="question-number">
            QUESTION 17
        </span>

    </div>

    <h3>
        How would you design a URL Shortener?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Store the original URL with a unique short identifier.
            When a user requests the short URL, look up the identifier
            and redirect the user to the original URL. Caching,
            database indexing and distributed ID generation can
            help the system scale.
        </p>

    </div>

</div>



<!-- ================= Q18 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SYSTEM DESIGN
        </span>

        <span class="question-number">
            QUESTION 18
        </span>

    </div>

    <h3>
        What is Load Balancing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Load balancing distributes incoming requests across
            multiple servers. It improves availability, fault
            tolerance and scalability and prevents a single
            server from becoming a bottleneck.
        </p>

    </div>

</div>



<!-- ================= Q19 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SYSTEM DESIGN
        </span>

        <span class="question-number">
            QUESTION 19
        </span>

    </div>

    <h3>
        What is Caching?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Caching stores frequently accessed data closer to the
            application so that future requests can be served
            faster. It reduces database load and improves response
            time.
        </p>

    </div>

</div>



<!-- ================= Q20 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SYSTEM DESIGN
        </span>

        <span class="question-number">
            QUESTION 20
        </span>

    </div>

    <h3>
        What is Microservices Architecture?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Microservices architecture divides an application into
            small independently deployable services. Each service
            usually owns a specific business capability and can
            be developed and scaled independently.
        </p>

    </div>

</div>



<!-- ================= Q21 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            CLOUD
        </span>

        <span class="question-number">
            QUESTION 21
        </span>

    </div>

    <h3>
        What is Cloud Computing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Cloud computing provides computing resources such as
            servers, storage, databases and networking over the
            internet. It allows organizations to scale resources
            based on demand.
        </p>

    </div>

</div>



<!-- ================= Q22 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            CLOUD
        </span>

        <span class="question-number">
            QUESTION 22
        </span>

    </div>

    <h3>
        What is Google Cloud Platform?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Google Cloud is a cloud platform providing services
            for compute, storage, databases, networking, analytics,
            machine learning and application development.
        </p>

    </div>

</div>



<!-- ================= Q23 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            CLOUD
        </span>

        <span class="question-number">
            QUESTION 23
        </span>

    </div>

    <h3>
        What is a Virtual Machine?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            A virtual machine is a software-based computer that
            runs an operating system and applications in an
            isolated environment on physical infrastructure.
        </p>

    </div>

</div>



<!-- ================= Q24 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            CLOUD
        </span>

        <span class="question-number">
            QUESTION 24
        </span>

    </div>

    <h3>
        What is Serverless Computing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Serverless computing allows developers to run application
            code without managing the underlying servers directly.
            The cloud provider handles infrastructure provisioning
            and scaling.
        </p>

    </div>

</div>



<!-- ================= Q25 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            CLOUD
        </span>

        <span class="question-number">
            QUESTION 25
        </span>

    </div>

    <h3>
        What is Kubernetes?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Kubernetes is an open-source platform for orchestrating
            containers. It helps automate deployment, scaling,
            service discovery and management of containerized
            applications.
        </p>

    </div>

</div>



<!-- ================= Q26 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SECURITY
        </span>

        <span class="question-number">
            QUESTION 26
        </span>

    </div>

    <h3>
        What is SQL Injection?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            SQL Injection is a security vulnerability in which
            attacker-controlled input changes the meaning of a
            database query. Parameterized queries or prepared
            statements are a primary defense.
        </p>

    </div>

</div>



<!-- ================= Q27 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SECURITY
        </span>

        <span class="question-number">
            QUESTION 27
        </span>

    </div>

    <h3>
        What is Cross-Site Scripting?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Cross-Site Scripting, or XSS, occurs when untrusted
            content is executed as script in a user's browser.
            Input validation, output encoding and appropriate
            security policies help prevent XSS.
        </p>

    </div>

</div>



<!-- ================= Q28 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SECURITY
        </span>

        <span class="question-number">
            QUESTION 28
        </span>

    </div>

    <h3>
        What is Authentication vs Authorization?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Authentication verifies who a user is. Authorization
            determines what an authenticated user is allowed to
            access or perform.
        </p>

    </div>

</div>



<!-- ================= Q29 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SECURITY
        </span>

        <span class="question-number">
            QUESTION 29
        </span>

    </div>

    <h3>
        What is HTTPS?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            HTTPS is HTTP over TLS. It encrypts communication
            between a client and server and helps provide
            confidentiality and integrity for data in transit.
        </p>

    </div>

</div>



<!-- ================= Q30 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SECURITY
        </span>

        <span class="question-number">
            QUESTION 30
        </span>

    </div>

    <h3>
        How should passwords be stored securely?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Passwords should not be stored as plain text. They
            should be protected using a strong password hashing
            algorithm designed for passwords, such as Argon2id
            or bcrypt, with appropriate parameters.
        </p>

    </div>

</div>



<!-- ================= Q31 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OPERATING SYSTEM
        </span>

        <span class="question-number">
            QUESTION 31
        </span>

    </div>

    <h3>
        What is a Process and Thread?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            A process is an executing program with its own address
            space and resources. A thread is a unit of execution
            within a process and normally shares the process's
            memory with other threads.
        </p>

    </div>

</div>



<!-- ================= Q32 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OPERATING SYSTEM
        </span>

        <span class="question-number">
            QUESTION 32
        </span>

    </div>

    <h3>
        What is Deadlock?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Deadlock occurs when processes or threads wait
            indefinitely for resources held by each other.
            The classic necessary conditions are mutual exclusion,
            hold and wait, no preemption and circular wait.
        </p>

    </div>

</div>



<!-- ================= Q33 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OPERATING SYSTEM
        </span>

        <span class="question-number">
            QUESTION 33
        </span>

    </div>

    <h3>
        What is Multithreading?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Multithreading allows multiple threads to execute
            within a process. It can improve responsiveness and
            resource utilization, particularly for tasks that can
            run concurrently.
        </p>

    </div>

</div>



<!-- ================= Q34 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            OPERATING SYSTEM
        </span>

        <span class="question-number">
            QUESTION 34
        </span>

    </div>

    <h3>
        What is a Race Condition?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            A race condition happens when the result of a program
            depends on the timing or order of concurrent operations.
            Synchronization mechanisms such as locks, atomic
            operations or appropriate concurrent data structures
            can help prevent it.
        </p>

    </div>

</div>



<!-- ================= Q35 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SOFTWARE ENGINEERING
        </span>

        <span class="question-number">
            QUESTION 35
        </span>

    </div>

    <h3>
        What is Git?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Git is a distributed version-control system used to
            track source-code changes. Developers use commits,
            branches, merges and repositories to collaborate on
            software projects.
        </p>

    </div>

</div>



<!-- ================= Q36 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SOFTWARE ENGINEERING
        </span>

        <span class="question-number">
            QUESTION 36
        </span>

    </div>

    <h3>
        What is CI/CD?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            CI/CD practices automate building, testing and delivery
            of software. Continuous Integration focuses on frequently
            integrating and testing changes, while Continuous Delivery
            or Deployment automates release processes.
        </p>

    </div>

</div>



<!-- ================= Q37 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            SOFTWARE ENGINEERING
        </span>

        <span class="question-number">
            QUESTION 37
        </span>

    </div>

    <h3>
        Explain Agile methodology.

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Agile is an iterative approach to software development
            that emphasizes frequent delivery, customer feedback,
            collaboration and adaptation to changing requirements.
            Scrum is one common Agile framework.
        </p>

    </div>

</div>



<!-- ================= Q38 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            TESTING
        </span>

        <span class="question-number">
            QUESTION 38
        </span>

    </div>

    <h3>
        What is Unit Testing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Unit testing checks individual functions, methods or
            components in isolation. It helps detect defects early
            and makes code changes safer.
        </p>

    </div>

</div>



<!-- ================= Q39 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            TESTING
        </span>

        <span class="question-number">
            QUESTION 39
        </span>

    </div>

    <h3>
        What is Regression Testing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Regression testing verifies that existing functionality
            continues to work after code changes, bug fixes or
            feature additions.
        </p>

    </div>

</div>



<!-- ================= Q40 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            TESTING
        </span>

        <span class="question-number">
            QUESTION 40
        </span>

    </div>

    <h3>
        What is Integration Testing?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Integration testing verifies that multiple modules,
            services or components work correctly together and
            communicate as expected.
        </p>

    </div>

</div>



<!-- ================= Q41 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            PROBLEM SOLVING
        </span>

        <span class="question-number">
            QUESTION 41
        </span>

    </div>

    <h3>
        How would you debug a production issue?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            First understand the impact and collect logs, metrics
            and traces. Reproduce the issue when possible, identify
            the root cause, apply a safe fix, test it and monitor
            the system after deployment.
        </p>

    </div>

</div>



<!-- ================= Q42 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            PROBLEM SOLVING
        </span>

        <span class="question-number">
            QUESTION 42
        </span>

    </div>

    <h3>
        How do you optimize a slow application?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Measure the application first using profiling and
            monitoring. Then identify bottlenecks in code, database
            queries, network calls or infrastructure. Optimization
            should target the measured bottleneck rather than
            relying on assumptions.
        </p>

    </div>

</div>



<!-- ================= Q43 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            PROJECT
        </span>

        <span class="question-number">
            QUESTION 43
        </span>

    </div>

    <h3>
        Explain your final-year project.

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Explain the project's objective, technologies used,
            architecture, your personal contribution, major
            challenges, important technical decisions and the
            final result. Keep the explanation structured and
            focused on your actual work.
        </p>

    </div>

</div>



<!-- ================= Q44 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            PROJECT
        </span>

        <span class="question-number">
            QUESTION 44
        </span>

    </div>

    <h3>
        What challenges did you face during your project?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Describe a genuine technical or project challenge,
            explain how you investigated it, what alternatives
            you considered, the solution you selected and the
            measurable result.
        </p>

    </div>

</div>



<!-- ================= Q45 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            PROJECT
        </span>

        <span class="question-number">
            QUESTION 45
        </span>

    </div>

    <h3>
        Describe a difficult technical problem you solved.

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Use a structured explanation: describe the problem,
            analyze the root cause, explain your solution,
            mention trade-offs and finish with the result.
        </p>

    </div>

</div>



<!-- ================= Q46 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            HR
        </span>

        <span class="question-number">
            QUESTION 46
        </span>

    </div>

    <h3>
        Tell me about yourself.

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Give a short professional introduction covering your
            education, relevant technical skills, important projects,
            achievements and career interests. Keep the answer
            focused on information relevant to the role.
        </p>

    </div>

</div>



<!-- ================= Q47 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            HR
        </span>

        <span class="question-number">
            QUESTION 47
        </span>

    </div>

    <h3>
        Why do you want to work at Google?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Connect your answer to the role, Google's technology
            and engineering work, learning opportunities and the
            type of impact you want to make. Avoid giving a generic
            answer that could apply to any company.
        </p>

    </div>

</div>



<!-- ================= Q48 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            HR
        </span>

        <span class="question-number">
            QUESTION 48
        </span>

    </div>

    <h3>
        Why should Google hire you?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Highlight your strongest relevant skills, problem-solving
            ability, learning mindset, teamwork and project experience.
            Support your claims with specific examples instead of
            simply listing qualities.
        </p>

    </div>

</div>



<!-- ================= Q49 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            HR
        </span>

        <span class="question-number">
            QUESTION 49
        </span>

    </div>

    <h3>
        What are your strengths and weaknesses?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Choose strengths relevant to the role and support them
            with examples. For a weakness, choose something genuine
            that is manageable and explain the specific steps you are
            taking to improve it.
        </p>

    </div>

</div>



<!-- ================= Q50 ================= -->

<div class="question-box"
     onclick="toggleAnswer(this)">

    <div class="question-header">

        <span class="category-badge">
            HR
        </span>

        <span class="question-number">
            QUESTION 50
        </span>

    </div>

    <h3>
        Where do you see yourself in five years?

        <i class="fa-solid fa-chevron-down"></i>
    </h3>

    <div class="answer">

        <strong>Answer:</strong>

        <p>
            Explain a realistic career direction in which you
            expect to grow technically and professionally. Focus
            on developing expertise, taking responsibility and
            contributing to meaningful projects rather than giving
            an overly specific job title.
        </p>

    </div>

</div>


</div>



<!-- =====================================================
     PREPARATION
===================================================== -->

<section class="preparation">

    <i class="fa-solid fa-rocket"></i>

    <h2>
        Ready for Your Google Interview?
    </h2>

    <p>
        Click each question to study the answer.
        Practice coding problems, understand core concepts,
        revise system design and prepare clear project
        explanations.
    </p>

</section>



<!-- =====================================================
     BACK BUTTON
===================================================== -->

<div class="back">

    <a href="google.php">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Google Company

    </a>

</div>



<!-- =====================================================
     FOOTER
===================================================== -->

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

            <a href="home.php">
                Home
            </a>

            <a href="career.php">
                Career
            </a>

            <a href="company.php">
                Company
            </a>

            <a href="resume-builder.php">
                Resume Builder
            </a>

            <a href="interview.php">
                Interview Practice
            </a>

            <a href="feedback.php">
                Feedback
            </a>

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

        Copyright © 2026 NEXT STEP |
        All Rights Reserved.

    </div>

</footer>



<!-- =====================================================
     TOP BUTTON
===================================================== -->

<button id="topBtn">

    <i class="fa-solid fa-arrow-up"></i>

</button>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

/* ================= QUESTION ANSWER ================= */

function toggleAnswer(box){

    box.classList.toggle("active");

}


/* ================= TOP BUTTON ================= */

const topBtn =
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