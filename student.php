<?php
  include "navbar.php";
  include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Information</title>
  <link rel="icon" href="/learning.ico" type="image/x-icon">
  <link rel="shortcut icon" href="/learning.ico" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="lms.css">
  <style>
    .srch{
          text-align: right;
          margin-right: 15px;
    }
  </style>
</head>
<body>
  <div class="srch">
    <form action="" class="navbar-form" method="post" name="form1">
        <input class="form-control" type="text" name="search" placeholder="Search student..." required="">
      <button style="background-color: #77d9dce6;" type="submit" name="submit" class="btn btn-default">
        <span class="glyphicon glyphicon-search"></span>
      </button>
    </form>
  </div>
    <h2>List of Students</h2>
    <?php
if(isset($_POST['submit']))
{
   $q = mysqli_query($db, "SELECT FIRST,LAST,USERNAME,ROLL,EMAIL FROM `student` where USERNAME like '%$_POST[search]%'");
   if(mysqli_num_rows($q) == 0)
    {
        echo "Sorry! No student found with that username. Try searching again.";
    }
    else
    {
        echo "<table class='table table-bordered table-hover'>";
        echo "<tr style='background-color: #77d9dce6;'>";
        echo "<th>First Name</th>";
        echo "<th>Last Name</th>";
        echo "<th>Username</th>";
        echo "<th>Roll No</th>";
        echo "<th>Email</th>";
        echo "</tr>";

        while($row = mysqli_fetch_assoc($q))
        {
            echo "<tr>";
            echo "<td>".$row['FIRST']."</td>";
            echo "<td>".$row['LAST']."</td>";
            echo "<td>".$row['USERNAME']."</td>";
            echo "<td>".$row['ROLL']."</td>";
            echo "<td>".$row['EMAIL']."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}
else 
    {
        $res = mysqli_query($db, "SELECT FIRST,LAST,USERNAME,ROLL,EMAIL FROM `student`");
        echo "<table class='table table-bordered table-hover'>";
        echo "<tr style='background-color: #77d9dce6;'>";
        echo "<th>First Name</th>";
        echo "<th>Last Name</th>";
        echo "<th>Username</th>";
        echo "<th>Roll No</th>";
        echo "<th>Email</th>";
        echo "</tr>";

        while($row = mysqli_fetch_assoc($res))
        {
            echo "<tr>";
            echo "<td>".$row['FIRST']."</td>";
            echo "<td>".$row['LAST']."</td>";
            echo "<td>".$row['USERNAME']."</td>";
            echo "<td>".$row['ROLL']."</td>";
            echo "<td>".$row['EMAIL']."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
?>
</body>
</html>