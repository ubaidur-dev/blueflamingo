@extends('front.include.app')

@section('title', 'Beutel Goodman Web Design Project | Blue Flamingo Solutions')
@section('meta_description', 'Beutel Goodman. Bridging modern and traditional in a new website for one of Canada’s largest investment managers')
@section('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')
@section('body_class', 'wp-singular portfolio-template-default single single-portfolio postid-1636 wp-custom-logo wp-embed-responsive wp-theme-generatepress wp-child-theme-generatepress_child post-image-above-header post-image-aligned-center secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade no-sidebar nav-float-right one-container header-aligned-left dropdown-hover full-width-content')

@push('styles')
<style>
.gb-container.gb-tabs__item:not(.gb-tabs__item-open){display:none;}.gb-container-176ef74c{margin-top:270px;margin-bottom:70px;}.gb-container-e7df520c{max-width:1010px;}.gb-container-f739f9e8{display:flex;justify-content:space-between;position:relative;}.gb-container-369f9d64{display:flex;flex-wrap:wrap;column-gap:8px;row-gap:8px;}.gb-container-ee5b75f9{width:50px;position:relative;}.gb-container-21114c87{text-align:center;}.gb-container-e34bdea7{display:flex;justify-content:space-between;column-gap:150px;text-align:left;padding-top:150px;padding-bottom:150px;}.gb-container-65dd0fb7{width:40%;}.gb-container-771a4f6f{width:40%;display:flex;column-gap:40px;row-gap:30px;}.gb-container-f041b5a8{width:50%;display:flex;flex-direction:column;column-gap:0px;row-gap:0px;}.gb-container-3a85c369{width:50%;}.gb-container-f759c1c3{text-align:center;}.gb-container-b4b4e587{display:flex;align-items:flex-start;justify-content:space-between;column-gap:10px;row-gap:20px;padding-top:200px;padding-bottom:0px;}.gb-container-dd5d959b{display:flex;justify-content:space-between;column-gap:100px;}.gb-container-7ae05273{display:flex;flex-direction:column;column-gap:100px;row-gap:100px;}.gb-container-5c0f19e1{display:flex;flex-direction:column;justify-content:center;}.gb-container-490cce35{display:flex;align-items:flex-start;justify-content:space-between;column-gap:10px;row-gap:20px;padding-top:100px;padding-bottom:100px;}.gb-container-aceb3876{text-align:center;}.gb-container-8b1523ac{display:flex;justify-content:space-between;column-gap:100px;padding-top:200px;padding-bottom:250px;}.gb-container-ab32f50e{display:flex;flex-direction:column;column-gap:100px;row-gap:100px;}.gb-container-aec9afab{display:flex;flex-direction:column;justify-content:center;}.gb-container-b79cebc2{display:flex;align-items:center;justify-content:center;column-gap:100px;text-align:left;padding-top:170px;padding-bottom:170px;background-color:var(--black);}.gb-container-79f96766{display:flex;align-items:center;justify-content:center;column-gap:100px;text-align:left;background-color:var(--black);}.gb-container-acc6f69d{text-align:center;padding-top:180px;padding-bottom:200px;}p.gb-headline-3c101917{max-width:870px;}h6.gb-headline-061be09e{width:180px;margin-bottom:5px;}h6.gb-headline-3598d017{margin-bottom:5px;}h6.gb-headline-a2d7c1af{margin-bottom:5px;}h2.gb-headline-e8c6a4cd{width:30%;}p.gb-headline-d59d98d8{width:65%;max-width:870px;}h2.gb-headline-164cbead{width:30%;}p.gb-headline-94100d6a{width:65%;max-width:870px;}h2.gb-headline-9414a359{font-size:120px;}h5.gb-headline-1a3ed375{color:var(--blue);}h2.gb-headline-c6590ac2{font-size:120px;}h5.gb-headline-deeaffe4{color:var(--blue);}h2.gb-headline-bc762a90{text-align:center;margin-bottom:50px;}h6.gb-headline-8a8ecf28{text-align:center;margin-bottom:0px;}p.gb-headline-72c7ff19{text-align:center;margin-bottom:o;}.gb-accordion__item:not(.gb-accordion__item-open) > .gb-button .gb-accordion__icon-open{display:none;}.gb-accordion__item.gb-accordion__item-open > .gb-button .gb-accordion__icon{display:none;}.gb-button-d3fd6fa0{display:inline-flex;padding:15px 20px;background-color:var(u002du002dbase-3);color:var(u002du002dcontrast);text-decoration:none;}.gb-button-d3fd6fa0:hover, .gb-button-d3fd6fa0:active, .gb-button-d3fd6fa0:focus{background-color:var(u002du002ddark-blue);color:#ffffff;}.gb-button-e3cd8754{display:inline-flex;padding:15px 20px;background-color:var(u002du002dbase-3);color:var(u002du002dcontrast);text-decoration:none;}.gb-button-e3cd8754:hover, .gb-button-e3cd8754:active, .gb-button-e3cd8754:focus{background-color:var(u002du002dblue);color:#ffffff;}.gb-button-7b58ece4{display:inline-flex;padding:15px 20px;background-color:var(u002du002dbase-3);color:var(u002du002dcontrast);text-decoration:none;}.gb-button-7b58ece4:hover, .gb-button-7b58ece4:active, .gb-button-7b58ece4:focus{background-color:var(u002du002dpink);color:#ffffff;}a.gb-button-0f821f5a{display:inline-flex;align-items:center;column-gap:0.5em;position:relative;height:50px;padding-right:40px;padding-left:40px;background-color:var(--base-3);color:var(--pink);text-decoration:none;}a.gb-button-0f821f5a:hover, a.gb-button-0f821f5a:active, a.gb-button-0f821f5a:focus{background-color:var(--pink);color:var(--base-3);}a.gb-button-0f821f5a .gb-icon{line-height:0;}a.gb-button-0f821f5a .gb-icon svg{width:1em;height:1em;fill:currentColor;}.gb-image-2f0dbc34{vertical-align:middle;}.gb-image-0f003cc2{vertical-align:middle;}.gb-image-a440da6b{vertical-align:middle;}.gb-image-33be3d22{vertical-align:middle;}.gb-image-f462a080{vertical-align:middle;}.gb-image-4bdff052{vertical-align:middle;}.gb-image-b555b15e{vertical-align:middle;}.gb-image-55a4ba68{vertical-align:middle;}.gb-image-180cfb63{vertical-align:middle;}.gb-image-80ecb1b8{width:732px;vertical-align:middle;}.gb-block-image-3d99741c{margin-bottom:50px;text-align:center;}.gb-image-3d99741c{vertical-align:middle;}@media (min-width: 1025px) {.gb-container-f739f9e8{display:none !important;}.gb-container-dd5d959b{display:none !important;}}@media (max-width: 1024px) {.gb-container-176ef74c{margin-top:200px;margin-bottom:50px;}.gb-container-e34bdea7{column-gap:80px;padding-top:70px;padding-bottom:70px;}.gb-container-771a4f6f{row-gap:10px;}.gb-container-b4b4e587{align-items:center;padding-top:120px;padding-bottom:120px;}.gb-container-490cce35{align-items:center;padding-top:120px;padding-bottom:120px;}.gb-container-8b1523ac{padding-top:120px;padding-bottom:140px;}.gb-container-b79cebc2{column-gap:60px;padding-top:90px;padding-bottom:90px;}.gb-container-79f96766{column-gap:60px;padding-top:90px;padding-bottom:90px;}.gb-container-acc6f69d{padding-top:100px;padding-bottom:120px;}h2.gb-headline-9414a359{font-size:80px;}h2.gb-headline-c6590ac2{font-size:80px;}h2.gb-headline-bc762a90{margin-bottom:25px;}a.gb-button-0f821f5a{display:inline-flex;}.gb-block-image-3d99741c{margin-bottom:25px;}}@media (max-width: 1024px) and (min-width: 768px) {.gb-container-f739f9e8{display:none !important;}.gb-container-dd5d959b{display:none !important;}}@media (max-width: 767px) {.gb-container-176ef74c{margin-top:180px;}.gb-container-f739f9e8{column-gap:10px;display:none !important;}.gb-container-e34bdea7{flex-direction:column;column-gap:20px;padding-top:50px;padding-bottom:50px;}.gb-container-65dd0fb7{width:100%;}.gb-grid-wrapper > .gb-grid-column-65dd0fb7{width:100%;}.gb-container-771a4f6f{width:100%;flex-direction:column;row-gap:0px;}.gb-grid-wrapper > .gb-grid-column-771a4f6f{width:100%;}.gb-container-f041b5a8{width:100%;}.gb-grid-wrapper > .gb-grid-column-f041b5a8{width:100%;}.gb-container-3a85c369{width:100%;}.gb-grid-wrapper > .gb-grid-column-3a85c369{width:100%;}.gb-container-b4b4e587{flex-direction:column;align-items:flex-start;row-gap:0px;padding-top:50px;padding-bottom:50px;}.gb-container-dd5d959b{column-gap:20px;display:none !important;}.gb-container-490cce35{flex-direction:column;align-items:flex-start;row-gap:0px;padding-top:50px;padding-bottom:50px;}.gb-container-8b1523ac{flex-direction:column;column-gap:20px;row-gap:20px;padding-top:50px;padding-bottom:50px;}.gb-container-ab32f50e{column-gap:20px;row-gap:20px;}.gb-container-b79cebc2{flex-direction:column;row-gap:0px;padding-top:50px;padding-bottom:50px;}.gb-container-79f96766{flex-direction:column;row-gap:0px;padding-top:50px;padding-bottom:50px;}.gb-container-acc6f69d{padding-top:50px;padding-bottom:50px;}h2.gb-headline-0ee74af6{font-size:28px;}h6.gb-headline-061be09e{text-align:left;}p.gb-headline-a174e2b1{text-align:left;}h6.gb-headline-3598d017{text-align:left;}p.gb-headline-3f14b117{text-align:left;}h6.gb-headline-a2d7c1af{text-align:left;}p.gb-headline-fc450bd7{text-align:left;}h2.gb-headline-e8c6a4cd{width:100%;}p.gb-headline-d59d98d8{width:100%;}h2.gb-headline-164cbead{width:100%;}p.gb-headline-94100d6a{width:100%;}h2.gb-headline-9414a359{margin-bottom:0px;}h5.gb-headline-1a3ed375{text-align:center;}h2.gb-headline-c6590ac2{text-align:center;margin-bottom:0px;}h5.gb-headline-deeaffe4{text-align:center;}h2.gb-headline-bc762a90{font-size:28px;}}:root{--gb-container-width:3000px;}.gb-container .wp-block-image img{vertical-align:middle;}.gb-grid-wrapper .wp-block-image{margin-bottom:0;}.gb-highlight{background:none;}.gb-shape{line-height:0;}.gb-container-link{position:absolute;top:0;right:0;bottom:0;left:0;z-index:99;}

</style>
@endpush

@section('content')
<section id="post-1636" class="dynamic-content-template post-1636 portfolio type-portfolio status-publish hentry"><div class="dynamic-entry-content"><div class="gb-container gb-container-176ef74c container" data-aos="fade-up">
<div class="gb-container gb-container-e7df520c">

<h1 class="gb-headline gb-headline-46de26ef gb-headline-text h5-to-h1">Beutel Goodman</h1>



<h2 class="gb-headline gb-headline-0ee74af6 gb-headline-text">Bridging modern and traditional in a new website for one of Canada’s largest investment managers</h2>

</div>

<div class="gb-container gb-container-f739f9e8 portfolio-arrow-img">
<div class="gb-container gb-container-369f9d64">

<span class="gb-button gb-button-d3fd6fa0 gb-button-text btn-primary btn-group-item border-dark-blue">Web Design</span>



<span class="gb-button gb-button-e3cd8754 gb-button-text blue-border btn-primary btn-group-item">Development</span>



<span class="gb-button gb-button-7b58ece4 gb-button-text btn-primary btn-group-item pink-border">Hosting and maintenance</span>

</div>

<div class="gb-container gb-container-ee5b75f9">

<figure class="gb-block-image gb-block-image-2f0dbc34"><img loading="lazy" decoding="async" width="61" height="61" class="gb-image gb-image-2f0dbc34" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/Arrow-4.png" alt="" title="Arrow 4"/></figure>

</div>
</div>
</div>

<div class="gb-container gb-container-21114c87" data-aos="fade-up">

<figure class="gb-block-image gb-block-image-0f003cc2"><img fetchpriority="high" decoding="async" width="2500" height="1353" class="gb-image gb-image-0f003cc2" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image.webp" alt="" title="beutelgoodman-hero-image" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image.webp 2500w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image-300x162.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image-1024x554.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image-768x416.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image-1536x831.webp 1536w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-hero-image-2048x1108.webp 2048w" sizes="(max-width: 2500px) 100vw, 2500px" /></figure>

</div>

<div class="gb-container gb-container-e34bdea7 container" data-aos="fade-up">
<div class="gb-container gb-container-65dd0fb7">

<h2 class="gb-headline gb-headline-a8059d4b gb-headline-text">About the project</h2>



<p class="gb-headline gb-headline-3c101917 gb-headline-text">Beutel, Goodman &amp; Company Ltd, one of Canada&#8217;s largest investment management firms, tasked us with a comprehensive website redesign. The project required a blend of traditional values and modern functionality, reflecting both the firm&#8217;s heritage and forward-thinking approach.</p>

</div>

<div class="gb-container gb-container-771a4f6f">
<div class="gb-container gb-container-f041b5a8">

<h6 class="gb-headline gb-headline-061be09e gb-headline-text">Client Location</h6>



<p class="gb-headline gb-headline-a174e2b1 gb-headline-text">Beutel Goodman, Canada</p>



<h6 class="gb-headline gb-headline-3598d017 gb-headline-text">Our Role</h6>



<p class="gb-headline gb-headline-3f14b117 gb-headline-text"><a href="{{ url('/service/web-design/') }}" data-type="link" data-id="https://www.blueflamingo.co.uk/service/web-design/">Web Design</a><br><a href="{{ url('/services/web-development-in-london') }}" data-type="link" data-id="https://www.blueflamingo.co.uk/service/web-design/">Development</a><br><a href="{{ url('/service/hosting-maintenance/') }}" data-type="link" data-id="https://www.blueflamingo.co.uk/service/hosting-maintenance/">Hosting &amp; Maintenance</a></p>



<h6 class="gb-headline gb-headline-a2d7c1af gb-headline-text">Technology</h6>



<p class="gb-headline gb-headline-fc450bd7 gb-headline-text">WordPress<br>Custom data integration<br>Multilingual Support</p>

</div>

<div class="gb-container gb-container-3a85c369">

<a class="gb-button gb-button-0f821f5a btn-group-item visit-site-btn" href="https://www.beutelgoodman.com/" target="_blank" rel="noopener noreferrer"><span class="gb-button-text">Visit Site</span><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M14 1C14 0.447716 13.5523 4.87118e-07 13 2.34237e-07L4 1.03503e-06C3.44771 6.97852e-07 3 0.447716 3 1C3 1.55229 3.44771 2 4 2L12 2L12 10C12 10.5523 12.4477 11 13 11C13.5523 11 14 10.5523 14 10L14 1ZM1.70711 13.7071L13.7071 1.70711L12.2929 0.292894L0.292893 12.2929L1.70711 13.7071Z" fill="%231E1E1E"></path></svg></span></a>

</div>
</div>
</div>

<div class="gb-container gb-container-f759c1c3" data-aos="fade-up">

<figure class="gb-block-image gb-block-image-a440da6b"><img loading="lazy" decoding="async" width="2500" height="1407" class="gb-image gb-image-a440da6b" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image.webp" alt="" title="beutelgoodman-tile-image" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image.webp 2500w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image-300x169.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image-1024x576.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image-768x432.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image-1536x864.webp 1536w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-tile-image-2048x1153.webp 2048w" sizes="auto, (max-width: 2500px) 100vw, 2500px" /></figure>

</div>

<div class="gb-container gb-container-b4b4e587 container" data-aos="fade-up">

<h2 class="gb-headline gb-headline-e8c6a4cd gb-headline-text">The challenge</h2>



<p class="gb-headline gb-headline-d59d98d8 gb-headline-text">Beutel Goodman needed a website that could appeal to a diverse audience, including addressing the sensibilities of the Canadian indigenous population, and communicating effectively in both English and French. Additionally, the site had to showcase dynamic data across their many funds clearly and accurately.</p>

</div>

<div class="gb-container gb-container-dd5d959b container" data-aos="fade-up">
<div class="gb-container gb-container-7ae05273">

<figure class="gb-block-image gb-block-image-33be3d22"><img loading="lazy" decoding="async" width="696" height="808" class="gb-image gb-image-33be3d22" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content.png" alt="" title="image content" data-aos="fade-up" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content.png 696w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-258x300.png 258w" sizes="auto, (max-width: 696px) 100vw, 696px" /></figure>



<figure class="gb-block-image gb-block-image-f462a080"><img loading="lazy" decoding="async" width="696" height="808" class="gb-image gb-image-f462a080" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-2.png" alt="" title="image content (2)" data-aos="fade-up" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-2.png 696w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-2-258x300.png 258w" sizes="auto, (max-width: 696px) 100vw, 696px" /></figure>

</div>

<div class="gb-container gb-container-5c0f19e1">

<figure class="gb-block-image gb-block-image-4bdff052"><img loading="lazy" decoding="async" width="696" height="808" class="gb-image gb-image-4bdff052" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-1.png" alt="" title="image content (1)" data-aos="fade-up" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-1.png 696w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/image-content-1-258x300.png 258w" sizes="auto, (max-width: 696px) 100vw, 696px" /></figure>

</div>
</div>

<div class="gb-container gb-container-490cce35 container" data-aos="fade-up">

<h2 class="gb-headline gb-headline-164cbead gb-headline-text">The solution</h2>



<p class="gb-headline gb-headline-94100d6a gb-headline-text">Through detailed workshops and collaborative design sessions, we developed a WordPress site with seamless multilingual support and robust data functionalities. The site features dynamic charting and structured messaging, ensuring clarity and engagement across all user groups.<br><br><strong>Seamless bilingual support</strong> in French and English<br><strong>Enhanced data integration and dynamic charting</strong> functionalities<br><strong>Improved user engagement</strong> and accessibility</p>

</div>

<div class="gb-container gb-container-aceb3876" data-aos="fade-up">

<figure class="gb-block-image gb-block-image-b555b15e"><img loading="lazy" decoding="async" width="2500" height="1409" class="gb-image gb-image-b555b15e" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu.webp" alt="" title="beutelgoodman-insitu" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu.webp 2500w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu-300x169.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu-1024x577.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu-768x433.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu-1536x866.webp 1536w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-insitu-2048x1154.webp 2048w" sizes="auto, (max-width: 2500px) 100vw, 2500px" /></figure>

</div>

<div class="gb-container gb-container-8b1523ac container" data-aos="fade-up">
<div class="gb-container gb-container-ab32f50e">

<figure class="gb-block-image gb-block-image-55a4ba68"><img loading="lazy" decoding="async" width="795" height="447" class="gb-image gb-image-55a4ba68" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage2.webp" alt="" title="beutelgoodman-collage2" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage2.webp 795w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage2-300x169.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage2-768x432.webp 768w" sizes="auto, (max-width: 795px) 100vw, 795px" /></figure>



<figure class="gb-block-image gb-block-image-180cfb63"><img loading="lazy" decoding="async" width="795" height="447" class="gb-image gb-image-180cfb63" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage1.webp" alt="" title="beutelgoodman-collage1" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage1.webp 795w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage1-300x169.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage1-768x432.webp 768w" sizes="auto, (max-width: 795px) 100vw, 795px" /></figure>

</div>

<div class="gb-container gb-container-aec9afab portfolio-single-img">

<figure class="gb-block-image gb-block-image-80ecb1b8"><img loading="lazy" decoding="async" width="1464" height="1916" class="gb-image gb-image-80ecb1b8" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage3.webp" alt="" title="beutelgoodman-collage3" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage3.webp 1464w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage3-229x300.webp 229w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage3-782x1024.webp 782w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage3-768x1005.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/09/beutelgoodman-collage3-1174x1536.webp 1174w" sizes="auto, (max-width: 1464px) 100vw, 1464px" /></figure>

</div>
</div>

<div class="gb-container gb-container-b79cebc2">
<div class="gb-container gb-container-79f96766">
<div class="gb-container gb-container-9b76445b" data-aos="fade-up">

<h2 class="gb-headline gb-headline-9414a359 gb-headline-text gradient-number">35%</h2>



<h5 class="gb-headline gb-headline-1a3ed375 gb-headline-text">increate in traffic</h5>

</div>

<div class="gb-container gb-container-46610cf7" data-aos="fade-up">

<h2 class="gb-headline gb-headline-c6590ac2 gb-headline-text gradient-number">25,000</h2>



<h5 class="gb-headline gb-headline-deeaffe4 gb-headline-text">monthly visits</h5>

</div>
</div>
</div>

<div class="gb-container gb-container-acc6f69d container" data-aos="fade-up">

<figure class="gb-block-image gb-block-image-3d99741c"><img loading="lazy" decoding="async" width="74" height="64" class="gb-image gb-image-3d99741c" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/08/unnamed-file.png" alt="" title="“"/></figure>



<h2 class="gb-headline gb-headline-bc762a90 gb-headline-text">&nbsp;Blue Flamingo delivered a site that perfectly blends tradition and modernity.</h2>


<div class="gb-container gb-container-48651ff3">

<h6 class="gb-headline gb-headline-8a8ecf28 gb-headline-text">Representative</h6>



<p class="gb-headline gb-headline-72c7ff19 gb-headline-text">Beutel Goodman</p>

</div>
</div></div></section>
@endsection
