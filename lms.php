<?php
  session_start();
 ?>
<!DOCTYPE html>
<html>
<head>
	<title>
		Online Library Management System
	</title>
	<link rel="shortcut icon" href="learning.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="lms.css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

<style type="text/css">
	nav
	{
		float: right;
		word-spacing: 30px;
		padding: 20px;
	}
	nav li 
	{
		display: inline-block;
		line-height: 80px;
	}
</style>
</head>
<body>
	<div class="wrapper">
		<header style="background-color: #12557ee5;">
		<div class="logo">
			<img src="images/books.png" style="float: left; height: 75px; width: 80px; margin-top: 5px; margin-left: 1px;">
			<h1 style="color: white;">ONLINE LIBRARY MANAGEMENT SYSTEM</h1>
		</div>
		<?php
		   if(isset($_SESSION['login_user']))
			{
				?>
				<nav>
					<ul>
						<li><a href="lms.php">HOME</a></li>
						<li><a href="books.php">BOOKS</a></li>
						<li><a href="logout.php">LOGOUT</a></li>
						<li><a href="feedback.php">FEEDBACK</a></li>
					</ul>
				</nav>
				<?php
			}
			else
			{
				?>
				<nav>
					<ul>
						<li><a href="lms.php">HOME</a></li>
						<li><a href="books.php">BOOKS</a></li>
						<li><a href="admin_login.php">LOGIN</a></li>
						<li><a href="feedback.php">FEEDBACK</a></li>
					</ul>
				</nav>
				<?php
			}
		?>
		</header>
		<section>
		<div class="sec_img">
			<br><br><br>
			<div class="box">
				<br><br><br><br>
				<h1 style="text-align: center; font-size: 35px;">Welcome to Azuka Library</h1><br><br>
				<h1 style="text-align: center;font-size: 25px;">Opens at: 09:00 </h1><br>
				<h1 style="text-align: center;font-size: 25px;">Closes at: 4:30 </h1><br>
			</div>
		</div>
		</section>
	</div>
	<?php
	include "footer.php";
	?>
</body>
</html>