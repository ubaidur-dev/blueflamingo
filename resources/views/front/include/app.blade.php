@php
    $websiteLogoUrl = optional(\App\Models\Setting::where('key', 'website_logo')->first())->getFirstMediaUrl('logos');
@endphp
<!DOCTYPE html>
<html lang="en-US">
<head>
	<meta charset="UTF-8">
	<title>@yield('title', 'Blue Flamingo | Web Design & Development Agency')</title>
<link href="https://fonts.googleapis.com/css?family=Sora%3A100%2C200%2C300%2Cregular%2C500%2C600%2C700%2C800%7COxygen%3A300%2Cregular%2C700&#038;display=swap" media="print" onload="this.media=&#039;all&#039;" rel="stylesheet">
<noscript data-wpr-hosted-gf-parameters=""><link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sora%3A100%2C200%2C300%2Cregular%2C500%2C600%2C700%2C800%7COxygen%3A300%2Cregular%2C700&#038;display=swap"></noscript><style id="lenis-reset">
  html, * { scroll-behavior: auto !important; }
</style>
<meta name="viewport" content="width=device-width, initial-scale=1"><meta name="dc.title" content="@yield('title', 'Blue Flamingo | Web Design & Development Agency')">
<meta name="dc.description" content="@yield('meta_description', 'Blue Flamingo is an award-winning web design, development and digital marketing agency in London.')">
<meta name="dc.relation" content="https://www.blueflamingo.co.uk/">
<meta name="dc.source" content="https://www.blueflamingo.co.uk/">
<meta name="dc.language" content="en_US">
<meta name="description" content="@yield('meta_description', 'Blue Flamingo is an award-winning web design, development and digital marketing agency in London.')">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<link rel="canonical" href="{{ url()->current() }}">
<script id="website-schema" type="application/ld+json">{"@@context":"https:\/\/schema.org","@type":"WebSite","name":"Web Design Company in London | Blue Flamingo Solutions","alternateName":"Web Design Company in London | Blue Flamingo Solutions","description":"Blue Flamingo","url":"https:\/\/www.blueflamingo.co.uk"}</script>
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Web Design Company in London | Blue Flamingo Solutions">
<meta property="og:locale" content="en_US">
<meta property="og:locale:alternate" content="en_CA">
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('title', 'Blue Flamingo | Web Design & Development Agency')">
<meta property="og:description" content="@yield('meta_description', 'Blue Flamingo is an award-winning web design, development and digital marketing agency in London.')">
<meta property="og:image" content="@yield('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')">
<meta property="og:image:secure_url" content="@yield('og_image', 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png')">
<meta property="og:image:width" content="200">
<meta property="og:image:height" content="200">
<meta name="twitter:card" content="summary">
<meta name="twitter:site" content="https://twitter.https://x.com/blueflamingowebcom/blueflamingoweb">
<meta name="twitter:creator" content="https://twitter.https://x.com/blueflamingowebcom/blueflamingoweb">
<meta name="twitter:title" content="@yield('title', 'Blue Flamingo | Web Design & Development Agency')">
<meta name="twitter:description" content="@yield('meta_description', 'Blue Flamingo is an award-winning web design, development and digital marketing agency in London.')">
<link rel='dns-prefetch' href='//www.google.com' />
<link rel='dns-prefetch' href='//s.ksrndkehqnwntyxlhgto.com' />
<link rel='dns-prefetch' href='//cdnjs.cloudflare.com' />
<link href='https://fonts.gstatic.com' crossorigin rel='preconnect' />
<link href='https://fonts.googleapis.com' crossorigin rel='preconnect' />
<script type="application/ld+json">{"@@context":"https:\/\/schema.org","@type":"Organization","name":"Blue Flamingo Solutions Limited","url":"https:\/\/www.blueflamingo.co.uk","alternateName":"Web Design Company in London | Blue Flamingo Solutions","description":"We\u2019re an award winning digital enablement, web design & development agency with offices in London, Toronto and Vancouver","logo":"https:\/\/www.blueflamingo.co.uk\/wp-content\/uploads\/2024\/07\/34892-blue-flamingo-logo-colored-1-1.png","sameAs":["https:\/\/www.facebook.com\/blueflamingoweb","https:\/\/x.com\/https:\/\/twitter.https:\/\/x.com\/blueflamingowebcom\/blueflamingoweb","https:\/\/www.linkedin.com\/company\/blueflamingo\/"],"vatID":"UK264276392","contactPoint":[{"@type":"ContactPoint","telephone":"+442081444431","email":"hello@blueflamingo.solutions","contactType":"customer support"}]}</script>
		<script type="application/ld+json">{"@@context":"https:\/\/schema.org","@type":"LocalBusiness","image":"https:\/\/www.blueflamingo.co.uk\/wp-content\/uploads\/2024\/07\/34892-blue-flamingo-logo-colored-1-1.png","@id":"https:\/\/www.blueflamingo.co.uk","name":"Blue Flamingo Solutions Limited","address":{"@type":"PostalAddress","streetAddress":"Ash House Business Centre 8 Second Cross Road Twickenham TW2 5RF"}}</script>
				<style id="wp-img-auto-sizes-contain-inline-css">
img:is([sizes=auto i],[sizes^="auto," i]){contain-intrinsic-size:3000px 1500px}

</style>
<style id="wp-block-library-inline-css">
:root{--wp-block-synced-color:#7a00df;--wp-block-synced-color--rgb:122,0,223;--wp-bound-block-color:var(--wp-block-synced-color);--wp-editor-canvas-background:#ddd;--wp-admin-theme-color:#007cba;--wp-admin-theme-color--rgb:0,124,186;--wp-admin-theme-color-darker-10:#006ba1;--wp-admin-theme-color-darker-10--rgb:0,107,160.5;--wp-admin-theme-color-darker-20:#005a87;--wp-admin-theme-color-darker-20--rgb:0,90,135;--wp-admin-border-width-focus:2px}@media (min-resolution:192dpi){:root{--wp-admin-border-width-focus:1.5px}}.wp-element-button{cursor:pointer}:root .has-very-light-gray-background-color{background-color:#eee}:root .has-very-dark-gray-background-color{background-color:#313131}:root .has-very-light-gray-color{color:#eee}:root .has-very-dark-gray-color{color:#313131}:root .has-vivid-green-cyan-to-vivid-cyan-blue-gradient-background{background:linear-gradient(135deg,#00d084,#0693e3)}:root .has-purple-crush-gradient-background{background:linear-gradient(135deg,#34e2e4,#4721fb 50%,#ab1dfe)}:root .has-hazy-dawn-gradient-background{background:linear-gradient(135deg,#faaca8,#dad0ec)}:root .has-subdued-olive-gradient-background{background:linear-gradient(135deg,#fafae1,#67a671)}:root .has-atomic-cream-gradient-background{background:linear-gradient(135deg,#fdd79a,#004a59)}:root .has-nightshade-gradient-background{background:linear-gradient(135deg,#330968,#31cdcf)}:root .has-midnight-gradient-background{background:linear-gradient(135deg,#020381,#2874fc)}:root{--wp--preset--font-size--normal:16px;--wp--preset--font-size--huge:42px}.has-regular-font-size{font-size:1em}.has-larger-font-size{font-size:2.625em}.has-normal-font-size{font-size:var(--wp--preset--font-size--normal)}.has-huge-font-size{font-size:var(--wp--preset--font-size--huge)}:root .has-text-align-center{text-align:center}:root .has-text-align-left{text-align:left}:root .has-text-align-right{text-align:right}.has-fit-text{white-space:nowrap!important}#end-resizable-editor-section{display:none}.aligncenter{clear:both}.items-justified-left{justify-content:flex-start}.items-justified-center{justify-content:center}.items-justified-right{justify-content:flex-end}.items-justified-space-between{justify-content:space-between}.screen-reader-text{word-wrap:normal!important;border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px}.screen-reader-text:focus{background-color:#ddd;clip-path:none;color:#444;display:block;font-size:1em;height:auto;left:5px;line-height:normal;padding:15px 23px 14px;text-decoration:none;top:5px;width:auto;z-index:100000}html :where(.has-border-color){border-style:solid}html :where([style*=border-color]){border-style:solid}html :where([style*=border-top-color]){border-top-style:solid}html :where([style*=border-right-color]){border-right-style:solid}html :where([style*=border-bottom-color]){border-bottom-style:solid}html :where([style*=border-left-color]){border-left-style:solid}html :where([style*=border-width]){border-style:solid}html :where([style*=border-top-width]){border-top-style:solid}html :where([style*=border-right-width]){border-right-style:solid}html :where([style*=border-bottom-width]){border-bottom-style:solid}html :where([style*=border-left-width]){border-left-style:solid}html :where(img[class*=wp-image-]){height:auto;max-width:100%}:where(figure){margin:0 0 1em}html :where(.is-position-sticky){--wp-admin--admin-bar--position-offset:var(--wp-admin--admin-bar--height,0px)}@media screen and (max-width:600px){html :where(.is-position-sticky){--wp-admin--admin-bar--position-offset:0px}}


</style>
<style id="wp-block-image-inline-css">
.wp-block-image>a,.wp-block-image>figure>a{display:inline-block}.wp-block-image img{box-sizing:border-box;height:auto;max-width:100%;vertical-align:bottom}@media not (prefers-reduced-motion){.wp-block-image img.hide{visibility:hidden}.wp-block-image img.show{animation:show-content-image .4s}}.wp-block-image[style*=border-radius] img,.wp-block-image[style*=border-radius]>a{border-radius:inherit}.wp-block-image.has-custom-border img{box-sizing:border-box}.wp-block-image.aligncenter{text-align:center}.wp-block-image.alignfull>a,.wp-block-image.alignwide>a{width:100%}.wp-block-image.alignfull img,.wp-block-image.alignwide img{height:auto;width:100%}.wp-block-image .aligncenter,.wp-block-image .alignleft,.wp-block-image .alignright,.wp-block-image.aligncenter,.wp-block-image.alignleft,.wp-block-image.alignright{display:table}.wp-block-image .aligncenter>figcaption,.wp-block-image .alignleft>figcaption,.wp-block-image .alignright>figcaption,.wp-block-image.aligncenter>figcaption,.wp-block-image.alignleft>figcaption,.wp-block-image.alignright>figcaption{caption-side:bottom;display:table-caption}.wp-block-image .alignleft{float:left;margin:.5em 1em .5em 0}.wp-block-image .alignright{float:right;margin:.5em 0 .5em 1em}.wp-block-image .aligncenter{margin-left:auto;margin-right:auto}.wp-block-image :where(figcaption){margin-bottom:1em;margin-top:.5em}.wp-block-image.is-style-circle-mask img{border-radius:9999px}@supports ((-webkit-mask-image:none) or (mask-image:none)) or (-webkit-mask-image:none){.wp-block-image.is-style-circle-mask img{border-radius:0;-webkit-mask-image:url('data:image/svg+xml;utf8,<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50"/></svg>');mask-image:url('data:image/svg+xml;utf8,<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50"/></svg>');mask-mode:alpha;-webkit-mask-position:center;mask-position:center;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-size:contain;mask-size:contain}}:root :where(.wp-block-image.is-style-rounded img,.wp-block-image .is-style-rounded img){border-radius:9999px}.wp-block-image figure{margin:0}.wp-lightbox-container{display:flex;flex-direction:column;position:relative}.wp-lightbox-container img{cursor:zoom-in}.wp-lightbox-container img:hover+button{opacity:1}.wp-lightbox-container button{align-items:center;backdrop-filter:blur(16px) saturate(180%);background-color:#5a5a5a40;border:none;border-radius:4px;cursor:zoom-in;display:flex;height:20px;justify-content:center;opacity:0;padding:0;position:absolute;right:16px;text-align:center;top:16px;width:20px;z-index:100}@media not (prefers-reduced-motion){.wp-lightbox-container button{transition:opacity .2s ease}}.wp-lightbox-container button:focus-visible{outline:3px auto #5a5a5a40;outline:3px auto -webkit-focus-ring-color;outline-offset:3px}.wp-lightbox-container button:hover{cursor:pointer;opacity:1}.wp-lightbox-container button:focus{opacity:1}.wp-lightbox-container button:focus,.wp-lightbox-container button:hover,.wp-lightbox-container button:not(:hover):not(:active):not(.has-background){background-color:#5a5a5a40;border:none}.wp-lightbox-overlay{box-sizing:border-box;cursor:zoom-out;height:100vh;left:0;overflow:hidden;position:fixed;top:0;visibility:hidden;width:100%;z-index:100000}.wp-lightbox-overlay .wp-lightbox-close-button{align-items:center;cursor:pointer;display:flex;font-family:inherit;gap:8px;justify-content:center;line-height:1;min-height:40px;min-width:40px;padding:0 4px;position:absolute;right:calc(env(safe-area-inset-right) + 16px);top:calc(env(safe-area-inset-top) + 16px);z-index:5000000}.wp-lightbox-overlay .wp-lightbox-close-button:focus,.wp-lightbox-overlay .wp-lightbox-close-button:hover,.wp-lightbox-overlay .wp-lightbox-close-button:not(:hover):not(:active):not(.has-background){background:none;border:none}.wp-lightbox-overlay .wp-lightbox-close-button:has(.wp-lightbox-close-text:not([hidden])) .wp-lightbox-close-icon svg{height:1em;width:1em}.wp-lightbox-overlay .wp-lightbox-close-icon svg{display:block}.wp-lightbox-overlay .wp-lightbox-navigation-button-next,.wp-lightbox-overlay .wp-lightbox-navigation-button-prev{align-items:center;bottom:16px;cursor:pointer;display:flex;font-family:inherit;gap:4px;justify-content:center;line-height:1;min-height:40px;min-width:40px;padding:0 8px;position:absolute;z-index:2000002}.wp-lightbox-overlay .wp-lightbox-navigation-button-next[hidden],.wp-lightbox-overlay .wp-lightbox-navigation-button-prev[hidden]{display:none}@media (min-width:960px){.wp-lightbox-overlay .wp-lightbox-navigation-button-next,.wp-lightbox-overlay .wp-lightbox-navigation-button-prev{bottom:50%;transform:translateY(-50%)}}.wp-lightbox-overlay .wp-lightbox-navigation-button-next:focus,.wp-lightbox-overlay .wp-lightbox-navigation-button-next:hover,.wp-lightbox-overlay .wp-lightbox-navigation-button-next:not(:hover):not(:active):not(.has-background),.wp-lightbox-overlay .wp-lightbox-navigation-button-prev:focus,.wp-lightbox-overlay .wp-lightbox-navigation-button-prev:hover,.wp-lightbox-overlay .wp-lightbox-navigation-button-prev:not(:hover):not(:active):not(.has-background){background:none;border:none;padding:0 8px}.wp-lightbox-overlay .wp-lightbox-navigation-button-next:has(.wp-lightbox-navigation-text:not([hidden])) .wp-lightbox-navigation-icon svg,.wp-lightbox-overlay .wp-lightbox-navigation-button-prev:has(.wp-lightbox-navigation-text:not([hidden])) .wp-lightbox-navigation-icon svg{display:block;height:1.5em;width:1.5em}.wp-lightbox-overlay .wp-lightbox-navigation-button-prev{left:calc(env(safe-area-inset-left) + 16px)}.wp-lightbox-overlay .wp-lightbox-navigation-button-next{right:calc(env(safe-area-inset-right) + 16px)}.wp-lightbox-overlay .wp-lightbox-navigation-icon svg{vertical-align:middle}.wp-lightbox-overlay .lightbox-image-container{height:var(--wp--lightbox-container-height);left:50%;overflow:hidden;position:absolute;top:50%;transform:translate(-50%,-50%);transform-origin:top left;width:var(--wp--lightbox-container-width);z-index:2000001}.wp-lightbox-overlay .wp-block-image{align-items:center;box-sizing:border-box;display:flex;height:100%;justify-content:center;margin:0;position:relative;transform-origin:0 0;width:100%;z-index:3000000}.wp-lightbox-overlay .wp-block-image img{height:var(--wp--lightbox-image-height);min-height:var(--wp--lightbox-image-height);min-width:var(--wp--lightbox-image-width);width:var(--wp--lightbox-image-width)}.wp-lightbox-overlay .wp-block-image figcaption{display:none}.wp-lightbox-overlay button{background:none;border:none}.wp-lightbox-overlay .scrim{background-color:#fff;height:100%;opacity:.9;position:absolute;width:100%;z-index:2000000}.wp-lightbox-overlay.active{visibility:visible}@media not (prefers-reduced-motion){.wp-lightbox-overlay.active{animation:turn-on-visibility .25s both}.wp-lightbox-overlay.active img{animation:turn-on-visibility .35s both}.wp-lightbox-overlay.show-closing-animation:not(.active){animation:turn-off-visibility .35s both}.wp-lightbox-overlay.show-closing-animation:not(.active) img{animation:turn-off-visibility .25s both}.wp-lightbox-overlay.zoom.active{animation:none;opacity:1;visibility:visible}.wp-lightbox-overlay.zoom.active .lightbox-image-container{animation:lightbox-zoom-in .4s}.wp-lightbox-overlay.zoom.active .lightbox-image-container img{animation:none}.wp-lightbox-overlay.zoom.active .scrim{animation:turn-on-visibility .4s forwards}.wp-lightbox-overlay.zoom.show-closing-animation:not(.active){animation:none}.wp-lightbox-overlay.zoom.show-closing-animation:not(.active) .lightbox-image-container{animation:lightbox-zoom-out .4s}.wp-lightbox-overlay.zoom.show-closing-animation:not(.active) .lightbox-image-container img{animation:none}.wp-lightbox-overlay.zoom.show-closing-animation:not(.active) .scrim{animation:turn-off-visibility .4s forwards}}@keyframes show-content-image{0%{visibility:hidden}99%{visibility:hidden}to{visibility:visible}}@keyframes turn-on-visibility{0%{opacity:0}to{opacity:1}}@keyframes turn-off-visibility{0%{opacity:1;visibility:visible}99%{opacity:0;visibility:visible}to{opacity:0;visibility:hidden}}@keyframes lightbox-zoom-in{0%{transform:translate(calc((-100vw + var(--wp--lightbox-scrollbar-width))/2 + var(--wp--lightbox-initial-left-position)),calc(-50vh + var(--wp--lightbox-initial-top-position))) scale(var(--wp--lightbox-scale))}to{transform:translate(-50%,-50%) scale(1)}}@keyframes lightbox-zoom-out{0%{transform:translate(-50%,-50%) scale(1);visibility:visible}99%{visibility:visible}to{transform:translate(calc((-100vw + var(--wp--lightbox-scrollbar-width))/2 + var(--wp--lightbox-initial-left-position)),calc(-50vh + var(--wp--lightbox-initial-top-position))) scale(var(--wp--lightbox-scale));visibility:hidden}}

</style>
<style id="wp-block-list-inline-css">
ol,ul{box-sizing:border-box}:root :where(.wp-block-list.has-background){padding:1.25em 2.375em}

</style>
<style id="wp-block-paragraph-inline-css">
.is-small-text{font-size:.875em}.is-regular-text{font-size:1em}.is-large-text{font-size:2.25em}.is-larger-text{font-size:3em}.has-drop-cap:not(:focus):first-letter{float:left;font-size:8.4em;font-style:normal;font-weight:100;line-height:.68;margin:.05em .1em 0 0;text-transform:uppercase}body.rtl .has-drop-cap:not(:focus):first-letter{float:none;margin-left:.1em}p.has-drop-cap.has-background{overflow:hidden}:root :where(p.has-background){padding:1.25em 2.375em}:where(p.has-text-color:not(.has-link-color)) a{color:inherit}p.has-text-align-left[style*="writing-mode:vertical-lr"],p.has-text-align-right[style*="writing-mode:vertical-rl"]{rotate:180deg}

</style>
<style id="wp-block-spacer-inline-css">
.wp-block-spacer{clear:both}

</style>

<style id="classic-theme-styles-inline-css">

.wp-block-button__link{color:#fff;background-color:#32373c;border-radius:9999px;box-shadow:none;text-decoration:none;padding:calc(.667em + 2px) calc(1.333em + 2px);font-size:1.125em}.wp-block-file__button{background:#32373c;color:#fff;text-decoration:none}

</style>

<style id="global-styles-inline-css">
:root{--wp--preset--aspect-ratio--square: 1;--wp--preset--aspect-ratio--4-3: 4/3;--wp--preset--aspect-ratio--3-4: 3/4;--wp--preset--aspect-ratio--3-2: 3/2;--wp--preset--aspect-ratio--2-3: 2/3;--wp--preset--aspect-ratio--16-9: 16/9;--wp--preset--aspect-ratio--9-16: 9/16;--wp--preset--color--black: var(--black);--wp--preset--color--cyan-bluish-gray: #abb8c3;--wp--preset--color--white: #ffffff;--wp--preset--color--pale-pink: #f78da7;--wp--preset--color--vivid-red: #cf2e2e;--wp--preset--color--luminous-vivid-orange: #ff6900;--wp--preset--color--luminous-vivid-amber: #fcb900;--wp--preset--color--light-green-cyan: #7bdcb5;--wp--preset--color--vivid-green-cyan: #00d084;--wp--preset--color--pale-cyan-blue: #8ed1fc;--wp--preset--color--vivid-cyan-blue: #0693e3;--wp--preset--color--vivid-purple: #9b51e0;--wp--preset--color--contrast: var(--contrast);--wp--preset--color--contrast-2: var(--contrast-2);--wp--preset--color--contrast-3: var(--contrast-3);--wp--preset--color--base: var(--base);--wp--preset--color--base-2: var(--base-2);--wp--preset--color--base-3: var(--base-3);--wp--preset--color--accent: var(--accent);--wp--preset--color--pink: var(--pink);--wp--preset--color--blue: var(--blue);--wp--preset--color--dark-blue: var(--dark-blue);--wp--preset--color--darkpink: var(--darkpink);--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg,rgb(6,147,227) 0%,rgb(155,81,224) 100%);--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%);--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg,rgb(252,185,0) 0%,rgb(255,105,0) 100%);--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg,rgb(255,105,0) 0%,rgb(207,46,46) 100%);--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg,rgb(238,238,238) 0%,rgb(169,184,195) 100%);--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg,rgb(74,234,220) 0%,rgb(151,120,209) 20%,rgb(207,42,186) 40%,rgb(238,44,130) 60%,rgb(251,105,98) 80%,rgb(254,248,76) 100%);--wp--preset--gradient--blush-light-purple: linear-gradient(135deg,rgb(255,206,236) 0%,rgb(152,150,240) 100%);--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg,rgb(254,205,165) 0%,rgb(254,45,45) 50%,rgb(107,0,62) 100%);--wp--preset--gradient--luminous-dusk: linear-gradient(135deg,rgb(255,203,112) 0%,rgb(199,81,192) 50%,rgb(65,88,208) 100%);--wp--preset--gradient--pale-ocean: linear-gradient(135deg,rgb(255,245,203) 0%,rgb(182,227,212) 50%,rgb(51,167,181) 100%);--wp--preset--gradient--electric-grass: linear-gradient(135deg,rgb(202,248,128) 0%,rgb(113,206,126) 100%);--wp--preset--gradient--midnight: linear-gradient(135deg,rgb(2,3,129) 0%,rgb(40,116,252) 100%);--wp--preset--font-size--small: 13px;--wp--preset--font-size--medium: 20px;--wp--preset--font-size--large: 36px;--wp--preset--font-size--x-large: 42px;--wp--preset--spacing--20: 0.44rem;--wp--preset--spacing--30: 0.67rem;--wp--preset--spacing--40: 1rem;--wp--preset--spacing--50: 1.5rem;--wp--preset--spacing--60: 2.25rem;--wp--preset--spacing--70: 3.38rem;--wp--preset--spacing--80: 5.06rem;--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);--wp--preset--shadow--outlined: 6px 6px 0px -3px rgb(255, 255, 255), 6px 6px rgb(0, 0, 0);--wp--preset--shadow--crisp: 6px 6px 0px rgb(0, 0, 0);}:where(body) { margin: 0; }:where(.is-layout-flex){gap: 0.5em;}:where(.is-layout-grid){gap: 0.5em;}body .is-layout-flex{display: flex;}.is-layout-flex{flex-wrap: wrap;align-items: center;}.is-layout-flex > :is(*, div){margin: 0;}body .is-layout-grid{display: grid;}.is-layout-grid > :is(*, div){margin: 0;}body{padding-top: 0px;padding-right: 0px;padding-bottom: 0px;padding-left: 0px;}:root :where(.wp-element-button, .wp-block-button__link){background-color: #32373c;border-width: 0;color: #fff;font-family: inherit;font-size: inherit;font-style: inherit;font-weight: inherit;letter-spacing: inherit;line-height: inherit;padding-top: calc(0.667em + 2px);padding-right: calc(1.333em + 2px);padding-bottom: calc(0.667em + 2px);padding-left: calc(1.333em + 2px);text-decoration: none;text-transform: inherit;}.has-black-color{color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-color{color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-color{color: var(--wp--preset--color--white) !important;}.has-pale-pink-color{color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-color{color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-color{color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-color{color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-color{color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-color{color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-color{color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-color{color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-color{color: var(--wp--preset--color--vivid-purple) !important;}.has-contrast-color{color: var(--wp--preset--color--contrast) !important;}.has-contrast-2-color{color: var(--wp--preset--color--contrast-2) !important;}.has-contrast-3-color{color: var(--wp--preset--color--contrast-3) !important;}.has-base-color{color: var(--wp--preset--color--base) !important;}.has-base-2-color{color: var(--wp--preset--color--base-2) !important;}.has-base-3-color{color: var(--wp--preset--color--base-3) !important;}.has-accent-color{color: var(--wp--preset--color--accent) !important;}.has-pink-color{color: var(--wp--preset--color--pink) !important;}.has-blue-color{color: var(--wp--preset--color--blue) !important;}.has-dark-blue-color{color: var(--wp--preset--color--dark-blue) !important;}.has-darkpink-color{color: var(--wp--preset--color--darkpink) !important;}.has-black-background-color{background-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-background-color{background-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-background-color{background-color: var(--wp--preset--color--white) !important;}.has-pale-pink-background-color{background-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-background-color{background-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-background-color{background-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-background-color{background-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-background-color{background-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-background-color{background-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-background-color{background-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-background-color{background-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-background-color{background-color: var(--wp--preset--color--vivid-purple) !important;}.has-contrast-background-color{background-color: var(--wp--preset--color--contrast) !important;}.has-contrast-2-background-color{background-color: var(--wp--preset--color--contrast-2) !important;}.has-contrast-3-background-color{background-color: var(--wp--preset--color--contrast-3) !important;}.has-base-background-color{background-color: var(--wp--preset--color--base) !important;}.has-base-2-background-color{background-color: var(--wp--preset--color--base-2) !important;}.has-base-3-background-color{background-color: var(--wp--preset--color--base-3) !important;}.has-accent-background-color{background-color: var(--wp--preset--color--accent) !important;}.has-pink-background-color{background-color: var(--wp--preset--color--pink) !important;}.has-blue-background-color{background-color: var(--wp--preset--color--blue) !important;}.has-dark-blue-background-color{background-color: var(--wp--preset--color--dark-blue) !important;}.has-darkpink-background-color{background-color: var(--wp--preset--color--darkpink) !important;}.has-black-border-color{border-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-border-color{border-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-border-color{border-color: var(--wp--preset--color--white) !important;}.has-pale-pink-border-color{border-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-border-color{border-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-border-color{border-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-border-color{border-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-border-color{border-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-border-color{border-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-border-color{border-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-border-color{border-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-border-color{border-color: var(--wp--preset--color--vivid-purple) !important;}.has-contrast-border-color{border-color: var(--wp--preset--color--contrast) !important;}.has-contrast-2-border-color{border-color: var(--wp--preset--color--contrast-2) !important;}.has-contrast-3-border-color{border-color: var(--wp--preset--color--contrast-3) !important;}.has-base-border-color{border-color: var(--wp--preset--color--base) !important;}.has-base-2-border-color{border-color: var(--wp--preset--color--base-2) !important;}.has-base-3-border-color{border-color: var(--wp--preset--color--base-3) !important;}.has-accent-border-color{border-color: var(--wp--preset--color--accent) !important;}.has-pink-border-color{border-color: var(--wp--preset--color--pink) !important;}.has-blue-border-color{border-color: var(--wp--preset--color--blue) !important;}.has-dark-blue-border-color{border-color: var(--wp--preset--color--dark-blue) !important;}.has-darkpink-border-color{border-color: var(--wp--preset--color--darkpink) !important;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;}.has-light-green-cyan-to-vivid-green-cyan-gradient-background{background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;}.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;}.has-luminous-vivid-orange-to-vivid-red-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;}.has-very-light-gray-to-cyan-bluish-gray-gradient-background{background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;}.has-cool-to-warm-spectrum-gradient-background{background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;}.has-blush-light-purple-gradient-background{background: var(--wp--preset--gradient--blush-light-purple) !important;}.has-blush-bordeaux-gradient-background{background: var(--wp--preset--gradient--blush-bordeaux) !important;}.has-luminous-dusk-gradient-background{background: var(--wp--preset--gradient--luminous-dusk) !important;}.has-pale-ocean-gradient-background{background: var(--wp--preset--gradient--pale-ocean) !important;}.has-electric-grass-gradient-background{background: var(--wp--preset--gradient--electric-grass) !important;}.has-midnight-gradient-background{background: var(--wp--preset--gradient--midnight) !important;}.has-small-font-size{font-size: var(--wp--preset--font-size--small) !important;}.has-medium-font-size{font-size: var(--wp--preset--font-size--medium) !important;}.has-large-font-size{font-size: var(--wp--preset--font-size--large) !important;}.has-x-large-font-size{font-size: var(--wp--preset--font-size--x-large) !important;}

</style>

<link rel='stylesheet' id='blueflamingo-frontend-css' href='https://www.blueflamingo.co.uk/wp-content/plugins/blueflamingo/assets/css/frontend.css?ver=2.1.20' media='all' />
<link rel='stylesheet' id='slick-slider-css-css' href='{{ asset("assets/vendor/css/slick.min.css") }}' media='all' />
<link rel='stylesheet' id='slick-slider-theme-css-css' href='{{ asset("assets/vendor/css/slick-theme.min.css") }}' media='all' />
<link rel='stylesheet' id='aos-animation-css-css' href='{{ asset("assets/vendor/css/aos.css") }}' media='all' />
<link rel='stylesheet' id='custom-fonts-css' href='{{ asset("assets/vendor/css/fonts.css") }}' media='all' />
<link rel='stylesheet' id='main-css-css' href='{{ asset("assets/vendor/css/theme-style.css") }}' media='all' />
<link rel='stylesheet' id='generate-style-css' href='https://www.blueflamingo.co.uk/wp-content/themes/generatepress/assets/css/main.min.css?ver=1785332213' media='all' />
<style id="generate-style-inline-css">
body{background-color:rgba(247,249,250,0);color:var(--contrast);}a{color:var(--pink);}a{text-decoration:underline;}.entry-title a, .site-branding a, a.button, .wp-block-button__link, .main-navigation a{text-decoration:none;}a:hover, a:focus, a:active{color:var(--pink);}.grid-container{max-width:3000px;}.wp-block-group__inner-container{max-width:3000px;margin-left:auto;margin-right:auto;}.site-header .header-image{width:400px;}:root{--contrast:#1E1E1E;--contrast-2:#575760;--contrast-3:#b2b2be;--base:#f0f0f0;--base-2:#f7f8f9;--base-3:#ffffff;--accent:#1e73be;--pink:#F735F5;--blue:#00B7E5;--dark-blue:#4773EC;--black:#000000;--darkpink:#b513b3;}:root .has-contrast-color{color:var(--contrast);}:root .has-contrast-background-color{background-color:var(--contrast);}:root .has-contrast-2-color{color:var(--contrast-2);}:root .has-contrast-2-background-color{background-color:var(--contrast-2);}:root .has-contrast-3-color{color:var(--contrast-3);}:root .has-contrast-3-background-color{background-color:var(--contrast-3);}:root .has-base-color{color:var(--base);}:root .has-base-background-color{background-color:var(--base);}:root .has-base-2-color{color:var(--base-2);}:root .has-base-2-background-color{background-color:var(--base-2);}:root .has-base-3-color{color:var(--base-3);}:root .has-base-3-background-color{background-color:var(--base-3);}:root .has-accent-color{color:var(--accent);}:root .has-accent-background-color{background-color:var(--accent);}:root .has-pink-color{color:var(--pink);}:root .has-pink-background-color{background-color:var(--pink);}:root .has-blue-color{color:var(--blue);}:root .has-blue-background-color{background-color:var(--blue);}:root .has-dark-blue-color{color:var(--dark-blue);}:root .has-dark-blue-background-color{background-color:var(--dark-blue);}:root .has-black-color{color:var(--black);}:root .has-black-background-color{background-color:var(--black);}:root .has-darkpink-color{color:var(--darkpink);}:root .has-darkpink-background-color{background-color:var(--darkpink);}body, button, input, select, textarea{font-family:Oxygen, sans-serif;font-weight:300;font-size:1.2rem;}h1, h2, h3, h4, h5, h6{font-family:Sora, sans-serif;font-weight:500;}.top-bar{background-color:var(--black);color:#ffffff;}.top-bar a{color:#ffffff;}.top-bar a:hover{color:var(--pink);}.main-title a,.main-title a:hover{color:var(--contrast);}.site-description{color:var(--contrast-2);}.main-navigation,.main-navigation ul ul{background-color:var(--base-3);}.main-navigation .main-nav ul li a, .main-navigation .menu-toggle, .main-navigation .menu-bar-items{color:var(--contrast);}.main-navigation .main-nav ul li:not([class*="current-menu-"]):hover > a, .main-navigation .main-nav ul li:not([class*="current-menu-"]):focus > a, .main-navigation .main-nav ul li.sfHover:not([class*="current-menu-"]) > a, .main-navigation .menu-bar-item:hover > a, .main-navigation .menu-bar-item.sfHover > a{color:var(--accent);}button.menu-toggle:hover,button.menu-toggle:focus{color:var(--contrast);}.main-navigation .main-nav ul li[class*="current-menu-"] > a{color:var(--accent);}.navigation-search input[type="search"],.navigation-search input[type="search"]:active, .navigation-search input[type="search"]:focus, .main-navigation .main-nav ul li.search-item.active > a, .main-navigation .menu-bar-items .search-item.active > a{color:var(--accent);}.main-navigation ul ul{background-color:var(--base);}.entry-title a{color:var(--contrast);}.entry-title a:hover{color:var(--contrast-2);}.entry-meta{color:var(--contrast-2);}.sidebar .widget{background-color:var(--base-3);}.footer-widgets{background-color:var(--base-3);}.site-info{background-color:var(--base-3);}input[type="text"],input[type="email"],input[type="url"],input[type="password"],input[type="search"],input[type="tel"],input[type="number"],textarea,select{color:var(--contrast);background-color:var(--base-2);border-color:var(--base);}input[type="text"]:focus,input[type="email"]:focus,input[type="url"]:focus,input[type="password"]:focus,input[type="search"]:focus,input[type="tel"]:focus,input[type="number"]:focus,textarea:focus,select:focus{color:var(--contrast);background-color:var(--base-2);border-color:var(--contrast-3);}button,html input[type="button"],input[type="reset"],input[type="submit"],a.button,a.wp-block-button__link:not(.has-background){color:#ffffff;background-color:#55555e;}button:hover,html input[type="button"]:hover,input[type="reset"]:hover,input[type="submit"]:hover,a.button:hover,button:focus,html input[type="button"]:focus,input[type="reset"]:focus,input[type="submit"]:focus,a.button:focus,a.wp-block-button__link:not(.has-background):active,a.wp-block-button__link:not(.has-background):focus,a.wp-block-button__link:not(.has-background):hover{color:#ffffff;background-color:#3f4047;}a.generate-back-to-top{background-color:rgba( 0,0,0,0.4 );color:#ffffff;}a.generate-back-to-top:hover,a.generate-back-to-top:focus{background-color:rgba( 0,0,0,0.6 );color:#ffffff;}:root{--gp-search-modal-bg-color:var(--base-3);--gp-search-modal-text-color:var(--contrast);--gp-search-modal-overlay-bg-color:rgba(0,0,0,0.2);}@media (max-width: 768px){.main-navigation .menu-bar-item:hover > a, .main-navigation .menu-bar-item.sfHover > a{background:none;color:var(--contrast);}}.inside-header{padding:0px;}.nav-below-header .main-navigation .inside-navigation.grid-container, .nav-above-header .main-navigation .inside-navigation.grid-container{padding:0px 20px 0px 20px;}.separate-containers .inside-article, .separate-containers .comments-area, .separate-containers .page-header, .separate-containers .paging-navigation, .one-container .site-content, .inside-page-header{padding:0px;}.site-main .wp-block-group__inner-container{padding:0px;}.separate-containers .paging-navigation{padding-top:20px;padding-bottom:20px;}.entry-content .alignwide, body:not(.no-sidebar) .entry-content .alignfull{margin-left:-0px;width:calc(100% + 0px);max-width:calc(100% + 0px);}.one-container.right-sidebar .site-main,.one-container.both-right .site-main{margin-right:0px;}.one-container.left-sidebar .site-main,.one-container.both-left .site-main{margin-left:0px;}.one-container.both-sidebars .site-main{margin:0px;}.sidebar .widget, .page-header, .widget-area .main-navigation, .site-main > *{margin-bottom:0px;}.separate-containers .site-main{margin:0px;}.both-right .inside-left-sidebar,.both-left .inside-left-sidebar{margin-right:0px;}.both-right .inside-right-sidebar,.both-left .inside-right-sidebar{margin-left:0px;}.one-container.archive .post:not(:last-child):not(.is-loop-template-item), .one-container.blog .post:not(:last-child):not(.is-loop-template-item){padding-bottom:0px;}.separate-containers .featured-image{margin-top:0px;}.separate-containers .inside-right-sidebar, .separate-containers .inside-left-sidebar{margin-top:0px;margin-bottom:0px;}.rtl .menu-item-has-children .dropdown-menu-toggle{padding-left:20px;}.rtl .main-navigation .main-nav ul li.menu-item-has-children > a{padding-right:20px;}.widget-area .widget{padding:0px;}@media (max-width:768px){.separate-containers .inside-article, .separate-containers .comments-area, .separate-containers .page-header, .separate-containers .paging-navigation, .one-container .site-content, .inside-page-header{padding:0px;}.site-main .wp-block-group__inner-container{padding:0px;}.inside-top-bar{padding-right:30px;padding-left:30px;}.inside-header{padding-right:30px;padding-left:30px;}.widget-area .widget{padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;}.footer-widgets-container{padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px;}.inside-site-info{padding-right:30px;padding-left:30px;}.entry-content .alignwide, body:not(.no-sidebar) .entry-content .alignfull{margin-left:-0px;width:calc(100% + 0px);max-width:calc(100% + 0px);}.one-container .site-main .paging-navigation{margin-bottom:0px;}}.is-right-sidebar{width:15%;}.is-left-sidebar{width:15%;}.site-content .content-area{width:100%;}@media (max-width: 768px){.main-navigation .menu-toggle,.sidebar-nav-mobile:not(#sticky-placeholder){display:block;}.main-navigation ul,.gen-sidebar-nav,.main-navigation:not(.slideout-navigation):not(.toggled) .main-nav > ul,.has-inline-mobile-toggle #site-navigation .inside-navigation > *:not(.navigation-search):not(.main-nav){display:none;}.nav-align-right .inside-navigation,.nav-align-center .inside-navigation{justify-content:space-between;}.has-inline-mobile-toggle .mobile-menu-control-wrapper{display:flex;flex-wrap:wrap;}.has-inline-mobile-toggle .inside-header{flex-direction:row;text-align:left;flex-wrap:wrap;}.has-inline-mobile-toggle .header-widget,.has-inline-mobile-toggle #site-navigation{flex-basis:100%;}.nav-float-left .has-inline-mobile-toggle #site-navigation{order:10;}}
.dynamic-author-image-rounded{border-radius:100%;}.dynamic-featured-image, .dynamic-author-image{vertical-align:middle;}.one-container.blog .dynamic-content-template:not(:last-child), .one-container.archive .dynamic-content-template:not(:last-child){padding-bottom:0px;}.dynamic-entry-excerpt > p:last-child{margin-bottom:0px;}
.post-image:not(:first-child), .page-content:not(:first-child), .entry-content:not(:first-child), .entry-summary:not(:first-child), footer.entry-meta{margin-top:0em;}.post-image-above-header .inside-article div.featured-image, .post-image-above-header .inside-article div.post-image{margin-bottom:0em;}

</style>
<link rel='stylesheet' id='generate-child-css' href='{{ asset("assets/vendor/css/theme-style.css") }}' media='all' />

<link rel='stylesheet' id='generateblocks-global-css' href='{{ asset("assets/vendor/css/generateblocks-global.css") }}' media='all' />
<link rel='stylesheet' id='generateblocks-css' href='{{ asset("assets/vendor/css/generateblocks-6.css") }}' media='all' />
<link rel='stylesheet' id='generate-secondary-nav-css' href='https://www.blueflamingo.co.uk/wp-content/plugins/gp-premium/secondary-nav/functions/css/main.min.css?ver=2.5.6' media='all' />
<style id="generate-secondary-nav-inline-css">
.secondary-navigation{background-color:#636363;}.secondary-nav-below-header .secondary-navigation .inside-navigation.grid-container, .secondary-nav-above-header .secondary-navigation .inside-navigation.grid-container{padding:0px 20px 0px 20px;}.secondary-navigation .main-nav ul li a,.secondary-navigation .menu-toggle,.secondary-menu-bar-items .menu-bar-item > a{color:#ffffff;}.secondary-navigation .secondary-menu-bar-items{color:#ffffff;}button.secondary-menu-toggle:hover,button.secondary-menu-toggle:focus{color:#ffffff;}.widget-area .secondary-navigation{margin-bottom:0px;}.secondary-navigation ul ul{background-color:#303030;top:auto;}.secondary-navigation .main-nav ul ul li a{color:#ffffff;}.secondary-navigation .main-nav ul li:not([class*="current-menu-"]):hover > a, .secondary-navigation .main-nav ul li:not([class*="current-menu-"]):focus > a, .secondary-navigation .main-nav ul li.sfHover:not([class*="current-menu-"]) > a, .secondary-menu-bar-items .menu-bar-item:hover > a{color:#ffffff;background-color:#303030;}.secondary-navigation .main-nav ul ul li:not([class*="current-menu-"]):hover > a,.secondary-navigation .main-nav ul ul li:not([class*="current-menu-"]):focus > a,.secondary-navigation .main-nav ul ul li.sfHover:not([class*="current-menu-"]) > a{color:#ffffff;background-color:#474747;}.secondary-navigation .main-nav ul li[class*="current-menu-"] > a{color:#222222;background-color:#ffffff;}.secondary-navigation .main-nav ul ul li[class*="current-menu-"] > a{color:#ffffff;background-color:#474747;}.secondary-navigation.toggled .dropdown-menu-toggle:before{display:none;}@media (max-width: 768px) {.secondary-menu-bar-items .menu-bar-item:hover > a{background: none;color: #ffffff;}}

</style>
<link rel='stylesheet' id='generate-secondary-nav-mobile-css' href='https://www.blueflamingo.co.uk/wp-content/plugins/gp-premium/secondary-nav/functions/css/main-mobile.min.css?ver=2.5.6' media='all' />
<script id="jquery-core-js" src="https://www.blueflamingo.co.uk/wp-includes/js/jquery/jquery.min.js?ver=3.7.1"></script>
<script id="jquery-migrate-js" src="https://www.blueflamingo.co.uk/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1"></script>
<link rel="alternate" title="JSON" type="application/json" href="https://www.blueflamingo.co.uk/wp-json/wp/v2/pages/6" />
@php $frontFaviconUrl = optional(\App\Models\Setting::where('key','favicon')->first())->getFirstMediaUrl('logos'); @endphp
<link rel="icon" href="{{ $frontFaviconUrl ?: 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink-150x150.png' }}" sizes="32x32" />
<link rel="icon" href="{{ $frontFaviconUrl ?: 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png' }}" sizes="192x192" />
<link rel="apple-touch-icon" href="{{ $frontFaviconUrl ?: 'https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png' }}" />
<meta name="msapplication-TileImage" content="https://www.blueflamingo.co.uk/wp-content/uploads/2024/06/logo-pink.png" />
<style id="wp-custom-css">
.custom-img-round img {
    border-radius: 45px;
}
.error404 .gb-container.gb-container-aee6db0d {
    max-width: none;
}
.error404 .hide-from-home.hide-from-services-list:nth-child(6), .error404 .hide-from-home.hide-from-services-list:nth-child(3), .error404 .hide-from-home.hide-from-services-list:nth-child(4), .error404 .hide-from-home.hide-from-services-list:nth-child(5), .error404 .hide-from-home.hide-from-services-list:nth-child(2){
	display:none;
}
.error404 .gb-container.gb-container-f5e2896f,
.error404 .gb-container.gb-container-fbfd03dc{
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    row-gap: 18px;
    column-gap: 11px;
}
.error404 .gb-container.gb-container-fbfd03dc .btn-group-item {
    color: var(--black);
}
.error404 h2.gb-headline-e170b6da {
    margin-top: 55px;
}
.postid-256 h2.gb-headline.gb-headline-be5bbee4 {
    margin-top: 0 !important;
}

.custom-accordion .gb-accordion__item {
    border: 1px solid rgb(247, 53, 245);
    margin-bottom: 23px;
    border-radius: 15px;
    align-items: center;
    border-bottom-left-radius: 40px;
    border-bottom-right-radius: 40px;
    border-top-left-radius: 40px;
    border-top-right-radius: 40px;
    border-style: solid;
    border-width: 2px;
    font-size: 1rem;
    font-weight: 400;
		transition: background-color 0.6s ease, border-color 0.6s ease;
}
.custom-accordion .gb-accordion__item:last-child {
    margin-bottom: 0;
}
.custom-accordion .gb-accordion__item:first-child {
    margin-top: 30px;
    display: block;
}
.custom-accordion .gb-accordion__item button {
    background: transparent;
    color: #fff;
	padding: 20px 40px;
}
.custom-accordion .gb-accordion__item button.gb-block-is-current {

}
.custom-accordion .gb-accordion__item button:hover,
.custom-accordion .gb-accordion__item button:active,
.custom-accordion .gb-accordion__item button:focus {
    background-color: transparent;
    color: #fff;transition: background-color 0.6s ease, border-color 0.6s ease;
}
.custom-accordion .gb-accordion__item-open .gb-accordion__content {
    margin: 0px 40px 20px;
}
.custom-accordion .gb-accordion__content p{
	margin-bottom: 0px;
}
.custom-accordion .gb-accordion__content .gb-container {
    background: transparent !important;
    text-align: left;
	padding: 0;
}
.custom-accordion .gb-accordion__item:nth-child(odd) {
    border-color: #333333;
}
.custom-accordion .gb-accordion__item:nth-child(odd):hover {
    background: #f735f5;
    border-color: #f735f5;transition: background-color 0.6s ease, border-color 0.6s ease;
}
a.gb-button-ce5358a1 {
    transition: background-color 0.6s ease, border-color 0.6s ease;
}
.custom-accordion .gb-accordion__item:nth-child(even) {
    border-color: #333333;
}
.custom-accordion .gb-accordion__item:nth-child(even):hover {
    background: #f735f5;
    border-color: #f735f5;transition: background-color 0.6s ease, border-color 0.6s ease;
}
.custom-accordion .gb-accordion__item button .gb-button-text {
    margin-bottom: 0;
    font-size: 16px;
    font-weight: 200;
    line-height: 1;
    margin-top: 1px;
}

.gb-container-67bbcdae{
	display:none;
}

p.gb-headline.gb-headline-30be1f14.gb-headline-text.hero-subheading.text-white {
    max-width: 100%;
    padding: 20px 0 0;
}
p.gb-headline.gb-headline-59d8fd40.gb-headline-text.hero-subheading.text-white{
	max-width: 100%;
}
.gb-container.blog_service_button .gb-icon {
    line-height: 0;
    position: relative;
    top: 0.9px;
}






.page-id-3382 .footer-article-wrapper-container{
	display:none;
}
.page-id-3340 .fractional-team ul li {
    font-size: 16px;
}
div#bf-home-hero-overlay .list_wrapper li::before{
	filter: invert(1);
	top: 20px;
}
.page-id-3340 .gb-container.gb-container-256af77b.webdesign-slider.container .gb-container-90fd7d2b {
    margin-top: 152px;
}
.page-id-3340 h2.gb-headline.gb-headline-ef3823f3.gb-headline-text.hero-heading.text-white {
    font-size: clamp(36px, 4.5vw, 100px);
}
.custom-accordion .gb-accordion__item-open {
    background: #f735f5 !important;
    border-color: #f735f5 !important;
}
.custom-accordion .gb-accordion__item button .gb-button-text {
    font-weight: 400;
    line-height: 1.7;
}
.custom-accordion .gb-accordion__item-open .gb-accordion__content {
    font-weight: 100;
}
.custom-accordion .gb-accordion__item button {
    padding: 17px 40px;
}
figure.gb-block-image.gb-block-image-c51dc562 {
    position: relative;
    bottom: 17px;
}
@media (max-width: 767px) {
.gb-container.gb-container-d3f02182.aos-init.aos-animate {
    padding-bottom: 0;
    margin-bottom: 0;
}
.custom-font-size{
	width: 100% !important;
}
}
@media (max-width: 1024px) and (min-width: 768px) {
  h2.gb-headline-47815aef {
			font-size: 51px;
			font-weight: 700;
	}
}
.no-display{
	display:none;
}
.page-id-3340 .list_wrapper li{
	margin-left: 0px;
}
.feature-includes, .feature-includes > div {
    display: flex;
    align-items: center;
}
.feature-includes.vertical {
    flex-direction: column;
    align-items: baseline;
    gap: 6px;
}
.feature-includes > div {
    gap: 7px;
}
.feature-includes > div img {
	width: 14px;
    height: 14px;
	    position: relative;
    top: 0.5px;
}
.feature-includes.horizontal {
    gap: 20px;
}
.feature-includes.horizontal > div {
    gap: 5px;
}
.feature-includes.horizontal span {
    font-size: 14px;
}
.how-do-we-compare h4 {
    margin-bottom: 25px;
	font-weight: 400;
}
.how-do-we-compare hr {
    margin-bottom: 32px;
    margin-top: 36px;
}
@media( max-width: 1127px ){
	.feature-includes.horizontal {
    flex-wrap: wrap;
}
	.feature-includes.horizontal > div {
    flex: 0 0 calc(47% - 8px);
}
}
.custom-accordion ul {
    color: var(--base-3) !important;
    font-weight: 100;
    font-size: 16px;
	padding: 10px 0 12px;
}
.custom-accordion ul li {
    font-size: 16px;
    margin-bottom: 0px;
	padding-left: 27px !important;
	padding: 2px 0;
}
.custom-accordion ul li:before{
	filter: invert(1);
	top: 14px;
}
.custom-accordion .gb-accordion__item-open .gb-accordion__content {
    max-height: max-content !important;
}
.gb-image-5e80c361{
	display:block;
}
.custom-class-wrapper .list_wrapper li {
    padding-left: 30px;
    position: relative;
    margin-left: 0px;
    margin-bottom: 10px;
    font-size: 16px;
}
.custom-class-wrapper h4.wp-block-heading {
    font-size: 18px !important;
}
.gb-container .wp-block-image picture {
    display: inline-block;
}

@media( max-width: 1043px ){
.gb-container.gb-container-2165ce1a.container, .gb-container.gb-container-e86eb5dd.container {
    width: auto;
    margin-left: 15px;
    margin-right: 15px;
		border-radius: 55px;
}
}

@media( min-width: 767px ){
.page-id-6 h1.gb-headline.gb-headline-471639ed.gb-headline-text.hero-heading.text-white {
    white-space: nowrap;
    font-size: clamp(92px, 5vw + 72px, 170px);
}
.page-id-6 .gb-container.gb-container-0fecaaf9 {
    gap: 40px;
}
}
@media( max-width: 767px ){
.page-id-6 h1.gb-headline.gb-headline-471639ed.gb-headline-text.hero-heading.text-white {
    font-size: 54px;
}
}
@media screen and (min-width: 767px) and (max-width: 1700px) {
    .page-id-6 h1.gb-headline.gb-headline-471639ed.gb-headline-text.hero-heading.text-white {
        font-size: clamp(92px, 5vw + 72px, 110px);
    }
}
.single-portfolio .gb-container-8b1523ac img.gb-image {
    border-radius: 50px;
}

.password-protected .entry-content,
.post-password-form {
    margin-top: 152px;
}
.single-post div#work-section{
	background: #fff !important;
}
.postid-3807 div#heroBg {
    background: url(https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/ai-ebook-hero2.webp) !important;
    background-size: cover !important;
    background-position: bottom !important;
	padding-top: 100px;
    padding-bottom: 0px;
}
@media( max-width: 992px ){
	.postid-3807 .services-hero-section-content#heroOverlay {
		background: url(https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/ai-ebook-hero2.webp) !important;
		background-size: cover !important;
		background-position: bottom !important;
        padding-top: 0px;
        padding-bottom: 50px;
	}
}
.postid-3807 .tile {
    background: transparent;
}
.postid-3807 #heroOverlay{
	background-image: none;
	pointer-events: all;
}
@media( max-width: 767px ){
.postid-3807 h2.gb-headline-471639ed {
		margin: auto;
    margin-bottom: 20px;
}
}
.postid-3807 a.gb-button.gb-button-b03f1585.gb-button-text.border-pink {
    text-decoration: none;
    padding: 30px 60px;
    font-size: 24px;
	border: 2px solid var(--pink);
}
.single-post .btn-group-item {
    color: #000;
}
@media( max-width: 767px ){
.single-post .work-grid-container .work-grid-column {
	width: 100% !important;
}
	}

.single-post section.dynamic-content-template.type-post h2 {
    margin-top: 50px;
}

.single-post .blog-single-btn a{
	font-size: 16px;
	padding: 5px 20px;
}
.single-post .taxonomy-post_tag.blog-single-btn a, .single-post .taxonomy-category.blog-single-btn a{
	pointer-events: auto !important;
}

.single-post section.dynamic-content-template.type-post .work-grid-container h2{
		margin-top: 0px;
}

.single-post .work-grid-container, .single-service .work-grid-container{
    background: #F7F8F9 !important;
    padding: 35px 25px 0;
    width: 400px;
    height: fit-content;
    border-radius: 45px;
}
.single-post .work-grid-container h2, .single-service .work-grid-container h2 {
    margin-bottom: 30px;
}
.single-post .work-grid-container .card-description, .single-service .work-grid-container .card-description {
    margin-bottom: 100px;
	font-size: 1rem;
}
.single-post .work-grid-container .work-main-wrapper:last-child .card-description, .single-service .work-grid-container .work-main-wrapper:last-child .card-description {
    margin-bottom: 50px;
}
@media( max-width: 767px ){
	.single-post .work-grid-container, .single-service .work-grid-container {
			width: 100%;
	}
	 .container, .gb-container.gb-container-2a46f065 {
	    padding-left: 20px;
	    padding-right: 20px;
	}
	#footerOverlay{
		top: -80px;
	}
	#footer-bottom-text {
			padding-left: 15px;
			padding-right: 15px;
	}
}

.h5-to-h1{
    text-transform: none;
    line-height: 1.5;
    color: #1E1E1E;
    word-wrap: break-word;
    box-sizing: inherit;
    font-family: Sora, sans-serif !important;
    margin: 0;
    padding: 0;
    border: 0;
    font-style: inherit;
    font-size: 20px;
    margin-bottom: 20px;
    font-weight: 500;
}
.h2-to-h1{
    word-wrap: break-word;
    pointer-events: none;
    box-sizing: inherit;
    font-family: Sora, sans-serif !important;
    margin: 0;
    padding: 0;
    border: 0;
    font-style: inherit;
    font-size: clamp(18px,2.5vw,35px);
    margin-bottom: 20px;
    line-height: 1.2em;
    text-transform: none;
    font-weight: 400;
    color: #00B7E5;
}
.h2-to-h1-big{
    color: #1E1E1E;
    word-wrap: break-word;
    box-sizing: inherit;
    font-family: Sora, sans-serif !important;
    margin: 0;
    padding: 0;
    border: 0;
    font-style: inherit;
    line-height: 1.2em;
    text-transform: none;
    font-weight: 500;
    font-size: 46px;
    font-size: clamp(32px,3.5vw,46px);
    width: 100%;
    max-width: 892px;
    margin-bottom: 0px;
}
.single-post section.dynamic-content-template.type-post .ai-heading h2 {
    margin-top: 0px;
}
.custom-h3-design{
	font-family: Oxygen, sans-serif !important;
	text-transform: none;
	word-wrap: break-word;
	cursor: pointer !important;
	font-size: 1rem;
	font-weight: 400;
	line-height: 100%;
	text-align: center;
	scroll-behavior: auto !important;
	box-sizing: inherit;
	margin: 0;
	padding: 0;
	border: 0;
	margin-bottom: 0px;
	color: #fff;
}
.custom-h5-review {
	text-transform: none;
    line-height: 1.5;
    color: #1E1E1E;
    word-wrap: break-word;
    scroll-behavior: auto !important;
    box-sizing: inherit;
    font-family: Sora, sans-serif !important;
    margin: 0;
    padding: 0;
    border: 0;
    font-style: inherit;
    font-size: 20px;
    margin-bottom: 20px;
    font-weight: 500;
    text-align: center;
}
@media(max-width: 767px){
	.gb-container.gb-container-ab32f50e {
    width: 100%;
}
}
</style>

<style id="core-block-supports-inline-css">
.wp-elements-5f9865466ed0db6b2a46d6a11892f5be a:where(:not(.wp-element-button)){color:var(--wp--preset--color--base-3);}

</style>
<style>

.contact-btn-grp{display:flex;flex-wrap:wrap;gap:10px 14px;}
.contact-btn-grp .wpcf7-list-item{margin:0;}
.btn-group-item{margin:4px 6px;}
[class*="service-btns"] > div,
[class*="btn-group"] > div{margin:4px 6px;}


.PrimaryNavigation_flyout{z-index:999 !important;}

.PrimaryNavigation_flyout{pointer-events:none;}
#header_menu_box[data-active="true"] .PrimaryNavigation_flyout{pointer-events:auto !important;}
</style>
<style>
.gb-container-0ad1dc09{height:auto;min-height:auto;max-height:auto;display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-start;margin-top:250px;}
.gb-container-0fecaaf9{height:auto;min-height:auto;max-height:auto;display:flex;align-items:flex-end;justify-content:space-between;column-gap:30px;row-gap:30px;padding-bottom:0px;}
.gb-container-6ff7d3e5{width:calc(60% + 30px);display:flex;flex-direction:column;justify-content:flex-start;}
.gb-container-9d8cb712{width:40%;height:100%;display:flex;flex-direction:column;justify-content:center;}
h1.gb-headline-23ca9d75{color:#00b7e5;}
h2.gb-headline-471639ed{font-weight:700;margin-bottom:10px;}
p.gb-headline-5dd01baf{margin-bottom:0px;}
p.gb-headline-67a2beda{margin-bottom:0px;}
@media (max-width: 1024px) {
    .gb-container-0ad1dc09{height:auto;min-height:auto;max-height:auto;display:flex;align-items:flex-start;margin-top:200px;}
    .gb-container-0fecaaf9{display:flex;flex-direction:column;align-items:flex-start;column-gap:0px;row-gap:0px;padding-bottom:0%;}
    .gb-container-6ff7d3e5{width:90%;flex-grow:1;}
    .gb-container-9d8cb712{width:90%;margin-top:20px;}
    h1.gb-headline-23ca9d75{text-align:left;}
}
@media (max-width: 767px) {
    .gb-container-0ad1dc09{display:flex;align-items:flex-start;margin-top:200px;}
    .gb-container-0fecaaf9{display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-end;padding-bottom:0%;}
    .gb-container-6ff7d3e5{width:100%;flex-grow:0;flex-shrink:1;flex-basis:0px;}
    .gb-container-9d8cb712{width:100%;flex-grow:0;flex-shrink:1;margin-top:20px;}
}
</style>
<style>
.single-post-card{position:relative !important;}
.single-post-card .taxonomy-category.post-cat-btn,
.single-post-card .blog-btn{
    position:absolute !important;top:24px !important;left:24px !important;z-index:5 !important;
    display:inline-block;padding:8px 20px;border-radius:999px;
    background:var(--pink,#F735F5);color:#fff;font-size:.9rem;font-weight:600;
}
.gb-container-fd165e3e{position:relative !important;width:100% !important;}
.gb-container-fd165e3e .wp-post-image{width:100% !important;height:100% !important;display:block;}
.tab-btn-wrapper:not(.single-post-page-btn){position:absolute !important;top:24px !important;left:24px !important;z-index:5 !important;display:flex;gap:10px;flex-wrap:wrap;}

.gb-container-720767fb.single-post-page-btn{position:static !important;display:flex !important;flex-wrap:wrap;gap:10px;margin-bottom:50px;}

.gb-container-0909e14f{margin-top:152px;}
.featured-btn{margin:0;}
.featured-btn a{
    display:inline-block;padding:8px 20px;border-radius:999px;
    background:var(--pink,#F735F5);color:#fff;font-size:.9rem;font-weight:600;text-decoration:none;
}
</style>

@stack('styles')
</head>

<body class="@yield('body_class', 'wp-singular wp-theme-generatepress wp-child-theme-generatepress_child no-sidebar nav-float-right one-container header-aligned-left dropdown-hover secondary-nav-below-header secondary-nav-aligned-right sticky-menu-fade')">


<a class="screen-reader-text skip-link" href="#content" title="Skip to content">Skip to content</a><div  class="gb-container gb-container-a9512db6 position-absolute">
<div  class="gb-container gb-container-d1dacb47 container bg-transparent" id="site-header">
<div  class="gb-container gb-container-7701a7e7">

<figure class="gb-block-image gb-block-image-5e80c361"><a href="{{ url('/') }}">
    @if ($websiteLogoUrl)
        <img decoding="async" class="gb-image gb-image-5e80c361 header-image-position" src="{{ $websiteLogoUrl }}" alt="Blue Flamingo Web design in london." title="Blue Flamingo logo" />
    @else
        <img decoding="async" width="559" height="74" class="gb-image gb-image-5e80c361 header-image-position" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1.png" alt="Blue Flamingo Web design in london." title="#34892 - blue flamingo logo - colored 1" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1.png 559w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-300x40.png 300w" sizes="(max-width: 559px) 100vw, 559px" />
    @endif
</a></figure>


<div class="gb-container gb-container-13c8513c">

<a class="gb-button gb-button-ce5358a1 gb-button-text btn-primary header-image-position" href="{{ route('front.web-development') }}#consultation">Start a project</a>


<div class="gb-container gb-container-4de6f776" id="header_menu_box" data-active="false">
    <div id="PrimaryNavigation">
        <button type="button" id="bf-nav-toggle" class="PrimaryNavigation_icon" data-modal-hide="true">
            <div class="PrimaryNavigation_line"></div>
            <div class="PrimaryNavigation_line"></div>
        </button>
        <aside class="PrimaryNavigation_flyout">
            <nav class="PrimaryNavigation_navigation">
                <ul id="header_menu_ul" class="menu">
                    <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="{{ url('/') }}"><span>Home</span></a></li>
                    <li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has-children"><a href="#"><span>Services</span> <svg id="animated-svg" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1rem" width="1rem" xmlns="http://www.w3.org/2000/svg"><path id="plus-icon" d="M5 12h14"></path><path id="minus-icon" d="M5 12h14 M12 5v14"></path></svg></a>
<ul class="sub-menu">
	@forelse ($navServices as $service)
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/' . $service->slug) }}"><span>{{ $service->name }}</span></a></li>
	@empty
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/ai-assisted-development') }}"><span>AI-Assisted Development</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/ai') }}"><span>AI ChatBot</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/web-design-services-in-london') }}"><span>Web Design</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/web-development-in-london') }}"><span>Software Development</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/careplans') }}"><span>Hosting &#038; Maintenance</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/fractional-development') }}"><span>Fractional Development</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/fractional-marketing') }}"><span>Fractional Marketing</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/market-research') }}"><span>Market Research</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/pay-per-click-ppc') }}"><span>Pay Per Click</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/search-engine-optimization') }}"><span>Search Engine Optimisation</span></a></li>
	<li class="menu-item menu-item-type-post_type menu-item-object-service"><a href="{{ url('/services/crm-setup-integration') }}"><span>CRM Setup &amp; Integration</span></a></li>
	@endforelse
</ul>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page"><a href="{{ url('/showcase') }}"><span>Showcase</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page"><a href="{{ url('/news-blog') }}"><span>News &#038; Insights</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page"><a href="{{ route('front.contact') }}"><span>Contact</span></a></li>
@auth
<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="{{ route('front.my-orders') }}"><span>My Orders</span></a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="{{ route('logout') }}"><span>Logout</span></a></li>
@else
<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="{{ route('login') }}"><span>Login</span></a></li>
@endauth
<li class="start_a_project menu-item menu-item-type-custom menu-item-object-custom"><a href="{{ route('front.web-development') }}#consultation"><span>Start a project</span></a></li>

                </ul>
            </nav>
            <div class="PrimaryNavigation_background"></div>
        </aside>
        <figure class="PrimaryNavigation_pageOverlay"></figure>
    </div>


</div>
</div>
</div>
</div>

<div  class="gb-container gb-container-67bbcdae" id="modal_overlay" data-active="false"></div>
</div>

<div class="site grid-container container hfeed" id="page">
				<div class="site-content" id="content">

	<div class="content-area" id="primary">
		<main class="site-main" id="main">
@php
	$bfFlashSuccess = session('success');
	$bfFlashError = session('error') ?: (isset($errors) && $errors->any() ? $errors->first() : null);
@endphp
@if ($bfFlashSuccess || $bfFlashError)
<div id="bf-flash" data-success="{{ $bfFlashSuccess }}" data-error="{{ $bfFlashError }}" style="display:none;"></div>
@endif
@yield('content')
		</main>
	</div>

	</div>
</div>

	</div>


	</div>
</div>


<div class="no-wpr-lazyrender site-footer">
	<div class="gb-container gb-container-504d686e">
<div class="gb-container gb-container-39cf827e bg-black">
<div class="gb-container gb-container-f16a3a77 footer-article-wrapper-container" data-aos="fade-left">
        <h2 class="gb-headline gb-headline-text text-white sub-heading-font-size">{{ $pageData['articles']['heading'] ?? '' }}</h2>
        <div class="footer_posts_slider slick-slider">
                            <div class="slick-slide">
                    <a href="{{ url('/beyond-full-time-hiring-the-rise-of-fractional-development') }}">
                        <img width="1330" height="950" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Beyond-Full-Time-Hiring-The-Rise-of-Fractional-Development.webp" class="attachment-full size-full wp-post-image" alt="fractional development" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Beyond-Full-Time-Hiring-The-Rise-of-Fractional-Development.webp 1330w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Beyond-Full-Time-Hiring-The-Rise-of-Fractional-Development-300x214.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Beyond-Full-Time-Hiring-The-Rise-of-Fractional-Development-1024x731.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Beyond-Full-Time-Hiring-The-Rise-of-Fractional-Development-768x549.webp 768w" sizes="auto, (max-width: 1330px) 100vw, 1330px" />                        <h3>Beyond Full-Time Hiring: The Rise of Fractional Development</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/rapid-development-long-term-stability-what-matters-more-for-ai-web-development') }}">
                        <img width="1357" height="950" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Rapid-Development-Long-Term-Stability-What-Matters-More-for-AI-Web-development.webp" class="attachment-full size-full wp-post-image" alt="AI Web development agency" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Rapid-Development-Long-Term-Stability-What-Matters-More-for-AI-Web-development.webp 1357w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Rapid-Development-Long-Term-Stability-What-Matters-More-for-AI-Web-development-300x210.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Rapid-Development-Long-Term-Stability-What-Matters-More-for-AI-Web-development-1024x717.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Rapid-Development-Long-Term-Stability-What-Matters-More-for-AI-Web-development-768x538.webp 768w" sizes="auto, (max-width: 1357px) 100vw, 1357px" />                        <h3>Rapid Development + Long-Term Stability: What Matters More for AI Web Development</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/managed-wordpress-hosting-what-serious-businesses-actually-need-from-their-provider') }}">
                        <img width="1357" height="950" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Managed-WordPress-Hosting-What-Serious-Businesses-Actually-Need-From-Their-Provider.webp" class="attachment-full size-full wp-post-image" alt="wordpress website hosting london" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Managed-WordPress-Hosting-What-Serious-Businesses-Actually-Need-From-Their-Provider.webp 1357w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Managed-WordPress-Hosting-What-Serious-Businesses-Actually-Need-From-Their-Provider-300x210.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Managed-WordPress-Hosting-What-Serious-Businesses-Actually-Need-From-Their-Provider-1024x717.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/07/Managed-WordPress-Hosting-What-Serious-Businesses-Actually-Need-From-Their-Provider-768x538.webp 768w" sizes="auto, (max-width: 1357px) 100vw, 1357px" />                        <h3>Managed WordPress Hosting: What Serious Businesses Actually Need From Their Provider</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/10k-every-year-for-saas-or-10k-once-for-a-tailored-ai-build') }}">
                        <img width="1780" height="1156" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/10K-Every-Year-for-SaaS…-or-10K-Once-for-a-Tailored-AI-Build-1.webp" class="attachment-full size-full wp-post-image" alt="" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/10K-Every-Year-for-SaaS…-or-10K-Once-for-a-Tailored-AI-Build-1.webp 1780w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/10K-Every-Year-for-SaaS…-or-10K-Once-for-a-Tailored-AI-Build-1-300x195.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/10K-Every-Year-for-SaaS…-or-10K-Once-for-a-Tailored-AI-Build-1-1024x665.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/10K-Every-Year-for-SaaS…-or-10K-Once-for-a-Tailored-AI-Build-1-768x499.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/10K-Every-Year-for-SaaS…-or-10K-Once-for-a-Tailored-AI-Build-1-1536x998.webp 1536w" sizes="auto, (max-width: 1780px) 100vw, 1780px" />                        <h3>£10K+ Every Year for SaaS… or £10K Once for a Tailored AI Build?</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/vibe-coding-vs-ai-accelerated-development-whats-safe-for-real-business-software') }}">
                        <img width="2560" height="1429" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-scaled.webp" class="attachment-full size-full wp-post-image" alt="" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-scaled.webp 2560w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-300x167.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-1024x572.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-768x429.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-1536x857.webp 1536w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/06/Vibe-Coding-vs-AI-Accelerated-Development-Whats-Safe-for-Real-Business-Software-2048x1143.webp 2048w" sizes="auto, (max-width: 2560px) 100vw, 2560px" />                        <h3>Vibe Coding vs AI Accelerated Development: What’s Safe for Real Business Software?</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/how-to-train-your-ai-chatbot-so-it-actually-gives-useful-answers') }}">
                        <img width="1500" height="1047" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/How-to-Train-Your-AI-Chatbot.webp" class="attachment-full size-full wp-post-image" alt="custom ai chatbot in the UK" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/How-to-Train-Your-AI-Chatbot.webp 1500w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/How-to-Train-Your-AI-Chatbot-300x209.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/How-to-Train-Your-AI-Chatbot-1024x715.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/05/How-to-Train-Your-AI-Chatbot-768x536.webp 768w" sizes="auto, (max-width: 1500px) 100vw, 1500px" />                        <h3>How to Train Your AI Chatbot (So It Actually Gives Useful Answers)</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/the-real-difference-between-wordpress-hosting-and-wordpress-management-in-london') }}">
                        <img width="1920" height="1032" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/The-Real-Difference-Between-WordPress-Hosting-and-WordPress-Management-in-Londo.webp" class="attachment-full size-full wp-post-image" alt="" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/The-Real-Difference-Between-WordPress-Hosting-and-WordPress-Management-in-Londo.webp 1920w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/The-Real-Difference-Between-WordPress-Hosting-and-WordPress-Management-in-Londo-300x161.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/The-Real-Difference-Between-WordPress-Hosting-and-WordPress-Management-in-Londo-1024x550.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/The-Real-Difference-Between-WordPress-Hosting-and-WordPress-Management-in-Londo-768x413.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/04/The-Real-Difference-Between-WordPress-Hosting-and-WordPress-Management-in-Londo-1536x826.webp 1536w" sizes="auto, (max-width: 1920px) 100vw, 1920px" />                        <h3>The Real Difference Between WordPress Hosting and WordPress Management in London</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/from-signals-to-solutions-the-end-of-intent-data-in-the-ai-buyer-era') }}">
                        <img width="1920" height="1406" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/From-Signals-to-Solutions-The-End-of-Intent-Data-in-the-AI-Buyer-Era-1.webp" class="attachment-full size-full wp-post-image" alt="" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/From-Signals-to-Solutions-The-End-of-Intent-Data-in-the-AI-Buyer-Era-1.webp 1920w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/From-Signals-to-Solutions-The-End-of-Intent-Data-in-the-AI-Buyer-Era-1-300x220.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/From-Signals-to-Solutions-The-End-of-Intent-Data-in-the-AI-Buyer-Era-1-1024x750.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/From-Signals-to-Solutions-The-End-of-Intent-Data-in-the-AI-Buyer-Era-1-768x562.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/From-Signals-to-Solutions-The-End-of-Intent-Data-in-the-AI-Buyer-Era-1-1536x1125.webp 1536w" sizes="auto, (max-width: 1920px) 100vw, 1920px" />                        <h3>From Signals to Solutions: The End of Intent Data in the AI Buyer Era</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/top-ai-development-trends-shaping-custom-ai-software-in-2026') }}">
                        <img width="1920" height="1048" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/Top-AI-Development-Trends-Shaping-Custom-AI-Software-in-2026.webp" class="attachment-full size-full wp-post-image" alt="" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/Top-AI-Development-Trends-Shaping-Custom-AI-Software-in-2026.webp 1920w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/Top-AI-Development-Trends-Shaping-Custom-AI-Software-in-2026-300x164.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/Top-AI-Development-Trends-Shaping-Custom-AI-Software-in-2026-1024x559.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/Top-AI-Development-Trends-Shaping-Custom-AI-Software-in-2026-768x419.webp 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/Top-AI-Development-Trends-Shaping-Custom-AI-Software-in-2026-1536x838.webp 1536w" sizes="auto, (max-width: 1920px) 100vw, 1920px" />                        <h3>Top AI Development Trends Shaping Custom AI Software in 2026</h3>
                    </a>
                </div>
                                <div class="slick-slide">
                    <a href="{{ url('/how-technology-and-ai-are-powering-smarter-fractional-marketing-services') }}">
                        <img width="1200" height="800" src="https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/4f23ad5e62e3ca0301d453c316b10f70_12_52_00_10_03_2026.webp" class="attachment-full size-full wp-post-image" alt="" decoding="async" loading="lazy" srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/4f23ad5e62e3ca0301d453c316b10f70_12_52_00_10_03_2026.webp 1200w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/4f23ad5e62e3ca0301d453c316b10f70_12_52_00_10_03_2026-300x200.webp 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/4f23ad5e62e3ca0301d453c316b10f70_12_52_00_10_03_2026-1024x683.webp 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2026/03/4f23ad5e62e3ca0301d453c316b10f70_12_52_00_10_03_2026-768x512.webp 768w" sizes="auto, (max-width: 1200px) 100vw, 1200px" />                        <h3>How Technology and AI Are Powering Smarter Fractional Marketing Services</h3>
                    </a>
                </div>
                        </div>


</div>

<div class="gb-container gb-container-62588603 container" data-aos="fade-down">
<div class="gb-container gb-container-590fba90">

<h3 class="gb-headline gb-headline-2d80fd77 gb-headline-text footer-email-heading" data-aos="fade-up"><a href="mailto:{{ \App\Models\Setting::getValue('footer_email', 'hello@blueflamingo.co.uk') }}" target="_blank" rel="noreferrer noopener">{{ $pageData['email']['mail'] ?? \App\Models\Setting::getValue('footer_email', 'hello@blueflamingo.co.uk') }}</a></h3>

</div>

<div class="gb-container gb-container-b04fcbe0">
<div class="gb-container gb-container-adb8a634">
<div class="gb-container gb-container-c55ec73f">

<h3 class="gb-headline gb-headline-bc821efe gb-headline-text">{{$pageData['free']['heading'] ?? ''}}</h3>



<p class="gb-headline gb-headline-926fb843 gb-headline-text">{{$pageData['free']['description'] ?? ''}}</p>


<div class="gb-container gb-container-df569356" id="newsletter">

<div class="wpcf7 no-js" id="wpcf7-f363-o1" lang="en-US" dir="ltr" data-wpcf7-id="363">
<div class="screen-reader-response"><p role="status" aria-live="polite" aria-atomic="true"></p> <ul></ul></div>
<form action="{{ route('newsletter.store') }}" method="POST" class="wpcf7-form init" novalidate="novalidate">
    @csrf
    <div class="newsletter">
        <p>
            <span class="wpcf7-form-control-wrap" data-name="email">
                <input 
                    size="40" 
                    maxlength="400" 
                    class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" 
                    placeholder="Enter your email" 
                    type="email" 
                    name="email" 
                    required 
                />
            </span>
        </p>
        <div class="submit-btn">
            <p>
                <input class="wpcf7-form-control wpcf7-submit has-spinner" type="submit" value="Go" />
            </p>
        </div>
    </div>
</form>
</div>


</div>

<div class="gb-container gb-container-c017b0bb" id="social-media">

<a class="gb-button gb-button-ebd242b2" aria-label="Linked In" id="Linked-In" href="{{ \App\Models\Setting::getValue('linkedin_url', '#') }}" target="_blank" rel="noopener noreferrer"><span class="gb-icon"><svg fill="none" viewBox="0 0 32 32" height="32" width="32" xmlns="http://www.w3.org/2000/svg"> <path fill="white" d="M32 32V20.28C32 14.52 30.76 10.12 24.04 10.12C20.8 10.12 18.64 11.88 17.76 13.56H17.68V10.64H11.32V32H17.96V21.4C17.96 18.6 18.48 15.92 21.92 15.92C25.32 15.92 25.36 19.08 25.36 21.56V31.96H32V32Z"></path> <path fill="white" d="M0.52 10.64H7.16V32H0.52V10.64Z"></path> <path fill="white" d="M3.84 0C1.72 0 0 1.72 0 3.84C0 5.96 1.72 7.72 3.84 7.72C5.96 7.72 7.68 5.96 7.68 3.84C7.68 1.72 5.96 0 3.84 0Z"></path> </svg></span></a>



<a class="gb-button gb-button-6cfbb106" aria-label="Instagram" href="{{ \App\Models\Setting::getValue('instagram_url', '#') }}" target="_blank" rel="noopener noreferrer"><span class="gb-icon"><svg fill="none" viewBox="0 0 32 32" height="32" width="32" xmlns="http://www.w3.org/2000/svg"> <path fill="white" d="M31.9126 9.40812C31.8376 7.70783 31.5627 6.53889 31.1688 5.526C30.7624 4.45083 30.1373 3.48824 29.3183 2.68803C28.5181 1.87537 27.5492 1.2439 26.4865 0.843917C25.4677 0.45004 24.3049 0.175084 22.6046 0.100117C20.8916 0.0188025 20.3478 0 16.0032 0C11.6586 0 11.1148 0.0188025 9.40812 0.0937686C7.70783 0.168735 6.5389 0.443936 5.52624 0.837569C4.45083 1.2439 3.48824 1.86902 2.68803 2.68803C1.87537 3.48824 1.24414 4.45718 0.843917 5.51989C0.45004 6.5389 0.175084 7.70148 0.100117 9.40177C0.0188025 11.1148 0 11.6586 0 16.0032C0 20.3478 0.0188025 20.8916 0.0937686 22.5982C0.168735 24.2985 0.443936 25.4675 0.837813 26.4804C1.24414 27.5555 1.87537 28.5181 2.68803 29.3183C3.48824 30.131 4.45718 30.7625 5.51989 31.1624C6.5389 31.5563 7.70148 31.8313 9.40201 31.9062C11.1084 31.9814 11.6525 32 15.9971 32C20.3417 32 20.8855 31.9814 22.5921 31.9062C24.2924 31.8313 25.4613 31.5563 26.474 31.1624C28.6246 30.331 30.3249 28.6307 31.1563 26.4804C31.55 25.4614 31.8252 24.2985 31.9001 22.5982C31.9751 20.8916 31.9939 20.3478 31.9939 16.0032C31.9939 11.6586 31.9875 11.1148 31.9126 9.40812ZM29.0309 22.4732C28.962 24.036 28.6995 24.8799 28.4807 25.4425C27.943 26.8366 26.8366 27.943 25.4425 28.4807C24.8799 28.6995 24.0299 28.962 22.4732 29.0307C20.7854 29.1059 20.2792 29.1244 16.0095 29.1244C11.7399 29.1244 11.2273 29.1059 9.5456 29.0307C7.98278 28.962 7.13887 28.6995 6.57626 28.4807C5.88251 28.2243 5.25104 27.818 4.73849 27.2867C4.20713 26.7678 3.8008 26.1426 3.5444 25.4489C3.32561 24.8863 3.06311 24.036 2.99449 22.4796C2.91928 20.7917 2.90072 20.2853 2.90072 16.0156C2.90072 11.746 2.91928 11.2334 2.99449 9.55194C3.06311 7.98913 3.32561 7.14522 3.5444 6.5826C3.8008 5.88862 4.20713 5.25739 4.74484 4.74459C5.2635 4.21324 5.88862 3.80691 6.5826 3.55075C7.14522 3.33196 7.99548 3.06946 9.55194 3.0006C11.2398 2.92563 11.7462 2.90683 16.0156 2.90683C20.2916 2.90683 20.7978 2.92563 22.4796 3.0006C24.0424 3.06946 24.8863 3.33196 25.4489 3.55075C26.1426 3.80691 26.7741 4.21324 27.2867 4.74459C27.818 5.2635 28.2243 5.88862 28.4807 6.5826C28.6995 7.14522 28.962 7.99524 29.0309 9.55194C29.1059 11.2398 29.1247 11.746 29.1247 16.0156C29.1247 20.2853 29.1059 20.7854 29.0309 22.4732Z"></path> <path fill="white" d="M16.0032 7.78279C11.4649 7.78279 7.78279 11.4647 7.78279 16.0032C7.78279 20.5417 11.4649 24.2236 16.0032 24.2236C20.5417 24.2236 24.2236 20.5417 24.2236 16.0032C24.2236 11.4647 20.5417 7.78279 16.0032 7.78279ZM16.0032 21.3355C13.059 21.3355 10.6708 18.9476 10.6708 16.0032C10.6708 13.0587 13.059 10.6708 16.0032 10.6708C18.9476 10.6708 21.3355 13.0587 21.3355 16.0032C21.3355 18.9476 18.9476 21.3355 16.0032 21.3355Z"></path> <path fill="white" d="M26.4679 7.45778C26.4679 8.51756 25.6086 9.37686 24.5486 9.37686C23.4888 9.37686 22.6295 8.51756 22.6295 7.45778C22.6295 6.39775 23.4888 5.5387 24.5486 5.5387C25.6086 5.5387 26.4679 6.39775 26.4679 7.45778Z"></path> </svg></span></a>



<a class="gb-button gb-button-ad233b31" aria-label="Facebook" href="{{ \App\Models\Setting::getValue('facebook_url', '#') }}" target="_blank" rel="noopener noreferrer"><span class="gb-icon"><svg fill="none" viewBox="0 0 17 32" height="32" width="17" xmlns="http://www.w3.org/2000/svg"> <path fill="white" d="M10.7806 32V17.4044H15.6778L16.4126 11.7145H10.7806V8.08235C10.7806 6.43552 11.2361 5.31322 13.6003 5.31322L16.6108 5.31198V0.222768C16.0902 0.155113 14.3031 0 12.2231 0C7.87971 0 4.90617 2.65114 4.90617 7.51883V11.7145H-0.00585938V17.4044H4.90617V32H10.7806Z"></path> </svg></span></a>



<a class="gb-button gb-button-19a03ee2" aria-label="X (Twitter)" href="{{ \App\Models\Setting::getValue('twitter_url', '#') }}" target="_blank" rel="noopener noreferrer"><span class="gb-icon"><svg fill="none" viewBox="0 0 32 32" height="32" width="32" xmlns="http://www.w3.org/2000/svg"> <path fill="white" d="M19.2452 13.5498L30.9018 0H28.1395L18.0181 11.7651L9.93421 0H0.610352L12.8348 17.7909L0.610352 32H3.37274L14.0612 19.5756L22.5984 32H31.9223L19.2452 13.5498ZM15.4617 17.9477L4.36807 2.07948H8.61094L28.1408 30.0151H23.898L15.4617 17.9477Z"></path> </svg></span></a>

</div>
</div>
</div>

<div class="gb-container gb-container-e6747dbb">
<div class="gb-container gb-container-157be0c7">
<div class="menu-footer-menu-container"><ul id="menu-footer-menu" class="footer-menu-class"><li id="menu-item-1857" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-1857"><a href="{{ url('/services/web-design-services-in-london') }}">Web Design</a></li>
<li id="menu-item-1859" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-1859"><a href="{{ url('/services/careplans') }}">Hosting &#038; Maintenance</a></li>
<li id="menu-item-3950" class="menu-item menu-item-type-post_type menu-item-object-service menu-item-3950"><a href="{{ url('/services/ai') }}">AI</a></li>
<li id="menu-item-3951" class="menu-item menu-item-type-post_type menu-item-object-service menu-item-3951"><a href="{{ url('/services/fractional-marketing') }}">Fractional Marketing</a></li>
<li id="menu-item-1858" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-1858"><a href="{{ url('/services/web-development-in-london') }}">Software Development</a></li>
<li id="menu-item-1503" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1503"><a href="{{ url('/showcase') }}">Showcase</a></li>
<li id="menu-item-736" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-736"><a href="{{ url('/news-blog') }}">News &#038; Insights</a></li>
<li id="menu-item-737" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-737"><a href="{{ url('/') }}">Contact</a></li>
<li id="menu-item-9001" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-9001"><a href="{{ route('front.privacy-policy') }}">Privacy Policy</a></li>
<li id="menu-item-9002" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-9002"><a href="{{ route('front.terms-and-conditions') }}">Terms &#038; Conditions</a></li>
</ul></div>

</div>

<div class="gb-container gb-container-b9cea16c">

<ul class="wp-block-list address-list has-base-3-color has-text-color has-link-color wp-elements-5f9865466ed0db6b2a46d6a11892f5be">
<li><strong>{{ $pageData['locations']['heading'] ?? '' }}</strong></li>



<li>{{ $pageData['locations']['c1'] ?? '' }}</li>



<li>{{ $pageData['locations']['c2'] ?? '' }}</li>



<li>{{ $pageData['locations']['c3'] ?? '' }}</li>



<li>{{ $pageData['locations']['c4'] ?? '' }}</li>
</ul>

</div>
</div>
</div>
</div>
</div>
</div>

<div class="gb-container gb-container-3eb03c56" id="footer-section">

<div class="footerbg" id="footerBg"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const heroBg = document.getElementById('footerBg');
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
        tile.addEventListener('mouseenter', function () {
            img.style.opacity = 1;
            img.style.transform = 'scale(1)';
            img.style.transition = 'opacity 0.5s, transform 0.5s';
        });
        tile.addEventListener('mouseleave', function () {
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
    window.addEventListener('resize', function () {
        heroBg.innerHTML = ''; 
        populateTiles();
    });

    heroBg.addEventListener('mousemove', handleMouseMove);
});
</script>


<div class="gb-container gb-container-e444b719" id="footerOverlay">
<div class="gb-container gb-container-0f3a5c88">
<div class="gb-container gb-container-2a46f065">

<figure class="gb-block-image gb-block-image-38867f9b">
    @if ($websiteLogoUrl)
        <img loading="lazy" decoding="async" class="gb-image gb-image-38867f9b" src="{{ $websiteLogoUrl }}" alt="Blueflamingo Web design in london." />
    @else
        <img loading="lazy" decoding="async" width="1851" height="245" class="gb-image gb-image-38867f9b" src="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-1.png" alt="Blueflamingo Web design in london." srcset="https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-1.png 1851w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-1-300x40.png 300w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-1-1024x136.png 1024w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-1-768x102.png 768w, https://www.blueflamingo.co.uk/wp-content/uploads/2024/07/34892-blue-flamingo-logo-colored-1-1-1536x203.png 1536w" sizes="auto, (max-width: 1851px) 100vw, 1851px" />
    @endif
</figure>

</div>

<div class="gb-container gb-container-d43fb307">



</div>
</div>
</div>

<div class="gb-container gb-container-99a8e671" id="footer-bottom-text">
    <nav class="footer-custom-other-menu">
        <ul id="other-menu" class="menu">
            <li class="footer-copyright">{{ $pageData['copywright']['line'] ?? \App\Models\Setting::getValue('website_copyright', '© ' . date('Y') . ' Blue Flamingo. All Rights Reserved.') }} | </li>
            <li><a href="{{ url('/faqs') }}" class="">FAQs</a><span class="menu-divider">|</span></li><li><a href="{{ route('front.track-order') }}" class="">Track Order</a><span class="menu-divider">|</span></li><li><a href="{{ url('/privacy-policy') }}" class="">Privacy Policy</a><span class="menu-divider">|</span></li><li><a href="#" class="termly-display-preferences">Cookie Preferences</a><span class="menu-divider">|</span></li>        </ul>
    </nav>
    <style>
        .footer-custom-other-menu .menu {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            align-items: center;
            flex-wrap:wrap;
            justify-content:center;
        }
        .footer-custom-other-menu .menu li {
            margin-right: 5px;
        }
        .footer-custom-other-menu .menu-divider {
            margin-left: 5px;
            color: white;
        }
        .footer-custom-other-menu .menu li a {
            text-decoration: none;
            color:var(--base-3);
        }
        .footer-custom-other-menu .menu li a:hover{
            color:var(--pink);
        }
        .footer-custom-other-menu .menu li:last-child .menu-divider {
            display: none; 
        }
        .footer-custom-other-menu .menu li.footer-copyright {
            margin-right: 5px;
            color:#fff;
        }
    </style>


</div>
</div></div>

<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/generatepress_child/*","/wp-content/themes/generatepress/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
	<script>
    jQuery(document).ready(function() {
        jQuery('.custom-accordion .gb-accordion__item').each(function() {
            const $div = jQuery(this).find('.gb-button-text');
            if ($div.length) {
                const $h3 = jQuery('<h3></h3>').html($div.html()); 

                
                jQuery.each($div[0].attributes, function() {
                    if (this.specified) {
                        $h3.attr(this.name, this.value);
                    }
                });

                
                $div.replaceWith($h3);
            }
        });
    });
    </script>
    <script id="generate-a11y">
!function(){"use strict";if("querySelector"in document&&"addEventListener"in window){var e=document.body;e.addEventListener("pointerdown",(function(){e.classList.add("using-mouse")}),{passive:!0}),e.addEventListener("keydown",(function(){e.classList.remove("using-mouse")}),{passive:!0})}}();
</script>
<script id="hostbox-recaptcha-handler-js-extra">
var recaptchaVars = {"siteKey":"6LcrW0kqAAAAAPWOPf6iXgFybLbA3f9Am_XauPOl","version":"v3","ajaxurl":"https://www.blueflamingo.co.uk/wp-admin/admin-ajax.php","nonce":"c6df7382a1"};

</script>
<script data-minify="1" id="hostbox-recaptcha-handler-js" src="https://www.blueflamingo.co.uk/wp-content/cache/min/1/wp-content/plugins/hostbox-google-recaptcha/js/recaptcha.js?ver=1785720458"></script>
<script id="whatconverts-tracking-script-js-before">
var $wc_load=function(a){return JSON.parse(JSON.stringify(a))},$wc_leads=$wc_leads||{doc:{url:$wc_load(document.URL),ref:$wc_load(document.referrer),search:$wc_load(location.search),hash:$wc_load(location.hash)}};

</script>
<script id="whatconverts-tracking-script-js" src="//s.ksrndkehqnwntyxlhgto.com/112192.js?ver=7.0.2"></script>
<script id="slick-slider-js-js" src="{{ asset('assets/vendor/js/slick.min.js') }}"></script>
<script id="aos-animation-js" src="{{ asset('assets/vendor/js/aos.js') }}"></script>
<script id="my-script-js-extra">
var cardsData = {"3916":{"boxId":"animated-box-3916","blockContainerId":"block-container-3916","loadingScreenId":"loading-screen-3916","loadingBarId":"loading-bar-3916","imageUrls":[],"card_bg":""},"3765":{"boxId":"animated-box-3765","blockContainerId":"block-container-3765","loadingScreenId":"loading-screen-3765","loadingBarId":"loading-bar-3765","imageUrls":[],"card_bg":""},"2713":{"boxId":"animated-box-2713","blockContainerId":"block-container-2713","loadingScreenId":"loading-screen-2713","loadingBarId":"loading-bar-2713","imageUrls":[],"card_bg":""},"1861":{"boxId":"animated-box-1861","blockContainerId":"block-container-1861","loadingScreenId":"loading-screen-1861","loadingBarId":"loading-bar-1861","imageUrls":[],"card_bg":""},"475":{"boxId":"animated-box-475","blockContainerId":"block-container-475","loadingScreenId":"loading-screen-475","loadingBarId":"loading-bar-475","imageUrls":[],"card_bg":""},"1631":{"boxId":"animated-box-1631","blockContainerId":"block-container-1631","loadingScreenId":"loading-screen-1631","loadingBarId":"loading-bar-1631","imageUrls":[],"card_bg":""},"1645":{"boxId":"animated-box-1645","blockContainerId":"block-container-1645","loadingScreenId":"loading-screen-1645","loadingBarId":"loading-bar-1645","imageUrls":[],"card_bg":""},"1651":{"boxId":"animated-box-1651","blockContainerId":"block-container-1651","loadingScreenId":"loading-screen-1651","loadingBarId":"loading-bar-1651","imageUrls":[],"card_bg":""},"1636":{"boxId":"animated-box-1636","blockContainerId":"block-container-1636","loadingScreenId":"loading-screen-1636","loadingBarId":"loading-bar-1636","imageUrls":[],"card_bg":""},"1632":{"boxId":"animated-box-1632","blockContainerId":"block-container-1632","loadingScreenId":"loading-screen-1632","loadingBarId":"loading-bar-1632","imageUrls":[],"card_bg":""}};

</script>
<script id="my-script-js" src="{{ asset('assets/vendor/js/theme-script.js') }}"></script>
<script id="ajax-pagination-js-extra">
var ajaxpagination = {"ajaxurl":"https://www.blueflamingo.co.uk/wp-admin/admin-ajax.php"};

</script>
<script id="ajax-pagination-js" src="{{ asset('assets/vendor/js/ajax-pagination.js') }}"></script>
<script id="generate-menu-js-before">
var generatepressMenu = {"toggleOpenedSubMenus":true,"openSubMenuLabel":"Open Sub-Menu","closeSubMenuLabel":"Close Sub-Menu"};

</script>
<script id="generate-menu-js" src="https://www.blueflamingo.co.uk/wp-content/themes/generatepress/assets/js/menu.min.js?ver=1785332213"></script>
<script id="wp-hooks-js" src="https://www.blueflamingo.co.uk/wp-includes/js/dist/hooks.min.js?ver=7496969728ca0f95732d"></script>
<script id="wp-i18n-js" src="https://www.blueflamingo.co.uk/wp-includes/js/dist/i18n.min.js?ver=781d11515ad3d91786ec"></script>
<script id="wp-i18n-js-after">
wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );

</script>
<script data-minify="1" id="swv-js" src="https://www.blueflamingo.co.uk/wp-content/cache/min/1/wp-content/plugins/contact-form-7/includes/swv/js/index.js?ver=1785720458"></script>
<script id="contact-form-7-js-before">
var wpcf7 = {
    "api": {
        "root": "https:\/\/www.blueflamingo.co.uk\/wp-json\/",
        "namespace": "contact-form-7\/v1"
    },
    "cached": 1
};

</script>
<script src="{{ asset('assets/vendor/js/lenis.min.js') }}"></script>
<script>
(function () {

  document.documentElement.style.scrollBehavior = 'auto';

  
  
  
  
  window.lenisInstance = new Lenis({
    autoRaf:         false,
    lerp:            0.1,
    wheelMultiplier: 1,
    touchMultiplier: 2,
  });

  
  
  
  
  function lenisLoop(time) {
    window.lenisInstance.raf(time);
    requestAnimationFrame(lenisLoop);
  }
  requestAnimationFrame(lenisLoop);

  
  
  
  
  
  
  
  
  
  

  
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var hash = this.getAttribute('href');
      if (hash === '#') return;
      var target = document.querySelector(hash);
      if (!target) return;
      e.preventDefault();
      window.lenisInstance.scrollTo(target, { offset: -80 });
      history.pushState(null, '', hash);
    });
  });

  
  document.addEventListener('DOMContentLoaded', function () {
    if (typeof jQuery !== 'undefined') {
      jQuery(document).off('click.smoothscroll');
    }
  });

})();
</script>

<script>
(function () {
  
  
  
  
  
  document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('bf-nav-toggle');
    var menuBox = document.getElementById('header_menu_box');
    var overlay = document.getElementById('modal_overlay');
    var flyout = menuBox ? menuBox.querySelector('.PrimaryNavigation_flyout') : null;
    if (!toggle || !menuBox) return;

    function isActive() {
      return menuBox.getAttribute('data-active') === 'true';
    }

    function setActive(active) {
      menuBox.setAttribute('data-active', active ? 'true' : 'false');
      if (overlay) overlay.setAttribute('data-active', active ? 'true' : 'false');
    }

    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      setActive(!isActive());
    }, true);

    if (overlay) {
      overlay.addEventListener('click', function (e) {
        e.preventDefault();
        setActive(false);
      });
    }

    
    
    document.addEventListener('click', function (e) {
      if (!isActive()) return;
      if (flyout && flyout.contains(e.target)) return;
      if (toggle.contains(e.target)) return;
      setActive(false);
    }, true);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isActive()) {
        setActive(false);
      }
    });
  });
})();
</script>

@include('partials.toast')

@stack('scripts')
</body>
</html>
