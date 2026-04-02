<?php
  include "navbar.php";
  include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction list</title>
    <style>
    .srch{
          text-align: right;
          padding-left: 800px;
    }
    .form-control {
      width: 300px;
      display: inline-block;
      margin-bottom: 8px;
    }
    body {
    font-family: "Lato", sans-serif;
    transition: background-color .5s;
    }
    .sidenav {
  height: 100%;
  margin-top: 50px;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #12557ee5;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
  backdrop-filter: blur(10px);
}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}

.h:hover{
  background-color: #77d9dce6;
  width: 100%;
  height: 50px;
}
.container {
  height: 450px;
  background-color: #80bfe5e5;
  opacity: .7;
  padding: 10px;
}
.scroll{
    width: 100%;
    max-height: 100vh;
    overflow: auto;
}
  </style>
</head>
<body>
    <div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <div style="color: white; margin-left: 60px; font-size: 20px;">
      <?php
        if(isset($_SESSION['login_user']))
        {
          echo "<img class='img-circle profile_img' height=120 width=120 src='images/".$_SESSION['pic']."'>";
          echo "<br>";
          echo "Welcome " . $_SESSION['login_user'];
        }
      ?>
    </div>
  <div class="h"><a href="books.php">Books</a></div>
  <div class="h"><a href="book_request.php">Book Request</a></div>
  <div class="h"><a href="issue_info.php">Issue Information</a></div>
   <div class="h"><a href="transaction.php">Transaction list</a></div>
</div>
<div id="main">
<span style="font-size:30px; cursor:pointer;" onclick="openNav()">&#9776;</span>
<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "300px";
  document.getElementById("main").style.marginLeft = "300px";
  document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
  document.getElementById("main").style.marginLeft = "0";
  document.body.style.backgroundColor = "rgba(0,0,0,0)";
}
</script>
<div class="container">
    <h3 style="text-align: center;">Users transactions list</h3>
    <?php
    if(isset($_SESSION['login_user']))
        {
    $sql = "SELECT id, bid, username, method, receipt, status, created_at, amount FROM `transactions`;";
    $res = mysqli_query($db, $sql);
    echo "<div class='scroll'>";
    echo "<table class='table table-bordered' style='width: 100%;'>";
    echo "<tr style='background-color: #2da0e8e5;'>";
    echo "<th>"; echo "User ID"; echo "</th>";
    echo "<th>"; echo "Book ID"; echo "</th>";
    echo "<th>"; echo "Username"; echo "</th>";
    echo "<th>"; echo "Method"; echo "</th>";
    echo "<th>"; echo "Receipt"; echo "</th>";
    echo "<th>"; echo "Status"; echo "</th>";
    echo "<th>"; echo "Created time"; echo "</th>";
    echo "<th>"; echo "Amount"; echo "</th>";
    echo "</tr>";
    while($row = mysqli_fetch_assoc($res))
    {
      echo "<tr>";
      echo "<td>"; echo $row['id']; echo "</td>";
      echo "<td>"; echo $row['bid']; echo "</td>";
      echo "<td>"; echo $row['username']; echo "</td>";
      echo "<td>"; echo $row['method']; echo "</td>";
      echo "<td>"; echo $row['receipt']; echo "</td>";
      echo "<td>"; echo $row['status']; echo "</td>";
      echo "<td>"; echo $row['created_at']; echo "</td>";
      echo "<td>"; echo $row['amount']; echo "</td>";
      echo "</tr>";
    }  
    echo "</table>";
    echo "</div>";
        }
    else
        {
          echo "<h3 style='text-align: center; color: #12557ee5;'>You need to login to see the information of issued books.</h3>";
        }    
    ?>
</div>
</div>
</body>
</html>