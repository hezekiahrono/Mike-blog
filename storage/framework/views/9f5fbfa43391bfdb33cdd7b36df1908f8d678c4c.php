<html>
<head>
    <meta charset="utf-8">
    <title>NEWSROOM - Free Bootstrap Magazine Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">   

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/lib/owlcarousel/designs/owl.carousel.min.css')); ?>">
    <!-- Customized Bootstrap Stylesheet -->
   
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/readmore.css')); ?>">
	<?php echo $__env->yieldContent('css'); ?>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row align-items-center bg-light px-lg-5">
            <div class="col-12 col-md-8">
                <div class="d-flex justify-content-between">
                    <div class="bg-primary text-white text-center py-2" style="width: 100px;">Trending</div>
                    <div class="owl-carousel owl-carousel-1 tranding-carousel position-relative d-inline-flex align-items-center ml-3" style="width: calc(100% - 100px); padding-left: 90px;">
                        <div class="text-truncate"><a class="text-secondary" href="">Glad to welcome you to:</a></div>
                        <div class="text-truncate"><a class="text-secondary" href="">Michael JJ Room</a></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-right d-none d-md-block">
                <?php echo e(date('d-m-Y', strtotime($mytime))); ?>

            </div>
        </div>
       
    </div>
    <!-- Topbar End -->
	
	<!-- Navbar Start -->
    <div class="container-fluid p-0 mb-3">
        <nav class="navbar navbar-expand-lg bg-light navbar-light py-2 py-lg-0 px-lg-5">
          
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-0 px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mr-auto py-0">
                    <a href="<?php echo e(url( '/')); ?>" class="nav-item nav-link">Home</a>
                    <!-- <a href="<?php echo e(url('category')); ?>" class="nav-item nav-link active">Categories</a>
                    <a href="<?php echo e(url('single')); ?>" class="nav-item nav-link">Single News</a> -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Topics</a>
                        <div class="dropdown-menu rounded-0 m-0">
                        <a href="<?php echo e(url('testing/category')); ?>" class="dropdown-item">General Blog</a>
                            <a href="<?php echo e(url('sports/entcategory')); ?>" class="dropdown-item">Sports</a>
                            <a href="<?php echo e(url('ent/entcategory')); ?>" class="dropdown-item">entertainment</a>
                            <a href="<?php echo e(url('business/busicategory')); ?>" class="dropdown-item">Business</a>
                            <a href="<?php echo e(url('admin/techcategory')); ?>" class="dropdown-item">Technology</a>
                             <a href="<?php echo e(url('event/eventcategory')); ?>" class="dropdown-item">Events</a>
                        </div>
                    </div>
                    <a href="<?php echo e(url('contact')); ?>" class="nav-item nav-link">Contact</a>
                </div>
                <div class="input-group ml-auto" style="width: 100%; max-width: 300px;">
                    <input type="text" class="form-control" placeholder="Keyword">
                    <div class="input-group-append">
                        <button class="input-group-text text-secondary"><i
                                class="fa fa-search"></i></button>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    
	 
	
	<?php echo $__env->yieldContent('content'); ?>
	<div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Tags</h3>
                        </div>
                        <div class="d-flex flex-wrap m-n1">
                           
                            <a href="<?php echo e(url('business/busicategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Business</a>
                            <a href="<?php echo e(url('sports/entcategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Sports</a>
                            <a href="<?php echo e(url('admin/techcategory')); ?>"  class="btn btn-sm btn-outline-secondary m-1">Technology</a>
                            <a href="<?php echo e(url('ent/entcategory')); ?>"  class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
                            <a href="<?php echo e(url('ent/entcategory')); ?>"  class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
							<a href="<?php echo e(url('event/eventcategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Events</a>
                        </div>
                    </div>
                    <!-- Tags End -->
                </div>
            </div>
        </div>
    </div>
    </div>
	
	<!-- Footer Start -->
     <div class="container-fluid bg-light pt-5 px-sm-3 px-md-5" style="padding-left:250px !important;">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="index.html" class="navbar-brand">
                    <h1 class="mb-2 mt-n2 display-5 text-uppercase"><span class="text-primary"><small>Michael JJ'S </span>Room</small> </h1>
                </a>
                <p>check me out in the following platforms</p>
                <div class="d-flex justify-content-start mt-4">
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Categories</h4>
                <div class="d-flex flex-wrap m-n1">
                    <a href="<?php echo e(url('business/busicategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Business</a>
                            <a href="<?php echo e(url('sports/entcategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Sports</a>
                            <a href="<?php echo e(url('admin/techcategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Technology</a>
                            <a href="<?php echo e(url('ent/entcategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
							<a href="<?php echo e(url('event/eventcategory')); ?>" class="btn btn-sm btn-outline-secondary m-1">Events</a>
                </div>
            </div>
          
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Quick Links</h4>
                <div class="d-flex flex-wrap m-n1">
                    <a class="btn btn-sm btn-outline-secondary m-1" href="#"></i>About</a>
                    <a class="btn btn-sm btn-outline-secondary m-1" href="#"></i>Advertise</a>
                    <a class="btn btn-sm btn-outline-secondary m-1" href="#"></i>Privacy & policy</a>
                    <a class="btn btn-sm btn-outline-secondary m-1" href="#">Terms & conditions</a>
                    <a class="btn btn-sm btn-outline-secondary m-1" href="#">Contact</a>
                </div>
            </div>
        </div>
		 <p class="m-0 text-center" >
            &copy; <a class="font-weight-bold" href="#">Michael JJ Room</a>. All Rights Reserved. 
			
			<!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
			Designed by <a class="font-weight-bold" href="https://htmlcodex.com">Hezekiah Rono</a>
        </p>
    </div>
    
   
    <!-- Footer End -->
	
	<!-- Back to Top -->
    <a href="#" class="btn btn-dark back-to-top"><i class="fa fa-angle-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
   
    <script src="<?php echo e(asset('assets/lib/easing/easing.min.js')); ?>"></script>
   
    <script src="<?php echo e(asset('assets/lib/owlcarousel/owl.carousel.min.js')); ?>"></script>

    <!-- Contact Javascript File -->
   
    <script src="<?php echo e(asset('assets/mail/jqBootstrapValidation.min.js')); ?>"></script>
    
    <script src="<?php echo e(asset('assets/mail/contact.js')); ?>"></script>

    <!-- Template Javascript -->
    
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
    <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
<script src="<?php echo e(asset('assets/js/readmore.js')); ?>"></script>
  <?php echo $__env->yieldContent('scripts'); ?>
</body>

</html><?php /**PATH C:\websites\blog\resources\views/menu.blade.php ENDPATH**/ ?>