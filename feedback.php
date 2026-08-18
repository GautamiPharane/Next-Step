<?php

include "connection.php";

if(isset($_POST['submit']))
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO feedback(name,email,rating,message)
            VALUES('$name','$email','$rating','$message')";

    if(mysqli_query($conn, $sql))
    {
        header("Location: thank you.php");
        exit();
    }
    else
    {
        $error = "Something went wrong. Please try again.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Feedback | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

/* =========================
   RESET
========================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f7fb;
    color:#0f172a;
    padding-top:90px;
}


/* =========================
   HEADER
========================= */

header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:90px;
    background:#050505;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 6%;
    z-index:1000;
    box-shadow:0 5px 25px rgba(0,0,0,.35);
}

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:62px;
    height:62px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #2563eb;
    margin-right:14px;
}

.logo h2{
    color:#fff;
    font-size:27px;
    letter-spacing:1px;
}

.logo p{
    color:#94a3b8;
    font-size:12px;
    margin-top:4px;
}


/* =========================
   NAVIGATION
========================= */

nav ul{
    display:flex;
    align-items:center;
    list-style:none;
    gap:30px;
}

nav ul li a{
    color:#e5e7eb;
    text-decoration:none;
    font-size:15px;
    font-weight:600;
    position:relative;
    padding:8px 0;
    transition:.3s;
}

nav ul li a::after{
    content:"";
    position:absolute;
    left:0;
    bottom:0;
    width:0;
    height:2px;
    background:#2563eb;
    transition:.3s;
}

nav ul li a:hover,
nav ul li a.active{
    color:#3b82f6;
}

nav ul li a:hover::after,
nav ul li a.active::after{
    width:100%;
}
.feedback-title{
    text-align:center;
    padding:25px 20px 15px;
    background:#f4f7fb;
}

.title-icon{
    width:45px;
    height:45px;
    margin:0 auto 8px;
    background:#2563eb;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

.feedback-title h1{
    font-size:28px;
    color:#0f172a;
    margin-bottom:5px;
}

.feedback-title p{
    color:#64748b;
    font-size:14px;
    margin:0;
}

/* =========================
   MAIN SECTION
========================= */

.feedback-section{
    padding:70px 7%;
}

.feedback-wrapper{
    max-width:1150px;
    margin:auto;

    display:grid;
    grid-template-columns:360px 1fr;

    background:#fff;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 15px 45px rgba(15,23,42,.10);
}


/* =========================
   LEFT INFO
========================= */

.feedback-info{
    background:#0f172a;
    color:white;
    padding:45px 35px;
}

.feedback-info h2{
    font-size:28px;
    margin-bottom:18px;
}

.feedback-info > p{
    color:#cbd5e1;
    line-height:27px;
    margin-bottom:35px;
}

.info-item{
    display:flex;
    align-items:flex-start;
    gap:15px;
    margin-bottom:25px;
}

.info-icon{
    min-width:45px;
    height:45px;

    border-radius:10px;

    background:#2563eb;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:18px;
}

.info-item h4{
    margin-bottom:5px;
    font-size:15px;
}

.info-item p{
    color:#94a3b8;
    font-size:13px;
}


/* =========================
   FORM
========================= */

.feedback-form{
    padding:45px;
}

.feedback-form h2{
    color:#0f172a;
    font-size:28px;
    margin-bottom:8px;
}

.form-subtitle{
    color:#64748b;
    margin-bottom:30px;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;
    font-size:14px;
    font-weight:bold;
    color:#334155;
    margin-bottom:8px;
}

.input-box{
    position:relative;
}

.input-box i{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#64748b;
}

.input-box input,
.input-box select,
.input-box textarea{

    width:100%;

    border:1px solid #dbe2ea;

    border-radius:10px;

    padding:13px 15px 13px 45px;

    font-size:15px;

    outline:none;

    background:#f8fafc;

    transition:.3s;
}

.input-box textarea{
    height:140px;
    resize:none;
    padding-top:15px;
}

.input-box textarea + i{
    top:22px;
}

.input-box input:focus,
.input-box select:focus,
.input-box textarea:focus{
    border-color:#2563eb;

    background:#fff;

    box-shadow:0 0 0 4px rgba(37,99,235,.08);
}


/* =========================
   RATING
========================= */

.rating-title{
    font-size:14px;
    font-weight:bold;
    color:#334155;
    margin-bottom:10px;
}

.rating{
    display:flex;
    flex-direction:row-reverse;
    justify-content:flex-end;
    gap:6px;
}

.rating input{
    display:none;
}

.rating label{
    font-size:30px;
    color:#cbd5e1;
    cursor:pointer;
    transition:.2s;
}

.rating label:hover,
.rating label:hover ~ label,
.rating input:checked ~ label{
    color:#f59e0b;
}


/* =========================
   SUBMIT BUTTON
========================= */

.submit-btn{
    width:100%;

    border:none;

    padding:15px;

    border-radius:10px;

    background:#2563eb;

    color:white;

    font-size:16px;

    font-weight:bold;

    cursor:pointer;

    transition:.3s;

    box-shadow:0 8px 20px rgba(37,99,235,.20);
}

.submit-btn i{
    margin-right:8px;
}

.submit-btn:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(37,99,235,.30);
}


/* =========================
   ERROR
========================= */

.error-message{
    background:#fee2e2;
    color:#b91c1c;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
}


/* =========================
   FOOTER
========================= */

footer{
    background:#050505;
    color:#fff;
    padding:65px 7% 25px;
}

.footer-container{
    max-width:1200px;
    margin:auto;

    display:grid;
    grid-template-columns:1.3fr 1fr 1fr;

    gap:50px;

    margin-bottom:35px;
}

.footer-box h2{
    color:#3b82f6;
    font-size:25px;
    margin-bottom:15px;
}

.footer-box h3{
    font-size:17px;
    margin-bottom:18px;
}

.footer-box p{
    color:#94a3b8;
    line-height:28px;
    font-size:14px;
}

.footer-box a{
    display:block;
    color:#94a3b8;
    text-decoration:none;
    margin-bottom:11px;
    font-size:14px;
    transition:.3s;
}

.footer-box a:hover{
    color:#3b82f6;
    padding-left:6px;
}

footer hr{
    border:none;
    height:1px;
    background:#1e293b;
    margin:25px 0;
}

.copy{
    text-align:center;
    color:#64748b;
    font-size:13px;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width:1100px){

    header{
        padding:0 25px;
    }

    nav ul{
        gap:18px;
    }

}

@media(max-width:900px){

    header{
        height:auto;
        min-height:90px;
        flex-direction:column;
        padding:15px;
    }

    body{
        padding-top:125px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
        margin-top:12px;
    }

    .feedback-wrapper{
		max-width:1000px;
		margin:auto;
		display:grid;
        grid-template-columns:320px 1fr;
		backgrround:#fff;
		border-radius:20px;
		overflow:hidden;
		box-shadow:0 15px 45px rega(15,23,42,.10);
    }

    .feedback-info{
        text-align:center;
    }

    .info-item{
        justify-content:center;
        text-align:left;
    }

    .footer-container{
        grid-template-columns:1fr 1fr;
    }

}

@media(max-width:600px){

    .logo h2{
        font-size:23px;
    }

    .logo img{
        width:52px;
        height:52px;
    }

    nav ul{
        gap:10px 18px;
    }

    nav ul li a{
        font-size:13px;
    }

    .feedback-hero{
        min-height:250px;
        padding:40px 15px;
    }

    .feedback-hero h1{
        font-size:32px;
    }

    .feedback-hero p{
        font-size:14px;
        line-height:23px;
    }

    .feedback-section{
        padding:35px 15px;
    }

    .feedback-info,
    .feedback-form{
        padding:30px 22px;
    }

    .form-row{
        grid-template-columns:1fr;
        gap:0;
    }

    .footer-container{
        grid-template-columns:1fr;
        text-align:center;
    }

}

</style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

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
                <a href="resume-builder.php">Resume Builder</a>
            </li>

            <li>
                <a href="interview.php">Interview Practice</a>
            </li>

            <li>
                <a href="feedback.php" class="active">Feedback</a>
            </li>

            <li><a href="logout.php">Logout</a></li>

        </ul>

    </nav>

</header>


<!-- =========================
     HERO
========================= -->

<section class="feedback-title">

    <div class="title-content">

        <div class="title-icon">
            <img src="icon/feedback.png" width="50">
        </div>

        <h1>We Value Your Feedback</h1>

        <p>
            Your experience matters to us. Share your thoughts and help
            NEXT STEP create a better career guidance experience.
        </p>

    </div>

</section>


<!-- =========================
     FEEDBACK SECTION
========================= -->

<section class="feedback-section">

    <div class="feedback-wrapper">


        <!-- LEFT SIDE -->

        <div class="feedback-info">

            <h2>Let's Hear From You</h2>

            <p>
                Your feedback helps us understand what works,
                what can be improved, and how we can make
                NEXT STEP more useful for students and career seekers.
            </p>


            <div class="info-item">

                <div class="info-icon">
                    <i class="fa-solid fa-star"></i>
                </div>

                <div>
                    <h4>Share Your Experience</h4>
                    <p>Tell us about your experience with NEXT STEP.</p>
                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <div>
                    <h4>Suggest Improvements</h4>
                    <p>Your suggestions help us improve our platform.</p>
                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <h4>Help Other Students</h4>
                    <p>Your feedback can make the platform better for everyone.</p>
                </div>

            </div>

        </div>


        <!-- RIGHT SIDE FORM -->

        <div class="feedback-form">

            <h2>Share Your Feedback</h2>

            <p class="form-subtitle">
                Please take a moment to tell us what you think.
            </p>


            <?php

            if(isset($error))
            {
                echo '<div class="error-message">
                        '.$error.'
                      </div>';
            }

            ?>


            <form action="" method="post">


                <div class="form-row">


                    <div class="form-group">

                        <label>Full Name</label>

                        <div class="input-box">

                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                name="name"
                                placeholder="Enter your full name"
                                required
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label>Email Address</label>

                        <div class="input-box">

                            <i class="fa-solid fa-envelope"></i>

          
<input type="email"
name="email"
pattern="[a-zA-Z0-9.%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
placeholder="Enter your email"
required 
title="enter a vaild email address">

                        </div>

                    </div>


                </div>


                <!-- RATING -->

                <div class="form-group">

                    <div class="rating-title">
                        How would you rate NEXT STEP?
                    </div>

                    <div class="rating">

                        <input type="radio" id="star5"
                        name="rating" value="5" required>

                        <label for="star5">★</label>


                        <input type="radio" id="star4"
                        name="rating" value="4">

                        <label for="star4">★</label>


                        <input type="radio" id="star3"
                        name="rating" value="3">

                        <label for="star3">★</label>


                        <input type="radio" id="star2"
                        name="rating" value="2">

                        <label for="star2">★</label>


                        <input type="radio" id="star1"
                        name="rating" value="1">

                        <label for="star1">★</label>

                    </div>

                </div>


                <!-- MESSAGE -->

                <div class="form-group">

                    <label>Your Feedback</label>

                    <div class="input-box">

                        <i class="fa-solid fa-message"></i>

                        <textarea
                            name="message"
                            placeholder="Write your feedback here..."
                            required
                        ></textarea>

                    </div>

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    name="submit"
                    class="submit-btn"
                >

                    <i class="fa-solid fa-paper-plane"></i>

                    Submit Feedback

                </button>


            </form>

        </div>

    </div>

</section>


<!-- =========================
     FOOTER
========================= -->

<footer>

    <div class="footer-container">


        <div class="footer-box">

            <h2>NEXT STEP</h2>

            <p>
                Your Journey to a Successful Career Starts Here.
                Explore careers, prepare for interviews and build
                your professional future with confidence.
            </p>

        </div>


        <div class="footer-box">

            <h3>Quick Links</h3>

            <a href="home.php">Home</a>

            <a href="career.php">Career</a>

            <a href="company.php">Company</a>

            <a href="resume-builder.php">Resume Builder</a>

            <a href="interview.php">Interview Practice</a>

            <a href="feedback.php">Feedback</a>

        </div>


        <div class="footer-box">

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


    <hr>


    <p class="copy">

        Copyright © 2026 NEXT STEP | All Rights Reserved.

    </p>

</footer>


</body>

</html>