<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>E-commerce Store</title>

	<!-- Bootstrap 3.4.1 CDN -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

	<!-- Font Awesome (Updated link without integrity or crossorigin) -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

	<!-- Custom Styles -->
	<link rel="stylesheet" href="styles/style.css">

	<!-- jQuery -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
	<div id="top"> <!-- Top Bar -->
		<div class="container">
			<div class="col-md-6 offer">
				<a href="#" class="btn btn-success btn-sm">Welcome Guest</a>
				<a href="#">Shopping Cart Total price: NGN 100, Total Items 2</a>
			</div>
			<div class="col-md-6">
				<ul class="menu">
					<li><a href="customer_registeration.php">Register</a></li>
					<li><a href="checkout.php">My Account</a></li>
					<li><a href="Cart.php">Go to cart</a></li>
					<li><a href="login.php">Login</a></li>
				</ul>
			</div>
		</div>
	</div>

	<!-- Navbar -->
	<div class="navbar navbar-default" id="navbar"><!---nav bar header start--->
		<div class="container">
			<div class="navbar-header">
				<a class="navbar-brand home" href="index.php">
					<!-- Your logo here -->
				</a>

				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navigation">
					<span class="sr-only">Toggle Navigation</span>
					<i class="fa fa-align-justify"></i>
				</button>

				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#search">
					<span class="sr-only">Toggle Search</span>
					<i class="fa fa-search"></i>
				</button>

			</div> <!---nav bar header end--->

			<div class="navbar-collapse" id="navigation"> <!---navbar collapse start --->
				<div class="padding-nav">
					<ul class="nav navbar-nav navbar-left">
						<li class="active">
							<a href="index.php">Home</a>
						</li>
						<li>
							<a href="shop.php">Shop</a>
						</li>
						<li>
							<a href="checkout.php">My Account</a>
						</li>
						<li>
							<a href="cart.php">Shopping Cart</a>
						</li>
						<li>
							<a href="about.php">About us</a>
						</li>
						<li>
							<a href="services.php">Services</a>
						</li>
						<li>
							<a href="contactus.php">Contact us</a>
						</li>
					</ul>
				</div> <!---padding nav end--->
				<a href="cart.php" class="btn btn-primary navbar-btn right">
					<i class="fa fa-shopping-cart"></i>
					<span>4 items in cart</span>
				</a>
				<div class="navbar-collapse collapse right">
					<button class="btn navbar-btn btn-primary" type="button" data-toggle="collapse" data-target="#search">
						<span class="sr-only">Toggle search</span>
						<i class="fa fa-search"></i>
					</button>
				</div>
				<div class="collapse clearfix" id="search">
					<form class="navbar-form" method="get" action="result.php">
						<div class="input-group">
							<input type="text" name="user_query" placeholder="search" class="form-control" required="">
							<span class="input-group-btn">
								<button type="submit" value="search" name="search" class="btn btn-primary">
									<i class="fa fa-search"></i>
								</button>
							</span>
						</div>
					</form>
				</div>
			</div><!---navbar-collapse end--->
		</div>
	</div> <!---navbar navbar-default end--->

	<div id="content">
		<div class="container"><!---container start--->
			<div class="col-md-12">
				<ul class="breadcrumb">
					<li><a href="home.php">Home</a></li>
					<li>
						Registeration
					</li>
				</ul>
			</div>
			<div class="col-md-3">
				<?php include("includes/sidebar.php"); ?>
			</div>

			<div class="col-md-9"><!---col-md-9 start--->
				<div class="box"><!---box start--->
					<div class="box-header">
						<center>
							<h2>Customer Registeration</h2>
						</center>
						
					</div>
					<div>
						<form action="customer_registration.php" method="post" enctype="multipart/form-data">
							<div class="form-group">
								<label>Customer Name</label>
								<input type="text" name="name" required="" class="form-control">
							</div>
							<div class="form-group">
								<label>Customer Email</label>
								<input type="text" name="c_email" class="form-control" required="">
								
							</div>
							<div class="form-group">
								<label>Customer Password</label>
								<input type="Password" name="c_password" class="form-control" required="">
								
							</div>

							<div class="form-group">
								<label>Country</label>
								<input type="text" name="email" class="form-control" required="">
								
							</div>
							<div class="form-group">
								<label>City</label>
								<input type="text" name="c_city" class="form-control" required="">
								
							</div>
							<div class="form-group">
								<label>Contact number</label>
								<input type="text" name="c_contacr" class="form-control" required="">
								
							</div>

							<div class="form-group">
								<label>Adress</label>
								<input type="text" name="c_adress" class="form-control" required="">
								
							</div>

							<div class="form-group">
								<label>Image</label>
								<input type="file" name="c_image" class="form-control" required="">
								
							</div>

							<div class="text-center">
								<button type="submit" name="submit" class="btn btn-primary">
									<i class="fa fa-user-md">Register</i>
									
								</button>
								
							</div>
							
						</form>
					</div>
				</div><!---box end--->
			</div><!---col-md-9 end--->


			</div><!---container end--->
	</div>

	<!-- Footer start-->
	<?php include("includes/footer.php"); ?>
	<!-- Footer end-->
</body>
</html>




