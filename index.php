<?php 
  session_start(); 

  if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['username']);
  	header("location: login.php");
  }
?>
<!DOCTYPE html>
<html>
<head>
	<title>Home</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<style>
		/* Background video styling */
		#bg-video {
			position: fixed;
			right: 0;
			bottom: 0;
			min-width: 100%;
			min-height: 100%;
			object-fit: cover;
			z-index: -1;
		}

		/* Ensure content is readable */
		body {
			font-family: Arial, sans-serif;
			text-align: center;
			margin: 0;
			padding: 0;
			background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent overlay */
			color: white;
		}

		.header {
			background: rgba(51, 51, 51, 0.8);
			color: white;
			padding: 20px;
			font-size: 24px;
			border-radius: 5px;
		}

		.content {
			background: rgba(255, 255, 255, 0.2);
			width: 40%;
			margin: 50px auto;
			padding: 20px;
			border-radius: 10px;
			box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
		}

		.error.success {
			background: rgba(76, 175, 80, 0.8);
			color: white;
			padding: 10px;
			border-radius: 5px;
		}

		a {
			color: #ff4d4d;
			text-decoration: none;
			font-weight: bold;
		}
	</style>
</head>
<body>

	<!-- Background Video -->
	<video autoplay loop muted playsinline id="bg-video">
		<source src="loginvidio.mp4" type="video/mp4">
		Your browser does not support the video tag.
	</video>

	<div class="header">
		<h2>Home Page</h2>
	</div>

	<div class="content">
		<!-- notification message -->
		<?php if (isset($_SESSION['success'])) : ?>
			<div class="error success">
				<h3>
					<?php 
						echo $_SESSION['success']; 
						unset($_SESSION['success']);
					?>
				</h3>
			</div>
		<?php endif ?>

		<!-- logged in user information -->
		<?php if (isset($_SESSION['username'])) : ?>
			<p>Welcome <strong><?php echo $_SESSION['username']; ?></strong></p>
			<p> <a href="index.html?Login='1'">Open Home Page</a> </p>
		<?php endif ?>
	</div>

</body>
</html>
