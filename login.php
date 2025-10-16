<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
  <title>Registration system PHP and MySQL</title>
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
  </style>
</head>
<body style="font-family: Arial, sans-serif; background-color:rgb(26, 25, 25); text-align: center; margin: 0; padding: 0;">
  
  <!-- Background Video -->
  <video autoplay loop muted playsinline id="bg-video">
      <source src="loginvidio.mp4" type="video/mp4">
      Your browser does not support the video tag.
  </video>

  <div class="header" style="background: #333; color: white; padding: 20px; font-size: 24px;">
  	<h2>Login</h2>
  </div>
	 
  <form method="post" action="login.php" style="background: white; width: 30%; margin: 20px auto; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(37, 159, 200, 0.1);">
  	
    <?php include('errors.php'); ?>
  	
    <div class="input-group" style="margin: 10px 0;">
  		<label style="display: block; font-size: 18px; color: #333;">Username</label>
  		<input type="text" name="username" style="width: 50%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; background-color: white; color: black;">

  	</div>

  	<div class="input-group" style="margin: 10px 0;">
  		<label style="display: block; font-size: 18px; color: #333;">Password</label>
  		<input type="password" name="password" style="width: 50%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px;">
  	</div>

  	<div class="input-group" style="margin: 20px 0;">
  		<button type="submit" name="login_user" style="background: blue; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 18px;">Login</button>
  	</div>

  	<p style="font-size: 16px; color: #333;">
  		Not yet a member? <a href="register.php" style="color: blue; text-decoration: none;">Sign up</a>
  	</p>
  </form>

</body>
</html>
