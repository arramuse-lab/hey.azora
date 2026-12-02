/**
 * Hey Azora — GitHub Pages Live Preset & Liquid Glass Customizer Controller
 * Mirrors the exact :root CSS variable engine from inc/settings.php.
 */
( function () {
	'use strict';

	var PRESETS = {
		'liquid-glass': {
			isDark: false,
			borderless: false,
			ambientGlow: true,
			radius: 22,
			opacity: 44,
			blur: 24,
			bg: '#ffefe6',
			surface: '#ffffff',
			accent: '#bd4014',
			accentHover: '#9d320d',
			heading: '#2f1210',
			body: '#4b231f',
			muted: '#6f423b',
			glowA: 'rgba(255, 154, 108, 0.50)',
			glowB: 'rgba(248, 168, 190, 0.42)',
			glowC: 'rgba(182, 228, 255, 0.34)'
		},
		'peach-glass': {
			isDark: false,
			borderless: false,
			ambientGlow: true,
			radius: 20,
			opacity: 74,
			blur: 18,
			bg: '#fff1e8',
			surface: '#fff9f5',
			accent: '#bd4014',
			accentHover: '#9d320d',
			heading: '#3a1412',
			body: '#4e2521',
			muted: '#774740',
			glowA: 'rgba(255, 166, 118, 0.42)',
			glowB: 'rgba(248, 178, 189, 0.34)',
			glowC: 'rgba(255, 214, 179, 0.45)'
		},
		'cream-editorial': {
			isDark: false,
			borderless: false,
			ambientGlow: false,
			radius: 14,
			opacity: 100,
			blur: 0,
			bg: '#fffbf8',
			surface: '#ffffff',
			accent: '#bd4014',
			accentHover: '#9d320d',
			heading: '#3a1412',
			body: '#4b2824',
			muted: '#744b45',
			glowA: 'rgba(255, 196, 163, 0.22)',
			glowB: 'rgba(248, 194, 202, 0.16)',
			glowC: 'rgba(255, 224, 200, 0.20)'
		},
		'mint-fresh': {
			isDark: false,
			borderless: false,
			ambientGlow: true,
			radius: 18,
			opacity: 78,
			blur: 16,
			bg: '#effaf4',
			surface: '#ffffff',
			accent: '#137552',
			accentHover: '#0e5c40',
			heading: '#0e3427',
			body: '#1f4b3c',
			muted: '#3e6b5b',
			glowA: 'rgba(130, 224, 184, 0.34)',
			glowB: 'rgba(255, 194, 158, 0.24)',
			glowC: 'rgba(176, 240, 214, 0.36)'
		},
		'velvet-night': {
			isDark: true,
			borderless: false,
			ambientGlow: true,
			radius: 20,
			opacity: 56,
			blur: 20,
			bg: '#190e11',
			surface: '#29171c',
			accent: '#ff8a5b',
			accentHover: '#ffa37c',
			heading: '#fff5ef',
			body: '#f0d8ce',
			muted: '#cca89c',
			glowA: 'rgba(243, 125, 67, 0.24)',
			glowB: 'rgba(232, 118, 148, 0.20)',
			glowC: 'rgba(128, 48, 56, 0.26)'
		}
	};

	function hexToRgb( hex ) {
		var clean = String( hex || '' ).replace( '#', '' );
		if ( clean.length === 3 ) {
			clean = clean[ 0 ] + clean[ 0 ] + clean[ 1 ] + clean[ 1 ] + clean[ 2 ] + clean[ 2 ];
		}
		if ( clean.length !== 6 ) {
			return [ 255, 255, 255 ];
		}
		return [
			parseInt( clean.slice( 0, 2 ), 16 ),
			parseInt( clean.slice( 2, 4 ), 16 ),
			parseInt( clean.slice( 4, 6 ), 16 )
		];
	}

	function hexLum( hex ) {
		var rgb = hexToRgb( hex ).map( function ( c ) {
			var v = c / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * rgb[ 0 ] + 0.7152 * rgb[ 1 ] + 0.0722 * rgb[ 2 ];
	}

	var state = {
		preset: 'liquid-glass',
		borderless: false,
		ambientGlow: true,
		radius: 22,
		opacity: 44,
		blur: 24,
		accent: '#bd4014'
	};

	var root = document.documentElement;
	var body = document.body;
	var presetButtons = document.querySelectorAll( '[data-preview-preset]' );
	var borderlessEl = document.getElementById( 'pvBorderless' );
	var glowEl = document.getElementById( 'pvGlow' );
	var radiusEl = document.getElementById( 'pvRadius' );
	var opacityEl = document.getElementById( 'pvOpacity' );
	var blurEl = document.getElementById( 'pvBlur' );
	var accentEl = document.getElementById( 'pvAccent' );
	var radiusOut = document.getElementById( 'pvRadiusOut' );
	var opacityOut = document.getElementById( 'pvOpacityOut' );
	var blurOut = document.getElementById( 'pvBlurOut' );
	var drawerToggle = document.getElementById( 'pvDrawerToggle' );
	var drawer = document.getElementById( 'pvDrawer' );
	var brandLogos = document.querySelectorAll( '[data-azora-brand-logo]' );

	function applyTokens() {
		var p = PRESETS[ state.preset ] || PRESETS[ 'liquid-glass' ];
		var sRgb = hexToRgb( p.surface ).join( ', ' );
		var aRgb = hexToRgb( state.accent ).join( ', ' );
		var hRgb = hexToRgb( p.heading ).join( ', ' );
		var alpha = Math.max( 0.1, Math.min( 1, state.opacity / 100 ) );
		var alphaHi = Math.min( 1, alpha + 0.14 );
		var accentFg = hexLum( state.accent ) > 0.36 ? '#190e11' : '#ffffff';

		root.style.setProperty( '--az-bg', p.bg );
		root.style.setProperty( '--az-surface', p.surface );
		root.style.setProperty( '--az-surface-rgb', sRgb );
		root.style.setProperty( '--az-surface-alpha', alpha.toFixed( 2 ) );
		root.style.setProperty( '--az-surface-alpha-strong', alphaHi.toFixed( 2 ) );
		root.style.setProperty( '--az-glass-bg', 'rgba(' + sRgb + ', ' + alpha.toFixed( 2 ) + ')' );
		root.style.setProperty( '--az-glass-bg-strong', 'rgba(' + sRgb + ', ' + alphaHi.toFixed( 2 ) + ')' );
		root.style.setProperty( '--az-blur', state.blur + 'px' );
		root.style.setProperty( '--az-radius', state.radius + 'px' );
		root.style.setProperty( '--az-radius-sm', Math.max( 0, Math.min( 16, Math.round( state.radius * 0.65 ) ) ) + 'px' );
		root.style.setProperty( '--az-accent', state.accent );
		root.style.setProperty( '--az-accent-rgb', aRgb );
		root.style.setProperty( '--az-accent-hover', p.accentHover );
		root.style.setProperty( '--az-accent-fg', accentFg );
		root.style.setProperty( '--az-accent-soft', 'rgba(' + aRgb + ', ' + ( p.isDark ? '0.18' : '0.10' ) + ')' );
		root.style.setProperty( '--az-heading', p.heading );
		root.style.setProperty( '--az-body', p.body );
		root.style.setProperty( '--az-muted', p.muted );
		root.style.setProperty( '--az-border', p.isDark ? 'rgba(255, 226, 212, 0.14)' : 'rgba(' + hRgb + ', 0.12)' );
		root.style.setProperty( '--az-border-strong', p.isDark ? 'rgba(255, 226, 212, 0.24)' : 'rgba(' + hRgb + ', 0.22)' );
		root.style.setProperty( '--az-shadow-soft', p.isDark ? '0 18px 46px rgba(0, 0, 0, 0.42)' : '0 18px 46px rgba(96, 36, 18, 0.08)' );
		root.style.setProperty( '--az-shadow-lift', p.isDark ? '0 24px 56px rgba(0, 0, 0, 0.56)' : '0 24px 56px rgba(96, 36, 18, 0.13)' );
		root.style.setProperty( '--az-input-bg', p.isDark ? 'rgba(255, 245, 239, 0.07)' : 'rgba(255, 255, 255, 0.78)' );
		root.style.setProperty( '--az-glow-a', p.glowA );
		root.style.setProperty( '--az-glow-b', p.glowB );
		root.style.setProperty( '--az-glow-c', p.glowC );

		Object.keys( PRESETS ).forEach( function ( k ) {
			body.classList.remove( 'hey-azora-preset-' + k );
		} );
		body.classList.add( 'hey-azora-preset-' + state.preset );
		body.classList.toggle( 'hey-azora-borderless', state.borderless );
		body.classList.toggle( 'hey-azora-glow', state.ambientGlow );
		body.classList.toggle( 'hey-azora-dark', p.isDark );

		// Auto-adapt bundled official HD transparent logo between light & dark presets
		var logoPath = p.isDark ? 'assets/images/azora-logo-light.png' : 'assets/images/azora-logo-dark.png';
		Array.prototype.forEach.call( brandLogos, function ( img ) {
			img.setAttribute( 'src', logoPath );
		} );

		if ( radiusOut ) radiusOut.textContent = state.radius + 'px';
		if ( opacityOut ) opacityOut.textContent = state.opacity + '%';
		if ( blurOut ) blurOut.textContent = state.blur + 'px';
	}

	function selectPreset( key ) {
		var p = PRESETS[ key ];
		if ( ! p ) return;
		state.preset = key;
		state.borderless = p.borderless;
		state.ambientGlow = p.ambientGlow;
		state.radius = p.radius;
		state.opacity = p.opacity;
		state.blur = p.blur;
		state.accent = p.accent;

		if ( borderlessEl ) borderlessEl.checked = state.borderless;
		if ( glowEl ) glowEl.checked = state.ambientGlow;
		if ( radiusEl ) radiusEl.value = state.radius;
		if ( opacityEl ) opacityEl.value = state.opacity;
		if ( blurEl ) blurEl.value = state.blur;
		if ( accentEl ) accentEl.value = state.accent;

		Array.prototype.forEach.call( presetButtons, function ( btn ) {
			var active = btn.getAttribute( 'data-preview-preset' ) === key;
			btn.classList.toggle( 'is-active', active );
			btn.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
		} );

		applyTokens();
	}

	Array.prototype.forEach.call( presetButtons, function ( btn ) {
		btn.addEventListener( 'click', function () {
			selectPreset( btn.getAttribute( 'data-preview-preset' ) );
		} );
	} );

	if ( borderlessEl ) {
		borderlessEl.addEventListener( 'change', function () {
			state.borderless = borderlessEl.checked;
			applyTokens();
		} );
	}
	if ( glowEl ) {
		glowEl.addEventListener( 'change', function () {
			state.ambientGlow = glowEl.checked;
			applyTokens();
		} );
	}
	if ( radiusEl ) {
		radiusEl.addEventListener( 'input', function () {
			state.radius = parseInt( radiusEl.value, 10 );
			applyTokens();
		} );
	}
	if ( opacityEl ) {
		opacityEl.addEventListener( 'input', function () {
			state.opacity = parseInt( opacityEl.value, 10 );
			applyTokens();
		} );
	}
	if ( blurEl ) {
		blurEl.addEventListener( 'input', function () {
			state.blur = parseInt( blurEl.value, 10 );
			applyTokens();
		} );
	}
	if ( accentEl ) {
		accentEl.addEventListener( 'input', function () {
			state.accent = accentEl.value;
			applyTokens();
		} );
	}
	if ( drawerToggle && drawer ) {
		drawerToggle.addEventListener( 'click', function () {
			var open = drawer.hidden;
			drawer.hidden = ! open;
			drawerToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	selectPreset( 'liquid-glass' );
}() );
