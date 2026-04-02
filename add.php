<?php
  include "navbar.php";
  include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Books</title>
  <link rel="icon" href="/learning.ico" type="image/x-icon">
  <link rel="shortcut icon" href="/learning.ico" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="lms.css">
  <style>
    .srch{
          text-align: right;
          margin-right: 15px;
    }

    body {
  font-family: "Lato", sans-serif;
  background-color: #80baf4;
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

#deptBtn {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: #12557ee5;
  color: white;
  border: none;
  padding: 15px;
  border-radius: 200px;
  font-size: 20px;
  cursor: pointer;
}

.chat-container {
  display: none;
  position: fixed;
  bottom: 80px;
  right: 20px;
  width: 300px;
  max-width: 90%;
  background: white;
  border-radius: 10px;
  box-shadow: 0px 0px 10px gray;
  overflow: hidden;
}

.chat-header {
  background: #12557ee5;
  color: white;
  padding: 10px;
  display: flex;
  justify-content: space-between;
}

.chat-messages {
  height: 250px;
  overflow-y: auto;
  padding: 10px;
}

.chat-messages div {
  margin-bottom: 10px;
  padding: 5px;
  border-radius: 5px;
}

.chat-messages div:nth-child(odd) { background: #d1e7ff; }
.chat-messages div:nth-child(even) { background: #e2ffe2; }

.chat-input {
  display: flex;
}

.chat-input input {
  flex: 1;
  padding: 10px;
  border: none;
  border-top: 1px solid #ccc;
}

.chat-input button {
  background: #77d9dce6;
  border: none;
  padding: 10px;
}
.h:hover{
  background-color: #77d9dce6;
  width: 100%;
  height: 50px;
}
.book {
  width: 400px;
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
  <div class="h"><a href="add.php">Add book</a></div>
  <div class="h"><a href="book_request.php">Book Request</a></div>
  <div class="h"><a href="issue_info.php">Issue Information</a></div>
</div>
<div class="main">
<span style="font-size:30px; cursor:pointer; color: black;" onclick="openNav()">&#9776;</span>
<div class="container" style="text-align: center; ">
  <h1 style="text-align: center; color: black; font-family: Lucida Console; "><b>Add New Books</b></h1><br>
  <form class="book" action="" method="post">
    <input class="form-control" type="text" name="bid" placeholder="Book ID" required=""><br>
    <input class="form-control" type="text" name="name" placeholder="Book Name" required=""><br>
    <input class="form-control" type="text" name="authors" placeholder="Authors Name" required=""><br>
    <input class="form-control" type="text" name="edition" placeholder="Edition" required=""><br>
    <input class="form-control" type="text" name="status" placeholder="Status" required=""><br>
    <input class="form-control" type="text" name="quantity" placeholder="Quantity" required=""><br>
    <input class="form-control" type="text" name="department" placeholder="Department" required=""><br>
    <button style="color: black; background-color: #77d9dce6;" class="btn btn-default " type="submit" name="submit">ADD</button>
  </form>
</div>
<?php
  if(isset($_POST['submit']))
  {
    if(isset($_SESSION['login_user']))
    {
      mysqli_query($db, "INSERT INTO books VALUES('$_POST[bid]', '$_POST[name]', '$_POST[authors]', '$_POST[edition]', '$_POST[status]', '$_POST[quantity]', '$_POST[department]');");
      ?>
        <script type="text/javascript">
          alert("Book Added Successfully.");
        </script>
      <?php
    }
    else
    {
      ?>
        <script type="text/javascript">
          alert("You need to login to add a book.");
        </script>
      <?php
    }
  }
?>
</div>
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
</body>
</html>