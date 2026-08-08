<?php

if(isset($_POST['subscribe']))
{
    $email = $_POST['email'];

    if(!empty($email))
    {
        echo "<script>
                alert('Thank you for subscribing!');
                window.location.href='index1.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Please enter your email.');
                window.location.href='index1.php';
              </script>";
    }
}

?>