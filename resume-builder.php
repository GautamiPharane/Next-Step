<?php

include "connection.php";

if (isset($_POST['submit'])) {

    $name = $_POST['name'] ?? '';
    $father = $_POST['father'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $email = $_POST['email'] ?? '';
    $linkedin = $_POST['linkedin'] ?? '';
    $github = $_POST['github'] ?? '';
    $address = $_POST['address'] ?? '';

    $college = $_POST['college'] ?? '';
    $course = $_POST['course'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $passing_year = $_POST['passing_year'] ?? '';
    $percentage = $_POST['percentage'] ?? '';

    $technical_skills = $_POST['technical_skills'] ?? '';
    $soft_skills = $_POST['soft_skills'] ?? '';

    $project_title = $_POST['project_title'] ?? '';
    $technology = $_POST['technology'] ?? '';
    $project_description = $_POST['project_description'] ?? '';

    $company = $_POST['company'] ?? '';
    $job_role = $_POST['job_role'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $experience = $_POST['experience'] ?? '';

    $certificate_name = $_POST['certificate_name'] ?? '';

    $achievement = $_POST['achievement'] ?? '';
    $language = $_POST['language'] ?? '';
    $hobbies = $_POST['hobbies'] ?? '';
    $objective = $_POST['objective'] ?? '';


    /* ==========================
       PHOTO UPLOAD
    ========================== */

    $photo = "";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {

        $photo = basename($_FILES['photo']['name']);

        if (!is_dir("images")) {
            mkdir("images", 0777, true);
        }

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "images/" . $photo
        );
    }


    /* ==========================
       CERTIFICATE UPLOAD
    ========================== */

    $certificate = "";

    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {

        $certificate = basename($_FILES['certificate']['name']);

        if (!is_dir("certificate")) {
            mkdir("certificate", 0777, true);
        }

        move_uploaded_file(
            $_FILES['certificate']['tmp_name'],
            "certificate/" . $certificate
        );
    }


    /* ==========================
       INSERT DATA
    ========================== */

    $sql = "INSERT INTO personal_info
    (
        photo,
        full_name,
        father_name,
        dob,
        gender,
        mobile,
        email,
        address,
        linkedin,
        github,
        college,
        course,
        branch,
        passing_year,
        percentage,
        technical_skills,
        soft_skills,
        project_title,
        technology,
        project_description,
        company,
        job_role,
        duration,
        experience,
        certificate_name,
        certificate,
        achievement,
        language,
        hobbies,
        objective
    )
    VALUES
    (
        '$photo',
        '$name',
        '$father',
        '$dob',
        '$gender',
        '$mobile',
        '$email',
        '$address',
        '$linkedin',
        '$github',
        '$college',
        '$course',
        '$branch',
        '$passing_year',
        '$percentage',
        '$technical_skills',
        '$soft_skills',
        '$project_title',
        '$technology',
        '$project_description',
        '$company',
        '$job_role',
        '$duration',
        '$experience',
        '$certificate_name',
        '$certificate',
        '$achievement',
        '$language',
        '$hobbies',
        '$objective'
    )";


    if (mysqli_query($conn, $sql)) {

        echo "<script>
                alert('Resume Created Successfully');
                window.location='resume.php';
              </script>";

        exit();

    } else {

        echo "<script>
                alert('Database Error: " . addslashes(mysqli_error($conn)) . "');
              </script>";
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Next Step | Resume Builder</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">


<style>

/* =========================
   RESET
========================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}


header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:90px;
    background:#000;      /* Black Header */
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 70px;
    z-index:9999;
    box-shadow:0 5px 20px rgba(0,0,0,.5);
}

/* Body 
body{
    padding-top:90px;
}

/* Logo */

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:80px;        
    height:80px;
    border-radius:50%;
    margin-right:15px;
}

.logo h2{
    color:#fff;
    font-size:34px;
    font-weight:bold;
}

.logo p{
    color:#d1d5db;
    font-size:15px;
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
    text-decoration:none;
    color:white;          /* White Menu */
    font-size:17px;
    font-weight:600;
    transition:.3s;
    padding-bottom:5px;
}

nav ul li a:hover{
    color:#3b82f6;
    border-bottom:2px solid #3b82f6;
}

/* =========================
   HERO
========================= */

.hero {
    background: linear-gradient(
        135deg,
        #0f172a,
        #172554,
        #1d4ed8
    );

    padding: 65px 7% 80px;

    position: relative;
    overflow: hidden;
}


.hero-content {
    max-width: 1150px;
    margin: auto;

    position: relative;
    z-index: 2;
}


.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    background: rgba(255,255,255,0.1);

    border: 1px solid rgba(255,255,255,0.15);

    padding: 9px 16px;

    border-radius: 30px;

    color: #bfdbfe;

    font-size: 13px;
    font-weight: 600;

    margin-bottom: 20px;
}


.hero h1 {
    color: white;

    font-size: 48px;

    max-width: 720px;

    line-height: 1.15;

    font-weight: 800;
}


.hero h1 span {
    color: #60a5fa;
}


.hero p {
    color: #cbd5e1;

    max-width: 650px;

    line-height: 1.7;

    margin-top: 18px;

    font-size: 16px;
}


.hero-stats {
    display: flex;
    gap: 35px;

    margin-top: 30px;
}


.hero-stat {
    display: flex;
    align-items: center;
    gap: 9px;

    color: #e2e8f0;

    font-size: 13px;
}


.hero-stat i {
    color: #60a5fa;
}


/* =========================
   MAIN CONTAINER
========================= */

.container {
    width: 92%;
    max-width: 1150px;

    margin: -35px auto 70px;

    background: white;

    padding: 45px;

    border-radius: 22px;

    position: relative;
    z-index: 5;

    box-shadow:
        0 20px 60px rgba(15, 23, 42, 0.12);
}


/* =========================
   FORM SECTION
========================= */

.form-section {
    margin-bottom: 40px;
}


.section-heading {
    display: flex;
    align-items: center;
    gap: 15px;

    padding-bottom: 18px;

    margin-bottom: 25px;

    border-bottom: 1px solid #e2e8f0;
}


.section-icon {
    min-width: 45px;
    height: 45px;

    border-radius: 12px;

    background: #eff6ff;

    color: #2563eb;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 18px;
}


.section-heading h2 {
    font-size: 22px;
    color: #0f172a;
}


.section-heading p {
    color: #64748b;

    font-size: 13px;

    margin-top: 4px;
}


/* =========================
   ROW
========================= */

.row {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 22px;

    margin-bottom: 22px;
}


.col {
    width: 100%;
}


.full-width {
    grid-column: 1 / -1;
}


/* =========================
   LABEL
========================= */

label {
    display: block;

    font-size: 14px;

    font-weight: 700;

    color: #334155;

    margin-bottom: 9px;
}


/* =========================
   INPUT
========================= */

input,
select,
textarea {
    width: 100%;

    border: 1px solid #dbe3ee;

    border-radius: 11px;

    padding: 14px 16px;

    background: white;

    color: #0f172a;

    font-size: 14px;

    outline: none;

    transition: 0.25s;
}


input {
    height: 52px;
}


textarea {
    min-height: 115px;

    resize: vertical;

    line-height: 1.6;
}


input:focus,
select:focus,
textarea:focus {
    border-color: #2563eb;

    box-shadow:
        0 0 0 4px rgba(37,99,235,0.09);
}


input::placeholder,
textarea::placeholder {
    color: #94a3b8;
}


/* FILE */

input[type="file"] {
    padding: 12px;

    background: #f8fafc;

    cursor: pointer;
}


input[type="file"]::file-selector-button {
    background: #2563eb;

    color: white;

    border: none;

    padding: 8px 13px;

    border-radius: 7px;

    margin-right: 10px;

    cursor: pointer;
}


/* =========================
   DIVIDER
========================= */

.divider {
    height: 1px;

    background: #e2e8f0;

    margin: 10px 0 45px;
}


/* =========================
   FOOTER BUTTON AREA
========================= */

.form-footer {
    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    padding: 22px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;
}


.form-footer p {
    color: #64748b;

    font-size: 13px;

    line-height: 1.6;
}


.form-footer p i {
    color: #2563eb;

    margin-right: 5px;
}


/* =========================
   BUTTON
========================= */

.btn {
    border: none;

    background: #2563eb;

    color: white;

    padding: 15px 30px;

    border-radius: 11px;

    cursor: pointer;

    font-size: 15px;

    font-weight: 700;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    min-width: 190px;

    transition: 0.3s;
}


.btn:hover {
    background: #1d4ed8;

    transform: translateY(-2px);

    box-shadow:
        0 12px 28px rgba(37,99,235,0.30);
}


footer{

background:#0F172A;

padding:70px 8% 20px;

color:white;

}

.footer-container{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:40px;

}

.footer-box h2,
.footer-box h3{

margin-bottom:20px;

}

.footer-box p{

line-height:28px;

color:#CBD5E1;

}

.footer-box a{

display:block;

color:#CBD5E1;

text-decoration:none;

margin:12px 0;

transition:.3s;

}

.footer-box a:hover{

color:#60A5FA;

padding-left:8px;

}

.social{

display:flex;

gap:15px;

margin-top:20px;

}

.social a{

width:45px;

height:45px;

background:#1E293B;

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

font-size:18px;

transition:.3s;

}

.social a:hover{

background:#2563EB;

transform:translateY(-5px);

}

.copyright{

border-top:1px solid rgba(255,255,255,.1);

margin-top:40px;

padding-top:20px;

text-align:center;

color:#CBD5E1;

}



/* =========================
   TABLET
========================= */

@media screen and (max-width: 992px) {

    header {
        padding: 15px 4%;
    }

    nav ul {
        gap: 15px;
    }

    nav ul li a {
        font-size: 12px;
    }

    .hero {
        padding: 55px 5% 70px;
    }

    .hero h1 {
        font-size: 40px;
    }

    .container {
        width: 94%;
        padding: 30px;
    }
}


/* =========================
   MOBILE
========================= */

@media screen and (max-width: 576px) {

    header {
        flex-direction: column;

        gap: 15px;

        padding: 15px;
    }

    nav ul {
        flex-wrap: wrap;

        justify-content: center;

        gap: 12px;
    }

    .hero {
        padding: 45px 20px 65px;
    }

    .hero h1 {
        font-size: 34px;
    }

    .hero p {
        font-size: 14px;
    }

    .hero-stats {
        flex-direction: column;

        gap: 12px;
    }

    .container {
        width: 94%;

        padding: 22px;

        margin-top: -25px;
    }

    .row {
        grid-template-columns: 1fr;
    }

    .form-footer {
        flex-direction: column;

        text-align: center;

        align-items: stretch;
    }

    .btn {
        width: 100%;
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

<img src="image/logo.jpeg" height=90% width=50%>

<div>

<h2>NEXT STEP</h2>

<p>Your Journey to a Successful Career</p>

</div>

</div>

<nav style="text-decoration:none;">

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



<!-- =========================
     HERO
========================= -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-badge">

            

            Professional Resume Builder

        </div>


        <h1>

            Build a Resume That
            <span>Gets Noticed.</span>

        </h1>


        <p>

            Create a professional, job-ready resume by adding
            your education, skills, projects, experience,
            certifications and achievements.

        </p>


        <div class="hero-stats">

            <div class="hero-stat">

                <i class="fa-solid fa-circle-check"></i>

                Professional Format

            </div>


            <div class="hero-stat">

                <i class="fa-solid fa-circle-check"></i>

                Career Ready

            </div>


            <div class="hero-stat">

                <i class="fa-solid fa-circle-check"></i>

                Easy to Create

            </div>

        </div>

    </div>

</section>



<!-- =========================
     FORM CONTAINER
========================= -->

<div class="container">

<form method="post" enctype="multipart/form-data">


<!-- PERSONAL INFORMATION -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
            <img src="icon/user.png" width="50">
			</div>

        <div>

            <h2>Personal Information</h2>

            <p>
                Enter your personal and contact details.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Profile Photo</label>

            <input
                type="file"
                name="photo"
                accept="image/*"
                required
            >

        </div>


        <div class="col">

            <label>Full Name *</label>

            <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                required
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Father's Name</label>

            <input
                type="text"
                name="father"
                placeholder="Enter father's name"
            >

        </div>


        <div class="col">

            <label>Date of Birth</label>

            <input
                type="date"
                name="dob"
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Gender</label>

            <select name="gender">

                <option value="">Select Gender</option>

                <option value="Male">Male</option>

                <option value="Female">Female</option>

                <option value="Other">Other</option>

            </select>

        </div>


        <div class="col">

            <label>Mobile Number</label>

            <input
                type="text"
                name="mobile"
                placeholder="Enter mobile number"
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="example@gmail.com"
            >

        </div>


        <div class="col">

            <label>LinkedIn Profile</label>

            <input
                type="text"
                name="linkedin"
                placeholder="LinkedIn profile URL"
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>GitHub Profile</label>

            <input
                type="text"
                name="github"
                placeholder="GitHub profile URL"
            >

        </div>


        <div class="col">

            <label>Address</label>

            <textarea
                name="address"
                placeholder="Enter your address"
            ></textarea>

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- EDUCATION -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
           <img src="icon/graduation.png" width="50">
        </div>

        <div>

            <h2>Education</h2>

            <p>
                Add your academic qualifications.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>College Name</label>

            <input
                type="text"
                name="college"
                placeholder="Enter college name"
            >

        </div>


        <div class="col">

            <label>Course</label>

            <input
                type="text"
                name="course"
                placeholder="BCA / B.Tech / MCA"
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Branch</label>

            <input
                type="text"
                name="branch"
                placeholder="Computer Science"
            >

        </div>


        <div class="col">

            <label>Passing Year</label>

            <input
                type="number"
                name="passing_year"
                placeholder="2026"
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Percentage / CGPA</label>

            <input
                type="text"
                name="percentage"
                placeholder="85% / 8.5 CGPA"
            >

        </div>

        <div class="col"></div>

    </div>

</section>



<div class="divider"></div>



<!-- SKILLS -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
            <img src="icon/code.png" width="50">
        </div>

        <div>

            <h2>Skills</h2>

            <p>
                Add your technical and soft skills.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Technical Skills</label>

            <textarea
                name="technical_skills"
                placeholder="PHP, MySQL, HTML, CSS, JavaScript..."
            ></textarea>

        </div>


        <div class="col">

            <label>Soft Skills</label>

            <textarea
                name="soft_skills"
                placeholder="Communication, Leadership, Teamwork..."
            ></textarea>

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- PROJECTS -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
           <img src="icon/merge.png" width="50">
        </div>

        <div>

            <h2>Projects</h2>

            <p>
                Showcase your academic and personal projects.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Project Title</label>

            <input
                type="text"
                name="project_title"
                placeholder="Project name"
            >

        </div>


        <div class="col">

            <label>Technology Used</label>

            <input
                type="text"
                name="technology"
                placeholder="PHP, MySQL, HTML, CSS..."
            >

        </div>

    </div>


    <div class="row">

        <div class="col full-width">

            <label>Project Description</label>

            <textarea
                name="project_description"
                placeholder="Describe your project..."
            ></textarea>

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- EXPERIENCE -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
            <img src="icon/office.png" width="50">
        </div>

        <div>

            <h2>Experience / Internship</h2>

            <p>
                Add your professional experience.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Company Name</label>

            <input
                type="text"
                name="company"
                placeholder="Company name"
            >

        </div>


        <div class="col">

            <label>Job Role</label>

            <input
                type="text"
                name="job_role"
                placeholder="Web Developer Intern"
            >

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Duration</label>

            <input
                type="text"
                name="duration"
                placeholder="3 Months"
            >

        </div>


        <div class="col">

            <label>Experience Description</label>

            <textarea
                name="experience"
                placeholder="Describe your responsibilities..."
            ></textarea>

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- CERTIFICATES -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
           <img src="icon/limited.png" width="50">
        </div>

        <div>

            <h2>Certificates</h2>

            <p>
                Add your professional certifications.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Certificate Name</label>

            <input
                type="text"
                name="certificate_name"
                placeholder="Certificate name"
            >

        </div>


        <div class="col">

            <label>Upload Certificate</label>

            <input
                type="file"
                name="certificate"
            >

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- ACHIEVEMENTS -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
            <img src="icon/award.png" width="50">
        </div>

        <div>

            <h2>Achievements</h2>

            <p>
                Add awards and achievements.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col full-width">

            <label>Achievements</label>

            <textarea
                name="achievement"
                placeholder="Enter your achievements..."
            ></textarea>

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- LANGUAGES -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
            <img src="icon/language.png" width="50">
        </div>

        <div>

            <h2>Languages & Hobbies</h2>

            <p>
                Add your languages and interests.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col">

            <label>Languages Known</label>

            <input
                type="text"
                name="language"
                placeholder="English, Marathi, Hindi"
            >

        </div>


        <div class="col">

            <label>Hobbies</label>

            <input
                type="text"
                name="hobbies"
                placeholder="Reading, Sports, Travelling"
            >

        </div>

    </div>

</section>



<div class="divider"></div>



<!-- OBJECTIVE -->

<section class="form-section">

    <div class="section-heading">

        <div class="section-icon">
            <img src="icon/target.png" width="50">
        </div>

        <div>

            <h2>Career Objective</h2>

            <p>
                Write your professional career objective.
            </p>

        </div>

    </div>


    <div class="row">

        <div class="col full-width">

            <label>Career Objective</label>

            <textarea
                name="objective"
                placeholder="Write your career objective..."
            ></textarea>

        </div>

    </div>

</section>



<!-- SUBMIT -->

<div class="form-footer">

    <p>

        <img src="icon/shield resume.png" width="50">

        Your information will be used to create
        your professional resume.

    </p>


    <button
        type="submit"
        name="submit"
        class="btn"
    >

        <img src="icon/pdf resume.png" width="50">

        Generate Resume

    </button>

</div>


</form>

</div>



<!-- FOOTER -->

<footer>

<div class="footer-container">

<div class="footer-box">

<h2>Next Step</h2>


<p>Your Journey to a Successful Career Starts Here.</P>
</div>

<div class="footer-box">

<h3>Quick Links</h3>

<a href="home.php">Home</a>

<a href="career.php">Career</a>

<a href="company.php">Company</a>

<a href="resume.php">Resume Builder</a>

<a href="interview.php">Interview</a>

<a href="feedback.php">Feedback</a>

</div>

<div class="footer-box">

<h3>Contact</h3>

<p>Email : nextstep@gmail.com</p>

<p>Phone : +91 9876543210</p>

<p>India</p>

</div>

<div class="footer-box">


</div>

</div>

</div>

<div class="copyright">

© 2026 Next Step | All Rights Reserved.

</div>

</footer>

<!-- Scroll Button -->

<a href="#" class="top-btn">

<i class="fas fa-arrow-up"></i>

</a>

</body>

</html>