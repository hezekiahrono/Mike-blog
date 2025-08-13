<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
    <meta charset="utf-8">
    <title>Welcome to Mikes blog</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">
    

    <!-- Favicon -->
    
   

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">   

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
   

    <!-- Customized Bootstrap Stylesheet -->
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/lib/owlcarousel/designs/owl.carousel.min.css')); ?>">

        <title>Blog</title>

        
       
        <?php echo $__env->yieldContent('css'); ?>
    </head>
    <body>
    
                
    <div class="container-fluid">
        <div class="row align-items-center bg-light px-lg-5">
            <div class="col-12 col-md-8">
                <div class="d-flex justify-content-between">
                    <div class="bg-primary text-white text-center py-2" style="width: 100px;">Trending</div>
                    <div class="owl-carousel owl-carousel-1 tranding-carousel position-relative d-inline-flex align-items-center ml-3" style="width: calc(100% - 100px); padding-left: 90px;">
                        <div class="text-truncate"><a class="text-secondary" href="">Check my profile</a></div>
                        <div class="text-truncate"><a class="text-secondary" href="">check for more information</a></div>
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
            <a href="" class="navbar-brand d-block d-lg-none">
                <h1 class="m-0 display-5 text-uppercase"><span class="text-primary">Mike's</span>Room</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-0 px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mr-auto py-0">
                   
                   
                    <a href="<?php echo e(url( '/')); ?>" class="nav-item nav-link active">Home</a>
                    <!-- <a href="<?php echo e(url('category')); ?>" class="nav-item nav-link">Categories</a>
                   
                    <a href="<?php echo e(url('single')); ?>" class="nav-item nav-link">Single News</a> -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Topics</a>
                        <div class="dropdown-menu rounded-0 m-0">
                            <a href="<?php echo e(url('testing/category')); ?>" class="dropdown-item">General Blog</a>
                            <a href="<?php echo e(url('sports/entcategory')); ?>" class="dropdown-item">Sports</a>
                            <a href="<?php echo e(url('ent/entcategory')); ?>"  class="dropdown-item">entertainment</a>
                            <a href="<?php echo e(url('business/busicategory')); ?>" class="dropdown-item">Business</a>
                            <a href="<?php echo e(url('admin/techcategory')); ?>" class="dropdown-item">Technology</a>
                             <a href="<?php echo e(url('event/eventcategory')); ?>" class="dropdown-item">Events</a>
                              <a href="<?php echo e(url('villas')); ?>" class="dropdown-item">Villa</a>
                        </div>
                    </div>
                    
                    <a href="<?php echo e(url('contact')); ?>" class="nav-item nav-link">Contact</a>
                   
   <a href="<?php echo e(route('login')); ?>" class="nav-item nav-link">Login</a>
   <a href="<?php echo e(route('register')); ?>" class="nav-item nav-link">Register</a>
  
   
   
    

   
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
	<div class="content">
      <?php echo $__env->yieldContent('content'); ?>
       
      </div>
    <!-- Navbar End -->


    <!-- Top News Slider Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="owl-carousel owl-carousel-2 carousel-item-3 position-relative">
            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-flex">
                
                <img img src="<?php echo e(asset($item->image)); ?>" style="width: 80px; height: 80px; object-fit: cover;">
                <div class="d-flex align-items-center bg-light px-3" style="height: 80px;">
                    <a href="" class="text-secondary font-weight-semi-bold"><?php echo e($item->name); ?></a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

               
              
            </div>
        </div>
    </div>
    <!-- Top News Slider End -->


    <!-- Main News Slider Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="owl-carousel owl-carousel-2 carousel-item-1 position-relative mb-3 mb-lg-0">
                    <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="position-relative overflow-hidden" style="height: 435px;">
                            <img class="img-fluid h-100"  img src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                            <div class="overlay">
                                <div class="mb-1">
                                    <a class="text-white" href=""><?php echo e($item->name); ?></a>
                                    <span class="px-2 text-white">/</span>
                                    <a class="text-white" href=""><?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></a>
                                </div>
                                <a class="h2 m-0 text-white font-weight-bold" href="<?php echo e(url('contact')); ?>"><?php echo e($item->name); ?></a>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       
                       
                    </div>
                </div>
				
                <div class="col-lg-4">
                    <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Topics</h3>
                        <a class="text-secondary font-weight-medium text-decoration-none" href="">View All</a>
                    </div>
					 <div class="position-relative overflow-hidden mb-3" style="height: 80px;">
                        <img class="img-fluid w-100 h-100"  src="<?php echo e(asset('assets/img/cat-500x80-1.jpg')); ?>" style="object-fit: cover;">
                        <a href="<?php echo e(url('admin/category')); ?>" class="overlay align-items-center justify-content-center h4 m-0 text-white text-decoration-none">
                            General Blog
                        </a>
                    </div>
                    <div class="position-relative overflow-hidden mb-3" style="height: 80px;">
                        <img class="img-fluid w-100 h-100"  src="<?php echo e(asset('assets/img/cat-500x80-1.jpg')); ?>" style="object-fit: cover;">
                        <a href="<?php echo e(url('business/busicategory')); ?>" class="overlay align-items-center justify-content-center h4 m-0 text-white text-decoration-none">
                            Business
                        </a>
                    </div>
                    <div class="position-relative overflow-hidden mb-3" style="height: 80px;">
                        <img class="img-fluid w-100 h-100"  src="<?php echo e(asset('assets/img/cat-500x80-2.jpg')); ?>" style="object-fit: cover;">
                        <a href="<?php echo e(url('admin/techcategory')); ?>" class="overlay align-items-center justify-content-center h4 m-0 text-white text-decoration-none">
                            Technology
                        </a>
                    </div>
                    <div class="position-relative overflow-hidden mb-3" style="height: 80px;">
                        <img class="img-fluid w-100 h-100"  src="<?php echo e(asset('assets/img/cat-500x80-3.jpg')); ?>" style="object-fit: cover;">
                        <a href="<?php echo e(url('entertainment/entcategory')); ?>" class="overlay align-items-center justify-content-center h4 m-0 text-white text-decoration-none">
                            Entertainment
                        </a>
                    </div>
                    <div class="position-relative overflow-hidden" style="height: 80px;">
                        <img class="img-fluid w-100 h-100" src="<?php echo e(asset('assets/img/cat-500x80-4.jpg')); ?>" style="object-fit: cover;">
                        <a href="<?php echo e(url('sport/entcategory')); ?>" class="overlay align-items-center justify-content-center h4 m-0 text-white text-decoration-none">
                            Sports
                        </a>
                    </div>
                </div>
				
            </div>
        </div>
    </div>
    <!-- Main News Slider End -->


    <!-- Featured News Slider Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                <h3 class="m-0">Recent Topics</h3>
                <a class="text-secondary font-weight-medium text-decoration-none" href="">View All</a>
            </div>
            <div class="owl-carousel owl-carousel-2 carousel-item-4 position-relative">
			 <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="position-relative overflow-hidden" style="height: 300px;">
                    <img class="img-fluid w-100 h-100"  src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                    <div class="overlay">
                        <div class="mb-1" style="font-size: 13px;">
                            <a class="text-white" href="<?php echo e(url('admin/'.$item->id.'/show')); ?>"><?php echo e($item->name); ?></a>
                            <span class="px-1 text-white">/</span>
                            <a class="text-white" href="<?php echo e(url('admin/'.$item->id.'/show')); ?>"><?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></a>
                        </div>
                        <a class="h4 m-0 text-white" href="<?php echo e(url('admin/'.$item->id.'/show')); ?>">Learn More</a>
                    </div>
                </div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               
               
               
               
            </div>
        </div>
    </div>
    </div>
    <!-- Featured News Slider End -->


    <!-- Category News Slider Start -->
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 py-3">
                    <div class="bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Business</h3>
                    </div>
                    <div class="owl-carousel owl-carousel-3 carousel-item-2 position-relative">
                    <?php $__currentLoopData = $business; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="position-relative">
                            <img class="img-fluid w-100" src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                            <div class="overlay position-relative bg-light">
                                <div class="mb-2" style="font-size: 13px;">
                                    <a href="<?php echo e(url('business/'.$item->id.'/show')); ?>"><?php echo e($item->business_type); ?></a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                </div>
                                <a class="h4 m-0" href="<?php echo e(url('business/'.$item->id.'/show')); ?>"><?php echo e($item->business_type); ?></a>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       
                      
                    </div>
                </div>
                <div class="col-lg-6 py-3">
                    <div class="bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Technology</h3>
                    </div>
                    <div class="owl-carousel owl-carousel-3 carousel-item-2 position-relative">
                    <?php $__currentLoopData = $technology; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="position-relative">
                            <img class="img-fluid w-100"   src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                            <div class="overlay position-relative bg-light">
                                <div class="mb-2" style="font-size: 13px;">
                                    <a  href="<?php echo e(url('technology/'.$item->id.'/show')); ?>"><?php echo e($item->business_type); ?></a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                </div>
                                <a class="h4 m-0"  href="<?php echo e(url('technology/'.$item->id.'/show')); ?>"><?php echo e($item->business_type); ?></a>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Category News Slider End -->


    <!-- Category News Slider Start -->
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 py-3">
                    <div class="bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Entertainment</h3>
                    </div>
                    <div class="owl-carousel owl-carousel-3 carousel-item-2 position-relative">
                    <?php $__currentLoopData = $entertainment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="position-relative">
                            <img class="img-fluid w-100"  src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                            <div class="overlay position-relative bg-light">
                                <div class="mb-2" style="font-size: 13px;">
                                    <a href="<?php echo e(url('entertainment/'.$item->id.'/show')); ?>"><?php echo e($item->ent_type); ?></a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                </div>
                                <a class="h4 m-0" href=""><?php echo e($item->ent_type); ?></a>
                               
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       
                       
                    </div>
                </div>
                <div class="col-lg-6 py-3">
                    <div class="bg-light py-2 px-4 mb-3">
                        <h3 class="m-0">Sports</h3>
                    </div>
                    <div class="owl-carousel owl-carousel-3 carousel-item-2 position-relative">
                    <?php $__currentLoopData = $sport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="position-relative">
                            <img class="img-fluid w-100"  src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                            <div class="overlay position-relative bg-light">
                                <div class="mb-2" style="font-size: 13px;">
                                    <a href="<?php echo e(url('sport/'.$item->id.'/show')); ?>"><?php echo e($item->sport_type); ?></a>
                                    <span class="px-1">/</span>
                                    <span>created on <?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                </div>
                                <a class="h4 m-0" href="<?php echo e(url('sport/'.$item->id.'/show')); ?>">Check out more</a>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Category News Slider End -->


    <!-- News With Sidebar Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                                <h3 class="m-0">Various Topics</h3>
                                <a class="text-secondary font-weight-medium text-decoration-none" href="">View All</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mb-3">
                                <img class="img-fluid w-100"  src="<?php echo e(asset('assets/img/mike1.jfif')); ?>" style="object-fit: cover;">
                                <div class="overlay position-relative bg-light">
                                    <div class="mb-2" style="font-size: 14px;">
                                        <a href="">Sports</a>
                                        <span class="px-1">/</span>
                                        <span style="color:white;"> <?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h4" href="">Check out sport posts </a>
                                    <!-- <p class="m-0">paragraph z.</p> -->
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img src="<?php echo e(asset('assets/img/mike2.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">Sports</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out sport posts </a>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img  src="<?php echo e(asset('assets/img/mik3.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">Sports</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out sport posts</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mb-3">
                                <img class="img-fluid w-100"  src="<?php echo e(asset('assets/img/mike4.jfif')); ?>" style="object-fit: cover;">
                                <div class="overlay position-relative bg-light">
                                    <div class="mb-2" style="font-size: 14px;">
                                        <a href="">business</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h4" href="">Check out business posts</a>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img src="<?php echo e(asset('assets/img/mike5.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">business</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out business posts</a>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img src="<?php echo e(asset('assets/img/mike6.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">Business</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out business posts</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                                <h3 class="m-0">Latest</h3>
                                <a class="text-secondary font-weight-medium text-decoration-none" href="">View All</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mb-3">
                                <img class="img-fluid w-100"  src="<?php echo e(asset('assets/img/mike1.jfif')); ?>" style="object-fit: cover;">
                                <div class="overlay position-relative bg-light">
                                    <div class="mb-2" style="font-size: 14px;">
                                        <a href="">entertainment</a>
                                        <span class="px-1">/</span>
                                        <span> <?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img src="<?php echo e(asset('assets/img/mike2.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">entertainment</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out entertainment posts</a>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img  src="<?php echo e(asset('assets/img/mik3.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">entertainment</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out entertainment posts</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mb-3">
                                <img class="img-fluid w-100"  src="<?php echo e(asset('assets/img/mike4.jfif')); ?>" style="object-fit: cover;">
                                <div class="overlay position-relative bg-light">
                                    <div class="mb-2" style="font-size: 14px;">
                                        <a href="">Technology</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h4" href="">Check out technology posts</a>
                                   
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img  src="<?php echo e(asset('assets/img/mike5.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">Technology</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out technology posts</a>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <img src="<?php echo e(asset('assets/img/mike6.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="">Technology</a>
                                        <span class="px-1">/</span>
                                        <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="">Check out technology posts</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 pt-3 pt-lg-0">
                    <!-- Social Follow Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Follow Us</h3>
                        </div>
                        <div class="d-flex mb-3">
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none mr-2" style="background: #39569E;">
                                <small class="fab fa-facebook-f mr-2"></small><small>12,345 Fans</small>
                            </a>
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none ml-2" style="background: #52AAF4;">
                                <small class="fab fa-twitter mr-2"></small><small>12,345 Followers</small>
                            </a>
                        </div>
                        <div class="d-flex mb-3">
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none mr-2" style="background: #0185AE;">
                                <small class="fab fa-linkedin-in mr-2"></small><small>12,345 Connects</small>
                            </a>
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none ml-2" style="background: #C8359D;">
                                <small class="fab fa-instagram mr-2"></small><small>12,345 Followers</small>
                            </a>
                        </div>
                        <div class="d-flex mb-3">
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none mr-2" style="background: #DC472E;">
                                <small class="fab fa-youtube mr-2"></small><small>12,345 Subscribers</small>
                            </a>
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none ml-2" style="background: #1AB7EA;">
                                <small class="fab fa-vimeo-v mr-2"></small><small>12,345 Followers</small>
                            </a>
                        </div>
                    </div>
                    <!-- Social Follow End -->

                    <!-- Newsletter Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Newsletter</h3>
                        </div>
                        <div class="bg-light text-center p-4 mb-3">
                            <p>Provide your email address to sign up for my blog</p>
                            <div class="input-group" style="width: 100%;">
                                <input type="text" class="form-control form-control-lg" placeholder="Your Email">
                                <div class="input-group-append">
                                    <button class="btn btn-primary">Sign Up</button>
                                </div>
                            </div>
                            <small>Provide valid email address</small>
                        </div>
                    </div>
                    <!-- Newsletter End -->

                    <!-- Ads Start -->
                    <div class="mb-3 pb-3">
                        <a href=""><img class="img-fluid"  src="<?php echo e(asset('assets/img/news-500x280-4.jpg')); ?>" alt=""></a>
                    </div>
                    <!-- Ads End -->

                    <!-- Popular News Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Trending</h3>
                        </div>
                        <div class="d-flex mb-3">
                            <img src="<?php echo e(asset('assets/img/mike1.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="">General</a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                </div>
                                <a class="h6 m-0" href="">General link</a>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <img src="<?php echo e(asset('assets/img/mike2.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="">Entertainment</a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                </div>
                                <a class="h6 m-0" href="">Entertainment link</a>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <img src="<?php echo e(asset('assets/img/mik3.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="">Technology</a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                </div>
                                <a class="h6 m-0" href="">technology link</a>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <img src="<?php echo e(asset('assets/img/mike4.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="">business</a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                </div>
                                <a class="h6 m-0" href="">business link</a>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <img src="<?php echo e(asset('assets/img/mike5.jfif')); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="">sport</a>
                                    <span class="px-1">/</span>
                                    <span><?php echo e(date('d-m-Y', strtotime($mytime))); ?></span>
                                </div>
                                <a class="h6 m-0" href="">Sport Link</a>
                            </div>
                        </div>
                    </div>
                    <!-- Popular News End -->

                    <!-- Tags Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Tags</h3>
                        </div>
                        <div class="d-flex flex-wrap m-n1">
                                                <a href="" class="btn btn-sm btn-outline-secondary m-1">Business</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Sports</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Technology</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">General</a>
                        </div>
                    </div>
                    <!-- Tags End -->
    </div>
    </div>
                </div>
            </div>
        </div>
    <!-- News With Sidebar End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-light pt-5 px-sm-3 px-md-5">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="index.html" class="navbar-brand">
                    <h1 class="mb-2 mt-n2 display-5 text-uppercase"><span class="text-primary"><small>Michael</small> </span><small>jj254</small></h1>
                </a>
                <p>Check me out in the following platforms</p>
                <div class="d-flex justify-content-start mt-4">
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-outline-secondary text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Topics</h4>
                <div class="d-flex flex-wrap m-n1">
                     <a href="" class="btn btn-sm btn-outline-secondary m-1">Business</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Sports</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Technology</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">General</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Tags</h4>
                <div class="d-flex flex-wrap m-n1">
                   
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Business</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Sports</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Technology</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
                    <a href="" class="btn btn-sm btn-outline-secondary m-1">General</a>
                    
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="font-weight-bold mb-4">Quick Links</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right text-dark mr-2"></i>About</a>
                    <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right text-dark mr-2"></i>Advertise</a>
                    <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right text-dark mr-2"></i>Privacy & policy</a>
                    <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right text-dark mr-2"></i>Terms & conditions</a>
                    <a class="text-secondary" href="#"><i class="fa fa-angle-right text-dark mr-2"></i>Contact</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4 px-sm-3 px-md-5">
        <p class="m-0 text-center">
            &copy; <a class="font-weight-bold" href="#">Michael jj254</a>. All Rights Reserved. 
			
			<!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
			Designed by <a class="font-weight-bold" href="https://www.linkedin.com/in/hezekiah-rono-780aa2133">Hezekiah Rono</a>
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
	 <?php echo $__env->yieldContent('scripts'); ?>
</body>

</html>

            
   
<?php /**PATH C:\websites\blog\resources\views/welcome.blade.php ENDPATH**/ ?>