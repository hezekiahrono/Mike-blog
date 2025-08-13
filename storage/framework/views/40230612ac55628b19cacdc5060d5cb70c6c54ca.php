<!DOCTYPE html>

<html lang="en">

<head>
     <?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>
</head>

<body>
 <?php $__env->startSection('content'); ?>
   <!-- News With Sidebar Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between bg-light py-2 px-4 mb-3">
                                <h3 class="m-0">Events</h3>
                                <a class="text-secondary font-weight-medium text-decoration-none" href="">View All</a>
                            </div>
                        </div>
						<?php $__currentLoopData = $event; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-6">
                            <div class="position-relative mb-3">
                                <img class="img-fluid w-100" img src="<?php echo e(asset($item->image)); ?>" style="object-fit: cover;">
                                <div class="overlay position-relative bg-light">
                                    <div class="mb-2" style="font-size: 14px;">
                                        <a href="<?php echo e(url('events/'.$item->id.'/show')); ?>">Event details</a>
                                        <span class="px-1">/</span>
                                        <span>published on: <?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                    </div>
									<div style="line-height:0.5;">
									<span style="color:pink;">Title:</span>
                                    <a class="h4" href="<?php echo e(url('events/'.$item->id.'/show')); ?>" style="white-space:pre-line; margin : 0; padding-top:0;"><?php echo e($item->title); ?>

                                       
                                    </a>
									</div>
									<div>
									
									<span style="color:pink;">Country:</span>
									
									
                                    <?php echo e($item->country->name); ?>

									</div>
									<div style="color:pink;">
									Tags:
									</div>
									
								
                                   <?php $__currentLoopData = $item -> tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							
						 <?php echo e($tag->name); ?>

						
						 
									   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
<!--                                  
                                   <?php if(strlen($item->description) > 0): ?>
                                   <p class="substr"><?php echo e(substr(trim($item->description),0,0)); ?>

                                    <span class="read-more-show hide_content" style="white-space:pre-line; margin : 0; padding-top:0;">
                                        More Information<i class="fa fa-angle-down"></i></span>
                                    <span class="read-more-content" style="margin : 0; padding-top:0;" > 
                                   
                                        <?php echo e(substr($item->description,0,strlen(trim($item->description)))); ?>

                                    <span class="read-more-hide hide_content" style="margin : 0; padding-top:0;">Less <i class="fa fa-angle-up"></i></span> </span>
                                    </p>
                                    <?php else: ?>
                           <?php echo e($item->description); ?>

                                <?php endif; ?> -->
                                  
                                </div>
                            </div>
                        </div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						
                       
                                    
                      
                    </div>
                    
                    <div class="mb-3">
                        <a href=""><img class="img-fluid w-100" src="img/ads-700x70.jpg" alt=""></a>
                    </div>
                    
                    <div class="row">
					<?php $__currentLoopData = $event; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-6">
                            <div class="d-flex mb-3">
                                <img src="<?php echo e(asset($item->image)); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                    <div class="mb-1" style="font-size: 13px;">
                                        <a href="<?php echo e(url('events/'.$item->id.'/show')); ?>">Event details</a>
                                        <span class="px-1">/</span>
                                        <span>published on: <?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                    </div>
                                    <a class="h6 m-0" href="<?php echo e(url('events/'.$item->id.'/show')); ?>"><?php echo e($item->title); ?></a>
                                   
                                </div>
                            </div>
                        </div>
						 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       </div>
                    <div class="row">
                        <div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">
                               <?php if(!empty($event)): ?>
         <div class="paginationWrapper">
            <?php echo e($event->links()); ?>

         </div>
         <?php endif; ?>
                              </ul>
                            </nav>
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
                            <p>Sign up for updates on my posts</p>
                            <div class="input-group" style="width: 100%;">
                                <input type="text" class="form-control form-control-lg" placeholder="Your Email">
                                <div class="input-group-append">
                                    <button class="btn btn-primary">Sign Up</button>
                                </div>
                            </div>
                            <small>provide your email address</small>
                        </div>
                    </div>
                    <!-- Newsletter End -->

                    <!-- Ads Start -->
                    <div class="mb-3 pb-3">
                        <a href=""><img class="img-fluid" src="img/news-500x280-4.jpg" alt=""></a>
                    </div>
                    <!-- Ads End -->

                    <!-- Popular News Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                           <small> Quick View on each story</small>
                        </div>
						<?php $__currentLoopData = $event; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex mb-3">
                            <img src="<?php echo e(asset($item->image)); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                    <a href="<?php echo e(url('events/'.$item->id.'/show')); ?>">Event details</a>
                                    <span class="px-1">/</span>
                                    <span>published on: <?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                </div>
                                <a class="h6 m-0" href="<?php echo e(url('events/'.$item->id.'/show')); ?>"><?php echo e($item->title); ?></a>
                            </div>
                        </div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <!-- Popular News End -->

                    <!-- Tags Start -->
					
					  <!-- Tags End -->
                   
    <!-- News With Sidebar End -->


    <!-- Footer Start -->
	<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<?php $__env->stopSection(); ?>
   
</body>

</html>
<?php echo $__env->make('menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\websites\blog\resources\views/events/category.blade.php ENDPATH**/ ?>