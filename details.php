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
	<!-- Top Bar Start -->
	<div id="top">
		<div class="container">
			<!-- Offer Section Start -->
			<div class="col-md-6 offer">
				<a href="#" class="btn btn-success btn-sm">Welcome Guest</a>
				<a href="#">Shopping Cart Total price: NGN 100, Total Items 2</a>
			</div>
			<!-- Offer Section End -->

			<!-- Menu Section Start -->
			<div class="col-md-6">
				<ul class="menu">
					<li><a href="customer_registration.php">Register</a></li>
					<li><a href="checkout.php">My Account</a></li>
					<li><a href="Cart.php">Go to cart</a></li>
					<li><a href="login.php">Login</a></li>
				</ul>
			</div>
			<!-- Menu Section End -->
		</div>
	</div>
	<!-- Top Bar End -->

	<!-- Navbar Start -->
	<div class="navbar navbar-default" id="navbar">
		<div class="container">
			<div class="navbar-header">
				<a class="navbar-brand home" href="index.php">
					<!-- Your logo here -->
				</a>

				<!-- Navbar Buttons Start -->
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navigation">
					<span class="sr-only">Toggle Navigation</span>
					<i class="fa fa-align-justify"></i>
				</button>

				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#search">
					<span class="sr-only">Toggle Search</span>
					<i class="fa fa-search"></i>
				</button>
				<!-- Navbar Buttons End -->
			</div>

			<!-- Navbar Navigation Start -->
			<div class="navbar-collapse" id="navigation">
				<div class="padding-nav">
					<ul class="nav navbar-nav navbar-left">
						<li><a href="index.php">Home</a></li>
						<li class="active"><a href="shop.php">Shop</a></li>
						<li><a href="checkout.php">My Account</a></li>
						<li><a href="cart.php">Shopping Cart</a></li>
						<li><a href="about.php">About us</a></li>
						<li><a href="services.php">Services</a></li>
						<li><a href="contactus.php">Contact us</a></li>
					</ul>
				</div>
				<a href="cart.php" class="btn btn-primary navbar-btn right">
					<i class="fa fa-shopping-cart"></i>
					<span>4 items in cart</span>
				</a>

				<!-- Search Button Start -->
				<div class="navbar-collapse collapse right">
					<button class="btn navbar-btn btn-primary" type="button" data-toggle="collapse" data-target="#search">
						<span class="sr-only">Toggle search</span>
						<i class="fa fa-search"></i>
					</button>
				</div>
				<!-- Search Button End -->

				<!-- Search Form Start -->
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
				<!-- Search Form End -->
			</div>
			<!-- Navbar Navigation End -->
		</div>
	</div>
	<!-- Navbar End -->

	<!-- Main Content Start -->
	<div id="content">
		<div class="container">
			<!-- Breadcrumb Start -->
			<div class="col-md-12">
				<ul class="breadcrumb">
					<li><a href="home.php">Home</a></li>
					<li>Shop</li>
				</ul>
			</div>
			<!-- Breadcrumb End -->

			<!-- Sidebar Start -->
			<div class="col-md-3">
				<?php include("includes/sidebar.php"); ?>
			</div>
			<!-- Sidebar End -->

			<!-- Product Details Start -->
			<div class="col-md-9">
				<div class="row" id="productmain">
					<!-- Product Images Start -->
					<div class="col-sm-6">
						<div id="mainimage">
							<div id="mycarousel" class="carousel slide" data-ride="carousel">
								<ol class="carousel-indicators">
									<li data-target="#mycarousel" data-slide-to="0" class="active"></li>
									<li data-target="#mycarousel" data-slide-to="1"></li>
									<li data-target="#mycarousel" data-slide-to="2"></li>
								</ol>
								<div class="carousel-inner">
									<div class="item active">
										<center>
											<img src="admin_area/product_images/3.jpg" class="img-responsive">
										</center>
									</div>
									<div class="item">
										<center>
											<img src="admin_area/product_images/2.jpg" class="img-responsive">
										</center>
									</div>
									<div class="item">
										<center>
											<img src="admin_area/product_images/2.jpg" class="img-responsive">
										</center>
									</div>
								</div>
								<a href="#mycarousel" class="left carousel-control" data-slide="prev">
									<span class="glyphicon glyphicon-chevron-left"></span>
									<span class="sr-only">Previous</span>
								</a>
								<a href="#mycarousel" class="right carousel-control" data-slide="next">
									<span class="glyphicon glyphicon-chevron-right"></span>
									<span class="sr-only">Next</span>
								</a>
							</div>
						</div>
					</div>
					<!-- Product Images End -->

					<!-- Product Details Box Start -->
					<div class="col-sm-6">
						<div class="box">
							<h1 class="text-center">Fertilizer NPK UREA and Organic fertilizers for soil improvement</h1>
							<!-- Form Start -->
							<form action="details.php" method="post" class="form-horizontal">
								<div class="form-group">
									<label class="col-md-5 control-label">Product Quantity</label>
									<div class="col-md-7">
										<select name="product_qty" class="form-control">
											<option>1</option>
											<option>2</option>
											<option>3</option>
											<option>4</option>
											<option>5</option>
										</select>
									</div>
								</div>
								<div class="form-group">
									<label class="col-md-5 control-label">Product Size</label>
									<div class="col-md-7">
										<select name="product_size" class="form-control">
											<option>Select a size</option>
											<option>Small</option>
											<option>Medium</option>
											<option>Large</option>
											<option>Extra large</option>
										</select>
									</div>
								</div>
								<p class="price">NGN 5000</p>
								<p class="text-center buttons">
									<button class="btn btn-primary" type="submit">
										<i class="fa fa-shopping-cart"></i>Add to cart
									</button>
								</p>
							</form>
							<!-- Form End -->
						</div>
						<div class="col-xs-4">
							<a href="#" class="thumb">
								<img src="admin_area/product_images/2.jpg" class="img-responsive">
							</a>
						</div>
						<div class="col-xs-4">
							<a href="#" class="thumb">
								<img src="admin_area/product_images/3.jpg" class="img-responsive">
							</a>
						</div>
						<div class="col-xs-4">
							<a href="#" class="thumb">
								<img src="admin_area/product_images/2.jpg" class="img-responsive">
							</a>
						</div>
					</div>
					<!-- Product Details Box End -->
				</div>

				<div class="box" id="details">
					<h4>Product Details</h4>
					<p style="text-align: left;">Boost your farm's productivity with our premium range of fertilizers. Our NPK fertilizer delivers essential nutrients — Nitrogen, Phosphorus, and Potassium — to support vigorous plant growth, while UREA ensures optimal nitrogen content for leafy and healthy crops. Complement this with our organic fertilizers for long-term soil health, improved microbial activity, and sustainable farming.Key Benefits:Enhanced crop yield and growth,Strengthened root development,Balanced soil fertility for long-term productivity,Environmentally friendly organic options,Perfect for vegetables, grains, and other cash crops!
					</p>
					<h4 style="text-align:left;">Size</h4>
					<ul style="text-align:left;">
						<li>Small</li>
						<li>Medium</li>
						<li>Large</li>
						<li>Extra large</li>
					</ul>
				</div>
				<div id="row same-height-row"><!--row same-height-row--->
					<div class="col-md-3 col-sm-6">
						<div class="box same-height-headline"><!--headline start--->
							<h3 class="text-center">You may also like these products</h3>
						</div><!--headline end--->
						
					</div><!--col sm6 end--->
					<div class="center-responsive col-md-3"><!--col md3 start--->
						<div class="Product same-height">
							<a href="">
								<img src="admin_area/product_images/2.jpg" class="img-responsive">
							</a>
							<div class="text">
								<h3><a href="details.php">Fertilizer NPK UREA and Organic fertilizers for soil improvement</a></h3>
									<p class="price">NGN 5000</p>
								
							</div>
						</div>
						
					</div><!--col md3 end--->
					<div class="center-responsive col-md-3"><!--col md3 start--->
						<div class="Product same-height">
							<a href="">
								<img src="admin_area/product_images/2.jpg" class="img-responsive">
							</a>
							<div class="text">
								<h3><a href="details.php">Fertilizer NPK UREA and Organic fertilizers for soil improvement</a></h3>
									<p class="price">NGN 5000</p>
								
							</div>
						</div>
						
					</div><!--col md3 end--->
					<div class="center-responsive col-md-3"><!--col md3 start--->
						<div class="Product same-height">
							<a href="">
								<img src="admin_area/product_images/2.jpg" class="img-responsive">
							</a>
							<div class="text">
								<h3><a href="details.php">Fertilizer NPK UREA and Organic fertilizers for soil improvement</a></h3>
									<p class="price">NGN 5000</p>
								
							</div>
						</div>
						
					</div><!--col md3 end--->
					
				</div><!--row same-height-end--->
			</div>
			<!-- Product Details End -->
		</div>
	</div>
	<!-- Main Content End -->

	<!-- Footer Start -->
	<?php include("includes/footer.php"); ?>
	<!-- Footer End -->

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> 
</body>
</html>
