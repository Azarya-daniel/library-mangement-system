<?php
  include "navbar.php";
  include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback</title>
  <link rel="icon" href="/learning.png" type="image/png">
  <link rel="shortcut icon" href="/learning.png" type="image/png">
  <link rel="stylesheet" type="text/css" href="lms.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
  <style type="text/css">
    body {
      background-image: url("images/66.jpg");
      background-size: cover;
    }
    .wrapper {
      padding: 10px;
      margin: 20px auto;
      width: 900px;
      height: 600px;
      background-color: black;
      border-radius: 15px;
      opacity: .8;
      color: white;
      box-shadow: 
        0 0 15px #c77dff,
        0 0 30px #9d4edd,
        0 0 45px #7b2cbf; 
        transition: 0.5s ease;
        border: 0.7px solid #9d4edd;
    }
    .form-control {
      height: 70px;
      width: 60%;
    }
    .scroll {
      width: 100%;
      height: 300px;
      overflow: auto;
    }
  </style>
</head>
<body>
   <div class="wrapper">
    <h4>If you have any suggestions or questions, please comment below!</h4>
    <form style="" action="" method="post">
      <input class="form-control" type="text" name="comment" placeholder="Write something..."><br>
      <input class="btn btn-default" type="submit" name="submit" value="Comment" style="width: 100px; height: 40px;">
    </form>
    <br><br>
   <div class="scroll">
    <?php
    if(isset($_POST['submit']))
    {
      $sql = "INSERT INTO `comments` VALUES ('', '$_POST[comment]');";
      if(mysqli_query($db, $sql))
      {
        $q = "SELECT * FROM `comments` ORDER BY `comments`.`id` DESC;";
        $res = mysqli_query($db, $q);
        echo "<table class='table table-bordered'>";
        while($row = mysqli_fetch_assoc($res))
        {
          echo "<tr>";
          echo "<td>"; echo $row['comment']; echo "</td>";
          echo "</tr>";
        }
      }
    }
    else
      {
        $q = "SELECT * FROM `comments` ORDER BY `comments`.`id` DESC;";
        $res = mysqli_query($db, $q);
        echo "<table class='table table-bordered'>";
        while($row = mysqli_fetch_assoc($res))
        {
          echo "<tr>";
          echo "<td>"; echo $row['comment']; echo "</td>";
          echo "</tr>";
        }
      }
    ?>
   </div>
</div>   
</body>
</html>