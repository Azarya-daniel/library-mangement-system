<?php
  include "navbar.php";
  include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Request</title>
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
.Approve {
      width: 300px;
      margin: 0 auto;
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
    <h3 style="text-align: center; color: #12557ee5;">Book Request Approval</h3><br><br>
    <form class="Approve" method="post" action="">
        <input type="text" name="approve" class="form-control" placeholder="Approve or Reject" required=""><br>
        <input type="text" name="issue"  class="form-control" placeholder="Issued date yyyy-mm-dd" required=""><br>
        <input type="text" name="return" class="form-control" placeholder="Return date yyyy-mm-dd" required=""><br>
        <button type="submit" class="btn btn-default" name="submit">Submit</button>
    </form>
</div>
</div>
<?php
  if(isset($_POST['submit']))
    {
        mysqli_query($db, "UPDATE `issue_book` SET `approve`='$_POST[approve]', `issue`='$_POST[issue]', `return`='$_POST[return]' WHERE username='$_SESSION[name]' and bid='$_SESSION[bid]';");
        mysqli_query($db, "UPDATE `books` SET quantity = quantity-1 WHERE bid='$_SESSION[bid]';");
        $res = mysqli_query($db, "SELECT quantity FROM `books` WHERE bid='$_SESSION[bid]';");
        
        while($row = mysqli_fetch_assoc($res))
        {
          if($row['quantity'] == 0)
          {
            mysqli_query($db, "UPDATE `books` SET status='Not available' WHERE bid='$_SESSION[bid]';");
          }
        }
        ?>
        <script type="text/javascript">
            alert("Request Approved.");
            window.location = "book_request.php";
        </script>
        <?php
    }
?>
</body>
</html>