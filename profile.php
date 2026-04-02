<?php
   include "connection.php";
   include "navbar.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        .wrapper {
            width: 400px;
            height: 50px;
            margin: 0 auto;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body style="background-color: #12557ee5;">
    <div class="container">
        <form action="" method="post">
            <button class="btn btn-default" style="float: right;" name="submit1">Edit Profile</button>
        </form>
        <div class="wrapper">
            <?php
              $q = mysqli_query($db, "SELECT * FROM `admin` WHERE username='$_SESSION[login_user]';");
            ?>
            <h2 style="text-align: center; color: white;">My Profile</h2>
            <?php
                $row = mysqli_fetch_assoc($q);
                echo "<div style='text-align: center;'><img src='images/".$_SESSION['pic']."' class='img-circle profile_img' width=120 height=110></div>";
            ?>
            <div style="text-align: center; color: white;">
                <b>Welcome, </b>
                <?php 
                  echo $_SESSION['login_user']; 
                ?>
            </div>
            <?php
                echo "<b>";
                echo "<table class='table table-bordered' style='width: 70%; margin: 0 auto; color: white;'>";
                echo "<tr>";
                  echo "<td><b>Name: </b></td>";
                  echo "<td>".$row['first']." ".$row['last']."</td>";
                echo "</tr>";
                echo "<tr>";
                  echo "<td><b>Username: </b></td>";
                  echo "<td>".$row['username']."</td>";
                echo "</tr>";
                echo "<tr>";
                  echo "<td><b>Password: </b></td>";
                  echo "<td>".$row['password']."</td>";
                echo "</tr>";
                echo "<tr>";
                  echo "<td><b>Email: </b></td>";
                  echo "<td>".$row['email']."</td>";
                echo "</tr>";
                echo "</table>";
                echo "</b>";
            ?>
        </div>
    </div>    
</body>
</html>   