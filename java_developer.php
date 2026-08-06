<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Java Developer Interview Questions</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#eef6ff;
    color:#333;
}

header{
    background:#003b73;
    color:white;
    text-align:center;
    padding:35px 20px;
}

header .icon{
    font-size:45px;
    margin-bottom:10px;
}

header h1{
    font-size:35px;
}

header p{
    margin-top:10px;
}

.container{
    width:90%;
    max-width:1000px;
    margin:35px auto;
}

.title{
    background:white;
    padding:25px;
    text-align:center;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.12);
}

.title .java-icon{
    font-size:55px;
    color:#0074cc;
    margin-bottom:15px;
}

.title h2{
    color:#003b73;
    margin-bottom:10px;
}

.title p{
    line-height:1.6;
    color:#555;
}

.question{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.10);
}

.question h3{
    color:#0074cc;
    margin-bottom:10px;
    font-size:19px;
}

.question h3 i{
    margin-right:10px;
}

.question p{
    line-height:1.6;
    color:#555;
}

.question p i{
    color:#f39c12;
    margin-right:5px;
}

.back{
    text-align:center;
    margin:40px 0;
}

.back a{
    display:inline-block;
    background:#003b73;
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:25px;
    font-weight:bold;
}

.back a:hover{
    background:#0074cc;
}

@media(max-width:600px){

    header h1{
        font-size:27px;
    }

    .question h3{
        font-size:17px;
    }

}

</style>

</head>

<body>


<header>

<div class="icon">
<i class="fa-brands fa-java"></i>
</div>

<h1>Java Developer Interview</h1>

<p>Top 50 Important Interview Questions</p>

</header>


<div class="container">


<div class="title">

<div class="java-icon">
<i class="fa-brands fa-java"></i>
</div>

<h2>Top 50 Java Developer Interview Questions</h2>

<p>
Important Java questions for Freshers and Experienced Candidates
</p>

</div>


<?php

$questions = [

"What happens internally when a Java program starts execution?",
"Explain JVM Memory Structure in detail.",
"What is Metaspace in Java 8?",
"What is the difference between Heap, Stack and Metaspace?",
"Explain Java Memory Leak with a real example.",
"What are Strong, Weak, Soft and Phantom References?",
"What is Escape Analysis in JVM?",
"What is Just-In-Time (JIT) Compiler?",
"What is Bytecode Verification?",
"What is Class Loading Process in Java?",
"What are Bootstrap, Extension and Application Class Loaders?",
"What is Dynamic Class Loading?",
"What is Reflection API? Explain its advantages and disadvantages.",
"What is Java Agent?",
"What is Instrumentation API?",
"What is JNI (Java Native Interface)?",
"What is NIO in Java?",
"What is the difference between IO and NIO?",
"What is Java Socket Programming?",
"What is Blocking and Non-Blocking IO?",
"What is ForkJoin Framework?",
"What is ForkJoinPool?",
"What is Parallel Stream?",
"What is CompletableFuture with examples?",
"What is CountDownLatch?",
"What is CyclicBarrier?",
"What is Semaphore in Java?",
"What is ReentrantLock?",
"What is ReadWriteLock?",
"What is StampedLock?",
"What is wait(), notify() and notifyAll()?",
"What is Thread Starvation?",
"What is Livelock?",
"What is Fail-Fast Iterator?",
"What is Fail-Safe Iterator?",
"What is CopyOnWriteArrayList?",
"What is BlockingQueue?",
"What is ConcurrentLinkedQueue?",
"What is Producer-Consumer Problem?",
"What is Double Checked Locking?",
"What is Serialization Vulnerability?",
"What is Externalization?",
"What is Object Cloning?",
"What is Deep Copy and Shallow Copy?",
"What is Java Module System (JPMS)?",
"What are Records in Java?",
"What are Sealed Classes in Java?",
"What are Virtual Threads (Project Loom)?",
"What are Java Flight Recorder (JFR) and JMC?",
"Explain your most challenging Java project and how you solved the problem."

];

?>


<?php

$i = 1;

foreach($questions as $q){

?>

<div class="question">

<h3>
<i class="fa-solid fa-circle-question"></i>
Q<?php echo $i; ?>. <?php echo $q; ?>
</h3>

<p>
<i class="fa-solid fa-lightbulb"></i>
Explain the concept clearly with a suitable example and mention its practical use in Java development.
</p>

</div>

<?php

$i++;

}

?>

</div>


<div class="back">

<a href="interview_questions.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Job Profiles

</a>

</div>


</body>

</html>