
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Thank You | NEXT STEP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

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

    box-shadow:0 5px 20px rgba(0,0,0,.35);
}


/* LOGO */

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


/* NAVIGATION */

nav ul{
    display:flex;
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

nav ul li a:hover{
    color:#3b82f6;
}

nav ul li a:hover::after{
    width:100%;
}


/* =========================
   THANK YOU SECTION
========================= */

.thankyou-section{

    min-height:calc(100vh - 90px);

    display:flex;

    align-items:center;

    justify-content:center;

    padding:40px 20px;
}


.thankyou-card{

    width:100%;

    max-width:650px;

    background:#fff;

    text-align:center;

    padding:50px 40px;

    border-radius:20px;

    box-shadow:
    0 15px 45px rgba(15,23,42,.10);

    border:1px solid #e5e7eb;
}


/* SUCCESS ICON */

.success-icon{

    width:85px;
    height:85px;

    margin:0 auto 20px;

    border-radius:50%;

    background:#2563eb;

    color:#fff;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:38px;

    box-shadow:
    0 10px 25px rgba(37,99,235,.25);
}


/* HEADING */

.thankyou-card h1{

    font-size:38px;

    color:#0f172a;

    margin-bottom:12px;
}


/* TEXT */

.thankyou-card p{

    color:#64748b;

    font-size:16px;

    line-height:27px;

    max-width:520px;

    margin:0 auto 30px;
}


/* BUTTON */

.home-btn{

    display:inline-flex;

    align-items:center;

    gap:9px;

    padding:13px 25px;

    background:#2563eb;

    color:white;

    text-decoration:none;

    border-radius:9px;

    font-size:15px;

    font-weight:bold;

    transition:.3s;
}

.home-btn:hover{

    background:#1d4ed8;

    transform:translateY(-2px);

    box-shadow:
    0 8px 20px rgba(37,99,235,.25);
}


/* SECOND BUTTON */

.feedback-btn{

    display:inline-flex;

    align-items:center;

    gap:9px;

    padding:12px 24px;

    margin-left:10px;

    border:1px solid #2563eb;

    color:#2563eb;

    background:#fff;

    text-decoration:none;

    border-radius:9px;

    font-size:15px;

    font-weight:bold;

    transition:.3s;
}

.feedback-btn:hover{

    background:#eff6ff;
}


/* =========================
   FOOTER
========================= */

footer{

    background:#050505;

    color:#fff;

    padding:25px 7%;

}

.copy{

    text-align:center;

    color:#64748b;

    font-size:13px;

}


/* =========================
   RESPONSIVE
========================= */

@media(max-width:900px){

    header{

        height:auto;

        flex-direction:column;

        padding:15px;

    }

    body{

        padding-top:125px;

    }

    nav ul{

        flex-wrap:wrap;

        justify-content:center;

        gap:15px 20px;

        margin-top:12px;

    }

}


@media(max-width:600px){

    .thankyou-section{

        padding:25px 15px;

    }

    .thankyou-card{

        padding:40px 22px;

    }

    .thankyou-card h1{

        font-size:30px;

    }

    .thankyou-card p{

        font-size:14px;

    }

    .success-icon{

        width:70px;

        height:70px;

        font-size:30px;

    }

    .home-btn,
    .feedback-btn{

        display:flex;

        justify-content:center;

        width:100%;

        margin:8px 0;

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
                <a href="feedback.php">Feedback</a>
            </li>
            <li><a href="logout.php">Logout</a></li>
        </ul>

    </nav>

</header>


<!-- =========================
     THANK YOU
========================= -->

<section class="thankyou-section">

    <div class="thankyou-card">

        <div class="success-icon">

            <i class="fa-solid fa-check"></i>

        </div>


        <h1>Thank You!</h1>


        <p>

            Thank you for sharing your valuable feedback
            with <strong>NEXT STEP</strong>.

            Your feedback helps us improve our platform
            and create a better career guidance experience
            for students.

        </p>


        <a href="index.php" class="home-btn">

            <i class="fa-solid fa-house"></i>

            Back to Home

        </a>


        <a href="feedback.php" class="feedback-btn">

            <i class="fa-solid fa-comment"></i>

            Give Another Feedback

        </a>

    </div>

</section>


<!-- =========================
     FOOTER
========================= -->

<footer>

    <p class="copy">

        Copyright © 2026 NEXT STEP | All Rights Reserved.

    </p>

</footer>


</body>

</html>
