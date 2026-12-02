/**
 * Azora Theme — Accessible Zero-Dependency Front-End Interactions.
 *
 * Implements mutual-exclusion header search popover & mobile nav drawer,
 * programmatic focus entry, mobile nav Tab/Shift+Tab focus trap,
 * Escape focus restoration, click-outside dismissal, accessible 3-slide
 * hero slideshow (arrows, dots, play/pause, swipe, keyboard), and
 * interactive product gallery + pack variant selector.
 */
( function () {
	'use strict';

	var menuToggle = document.querySelector( '.hey-azora-menu-toggle' );
	var siteNav = document.getElementById( 'hey-azora-site-nav' );
	var searchToggle = document.querySelector( '.hey-azora-search-toggle' );
	var searchPopover = document.getElementById( 'hey-azora-search-popover' );
	var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';

	function getNavFocusable() {
		if ( ! siteNav ) {
			return [];
		}
		return Array.prototype.slice.call( siteNav.querySelectorAll( focusableSelector ) );
	}

	function closeNav( restoreFocus ) {
		if ( ! siteNav || ! menuToggle || ! siteNav.classList.contains( 'is-open' ) ) {
			return;
		}
		siteNav.classList.remove( 'is-open' );
		menuToggle.setAttribute( 'aria-expanded', 'false' );
		if ( restoreFocus ) {
			menuToggle.focus();
		}
	}

	function openNav() {
		if ( ! siteNav || ! menuToggle ) {
			return;
		}
		closeSearch( false );
		siteNav.classList.add( 'is-open' );
		menuToggle.setAttribute( 'aria-expanded', 'true' );
		var focusables = getNavFocusable();
		if ( focusables.length > 0 ) {
			focusables[ 0 ].focus();
		}
	}

	function closeSearch( restoreFocus ) {
		if ( ! searchPopover || ! searchToggle || searchPopover.hidden ) {
			return;
		}
		searchPopover.hidden = true;
		searchToggle.setAttribute( 'aria-expanded', 'false' );
		if ( restoreFocus ) {
			searchToggle.focus();
		}
	}

	function openSearch() {
		if ( ! searchPopover || ! searchToggle ) {
			return;
		}
		closeNav( false );
		searchPopover.hidden = false;
		searchToggle.setAttribute( 'aria-expanded', 'true' );
		var input = searchPopover.querySelector( 'input[type="search"]' );
		if ( input ) {
			input.focus();
		}
	}

	if ( menuToggle && siteNav ) {
		menuToggle.addEventListener( 'click', function () {
			if ( siteNav.classList.contains( 'is-open' ) ) {
				closeNav( false );
			} else {
				openNav();
			}
		} );

		siteNav.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( 'a[href]' );
			if ( link && link.getAttribute( 'href' ).indexOf( '#' ) === 0 ) {
				closeNav( false );
			}
		} );
	}

	if ( searchToggle && searchPopover ) {
		searchToggle.addEventListener( 'click', function () {
			if ( searchPopover.hidden ) {
				openSearch();
			} else {
				closeSearch( false );
			}
		} );
	}

	// Accessible Front-Page Hero Slideshow.
	var slideshows = document.querySelectorAll( '[data-hey-azora-slideshow]' );
	var prefersReduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	Array.prototype.forEach.call( slideshows, function ( carousel ) {
		var slides = Array.prototype.slice.call( carousel.querySelectorAll( '[data-slide-item]' ) );
		var dots = Array.prototype.slice.call( carousel.querySelectorAll( '[data-slide-to]' ) );
		var prevBtn = carousel.querySelector( '[data-slide-prev]' );
		var nextBtn = carousel.querySelector( '[data-slide-next]' );
		var toggleBtn = carousel.querySelector( '[data-slide-toggle]' );
		var toggleText = carousel.querySelector( '[data-slide-toggle-text]' );
		var autoplayAllowed = carousel.getAttribute( 'data-autoplay' ) === '1' && ! prefersReduced;

		if ( slides.length < 2 ) {
			return;
		}

		var current = 0;
		var isPaused = ! autoplayAllowed;
		var timer = null;
		var touchStartX = 0;

		function goTo( index ) {
			var total = slides.length;
			current = ( ( index % total ) + total ) % total;

			slides.forEach( function ( slide, idx ) {
				var active = idx === current;
				slide.classList.toggle( 'is-active', active );
				slide.setAttribute( 'aria-hidden', active ? 'false' : 'true' );
			} );

			dots.forEach( function ( dot, idx ) {
				var active = idx === current;
				dot.classList.toggle( 'is-active', active );
				dot.setAttribute( 'aria-selected', active ? 'true' : 'false' );
			} );
		}

		function syncToggleUi() {
			if ( ! toggleBtn ) {
				return;
			}
			toggleBtn.setAttribute( 'aria-pressed', isPaused ? 'true' : 'false' );
			toggleBtn.setAttribute(
				'aria-label',
				isPaused ? ( toggleBtn.getAttribute( 'data-label-play' ) || 'Play' ) : ( toggleBtn.getAttribute( 'data-label-pause' ) || 'Pause' )
			);
			if ( toggleText ) {
				toggleText.textContent = isPaused ? 'Play' : 'Pause';
			}
		}

		function stopTimer() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function startTimer() {
			stopTimer();
			if ( isPaused ) {
				return;
			}
			timer = window.setInterval( function () {
				goTo( current + 1 );
			}, 5200 );
		}

		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', function () {
				goTo( current - 1 );
				startTimer();
			} );
		}

		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', function () {
				goTo( current + 1 );
				startTimer();
			} );
		}

		dots.forEach( function ( dot ) {
			dot.addEventListener( 'click', function () {
				var idx = parseInt( dot.getAttribute( 'data-slide-to' ), 10 );
				if ( ! isNaN( idx ) ) {
					goTo( idx );
					startTimer();
				}
			} );
		} );

		if ( toggleBtn ) {
			toggleBtn.addEventListener( 'click', function () {
				isPaused = ! isPaused;
				syncToggleUi();
				if ( isPaused ) {
					stopTimer();
				} else {
					startTimer();
				}
			} );
		}

		carousel.addEventListener( 'mouseenter', stopTimer );
		carousel.addEventListener( 'mouseleave', startTimer );
		carousel.addEventListener( 'focusin', stopTimer );
		carousel.addEventListener( 'focusout', startTimer );

		carousel.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowLeft' ) {
				event.preventDefault();
				goTo( current - 1 );
				startTimer();
			} else if ( event.key === 'ArrowRight' ) {
				event.preventDefault();
				goTo( current + 1 );
				startTimer();
			}
		} );

		carousel.addEventListener( 'touchstart', function ( event ) {
			if ( event.touches && event.touches.length > 0 ) {
				touchStartX = event.touches[ 0 ].clientX;
			}
		}, { passive: true } );

		carousel.addEventListener( 'touchend', function ( event ) {
			if ( ! event.changedTouches || event.changedTouches.length === 0 ) {
				return;
			}
			var deltaX = event.changedTouches[ 0 ].clientX - touchStartX;
			if ( Math.abs( deltaX ) > 40 ) {
				goTo( deltaX < 0 ? current + 1 : current - 1 );
				startTimer();
			}
		}, { passive: true } );

		syncToggleUi();
		startTimer();
	} );

	// Interactive Product Gallery & Pack Variant Selector.
	var productContainers = document.querySelectorAll( '[data-hey-azora-product]' );
	Array.prototype.forEach.call( productContainers, function ( container ) {
		var mainImg = container.querySelector( '[data-gallery-main]' );
		var captionEl = container.querySelector( '[data-gallery-caption]' );
		var thumbs = container.querySelectorAll( '[data-gallery-thumb]' );

		Array.prototype.forEach.call( thumbs, function ( btn ) {
			btn.addEventListener( 'click', function () {
				var src = btn.getAttribute( 'data-src' );
				var alt = btn.getAttribute( 'data-alt' ) || '';
				var caption = btn.getAttribute( 'data-caption' ) || '';
				if ( mainImg && src ) {
					mainImg.setAttribute( 'src', src );
					mainImg.setAttribute( 'alt', alt );
				}
				if ( captionEl && caption ) {
					captionEl.textContent = caption;
				}
				Array.prototype.forEach.call( thumbs, function ( other ) {
					other.classList.remove( 'is-active' );
					other.setAttribute( 'aria-pressed', 'false' );
				} );
				btn.classList.add( 'is-active' );
				btn.setAttribute( 'aria-pressed', 'true' );
			} );
		} );

		var packButtons = container.querySelectorAll( '[data-pack-option]' );
		var noteEl = container.querySelector( '[data-pack-live-note]' );
		var volEl = container.querySelector( '[data-pack-live-volume]' );

		Array.prototype.forEach.call( packButtons, function ( packBtn ) {
			packBtn.addEventListener( 'click', function () {
				var note = packBtn.getAttribute( 'data-pack-note' );
				var vol = packBtn.getAttribute( 'data-pack-volume' );
				if ( noteEl && note ) {
					noteEl.textContent = note;
				}
				if ( volEl && vol ) {
					volEl.textContent = vol;
				}
				Array.prototype.forEach.call( packButtons, function ( other ) {
					other.classList.remove( 'is-selected' );
					other.setAttribute( 'aria-pressed', 'false' );
				} );
				packBtn.classList.add( 'is-selected' );
				packBtn.setAttribute( 'aria-pressed', 'true' );
			} );
		} );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' || event.key === 'Esc' ) {
			if ( searchPopover && ! searchPopover.hidden ) {
				event.preventDefault();
				closeSearch( true );
				return;
			}
			if ( siteNav && siteNav.classList.contains( 'is-open' ) ) {
				event.preventDefault();
				closeNav( true );
				return;
			}
		}

		if ( event.key === 'Tab' && siteNav && siteNav.classList.contains( 'is-open' ) && menuToggle ) {
			var focusables = getNavFocusable();
			if ( focusables.length === 0 ) {
				return;
			}
			var first = focusables[ 0 ];
			var last = focusables[ focusables.length - 1 ];

			if ( event.shiftKey ) {
				if ( document.activeElement === first ) {
					event.preventDefault();
					menuToggle.focus();
				} else if ( document.activeElement === menuToggle ) {
					event.preventDefault();
					last.focus();
				}
			} else {
				if ( document.activeElement === last ) {
					event.preventDefault();
					menuToggle.focus();
				} else if ( document.activeElement === menuToggle ) {
					event.preventDefault();
					first.focus();
				}
			}
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( searchPopover && ! searchPopover.hidden && searchToggle ) {
			if ( ! searchPopover.contains( event.target ) && ! searchToggle.contains( event.target ) ) {
				closeSearch( false );
			}
		}
		if ( siteNav && siteNav.classList.contains( 'is-open' ) && menuToggle ) {
			if ( ! siteNav.contains( event.target ) && ! menuToggle.contains( event.target ) ) {
				closeNav( false );
			}
		}
	} );
}() );
