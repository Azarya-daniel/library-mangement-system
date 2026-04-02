<?php
   include "connection.php";
   include "navbar.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style type="text/css">
        body {
            height: 650px;
            background-image: url("images/7.jfif");
            background-size: cover;
        }
        .wrapper {
            height: 200px;
            width: 450px;
            background: rgba(3, 0, 2, 0.6);
            margin: 70px auto;
            color: white;
            border-radius: 25px;
            padding: 20px;
            text-align: center;
            box-shadow: 
                0 0 15px #c77dff,
                0 0 30px #9d4edd,
                0 0 45px #7b2cbf;
            transition: 0.5s ease;
            backdrop-filter: blur(5px);
            border: 1px solid #9d4edd;
        }
        .form-control{
            width: 300px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
      <div>
        <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;">Change Your Password</h1>
      </div>
      <form action="" method="post">
            <input class="form-control" type="text" name="username" placeholder="Username" required="" style="width: 400px; height: 45px; opacity: 0.8;"> <br>
            <input class="form-control" type="text" name="email" placeholder="Email" required="" style="width: 400px; height: 45px; opacity: 0.8;"> <br>
            <input class="form-control" type="password" name="password" placeholder="New Password" required="" style="width: 400px; height: 45px; opacity: 0.8;"> <br>
            <input class="btn btn-default" type="submit" name="submit" value="Update Password" style="color: black; width: 150px; height: 40px">
        </form>
    </div>
    <?php
        if(isset($_POST['submit'])){
            $sql = "UPDATE `admin` SET password='$_POST[password]' WHERE username='$_POST[username]' AND email='$_POST[email]'";
            if(mysqli_query($db, $sql)){
                ?>
                    <script type="text/javascript">
                        alert("Password Updated Successfully.");
                    </script>
                <?php
            }
        }
    ?>
</body>
</html>