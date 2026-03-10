<body class="content" ng-app="pro">
<!-- start menu banner -->

	<header class="navbar">

	  <?php include("Component/top.php");?>
	  
	</header>

<!-- end menu banner -->
<!-- start content -->
	<div class="l_content">

		<?php include("Pages/".(isset($_GET["P"])?$_GET["P"]:"HomePages").".php");?>

	</div>
<!-- end content -->
<!------------------------ footer ------------------------------------>
	<footer class="home_footer">
	  <div class="main-footer">
	    <p>2026 © Vegetable.</p>
	      <i class="fa-brands fa-facebook" id="facebook-btn"></i>
	      <i class="fa-brands fa-x-twitter" id="twiter-btn"></i>
	      <i class="fa-brands fa-telegram" id="telegram-btn"></i>
	      <i class="fa-brands fa-facebook-messenger" id="mesenger-btn"></i>
	    <p>Crafted with Your Jurney to us<i class="fa-solid fa-heart" id="heart-btn"></i> </p>
	  </div>
	</footer>
<!---------------------- end footer ---------------------------------->
</body>