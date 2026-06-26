<html lang="en-US"><head>
    <meta charset="UTF-8">
    <title>Example</title>
    <meta name="robots" content="max-image-preview:large">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link href="http://127.0.0.1:8001/style/component.css" rel="stylesheet">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .skillAsButton {
            background-color: black;
            color: white;
            margin-right: 0.25rem;
            border-radius: 0.3rem;
            margin-top: 0.25rem;
        }

        div#idTemplatePageTemplateSection {
            width: 92%;
            margin-left: 3rem;
        }
    </style>
</head>

<body>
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
                        <form class="d-flex">
                            <ul class="shop_icons">
                                <li class="nav-item header_icon">
                                    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>">
                                        <img class="logo_white" src="images/ico_careB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_careB.svg" alt="">
                                    </a>
                                </li>
                                <li class="nav-item header_icon">
                                    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>">
                                        <img class="logo_white" src="images/ico_shopB.svg" alt="">
                                        <img style="display: none;" class="logo_black" src="images/ico_shopB.svg" alt="">
                                    </a>
                                </li>
                            </ul>
                        </form>
                    </div>
                </div>
            </nav>
        </div>

        <section id="idPreviewSection">
            <div id="idPreviewContainer">
                <div id="" class="titleComponent">
                    <h1 class="m-0">Preview</h1>
                    <p>Here you can preview the templates with all the details.</p>
                </div>
                <div id="idTemplatePageTemplateSection">
                    <div style="width: 75%; z-index:-777" class="templateFrame">


                        <div id="idTemplateSetting">
                            <style>
                                #idCustomizationBody>div:last-child {
                                    width: 15%;
                                }

                                div#idCustomizationBody {
                                    justify-content: space-between;
                                }

                                #idCustomizationBody .defaultInformationBox {
                                    width: 100%;
                                }

                                div#idCustomizationPageOverviewTools {
                                    width: 18%;
                                    flex-flow: column;
                                    display: flex;
                                    justify-content: center;
                                }

                                div#idCustomizationPageOverviewTools>p {
                                    font-weight: 300;
                                }

                                div#idTemplatePageTemplateSection {
                                    width: 92%;
                                    margin-left: 3rem;
                                }

                                section#idTemplateSection {
                                    width: 100%;
                                    justify-items: center;
                                }

                                nav.navbar.navbar-expand-lg.navbar-light.bg-light {
                                    color: white !important;
                                    padding: 0;
                                }

                                .navbar-light .navbar-nav .nav-link {
                                    color: black !important;
                                    padding: 1rem;
                                    border-right: 1px solid;
                                }

                                li {
                                    list-style: none;
                                }

                                .nav-item:last-child>a.nav-link {
                                    border-right: 0px solid;
                                }

                                .dropdown-item>.defaultInformationBox.templateItem p {
                                    white-space: pre-line;
                                }

                                .dropdown-menu.show {
                                    background-color: #f8f9fa;
                                }

                                .dropdown-item.active,
                                .dropdown-item:active {
                                    background-color: black !important;
                                }

                                #idHelpingToolsForCustomization>li:nth-child(1) {
                                    border: 1px solid black;
                                    border-radius: 1rem 0rem 0rem 1rem !important;
                                }

                                #idHelpingToolsForCustomization>li:last-child {
                                    border: 1px solid black;
                                    border-radius: 0rem 1rem 1rem 0rem !important;
                                }

                                button.btn.btn-secondary.dropdown-toggle {
                                    background-color: #e4e4e4;
                                    color: black;
                                    width: 100%;
                                    border-radius: 10px 10px 0px 0px !important;
                                    padding: 1rem;
                                }

                                .btn-secondary:focus {
                                    box-shadow: unset !important;
                                }



                                form#idChooseWritingStyle {
                                    padding-top: 0;
                                }

                                #idWritingStyle {
                                    border: 0;
                                    width: 13%;
                                    margin-right: 0.5rem !important;
                                    border-radius: 5px;
                                    padding: .375rem 2.25rem .375rem 0;
                                    display: block;
                                    width: 100%;
                                    padding: .375rem 2.25rem .375rem .75rem;
                                    -moz-padding-start: calc(0.75rem - 3px);
                                    font-size: 1rem;
                                    font-weight: 400;
                                    line-height: 1.5;
                                    color: #212529;
                                    background-color: #fff;
                                    background-image: url("icon/arrow_icon.svg");
                                    background-repeat: no-repeat;
                                    background-position: right .75rem center;
                                    background-size: 16px 12px;
                                    border: 1px solid #ced4da;
                                    border-radius: .375rem;
                                    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
                                    -webkit-appearance: none;
                                    -moz-appearance: none;
                                    appearance: none;
                                }

                                #idChooseWritingStyle #idWritingStyle {
                                    width: 100%;
                                }

                                form#idChooseWritingStyle {
                                    width: 100%;
                                }



                                #idChooseWritingStyle {
                                    justify-self: center;
                                }

                                [contentEditable=true]:empty:not(:focus):before {
                                    content: attr(data-text)
                                }

                                @media (max-width:600px) {

                                    .editor-main {
                                        padding: 0 5px
                                    }

                                    .text-controls {
                                        padding: 5px;
                                        border-radius: 3px;
                                        background-color: #eee;
                                        position: absolute;
                                        z-index: 2
                                    }

                                    .eingabefeld-ausgewaehlt,
                                    .eingabefeld:focus,
                                    .eingabefeld:hover {
                                        border: 1px dotted #888
                                    }
                                }

                                .modal-body {
                                    border: unset !important;
                                    border-top: 1px solid black !important;
                                    border-radius: 0 !important;
                                }

                                .modal-content {
                                    border: unset !important;
                                }

                                .modal-content.modal-content-cropper {
                                    max-width: 440px;
                                    width: 95%
                                }


                                .invisible {
                                    visibility: hidden !important
                                }


                                .crop-editor {
                                    max-width: 100%
                                }

                                .cropper-canvas,
                                .cropper-view-box,
                                .cropper-wrap-box {
                                    overflow: hidden
                                }

                                .cropper-container {
                                    direction: ltr;
                                    font-size: 0;
                                    line-height: 0;
                                    position: relative;
                                    -ms-touch-action: none;
                                    touch-action: none;
                                    -webkit-user-select: none;
                                    -moz-user-select: none;
                                    -ms-user-select: none;
                                    user-select: none
                                }

                                .cropper-container img {
                                    display: block;
                                    height: 100%;
                                    image-orientation: 0deg;
                                    max-height: none !important;
                                    max-width: none !important;
                                    min-height: 0 !important;
                                    min-width: 0 !important;
                                    width: 100%
                                }

                                .cropper-canvas,
                                .cropper-crop-box,
                                .cropper-drag-box,
                                .cropper-modal,
                                .cropper-wrap-box {
                                    bottom: 0;
                                    left: 0;
                                    position: absolute;
                                    right: 0;
                                    top: 0
                                }

                                .cropper-drag-box {
                                    background-color: #fff;
                                    opacity: 0
                                }

                                .cropper-modal {
                                    background-color: #000;
                                    opacity: .5
                                }

                                .cropper-view-box {
                                    display: block;
                                    height: 100%;
                                    width: 100%;
                                    outline: #d62344 solid 1px
                                }

                                .cropper-dashed {
                                    border: 0 dashed #eee;
                                    display: block;
                                    opacity: .5;
                                    position: absolute
                                }

                                .cropper-dashed.dashed-h {
                                    border-bottom-width: 1px;
                                    border-top-width: 1px;
                                    height: calc(100% / 3);
                                    left: 0;
                                    top: calc(100% / 3);
                                    width: 100%
                                }

                                .cropper-dashed.dashed-v {
                                    border-left-width: 1px;
                                    border-right-width: 1px;
                                    height: 100%;
                                    left: calc(100% / 3);
                                    top: 0;
                                    width: calc(100% / 3)
                                }

                                .cropper-center {
                                    display: block;
                                    height: 0;
                                    left: 50%;
                                    opacity: .75;
                                    position: absolute;
                                    top: 50%;
                                    width: 0
                                }

                                .cropper-center::after,
                                .cropper-center::before {
                                    background-color: #eee;
                                    content: " ";
                                    display: block;
                                    position: absolute
                                }

                                .cropper-center::before {
                                    height: 1px;
                                    left: -3px;
                                    top: 0;
                                    width: 7px
                                }

                                .cropper-center::after {
                                    height: 7px;
                                    left: 0;
                                    top: -3px;
                                    width: 1px
                                }

                                .cropper-face,
                                .cropper-line,
                                .cropper-point {
                                    display: block;
                                    height: 100%;
                                    opacity: .1;
                                    position: absolute;
                                    width: 100%
                                }

                                .cropper-face {
                                    background-color: #fff;
                                    left: 0;
                                    top: 0
                                }

                                .cropper-line.line-e {
                                    cursor: ew-resize;
                                    right: -3px;
                                    top: 0;
                                    width: 5px
                                }

                                .cropper-line.line-n {
                                    cursor: ns-resize;
                                    height: 5px;
                                    left: 0;
                                    top: -3px
                                }

                                .cropper-line.line-w {
                                    cursor: ew-resize;
                                    left: -3px;
                                    top: 0;
                                    width: 5px
                                }

                                .cropper-line.line-s {
                                    bottom: -3px;
                                    cursor: ns-resize;
                                    height: 5px;
                                    left: 0
                                }

                                .cropper-point {
                                    height: 5px;
                                    opacity: .75;
                                    width: 5px
                                }

                                .cropper-point.point-e {
                                    cursor: ew-resize;
                                    margin-top: -3px;
                                    right: -3px;
                                    top: 50%
                                }

                                .cropper-point.point-n {
                                    cursor: ns-resize;
                                    left: 50%;
                                    margin-left: -3px;
                                    top: -3px
                                }

                                .cropper-point.point-w {
                                    cursor: ew-resize;
                                    left: -3px;
                                    margin-top: -3px;
                                    top: 50%
                                }

                                .cropper-point.point-s {
                                    bottom: -3px;
                                    cursor: s-resize;
                                    left: 50%;
                                    margin-left: -3px
                                }

                                .cropper-point.point-ne {
                                    cursor: nesw-resize;
                                    right: -3px;
                                    top: -3px
                                }

                                .cropper-point.point-nw {
                                    cursor: nwse-resize;
                                    left: -3px;
                                    top: -3px
                                }

                                .cropper-point.point-sw {
                                    bottom: -3px;
                                    cursor: nesw-resize;
                                    left: -3px
                                }

                                .cropper-point.point-se {
                                    bottom: -3px;
                                    cursor: nwse-resize;
                                    height: 20px;
                                    opacity: 1;
                                    right: -3px;
                                    width: 20px
                                }

                                @media (min-width:768px) {
                                    .cropper-point.point-se {
                                        height: 15px;
                                        width: 15px
                                    }
                                }

                                @media (min-width:992px) {
                                    .cropper-point.point-se {
                                        height: 10px;
                                        width: 10px
                                    }
                                }

                                @media (min-width:1200px) {
                                    .cropper-point.point-se {
                                        height: 5px;
                                        opacity: .75;
                                        width: 5px
                                    }
                                }

                                .cropper-point.point-se::before {
                                    background-color: #39f;
                                    bottom: -50%;
                                    content: " ";
                                    display: block;
                                    height: 200%;
                                    opacity: 0;
                                    position: absolute;
                                    right: -50%;
                                    width: 200%
                                }

                                .cropper-invisible {
                                    opacity: 0
                                }

                                .cropper-bg {
                                    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQAQMAAAAlPW0iAAAAA3NCSVQICAjb4U/gAAAABlBMVEXMzMz////TjRV2AAAACXBIWXMAAArrAAAK6wGCiw1aAAAAHHRFWHRTb2Z0d2FyZQBBZG9iZSBGaXJld29ya3MgQ1M26LyyjAAAABFJREFUCJlj+M/AgBVhF/0PAH6/D/HkDxOGAAAAAElFTkSuQmCC")
                                }

                                .cropper-hide {
                                    display: block;
                                    height: 0;
                                    position: absolute;
                                    width: 0
                                }

                                .cropper-hidden {
                                    display: none !important
                                }

                                .cropper-move {
                                    cursor: move
                                }

                                .cropper-crop {
                                    cursor: crosshair
                                }

                                .cropper-disabled .cropper-drag-box,
                                .cropper-disabled .cropper-face,
                                .cropper-disabled .cropper-line,
                                .cropper-disabled .cropper-point {
                                    cursor: not-allowed
                                }

                                .uploadImage div#idClosePopover {
                                    top: 16px;
                                }

                                .cropper-line,
                                .cropper-point {
                                    background-color: #d62344
                                }

                                .crop-editor {
                                    max-width: 100%
                                }



                                .ausgewaehlt {
                                    position: absolute;
                                    right: 5px;
                                    bottom: 2px
                                }

                                .eingabefeld {
                                    border: 2px solid transparent;
                                    cursor: pointer;
                                    position: relative;
                                    outline: 0;
                                    transition: border-color .2s linear;
                                    align-content: center;
                                }

                                .eingabefeld ul,
                                .eingabefeld.text4 ul {
                                    margin: 0;
                                    border: 0;
                                    padding-left: 1rem
                                }

                                .eingabefeld-ausgewaehlt,
                                .eingabefeld:focus,
                                .eingabefeld:hover {
                                    border: 2px dotted #888;
                                    color: #000;
                                    background-color: #fff
                                }

                                .eingabefeld:focus,
                                .eingabefeld:hover {
                                    border-bottom: 1px solid #000;
                                }

                                .text-controls-button {
                                    display: inline-block
                                }

                                .text-controls-button.button-inactive {
                                    cursor: auto;
                                    opacity: .3
                                }

                                .text-controls {
                                    padding: 5px;
                                    border-radius: 3px;
                                    background-color: #eee;
                                    position: absolute;
                                    z-index: 3;
                                    display: flex;
                                }

                                .text-controls-button {
                                    cursor: pointer;
                                    padding: 3px;
                                    text-align: center;
                                    background-color: #ccc;
                                    border-radius: 3px
                                }

                                .text-controls-button img {
                                    vertical-align: top;
                                    margin: 0;
                                    display: inline-block
                                }

                                .text-controls {
                                    width: fit-content;
                                }

                                .text-controls-button>img {
                                    width: 100%;
                                    height: 100%;
                                }

                                #idPopoverFirstPart {
                                    width: 40%;
                                }

                                #idPopoverSecondPart {
                                    width: 60% !important;
                                    background: url("../img/yogaForPopup.png");
                                    background-size: cover;
                                    background-repeat: no-repeat;
                                    background-position: center;
                                }

                                #idPopoverSecondPart {
                                    padding: 58px !important;
                                }

                                #idPopoverFirstPart {
                                    border: initial !important;
                                    border-style: solid !important;
                                    border-width: 0px !important;
                                    border-color: #CCCCCC !important;
                                    padding: 40px;
                                    display: flex;
                                    align-items: center;
                                }

                                #idPopoverSecondPart {
                                    border: initial !important;
                                    border-style: solid !important;
                                    border-width: 0px !important;
                                    border-color: #CCCCCC !important;
                                    padding: 40px;
                                }

                                #idClosePopover {
                                    position: absolute;
                                    right: 10px;
                                    top: 10px;
                                    width: 25px;
                                    height: 25px;
                                    border-radius: 25px;
                                    text-align: center;
                                    line-height: 22px;
                                    font-size: 19px;
                                    font-family: Verdana, Arial, sans-serif;
                                    cursor: pointer;
                                    z-index: 99999;
                                    box-shadow: rgba(0, 0, 0, 0.2) 0px 3px 50px 0px;
                                    background: rgb(242, 245, 249);
                                    color: rgb(103, 111, 132);
                                }

                                #idPopover {
                                    display: flex;
                                    position: absolute;
                                    margin: 4% auto;
                                    cursor: initial;
                                    z-index: 99998;
                                    left: 0px;
                                    right: 0px;
                                    top: 5%;
                                    max-width: 20%;
                                    background-color: white;
                                    /* height: 71%; */
                                }

                                #idPopoverinside {
                                    display: flex;
                                }

                                div#idPopoverinside,
                                .modal-v3.section-modal.display {
                                    width: 100%;
                                    border: 1px solid black;
                                    border-radius: 1rem;
                                }

                                .modal-v3.section-modal.display {
                                    place-self: anchor-center;
                                }

                                .modal-v3>.btn.btn--close.close {
                                    float: inline-end;
                                    border: 1px solid red !important;
                                    margin: 0.25rem;
                                }

                                .modal-v3>.btn.btn--close.close:hover {
                                    background-color: #d90202;
                                }

                                .modal-v3>.btn.btn--close.close:active {
                                    background-color: #ff1919;
                                }

                                .modal-v3>.btn.btn--close.close:focus {
                                    box-shadow: unset;
                                }

                                .modal-body {
                                    justify-items: center;
                                }

                                .modal-h1 {
                                    text-align: center;
                                    height: fit-content;
                                    margin: 1rem;
                                }

                                #idPagepopover,
                                .uploadImage {
                                    display: block;
                                    position: fixed;
                                    top: 0px;
                                    left: 0px;
                                    width: 100%;
                                    height: 100%;
                                    overflow-y: auto;
                                    z-index: 100001;
                                    opacity: 1;
                                    background: rgba(250, 250, 255, 0.88);
                                    visibility: hidden;
                                }



                                /* Template bootstrap */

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


                                div#idTemplateContainer>#idHeader {
                                    background-color: white !important;
                                }

                                #idContainer {
                                    width: 100%;
                                    height: 100%;
                                    place-self: anchor-center;
                                }

                                #idContainer>#idHeader>div:nth-child(1),
                                #idContainer>#idHeader>div:nth-child(3) {
                                    width: 12% !important;
                                    display: flex;
                                    align-items: center;
                                }

                                #idContainer>.d-flex.w-100.justify-content-between {
                                    height: fit-content;
                                }

                                div#idHeader {
                                    border-bottom: 1px solid black;
                                }

                                div#idPersonExperienceHeader>div,
                                div#idPersonDescription,
                                div#idHeader,
                                .idCvProfileInformation,
                                .rightSide {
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

                                div.idCvProfileInformation {
                                    width: 30%;
                                    /* border-right: 3px solid black; */
                                    border-right: 1px solid black !important;
                                }

                                .leftSide>div>img {
                                    border: 1px solid #000000 !important;
                                }

                                .leftSide>div:nth-child(1) {
                                    margin-top: 0 !important;
                                }

                                .sectionHeaderBar.d-flex.justify-content-between>div:nth-child(2) {
                                    display: none;
                                }

                                .sectionHeaderBar.d-flex.justify-content-between:hover>div:nth-child(2) {
                                    display: flex;
                                    border-right: 10px solid black;
                                }

                                .:hover {
                                    border-right: 10px solid #000000;
                                }

                                div.rightSide {
                                    width: 70%;
                                }

                                .idCvDetailInputBlock:hover {
                                    border-right: 10px solid #000000;
                                }

                                .text-uppercase {
                                    text-transform: uppercase !important;
                                }

                                .fst-italic {
                                    font-style: italic !important
                                }

                                .eingabefeld.date {
                                    text-align: end;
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

                                .idCvProfileInformation>.leftSide>div,
                                .rightSide .inputStructure {
                                    margin-bottom: 1rem;
                                }

                                .idCvProfileInformation .sectionContainerHeader>span {
                                    font-size: 1.2rem !important;
                                }

                                .educationSection .inputStructure,
                                .achievementSection .inputStructure {
                                    margin-bottom: 0.4rem;
                                }
                            </style>
                            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
                            <div id="idContainer" class="page1 threeSection">
                                <div id="idHeader" class="d-flex justify-content-between pb-3">
                                    <div class="invisible" contenteditable="true">
                                        Roman M
                                    </div>
                                    <div class="d-block">
                                        <div class="eingabefeld text2  text-center display-5" contenteditable="false" data-text="Enter name here" style="font-weight: 700; text-transform: uppercase" data-placeholder="Enter name here">
                                            Roman M
                                        </div>
                                        <div class="eingabefeld text2  text-center display-6" contenteditable="false" data-placeholder="Enter position here here" data-text="Enter position here">
                                            Software Engineer
                                        </div>
                                    </div>
                                    <div>
                                        <input id="myImage" style="display: none !important;" type="file" accept="image/*, image/jpeg">
                                        <img id="the-picture" style="width: 100%;height: 100%;border: 1px solid black !important; border-radius: 0.4rem;" src="http://127.0.0.1:8000/cv_picture/roman_main.JPG">

                                    </div>
                                </div>
                                <div id="idPersonDescription" class="d-flex">
                                    <div class="w-50 text2 "><b>
                                            <font size="5">
                                                About me</font>
                                        </b>
                                        <div class="eingabefeld" contenteditable="false">Lorem ipsum dolor sit amet,
                                            consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt
                                            ut
                                            labore et dolore magna aliquyam erat, sed diam voluptua.&nbsp;
                                        </div>
                                    </div>
                                    <div class="w-50 eingabefeld text2 " contenteditable="false">
                                        <div><b>Name: </b>Roman M</div>
                                        <div><b>Birthdate: </b>21.01.1998</div><b>Telefonrn</b>: 1231555<div>
                                            <div><br></div>
                                        </div>
                                    </div>
                                </div>
                                <div id="idPersonExperience">
                                    <div id="idPersonExperienceHeader" class="d-flex">
                                        <div>
                                            <div class="eingabefeld text2 h6 m-0" contenteditable="false" data-text="Enter name here">
                                                Skills
                                            </div>
                                        </div>
                                        <div>
                                            <div class="eingabefeld text2 h6 m-0" contenteditable="false" data-text="Enter name here">
                                                Work Experience
                                            </div>
                                        </div>
                                    </div>
                                    <div id="idPersonExperienceInformation" class="d-flex">
                                        <div class="idCvProfileInformation">
                                            <div class="leftSide">
                                                <div class="personalInformationSection" data-type="personalInformation">
                                                    <div class="sectionContainerHeader">
                                                        <span class="eingabefeld sectionTitle fw-bold" style="place-self: start;">
                                                            <nobr>Personal information</nobr>
                                                        </span>
                                                    </div>
                                                    <div class="sectionContainerBody">
                                                        <div class="inputStructure m-0" style="z-index: 5;">
                                                            <div class="inputStructureBody">
                                                                <div class="" style="z-index: 5;">
                                                                    <div class="d-flex">
                                                                        <div class="eingabefeld text2 " contenteditable="false" style="line-height: 1.4em;">Email</div>
                                                                        <div class="eingabefeld text2 " contenteditable="false" style="line-height: 1.4em;">
                                                                            Roman.m@outlook.de</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="educationSection" data-type="education">
                                                    <div class="sectionContainerHeader">
                                                        <span class="eingabefeld sectionTitle fw-bold" style="place-self: start;">
                                                            <nobr>Education</nobr>
                                                        </span>
                                                    </div>
                                                    <div class="sectionContainerBody">
                                                        <div class="inputStructure" style="z-index: 5;">
                                                            <div class="inputStructureBody">
                                                                <div class="" style="z-index: 5;">
                                                                    <div class="title eingabefeld text2  fw-bold h6 m-0" contenteditable="false" style="line-height: 1.4em;">Bachelor Degree in
                                                                        Business
                                                                        Informatics</div>
                                                                    <div class="title eingabefeld text2 " contenteditable="false" style="line-height: 1.4em;">Oct 2016 - Oct 2022
                                                                    </div>
                                                                    <div class="eingabefeld text2 " contenteditable="false" style="line-height: 1.4em;">• Learned about
                                                                        Software Engineering<br>• Learned
                                                                        about
                                                                        Modelling of Problems/Software/Systems&nbsp;
                                                                        <div>• Learned about Business
                                                                            Management
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="skillSection" data-type="skill">
                                                    <div class="sectionContainerHeader">
                                                        <span class="eingabefeld sectionTitle fw-bold" style="place-self: start;">
                                                            <nobr>Skill</nobr>
                                                        </span>
                                                    </div>
                                                    <div class="sectionContainerBody">
                                                        <div class="inputStructure" style="z-index: 5;" display-menu="false">
                                                            <div class="inputStructureBody">
                                                                <div class="links" style="z-index: 5;">
                                                                    <div class="containerForButtonsAsSkills d-flex">
                                                                        <button class="add-button-by-section btn btn-outline-dark" style="font-size: 0.5rem;">+</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="achievementSection" data-type="achievement">
                                                    <div class="sectionContainerHeader">
                                                        <span class="eingabefeld sectionTitle fw-bold" style="place-self: start;">
                                                            <nobr>Achievement</nobr>
                                                        </span>
                                                    </div>
                                                    <div class="sectionContainerBody">
                                                        <div class="inputStructure" style="z-index: 5;">
                                                            <div class="inputStructureBody">
                                                                <div class="" style="z-index: 5;">
                                                                    <div class="title eingabefeld text2  fw-bold h6 m-0" contenteditable="false" style="line-height: 1.4em;">Successfully
                                                                        completed HTML course</div>
                                                                    <div class="title eingabefeld text2 " contenteditable="false" style="line-height: 1.4em;"><b>Location</b>: My
                                                                        Pc</div>
                                                                    <div class="eingabefeld text2 " contenteditable="false" style="line-height: 1.4em;"><b>Date</b>:
                                                                        13.05.2025</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="certificationSection" data-type="certification">
                                                    <div class="sectionContainerHeader">
                                                        <span class="eingabefeld sectionTitle fw-bold" style="place-self: start;">
                                                            <nobr>Certification</nobr>
                                                        </span>
                                                    </div>
                                                    <div class="sectionContainerBody">
                                                        <div class="inputStructure" style="z-index: 5;">
                                                            <div class="inputStructureBody">
                                                                <div class="" style="z-index: 5;">
                                                                    <div class="d-flex justify-content-between">
                                                                        <div class="eingabefeld" contenteditable="false" style="line-height: 1.4em;width: 80%;"> •
                                                                            SAPUI5 Certificate from SAP-Site</div>
                                                                        <div class="eingabefeld date" contenteditable="false" style="line-height: 1rem;">
                                                                            <nobr>02/2016 - 06/2016</nobr>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="rightSide">
                                            <div class="employmentSection" data-type="employment">
                                                <div class="sectionContainerHeader">
                                                    <span class="eingabefeld sectionTitle text-uppercase" style="place-self: center;" contenteditable="true">Employment</span>
                                                </div>
                                                <div class="sectionContainerBody">
                                                    <div class="inputStructure">
                                                        <div class="inputStructureBody">
                                                            <div class="eingabefeld title fw-bold" contenteditable="false" style="line-height: 1.4em; font-size: 1.1rem">
                                                                Software Engineer
                                                            </div>
                                                            <div class="d-flex descriptionWithTimeStamp">
                                                                <div class="w-75 eingabefeld fst-italic" contenteditable="false" style="line-height: 1.4em;">Company, Berlin</div>
                                                                <div class="w-25 eingabefeld date" contenteditable="false" style="line-height: 1.4em;">10/2022 - 11/2024</div>
                                                            </div>
                                                            <div class="templateInput eingabefeld" contenteditable="false" style="line-height: 1.4em;">
                                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Developed
                                                                        software using the
                                                                        following technologies: Simplifier (Low Code
                                                                        Platform), SAPUI5, CSS, HTML,
                                                                        JavaScript and Fiori.</span></div>
                                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">All the
                                                                        developments,
                                                                        extensions, bug fixing were done using low code
                                                                        principles on the low code
                                                                        platform
                                                                        Simplifier.</span></div>
                                                                <div>•&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Helped
                                                                        further develop the
                                                                        main stay software (SAC, KUN and INSTVW) by
                                                                        utilizing Simplifier and SAPUI5
                                                                        development principles.</span></div>
                                                                
                                                                <div>&nbsp; &nbsp; o&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">EWE</span></div>
                                                                
                                                                
                                                                
                                                                
                                                                
                                                                <div><span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">&nbsp;
                                                                        &nbsp;</span><span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">&nbsp;</span>o&nbsp;<span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">Stadtwerke
                                                                        Ulm</span></div>
                                                                
                                                                <div><span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">&nbsp;
                                                                        &nbsp;</span><span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">&nbsp;</span><span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">o
                                                                        I</span><span style="font-family: system-ui, -apple-system, " segoe="" ui",="" roboto,="" "helvetica="" neue",="" "noto="" sans",="" "liberation="" arial,="" sans-serif,="" "apple="" color="" emoji",="" "segoe="" ui="" symbol",="" emoji";"="">netz</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="freelanceSection" data-type="freelance">
                                                <div class="sectionContainerHeader">
                                                    <span class="eingabefeld sectionTitle text-uppercase" style="place-self: center;" contenteditable="true">Freelance</span>
                                                </div>
                                                <div class="sectionContainerBody">
                                                    <div class="inputStructure" style="z-index: 5;">
                                                        <div class="inputStructureBody">
                                                            <div class="" style="z-index: 5;">
                                                                <div class="title eingabefeld fw-bold" contenteditable="false" style="line-height: 1.4em;font-size: 1.2rem;">
                                                                    Software Engineer</div>
                                                                <div class="d-flex justify-content-between">
                                                                    <div class="w-75 eingabefeld fst-italic " contenteditable="false" style="line-height: 1.4em;">Company, Berlin</div>
                                                                    <div class="eingabefeld date" contenteditable="false" style="line-height: 1rem;">
                                                                        <nobr>08/2025 - 08/2025</nobr>
                                                                    </div>
                                                                </div>
                                                                <div class="templateInput eingabefeld" contenteditable="false" style="line-height: 1.4em;">
                                                                    <div>Content of the freelance section</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="projectSection" data-type="project">
                                                <div class="sectionContainerHeader">
                                                    <span class="eingabefeld sectionTitle text-uppercase" style="place-self: center;" contenteditable="true">Project</span>
                                                </div>
                                                <div class="sectionContainerBody">
                                                    <div class="inputStructure" style="z-index: 5;">
                                                        <div class="inputStructureBody">
                                                            <div class="" style="z-index: 5;">
                                                                <div class="title eingabefeld fw-bold" contenteditable="false" style="line-height: 1.4em;font-size: 1.2rem;">
                                                                    Software Engineer</div>
                                                                <div class="title eingabefeld fw-bold" contenteditable="false" style="line-height: 1.4em;font-size: 1.2rem;">
                                                                    Project name</div>
                                                                <div class="d-flex justify-content-between">
                                                                    <div class="w-75 eingabefeld fst-italic " contenteditable="false" style="line-height: 1.4em;">Company, Berlin</div>
                                                                    <div class="eingabefeld date" contenteditable="false" style="line-height: 1rem;">
                                                                        <nobr>08/2025 - 08/2025</nobr>
                                                                    </div>
                                                                </div>
                                                                <div class="templateInput eingabefeld" contenteditable="false" style="line-height: 1.4em;">
                                                                    <div>Content of the freelance section</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="addButtonContainer">
                                <div class="row justify-content-center">
                                    <button id="idOpenButtonAsSkillDialog" type="button" data-toggle="modal" data-target="#myModalSkillDialog" class="btn btn-primary py-2 px-4" style="display:none !important">Click Here !</button>
                                    <!-- Modal-->
                                    <div id="myModalSkillDialog" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" class="modal fade text-left" style="display: none;" aria-hidden="true">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header row d-flex justify-content-start pb-1 pt-2">

                                                    <div class="tabs active" id="tab02">
                                                        <h6 class="font-weight-bold">Buttons</h6>
                                                    </div>
                                                </div>
                                                <div class="line"></div>
                                                <div class="modal-body p-0" style="justify-items: center;">

                                                    <fieldset class="show" id="tab021">
                                                        <div class="pt-3 pb-3" style="background-color: #e9ecef;">
                                                            <h6>Here you can introduce your skills as buttons</h6>
                                                        </div>
                                                        <div class="">
                                                            <h6 class=" pt-3 pb-3 border-bottom"><i class="fa-solid fa-plus"></i>Add your Skills as
                                                                buttons
                                                            </h6>
                                                            <div id="idButtonSkillContainer" class="d-block" style="place-items: center;">
                                                                <input class="addedSkillAsButton" type="text" style="/* display: block; */">
                                                                <input class="addedSkillAsButton" type="text">
                                                                <input class="addedSkillAsButton" type="text">
                                                                <input class="addedSkillAsButton" type="text">
                                                                <input class="addedSkillAsButton" type="text"><input class="addedSkillAsButton" type="text"><input class="addedSkillAsButton" type="text">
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
                                                        <h6 class="titleSocialLinks font-weight-bold">Add links to your
                                                            socials</h6>
                                                    </div>
                                                </div>
                                                <div class="line"></div>
                                                <div class="modal-body p-0">

                                                    <fieldset class="show" id="tab021">
                                                        <div class="p-3" style="background-color: #e9ecef;">
                                                            <h6>Here you can introduce your skills as buttons</h6>
                                                        </div>
                                                        <div class="">
                                                            <h6 class="p-3 border-bottom"><i class="fa-solid fa-plus"></i>Add your Skills as
                                                                buttons
                                                            </h6>
                                                            <div id="idButtonSkillContainer">
                                                                <div class="linkSection" style="/* justify-content: space-around; *//* display: flex; */">
                                                                    <text>
                                                                        <nobr>LinkedIn</nobr>
                                                                    </text>
                                                                    <input class="addedLinkAsButton" type="text" data-site="linkedIn">
                                                                </div>
                                                                <div class="linkSection">
                                                                    <text>
                                                                        <nobr>Personal website</nobr>
                                                                    </text>
                                                                    <input class="addedLinkAsButton" type="text" data-site="personalWeb">
                                                                </div>
                                                                <div class="linkSection">
                                                                    <text>
                                                                        <nobr>Github</nobr>
                                                                    </text>
                                                                    <input class="addedLinkAsButton" type="text" data-site="github">
                                                                </div>
                                                                <div class="linkSection">
                                                                    <text>
                                                                        <nobr>Design Repository</nobr>
                                                                    </text>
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
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
                    </div>
                </div>
                <?php
                    $selectedTemplateId = request('template', 'cv_09');
                    $selectedTemplateName = request('name', 'Compact Professional');
                    session(['selected_template_id' => $selectedTemplateId, 'selected_template_name' => $selectedTemplateName]);
                ?>
                <div id="idPreviewPageAcceptTemplateFunctionality">
                    <a href="/customize?template=<?php echo e(urlencode($selectedTemplateId)); ?>&name=<?php echo e(urlencode($selectedTemplateName)); ?>" class="btn btn-primary mb-3">Buy word</a>
                    <a href="/customize?template=<?php echo e(urlencode($selectedTemplateId)); ?>&name=<?php echo e(urlencode($selectedTemplateName)); ?>&mode=empty" class="btn btn-outline-primary mb-3">Select the empty template</a>
                    <a href="/customize?template=<?php echo e(urlencode($selectedTemplateId)); ?>&name=<?php echo e(urlencode($selectedTemplateName)); ?>&mode=predefined" class="btn btn-outline-primary ">Select the predefined template</a>
                </div>
            </div>
        </section>
      <!-- <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card p-3 mb-3 border">
        <h4><?php echo e($package->name); ?></h4>
        <p><?php echo e($package->description); ?></p>
        <strong>$<?php echo e(number_format($package->price, 2)); ?></strong>

        <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="mt-2">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="package_id" value="<?php echo e($package->id); ?>">
            <button type="submit" class="btn btn-dark w-100">
                Buy <?php echo e($package->name); ?>

            </button>
        </form>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 -->

    </div>
</body></html><?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/page/preview.blade.php ENDPATH**/ ?>