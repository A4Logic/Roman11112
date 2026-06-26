<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Example</title>
    <meta name="robots" content="max-image-preview:large">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link href="http://127.0.0.1:8001/style/component.css" rel="stylesheet">
    <link rel="stylesheet" href="css/swiper-bundle.min.css" />
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v=cart-popup-5" rel="stylesheet">
</head>

<body>
    @php
        $templates = [
            ['id' => 'cv_09', 'name' => 'Compact Professional', 'image' => 'elite_cv/CV_09.jpg', 'description' => 'Does have quite an compact structure'],
            ['id' => 'cv_10', 'name' => 'Executive Blue', 'image' => 'elite_cv/CV_10.jpg', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_11', 'name' => 'Modern Focus', 'image' => 'elite_cv/CV_11.jpg', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_12', 'name' => 'Clean Timeline', 'image' => 'elite_cv/CV_12.jpg', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_13', 'name' => 'Minimal Edge', 'image' => 'elite_cv/CV_13.webp', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
            ['id' => 'cv_14', 'name' => 'Classic Prestige', 'image' => 'elite_cv/CV_14.JPG', 'description' => 'Bsp diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem'],
        ];
    @endphp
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
                                    <a class="nav-link" href="{{ route('cart.index') }}">
                                        <img class="logo_white" src="images/ico_careB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_careB.svg"
                                            alt="">
                                    </a>
                                </li> -->
                                <!-- <li class="nav-item header_icon" style="position:relative;">
                                    <a class="nav-link" href="{{ route('cart.index') }}" style="position:relative; display:inline-block;">
                                        <img class="logo_white" src="images/ico_shopB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_shopB.svg"
                                            alt="">
                                        @php
                                            $cartCount = collect(session('cart', []))->sum(function ($item) { return (int) ($item['qty'] ?? 1); });
                                        @endphp
                                        <span style="position:absolute; top:-8px; right:-12px; display:inline-flex; align-items:center; justify-content:center; min-width:20px; height:20px; border-radius:999px; background:#ef4444; color:#fff; font-size:11px; font-weight:700; padding:0 5px; line-height:1;">{{ $cartCount }}</span>
                                    </a>
                                </li> -->

                                @include('components.header-cart')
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
                        @foreach ($templates as $template)
                            <div class="templateItem flex-container__item" classification="elite twoSection {{ in_array($template['id'], ['cv_13', 'cv_14']) ? 'minimalist' : '' }}">
                                <a href="{{ url('/preview') }}?template={{ urlencode($template['id']) }}&name={{ urlencode($template['name']) }}" data-template-id="{{ $template['id'] }}" data-template-name="{{ $template['name'] }}">
                                    <img src="{{ $template['image'] }}" alt="{{ $template['name'] }}">
                                </a>
                                <span class="templateItemTitle d-block">{{ $template['name'] }}</span>
                                <span class="templateItemDescription">{{ $template['description'] }}</span>
                                <div class="mt-2">
                                    <form action="{{ route('cart.add') }}" method="POST" class="d-inline-block js-add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="type" value="template">
                                        <input type="hidden" name="id" value="{{ $template['id'] }}">
                                        <input type="hidden" name="name" value="{{ $template['name'] }}">
                                        <input type="hidden" name="image" value="{{ $template['image'] }}">
                                        <input type="hidden" name="meta[template_id]" value="{{ $template['id'] }}">
                                        <input type="hidden" name="meta[template_name]" value="{{ $template['name'] }}">
                                        <input type="hidden" name="meta[image]" value="{{ $template['image'] }}">
                                        <button type="submit" class="btn btn-primary btn-sm">Buy word</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div id="cart-toast" class="cart-toast" role="status" aria-live="polite">Added to cart</div>
    <script src="{{ asset('js/header-cart.js') }}?v=cart-popup-6"></script>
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
