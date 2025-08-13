<!DOCTYPE html>
<html lang="en">

<head>
     <?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>
</head>

<body>
<?php $__env->startSection('content'); ?>
    <!-- Topbar Start -->
    
    <!-- Topbar End -->


    <!-- Navbar Start -->
    
    <!-- Navbar End -->


    <!-- Breadcrumb Start -->
   
    <!-- Breadcrumb End -->


    <!-- News With Sidebar Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- News Detail Start -->
                    
                    <div class="position-relative mb-3">
                        <img class="img-fluid w-100" img src="<?php echo e(asset($post->image)); ?>" style="object-fit: cover;">
                        <div class="overlay position-relative bg-light">
                            <div class="mb-3">
                                <a href="">Technology details</a>
                                <span class="px-1">/</span>
                                <span>Published on:
                                <?php echo e(date('d-m-Y', strtotime($post->created_at))); ?>

                                </span>
                            </div>
                            <div>
                                <h3 class="mb-3"><?php echo e($post->business_type); ?></h3>
                                <p style="display: inline-block; white-space: pre-wrap;"><?php echo e($post->description); ?></p>
                                
                                <p><a href="<?php echo e($post->link); ?>">click here to check more on you tube</a></p> 
                               
                            </div>
                        </div>
                    </div>
                   
                    <!-- News Detail End -->

                    <!-- Comment List Start -->
                     <div class="bg-light mb-3" style="padding: 30px;">
                        <h3 class="mb-4">Leave a comment</h3>
                        <form action="" method="POST">
                            <?php echo csrf_field(); ?>
                             <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea  name="comment" id="message" cols="30" rows="5" class="form-control"></textarea>
                            </div>
                            <div class="form-group mb-0">
                                <input type="submit" value="Leave a comment"
                                    class="btn btn-primary font-weight-semi-bold py-2 px-3">
                            </div>
                        </form>
                    </div>
                    
                        
                      
                       
                    
                    <!-- Comment List End -->

                   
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
                        <a href=""><img class="img-fluid" src="<?php echo e(asset('assets/img/news-500x280-4.jpg')); ?>"  alt=""></a>
                    </div>
                    <!-- Ads End -->

                    <!-- Popular News Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Other Topics</h3>
                        </div>
						<?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex mb-3">
                             <img src="<?php echo e(asset($item->image)); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                   <a href="<?php echo e(url('technology/'.$item->id.'/show')); ?>"><?php echo e($item->business_type); ?></a>
                                    <span class="px-1">/</span>
                                    <span>published on: <?php echo e(date('d-m-Y', strtotime($item->created_at))); ?></span>
                                </div>
                                 <a class="h6 m-0" href="<?php echo e(url('technology/'.$item->id.'/show')); ?>"><?php echo e($item->business_type); ?></a>
                            </div>
                        </div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       
                        <div class="row">
                        <div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">
                               <?php if(!empty($posts)): ?>
         <div class="paginationWrapper">
            <?php echo e($posts->links()); ?>

         </div>
         <?php endif; ?>
                              </ul>
                            </nav>
                        </div>
                    </div>
                       
                      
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
<?php echo $__env->make('menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\websites\blog\resources\views/technology/show.blade.php ENDPATH**/ ?>