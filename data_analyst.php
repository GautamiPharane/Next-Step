<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Analyst Interview Questions</title>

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

.title .data-icon{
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


<!-- Header -->

<header>

<div class="icon">

<i class="fa-solid fa-chart-column"></i>

</div>

<h1>Data Analyst Interview</h1>

<p>Top 50 Important Interview Questions</p>

</header>


<div class="container">


<!-- Title -->

<div class="title">

<div class="data-icon">

<i class="fa-solid fa-chart-line"></i>

</div>

<h2>Top 50 Data Analyst Interview Questions</h2>

<p>
Important Data Analyst questions for Freshers and Experienced Candidates
</p>

</div>


<?php

$questions = [

"What is Data Analysis?",

"What is a Data Analyst?",

"What are the responsibilities of a Data Analyst?",

"What is the difference between Data Analyst and Data Scientist?",

"What is Structured Data?",

"What is Unstructured Data?",

"What is Semi-Structured Data?",

"What is Data Cleaning?",

"What is Data Preprocessing?",

"What is Data Visualization?",

"What is Exploratory Data Analysis (EDA)?",

"What is Descriptive Analysis?",

"What is Predictive Analysis?",

"What is Prescriptive Analysis?",

"What is a Dataset?",

"What is a Data Point?",

"What is a Variable?",

"What is Mean?",

"What is Median?",

"What is Mode?",

"What is Standard Deviation?",

"What is Variance?",

"What is Correlation?",

"What is the difference between Correlation and Causation?",

"What is an Outlier?",

"How do you handle missing values?",

"What is Data Validation?",

"What is SQL?",

"What is a Database?",

"What is DBMS?",

"What is a Primary Key?",

"What is a Foreign Key?",

"What is SQL JOIN?",

"What is INNER JOIN?",

"What is LEFT JOIN?",

"What is GROUP BY in SQL?",

"What is ORDER BY in SQL?",

"What is WHERE clause?",

"What is HAVING clause?",

"What is a Subquery?",

"What is Excel?",

"What is VLOOKUP in Excel?",

"What is Pivot Table?",

"What is Power BI?",

"What is Tableau?",

"What is a Dashboard?",

"What is KPI?",

"What is Data Reporting?",

"What is Data Storytelling?",

"How do you explain your Data Analysis project in an interview?"

];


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

Explain the concept clearly with a suitable example and mention its practical use in Data Analysis.

</p>

</div>

<?php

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