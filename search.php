<?php

if(isset($_GET['career'])){

    $search = strtolower(trim($_GET['career']));

    // Software Development
    if(
	    $search=="Software development" ||
        $search=="software development" ||
        $search=="html" ||
        $search=="css" ||
        $search=="javascript" ||
        $search=="php" ||
        $search=="mysql" ||
        $search=="react" ||
        $search=="full stack"
    ){
        header("Location: software_development.php");
        exit();
    }

    // Artificial Intelligence
    elseif(
	    $search=="Artificial intelligence" ||
        $search=="artificial intelligence" ||
        $search=="ai" ||
        $search=="python" ||
        $search=="machine learning" ||
        $search=="deep learning" ||
        $search=="generative ai"
    ){
        header("Location: artificial_intelligence.php");
        exit();
    }

    // Cyber Security
    elseif(
        $search=="cyber security" ||
        $search=="ethical hacking" ||
        $search=="network security" ||
        $search=="cyber"
    ){
        header("Location: cyber_security.php");
        exit();
    }

    // Data Science
    elseif(
        $search=="data science" ||
        $search=="sql" ||
        $search=="power bi" ||
        $search=="tableau" ||
        $search=="data analytics"
    ){
        header("Location: data_science.php");
        exit();
    }

    // Cloud Computing
    elseif(
        $search=="cloud computing" ||
        $search=="aws" ||
        $search=="azure" ||
        $search=="google cloud" ||
        $search=="devops"
    ){
        header("Location: cloud_computing.php");
        exit();
    }

    // Mechanical Engineering
    elseif(
        $search=="mechanical engineering" ||
        $search=="cad" ||
        $search=="cam" ||
        $search=="robotics" ||
        $search=="automation"
    ){
        header("Location: mechanical_engineering.php");
        exit();
    }

    // Civil Engineering
    elseif(
        $search=="civil engineering" ||
        $search=="construction" ||
        $search=="surveying"
    ){
        header("Location: civil_engineering.php");
        exit();
    }

    // Government Jobs
    elseif(
        $search=="government jobs" ||
        $search=="upsc" ||
        $search=="mpsc" ||
        $search=="ssc" ||
        $search=="banking" ||
        $search=="railway" ||
        $search=="defence" ||
        $search=="police"
    ){
        header("Location: goverment_jobs.php");
        exit();
    }

    // If not found
    else{
        echo "<script>
        alert('Career Not Found!');
        window.location='career.php';
        </script>";
    }
}

?>