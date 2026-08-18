<?php
include("connection.php");

$sql = "SELECT * FROM user ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registered Users | NEXT STEP</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f1f5f9;
}

/* HEADER */

header{
    width:100%;
    height:80px;
    background:#000;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 50px;
    box-shadow:0 4px 15px rgba(0,0,0,0.3);
}

.logo{
    display:flex;
    align-items:center;
}

.logo img{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
    margin-right:12px;
    border:2px solid #2563eb;
}

.logo h2{
    color:white;
    font-size:27px;
}

.logo p{
    color:#cbd5e1;
    font-size:12px;
}

/* NAVIGATION */

nav ul{
    display:flex;
    list-style:none;
}

nav ul li{
    margin-left:25px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-size:15px;
    font-weight:bold;
}

nav ul li a:hover{
    color:#3b82f6;
}

/* CONTAINER */

.container{
    width:95%;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.12);
}

h1{
    text-align:center;
    color:#2563eb;
    margin-bottom:30px;
}

/* TABLE */

.table-container{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:700px;
}

th{
    background:#2563eb;
    color:white;
    padding:14px;
    border:1px solid #ddd;
}

td{
    padding:12px;
    text-align:center;
    border:1px solid #ddd;
}

tr:nth-child(even){
    background:#f8fafc;
}

tr:hover{
    background:#e0f2fe;
}

/* ROLE */

.student{
    color:#2563eb;
    font-weight:bold;
}

.admin{
    color:#dc2626;
    font-weight:bold;
}

/* FOOTER */

footer{
    margin-top:50px;
    background:#000;
    color:white;
    padding:30px;
    text-align:center;
}

footer p{
    color:#cbd5e1;
}

/* RESPONSIVE */

@media(max-width:768px){

    header{
        height:auto;
        flex-direction:column;
        padding:20px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
        margin-top:15px;
    }

    nav ul li{
        margin:8px;
    }

    .container{
        width:98%;
        padding:15px;
    }

}

</style>

</head>

<body>

<!-- HEADER -->

<header>

    <div class="logo">

        <img src="image/logo.jpeg" alt="NEXT STEP">

        <div>

            <h2>NEXT STEP</h2>

            <p>Your Journey to a Successful Career</p>

        </div>

    </div>

    <nav>

        <ul>

            <li>
                <a href="admin_dashboard.php">Dashboard</a>
            </li>

            <li>
                <a href="admin_users.php">Registered Users</a>
            </li>

            <li>
                <a href="logout.php">Logout</a>
            </li>

        </ul>

    </nav>

</header>


<!-- MAIN -->

<div class="container">

    <h1>Registered Users</h1>

    <div class="table-container">

        <table>

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Username</th>

                <th>Email</th>

                <th>Password</th>

                <th>Role</th>

            </tr>

            <?php

            if(mysqli_num_rows($result) > 0)
            {

                while($row = mysqli_fetch_assoc($result))
                {

            ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row['id']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['username']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['email']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['password']); ?>
                </td>

                <td>

                    <?php

                    if($row['role'] == "admin")
                    {
                        echo '<span class="admin">Admin</span>';
                    }
                    else
                    {
                        echo '<span class="student">Student</span>';
                    }

                    ?>

                </td>

            </tr>

            <?php

                }

            }
            else
            {

            ?>

            <tr>

                <td colspan="6">
                    No Registered Users Found
                </td>

            </tr>

            <?php

            }

            ?>

        </table>

    </div>

</div>


<!-- FOOTER -->

<footer>

    <p>
        Copyright © 2026 NEXT STEP | All Rights Reserved.
    </p>

</footer>

</body>

</html>