<?php



require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include "connection.php";

$sql="SELECT * FROM personal_info ORDER BY id DESC LIMIT 1";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$html='

<h1 style="text-align:center;color:#0B3D91;">Resume</h1>

<hr><?php

require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include "connection.php";

$sql="SELECT * FROM personal_info ORDER BY id DESC LIMIT 1";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$html='

<h1 style="text-align:center;color:#0B3D91;">Resume</h1>

<hr>

<h2>'.$row['full_name'].'</h2>

<p><b>Email :</b> '.$row['email'].'</p>

<p><b>Mobile :</b> '.$row['mobile'].'</p>

<p><b>Address :</b> '.$row['address'].'</p>

<h3>Career Objective</h3>

<p>'.$row['objective'].'</p>

<h3>Education</h3>

<p>'.$row['college'].'</p>

<p>'.$row['course'].'</p>

<p>'.$row['branch'].'</p>

<p>'.$row['passing_year'].'</p>

<p>'.$row['percentage'].'</p>

<h3>Skills</h3>

<p>'.$row['technical_skills'].'</p>

<p>'.$row['soft_skills'].'</p>

<h3>Projects</h3>

<p>'.$row['project_title'].'</p>

<p>'.$row['technology'].'</p>

<p>'.$row['project_description'].'</p>

<h3>Experience</h3>

<p>'.$row['company'].'</p>

<p>'.$row['job_role'].'</p>

<p>'.$row['duration'].'</p>

<p>'.$row['experience'].'</p>

<h3>Certificates</h3>

<p>'.$row['certificate_name'].'</p>

<h3>Achievements</h3>

<p>'.$row['achievement'].'</p>

<h3>Languages</h3>

<p>'.$row['language'].'</p>

<h3>Hobbies</h3>

<p>'.$row['hobbies'].'</p>

';

$dompdf=new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("Resume.pdf",array("Attachment"=>1));

?>
<html>
<style>
/*==============================
        HEADER
==============================*/

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    padding-top:90px;
}

/* Header */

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
    z-index:1000;
    box-shadow:0 5px 20px rgba(0,0,0,.5);
}

/* Logo */

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:70px;
    height:70px;
    border-radius:50%;
    margin-right:15px;
    object-fit:cover;
    border:2px solid #3b82f6;
}

.logo h2{
    color:#fff;
    font-size:30px;
    margin-bottom:5px;
}

.logo p{
    color:#d1d5db;
    font-size:14px;
}

/* Navigation */

nav ul{
    display:flex;
    list-style:none;
}

nav ul li{
    margin-left:35px;
}

nav ul li a{
    color:#fff;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    position:relative;
    transition:.3s;
}

nav ul li a::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-6px;
    width:0;
    height:2px;
    background:#3b82f6;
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

/*==============================
        FOOTER
==============================*/

footer{
    background:#000;
    color:#fff;
    padding:70px 8% 25px;
}

.footer-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:40px;
    margin-bottom:30px;
}

.footer-box h2{
    color:#3b82f6;
    margin-bottom:15px;
}

.footer-box h3{
    color:#fff;
    margin-bottom:15px;
}

.footer-box p{
    color:#cbd5e1;
    line-height:28px;
}

.footer-box a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:10px;
    transition:.3s;
}

.footer-box a:hover{
    color:#3b82f6;
    padding-left:8px;
}

footer hr{
    border:none;
    height:1px;
    background:#333;
    margin:25px 0;
}

.copy{
    text-align:center;
    color:#94a3b8;
    font-size:15px;
}

/*==============================
        RESPONSIVE
==============================*/

@media(max-width:992px){

    header{
        padding:0 25px;
    }

    nav ul li{
        margin-left:18px;
    }

    .logo h2{
        font-size:25px;
    }

}

@media(max-width:768px){

    header{
        position:relative;
        height:auto;
        flex-direction:column;
        padding:20px;
    }

    body{
        padding-top:0;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
        margin-top:20px;
    }

    nav ul li{
        margin:10px;
    }

    .footer-container{
        text-align:center;
    }
}
</style>
<body>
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

            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="career.php">Career</a></li>
            <li><a href="company.php">Company</a></li>
            <li><a href="resume-builder.php">Resume Builder</a></li>
            <li><a href="interview.php">Interview Practice</a></li>
            <li><a href="feedback.php">Feedback</a></li>

        </ul>

    </nav>

</header>
<footer>

    <div class="footer-container">

        <div class="footer-box">

            <h2>NEXT STEP</h2>

            <p>
                Your Journey to a Successful Career Starts Here.
            </p>

        </div>

        <div class="footer-box">

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>
            <a href="career.php">Career</a>
            <a href="company.php">Company</a>
            <a href="resume-builder.php">Resume Builder</a>
            <a href="interview.php">Interview Practice</a>
            <a href="feedback.php">Feedback</a>

        </div>

        <div class="footer-box">

            <h3>Contact</h3>

            <p>Email : nextstep@gmail.com</p>

            <p>Kolhapur, Maharashtra</p>

        </div>

    </div>

    <hr>

    <p class="copy">
        Copyright © 2026 NEXT STEP | All Rights Reserved.
    </p>

</footer>
</body>
</html>

<h2>'.$row['full_name'].'</h2>

<p><b>Email :</b> '.$row['email'].'</p>

<p><b>Mobile :</b> '.$row['mobile'].'</p>

<p><b>Address :</b> '.$row['address'].'</p>

<h3>Career Objective</h3>

<p>'.$row['objective'].'</p>

<h3>Education</h3>

<p>'.$row['college'].'</p>

<p>'.$row['course'].'</p>

<p>'.$row['branch'].'</p>

<p>'.$row['passing_year'].'</p>

<p>'.$row['percentage'].'</p>

<h3>Skills</h3>

<p>'.$row['technical_skills'].'</p>

<p>'.$row['soft_skills'].'</p>

<h3>Projects</h3>

<p>'.$row['project_title'].'</p>

<p>'.$row['technology'].'</p>

<p>'.$row['project_description'].'</p>

<h3>Experience</h3>

<p>'.$row['company'].'</p>

<p>'.$row['job_role'].'</p>

<p>'.$row['duration'].'</p>

<p>'.$row['experience'].'</p>

<h3>Certificates</h3>

<p>'.$row['certificate_name'].'</p>

<h3>Achievements</h3>

<p>'.$row['achievement'].'</p>

<h3>Languages</h3>

<p>'.$row['language'].'</p>

<h3>Hobbies</h3>

<p>'.$row['hobbies'].'</p>

';

$dompdf=new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("Resume.pdf",array("Attachment"=>1));

?>