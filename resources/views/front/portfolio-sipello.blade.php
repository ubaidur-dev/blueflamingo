@extends('front.include.app')

@section('title', 'Showcase - Web Design Company in London | Blue Flamingo Solutions')
@section('meta_description', 'Showcase Recent projects from happy clients We see every project through a marketing lens, crafting digital products with the right tools: UI/UX, Website Design, eCommerce, CMS, App Development, and more—driving your success. Work Bridging hardcore software development with dazzling web designs in London, we create user-centric solutions that boost revenue.&hellip;')
@section('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'wp-singular page-template-default page page-id-1492 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover')

@section('content')
<article id="post-1492" class="post-1492 page type-page status-publish" itemtype="https://schema.org/CreativeWork" itemscope>
	<div class="inside-article">
		
		<div class="entry-content" itemprop="text">
			<div class="gb-container gb-container-3eb03c56" id="Hero-Section">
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

<h1 class="gb-headline gb-headline-23ca9d75 gb-headline-text secondary-heading-top h2-to-h1">Showcase</h1>


<div class="gb-container gb-container-0fecaaf9">
<div class="gb-container gb-container-6ff7d3e5">

<h2 class="gb-headline gb-headline-471639ed gb-headline-text text-white secondary-heading">Recent projects from happy clients </h2>

</div>

<div class="gb-container gb-container-9d8cb712">

<p class="gb-headline gb-headline-5dd01baf gb-headline-text text-white secondary-subheading">We see every project through a marketing lens, crafting digital products with the right tools: UI/UX, Website Design, eCommerce, CMS, App Development, and more—driving your success.</p>

</div>
</div>
</div>
</div>
</div>

<div class="gb-container gb-container-54217326 GhostExclude" id="clients_logo">
        <div class="slider left-right">
            <div class="slide-track left-right">
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-idex.png" alt="IDEX">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-glp.png" alt="GLP">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-edi.png" alt="EDI">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-beutal-goodman.png" alt="Beutel and Goodman">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-crosslinx.png" alt="Crosslinx">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ucl.png" alt="UCL">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-idex.png" alt="IDEX">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-glp.png" alt="GLP">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-edi.png" alt="EDI">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-beutal-goodman.png" alt="Beutel and Goodman">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-crosslinx.png" alt="Crosslinx">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ucl.png" alt="UCL">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-idex.png" alt="IDEX">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-glp.png" alt="GLP">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-edi.png" alt="EDI">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-beutal-goodman.png" alt="Beutel and Goodman">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-crosslinx.png" alt="Crosslinx">
                            </div>
                                            <div class="slide logo-item">
                                <img decoding="async" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/logo-ucl.png" alt="UCL">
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

<div class="gb-container gb-container-89a107c6">
<div class="gb-container gb-container-1e4eeab2">
<div class="gb-container gb-container-d7007607 container" data-aos="fade-down">
<div class="gb-container gb-container-3d8d4053">

<h2 class="gb-headline gb-headline-1ce47df0 gb-headline-text sub-heading-font-size">Work</h2>



<p class="gb-headline gb-headline-fef07f2b gb-headline-text" data-aos="fade-down">Bridging hardcore software development with dazzling web designs in London, we create user-centric solutions that boost revenue. Here&#8217;s some of our latest work.</p>

</div>
</div>

<div class="gb-container gb-container-f9573069 container" id="work-grid" data-aos="fade-up">
<div class="gb-container gb-container-9459dfef">

    <div class="work-grid-container">
        
        <div class="work-grid-column column_1">
                        <h3 class="card-heading">GLP</h3>
                <a href="{{ url('/portfolio/glp') }}" class="work-grid-item work_2713">
                
                    <div class="animated-box-home" id="animated-box-2713" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/10/glp-tile-image.webp');"></div>
                        <div class="block-container-home" id="block-container-2713">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/10/glp-lead-screen.webp');"></div>
                                                                        <a href="{{ url('/portfolio/glp') }}" class="center-button-home">View Project</a>
                                                <div class="loading-screen" id="loading-screen-2713">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-2713"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>

                        <h3 class="card-heading">Life and Death Matters</h3>
                <a href="{{ url('/portfolio/life-death-matters') }}" class="work-grid-item work_3916">
                
                    <div class="animated-box-home" id="animated-box-3916" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/tile-background.webp');"></div>
                        <div class="block-container-home" id="block-container-3916">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/lead.webp');"></div>
                                                                        <a href="{{ url('/portfolio/life-death-matters') }}" class="center-button-home">View Project</a>
                                                <div class="loading-screen" id="loading-screen-3916">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-3916"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>

                        <h3 class="card-heading">SurePay</h3>
                <a href="{{ url('/portfolio/surepay') }}" class="work-grid-item work_1861">
                
                    <div class="animated-box-home" id="animated-box-1861" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/05/surepay-background-v2-2.webp');"></div>
                        <div class="block-container-home" id="block-container-1861">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/05/surepay-lead-screen-2.webp');"></div>
                                                                        <a href="{{ url('/portfolio/surepay') }}" class="center-button-home">View Project</a>
                                                <div class="loading-screen" id="loading-screen-1861">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-1861"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>

                        <h3 class="card-heading">I Shot it</h3>
                <a href="{{ url('/portfolio/i-shot-it') }}" class="work-grid-item work_1632">
                
                    <div class="animated-box-home" id="animated-box-1632" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/ishotit-widget-background.webp');"></div>
                        <div class="block-container-home" id="block-container-1632">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/ishotit-lead-screen.webp');"></div>
                                                                        <a href="{{ url('/portfolio/i-shot-it') }}" class="center-button-home">View Project</a>
                                                <div class="loading-screen" id="loading-screen-1632">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-1632"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>

                        <h3 class="card-heading">CloudX</h3>
                <a href="{{ url('/portfolio/cloudx') }}" class="work-grid-item work_1651">
                
                    <div class="animated-box-home" id="animated-box-1651" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/cloudx-widget-background.webp');"></div>
                        <div class="block-container-home" id="block-container-1651">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/cloudx-lead.webp');"></div>
                                                                        <a href="{{ url('/portfolio/cloudx') }}" class="center-button-home">View Project</a>
                                                <div class="loading-screen" id="loading-screen-1651">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-1651"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>

                    </div>

        
        <div class="work-grid-column column_2">
                        <h3 class="card-heading">Volaris Group</h3>
                <a href="{{ url('/portfolio/volaris-group') }}" class="work-grid-item work_3765">
                    
                    <div class="animated-box-home" id="animated-box-3765" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/volaris-tiles-portfolio.webp');"></div>
                        <div class="block-container-home" id="block-container-3765">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/volaris-lead-portfolio.webp');"></div>
                                                <a href="{{ url('/portfolio/volaris-group') }}" class="center-button-home">View Project</a>
                        <div class="loading-screen" id="loading-screen-3765">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-3765"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>
                        <h3 class="card-heading">IPSX</h3>
                <a href="{{ url('/portfolio/ipsx') }}" class="work-grid-item work_1631">
                    
                    <div class="animated-box-home" id="animated-box-1631" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/ipsx-background.webp');"></div>
                        <div class="block-container-home" id="block-container-1631">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/ipsx-lead-screen.webp');"></div>
                                                <a href="{{ url('/portfolio/ipsx') }}" class="center-button-home">View Project</a>
                        <div class="loading-screen" id="loading-screen-1631">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-1631"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>
                        <h3 class="card-heading">Sky Service</h3>
                <a href="{{ url('/portfolio/skyservice') }}" class="work-grid-item work_475">
                    
                    <div class="animated-box-home" id="animated-box-475" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/skyservice-blur-back-optimised2.webp');"></div>
                        <div class="block-container-home" id="block-container-475">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/skyservice-lead-screen.webp');"></div>
                                                <a href="{{ url('/portfolio/skyservice') }}" class="center-button-home">View Project</a>
                        <div class="loading-screen" id="loading-screen-475">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-475"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>
                        <h3 class="card-heading">DRK Lighting</h3>
                <a href="{{ url('/portfolio/drk') }}" class="work-grid-item work_1645">
                    
                    <div class="animated-box-home" id="animated-box-1645" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/drk-background-image.webp');"></div>
                        <div class="block-container-home" id="block-container-1645">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/drk-lead-screen-1.webp');"></div>
                                                <a href="{{ url('/portfolio/drk') }}" class="center-button-home">View Project</a>
                        <div class="loading-screen" id="loading-screen-1645">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-1645"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>
                        <h3 class="card-heading">Beutel Goodman</h3>
                <a href="{{ url('/portfolio/beutel-goodman') }}" class="work-grid-item work_1636">
                    
                    <div class="animated-box-home" id="animated-box-1636" style="background-color: ;">
                        <div class="background" style="background-image: url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-background.webp');"></div>
                        <div class="block-container-home" id="block-container-1636">
                            
                        </div>
                                                    <div class="popup-image" id="popup-image" style="background-image:url('https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutalgoodman-lead-screen.webp');"></div>
                                                <a href="{{ url('/portfolio/beutel-goodman') }}" class="center-button-home">View Project</a>
                        <div class="loading-screen" id="loading-screen-1636">
                            <div class="loading-bar-container">
                                <div class="loading-bar-home" id="loading-bar-1636"></div>
                            </div>
                        </div>
                    </div>
                    
                </a>
                    </div>
    </div>
    <script>
        jQuery(document).ready(function($) {
            function initializeAnimatedBox(boxId, blockContainerId, loadingScreenId, loadingBarId, imageUrls) {
                var $blockContainer = $('#' + blockContainerId);
                var $animatedBox = $('#' + boxId);
                var $loadingScreen = $('#' + loadingScreenId);
                var $loadingBar = $('#' + loadingBarId);

                var loadedImages = 0;

                function createBlock(imageUrl) {
                    var $block = $('<div>', {
                        class: 'block-home'
                    });
                    var $img = $('<img>', {
                        src: imageUrl
                    });
                    $block.append($img);
                    $blockContainer.append($block);
                }

                function fillContainer() {
                    var totalBlocks = 100;
                    var lastImageIndex = -1;

                    for (var i = 0; i < totalBlocks; i++) {
                        var newIndex;
                        do {
                            newIndex = Math.floor(Math.random() * imageUrls.length);
                        } while (newIndex === lastImageIndex);
                        createBlock(imageUrls[newIndex]);
                        lastImageIndex = newIndex;
                    }
                }

                function preloadImages(imageUrls, callback) {
                    imageUrls.forEach(function(imageUrl) {
                        var img = new Image();
                        img.src = imageUrl;
                        img.onload = function() {
                            loadedImages++;
                            var progress = (loadedImages / imageUrls.length) * 100;
                            $loadingBar.css('width', progress + '%');
                            if (loadedImages === imageUrls.length) {
                                callback();
                            }
                        };
                    });
                }

                preloadImages(imageUrls, function() {
                    $loadingScreen.hide();
                    fillContainer();
                });
            }

            
            
            
            
            
            
        });
    </script>
    <style>
        .animated-box-home {
            width: 400px;
            height: 500px;
            background-color: transparent;
            
            border-radius: 45px;
            overflow: hidden;
            position: relative;
            transition: border-radius 0.5s ease, background-color 0.5s ease;
            display: flex;
            justify-content: center;
            align-items: center;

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

        .animated-box-home:hover .popup-image {
            opacity: 0;
        }

        .center-button-home {
            opacity: 0;
            position: absolute;
            bottom: 20px;
            background-color: #FF26F7;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            z-index: 10;
            transition: opacity 0.5s ease, background-color 0.5s ease;
        }

        .center-button-home:hover {
            background-color: #BF1E5F;
            color: white;
        }

        .animated-box-home:hover .center-button-home {
            opacity: 1;
        }

        @media (max-width: 768px) {
            .animated-box-home {
                width: 100%;
                height: 500px;
            }
        }
    </style>


</div>

<div class="gb-container gb-container-7088dcc0 container">

<h2 class="gb-headline gb-headline-be5bbee4 gb-headline-text" data-aos="fade-up">Real Feedback. Real Results.</h2>


<div class="gb-container gb-container-7e24e3e2">
<div class="gb-grid-wrapper gb-grid-wrapper-f6d81991">
<div class="gb-grid-column gb-grid-column-65404974"><div class="gb-container gb-container-65404974" data-aos="fade-up">
<div class="wp-block-image">
<figure class="aligncenter size-full is-resized"><img decoding="async" width="512" height="91" src="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp" alt="" class="wp-image-3072" style="width:150px" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp 512w, https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating-300x53.webp 300w" sizes="(max-width: 512px) 100vw, 512px" /></figure>
</div>


<div style="height:27px" aria-hidden="true" class="wp-block-spacer"></div>



<h5 class="wp-block-heading has-text-align-center">Blue Flamingo understood my industry extremely well</h5>



<p class="has-text-align-center wp-block-paragraph">President &amp; CTO, Exafluence Inc</p>

</div></div>

<div class="gb-grid-column gb-grid-column-88e97a82"><div class="gb-container gb-container-88e97a82" data-aos="fade-up">
<div class="wp-block-image">
<figure class="aligncenter size-full is-resized"><img decoding="async" width="512" height="91" src="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp" alt="" class="wp-image-3072" style="width:150px" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp 512w, https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating-300x53.webp 300w" sizes="(max-width: 512px) 100vw, 512px" /></figure>
</div>


<div style="height:27px" aria-hidden="true" class="wp-block-spacer"></div>



<h5 class="wp-block-heading has-text-align-center">Excellent expertise with an extremely  helpful attitude</h5>



<p class="has-text-align-center wp-block-paragraph">Head of Technology &amp; Operations, IPSX</p>

</div></div>

<div class="gb-grid-column gb-grid-column-5cb365bd"><div class="gb-container gb-container-5cb365bd" data-aos="fade-up">
<div class="wp-block-image">
<figure class="aligncenter size-full is-resized"><img decoding="async" width="512" height="91" src="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp" alt="" class="wp-image-3072" style="width:150px" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating.webp 512w, https://www.blueflamingo.co.uk/wp-content/uploads/2025/06/rating-300x53.webp 300w" sizes="(max-width: 512px) 100vw, 512px" /></figure>
</div>


<div style="height:27px" aria-hidden="true" class="wp-block-spacer"></div>



<h5 class="wp-block-heading has-text-align-center">Exceptional creativity and professionalism  throughout</h5>



<p class="has-text-align-center wp-block-paragraph">CEO, DRK Lighting</p>

</div></div>
</div>
</div>


<a class="gb-button gb-button-d006614a gb-button-text border-pink btn-primary bg-pink btn-hover-white" href="https://clutch.co/profile/blue-flamingo-solutions#reviews" target="_blank" rel="noopener noreferrer" data-aos="fade-up">Read In Depth Reviews On Clutch</a>

</div>
</div>
</div>
</div>		</div>

			</div>
</article>
@endsection
