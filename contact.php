<?php

include("connection.php");

$success = "";
$error = "";

$name = "";
$email = "";
$message = "";


/* ==========================================
   SEND MESSAGE
========================================== */

if (isset($_POST['send_message']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);


    /* CHECK EMPTY FIELDS */

    if ($name == "" || $email == "" || $message == "")
    {
        $error = "Please fill all fields.";
    }


    /* CHECK EMAIL */

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Please enter a valid email address.";
    }


    /* INSERT INTO DATABASE */

    else
    {
        $sql = "INSERT INTO contact_messages
                (name, email, message)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);


        if ($stmt)
        {
            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $message
            );


            if (mysqli_stmt_execute($stmt))
            {
                $success = "Your message has been sent successfully!";

                $name = "";
                $email = "";
                $message = "";
            }
            else
            {
                $error = "Database Error: " . mysqli_stmt_error($stmt);
            }


            mysqli_stmt_close($stmt);
        }
        else
        {
            $error = "SQL Error: " . mysqli_error($conn);
        }
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us - Next Step</title>


<style>

/* ==========================================
   RESET
========================================== */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}


/* ==========================================
   BODY
========================================== */

body{
    font-family:Arial, Helvetica, sans-serif;
    background:#f5f8ff;
    color:#0f172a;
}


/* ==========================================
   HEADER
========================================== */

header{
    width:100%;
    background:#0f172a;

    padding:18px 7%;

    display:flex;
    align-items:center;
    justify-content:space-between;
}


/* LOGO */

.logo{
    text-decoration:none;
    color:white;

    font-size:28px;
    font-weight:800;
}

.logo span{
    color:#2563eb;
}


/* NAVIGATION */

nav{
    display:flex;
    align-items:center;
    gap:25px;
}

nav a{
    text-decoration:none;
    color:white;

    font-size:15px;
    font-weight:600;

    transition:0.3s;
}

nav a:hover{
    color:#60a5fa;
}


/* ==========================================
   PAGE TITLE
========================================== */

.page-title{
    text-align:center;

    padding:55px 20px 35px;
}

.page-title h1{
    font-size:46px;
    font-weight:800;

    color:#0f172a;
}

.page-title p{
    margin-top:10px;

    font-size:17px;

    color:#64748b;
}


/* ==========================================
   CONTACT SECTION
========================================== */

.contact-section{

    width:90%;
    max-width:1100px;

    margin:0 auto 70px;

    display:grid;

    grid-template-columns:0.8fr 1.2fr;

    gap:30px;
}


/* ==========================================
   CONTACT INFORMATION
========================================== */

.contact-info{

    background:white;

    padding:40px;

    border-radius:24px;

    box-shadow:0 15px 40px rgba(15,23,42,0.08);
}

.contact-info h2{

    font-size:30px;

    margin-bottom:15px;
}

.contact-info > p{

    color:#64748b;

    line-height:1.7;

    margin-bottom:30px;
}


/* INFO BOX */

.info-box{

    margin-bottom:25px;
}

.info-box h3{

    font-size:17px;

    margin-bottom:7px;
}

.info-box p{

    color:#64748b;

    line-height:1.6;
}


/* ==========================================
   CONTACT FORM
========================================== */

.contact-form{

    background:white;

    padding:40px;

    border-radius:24px;

    box-shadow:0 15px 40px rgba(15,23,42,0.08);
}

.contact-form h2{

    font-size:30px;

    margin-bottom:25px;
}


/* ==========================================
   SUCCESS MESSAGE
========================================== */

.success{

    background:#dcfce7;

    color:#166534;

    border:1px solid #bbf7d0;

    padding:14px 18px;

    border-radius:10px;

    text-align:center;

    font-weight:600;

    margin-bottom:20px;
}


/* ==========================================
   ERROR MESSAGE
========================================== */

.error{

    background:#fee2e2;

    color:#991b1b;

    border:1px solid #fecaca;

    padding:14px 18px;

    border-radius:10px;

    text-align:center;

    font-weight:600;

    margin-bottom:20px;
}


/* ==========================================
   INPUT BOX
========================================== */

.input-box{

    width:100%;

    margin-bottom:20px;
}


/* INPUT */

.input-box input{

    width:100%;

    height:60px;

    padding:0 18px;

    border:1px solid #d7e0ec;

    border-radius:14px;

    outline:none;

    font-size:16px;

    font-family:Arial, Helvetica, sans-serif;

    transition:0.3s;
}


/* TEXTAREA */

.input-box textarea{

    width:100%;

    height:160px;

    padding:18px;

    border:1px solid #d7e0ec;

    border-radius:14px;

    outline:none;

    resize:none;

    font-size:16px;

    font-family:Arial, Helvetica, sans-serif;

    transition:0.3s;
}


/* FOCUS */

.input-box input:focus,
.input-box textarea:focus{

    border-color:#2563eb;

    box-shadow:0 0 0 4px rgba(37,99,235,0.10);
}


/* ==========================================
   BUTTON
========================================== */

.submit-area{

    text-align:center;

    margin-top:10px;
}


button[type="submit"]{

    border:none;

    outline:none;

    cursor:pointer;

    background:#2563eb;

    color:white;

    padding:16px 45px;

    border-radius:40px;

    font-size:17px;

    font-weight:700;

    min-width:200px;

    transition:0.3s;
}


button[type="submit"]:hover{

    background:#1d4ed8;

    transform:translateY(-3px);

    box-shadow:0 10px 25px rgba(37,99,235,0.25);
}


button[type="submit"]:active{

    transform:translateY(0);
}


/* ==========================================
   FOOTER
========================================== */

footer{

    background:#0f172a;

    color:white;

    text-align:center;

    padding:25px 20px;
}

footer p{

    color:#cbd5e1;

    font-size:14px;
}

footer span{

    color:#60a5fa;
}


/* ==========================================
   TABLET
========================================== */

@media screen and (max-width:992px){

    header{

        padding:18px 4%;
    }

    nav{

        gap:14px;
    }

    nav a{

        font-size:13px;
    }


    .contact-section{

        grid-template-columns:1fr;

        width:90%;
    }

}


/* ==========================================
   MOBILE
========================================== */

@media screen and (max-width:576px){

    header{

        flex-direction:column;

        gap:15px;

        padding:18px 15px;
    }


    nav{

        flex-wrap:wrap;

        justify-content:center;

        gap:10px;
    }


    nav a{

        font-size:12px;
    }


    .page-title{

        padding:40px 15px 25px;
    }


    .page-title h1{

        font-size:36px;
    }


    .page-title p{

        font-size:15px;
    }


    .contact-section{

        width:92%;

        gap:20px;
    }


    .contact-info{

        padding:28px 22px;
    }


    .contact-form{

        padding:28px 20px;
    }


    .contact-info h2,
    .contact-form h2{

        font-size:25px;
    }


    button[type="submit"]{

        width:100%;
    }

}

</style>

</head>


<body>


<!-- ==========================================
     HEADER
========================================== -->

<header>

    <a href="index.php" class="logo">
        NEXT <span>STEP</span>
    </a>


    <nav>

        <a href="home.php">Home</a>

        <a href="career.php">Career</a>

        <a href="company.php">Company</a>

        <a href="Interview.php">Interview</a>

        <a href="feedback.php">Feedback</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>



<!-- ==========================================
     PAGE TITLE
========================================== -->

<section class="page-title">

    <h1>Contact Us</h1>

    <p>
        Have questions? We're here to help you take your next step.
    </p>

</section>



<!-- ==========================================
     CONTACT SECTION
========================================== -->

<section class="contact-section">


    <!-- LEFT SIDE -->

    <div class="contact-info">

        <h2>Get In Touch</h2>

        <p>
            Feel free to contact us for career guidance,
            placement preparation and other queries.
        </p>


        <div class="info-box">

            <h3>Address</h3>

            <p>
                Maharashtra, India
            </p>

        </div>


        <div class="info-box">

            <h3>Email</h3>

            <p>
                nextstep@gmail.com
            </p>

        </div>


        <div class="info-box">

            <h3>Phone</h3>

            <p>
                +91 7499794215
            </p>

        </div>

    </div>



    <!-- RIGHT SIDE FORM -->

    <div class="contact-form">

        <h2>Send Us a Message</h2>


        <!-- SUCCESS -->

        <?php

        if ($success != "")
        {

        ?>

            <div class="success">

                <?php echo htmlspecialchars($success); ?>

            </div>

        <?php

        }

        ?>


        <!-- ERROR -->

        <?php

        if ($error != "")
        {

        ?>

            <div class="error">

                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php

        }

        ?>


        <!-- FORM -->

        <form method="POST" action="">


            <!-- NAME -->

            <div class="input-box">

                <input
                    type="text"
                    name="name"
                    placeholder="Your Name"
                    value="<?php echo htmlspecialchars($name); ?>"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="input-box">

                <input
                    type="email"
                    name="email"
                    placeholder="Your Email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

            </div>


            <!-- MESSAGE -->

            <div class="input-box">

                <textarea
                    name="message"
                    placeholder="Message"
                    required
                ><?php echo htmlspecialchars($message); ?></textarea>

            </div>


            <!-- BUTTON -->

            <div class="submit-area">

                <button
                    type="submit"
                    name="send_message"
                >
                    Send Message
                </button>

            </div>


        </form>

    </div>

</section>



<!-- ==========================================
     FOOTER
========================================== -->

<footer>

    <p>
        © 2026 <span>Next Step</span>.
        All Rights Reserved.
    </p>

</footer>


</body>

</html>