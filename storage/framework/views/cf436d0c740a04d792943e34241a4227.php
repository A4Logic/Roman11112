<html lang="en"><head>
    <meta charset="utf-8">
    <meta name="robots" content="max-image-preview:large">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="oN3HGe3w1NkxrAzB38s8rd9aW6s8pRP74YRyW9ib">
    <title>Example</title>
    <link href="http://127.0.0.1:8001/style/component.css" rel="stylesheet">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div>
        <div class="header_sec" style="height: fit-content;">
            <nav class="navbar navbar-expand-md"
                style="width: 100%;display: flex;">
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
                        <form class="d-flex">
                            <ul class="shop_icons">
                                <li class="nav-item header_icon">
                                    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>">
                                        <img class="logo_white" src="images/ico_careB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_careB.svg"
                                            alt="">
                                    </a>
                                </li>
                                <li class="nav-item header_icon" style="position:relative;">
                                    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>" style="position:relative; display:inline-block;">
                                        <img class="logo_white" src="images/ico_shopB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_shopB.svg"
                                            alt="">
                                        <?php
                                            $cartCount = collect(session('cart', []))->sum(function ($item) { return (int) ($item['qty'] ?? 1); });
                                        ?>
                                        <span id="cart-count-badge" style="position:absolute; top:-8px; right:-12px; display:inline-flex; align-items:center; justify-content:center; min-width:20px; height:20px; border-radius:999px; background:#ef4444; color:#fff; font-size:11px; font-weight:700; padding:0 5px; line-height:1;"><?php echo e($cartCount); ?></span>
                                    </a>
                                </li>
                            </ul>
                        </form>
                    </div>
                </div>
            </nav>
        </div>

        <section id="idCustomizeSection">
            <div id="">
                <div id="idCustomizationBody" class="d-flex" style="height: fit-content;">
                    
                    <div id="idTemplatePageTemplateSection">
                        <section id="idTemplateSection" style="width: 80%;">
                            <link id="idTemplateSectionStylesheet" rel="stylesheet" href="style.css">
                            
                            <div class="d-flex justify-content-center">
                            </div>
                            <div class="templateFrame">
                                <div id="idTemplateSetting">
                        <style>
                            .d-flex {
                                display: flex !important
                            }

                            .w-100 {
                                width: 100% !important
                            }

                            .justify-content-between {
                                justify-content: space-between !important
                            }

                            .pb-3 {
                                padding-bottom: 1rem !important
                            }

                            .display-5 {
                                font-weight: 300;
                                line-height: 1.2;
                                font-size: calc(1.425rem + 2.1vw)
                            }

                            @media (min-width:1200px) {
                                .display-5 {
                                    font-size: 3rem
                                }
                            }

                            .display-6 {
                                font-weight: 300;
                                line-height: 1.2;
                                font-size: calc(1.375rem + 1.5vw)
                            }

                            @media (min-width:1200px) {
                                .display-6 {
                                    font-size: 2.5rem
                                }
                            }

                            .text-center {
                                text-align: center !important
                            }

                            .h1,
                            .h2,
                            .h3,
                            .h4,
                            .h5,
                            .h6,
                            h1,
                            h2,
                            h3,
                            h4,
                            h5,
                            h6 {
                                margin-top: 0;
                                margin-bottom: .5rem;
                                font-weight: 600;
                                line-height: 1.2;
                                color: var(--bs-heading-color)
                            }

                            .h5,
                            h5 {
                                font-size: 1.25rem
                            }

                            .m-0 {
                                margin: 0 !important
                            }

                            .align-content-center {
                                align-content: center !important
                            }

                            .ps-0 {
                                padding-left: 0 !important
                            }

                            .pe-0 {
                                padding-right: 0 !important
                            }

                            .justify-content-between {
                                justify-content: space-between !important
                            }

                            .m-0 {
                                margin: 0 !important
                            }

                            .w-75 {
                                width: 75% !important
                            }

                            .w-25 {
                                width: 25% !important
                            }

                            .fw-bold {
                                font-weight: 700 !important
                            }

                            .me-1 {
                                margin-right: .25rem !important
                            }

                            .me-2 {
                                margin-right: .5rem !important
                            }

                            .mt-2 {
                                margin-top: .5rem !important
                            }

                            :root,
                            [data-bs-theme=light] {
                                --bs-blue: #0d6efd;
                                --bs-indigo: #6610f2;
                                --bs-purple: #6f42c1;
                                --bs-pink: #d63384;
                                --bs-red: #dc3545;
                                --bs-orange: #fd7e14;
                                --bs-yellow: #ffc107;
                                --bs-green: #198754;
                                --bs-teal: #20c997;
                                --bs-cyan: #0dcaf0;
                                --bs-black: #000;
                                --bs-white: #fff;
                                --bs-gray: #6c757d;
                                --bs-gray-dark: #343a40;
                                --bs-gray-100: #f8f9fa;
                                --bs-gray-200: #e9ecef;
                                --bs-gray-300: #dee2e6;
                                --bs-gray-400: #ced4da;
                                --bs-gray-500: #adb5bd;
                                --bs-gray-600: #6c757d;
                                --bs-gray-700: #495057;
                                --bs-gray-800: #343a40;
                                --bs-gray-900: #212529;
                                --bs-primary: #0d6efd;
                                --bs-secondary: #6c757d;
                                --bs-success: #198754;
                                --bs-info: #0dcaf0;
                                --bs-warning: #ffc107;
                                --bs-danger: #dc3545;
                                --bs-light: #f8f9fa;
                                --bs-dark: #212529;
                                --bs-primary-rgb: 13, 110, 253;
                                --bs-secondary-rgb: 108, 117, 125;
                                --bs-success-rgb: 25, 135, 84;
                                --bs-info-rgb: 13, 202, 240;
                                --bs-warning-rgb: 255, 193, 7;
                                --bs-danger-rgb: 220, 53, 69;
                                --bs-light-rgb: 248, 249, 250;
                                --bs-dark-rgb: 33, 37, 41;
                                --bs-primary-text-emphasis: #052c65;
                                --bs-secondary-text-emphasis: #2b2f32;
                                --bs-success-text-emphasis: #0a3622;
                                --bs-info-text-emphasis: #055160;
                                --bs-warning-text-emphasis: #664d03;
                                --bs-danger-text-emphasis: #58151c;
                                --bs-light-text-emphasis: #495057;
                                --bs-dark-text-emphasis: #495057;
                                --bs-primary-bg-subtle: #cfe2ff;
                                --bs-secondary-bg-subtle: #e2e3e5;
                                --bs-success-bg-subtle: #d1e7dd;
                                --bs-info-bg-subtle: #cff4fc;
                                --bs-warning-bg-subtle: #fff3cd;
                                --bs-danger-bg-subtle: #f8d7da;
                                --bs-light-bg-subtle: #fcfcfd;
                                --bs-dark-bg-subtle: #ced4da;
                                --bs-primary-border-subtle: #9ec5fe;
                                --bs-secondary-border-subtle: #c4c8cb;
                                --bs-success-border-subtle: #a3cfbb;
                                --bs-info-border-subtle: #9eeaf9;
                                --bs-warning-border-subtle: #ffe69c;
                                --bs-danger-border-subtle: #f1aeb5;
                                --bs-light-border-subtle: #e9ecef;
                                --bs-dark-border-subtle: #adb5bd;
                                --bs-white-rgb: 255, 255, 255;
                                --bs-black-rgb: 0, 0, 0;
                                --bs-font-sans-serif: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
                                --bs-font-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
                                --bs-gradient: linear-gradient(180deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0));
                                --bs-body-font-family: var(--bs-font-sans-serif);
                                --bs-body-font-size: 1rem;
                                --bs-body-font-weight: 400;
                                --bs-body-line-height: 1.5;
                                --bs-body-color: #212529;
                                --bs-body-color-rgb: 33, 37, 41;
                                --bs-body-bg: #fff;
                                --bs-body-bg-rgb: 255, 255, 255;
                                --bs-emphasis-color: #000;
                                --bs-emphasis-color-rgb: 0, 0, 0;
                                --bs-secondary-color: rgba(33, 37, 41, 0.75);
                                --bs-secondary-color-rgb: 33, 37, 41;
                                --bs-secondary-bg: #e9ecef;
                                --bs-secondary-bg-rgb: 233, 236, 239;
                                --bs-tertiary-color: rgba(33, 37, 41, 0.5);
                                --bs-tertiary-color-rgb: 33, 37, 41;
                                --bs-tertiary-bg: #f8f9fa;
                                --bs-tertiary-bg-rgb: 248, 249, 250;
                                --bs-heading-color: inherit;
                                --bs-link-color: #0d6efd;
                                --bs-link-color-rgb: 13, 110, 253;
                                --bs-link-decoration: underline;
                                --bs-link-hover-color: #0a58ca;
                                --bs-link-hover-color-rgb: 10, 88, 202;
                                --bs-code-color: #d63384;
                                --bs-highlight-color: #212529;
                                --bs-highlight-bg: #fff3cd;
                                --bs-border-width: 1px;
                                --bs-border-style: solid;
                                --bs-border-color: #dee2e6;
                                --bs-border-color-translucent: rgba(0, 0, 0, 0.175);
                                --bs-border-radius: 0.375rem;
                                --bs-border-radius-sm: 0.25rem;
                                --bs-border-radius-lg: 0.5rem;
                                --bs-border-radius-xl: 1rem;
                                --bs-border-radius-xxl: 2rem;
                                --bs-border-radius-2xl: var(--bs-border-radius-xxl);
                                --bs-border-radius-pill: 50rem;
                                --bs-box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                                --bs-box-shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
                                --bs-box-shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
                                --bs-box-shadow-inset: inset 0 1px 2px rgba(0, 0, 0, 0.075);
                                --bs-focus-ring-width: 0.25rem;
                                --bs-focus-ring-opacity: 0.25;
                                --bs-focus-ring-color: rgba(13, 110, 253, 0.25);
                                --bs-form-valid-color: #198754;
                                --bs-form-valid-border-color: #198754;
                                --bs-form-invalid-color: #dc3545;
                                --bs-form-invalid-border-color: #dc3545
                            }

                            body {
                                margin: 0;
                                font-family: "DM Sans", Sans-serif !important;
                                font-size: var(--bs-body-font-size);
                                font-weight: var(--bs-body-font-weight);
                                line-height: var(--bs-body-line-height);
                                color: var(--bs-body-color);
                                text-align: var(--bs-body-text-align);
                                background-color: var(--bs-body-bg);
                                -webkit-text-size-adjust: 100%;
                                -webkit-tap-highlight-color: transparent;
                                width: 100%;
                                height: 100%;
                            }

                            .btn {
                                --bs-btn-padding-x: 0.75rem;
                                --bs-btn-padding-y: 0.375rem;
                                --bs-btn-font-family: ;
                                --bs-btn-font-size: 1rem;
                                --bs-btn-font-weight: 400;
                                --bs-btn-line-height: 1.5;
                                --bs-btn-color: var(--bs-body-color);
                                --bs-btn-bg: transparent;
                                --bs-btn-border-width: var(--bs-border-width);
                                --bs-btn-border-color: transparent;
                                --bs-btn-border-radius: var(--bs-border-radius);
                                --bs-btn-hover-border-color: transparent;
                                --bs-btn-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), 0 1px 1px rgba(0, 0, 0, 0.075);
                                --bs-btn-disabled-opacity: 0.65;
                                --bs-btn-focus-box-shadow: 0 0 0 0.25rem rgba(var(--bs-btn-focus-shadow-rgb), .5);
                                display: inline-block;
                                padding: var(--bs-btn-padding-y) var(--bs-btn-padding-x);
                                font-family: var(--bs-btn-font-family);
                                font-size: var(--bs-btn-font-size);
                                font-weight: var(--bs-btn-font-weight);
                                line-height: var(--bs-btn-line-height);
                                color: var(--bs-btn-color);
                                text-align: center;
                                text-decoration: none;
                                vertical-align: middle;
                                cursor: pointer;
                                -webkit-user-select: none;
                                -moz-user-select: none;
                                user-select: none;
                                border: var(--bs-btn-border-width) solid var(--bs-btn-border-color);
                                border-radius: var(--bs-btn-border-radius);
                                background-color: var(--bs-btn-bg);
                            }

                            .btn-dark {
                                --bs-btn-color: #fff;
                                --bs-btn-bg: #212529;
                                --bs-btn-border-color: #212529;
                                --bs-btn-hover-color: #fff;
                                --bs-btn-hover-bg: #424649;
                                --bs-btn-hover-border-color: #373b3e;
                                --bs-btn-focus-shadow-rgb: 66, 70, 73;
                                --bs-btn-active-color: #fff;
                                --bs-btn-active-bg: #4d5154;
                                --bs-btn-active-border-color: #373b3e;
                                --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
                                --bs-btn-disabled-color: #fff;
                                --bs-btn-disabled-bg: #212529;
                                --bs-btn-disabled-border-color: #212529
                            }

                            .btn-danger {
                                --bs-btn-color: #fff;
                                --bs-btn-bg: #dc3545;
                                --bs-btn-border-color: #dc3545;
                                --bs-btn-hover-color: #fff;     
                                --bs-btn-hover-bg: #bb2d3b;
                                --bs-btn-hover-border-color: #b02a37;
                                --bs-btn-focus-shadow-rgb: 225, 83, 97;
                                --bs-btn-active-color: #fff;
                                --bs-btn-active-bg: #b02a37;
                                --bs-btn-active-border-color: #a52834;
                                --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
                                --bs-btn-disabled-color: #fff;
                                --bs-btn-disabled-bg: #dc3545;
                                --bs-btn-disabled-border-color: #dc3545
                            }

                            .btn-outline-danger {
                                --bs-btn-color: #dc3545;
                                --bs-btn-border-color: #dc3545;
                                --bs-btn-hover-color: #fff;
                                --bs-btn-hover-bg: #dc3545;
                                --bs-btn-hover-border-color: #dc3545;
                                --bs-btn-focus-shadow-rgb: 220, 53, 69;
                                --bs-btn-active-color: #fff;
                                --bs-btn-active-bg: #dc3545;
                                --bs-btn-active-border-color: #dc3545;
                                --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
                                --bs-btn-disabled-color: #dc3545;
                                --bs-btn-disabled-bg: transparent;
                                --bs-btn-disabled-border-color: #dc3545;
                                --bs-gradient: none
                            }


                            .btn:hover {
                                color: var(--bs-btn-hover-color);
                                background-color: var(--bs-btn-hover-bg);
                                border-color: var(--bs-btn-hover-border-color)
                            }



                            .w-50 {
                                width: 50% !important
                            }

                            .mb-3 {
                                margin-bottom: 1rem !important
                            }

                            .mt-3 {
                                margin-top: 1rem !important
                            }

                            /* Template specifica */


                            div#idContainer>#idHeader {
                                background-color: white !important;
                            }

                            .threeSection {
                                width: 100%;
                                height: 100%;
                                place-self: anchor-center;
                            }

                            .threeSection>#idHeader>div:nth-child(1),
                            .threeSection>#idHeader>div:nth-child(3) {
                                width: 12% !important;
                                display: flex;
                                align-items: center;
                            }

                            .threeSection>.d-flex.w-100.justify-content-between {
                                height: fit-content;
                            }

                            div#idHeader {
                                border-bottom: 1px solid black;
                            }

                            div#idPersonExperienceHeader>div,
                            div#idPersonDescription,
                            div#idHeader,
                            #leftSide>div,
                            #rightSide>div {
                                padding: 1rem !important;
                            }

                            div#idPersonExperienceHeader>div:nth-child(1) {
                                width: 30%;
                                border: 3px solid black;
                            }

                            div#idPersonExperienceHeader>div:nth-child(2) {
                                width: 70%;
                                border: 3px solid black;
                                border-left: 0;
                            }

                            /* div#idHeader {
                                border-bottom: 3px solid black;
                            } */

                            div#idPersonExperienceHeader>div {
                                text-transform: uppercase;
                                font-weight: 700 !important;
                            }

                            div#idPersonExperienceHeader>div {
                                border: 1px solid black !important;
                            }

                            div#idPersonExperienceHeader>div:nth-child(1) {
                                border-left: 0 !important;
                            }

                            div#idPersonExperienceHeader>div:nth-child(2) {
                                border-left: 0 !important;
                                border-right: 0 !important;
                            }

                            div#idPersonExperienceHeader>div {
                                padding: 1rem 0rem !important;
                            }

                            div#idPersonExperienceHeader>div>div {
                                padding: 0 1rem !important;
                                font-weight: 700;
                            }

                            div#leftSide {
                                width: 30%;
                                /* border-right: 3px solid black; */
                                border-right: 1px solid black !important;
                            }

                            div#idCvProfileInformation>div>img {
                                border: 1px solid #000000 !important;
                            }

                            div#idCvProfileInformation>div:nth-child(1) {
                                margin-top: 0 !important;
                            }

                            .sectionHeaderBar.d-flex.justify-content-between>div:nth-child(2) {
                                display: none;
                            }

                            .sectionHeaderBar.d-flex.justify-content-between:hover>div:nth-child(2) {
                                display: flex;
                                border-right: 10px solid black;
                            }

                            .addable:hover {
                                border-right: 10px solid #000000;
                            }

                            div#rightSide {
                                width: 70%;
                            }

                            .idCvDetailInputBlock:hover {
                                border-right: 10px solid #000000;
                            }

                            .skillSection .skillAsButton {
                                margin-top: 0.25rem;
                            }

                            .skillAsButton {
                                background-color: black;
                                color: white;
                                margin-right: 0.25rem;
                                border-radius: 0.3rem;
                                position: relative;
                            }

                            .skillAsButton::after {
                                content: "×";
                                position: absolute;
                                top: 50%;
                                left: 50%;
                                transform: translate(-50%, -50%);
                                font-size: 16px;
                                font-weight: bold;
                                opacity: 0;
                                transition: opacity 0.3s ease;
                            }

                            .skillAsButton:hover {
                                background-color: #ffffff;
                                color: transparent;
                            }

                            .skillAsButton:hover::after {
                                opacity: 1;
                                color: #000000;
                            }    
                        </style>
                        <div id="idContainer" class="page1 threeSection">
                            <div id="idHeader" class="d-flex justify-content-between pb-3">
                                <div class="invisible" contenteditable="true">
                                </div>
                                <div class="d-block" style="align-content: center;">
                                    <div class="eingabefeld text2 no-mouseflow text-center display-5" contenteditable="true" data-text="Enter name here" style="font-weight: 700; text-transform: uppercase" data-placeholder="Enter name here">
                                        Roman M</div>
                                    <div class="eingabefeld text2 no-mouseflow text-center display-6" contenteditable="true" data-placeholder="Enter position here here" data-text="Enter position here">
                                        Software Engineer
                                    </div>
                                </div>
                                <div>
                                    <input id="myImage" style="display: none !important;" class="photo-upload" type="file" accept="image/*, image/jpeg">
                                    <img id="the-picture" style="width: 100%;height: 100%;border: 1px solid black !important; border-radius: 0.4rem;" src="http://127.0.0.1:8000/cv_picture/roman_main.JPG">

                                </div>
                            </div>
                            <div id="idPersonDescription" class="d-flex">
                                <div class="w-50 eingabefeld text2 no-mouseflow" contenteditable="true"><b>
                                        <font size="5">
                                            About me</font>
                                    </b>
                                    <div>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt
                                        ut
                                        labore et dolore magna aliquyam erat, sed diam voluptua.&nbsp;</div>
                                </div>
                                <div class="w-50 eingabefeld text2 no-mouseflow selectedField" contenteditable="true">
                                    <div><b>Name: </b>Roman M</div>
                                    <div><b>Birthdate: 21.10.1998</b></div><b>Telefonrn</b>: 1231555<div>
                                        <div><br></div>
                                    </div>
                                </div>
                            </div>
                            <div id="idPersonExperience">
                                <div id="idPersonExperienceHeader" class="d-flex">
                                    <div>
                                        <div class="eingabefeld text2 h6 m-0" contenteditable="true" data-text="Enter name here">
                                            Skills
                                        </div>
                                    </div>
                                    <div>
                                        <div class="eingabefeld text2 h6 m-0" contenteditable="true" data-text="Enter name here">
                                            Work Experience
                                        </div>
                                    </div>
                                </div>
                                <div id="idPersonExperienceInformation" class="d-flex">
                                    <div id="leftSide">
                                        <div id="idCvProfileInformation">
                                            <div class="aboutMeSection mt-3 mb-3" data-section="about_me_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">About me</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">My Name is Roman</div>
                                                </div>
                                            </div>
                                            <div class="personalInformationSection mt-3 mb-3" data-section="personal_information_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">Personal information</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="d-flex">
                                                        <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">Email</div>
                                                        <div class="eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">Roman.m@outlook.de</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="educationSection mt-3 mb-3" data-section="education_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">Education</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="title eingabefeld text2 no-mouseflow fw-bold h6 m-0" contenteditable="true" style="line-height: 1.4em;">Bachelor Degree in
                                                        Business
                                                        Informatics</div>
                                                    <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">Oct 2016 - Oct 2022</div>
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">• Learned about Software Engineering<br>• Learned
                                                        about
                                                        Modelling of Problems/Software/Systems&nbsp;<div>• Learned about Business
                                                            Management
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="skillSection mt-3 mb-3" data-section="skill_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">
                                                        Skills
                                                    </div>
                                                <div>
                                                    <button class="btn btn-dark function-add-skill-button me-2" style="width: fit-content; height: 38px;">
                                                        <i class="fa-solid fa-bolt"></i>
                                                    </button>
                                                    <button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">
                                                        +
                                                    </button>
                                                    <button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path><path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                                </div>
                                                    <div class="addable" style="z-index: 5;">
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">
                                                    <button class="skillAsButton">JS</button><button class="skillAsButton">CSS</button><button class="skillAsButton">HTML</button><button class="skillAsButton">UI5</button><button class="skillAsButton">ABAP</button><button class="skillAsButton">NodeJs</button><button class="skillAsButton">SQL</button><button class="skillAsButton">Oracle</button><button class="skillAsButton">MochaJs</button><button class="skillAsButton">ChaiJs</button><button class="skillAsButton">OPA5</button><button class="skillAsButton">jQuery</button><button class="skillAsButton">PHP</button><button class="skillAsButton">Laravel</button><button class="skillAsButton">Axios</button><button class="skillAsButton">WordPress</button><button class="skillAsButton">HubSpot</button><button class="skillAsButton">Selenium</button><button class="skillAsButton">BeautifulSOAP</button><button class="skillAsButton">Simplifier</button></div>
                                                </div>
                                            </div>
                                            <div class="achievementSection mt-3 mb-3" data-section="achievement_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">Achievements</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="title eingabefeld text2 no-mouseflow fw-bold h6 m-0" contenteditable="true" style="line-height: 1.4em;">Successfully complete HTML
                                                        course</div>
                                                    <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;"><b>Location</b>: My Pc</div>
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;"><b>Date</b>: 13.05.2025</div>
                                                </div>
                                                <div class="addable" style="z-index:5;">
                                                    <div class="title eingabefeld text2 no-mouseflow fw-bold h6 m-0" contenteditable="true" style="line-height: 1.4em;">Successfully complete CSS
                                                        course</div>
                                                    <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;"><b>Location</b>: My Pc</div>
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;"><b>Date</b>: 13.05.2025</div>
                                                </div>
                                                <div class="addable" style="z-index:5;">
                                                    <div class="title eingabefeld text2 no-mouseflow fw-bold h6 m-0" contenteditable="true" style="line-height: 1.4em;">Successfully complete JS
                                                        course</div>
                                                    <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;"><b>Location</b>: My Pc</div>
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;"><b>Date</b>: 13.05.2025</div>
                                                </div>
                                            </div>
                                            <div class="aboutMeSection mt-3 mb-3" data-section="about_me_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">About me</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">My Name is Roman</div>
                                                </div>
                                            </div>
                                            <div class="personalInformationSection mt-3 mb-3" data-section="personal_information_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">Personal information</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="d-flex">
                                                        <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">Email</div>
                                                        <div class="eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">Roman.m@outlook.de</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="educationSection mt-3 mb-3" data-section="education_section">
                                                <div class="sectionHeaderBar d-flex justify-content-between">
                                                    <div class="eingabefeld text2 no-mouseflow h5 m-0 align-content-center" contenteditable="true" style="line-height: 1.4em;">Education</div>
                                                    <div><button class="btn btn-dark function-new-section me-2" style="width: 37px; height: 38px;">+</button><button class="btn btn-outline-danger function-delete-section me-1 ps-0 pe-0" style="width: 37px; height: 38px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                                </path>
                                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                                </path>
                                                            </svg></button></div>
                                                </div>
                                                <div class="addable" style="z-index: 5;">
                                                    <div class="title eingabefeld text2 no-mouseflow fw-bold h6 m-0" contenteditable="true" style="line-height: 1.4em;">Masters Degree in XX</div>
                                                    <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">Jun 2010 - March 2012</div>
                                                    <div class="eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">• Learned about Software Development <br>• Learned
                                                        about Development Principles <br>• Learned about Software Design</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="rightSide">
                                        <div class="idCvDetailInputBlock" style="z-index: 5;">
                                            <div class="linie2"></div>
                                            <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">
                                                <font size="4">Software Engineer</font>
                                            </div>
                                            <div class="d-flex fw-bold">
                                                <div class="w-75 eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">Berlin, Example</div>
                                                <div class="w-25 eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">10/2022 - 11/2024</div>
                                            </div>
                                            <div class="templateInput eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Developed
                                                        software using the
                                                        following technologies: Simplifier (Low Code Platform), SAPUI5, CSS, HTML,
                                                        JavaScript and Fiori.</span></div>
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">All the
                                                        developments,
                                                        extensions, bug fixing were done using low code principles on the low code
                                                        platform
                                                        Simplifier.</span></div>
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Helped
                                                        further develop the
                                                        main stay software (SAC, KUN and INSTVW) by utilizing Simplifier and SAPUI5
                                                        development principles.</span></div>
                                            </div>
                                        </div>
                                        <div class="idCvDetailInputBlock" style="z-index: 5;">
                                            <div class="linie2"></div>
                                            <div class="title eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">
                                                <font size="4">Software Engineer</font>
                                            </div>
                                            <div class="d-flex fw-bold">
                                                <div class="w-75 eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">Berlin, Example</div>
                                                <div class="w-25 eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">05/2019 - 08/2022</div>
                                            </div>
                                            <div class="templateInput eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Developed
                                                        software by using
                                                        the following technologies: SAPUI5, Node.js, HTML, CSS, JavaScript, SQL and SAP
                                                        HANA.</span></div>
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Improved the
                                                        design and
                                                        structure of the code base by implementing refactoring/clean code
                                                        principles.</span>
                                                </div>
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Implemented
                                                        special
                                                        requirements for the web-based electronic patient record TBase, e.g., recording
                                                        and
                                                        filtering of research data in rheumatology and nephrology.</span></div>
                                            </div>
                                        </div>
                                        <div class="idCvDetailInputBlock" style="z-index: 5;">
                                            <div class="linie2"></div>
                                            <div class="title eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">
                                                <font size="4">Software Engineer / Content Manager</font>
                                            </div>
                                            <div class="d-flex fw-bold">
                                                <div class="w-75 eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">
                                                    <div>Potsdam, Example</div>
                                                </div>
                                                <div class="w-25 eingabefeld text2 no-mouseflow" contenteditable="true" style="line-height: 1.4em;">02/2016 - 06/2016</div>
                                            </div>
                                            <div class="templateInput eingabefeld text2 no-mouseflow selectedField" contenteditable="true" style="line-height: 1.4em;">
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Improved the
                                                        web
                                                        presentation of the website by using frontend technologies: HTML, CSS and
                                                        JavaScript.</span></div>
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Created and
                                                        managed the
                                                        scientific data on the website.</span></div>
                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Crafted
                                                        digital maps with
                                                        distinct topologies.</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                            </div>
                            
                        </section>
                        
                        
                        <!-- Button trigger modal -->
                        <div class="addButtonContainer">
                            <div class="row justify-content-center"> 
                                <button id="idOpenButtonAsSkillDialog" type="button" data-toggle="modal" data-target="#myModalSkillDialog" class="btn btn-primary py-2 px-4" style="display:none !important">Click Here !</button>
                                <!-- Modal-->
                                <div id="myModalSkillDialog" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                    <div role="document" class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header row d-flex justify-content-start pb-1 pt-2">
                                                
                                                <div class="tabs active" id="tab02">
                                                    <h6 class="font-weight-bold">Buttons</h6>
                                                </div>
                                            </div>
                                            <div class="line"></div>
                                            <div class="modal-body p-0">
                                                
                                                <fieldset class="show" id="tab021">
                                                    <div class="pt-3 pb-3" style="background-color: #e9ecef;">
                                                        <h6>Here you can introduce your skills as buttons</h6>
                                                    </div>
                                                    <div class="">
                                                        <h6 class=" pt-3 pb-3 border-bottom"><i class="fa-solid fa-plus"></i>Add your Skills as buttons
                                                        </h6>
                                                        <div id="idButtonSkillContainer">
                                                            <input class="addedSkillAsButton" type="text">
                                                            <input class="addedSkillAsButton" type="text">
                                                            <input class="addedSkillAsButton" type="text">
                                                            <input class="addedSkillAsButton" type="text">
                                                        </div>
                                                        <div class="w-100 d-flex justify-content-center">
                                                            <button id="idAddNewSkill" type="button" class="btn btn-outline-dark mt-2">+</button>
                                                        </div>
                                                    </div>
                                                    
                                                </fieldset>
                                                
                                            </div>
                                            
                                            <div class="modal-footer mt-3">
                                                <button id="idAcceptSkillAsButtonDialog" type="button" class="btn btn-primary">Takeover the setting</button>
                                                <button id="idCloseSkillAsButtonDialog" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="addButtonContainer">
                            <div class="row justify-content-center"> 
                                <button id="idOpenLinkDialog" type="button" data-toggle="modal" data-target="#myModalLinkDialog" class="btn btn-primary py-2 px-4" style="display:none !important">Click Here !</button>
                                <!-- Modal-->
                                <div id="myModalLinkDialog" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" class="modal fade text-left" style="display: none;" aria-hidden="true">
                                    <div role="document" class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header row d-flex justify-content-start pb-1 pt-2">
                                                
                                                <div class="tabs active" id="tab02">
                                                    <h6 class="titleSocialLinks font-weight-bold">Add links to your socials</h6>
                                                </div>
                                            </div>
                                            <div class="line"></div>
                                            <div class="modal-body p-0">
                                                
                                                <fieldset class="show" id="tab021">
                                                    <div class="p-3" style="background-color: #e9ecef;">
                                                        <h6>Here you can introduce your skills as buttons</h6>
                                                    </div>
                                                    <div class="">
                                                        <h6 class="p-3 border-bottom"><i class="fa-solid fa-plus"></i>Add your Skills as buttons
                                                        </h6>
                                                        <div id="idButtonSkillContainer">
                                                            <div class="linkSection" style="/* justify-content: space-around; *//* display: flex; */">
                                                                <text><nobr>LinkedIn</nobr></text>
                                                                <input class="addedLinkAsButton" type="text" data-site="linkedIn">
                                                            </div>
                                                            <div class="linkSection">
                                                                <text><nobr>Personal website</nobr></text>
                                                                <input class="addedLinkAsButton" type="text" data-site="personalWeb">
                                                            </div>
                                                            <div class="linkSection">
                                                                <text><nobr>Github</nobr></text>
                                                                <input class="addedLinkAsButton" type="text" data-site="github">
                                                            </div>
                                                            <div class="linkSection">
                                                                <text><nobr>Design Repository</nobr></text>
                                                                <input class="addedLinkAsButton" type="text" data-site="designRepository">
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                </fieldset>
                                                
                                            </div>
                                            
                                            <div class="modal-footer mt-3">
                                                <button id="idAcceptLinkAsButtonDialog" type="button" class="btn btn-primary">Accept</button>
                                                <button id="idCloseLinkAsButtonDialog" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="idCustomizationPageHelpingTools" class="d-flex justify-content-end" style="height: fit-content;">
                        <!-- <a id="idDownloadPDF" href="/downloadPdf" class="downloadPdf">Download pdf</a> -->
<a id="idDownloadPDF" href="<?php echo e(route('download.check')); ?>" class="downloadPdf">
    Download PDF
</a>


                    </div>
                </div>
                
            </div>
        </section>
            </div>

            
<div id="downloadPopup" class="popup-overlay">
    <div class="popup-box">
        <span class="close-popup" id="closePopup">&times;</span>

        <h2>Enter Your Code</h2>

        <input type="text" id="redeemCode" placeholder="Enter redeem code">

        <p id="codeError" class="error-msg" style="display:none;">Invalid code. Try again.</p>
        <p id="codeInfo" style="display:none;color:#0f5132;background:#d1e7dd;padding:8px 10px;border-radius:6px;margin-bottom:10px;font-size:13px;"></p>

        <button id="btnSubmitCode">Submit Code</button>

        <hr>

        <p>No code?</p>
        <a href="/#plans" class="buy-btn">Buy a Package</a>

        <button type="button" id="popupAddToCart" class="buy-btn" style="background:#16a34a;width:100%;margin-top:10px;">Add Single Template to Cart ($<?php echo e(number_format($singleTemplatePrice ?? 4.99, 2)); ?>)</button>

        <form method="POST" action="<?php echo e(route('cart.add')); ?>" id="popupBuyNowForm" style="margin-top:8px;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="type" value="template">
            <input type="hidden" name="id" value="<?php echo e(request()->query('template', 'default-template')); ?>">
            <input type="hidden" name="name" value="Single Template Buy Now">
            <button type="submit" class="buy-btn" style="background:#0ea5e9;width:100%;">Buy Now (Single Template)</button>
        </form>
    </div>
</div>

<script>

    function downloadMyCv() {

    // 1. Get the whole CV HTML section
    let cvHtml = document.querySelector('#idCustomizeSection').innerHTML;
    console.log("wow");
    console.log(cvHtml);

    // 2. Send it to Laravel
    fetch("<?php echo e(route('download.pdf')); ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
        },
        body: JSON.stringify({
            html: cvHtml,
            template_id: (new URLSearchParams(window.location.search).get('template') || 'default-template')
        })
    })
    .then(res => res.blob())
    .then(blob => {
        // 3. Download the PDF
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = "my-cv.pdf";
        a.click();
        window.URL.revokeObjectURL(url);
    });
}
document.getElementById("idDownloadPDF").addEventListener("click", function(e) {
    e.preventDefault();

    fetch("/check-code-session?template=" + encodeURIComponent(new URLSearchParams(window.location.search).get("template") || "default-template"))
        .then(res => res.json())
        .then(res => {
            if (res.ok) {
                // window.location.href = "/downloadPdf";
                downloadMyCv();
            } else {
                document.getElementById("downloadPopup").style.display = "flex";
            }
        });
});

const popupAddToCartButton = document.getElementById("popupAddToCart");
if (popupAddToCartButton) {
    popupAddToCartButton.addEventListener("click", function () {
        const errorEl = document.getElementById("codeError");
        const infoEl = document.getElementById("codeInfo");
        errorEl.style.display = "none";
        infoEl.style.display = "none";

        fetch("<?php echo e(route('cart.add')); ?>", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
                "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>",
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            },
            body: "type=template&id=<?php echo e(request()->query('template', 'default-template')); ?>&name=" + encodeURIComponent("Single Template Access")
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Unable to add to cart.');
            }
            const badge = document.getElementById('cart-count-badge');
            if (badge && typeof data.cartCount !== 'undefined') {
                badge.textContent = data.cartCount;
            }
            document.getElementById("downloadPopup").style.display = "none";
        })
        .catch(error => {
            errorEl.textContent = error.message || 'Unable to add to cart.';
            errorEl.style.display = 'block';
        });
    });
}

document.getElementById("popupBuyNowForm")?.addEventListener("submit", function () {
    const popup = document.getElementById("downloadPopup");
    if (popup) popup.style.display = "none";
});

document.getElementById("btnSubmitCode").addEventListener("click", function() {

    const code = document.getElementById("redeemCode").value;

    fetch("/validate-redeem-code", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
        },
        body: JSON.stringify({ code })
    })
    .then(res => res.json())
    .then(res => {
        const errorEl = document.getElementById("codeError");
        const infoEl = document.getElementById("codeInfo");
        errorEl.style.display = "none";

        if (res.valid || res.ok) {
            const exp = res.expires_at ? new Date(res.expires_at).toLocaleString() : 'N/A';
            const rem = (res.remaining_downloads ?? 'N/A');
            infoEl.textContent = `Code valid till ${exp} | Remaining downloads: ${rem}`;
            infoEl.style.display = "block";
            downloadMyCv();
        } else {
            infoEl.style.display = "none";
            errorEl.style.display = "block";
        }
    });
});


// Close popup
// document.getElementById("closePopup").onclick = function () {
document.getElementById("closePopup").addEventListener("click", function() {
    document.getElementById("downloadPopup").style.display = "none";
});

// Submit code

</script>

<style>
/* Overlay */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

/* Popup box */
.popup-box {
    width: 350px;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    position: relative;
}

/* Close button */
.close-popup {
    position: absolute;
    right: 15px;
    top: 10px;
    font-size: 22px;
    cursor: pointer;
}

/* Error message */
.error-msg {
    color: red;
    margin-top: 10px;
    margin-bottom: 10px;
}

/* Buy button */
.buy-btn {
    display: inline-block;
    background: #2b8cff;
    color: #fff;
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 8px;
    font-weight: bold;
}


</style>


</body></html>
<?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/page/customize.blade.php ENDPATH**/ ?>