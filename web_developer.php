<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Web Developer Interview Questions</title>

<!-- Font Awesome -->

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

/* Header */

header{
    background:#003b73;
    color:white;
    text-align:center;
    padding:35px 20px;
}

header .header-icon{
    font-size:45px;
    margin-bottom:10px;
}

header h1{
    font-size:35px;
}

header p{
    margin-top:10px;
}

/* Container */

.container{
    width:90%;
    max-width:1000px;
    margin:35px auto;
}

/* Title */

.title{
    background:white;
    padding:25px;
    text-align:center;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.12);
}

.title .main-icon{
    font-size:55px;
    color:#0074cc;
    margin-bottom:15px;
}

.title h2{
    color:#003b73;
    margin-bottom:10px;
}

.title p{
    color:#555;
    line-height:1.6;
}

/* Question */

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
    font-size:22px;
}

.question p{
    line-height:1.6;
    color:#555;
}

.question p i{
    color:#f39c12;
    margin-right:5px;
}

/* Back */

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

/* Mobile */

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


<!-- Header -->

<header>

<div class="header-icon">

<i class="fa-solid fa-laptop-code"></i>

</div>

<h1>Web Developer Interview</h1>

<p>Top 50 Important Interview Questions</p>

</header>


<div class="container">


<!-- Title -->

<div class="title">

<div class="main-icon">

<i class="fa-solid fa-code"></i>

</div>

<h2>
Top 50 Web Developer Interview Questions
</h2>

<p>
Important questions for Freshers and Experienced Candidates
</p>

</div>


<?php

$questions = [

["Explain the difference between HTML4 and HTML5.","fa-brands fa-html5"],
["What are Semantic HTML tags?","fa-brands fa-html5"],
["What is the difference between id and class?","fa-solid fa-code"],
["Explain the CSS Box Model.","fa-solid fa-square"],
["What is the difference between Flexbox and CSS Grid?","fa-solid fa-table-columns"],
["What is Responsive Web Design?","fa-solid fa-mobile-screen"],
["Explain CSS Position properties.","fa-solid fa-location-dot"],
["What are CSS Pseudo Classes and Pseudo Elements?","fa-solid fa-wand-magic-sparkles"],
["What is CSS Specificity?","fa-solid fa-ranking-star"],
["Explain Media Queries.","fa-solid fa-mobile-screen-button"],
["What is JavaScript Execution Context?","fa-brands fa-js"],
["What is Hoisting in JavaScript?","fa-solid fa-arrow-up"],
["Explain Closures in JavaScript.","fa-solid fa-lock"],
["What is Event Delegation?","fa-solid fa-share-nodes"],
["Explain Event Bubbling and Event Capturing.","fa-solid fa-circle-nodes"],
["What is the difference between let, var and const?","fa-solid fa-code"],
["What are Promises in JavaScript?","fa-solid fa-hourglass-half"],
["What is Async and Await?","fa-solid fa-clock"],
["Explain Callback Functions.","fa-solid fa-phone"],
["What is the DOM?","fa-solid fa-sitemap"],
["What is BOM?","fa-solid fa-window-maximize"],
["What is Local Storage and Session Storage?","fa-solid fa-database"],
["What is JSON?","fa-solid fa-file-code"],
["What is AJAX?","fa-solid fa-arrows-rotate"],
["Explain Fetch API.","fa-solid fa-cloud-download"],
["What is REST API?","fa-solid fa-network-wired"],
["Explain HTTP Status Codes.","fa-solid fa-globe"],
["Difference between GET, POST, PUT and DELETE.","fa-solid fa-right-left"],
["What is CORS?","fa-solid fa-shield-halved"],
["What is JWT Authentication?","fa-solid fa-key"],
["What is PHP Session?","fa-brands fa-php"],
["Explain Cookies in PHP.","fa-solid fa-cookie"],
["What is SQL Injection?","fa-solid fa-database"],
["How can SQL Injection be prevented?","fa-solid fa-shield"],
["What is XSS?","fa-solid fa-bug"],
["What is CSRF?","fa-solid fa-user-shield"],
["Explain MVC Architecture.","fa-solid fa-layer-group"],
["What is Object-Oriented Programming in PHP?","fa-brands fa-php"],
["Explain Composer in PHP.","fa-brands fa-php"],
["What is MySQL Indexing?","fa-solid fa-database"],
["Explain Primary Key and Foreign Key.","fa-solid fa-key"],
["What are SQL JOIN Types?","fa-solid fa-link"],
["What is Git?","fa-brands fa-git-alt"],
["Difference between Git Merge and Git Rebase.","fa-brands fa-git-alt"],
["What is GitHub Workflow?","fa-brands fa-github"],
["What is Docker?","fa-brands fa-docker"],
["Explain CI/CD Pipeline.","fa-solid fa-gears"],
["How do you optimize website performance?","fa-solid fa-gauge-high"],
["Explain your Web Development Project.","fa-solid fa-diagram-project"],
["What challenges did you face in your project and how did you solve them?","fa-solid fa-lightbulb"]

];

$i = 1;

foreach($questions as $item){

    $question = $item[0];

    $icon = $item[1];

    echo "<div class='question'>";

    echo "<h3>";

    echo "<i class='$icon'></i>";

    echo "Q".$i.". ".$question;

    echo "</h3>";

    echo "<p>";

    echo "<i class='fa-solid fa-lightbulb'></i>";

    echo " Explain the concept clearly with a suitable example and mention its practical use in web development.";

    echo "</p>";

    echo "</div>";

    $i++;

}

?>


</div>


<!-- Back Button -->

<div class="back">

<a href="interview_questions.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Job Profiles

</a>

</div>


</body>

</html>