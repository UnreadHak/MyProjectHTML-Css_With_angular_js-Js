<!------------------------ header ---------------------->
<a href="#" class="logo"><i class="fas fa-shopping-basket"></i> Croco </a>
  <nav class="navHeader">
    <a href="index.php?T=defualt&P=HomePages">ទំព័រដើម</a>
    <a href="index.php?T=defualt&P=products">ផលឹតផល</a>
    <a href="index.php?T=defualt&P=about">អំពីយើង</a>
    <a href="index.php?T=defualt&P=service">ជំនួយការណ៌</a>
    <a href="index.php?T=defualt&P=contact">ទំនាក់ទំនង</a>
  </nav>
<div class="icons">
  <div class="fas fa-bars" id="menu-btn"></div>
  <div class="fas fa-search" id="search-btn"></div>
  <div class="fas fa-shopping-cart" id="cart-btn"></div>
  <div class="fas fa-user" id="login-btn"></div>
</div>
<!------------------------ end header -------------------------------->
<!------------------------ start menu section ------------------------>

<form action="" class="search-form">
  <input type="search" id="search-box" placeholder="search here.....">
  <label for="search-box" class="fas fa-search"></label>
</form>

<div class="shopping-card">

<?php include("Detail_pages/".(isset($_GET["D"])?$_GET["D"]:"detial-head1").".php");?>

</div>

<form action="" class="login-form">

<?php include("Detail_pages/".(isset($_GET["D"])?$_GET["D"]:"detial-head2").".php");?>

</form>

<!------------------------- end menu section ------------------------->