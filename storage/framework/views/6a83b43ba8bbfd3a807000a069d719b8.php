<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Example</title>
    <meta name="robots" content="max-image-preview:large">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link href="http://127.0.0.1:8001/style/component.css" rel="stylesheet">
    <link rel="stylesheet" href="css/swiper-bundle.min.css" />
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>?v=cart-popup-5" rel="stylesheet">
</head>

<body>
    <?php
        $templates = [
            ['id' => 'cv_09', 'name' => 'Compact Professional', 'image' => 'elite_cv/CV_09.jpg', 'description' => 'Does have quite an compact structure'],
            ['id' => 'cv_10', 'name' => 'Executive Blue', 'image' => 'elite_cv/CV_10.jpg', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_11', 'name' => 'Modern Focus', 'image' => 'elite_cv/CV_11.jpg', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_12', 'name' => 'Clean Timeline', 'image' => 'elite_cv/CV_12.jpg', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_13', 'name' => 'Minimal Edge', 'image' => 'elite_cv/CV_13.webp', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_14', 'name' => 'Classic Prestige', 'image' => 'elite_cv/CV_14.JPG', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
        ];
    ?>
    <div>
        <div class="header_sec" style="height: fit-content;">
            <nav class="navbar navbar-expand-md" style="width: 100%;display: flex;">
                <div class="container" style="display: flex;justify-content: space-between;max-width: 58%;">
                    <a class="navbar-brand" href="/">
                        <img class="logo_white" src="images/logo.svg" alt="Logo">
                        <img style="display: none;" class="logo_black" src="images/logoB.svg" alt="Logo">
                    </a>

                    <div class="collapse navbar-collapse" id="mynavbar">
                        <ul class="navbar-nav me-auto" style="place-content: center;">
                            <li class="nav-item active">
                                <a class="nav-link" href="/"> Home </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/template"> Templates </a>
                            </li>
                        </ul>
                        <div class="d-flex">
                            <ul class="shop_icons">
                                <!-- <li class="nav-item header_icon">
                                    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>">
                                        <img class="logo_white" src="images/ico_careB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_careB.svg"
                                            alt="">
                                    </a>
                                </li> -->
                                <!-- <li class="nav-item header_icon" style="position:relative;">
                                    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>" style="position:relative; display:inline-block;">
                                        <img class="logo_white" src="images/ico_shopB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_shopB.svg"
                                            alt="">
                                        <?php
                                            $cartCount = collect(session('cart', []))->sum(function ($item) { return (int) ($item['qty'] ?? 1); });
                                        ?>
                                        <span style="position:absolute; top:-8px; right:-12px; display:inline-flex; align-items:center; justify-content:center; min-width:20px; height:20px; border-radius:999px; background:#ef4444; color:#fff; font-size:11px; font-weight:700; padding:0 5px; line-height:1;"><?php echo e($cartCount); ?></span>
                                    </a>
                                </li> -->

                                <?php echo $__env->make('components.header-cart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <section id="idTemplatelistView">
            <div class="secondTitleVersion">
                <h1>Explore the <span style="color:#0F73F6">template</span> collection</h1>
            </div>

            <div class="componentDisplayItemsWithMenu d-flex" style="align-content: center;place-content: center;">
                <div id="idItemDisplayMainPart">
                    <div id="idTemplateList" class="flex-container d-flex justify-content-between">
                        <?php $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="templateItem flex-container__item" classification="elite twoSection <?php echo e(in_array($template['id'], ['cv_13', 'cv_14']) ? 'minimalist' : ''); ?>">
                                <a href="<?php echo e(url('/preview')); ?>?template=<?php echo e(urlencode($template['id'])); ?>&name=<?php echo e(urlencode($template['name'])); ?>" data-template-id="<?php echo e($template['id']); ?>" data-template-name="<?php echo e($template['name']); ?>">
                                    <img src="<?php echo e($template['image']); ?>" alt="<?php echo e($template['name']); ?>">
                                </a>
                                <span class="templateItemTitle d-block"><?php echo e($template['name']); ?></span>
                                <span class="templateItemDescription"><?php echo e($template['description']); ?></span>
                                <div class="mt-2">
                                    <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="d-inline-block js-add-to-cart-form">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="type" value="template">
                                        <input type="hidden" name="id" value="<?php echo e($template['id']); ?>">
                                        <input type="hidden" name="name" value="<?php echo e($template['name']); ?>">
                                        <input type="hidden" name="image" value="<?php echo e($template['image']); ?>">
                                        <input type="hidden" name="meta[template_id]" value="<?php echo e($template['id']); ?>">
                                        <input type="hidden" name="meta[template_name]" value="<?php echo e($template['name']); ?>">
                                        <input type="hidden" name="meta[image]" value="<?php echo e($template['image']); ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">Buy word</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div id="cart-toast" class="cart-toast" role="status" aria-live="polite">Added to cart</div>
    <script src="<?php echo e(asset('js/header-cart.js')); ?>?v=cart-popup-6"></script>
</body>

<style>
.templateItem.flex-container__item {
width: -4%;
border: 1px solid black;
margin: 1rem;
}

.componentDisplayItemsWithMenu.d-flex {
width: 30%;
}

div#idItemDisplayMainPart {
width: 100%;
}
</style>

</html>
<?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/page/template.blade.php ENDPATH**/ ?>