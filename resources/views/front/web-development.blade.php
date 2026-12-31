@extends('front.include.app')

@section('title', 'Professional Web Development Services in London')
@section('meta_description', 'Support your web development with a Multi-functional Development Team that scales to your needs at a fraction of the cost of recruiting in-house. Call Us Today!')
@section('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'wp-singular service-template-default single single-service postid-293 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-above-header post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover')

@push('styles')
<style>
.gb-container.gb-tabs__item:not(.gb-tabs__item-open){display:none;}.gb-container-0ad1dc09{height:auto;min-height:auto;max-height:auto;display:flex;align-items:flex-start;justify-content:flex-start;margin-top:250px;}.gb-container-0fecaaf9{height:auto;min-height:auto;max-height:auto;display:flex;flex-direction:column;align-items:flex-start;justify-content:center;padding-bottom:0px;}.gb-container-90b40237{height:auto;min-height:auto;max-height:auto;display:flex;align-items:flex-start;justify-content:space-between;column-gap:60px;row-gap:20%;}.gb-container-80e997bd{width:55%;display:flex;flex-direction:column;justify-content:flex-start;}.gb-container-e9c92db4{width:45%;display:flex;flex-direction:column;justify-content:center;margin-top:20px;}.gb-container-54217326{display:flex;flex-direction:column;column-gap:20px;row-gap:20px;padding-top:20px;padding-bottom:20px;background-color:var(--black);}.gb-container-54217326:hover{background-color:var(u002du002dblack);}.gb-container-bfd6d8f3{z-index:99;position:relative;padding-top:75px;background-color:var(--black);}.gb-container-1e4eeab2{padding-top:50px;padding-bottom:100px;margin-top:0px;margin-bottom:0px;border-radius:150px 150px 0 0;background-color:var(--base-3);}.gb-container-3d8d4053{display:flex;align-items:center;justify-content:space-between;column-gap:20px;row-gap:20px;}.gb-container-49c6352f{flex-wrap:wrap;justify-content:flex-start;column-gap:10px;row-gap:10px;padding-right:0px;padding-left:0px;}.gb-container-9459dfef{display:flex;}.gb-container-ffb183db{display:block;align-items:stretch;flex-grow:1;flex-shrink:1;flex-basis:0px;padding-top:60px;}.gb-container-822f64e7{padding-top:30px;}.gb-container-f8a05714{display:flex;column-gap:100px;margin-bottom:60px;}.gb-container-5bf8844a{width:65%;display:flex;flex-direction:column;column-gap:60px;row-gap:60px;}.gb-container-aaceaa1c{display:flex;flex-direction:column;column-gap:10px;row-gap:10px;}.gb-container-b57539a5{display:flex;flex-direction:column;column-gap:10px;row-gap:10px;}.gb-container-977967d1{display:flex;flex-direction:column;column-gap:10px;row-gap:10px;}.gb-container-1c6d82fb{display:flex;flex-direction:column;column-gap:10px;row-gap:10px;}.gb-container-5f92a951{display:flex;flex-direction:column;column-gap:10px;row-gap:10px;}.gb-container-ca753a51{width:35%;display:flex;justify-content:flex-end;}.gb-container-41c5908c{max-width:400px;display:flex;flex-direction:column;align-items:center;row-gap:25px;}.gb-container-bfce3935{padding-top:30px;}.gb-container-34a93014{background-color:var(--black);}.gb-container-acc6f69d{text-align:center;padding-top:180px;padding-bottom:200px;}.gb-container-48651ff3{color:var(--base-3);}.gb-container-3f6c918f{display:flex;flex-direction:column;column-gap:91px;row-gap:91px;}.gb-container-0909e14f{display:flex;align-items:flex-start;justify-content:space-between;margin-top:152px;}.gb-container-d595b680{width:100%;max-width:1024px;display:flex;flex-direction:column;column-gap:91px;row-gap:91px;}.gb-container-dd95fa50{width:20%;flex-direction:column;align-items:flex-end;text-align:right;}.gb-container-f5575bf1{display:flex;margin-top:0px;margin-bottom:200px;}.gb-container-aee6db0d{width:100%;max-width:1140px;display:flex;flex-direction:column;row-gap:35px;}.gb-container-b4d79afd{display:flex;flex-direction:column;column-gap:40px;row-gap:40px;}.gb-container-aed91c31{padding-bottom:100px;}.gb-container-d192467c{display:flex;flex-wrap:wrap;justify-content:center;column-gap:10px;row-gap:20px;padding-right:0px;padding-left:0px;}h1.gb-headline-23ca9d75{color:var(--blue);}h2.gb-headline-471639ed{width:100%;font-weight:700;margin-bottom:10px;}p.gb-headline-e369b354{margin-bottom:0px;}h2.gb-headline-177f200c{font-size:clamp(24px, 2vw, 60px);}h2.gb-headline-71e1fb2b{font-size:clamp(24px, 2vw, 60px);}h2.gb-headline-579835ee{font-size:clamp(24px, 2vw, 60px);}h2.gb-headline-dd0bd9a3{font-size:clamp(24px, 2vw, 60px);}h2.gb-headline-d09d3152{font-size:clamp(24px, 2vw, 60px);}h2.gb-headline-bc762a90{text-align:center;margin-bottom:50px;color:var(--base-3);}h6.gb-headline-8a8ecf28{text-align:center;margin-bottom:0px;}p.gb-headline-72c7ff19{text-align:center;margin-bottom:o;}h2.gb-headline-e170b6da{margin-bottom:0px;}h5.gb-headline-ef2cabe3{margin-bottom:0px;}.gb-accordion__item:not(.gb-accordion__item-open) > .gb-button .gb-accordion__icon-open{display:none;}.gb-accordion__item.gb-accordion__item-open > .gb-button .gb-accordion__icon{display:none;}.gb-button-c224cbf8{display:inline-flex;align-items:center;column-gap:0.5em;padding:0;border:0px solid;text-decoration:none;}.gb-button-c224cbf8 .gb-icon{line-height:0;}.gb-button-c224cbf8 .gb-icon svg{width:38px;height:38px;fill:currentColor;}.gb-block-image-3d99741c{margin-bottom:50px;text-align:center;}.gb-image-3d99741c{vertical-align:middle;}.gb-image-21d1b87f{width:38px;height:38px;vertical-align:middle;}@media (min-width: 1025px) {.gb-container-3d8d4053{display:none !important;}}@media (max-width: 1024px) {.gb-container-0ad1dc09{height:auto;min-height:auto;max-height:auto;display:flex;align-items:flex-start;margin-top:200px;}.gb-container-0fecaaf9{display:flex;flex-direction:column;align-items:flex-start;column-gap:0px;row-gap:0px;padding-bottom:0%;}.gb-container-90b40237{display:flex;flex-direction:column;align-items:flex-start;column-gap:0px;row-gap:0px;}.gb-container-80e997bd{width:90%;flex-grow:1;}.gb-grid-wrapper > .gb-grid-column-80e997bd{width:90%;flex-grow:1;}.gb-container-e9c92db4{width:90%;padding-bottom:10px;}.gb-grid-wrapper > .gb-grid-column-e9c92db4{width:90%;}.gb-container-1e4eeab2{padding-top:70px;padding-bottom:70px;border-top-left-radius:50px;border-top-right-radius:50px;}.gb-container-ffb183db{padding-top:30px;}.gb-container-f8a05714{display:flex;flex-direction:column;row-gap:60px;}.gb-container-5bf8844a{width:100%;flex-direction:column;}.gb-grid-wrapper > .gb-grid-column-5bf8844a{width:100%;}.gb-container-ca753a51{width:100%;display:flex;justify-content:center;margin-bottom:60px;}.gb-grid-wrapper > .gb-grid-column-ca753a51{width:100%;}.gb-container-acc6f69d{padding-top:100px;padding-bottom:120px;}.gb-container-3f6c918f{column-gap:45px;row-gap:45px;}.gb-container-0909e14f{margin-top:80px;}.gb-container-d595b680{column-gap:45px;row-gap:45px;}.gb-container-f5575bf1{margin-bottom:100px;}.gb-container-aee6db0d{column-gap:45px;row-gap:45px;}.gb-container-b4d79afd{column-gap:20px;row-gap:20px;}h2.gb-headline-bc762a90{margin-bottom:25px;}h2.gb-headline-e170b6da{margin-bottom:0px;}h5.gb-headline-ef2cabe3{margin-bottom:0px;}.gb-block-image-3d99741c{margin-bottom:25px;}.gb-block-image-21d1b87f{text-align:right;}}@media (max-width: 1024px) and (min-width: 768px) {.gb-container-3d8d4053{display:none !important;}}@media (max-width: 767px) {.gb-container-0ad1dc09{display:flex;align-items:flex-start;margin-top:200px;}.gb-container-0fecaaf9{display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-end;padding-bottom:0%;}.gb-container-90b40237{display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-end;}.gb-container-80e997bd{width:100%;flex-grow:0;flex-shrink:1;flex-basis:0px;}.gb-grid-wrapper > .gb-grid-column-80e997bd{width:100%;flex-grow:0;flex-shrink:1;flex-basis:0px;}.gb-container-e9c92db4{width:100%;row-gap:20px;flex-grow:0;flex-shrink:1;}.gb-grid-wrapper > .gb-grid-column-e9c92db4{width:100%;flex-grow:0;flex-shrink:1;}.gb-container-1e4eeab2{padding-top:30px;padding-bottom:30px;border-top-left-radius:30px;border-top-right-radius:30px;}.gb-container-3d8d4053{flex-direction:column;column-gap:0px;row-gap:0px;display:none !important;}.gb-container-f9573069{display:none !important;}.gb-container-ffb183db{padding-top:10px;}.gb-container-f8a05714{row-gap:60px;}.gb-container-acc6f69d{padding-top:50px;padding-bottom:50px;}.gb-container-0909e14f{flex-direction:column;}.gb-container-d595b680{width:100%;}.gb-grid-wrapper > .gb-grid-column-d595b680{width:100%;}.gb-container-e4ac0d48{width:100%;}.gb-grid-wrapper > .gb-grid-column-e4ac0d48{width:100%;}.gb-container-dd95fa50{display:none !important;}.gb-container-aee6db0d{width:100%;}.gb-grid-wrapper > .gb-grid-column-aee6db0d{width:100%;}p.gb-headline-e21f6ae5{margin-bottom:0px;}p.gb-headline-e369b354{margin-bottom:0px;}h2.gb-headline-bc762a90{font-size:28px;}h2.gb-headline-e170b6da{text-align:left;}.gb-image-21d1b87f{width:50px;}}:root{--gb-container-width:3000px;}.gb-container .wp-block-image img{vertical-align:middle;}.gb-grid-wrapper .wp-block-image{margin-bottom:0;}.gb-highlight{background:none;}.gb-shape{line-height:0;}.gb-container-link{position:absolute;top:0;right:0;bottom:0;left:0;z-index:99;}

#consultation{row-gap:0 !important;}
#consultation .gb-container-aee6db0d{row-gap:0 !important;}
#consultation p.wp-block-paragraph{margin-bottom:60px !important;}
#consultation h5.gb-headline-ef2cabe3{margin-bottom:16px !important;}
#consultation .screen-reader-response{margin:0 !important;display:none !important;}
#consultation #interest-selector{margin-top:0 !important;}
</style>
@endpush

@section('content')
<section id="post-293" class="dynamic-content-template post-293 service type-service status-publish hentry"><div class="gb-container gb-container-926373ce">
<div class="gb-container gb-container-d611241f">
<div class="dynamic-entry-content"><div class="gb-container gb-container-3eb03c56" id="Hero-Section">
    <style>
        .heroBg.service-hero-section {
            position: relative;
            width: 100%;
            min-height: 600px;
            height:100%;
            
            overflow: hidden;
            background: black;
            display: flex;
            flex-wrap: wrap;
        }

        .service-hero-section.heroBg {
            
        }

        @media(max-width:992px) {
            .service-hero-section.heroBg {
                display: none !important;
            }

            .services-hero-section-content#heroOverlay {
                position: relative !important;
                background: #000 !important;
            }

            .services-hero-section-content#heroOverlay .herooverlay-inner {
                margin: 0;
                padding-top: 200px;
                padding-bottom: 75px;
                height: auto;
                max-height: max-content;
                min-height: auto;
            }

        }

        #heroOverlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background-image: linear-gradient(rgba(0, 0, 0, 0), rgba(0, 0, 0, 0), black);
        }

        .tile {
            position: relative;
            width: 100px;
            
            height: 100px;
            
            background: black;
        }

        .tile img {
            width: 100px;
            height: 100px;
            opacity: 0;
            transform: scale(0);
            transition: opacity 2s, transform 2s;
        }

        .tile:hover img {
            opacity: 1;
            transform: scale(1);
            transition: opacity 0.5s, transform 0.5s;
            
        }

        .trail {
            position: absolute;
            width: 50px;
            
            height: 50px;
            
            pointer-events: none;
            
        }

        .trail img {
            width: 50px;
            height: 50px;
            opacity: 1;
            transform: scale(1);
            transition: opacity 2s, transform 2s;
        }

        .trail.fade-out img {
            opacity: 0;
            transform: scale(0);
        }
    </style>

    <div class="heroBg service-hero-section" id="heroBg"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const heroBg = document.getElementById('heroBg');
            const imagePaths = [
                'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png',
                'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-blue.png',
                'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-purple.png',
                'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-lightblue.png'
            ];
            const tileSize = 100; 
            const trailSize = 50; 
            let lastTrailTime = 0;
            const trailInterval = 100; 

            function createTile(imagePath) {
                const tile = document.createElement('div');
                tile.className = 'tile';
                const img = document.createElement('img');
                img.src = imagePath;
                tile.appendChild(img);
                tile.addEventListener('mouseenter', function() {
                    img.style.opacity = 1;
                    img.style.transform = 'scale(1)';
                    img.style.transition = 'opacity 0.5s, transform 0.5s';
                });
                tile.addEventListener('mouseleave', function() {
                    img.style.opacity = 0;
                    img.style.transform = 'scale(0)';
                    img.style.transition = 'opacity 2s, transform 2s';
                });
                return tile;
            }

            function populateTiles() {
                const rows = Math.ceil(heroBg.offsetHeight / tileSize);
                const cols = Math.ceil(heroBg.offsetWidth / tileSize);
                for (let row = 0; row < rows; row++) {
                    for (let col = 0; col < cols; col++) {
                        const imagePath = imagePaths[Math.floor(Math.random() * imagePaths.length)];
                        const tile = createTile(imagePath);
                        heroBg.appendChild(tile);
                    }
                }
            }

            function createTrailImage(imagePath, x, y) {
                const trail = document.createElement('div');
                trail.className = 'trail';
                trail.style.left = `${x - trailSize / 2}px`; 
                trail.style.top = `${y - trailSize / 2}px`; 

                const img = document.createElement('img');
                img.src = imagePath;
                trail.appendChild(img);
                heroBg.appendChild(trail);

                
                setTimeout(() => {
                    trail.classList.add('fade-out');
                    
                    img.addEventListener('transitionend', () => {
                        trail.remove();
                    });
                }, 100);

                return trail;
            }

            function handleMouseMove(event) {
                const now = Date.now();
                if (now - lastTrailTime > trailInterval) {
                    const x = event.clientX;
                    const y = event.clientY;
                    const imagePath = imagePaths[Math.floor(Math.random() * imagePaths.length)];
                    createTrailImage(imagePath, x, y);
                    lastTrailTime = now;
                }
            }

            populateTiles();
            window.addEventListener('resize', function() {
                heroBg.innerHTML = ''; 
                populateTiles();
            });

            heroBg.addEventListener('mousemove', handleMouseMove);
        });
    </script>



<div class="gb-container gb-container-e444b719 services-hero-section-content" id="heroOverlay" data-aos="fade-up">
<div class="gb-container gb-container-0ad1dc09 herooverlay-inner container bg-transparent">
<div class="gb-container gb-container-0fecaaf9">

<h1 class="gb-headline gb-headline-23ca9d75 gb-headline-text secondary-heading-top">Web Development in London</h1>


<div class="gb-container gb-container-90b40237">
<div class="gb-container gb-container-80e997bd">

<h2 class="gb-headline gb-headline-471639ed gb-headline-text text-white secondary-heading">Custom Software Development</h2>

</div>

<div class="gb-container gb-container-e9c92db4">

<p class="gb-headline gb-headline-e21f6ae5 gb-headline-text text-white secondary-subheading">We&#8217;re your strategic partner in building exceptional digital experiences. Whether you need a full-stack web application, a mobile app that makes waves, a complete platform overhaul, middleware magic, API integrations that actually integrate, or any other custom software tool your business needs– we&#8217;ve got the expertise and the passion to bring your vision to life.</p>



<p class="gb-headline gb-headline-e369b354 gb-headline-text text-white secondary-subheading">We sweat the details. &nbsp;A robust back-end powered by dependable technology meets a pixel-perfect front-end design. Form + function. We don&#8217;t just write code: we immerse ourselves in your business operations, transforming your processes into streamlined, maintainable software solutions that deliver tangible results.</p>

</div>
</div>
</div>
</div>
</div>
</div>

<div class="gb-container gb-container-54217326" id="clients_logo">
        <div class="slider left-right">
            <div class="slide-track left-right">
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-surepay.png" alt="Web Design in London. Hosting &amp; Maintenance">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-lloyds.png" alt="Market Research. Fractional Marketing">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-skyservice.png" alt="Skyservice. Web Development in London. Hosting &amp; Maintenance">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-markets.png" alt="Pay Per Click. Fractional Marketing. Market Research">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ipsx.png" alt="IPSX">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-lexis-nexis.png" alt="Lexis Nexis">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-surepay.png" alt="Web Design in London. Hosting &amp; Maintenance">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-lloyds.png" alt="Market Research. Fractional Marketing">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-skyservice.png" alt="Skyservice. Web Development in London. Hosting &amp; Maintenance">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-markets.png" alt="Pay Per Click. Fractional Marketing. Market Research">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ipsx.png" alt="IPSX">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-lexis-nexis.png" alt="Lexis Nexis">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-surepay.png" alt="Web Design in London. Hosting &amp; Maintenance">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-lloyds.png" alt="Market Research. Fractional Marketing">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-skyservice.png" alt="Skyservice. Web Development in London. Hosting &amp; Maintenance">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-markets.png" alt="Pay Per Click. Fractional Marketing. Market Research">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ipsx.png" alt="IPSX">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-lexis-nexis.png" alt="Lexis Nexis">
                            </div>
                            </div>
        </div>
        <style>
            .slider {
                height: 60px;
                position: relative;
                width: 100%;
                display: grid;
                place-items: center;
                overflow: hidden;
                background-color: #000;
            }

            .slider::before,
            .slider::after {
                position: absolute;
                background-image: linear-gradient(to right, rgb(0 0 0) 0%, rgb(0 0 0 / 0%) 100%);
                content: '';
                height: 100%;
                width: 20%;
                z-index: 2;
                pointer-events: none;
            }

            .slider::before {
                left: 0;
                top: 0;
            }

            .slider::after {
                right: 0;
                top: 0;
                transform: rotateZ(180deg);
            }

            

            .slide-track {
                width: calc(225px * 20);
                display: flex;
                animation: scroll 30s linear infinite;
                justify-content: space-between;
            }

            

            .slide {
                width: 150px;
                height: 60px;
                display: grid;
                place-items: center;
                transition: 0.75s;
                cursor: pointer;
            }

            .slider img {
                width: 90px;
            }

            @keyframes scroll {
                0% {
                    transform: translateX(0px);
                }

                100% {
                    transform: translateX(calc(-225px * 10));
                }
            }

            @keyframes scroll2 {
                0% {
                    transform: translateX(0px);
                }

                100% {
                    transform: translateX(calc(-225px * 10));
                }
            }

            @media screen and (max-width: 768px) {
                .slide-track {
                    width: calc(120px * 20);
                }

                

                .slide {
                    width: 120px;
                }

                @keyframes scroll {
                    0% {
                        transform: translateX(0px);
                    }

                    100% {
                        transform: translateX(calc(-120px * 10));
                    }
                }

                @keyframes scroll2 {
                    0% {
                        transform: translateX(0px);
                    }

                    100% {
                        transform: translateX(calc(-120px * 10));
                    }
                }
            }

            .slider.left-right {
                transform: rotate(180deg);
            }

            .slider.left-right img {
                transform: rotate(180deg);
            }
        </style>


</div>

<div class="gb-container gb-container-bfd6d8f3" id="work-section">
<div class="gb-container gb-container-1e4eeab2">
<div class="gb-container gb-container-d7007607 container">
<div class="gb-container gb-container-3d8d4053">
<div class="gb-container gb-container-a3edfb38" data-aos="fade-down">
<div class="gb-container gb-container-49c6352f btn-group">
    @foreach ($navServices as $service)
    <div class=" ">
        <a href="{{ url('/services/' . $service->slug) }}">
            <div class="btn-group-item service-button-{{ $service->id }}"
                 style="border-color: #f735f5;"
                 onmouseover="this.style.backgroundColor='#f735f5'; this.style.color='#fff';"
                 onmouseout="this.style.backgroundColor=''; this.style.color='var(--black)';">
				                <p>{{ $service->name }}</p>
				            </div>
        </a>
    </div>
    @endforeach


</div>
</div>

<div class="gb-container gb-container-088d9346" data-aos="fade-up">

<span class="gb-button gb-button-c224cbf8 btn-primary"><span class="gb-icon"><svg fill="none" viewBox="0 0 61 61" height="61" width="61" xmlns="http://www.w3.org/2000/svg"> <path fill="black" d="M-3.86524e-06 56C1.52956e-06 58.7614 2.23858 61 5 61L50 61C52.7614 61 55 58.7614 55 56C55 53.2386 52.7614 51 50 51H10V11C10 8.23858 7.76142 6 5 6C2.23858 6 -1.16784e-06 8.23858 -1.16784e-06 11L-3.86524e-06 56ZM53.4645 0.464466L1.46446 52.4645L8.53553 59.5355L60.5355 7.53553L53.4645 0.464466Z"></path> </svg></span></span>

</div>
</div>
</div>

<div class="gb-container gb-container-f9573069 container" id="work-grid" data-aos="zoom-out">
<div class="gb-container gb-container-9459dfef">
<div class="gb-container gb-container-ffb183db">
    <style>
    .animated-box {
        width: 100%;
        height: 700px;
        background-color: #ffffff;
        border-radius: 45px;
        overflow: hidden;
        position: relative;
        transition: border-radius 0.5s ease, background-color 0.5s ease;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .animated-box:hover {
        border-radius: 150px;
        background-color: #000000;
    }

    @media (max-height:768px){
        .animated-box {
            height: 560px;
        }
        .animated-box:hover {
            border-radius: 75px;
            background-color: #000000;
        }
    }

    .block-container {
        position: absolute;
        top: -2500px;
        left: -2500px;
        width: 5000px;
        height: 5500px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        padding: 10px;
        box-sizing: border-box;
        transform: rotate(45deg);
        transform-origin: center center;
    }

    .block {
        background-color: #f6f6f6;
        border-radius: 15px;
        height: 400px;
        overflow: hidden;
        animation: move-up 86s linear infinite;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        font-family: monospace;
        font-size: 24px;
        padding: 10px;
        box-sizing: border-box;
        white-space: pre-wrap;
    }

    @keyframes move-up {
        0%   { transform: translateY(0); }
        100% { transform: translateY(-2500px); }
    }

    .loading-bar-container {
        position: absolute;
        width: 80%;
        height: 20px;
        background-color: #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
        display: none;
    }

    .loading-bar {
        height: 100%;
        width: 0;
        background-color: #FF26F7;
        transition: width 0.3s ease;
    }

    .our_work_animation-loading-screen {
        display: flex;
        justify-content: center;
        align-items: center;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8);
        z-index: 10;
    }

    .typing-text-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 48px;
        color: #FF26F7;
        font-family: monospace;
        white-space: nowrap;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .typing-text-container {
            font-size: 34px;
            white-space: normal;
            padding: 0 20px;
        }
    }

    .typing-text {
        display: inline;
        border-right: .15em solid #FF26F7;
        animation: blink-caret .75s step-end infinite;
    }

    @keyframes blink-caret {
        from, to { border-color: transparent }
        50%      { border-color: #FF26F7; }
    }
</style>

<div class="animated-box" id="animated-box">
    <div class="block-container" id="block-container">
        
    </div>

    <div class="our_work_animation-loading-screen" id="loading-screen">
        <div class="loading-bar-container">
            <div class="loading-bar" id="loading-bar"></div>
        </div>
    </div>

    <div class="typing-text-container">
        <span class="typing-text" id="typing-text"></span>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const blockContainer = document.getElementById('block-container');
        const loadingScreen = document.getElementById('loading-screen');
        const typingTextElement = document.getElementById('typing-text');
        const typingSpeed = 50;
        const delayBetweenTexts = 1000;

        const codeSnippets = [
`def fibonacci(n):
    a, b = 0, 1
    while a < n:
        print(a, end=' ')
        a, b = b, a + b
    print()
fibonacci(1000)`,
`for i in range(1, 21):
    print(i, end=' ')`,
`def greet(name):
    return f"Hello, {name}!"

print(greet("Alice"))
print(greet("Bob"))`,
`import numpy as np
arr = np.array([1, 2, 3, 4, 5])
print(arr)`,
`# Python program to add two numbers
num1 = 3
num2 = 5

sum = num1 + num2
print(f'The sum of {num1} and {num2} is {sum}')
print('Addition complete.')`
        ];

        function typeCode(element, code) {
            let index = 0;
            function type() {
                if (index < code.length) {
                    element.innerHTML += code[index++] === '\n' ? '<br>' : code[index - 1];
                    setTimeout(type, typingSpeed);
                } else {
                    setTimeout(() => {
                        element.innerHTML = '';
                        const newSnippet = codeSnippets[Math.floor(Math.random() * codeSnippets.length)];
                        typeCode(element, newSnippet);
                    }, delayBetweenTexts);
                }
            }
            type();
        }

        function createBlock() {
            const block = document.createElement('div');
            block.className = 'block';
            blockContainer.appendChild(block);
            const randomSnippet = codeSnippets[Math.floor(Math.random() * codeSnippets.length)];
            typeCode(block, randomSnippet);
        }

        function fillContainer() {
            const containerHeight = 5500;
            const blockHeight = 420;
            const rowsNeeded = Math.ceil(containerHeight / blockHeight);
            const blocksPerRow = Math.ceil(5000 / (300 + 20));

            for (let i = 0; i < rowsNeeded * blocksPerRow; i++) {
                createBlock();
            }
        }

        function typeText() {
            const texts = [
                "React Rockstars",
                "Python Practitioners",
                "WordPress Wizards",
                "PHP Pros",
                "Java Junkies",
                "iOS Implementers",
                "Android Architects",
                "Node.js Ninjas",
            ];
            let currentIndex = 0;
            let currentText = texts[currentIndex];
            const typingSpeed = 100;
            const deletingSpeed = 50;
            const delayBetweenTexts = 1000;
            let isDeleting = false;
            let charIndex = 0;

            function type() {
                if (isDeleting) {
                    typingTextElement.innerHTML = currentText.substring(0, charIndex - 1);
                    charIndex--;
                    if (charIndex === 0) {
                        isDeleting = false;
                        currentIndex = (currentIndex + 1) % texts.length;
                        currentText = texts[currentIndex];
                        setTimeout(type, delayBetweenTexts);
                    } else {
                        setTimeout(type, deletingSpeed);
                    }
                } else {
                    typingTextElement.innerHTML = currentText.substring(0, charIndex + 1);
                    charIndex++;
                    if (charIndex === currentText.length) {
                        isDeleting = true;
                        setTimeout(type, delayBetweenTexts);
                    } else {
                        setTimeout(type, typingSpeed);
                    }
                }
            }

            type();
        }

        fillContainer();
        typeText();
        loadingScreen.style.display = 'none';
    });
</script>


</div>
</div>
</div>
</div>
</div>

<div class="gb-container gb-container-822f64e7 list_wrapper">
<div class="gb-container gb-container-24b71812 container">
<div class="gb-container gb-container-f8a05714">
<div class="gb-container gb-container-5bf8844a" data-aos="fade-up">
<div class="gb-container gb-container-aaceaa1c">

<h2 class="gb-headline gb-headline-177f200c gb-headline-text">Our Approach</h2>


<div class="gb-container gb-container-b331698d">

<p class="gb-headline gb-headline-3c427cac gb-headline-text"><strong>Custom-Built Applications:&nbsp;</strong> We believe in bespoke solutions, not cookie-cutter code. Your software is meticulously crafted from the ground up to integrate seamlessly with your existing systems and workflows.</p>



<p class="gb-headline gb-headline-00401f1d gb-headline-text"><strong>Leveraging Technology for Efficiency:&nbsp;</strong> Our deep expertise in technology platforms and off-the-shelf components allows us to build cost-effective solutions that blend custom features with pre-built functionality for maximum impact.</p>

</div>
</div>

<div class="gb-container gb-container-b57539a5">

<h2 class="gb-headline gb-headline-71e1fb2b gb-headline-text">Legacy Application Redesign</h2>



<p class="gb-headline gb-headline-2ed48479 gb-headline-text">Outdated systems shouldn&#8217;t hold you back. We breathe new life into legacy applications, migrating them to newer platforms, refactoring code, and optimizing their architecture for extended use and continued relevance to your evolving business.</p>

</div>

<div class="gb-container gb-container-977967d1">

<h2 class="gb-headline gb-headline-579835ee gb-headline-text">Software Maintenance and Support Services</h2>


<div class="gb-container gb-container-f51caaab">

<p class="gb-headline gb-headline-a10b2f19 gb-headline-text">Your applications should always run smoothly. We provide comprehensive <a href="{{ url('/services/careplans') }}" data-type="service" data-id="608">maintenance and support </a>services to ensure your software remains stable, secure, high-performing, and continues to meet your evolving needs.</p>



<ul class="wp-block-list content-ul">
<li><strong>Secure and Stable Applications:</strong> We offer end-to-end support with 24/7 availability and secure access protocols tailored to your business requirements.</li>



<li><strong>Minimal Downtime: </strong>We employ industry best practices for proactive maintenance, minimizing downtime and maximizing efficiency so your business keeps running like clockwork.</li>



<li><strong>High Performance: </strong>We meticulously evaluate and optimize your software&#8217;s performance to ensure it aligns with your business needs and operates at peak levels.</li>
</ul>

</div>
</div>

<div class="gb-container gb-container-1c6d82fb" data-aos="fade-up">

<h2 class="gb-headline gb-headline-dd0bd9a3 gb-headline-text">Project Management and Collaboration</h2>


<div class="gb-container gb-container-e0980c76">

<p class="gb-headline gb-headline-32b16167 gb-headline-text">Transparency and collaboration are at the heart of our ethos. &nbsp;We are committed to agile working, which keeps us flexible and adaptable, allowing us to respond to changing needs and deliver high-quality results quickly and efficiently.</p>



<ul class="wp-block-list content-ul">
<li><strong>Agile Development: </strong>This iterative approach ensures we respond to evolving requirements and incorporate your feedback throughout the development cycle.</li>



<li><strong>DevOps and Automation: </strong>We streamline workflows and enhance collaboration by integrating development and operations with powerful automation tools. This approach increases deployment frequency and reliability, getting your solutions to market faster.</li>



<li><strong>Collaborative Development Environments:</strong> We foster a collaborative workspace where your <a href="{{ url('/exploring-fractional-marketing-strategies-for-london-based-businesses-an-overview') }}" data-type="link" data-id="https://www.blueflamingo.co.uk/exploring-fractional-marketing-strategies-for-london-based-businesses-an-overview/">team and our developers</a> work together seamlessly, ensuring shared goals, and a unified vision for project success.</li>
</ul>

</div>
</div>

<div class="gb-container gb-container-5f92a951" data-aos="fade-up">

<h2 class="gb-headline gb-headline-d09d3152 gb-headline-text">Infrastructure</h2>


<div class="gb-container gb-container-5f6d9475">

<p class="gb-headline gb-headline-d30c82fe gb-headline-text">Robust infrastructure is the backbone of modern applications. We provide cutting-edge solutions to ensure your software is secure, scalable, and resilient.</p>



<ul class="wp-block-list content-ul">
<li><strong>Modern Cloud Infrastructure</strong>: We utilize state-of-the-art<a href="https://kinsta.com/docs/database-hosting/" data-type="link" data-id="https://kinsta.com/docs/database-hosting/" target="_blank" rel="noreferrer noopener"> cloud hosting</a> so that your applications are fast, reliable, and can easily scale as your business grows. We prioritize high availability and disaster recovery to protect your business continuity.</li>



<li><strong>Scalable Service Mesh Architecture:</strong> Our expertise in scalable service mesh micro-service architecture allows us to design adaptable systems that support seamless communication between microservices, enhancing both performance and reliability.</li>
</ul>

</div>
</div>
</div>

<div class="gb-container gb-container-ca753a51">
<div class="gb-container gb-container-41c5908c">
    <div class="work-grid-container">
        <div class="work-grid-column column_1">
            <h2 style="text-align: center;">Case Studies</h2>
                                <a href="{{ url('/portfolio/ipsx') }}" class="work-grid-item work_1631">
                        <div class="animated-box-home" id="animated-box-1631" style="background-color: ;">
                            <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/ipsx-background.webp');"></div>
                            <div class="block-container-home" id="block-container-1631">
                                
                            </div>
                                                            <div class="popup-image" id="popup-image-1631" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/ipsx-lead-screen.webp');"></div>
                                                        <a href="{{ url('/portfolio/ipsx') }}" class="center-button-home">View Project</a>
                        </div>
                        <div>
                            <h4 class="card-heading text-center">IPSX</h4>
                            <p class="card-description text-center">Learn how we built the digital assets and infrastructure for the first regulated property exchange</p>
                        </div>
                    </a>
                    </div>
    </div>


    <style>
        .animated-box-services {
            width: 400px;
            height: 550px;
            background-color: #7A2DFF;
            overflow: hidden;
            position: relative;
            transition: border-radius 0.5s ease, background-color 0.5s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 45px;
        }

        .background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-size: cover;
            background-position: left center;
            background-repeat: no-repeat;
            filter: blur(10px);
            
            transition: background-position 12s linear, filter 1s ease;
            !important
            
        }

        .animated-box-home:hover .background {
            background-position: right center;
            filter: blur(0px) !important;
            
        }

        .animated-box-services:hover {
            border-radius: 150px;
        }

        .work-grid-container .work-grid-column {
            width: 400px !important;
        }
        .work-grid-container .card-description {
            margin-bottom:50px;
        }
        

        .block-container-services {
            position: absolute;
            top: -1500px;
            left: -1500px;
            width: 4000px;
            height: 3000px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 10px;
            box-sizing: border-box;
            transform: rotate(45deg);
            transform-origin: center center;
            transition: transform 0.5s ease, filter 0.5s ease;

        }

        .block-container-services {
            filter: blur(10px);
        }

        .animated-box-services:hover .block-container-services {
            filter: blur(0);
            animation: move-up-diagonal 86s linear infinite;
        }

        .animated-box-services:hover .popup-image {
            opacity: 0;
        }


        .block-services {
            background-color: #cccccc;
            border-radius: 15px;
            height: 400px;
            overflow: hidden;
            position: relative;
        }

        .block-services img {
            width: 100%;
        }

        .animated-box-services:hover .block-container-services {
            animation: move-up-diagonal 86s linear infinite;
        }

        .loading-bar-container-services {
            position: absolute;
            width: 80%;
            height: 20px;
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }

        .loading-bar-services {
            height: 100%;
            width: 0;
            background-color: #FF26F7;
            transition: width 0.3s ease;
        }

        .loading-screen-services {
            display: flex;
            justify-content: center;
            align-items: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            z-index: 10;
        }

        .center-button-work {
            opacity: 1;
            position: absolute;
            bottom: 20px;
            background-color: #FF26F7;
            color: white;
            border: none;
            text-decoration: none;
            align-items: center;
            border-radius: 50px;
            border: 2px solid var(--pink);
            color: var(--white, #fff);
            display: flex;
            flex-grow: 1;
            flex-shrink: 0;
            font-family: Oxygen;
            font-size: 16px;
            font-weight: normal;
            justify-content: center;
            max-height: 50px;
            padding: 20px 40px;
            text-align: center;
        }

        .center-button-work:hover {

            background-color: #fff !important;
            color: var(--pink);

        }

        .work-grid-container {
            display: flex;
            gap: 60px;
        }

        .card-heading {
            margin-top: 30px;
            margin-bottom: 10px;
        }

        @media(max-width:800px) {
            .work-grid-container {
                gap: 25px;
            }
        }

        @media(max-width:660px) {
            
            .work-grid-container {
                flex-direction: column;
            }

            .card-heading {
                margin-top: 15px;
                font-size: 22px;
            }

            .work-grid-column {
                gap: 15px;
            }
            
        }

        .work-grid-column {
            display: flex;
            flex-direction: column;
            gap: 40px;
            width: 100%;
        }

        .work-grid-column.column_2 {
            margin-top: 20%;
        }

        .work-grid-item img {
            min-width: 100%;
            background: gray;
            border-radius: 15px;
        }

        .work-grid-item p {
            margin-top: 10px;
            font-size: 16px;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {


            .animated-box-services {
                width: 300px;
                height: 450px;
                margin: auto;
            }

            .block-container-services {
                width: 3000px;
                height: 3000px;
                top: -1250px;
                left: -1250px;
            }

            .block-services {
                height: 300px;
            }
            .work-grid-container .work-grid-column {
                width: 300px !important;
            }
        }

        @keyframes move-up-diagonal {
            0% {
                transform: translate(0, 0) rotate(45deg);
            }

            100% {
                transform: translate(-2000px, -2000px) rotate(45deg);
            }
        }
    </style>





</div>
</div>
</div>
</div>
</div>

<div class="gb-container gb-container-bfce3935 list_wrapper">
<div class="gb-container gb-container-34a93014">
<div class="gb-container gb-container-acc6f69d container" data-aos="fade-up">

<figure class="gb-block-image gb-block-image-3d99741c"><img loading="lazy" decoding="async" width="74" height="64" class="gb-image gb-image-3d99741c" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/unnamed-file.png" alt="" title="“"/></figure>



<div style="height:0px" aria-hidden="true" class="wp-block-spacer"></div>



<h2 class="gb-headline gb-headline-bc762a90 gb-headline-text">&nbsp;We were very pleased to work with Blue Flamingo in the delivery of our website. It is fundamental to our business success that the website is robust and provides accurate data.</h2>


<div class="gb-container gb-container-48651ff3">

<h6 class="gb-headline gb-headline-8a8ecf28 gb-headline-text">David Beevers</h6>



<p class="gb-headline gb-headline-72c7ff19 gb-headline-text">Head of operations, IPSX</p>



<figure class="wp-block-image size-full is-resized"><img loading="lazy" decoding="async" width="300" height="90" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ipsx.png" alt="IPSX" class="wp-image-422" style="width:150px"/></figure>

</div>
</div>
</div>

<div class="gb-container gb-container-3f6c918f container" id="consultation">
<div class="gb-container gb-container-0909e14f" data-aos="fade-up">
<div class="gb-container gb-container-d595b680">
<div class="gb-container gb-container-e4ac0d48">

<h2 class="gb-headline gb-headline-e170b6da gb-headline-text sub-heading-font-size">Schedule a consultation</h2>



<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>



<h3 class="wp-block-heading">What happens next?<strong> </strong></h3>



<p class="wp-block-paragraph">Once you submit the form below one of our experts will contact you to set up a meeting to clarify your requirements and build a quote. <br>We can sign an NDA if you need us to.</p>

</div>
</div>

</div>

<div class="gb-container gb-container-f5575bf1" data-aos="fade-up">
<div class="gb-container gb-container-aee6db0d">
<div class="gb-container gb-container-b4d79afd">

<h5 class="gb-headline gb-headline-ef2cabe3 gb-headline-text">I’m interested in:</h5>

</div>

<div class="gb-container gb-container-f8deaf2f contact-main-form">

<div class="wpcf7 no-js" id="wpcf7-f2852-p293-o1" lang="en-US" dir="ltr" data-wpcf7-id="2852">
<div class="screen-reader-response"><p role="status" aria-live="polite" aria-atomic="true"></p> <ul></ul></div>
<form action="{{ route('contact.submit') }}" method="POST" class="wpcf7-form init" aria-label="Contact form">
@csrf
@include('front.partials.interest-selector')
<div class="half-width-wrapper">
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="first-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="First Name*" value="" type="text" name="first-name" /></span>
		</p>
	</div>
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="last-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Last Name*" value="" type="text" name="last-name" /></span>
		</p>
	</div>
</div>
<div class="half-width-wrapper">
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="your-phone"><input size="40" maxlength="20" pattern="[0-9+\-\s()]+" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" aria-required="true" aria-invalid="false" placeholder="Phone Number*" value="" type="tel" name="your-phone" /></span>
		</p>
	</div>
	<div class="half-width">
		<p><span class="wpcf7-form-control-wrap" data-name="your-company"><input size="40" maxlength="255" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Company / Website" value="" type="text" name="your-company" /></span>
		</p>
	</div>
</div>
<div class="half-width-wrapper">
	<div class="half-width" style="width:100%">
		<p><span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Email*" value="" type="email" name="your-email" /></span>
		</p>
	</div>
</div>
<p><span class="wpcf7-form-control-wrap" data-name="your-message"><textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Message" name="your-message"></textarea></span>
</p>
<div class="width-wrapper">
	<div class="check-width">
		<p><span class="wpcf7-form-control-wrap" data-name="your-consent"><span class="wpcf7-form-control wpcf7-checkbox wpcf7-validates-as-required"><span class="wpcf7-list-item first last"><input type="checkbox" name="your-consent[]" value="I understand that Blue Flamingo will securely hold my data in accordance with their privacy policy." /><span class="wpcf7-list-item-label">I understand that Blue Flamingo will securely hold my data in accordance with their privacy policy.</span></span></span></span><br />
		<input class="wpcf7-form-control wpcf7-hidden" value="UK" type="hidden" name="country" />
		</p>
	</div>
	<div class="button-width">
		<p><input class="wpcf7-form-control wpcf7-submit has-spinner" type="submit" value="Submit" />
		</p>
	</div>
</div></form>
</div>


</div>
</div>
</div>
</div>
</div></div>
</div>
</div>

<div class="gb-container gb-container-f876f114 other-services-page" data-aos="fade-up">
<div class="gb-container gb-container-aed91c31 container">

<h2 class="wp-block-heading has-text-align-center">Other services</h2>


<div class="gb-container gb-container-d192467c">
    @foreach ($navServices as $service)
    <div class=" ">
        <a href="{{ url('/services/' . $service->slug) }}">
            <div class="btn-group-item service-button-{{ $service->id }}"
                 style="border-color: #f735f5;"
                 onmouseover="this.style.backgroundColor='#f735f5'; this.style.color='#fff';"
                 onmouseout="this.style.backgroundColor=''; this.style.color='var(--black)';">
				                <p>{{ $service->name }}</p>
				            </div>
        </a>
    </div>
    @endforeach
</div>
</div>
</div></section>

@include('front.partials.feedback-section')

@endsection
