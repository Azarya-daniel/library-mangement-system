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
  <div class="h"><a href="transaction.php">Transaction list</a></div>
</div>
<div id="main">
<span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776;</span>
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
  <div class="srch">
    <form action="" class="navbar-form" method="post" name="form1">
        <input class="form-control" type="text" name="search" placeholder="Search Books..." required="">
      <button style="background-color: #77d9dce6;" type="submit" name="submit" class="btn btn-default">
        <span class="glyphicon glyphicon-search"></span>
      </button>
    </form>
    <form action="" class="navbar-form" method="post" name="form1">
        <input class="form-control" type="text" name="bid" placeholder="Enter Book ID" required="">
      <button style="background-color: #77d9dce6;" type="submit" name="submit1" class="btn btn-default">
        Delete
      </button>
    </form>
  </div>
    <h2>List of Books</h2>
    <?php
if(isset($_POST['submit']))
{
    $search = mysqli_real_escape_string($db, $_POST['search']);
    $sql = "SELECT * FROM books WHERE name LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM books ORDER BY name ASC";
}

$res = mysqli_query($db, $sql);

if(mysqli_num_rows($res) == 0)
{
    echo "Sorry! No book found.";
}
else
{
    echo "<table class='table table-bordered table-hover'>";
    echo "<tr style='background-color: #77d9dce6;'>";
    echo "<th>ID</th>";
    echo "<th>Book Name</th>";
    echo "<th>Author Name</th>";
    echo "<th>Edition</th>";
    echo "<th>Status</th>";
    echo "<th>Quantity</th>";
    echo "<th>Department</th>";
    echo "</tr>";

    while($row = mysqli_fetch_assoc($res))
    {
        echo "<tr>";
        echo "<td>".$row['bid']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['authors']."</td>";
        echo "<td>".$row['edition']."</td>";
        echo "<td>".$row['status']."</td>";
        echo "<td>".$row['quantity']."</td>";
        echo "<td>".$row['department']."</td>";
        echo "</tr>";
    }

    echo "</table>";
}
if(isset($_POST['submit1']))
{
    if(isset($_SESSION['login_user']))
    {
        $bid = mysqli_real_escape_string($db, $_POST['bid']);
        mysqli_query($db, "DELETE FROM books WHERE bid='$bid'");

        ?>
        <script type="text/javascript">
          alert("Book Deleted Successfully.");

          window.location.href = "books.php";
        </script>
      <?php
    }
    else
    {
      ?>
        <script type="text/javascript">
          alert("You need to login to delete a book.");
        </script>
      <?php
    }
  }
?>  
</div>
<button id="deptBtn" onclick="toggleDept()">📚 Department Finder</button>
<div id="deptBox" class="chat-container">
  <div class="chat-header">
    <span>Department Finder</span>
    <button onclick="toggleDept()" style="background: none; color: white; border: none; cursor: pointer;">✖</button>
  </div>

  <div id="deptMessages" class="chat-messages"></div>

  <div class="chat-input">
    <input type="text" id="deptInput" placeholder="Type department name..." />
    <button onclick="sendDept()">Search</button>
  </div>
</div>
</div>
</div>
<script>
function toggleDept() {
  let box = document.getElementById("deptBox");
  box.style.display = (box.style.display === "block") ? "none" : "block";
}

function sendDept() {
  let input = document.getElementById("deptInput").value.trim();
  let chat = document.getElementById("deptMessages");

  if(input === "") return;

  chat.innerHTML += "<div>🧑 " + input + "</div>";

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "deptfinder.php", true);
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

  xhr.onload = function() {
    chat.innerHTML += "<div>🤖 " + this.responseText + "</div>";
    chat.scrollTop = chat.scrollHeight;
  };

  xhr.send("department=" + encodeURIComponent(input));
  document.getElementById("deptInput").value = "";
}
</script>
</body>
</html>