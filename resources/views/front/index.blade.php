@extends('front.include.app')

@section('title', 'Web Development Company in London - Blue Flamingo Solutions')
@section('meta_description', 'Award winning Web Design Agency in West London, Richmond 2023. We specialize in web design, software development, SEO and digital marketing. Call Us Today!')
@section('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'home wp-singular page-template-default page page-id-6 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover full-width-content')

@section('content')
<article id="post-6" class="post-6 page type-page status-publish" itemtype="https://schema.org/CreativeWork" itemscope>
	<div class="inside-article">
		
		<div class="entry-content" itemprop="text">
			<div class="gb-container gb-container-3eb03c56 bf-home-hero-bg" id="Hero-Section">

<style>      
    .bf-home-hero-bg {
        position: relative;
        width: 100%;
        height: 100vh;
        overflow: hidden;
        background: black; 
    }      
    #bf-home-canvas-container {
        position: absolute;
        margin: 0;
        width: 100%;
        height: 100%;
    }
    #bf-home-hero-overlay {   
        position: absolute;
        top: 0;
        left: 0;   
        width: 100%;
        height: 100%;   
        pointer-events: none;  
        background-image: linear-gradient(rgba(0,0,0,0), rgba(0,0,0,0), black);   
    }
</style>


<script data-minify="1" async src="https://www.blueflamingo.co.uk/wp-content/cache/min/1/es-module-shims@1.9.0/dist/es-module-shims.js?ver=1785720458"></script>
<script type="importmap">
    {
      "imports": {
        "three": "https://unpkg.com/three@0.148.0/build/three.module.js",
        "three/addons/": "https://unpkg.com/three@0.148.0/examples/jsm/"
      }
    }
</script>
<script type="module">
    

    import * as THREE from "three";
    import { OrbitControls } from "three/addons/controls/OrbitControls.js";

    let touchscreen = isMobileTablet();
    let container, camera, renderer, scene, controls, maxAz, maxPol;
    let tick = 0, vertAnim = 0, ySpeed = 0, xSpeed = 0;
    const pink = 0xf238f1, blue = 0x0db1d6;
    const cameraPos = 1.4;
    let center = new THREE.Vector3(0, 0, 0); 

    init();
    function init() {
        
        container = document.getElementById('bf-home-canvas-container');
        const width = container.clientWidth;
        const height = container.offsetHeight;
        const midY = height / 2;
        const midX = width / 2;

        
        camera = new THREE.PerspectiveCamera( 75, width / height, 0.1, 1000 );
        camera.position.z = cameraPos;
        camera.position.x = -0.1;
        camera.position.y = 0.1;

        
        renderer = new THREE.WebGLRenderer( { antialias: true, alpha: true } );
        renderer.setPixelRatio(window.devicePixelRatio);
        renderer.setSize( width, height );
        renderer.outputEncoding = THREE.sRGBEncoding;
        container.appendChild(renderer.domElement);

        
        scene = new THREE.Scene();
        scene.fog = new THREE.Fog( 0x000000, 1.3, 2.5 );

        
        const spotLight = new THREE.SpotLight( 0xf2c9f2 );
        spotLight.position.set(2, 2, 1);
        spotLight.penumbra = 1;
        spotLight.intensity = 5;
        spotLight.angle = 0.3;
        spotLight.distance = 5;
        scene.add( spotLight );

        const blueLight = new THREE.SpotLight( blue );
        blueLight.position.set(-3, -1, -0.09);
        blueLight.penumbra = 1;
        blueLight.angle = 2;
        blueLight.intensity = 0.15;
        scene.add( blueLight );

        const pinkLight = new THREE.SpotLight( pink );
        pinkLight.position.set(4, 1, 2);
        pinkLight.penumbra = 1;
        pinkLight.angle = 0.5;
        pinkLight.intensity = 0.1;
        scene.add( pinkLight );

        
        controls = new OrbitControls( camera, renderer.domElement );
        controls.enableDamping = true; 
        controls.dampingFactor = 0.1;
        controls.rotateSpeed = 0;
        controls.autoRotate = false;
        maxAz = (width > height) ? 0.25 : 1;
        controls.maxAzimuthAngle = maxAz;
        controls.minAzimuthAngle = -maxAz;
        maxPol = 2;
        controls.maxPolarAngle = maxPol;
        controls.minPolarAngle = 1.2;
        controls.minDistance = controls.maxDistance = cameraPos;
        controls.enablePan = false;
        controls.disabled = true;
        controls.enableZoom = false;

        
        window.addEventListener( 'resize', onWindowResize );
        Object.assign( window, { scene } );

        
        if(touchscreen) {
            document.getElementById("bf-home-hero-overlay").style.pointerEvents = "all";
            controls.maxAzimuthAngle = 1;
            controls.minAzimuthAngle = -1;
            controls.maxPolarAngle = 2;
            controls.minPolarAngle = 0;
        } else {
            container.addEventListener('mousemove', function(e){
                let x = e.offsetX;
                xSpeed = (x - midX) / 70;
                ySpeed = (e.offsetY - midY) / 10000; 
                vertAnim = 1;    
                controls.autoRotate = true;
            });

            container.addEventListener('mouseout', function(e){
                controls.autoRotate = false;
                vertAnim = 0;
            });
        }

        initObjects(() => {
            console.log('scene is loaded');
            animate();
        });
    }

    function initObjects(callback) { 
        
        const planeGeom = new THREE.PlaneGeometry( 9, 5 );
        const planeMat = new THREE.MeshStandardMaterial( {color: blue, transparent: true, opacity: 0.8} );
        const plane = new THREE.Mesh( planeGeom, planeMat );
        plane.position.set(0, 0, -0.1);
        scene.add( plane );

        
        const spread = 0.6;  
        const geometry = createGeom().rotateY(0.1);
        const material1 = [
            new THREE.MeshStandardMaterial( { color: pink, emissive: pink, emissiveIntensity: 0.1 }),
            new THREE.MeshStandardMaterial( { color: 0x001133 })
        ]; 
        const material2 = [
            new THREE.MeshStandardMaterial( { color: pink, emissive: pink, emissiveIntensity: 0.02 }),
            new THREE.MeshStandardMaterial( { color: 0x001133 })
        ]; 

        let rows = 4, cols = 5;
        for(let r = rows*-1; r <= rows; r++) {
            for(let c = cols*-1; c <= cols; c++) {
                createMesh(c, r, 0, material1);
                createMesh(c, r, -0.25, material2);
            }
        }

        function createMesh(x, y, z, mat) {
            const mesh = new THREE.Mesh(geometry, mat); 
            mesh.position.x = x * spread;
            mesh.position.y = y * spread; 
            mesh.position.z = z;   
            scene.add(mesh);
        }

        function createGeom() {
            const width = 0.08;
            const height = 0.08;
            const depth = 0.08;

            const extrudeSettings = {
                steps: 2,
                depth: depth,
                bevelEnabled: false,
            }

            function createSquare(x, y) {
                const square = new THREE.Shape();
                square.moveTo(x + 0, y + 0);
                square.lineTo(x + 0, y + width);
                square.lineTo(x + height, y + width);
                square.lineTo(x + height, y + 0);
                square.lineTo(x + 0, y + 0);
                return square;
            }

            const t1 = new THREE.Shape(); 
            t1.moveTo(0, height);
            t1.lineTo(width, height);
            t1.lineTo(width, 0);
            t1.lineTo(0, height);

            const b1 = createSquare(0, 0.1);
            const b2 = createSquare(0, 0.2);
            const b3 = createSquare(0, 0.3);
            const b4 = createSquare(0, 0.4);

            const b5 = createSquare(0.1, 0);
            const b6 = createSquare(0.2, 0);
            const t2 = new THREE.Shape(); 
            t2.moveTo(0.3, height);
            t2.lineTo(0.3, 0);
            t2.lineTo(0.3 + width, height);
            t2.lineTo(0.3, height);
            
            const b7 = createSquare(0.3, 0.1);
            const b8 = createSquare(0.3, 0.2);
            
            const b9 = createSquare(0.1, 0.3);
            const b10 = createSquare(0.2, 0.3);
            const t3 = new THREE.Shape(); 
            t3.moveTo(0.3, 0.3);
            t3.lineTo(0.3 + width, 0.3);
            t3.lineTo(0.3, 0.3 + height);
            t3.lineTo(0.3, 0.3);

            const logoShape = [t1, t2, t3, b1, b2, b3, b4, b5, b6, b7, b8, b9, b10];

            const geom = new THREE.ExtrudeGeometry(logoShape, extrudeSettings);
            return geom;
        }

        callback();
    }

    
    function animate(time) { 
        if(time >= (tick + 16)) { 
            tick = time;

            if(resizeRendererToDisplaySize(renderer)) {
                const canvas = renderer.domElement;
                camera.aspect = canvas.clientWidth / canvas.clientHeight;
                camera.updateProjectionMatrix();
            }

            let az = controls.getAzimuthalAngle();
            let po = controls.getPolarAngle();
            

            if(touchscreen) {
                xSpeed += 0.02;
                ySpeed += 0.015;
                let radius = 0.3;
                let x = center.x + radius * Math.cos(xSpeed * 0.5) * 2;
                let y = center.y + radius * Math.sin(ySpeed);        
                camera.position.set(x, y);
                
            } else { 
                if(xSpeed < 0) { 
                    if(az > maxAz * 0.5) { 
                        xSpeed *= 0.25; 
                    }
                } else if(xSpeed > 0) {
                    if(az < -maxAz * 0.5) {
                        xSpeed *= 0.25; 
                    }
                }
                if(ySpeed < 0) {
                    if(po > 1.8) {
                        ySpeed *= 0.95;
                    }
                } else if(ySpeed > 0) {
                    if(po < 1.4) {
                        ySpeed *= 0.95;
                    }
                }
                controls.autoRotateSpeed = xSpeed;   
                if(vertAnim) {
                    camera.position.y += ySpeed;
                }
                
            }

            controls.update();
            camera.updateProjectionMatrix();

            renderer.render( scene, camera );
        }    
        requestAnimationFrame( animate );
    }


    

    
    function resizeRendererToDisplaySize(renderer) {
        const canvas = renderer.domElement;
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;
        const needResize = canvas.width !== width || canvas.height !== height;
        if (needResize) {
            renderer.setSize(width, height, false);
        }
        return needResize;
    }

    function onWindowResize() {
        const width = container.clientWidth;
        const height = container.offsetHeight;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize( width, height );
    }

    
    function isMobileTablet(){
        var check = false;
        (function(a){
            if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino|android|ipad|playbook|silk/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) 
                check = true;
        })(navigator.userAgent||navigator.vendor||window.opera);
        return check;
    }
</script>

    


<div class="gb-container gb-container-002d083d" id="bf-home-canvas-container"></div>

<div class="gb-container gb-container-e444b719" id="bf-home-hero-overlay">
<div class="gb-container gb-container-0ad1dc09 container bg-transparent" data-aos="fade-up">
<div class="gb-container gb-container-0fecaaf9">
<div class="gb-container gb-container-6ff7d3e5">
<h1 class="gb-headline gb-headline-471639ed gb-headline-text hero-heading text-white">Web Design<br>Marketing<br>AI</h1></h1>

</div>

<div class="gb-container gb-container-9d8cb712" style="position:relative;">

<p class="gb-headline gb-headline-5dd01baf gb-headline-text hero-subheading text-white">{{$pageData['main']['description'] ?? '' }}</p>

<div class="hero-cta-group" style="display:flex;flex-wrap:wrap;gap:28px;position:absolute;top:100%;left:0;margin-top:8px;pointer-events:auto;z-index:5;width:max-content;">
    <a href="{{ url('/showcase') }}" class="gb-button gb-button-text border-pink btn-primary bg-pink btn-hover-white" style="display:inline-flex;flex-grow:0;flex-shrink:0;align-items:center;justify-content:center;padding:14px 32px;max-height:none;">Explore Services</a>
    <a href="{{ route('front.contact') }}" class="gb-button gb-button-text border-pink btn-hover-white" style="display:inline-flex;flex-grow:0;flex-shrink:0;align-items:center;justify-content:center;padding:14px 32px;background:transparent;color:#fff;border:2px solid var(--pink,#F735F5);">Get in Touch</a>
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



        <div class="slider right-left">
            <div class="slide-track right-left">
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

<div class="gb-container gb-container-ffcd93cc bg-black" id="we-can-help">
<div class="gb-container gb-container-08e7c767 container">
<div class="gb-container gb-container-55028883">
<div class="gb-container gb-container-7e5ddff1" data-aos="fade-up">

<h2 class="gb-headline gb-headline-38074be6 gb-headline-text text-white">{{ $pageData['ways']['heading'] ?? '' }}</h2>

</div>

<div class="gb-container gb-container-cf0bf086" data-aos="fade-up">

<p class="gb-headline gb-headline-15e3f998 gb-headline-text text-white">{{ $pageData['ways']['description'] ?? '' }}</p>

</div>
</div>

<div class="gb-container gb-container-6c837dfa home-page-service-btns container" data-aos="fade-up">
    @foreach ($navServices as $service)
    <div class=" ">
        <a href="{{ url('/services/' . $service->slug) }}">
            <div class="btn-group-item service-button-{{ $service->id }}"
                 style="border-color: #f735f5;"
                 onmouseover="this.style.backgroundColor='#f735f5'; this.style.color='#fff';"
                 onmouseout="this.style.backgroundColor=''; this.style.color='var(--black)';">
				                <h3 class="custom-h3-design">{{ $service->name }}</h3>
				            </div>
        </a>
    </div>
    @endforeach
    @if ($navServices->isEmpty())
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
    @endif


</div>
</div>
</div>

<div class="gb-container gb-container-bfd6d8f3" id="work-section">
<div class="gb-container gb-container-1e4eeab2">
<div class="gb-container gb-container-d7007607 container">
<div class="gb-container gb-container-3d8d4053" data-aos="fade-up">

<h2 class="gb-headline gb-headline-1ce47df0 gb-headline-text sub-heading-font-size">{{ $pageData['work']['heading'] ?? '' }}</h2>



<p class="gb-headline gb-headline-fef07f2b gb-headline-text">{{ $pageData['work']['description'] ?? '' }}</p>

</div>
</div>

<div class="gb-container gb-container-f9573069 container" id="work-grid">
<div class="gb-container gb-container-9459dfef">
<div class="gb-container gb-container-ffb183db" data-aos="fade-up">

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
</div>
</div>
@include('front.partials.feedback-section')

<div class="gb-container gb-container-7b87482d container">
   <style>
    .animated-box-main {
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

    .animated-box-main:hover {
        border-radius: 150px;
        background-color: #000000;
    }

    @media (max-height:768px){
        .animated-box-main {
            height: 560px;
        }
        .animated-box-main:hover {
            border-radius: 75px;
            background-color: #000000;
        }
    }

    .block-container-main {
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

    .block-main {
        background-color: #cccccc; 
        border-radius: 15px;
        height: 400px; 
        overflow: hidden; 
        animation: move-up 86s linear infinite; 
        position: relative;
    }

    .block-main img {
        width: 100%;
        height: 100%;
        object-fit: cover; 
    }

    @keyframes move-up {
        0% {
            transform: translateY(0);
        }
        100% {
            transform: translateY(-2500px); 
        }
    }

    .center-button-main {
        position: absolute;
        background-color: #FF26F7; 
        color: white; 
        padding: 30px 60px; 
        border: none;
        border-radius: 50px; 
        font-size: 24px; 
        cursor: pointer;
        transition: opacity 0.5s ease, background-color 0.5s ease; 
        text-decoration: none; 
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .center-button-main:hover {
        background-color: #D020B2; 
        color: white; 
    }

    .animated-box-main:hover .center-button-main {
        opacity: 1; 
    }

    .center-button-main {
        opacity: 0; 
    }

    .loading-bar-main-container {
        position: absolute;
        width: 80%;
        height: 20px;
        background-color: #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
    }

    .loading-bar-main {
        height: 100%;
        width: 0;
        background-color: #FF26F7;
        transition: width 0.3s ease;
    }

    .loading-screen-main {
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
</style>

<div class="animated-box-main" id="animated-box-main">
    <div class="block-container-main" id="block-container-main">
        
    </div>
    <a href="{{ url('/showcase') }}" class="center-button-main">
        {{ $pageData['successfulprojectsbutton']['heading'] ?? '' }}
    </a>
    <div class="loading-screen-main" id="loading-screen-main">
        <div class="loading-bar-main-container">
            <div class="loading-bar-main" id="loading-bar-main"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const blockContainer = document.getElementById('block-container-main');
        const loadingScreen = document.getElementById('loading-screen-main');
        const loadingBar = document.getElementById('loading-bar-main');
        const imageUrls = [
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/Ishotit4.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/Ishotit6.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/can-sports-center.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/beutal-goodman.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/drk.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/sky-service.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/surepay.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/symbolmaster.jpg',
            'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/whitlebrook.jpg'
        ];

        let loadedImages = 0;

        function shuffle(array) {
            let currentIndex = array.length, randomIndex;

            while (currentIndex != 0) {
                randomIndex = Math.floor(Math.random() * currentIndex);
                currentIndex--;

                [array[currentIndex], array[randomIndex]] = [array[randomIndex], array[currentIndex]];
            }

            return array;
        }

        function createBlock(imageUrl) {
            const block = document.createElement('div');
            block.className = 'block-main';
            const img = document.createElement('img');
            img.src = imageUrl;
            block.appendChild(img);
            blockContainer.appendChild(block);
        }

        function fillContainer() {
            const containerHeight = 5500; 
            const blockHeight = 420; 
            const rowsNeeded = Math.ceil(containerHeight / blockHeight);
            const blocksPerRow = Math.ceil(5000 / (300 + 20)); 

            const totalBlocks = rowsNeeded * blocksPerRow;
            const shuffledImages = shuffle([...imageUrls]);

            for (let i = 0; i < totalBlocks; i++) {
                const randomImage = shuffledImages[i % shuffledImages.length];
                createBlock(randomImage);
            }
        }

        function preloadImages(imageUrls, callback) {
            imageUrls.forEach(imageUrl => {
                const img = new Image();
                img.src = imageUrl;
                img.onload = function() {
                    loadedImages++;
                    const progress = (loadedImages / imageUrls.length) * 100;
                    loadingBar.style.width = progress + '%';
                    if (loadedImages === imageUrls.length) {
                        callback();
                    }
                };
            });
        }

        preloadImages(imageUrls, () => {
            loadingScreen.style.display = 'none';
            fillContainer();
        });
    });
</script>
    

</div>
</div>
</div>		</div>

			</div>
</article>
@endsection
