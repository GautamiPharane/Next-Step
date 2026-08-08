<?php

require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include("connection.php");

$sql = "SELECT * FROM personal_info ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    die("No Resume Data Found!");
}

$row = mysqli_fetch_assoc($result);

$html = '

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:14px;
    color:#333;
    line-height:1.6;
    margin:25px;
    background:#ffffff;
}

/*==========================
        HEADER
==========================*/

.resume-header{
    background:#0B3D91;
    color:#fff;
    text-align:center;
    padding:25px;
    border-radius:8px;
}

.resume-header h1{
    font-size:30px;
    margin-bottom:8px;
}

.resume-header p{
    font-size:14px;
}

/*==========================
        SECTION
==========================*/

.section{
    margin-top:25px;
}

.section-title{
    background:#0B3D91;
    color:#fff;
    padding:8px 15px;
    font-size:18px;
    border-radius:5px;
    margin-bottom:12px;
}

/*==========================
        TABLE
==========================*/

.info-table{
    width:100%;
    border-collapse:collapse;
}

.info-table td{
    border:1px solid #ddd;
    padding:10px;
}

.label{
    width:180px;
    font-weight:bold;
    background:#f1f5f9;
}

/*==========================
        TEXT
==========================*/

p{
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="resume-header">

<h1>'.$row['full_name'].'</h1>

<p>
'.$row['email'].' |
'.$row['mobile'].' |
'.$row['address'].'
</p>

</div><!--==========================
        CAREER OBJECTIVE
===========================-->

<div class="section">

<h2 class="section-title">
Career Objective
</h2>

<p>
'.$row['objective'].'
</p>

</div>

<!--==========================
    PERSONAL INFORMATION
===========================-->

<div class="section">

<h2 class="section-title">
Personal Information
</h2>

<table class="info-table">

<tr>
<td class="label">Full Name</td>
<td>'.$row['full_name'].'</td>
</tr>

<tr>
<td class="label">Email</td>
<td>'.$row['email'].'</td>
</tr>

<tr>
<td class="label">Mobile</td>
<td>'.$row['mobile'].'</td>
</tr>

<tr>
<td class="label">Address</td>
<td>'.$row['address'].'</td>
</tr>

</table>

</div>

<!--==========================
        EDUCATION
===========================-->

<div class="section">

<h2 class="section-title">
Education
</h2>

<table class="info-table">

<tr>
<td class="label">College</td>
<td>'.$row['college'].'</td>
</tr>

<tr>
<td class="label">Course</td>
<td>'.$row['course'].'</td>
</tr>

<tr>
<td class="label">Branch</td>
<td>'.$row['branch'].'</td>
</tr>

<tr>
<td class="label">Passing Year</td>
<td>'.$row['passing_year'].'</td>
</tr>

<tr>
<td class="label">Percentage / CGPA</td>
<td>'.$row['percentage'].'</td>
</tr>

</table>

</div><!--==========================
            SKILLS
===========================-->

<div class="section">

<h2 class="section-title">
Skills
</h2>

<table class="info-table">

<tr>
<td class="label">Technical Skills</td>
<td>'.$row['technical_skills'].'</td>
</tr>

<tr>
<td class="label">Soft Skills</td>
<td>'.$row['soft_skills'].'</td>
</tr>

</table>

</div>

<!--==========================
            PROJECTS
===========================-->

<div class="section">

<h2 class="section-title">
Projects
</h2>

<table class="info-table">

<tr>
<td class="label">Project Title</td>
<td>'.$row['project_title'].'</td>
</tr>

<tr>
<td class="label">Technology</td>
<td>'.$row['technology'].'</td>
</tr>

<tr>
<td class="label">Project Description</td>
<td>'.$row['project_description'].'</td>
</tr>

</table>

</div>

<!--==========================
          EXPERIENCE
===========================-->

<div class="section">

<h2 class="section-title">
Experience
</h2>

<table class="info-table">

<tr>
<td class="label">Company</td>
<td>'.$row['company'].'</td>
</tr>

<tr>
<td class="label">Job Role</td>
<td>'.$row['job_role'].'</td>
</tr>

<tr>
<td class="label">Duration</td>
<td>'.$row['duration'].'</td>
</tr>

<tr>
<td class="label">Experience Details</td>
<td>'.$row['experience'].'</td>
</tr>

</table>

</div><!--==========================
        CERTIFICATES
===========================-->

<div class="section">

<h2 class="section-title">
Certificates
</h2>

<table class="info-table">

<tr>
<td class="label">Certificate Name</td>
<td>'.$row['certificate_name'].'</td>
</tr>

</table>

</div>

<!--==========================
        ACHIEVEMENTS
===========================-->

<div class="section">

<h2 class="section-title">
Achievements
</h2>

<table class="info-table">

<tr>
<td class="label">Achievements</td>
<td>'.$row['achievement'].'</td>
</tr>

</table>

</div>

<!--==========================
        LANGUAGES
===========================-->

<div class="section">

<h2 class="section-title">
Languages
</h2>

<table class="info-table">

<tr>
<td class="label">Languages Known</td>
<td>'.$row['language'].'</td>
</tr>

</table>

</div>

<!--==========================
        HOBBIES
===========================-->

<div class="section">

<h2 class="section-title">
Hobbies
</h2>

<table class="info-table">

<tr>
<td class="label">Hobbies</td>
<td>'.$row['hobbies'].'</td>
</tr>

</table>

</div>

</body>

</html>

';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("Resume.pdf", array("Attachment" => true));

exit;

?>