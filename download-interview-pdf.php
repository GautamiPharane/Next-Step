<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

$html = '

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<style>

body{
font-family:DejaVu Sans,sans-serif;
margin:30px;
color:#333;
line-height:1.8;
}

.cover{
text-align:center;
padding-top:120px;
page-break-after:always;
}

.cover h1{
font-size:40px;
color:#0B3D91;
margin-bottom:15px;
}

.cover h2{
font-size:26px;
color:#2563EB;
margin-bottom:20px;
}

.cover p{
font-size:18px;
}

h2{
background:#0B3D91;
color:#fff;
padding:10px;
margin-top:25px;
}

h3{
color:#2563EB;
margin-top:20px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

table,th,td{
border:1px solid #999;
}

th{
background:#2563EB;
color:#fff;
padding:10px;
}

td{
padding:10px;
}

ul{
margin-left:20px;
}

li{
margin:8px 0;
}

.check{
color:green;
font-weight:bold;
}

</style>

</head>

<body>

<div class="cover">

<h1>NEXT STEP</h1>

<h2>Ultimate Placement Preparation Guide</h2>

<p>
AI Career Guidance & Placement Preparation Portal
</p>

<p>
<b>Learn • Practice • Prepare • Get Placed</b>
</p>

</div>

<h2>Placement Preparation Roadmap</h2>

<ul>

<li>Create ATS Friendly Resume</li>

<li>Improve Aptitude Skills</li>

<li>Practice Coding Questions</li>

<li>Prepare Technical Subjects</li>

<li>Prepare HR Interview</li>

<li>Attend Mock Interviews</li>

<li>Research Company</li>

<li>Crack Placement Interview</li>

</ul>

<h2>Resume Preparation</h2>

<h3>Resume Sections</h3>

<ul>

<li>Personal Information</li>

<li>Career Objective</li>

<li>Education</li>

<li>Technical Skills</li>

<li>Projects</li>

<li>Internship</li>

<li>Certifications</li>

<li>Achievements</li>

<li>Languages</li>

<li>Hobbies</li>

</ul>

<h3>Resume Tips</h3>

<ul>

<li>Keep resume one page.</li>

<li>Use professional formatting.</li>

<li>Highlight skills and projects.</li>

<li>Avoid spelling mistakes.</li>

<li>Use ATS friendly keywords.</li>

</ul>

';$html .= '

<h2>HR Interview Preparation</h2>

<h3>Top HR Interview Questions</h3>

<table>

<tr>
<th>No.</th>
<th>Question</th>
</tr>

<tr><td>1</td><td>Tell me about yourself.</td></tr>
<tr><td>2</td><td>Why do you want to join our company?</td></tr>
<tr><td>3</td><td>Why should we hire you?</td></tr>
<tr><td>4</td><td>What are your strengths?</td></tr>
<tr><td>5</td><td>What are your weaknesses?</td></tr>
<tr><td>6</td><td>Where do you see yourself in five years?</td></tr>
<tr><td>7</td><td>Tell us about your biggest achievement.</td></tr>
<tr><td>8</td><td>How do you handle pressure?</td></tr>
<tr><td>9</td><td>Describe a challenging situation you faced.</td></tr>
<tr><td>10</td><td>Do you have any questions for us?</td></tr>

</table>

<h3>HR Interview Tips</h3>

<ul>

<li>Dress professionally.</li>

<li>Maintain eye contact.</li>

<li>Speak confidently.</li>

<li>Be honest in your answers.</li>

<li>Research the company before interview.</li>

<li>Listen carefully before answering.</li>

<li>Keep your answers clear and concise.</li>

</ul>

<h2>Technical Interview Preparation</h2>

<h3>Important Technical Subjects</h3>

<table>

<tr>
<th>Subject</th>
<th>Topics</th>
</tr>

<tr>
<td>Programming</td>
<td>C, C++, Java, PHP</td>
</tr>

<tr>
<td>Web Development</td>
<td>HTML, CSS, JavaScript, Bootstrap</td>
</tr>

<tr>
<td>Database</td>
<td>DBMS, SQL, MySQL</td>
</tr>

<tr>
<td>Object Oriented Programming</td>
<td>Class, Object, Inheritance, Polymorphism</td>
</tr>

<tr>
<td>Operating System</td>
<td>Process, Thread, Deadlock, Scheduling</td>
</tr>

<tr>
<td>Computer Networks</td>
<td>OSI Model, TCP/IP, HTTP, HTTPS</td>
</tr>

<tr>
<td>Software Engineering</td>
<td>SDLC, Agile, Waterfall</td>
</tr>

<tr>
<td>Git & GitHub</td>
<td>Repository, Commit, Push, Pull</td>
</tr>

</table>

<h3>Technical Interview Tips</h3>

<ul>

<li>Revise core subjects regularly.</li>

<li>Understand your final year project thoroughly.</li>

<li>Practice SQL queries.</li>

<li>Prepare programming concepts.</li>

<li>Write clean and optimized code.</li>

<li>Explain your solution step by step.</li>

</ul>

';$html .= '

<h2>Coding Interview Preparation</h2>

<h3>Most Important Coding Topics</h3>

<table>

<tr>
<th>No.</th>
<th>Topic</th>
</tr>

<tr><td>1</td><td>Reverse a String</td></tr>
<tr><td>2</td><td>Palindrome Number</td></tr>
<tr><td>3</td><td>Prime Number</td></tr>
<tr><td>4</td><td>Factorial</td></tr>
<tr><td>5</td><td>Fibonacci Series</td></tr>
<tr><td>6</td><td>Array Operations</td></tr>
<tr><td>7</td><td>Sorting Algorithms</td></tr>
<tr><td>8</td><td>Searching Algorithms</td></tr>
<tr><td>9</td><td>Pattern Programs</td></tr>
<tr><td>10</td><td>Basic SQL Queries</td></tr>

</table>

<h3>Coding Tips</h3>

<ul>

<li>Practice coding every day.</li>

<li>Understand the logic before writing code.</li>

<li>Write clean and readable code.</li>

<li>Optimize your solution.</li>

<li>Test your program with different inputs.</li>

<li>Practice previous placement questions.</li>

</ul>

<h2>Aptitude Preparation</h2>

<h3>Important Aptitude Topics</h3>

<table>

<tr>
<th>No.</th>
<th>Topic</th>
</tr>

<tr><td>1</td><td>Percentage</td></tr>
<tr><td>2</td><td>Profit and Loss</td></tr>
<tr><td>3</td><td>Average</td></tr>
<tr><td>4</td><td>Ratio and Proportion</td></tr>
<tr><td>5</td><td>Simple Interest</td></tr>
<tr><td>6</td><td>Compound Interest</td></tr>
<tr><td>7</td><td>Time and Work</td></tr>
<tr><td>8</td><td>Time, Speed and Distance</td></tr>
<tr><td>9</td><td>Probability</td></tr>
<tr><td>10</td><td>Logical Reasoning</td></tr>
<tr><td>11</td><td>Number Series</td></tr>
<tr><td>12</td><td>Blood Relations</td></tr>
<tr><td>13</td><td>Coding-Decoding</td></tr>
<tr><td>14</td><td>Data Interpretation</td></tr>
<tr><td>15</td><td>Permutation and Combination</td></tr>

</table>

<h3>Aptitude Tips</h3>

<ul>

<li>Remember important formulas.</li>

<li>Improve your calculation speed.</li>

<li>Practice at least 20 questions daily.</li>

<li>Manage your time effectively.</li>

<li>Solve previous year placement papers.</li>

<li>Focus on accuracy first, then speed.</li>

</ul>

';
$html .= '

<h2>Resume Interview Preparation</h2>

<h3>Professional Resume Questions</h3>

<ul>

<li>Walk me through your resume.</li>

<li>Explain your Final Year Project.</li>

<li>Describe your technical skills.</li>

<li>Tell us about your internship experience.</li>

<li>Which project are you most proud of and why?</li>

<li>What certifications have you completed?</li>

<li>What challenges did you face in your project?</li>

<li>How does your resume match this role?</li>

<li>What is your biggest achievement?</li>

<li>Why should we shortlist your resume?</li>

</ul>

<h2>Mock Interview Preparation</h2>

<h3>Industry-Level Mock Interview Questions</h3>

<ul>

<li>Introduce yourself.</li>

<li>Why do you want to join our company?</li>

<li>What makes you different from other candidates?</li>

<li>Tell me about a difficult situation you handled.</li>

<li>Describe your leadership experience.</li>

<li>How do you work in a team?</li>

<li>How do you manage deadlines?</li>

<li>Where do you see yourself in 5 years?</li>

<li>What motivates you?</li>

<li>Do you have any questions for us?</li>

</ul>

<h3>Mock Interview Tips</h3>

<ul>

<li>Maintain eye contact.</li>

<li>Speak confidently.</li>

<li>Answer with real-life examples.</li>

<li>Stay calm and positive.</li>

<li>Listen carefully before answering.</li>

</ul>

<h2>Top MNC Companies</h2>

<table>

<tr>
<th>No.</th>
<th>Company</th>
</tr>

<tr><td>1</td><td>TCS</td></tr>
<tr><td>2</td><td>Infosys</td></tr>
<tr><td>3</td><td>Accenture</td></tr>
<tr><td>4</td><td>Capgemini</td></tr>
<tr><td>5</td><td>Cognizant</td></tr>
<tr><td>6</td><td>Wipro</td></tr>
<tr><td>7</td><td>IBM</td></tr>
<tr><td>8</td><td>HCL Technologies</td></tr>
<tr><td>9</td><td>Deloitte</td></tr>
<tr><td>10</td><td>Tech Mahindra</td></tr>

</table>

<h2>Interview Do''s</h2>

<ul>

<li class="check">✔ Dress professionally.</li>

<li class="check">✔ Reach on time.</li>

<li class="check">✔ Maintain eye contact.</li>

<li class="check">✔ Speak confidently.</li>

<li class="check">✔ Know your resume well.</li>

<li class="check">✔ Be polite and respectful.</li>

<li class="check">✔ Ask meaningful questions.</li>

</ul>

<h2>Interview Dos</h2>

<h2>Interview Donts</h2>

<ul>

<li>✘ Do not provide false information.</li>

<li>✘ Do not interrupt the interviewer.</li>

<li>✘ Do not criticize previous organizations.</li>

<li>✘ Do not panic if you do not know an answer.</li>

<li>✘ Do not use your mobile phone.</li>

<li>✘ Do not give one-word answers.</li>

</ul>

<h2>Final Placement Checklist</h2>

<table>

<tr>
<th>Task</th>
<th>Status</th>
</tr>

<tr><td>Resume Updated</td><td>✔</td></tr>
<tr><td>GitHub Projects Ready</td><td>✔</td></tr>
<tr><td>LinkedIn Updated</td><td>✔</td></tr>
<tr><td>Technical Concepts Revised</td><td>✔</td></tr>
<tr><td>Coding Practice Completed</td><td>✔</td></tr>
<tr><td>Aptitude Completed</td><td>✔</td></tr>
<tr><td>HR Interview Ready</td><td>✔</td></tr>
<tr><td>Mock Interview Completed</td><td>✔</td></tr>
<tr><td>Company Research Done</td><td>✔</td></tr>
<tr><td>Documents Ready</td><td>✔</td></tr>

</table>

';
$html .= '

<br><br>

<div style="text-align:center;">

<h2 style="background:none;color:#0B3D91;">

Thank You

</h2>

<p>

<b>NEXT STEP</b><br>

Your Journey to a Successful Career Starts Here.

</p>

<p>

<b>Learn • Practice • Prepare • Get Placed</b>

</p>

</div>

</body>

</html>

';

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream(
'NEXT_STEP_Ultimate_Placement_Preparation_Guide.pdf',
array(
'Attachment'=>true
)
);

exit;

?>