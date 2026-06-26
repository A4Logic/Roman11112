<!DOCTYPE html>
<html lang="en">
<head>
    <title>Example Template</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/swiper-bundle.min.css')); ?>" />
    <link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>?v=cart-popup-5" rel="stylesheet">
</head>
<body>
<div class="header_sec">
    <nav class="navbar navbar-expand-md">
        <div class="container">
            <a class="navbar-brand" href="/"><img class="logo_white" src="<?php echo e(asset('images/logo.svg')); ?>" alt="Logo" /></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mynavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item active"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/template">Templates</a></li>
                    <?php echo $__env->make('components.header-cart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </ul>
            </div>
        </div>
    </nav>
</div>

<div class="layouts_sec">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 col-lg-7">
                <div class="swiper mySwiperLayout"><div class="swiper-wrapper"><div class="swiper-slide"><img src="<?php echo e(asset('images/layoutImg.svg')); ?>" /></div></div></div>
            </div>
            <div class="col-md-5 col-lg-5">
                <section>
                    <h3>Templates</h3>
                    <p>Explore a range of clean, professional layouts to showcase your experience and skills with style and clarity.</p>
                    <a href="/template" class="btn btn-primary">Find out more</a>
                </section>
            </div>
        </div>
    </div>
</div>

<div class="chooseplan_sec" id="plans">
    <div class="container">
        <div class="page_title">
            <h3>Choose a <span>plan that fits</span> your needs</h3>
            <p>Explore a range of clean, professional layouts to showcase your experience and skills with style and clarity.</p>
        </div>

        <div class="chooseplan_inside">
            <div class="row align-items-end">
                <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-4 col-lg-4 mb-3">
                        <?php if($idx === 1): ?>
                            <div class="most_popular"><button type="button">Most popular 🔥</button></div>
                        <?php endif; ?>
                        <div class="plans_card">
                            <div class="plans_head"><h4><?php echo e($p->name); ?></h4></div>
                            <div class="plans_body">
                                <p><?php echo e($p->description ?: 'Professional package for fast CV building and downloads.'); ?></p>
                                <h2>$<?php echo e(number_format($p->price,2)); ?><span>/<?php echo e($p->duration_months); ?> month<?php echo e($p->duration_months > 1 ? 's' : ''); ?></span></h2>
                                <p class="mt-2"><strong><?php echo e($p->download_limit); ?></strong> CV downloads included</p>
                                <form method="POST" action="<?php echo e(route('packages.buy')); ?>" class="package-add-form">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="package_id" value="<?php echo e($p->id); ?>">
                                    <button type="submit">Get this plan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12"><div class="alert alert-warning">No packages found.</div></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('js/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/swiper-bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/header-cart.js')); ?>?v=cart-popup-6"></script>
</body>
</html>
<?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/index.blade.php ENDPATH**/ ?>