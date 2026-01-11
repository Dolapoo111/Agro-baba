<?php
include("includes/db.php");
?>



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
					<li><a href="customer_registration.php">Register</a></li>
					<li><a href="customer/my_account.php">My Account</a></li>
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
							<a href="customer/my_account.php">My Account</a>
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

<div class="container" id="slider">
    <div class="col-md-12">
        <div class="carousel slide" id="mycarousel" data-ride="carousel">
            <!-- Carousel Indicators -->
            <ol class="carousel-indicators">
                <li data-target="#mycarousel" data-slide-to="0" class="active"></li>
                <li data-target="#mycarousel" data-slide-to="1"></li>
                <li data-target="#mycarousel" data-slide-to="2"></li>
                <li data-target="#mycarousel" data-slide-to="3"></li>
            </ol>

            <!-- Carousel Items -->
            <div class="carousel-inner">
               <?php
$get_slider = "SELECT * FROM slider LIMIT 0,1";
$run_slider = mysqli_query($con, $get_slider);

while ($row = mysqli_fetch_array($run_slider)) {
    $slider_name = $row['slider_name'];
    $slider_image = $row['slider_image'];

    echo "<div class='item active'>
            <img src='admin_area/slider_images/$slider_image'>
          </div>";
}
?>

<?php
$get_slider = "SELECT * FROM slider LIMIT 1,3";
$run_slider = mysqli_query($con, $get_slider);

while ($row = mysqli_fetch_array($run_slider)) {
    $slider_name = $row['slider_name'];
    $slider_image = $row['slider_image'];
    
    echo "
    <div class='item'>
        <img src='admin_area/slider_images/$slider_image' alt='$slider_name'>
    </div>
    ";
}
?>


            </div>

            <!-- Carousel Controls -->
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
</div><!---comtainer end---->
<div id="advantage"><!---advantage start---->
	<div class="container">
		<div class="same-height-row">
			<div class="col-sm-4">
				<div class="box same-height">
					<div class="icon">
						<i class="fa fa-heart"></i>
					</div>
					<h3><a href="">BEST PRICES</a></h3> <!--- Corrected the closing tag issue in <h3> -->
					<p>You can check all other sites about the prices and then compare with us.</p>
				</div>
			</div>

			<div class="col-sm-4">
				<div class="box same-height">
					<div class="icon">
						<i class="fa fa-star"></i> <!--- Changed icon for variety -->
					</div>
					<h3><a href="">100% SATISFACTION GUARANTEED</a></h3> <!--- Fixed <h3> tag structure -->
					<p>Free returns on everything for 2 weeks.</p>
				</div>
			</div>

			<div class="col-sm-4">
				<div class="box same-height">
					<div class="icon">
						<i class="fa fa-smile-o"></i> <!--- Changed icon for variety -->
					</div>
					<h3><a href="">WE LOVE OUR CUSTOMERS</a></h3>
					<p>We are known to provide the best possible service ever.</p>
				</div>
			</div>
		</div>
	</div>
</div><!---advantage end---->
	<div id="hot"><!---hot start---->
		<div class="container">
			<div class="col-md-12-4">
				<h2>LATEST THIS WEEK</h2>
				
			</div>
			
		</div>
		
	</div><!---hot end---->
	<div id="content" class="container">
    <div class="row">
        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-3 col-xs-6 single">
            <div class="product">
                <a href="details.php">
                    <img src="admin_area/product_images/3.jpg" class="img-responsive">
                </a>
                <div class="text">
                    <h3><a href="details.php">FERTILIZER for soils</a></h3>
                    <p class="price">NGN 500</p>
                    <p class="button">
                        <a href="details.php" class="btn btn-default">View Details</a>
                        <a href="details.php" class="btn btn-primary" style="background-color: #28a745; color: #fff; border: none;">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

			</div><!---col-sm-4 col-sm-6 single end---->
			
		</div>
		
	</div>
		<!-- Footer start-->
		<?php
			include("includes/footer.php")
		?>
		<!-- Footer start-->


	<!-- Bootstrap JS (Ensure it's at the end for proper functionality) -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
