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

"Why is Java considered an object-oriented programming language?",

"What are the four pillars of OOP in Java?",

"What is the difference between Object and Instance?",

"Can we create an object without using the new keyword?",

"What is a Reference Variable in Java?",

"What is the difference between primitive and non-primitive data types?",

"What are the eight primitive data types in Java?",

"What is the default value of an int variable?",

"What is Type Promotion in Java?",

"What is Type Conversion in Java?",

"What is a Local Variable in Java?",

"What is an Instance Variable in Java?",

"What is a Static Variable in Java?",

"What is a Static Method in Java?",

"Can we override a static method in Java?",

"Can we overload the main() method in Java?",

"Can we have multiple classes in one Java file?",

"What is the difference between class and interface?",

"Can an interface contain variables in Java?",

"Can an interface have methods with implementation?",

"What is a Functional Interface?",

"What is the @FunctionalInterface annotation?",

"What is a Marker Interface?",

"What is the Cloneable interface?",

"What is the Comparable interface?",

"What is the Comparator interface?",

"What is the difference between Comparable and Comparator?",

"What is an Iterator in Java?",

"What is List in Java?",

"What is Set in Java?",

"What is Map in Java?",

"What is Queue in Java?",

"What is Deque in Java?",

"What is PriorityQueue in Java?",

"What is TreeSet in Java?",

"What is TreeMap in Java?",

"What is LinkedHashMap in Java?",

"What is LinkedHashSet in Java?",

"What is ConcurrentHashMap?",

"What is the difference between HashMap and Hashtable?",

"What is Thread Pool?",

"What is ExecutorService in Java?",

"What is Callable in Java?",

"What is Future in Java?",

"What is Deadlock in Java?",

"What is Race Condition?",

"What is Thread Safety?",

"What is volatile keyword in Java?",

"What is AtomicInteger in Java?",

"What is the difference between process and thread?"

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