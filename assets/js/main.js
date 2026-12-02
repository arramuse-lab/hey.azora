/**
 * Azora Theme — Accessible Zero-Dependency Front-End Interactions.
 *
 * Implements mutual-exclusion header search popover & mobile nav drawer,
 * programmatic focus entry, mobile nav Tab/Shift+Tab focus trap,
 * Escape focus restoration, click-outside dismissal, and interactive
 * product gallery + pack variant selector.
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
