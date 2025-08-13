<html>

<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">



<link href="<?php echo e(asset('assets/css/table3.css')); ?>" rel="stylesheet" />

<?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>
</head>
<body>
    <?php $__env->startSection('content'); ?>
<section class="ftco-section">

<div class="container">
<div class="table-wrapper">
<div class="table-title">
<div class="row">
<div class="col-sm-8"><h2>Blog <b>Details</b></h2></div>
<div class="col-sm-4">
<a href = "<?php echo e(url('admin/create')); ?>"  class="btn btn-info add-new"><i class="fa fa-plus"></i> Add New</a>
<a href = "<?php echo e(url()->previous()); ?>"  class="btn btn-info add-new" style="background-color:green;"></i> Return</a>
</div>
<?php if(session('status')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo e(session('status')); ?>

                        </div>
                    <?php endif; ?>
</div>
</div>

<table class="table" style="width:100%;">
    <thead class="thead-primary">
        <tr>
            <th style="width:150px;">Name</th>
            <th>Description</th>
            <th>Link</th>
            <th style="width:150px;">Image</th>
            <th style="width:150px;">Action</th>
</tr>
</thead>
<tbody>
<?php if(!empty($posts)): ?>
    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($item->name); ?></td>
        <td  style="display: inline-block; white-space: pre-wrap;"><?php echo e($item->description); ?></td>
        <td><?php echo e($item->link); ?></td>
        <td> <img src="<?php echo e(asset($item->image)); ?>" style="width:70px; height:70px;" alt=""> </td>
       
        <td>
            <a class="add" title="Add" data-toggle="tooltip"><i class="material-icons">&#xE03B;</i></a>
            <a href="<?php echo e(url('admin/'.$item->id.'/edit')); ?>" class="edit" title="Edit" data-toggle="tooltip"><i class="material-icons">&#xE254;</i></a>
            <a href="<?php echo e(url('admin/'.$item->id.'/delete')); ?>" class="delete" title="Delete" data-toggle="tooltip"> <i class="material-icons">&#xE872;</i></a>
</td>

</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
</tbody>
</table>
<?php if(!empty($posts)): ?>
         <div class="paginationWrapper">
            <?php echo e($posts->links()); ?>

         </div>
         <?php endif; ?>
</div>
</div>
</section>
</body>
</htmL>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\websites\blog\resources\views/admin/index.blade.php ENDPATH**/ ?>