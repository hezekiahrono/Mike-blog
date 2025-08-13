<!DOCTYPE html>
<html>
<head>
<title>W3.CSS Template</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Oswald">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open Sans">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
h1,h2,h3,h4,h5,h6 {font-family: "Oswald"}
body {font-family: "Open Sans"}
</style>
</head>
<body class="w3-light-grey">

<!-- Navigation bar with social media icons -->
<div class="w3-bar w3-black w3-hide-small">
 <a href="<?php echo e(url( '/')); ?>" class="w3-bar-item w3-button">Home</a>
 <a href="<?php echo e(url('testing/category')); ?>" class="w3-bar-item w3-button"><i>Blog</i></a>
  <a href="<?php echo e(url('event/eventcategory')); ?>" class="w3-bar-item w3-button"><i>Event</i></a>
  <a href="<?php echo e(url('sports/entcategory')); ?>" class="w3-bar-item w3-button"><i>Sports</i></a>
  <a href="<?php echo e(url('ent/entcategory')); ?>" class="w3-bar-item w3-button"><i>entertainment</i></a>
  <a href="<?php echo e(url('business/busicategory')); ?>" class="w3-bar-item w3-button"><i>Business</i></a>
  <a href="<?php echo e(url('admin/techcategory')); ?>" class="w3-bar-item w3-button"><i>Technology</i></a>
    <?php if(auth()->guard()->guest()): ?>
	<span  style="position: fixed; right: 15px; z-index: 1000;">
   <a href="<?php echo e(route('login')); ?>" class="w3-bar-item w3-button">Log in</a>
   <a href="<?php echo e(route('register')); ?>" class="w3-bar-item w3-button">Register</a>
   </span>
   <?php else: ?>
	   <span class="w3-bar-item w3-button"
    style="position: fixed;
 
  right: 90px;
  z-index: 1000;">
   <?php echo e($userName); ?>

   
   </span>
	   <a href="<?php echo e(route('logout')); ?>" class="w3-bar-item w3-button" 
   style="position: fixed;
 
  right: 15px;
  z-index: 1000;">Logout</a>

   <?php endif; ?>
  
</div>
 

 
  
<!-- w3-content defines a container for fixed size centered content, 
and is wrapped around the whole page content, except for the footer in this example -->
<div class="w3-content" style="max-width:1600px">

  <!-- Header -->
  

  <!-- Image header -->
  

  <!-- Grid -->
  <div class="w3-row w3-padding w3-border">

    <!-- Blog entries -->
    <div class="w3-col l8 s12">
    
      <!-- Blog entry -->
      <div class="w3-container w3-white w3-margin w3-padding-large">
        <div class="w3-center">
          <h3><?php echo e($event->title); ?></h3>
          <h5>Published on, <span class="w3-opacity"><?php echo e(date('d-m-Y', strtotime($event->created_at))); ?></span></h5>
        </div>

        <div class="w3-justify">
          <img src="<?php echo e(asset($event->image)); ?>" alt="Girl Hat" style="object-fit: cover;display: block; margin: auto;  width: 50%;" class="w3-padding-16">
		 <?php if(auth()->guard()->check()): ?>
     <div class="form-container" 
     style="display: flex;
        gap: 10px;
        align-items: flex-start;">

        
		   <form action="<?php echo e(route('events.like', $event)); ?>" method="POST">
		   <?php echo csrf_field(); ?>
		    <?php if($event->isLikedby(auth()->user())): ?>
       
		  <button type="submit" class="w3-button w3-white w3-border" 
	  style= "display: inline-block;margin-right: 10px; background-color: DodgerBlue !important; color:whitesmoke !important; width: fit-content;">
	  <b><?php echo e($event->likes()->count()); ?> <i class="fa fa-thumbs-up"></i> unlike</b></button>
	   <?php else: ?>
		    <button type="submit" class="w3-button w3-white w3-border" style= "display: inline-block;margin-right: 10px;
		   background-color: DodgerBlue !important; color:whitesmoke !important; width: fit-content;">
		   <b><i class="fa fa-thumbs-up"></i><?php echo e($event->likes()->count()); ?> likes</b>
	    <?php endif; ?>
		</button> 
	   </form>
	   

     
    
      <form action="<?php echo e(route('events.save', $event)); ?>" method="POST">
         <?php echo csrf_field(); ?>
          <?php if($event->isSavedBy(auth()->user())): ?>
		   <button type="submit" class="w3-button w3-white w3-border"
		 
		   style= "display:inline-block;background-color:Orange !important;width: fit-content;margin-right: 10px;color:whitesmoke !important; "><?php echo e($event->savedevent()->count()); ?> <b>Cancel Event</b></button>
       <?php else: ?>
        <button type="submit" class="w3-button w3-white w3-border"
		 
		   style= "display:inline-block;background-color:Orange !important;width: fit-content;margin-right: 10px;"><?php echo e($event->savedevent()->count()); ?> <b>save event</b>
       <?php endif; ?>
      </button>


</form>
     

 
<form action="<?php echo e(route('events.attendings', $event)); ?>" method="POST">
   <?php echo csrf_field(); ?>
    <?php if($event->isAttendeddBy(auth()->user())): ?>
		   <button type="submit" class="w3-button w3-white w3-border" style= "display: inline-block; width: fit-content; background-color:indigo !important;
		   margin-right: 10px; color:whitesmoke !important;"><?php echo e($event->attendants()->count()); ?> <b>Cancel Attendence</b></button>
       <?php else: ?>
        <button type="submit" class="w3-button w3-white w3-border" style= "display: inline-block; width: fit-content; background-color:indigo !important;
		   margin-right: 10px;color:whitesmoke !important; "><?php echo e($event->attendants()->count()); ?> <b>Attendings</b>
       <?php endif; ?>
       </button>
       </form>
		  
</div>
		 <?php endif; ?>
		  <p style="background-color:black; color:whitesmoke;  width: fit-content;">User info</p>
          <p><strong><?php echo e($event->user->name); ?></strong><p></p> <?php echo e($event->user->email); ?></p>
          <p class="w3-left">
            
		
	   
		  
	  
	 
	  
          <p class="w3-right"><button class="w3-button w3-black" onclick="myFunction('demo1')" id="myBtn"><?php echo e($event->comments()->count()); ?> <b>Comments  </b> <span class="w3-tag w3-white"></span></button></p>
          <p class="w3-clear"></p>


		  
          <div class="w3-row w3-margin-bottom" id="demo1" style="display:none">
            <hr>
			 
			 
            
			  <?php $__currentLoopData = $event->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			     <div class="w3-col l10 m9">
			 <div class="w3-col l2 m3">
                <img src="<?php echo e(asset($event->image)); ?>" style="width:90px;">
				 <hr>
              </div>
			  
			<h4><?php echo e($comment->user->name); ?> <span class="w3-opacity w3-medium"><?php echo e($comment->created_at->diffForHumans()); ?></span></h4>
                <p> <?php echo e($comment->content); ?></p>
				
				
				</div>
			  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			   </div>
			 
        </div>
      </div>
      <hr>

    

      <!-- Blog entry -->
	 
      <div class="w3-container w3-white w3-margin w3-padding-large">
	  <?php if(auth()->guard()->check()): ?>
        <div class="w3-center">
          <h3 style="background-color:black; color:whitesmoke; width: fit-content;margin-left: auto;margin-right: auto;">Leave a comment</h3>
         
        </div>

      
        <div class="w3-justify">
           <div class="w3-col l2 m3">
                <img src="<?php echo e(asset($event->image)); ?>" style="width:90px;">
				 <hr>
              </div>
       
         
           <!-- <p class="w3-left"><button class="w3-button w3-white w3-border" onclick="likeFunction(this)"><b><i class="fa fa-thumbs-up"></i> Like</b></button></p>-->
          <p class="w3-right"><button class="w3-button w3-black" onclick="myFunction('demo3')"><b>Comment</b> <span class="w3-tag w3-white"></span></button></p>
          <p class="w3-clear"></p>
          
          <!-- Example of comment field -->
          <div id="demo3" style="display:none">
            <hr>
            <div class="w3-row w3-margin-bottom">
              
              <div class="form-group">
                  <form action="<?php echo e(route('events.comments.store', $event)); ?>"  method="POST">
                            <?php echo csrf_field(); ?>
                           
                                <label for="message">Message *</label>
                                <textarea  name="content" id="message" cols="30" rows="5" class="form-control"
								style= "width: 100%; height: 150px; padding: 12px 20px; box-sizing: border-box;
								border: 2px solid #ccc; border-radius: 4px; background-color: #f8f8f8; font-size: 16px; resize: none;"
								></textarea>
                          
                            <div class="form-group mb-0">
                                <input type="submit" value="Leave a comment"
                                    class="btn btn-primary font-weight-semi-bold py-2 px-3" style="background-color: #f44336 !important; color:whitesmoke;">
                            </div>
                        </form>
              </div>
            </div>
           
          
          </div>  
		
        </div>
		 <?php endif; ?>
		
		
      </div>
	 
      
    <!-- END BLOG ENTRIES -->
    </div>

    <!-- About/Information menu -->
    <div class="w3-col l4">
      <!-- About Card -->
      <div class="w3-white w3-margin">
        <img src="<?php echo e(asset($event->image)); ?>" alt="Jane" style="width:90px" class="w3-grayscale">
		<br><br>
        <div class="w3-container w3-black">
          <h4><?php echo e($event->description); ?></h4>
		   <h5><?php echo e($event->city->name); ?></h5>
          <p>Event starts on <?php echo e(date('d-m-Y', strtotime($event->created_at))); ?> at <?php echo e($event->start_time); ?></p>
        </div>
      </div>
      <hr>

      <!-- Posts -->
	 
      <div class="w3-white w3-margin">
        <div class="w3-container w3-padding w3-black">
          <h4>Other Posts</h4>
        </div>
		 <?php $__currentLoopData = $evente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <ul class="w3-ul w3-hoverable w3-white">
		
          <li class="w3-padding-16">
            <img src="<?php echo e(asset($item->image)); ?>" alt="Image" class="w3-left w3-margin-right" style="width:50px">
			 <br>
			  <span class="w3-large"><?php echo e($item->title); ?></span>
            <br>
            <a href="<?php echo e(url('events/'.$item->id.'/show')); ?>" style="background-color:black; color:white; text-decoration:none;">check details</a>
            
          </li>
		   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         
        
         
        </ul>
      </div>
	  
                        <div class="row">
                        <div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">
                               <?php if(!empty($evente)): ?>
         <div class="paginationWrapper" style="background-color: #f44336 !important; color:whitesmoke;">
            <?php echo e($evente->links()); ?>

         </div>
         <?php endif; ?>
                              </ul>
                            </nav>
                        </div>
                    </div>
	 
      <hr>

    

      <!-- Tags -->
      <div class="w3-white w3-margin">
        <div class="w3-container w3-padding w3-black">
          <h4>Tags</h4>
        </div>
        <div class="w3-container w3-white" >
          <p>
            <a style="text-decoration: none;" href="<?php echo e(url('testing/category')); ?>" class="w3-tag w3-light-grey w3-margin-bottom">General Blog</a>
			<a  style="text-decoration: none;" href="<?php echo e(url('event/eventcategory')); ?>" class="w3-tag w3-light-grey w3-small w3-margin-bottom">Event</a> 
            <a style="text-decoration: none;" href="<?php echo e(url('sports/entcategory')); ?>" class="w3-tag w3-light-grey w3-small w3-margin-bottom">Sports</a> 
            <a style="text-decoration: none;" href="<?php echo e(url('ent/entcategory')); ?>" class="w3-tag w3-light-grey w3-small w3-margin-bottom">entertainment</a> 
            <a style="text-decoration: none;" href="<?php echo e(url('business/busicategory')); ?>" class="w3-tag w3-light-grey w3-small w3-margin-bottom">Business</a>  
            <a style="text-decoration: none;" href="<?php echo e(url('admin/techcategory')); ?>" class="w3-tag w3-light-grey w3-small w3-margin-bottom">Technology</a> 
          </p>
        </div>
      </div>
      <hr>


      <div class="w3-white w3-margin">
        <div class="w3-container w3-padding w3-black">
          <h4>Follow Me</h4>
        </div>
        <div class="w3-container w3-xlarge w3-padding">
          <i class="fa fa-facebook-official w3-hover-opacity"></i>
          <i class="fa fa-instagram w3-hover-opacity"></i>
          <i class="fa fa-snapchat w3-hover-opacity"></i>
          <i class="fa fa-pinterest-p w3-hover-opacity"></i>
          <i class="fa fa-twitter w3-hover-opacity"></i>
          <i class="fa fa-linkedin w3-hover-opacity"></i>
        </div>
      </div>
      <hr>
      
      <!-- Subscribe -->
      <div class="w3-white w3-margin">
        <div class="w3-container w3-padding w3-black">
          <h4>Subscribe</h4>
        </div>
        <div class="w3-container w3-white">
          <p>Enter your e-mail below and get notified on the latest blog posts.</p>
          <p><input class="w3-input w3-border" type="text" placeholder="Enter e-mail" style="width:100%"></p>
          <p><button type="button" onclick="document.getElementById('subscribe').style.display='block'" class="w3-button w3-block w3-red">Subscribe</button></p>
        </div>
      </div>

    <!-- END About/Intro Menu -->
    </div>

  <!-- END GRID -->
  </div>

<!-- END w3-content -->
</div>

<!-- Subscribe Modal -->
<div id="subscribe" class="w3-modal w3-animate-opacity">
  <div class="w3-modal-content" style="padding:32px">
    <div class="w3-container w3-white">
      <i onclick="document.getElementById('subscribe').style.display='none'" class="fa fa-remove w3-transparent w3-button w3-xlarge w3-right"></i>
      <h2 class="w3-wide">SUBSCRIBE</h2>
      <p>Join my mailing list to receive updates on the latest blog posts and other things.</p>
      <p><input class="w3-input w3-border" type="text" placeholder="Enter e-mail"></p>
      <button type="button" class="w3-button w3-block w3-padding-large w3-red w3-margin-bottom" onclick="document.getElementById('subscribe').style.display='none'">Subscribe</button>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="w3-container w3-dark-grey" style="padding:32px">
  <a href="#" class="w3-button w3-black w3-padding-large w3-margin-bottom"><i class="fa fa-arrow-up w3-margin-right"></i>To the top</a>
  <p>Powered by <a href="https://www.w3schools.com/w3css/default.asp" target="_blank">Hezekiah Rono</a></p>
</footer>

<script>
// Toggle between hiding and showing blog replies/comments
document.getElementById("myBtn").click();
function myFunction(id) {
  var x = document.getElementById(id);
  if (x.className.indexOf("w3-show") == -1) {
    x.className += " w3-show";
  } else { 
    x.className = x.className.replace(" w3-show", "");
  }
}

function likeFunction(x) {
  x.style.fontWeight = "bold";
  x.innerHTML = "✓ Liked";
}

    
</script>
<script>

</script>


</body>
</html><?php /**PATH C:\websites\blog\resources\views/events/show.blade.php ENDPATH**/ ?>