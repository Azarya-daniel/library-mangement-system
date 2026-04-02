<?php
  include "navbar.php";
  include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Request</title>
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
<div class="srch">
  <form method="post" action="" name="form1">
    <input type="text" name="username" class="form-control" placeholder="Search by Student Username" required="">
    <input type="text" name="bid" class="form-control" placeholder="Search by Book ID" required="">
    <button type="submit" class="btn btn-default" name="submit">Search</button>
  </form>

</div>
<h3 style="text-align: center; color: #12557ee5;">Book Request Information</h3>
<?php
  if(isset($_SESSION['login_user']))
  {
    $sql = "SELECT student.username,roll,books.bid,name,authors,edition,status FROM student inner join issue_book ON student.username=issue_book.username inner join books ON issue_book.bid=books.bid WHERE issue_book.approve='' ORDER BY `issue_book`.`return` DESC";
    $res = mysqli_query($db,$sql);
    
    if(mysqli_num_rows($res) == 0)
      {
        echo "<h2><b>";
        echo "There's no pending request.";
        echo "</b></h2>";
      }
    else {
      echo "<table class='table table-bordered table-hover'>";
    echo "<tr style='background-color: #77d9dce6;'>";
    echo "<th>Student Username</th>";
    echo "<th>Roll Number</th>";
    echo "<th>Book ID</th>";
    echo "<th>Book Name</th>";
    echo "<th>Authors</th>";
    echo "<th>Edition</th>";
    echo "<th>Status</th>";
    echo "</tr>";

    while($row = mysqli_fetch_assoc($res))
    {
        echo "<tr>";
        echo "<td>".$row['username']."</td>";
        echo "<td>".$row['roll']."</td>";
        echo "<td>".$row['bid']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['authors']."</td>";
        echo "<td>".$row['edition']."</td>";
        echo "<td>".$row['status']."</td>";
        echo "</tr>";
    }
    echo "</table>";
    }  
  }
  else {
    echo "<h2><b>";
    echo "You need to login to see the request.";
    echo "</b></h2>";
  }

  if(isset($_POST['submit']))
    {
      $_SESSION['name'] = $_POST['username'];
      $_SESSION['bid'] = $_POST['bid'];
      ?>
      <script type="text/javascript">
        window.location = "approve.php";
      </script>
      <?php
    }
?>
</div>
</body>
</html>