/**
 * Azora Theme — Dashboard Settings Interactions.
 *
 * Syncs 1-click visual presets, live range slider <output> readouts,
 * wpColorPicker instances, and WordPress Media Library image selectors.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var presets = ( window.heyAzoraAdmin && window.heyAzoraAdmin.presets ) ? window.heyAzoraAdmin.presets : {};

		$( '.hey-azora-color-picker' ).wpColorPicker();

		function syncSliderOutput( $range ) {
			var unit = $range.data( 'unit' ) || '';
			var outId = $range.attr( 'id' ) + '-out';
			var $out = $( '#' + outId );
			if ( $out.length ) {
				$out.text( $range.val() + unit );
			}
		}

		$( '.hey-azora-admin-form input[type="range"]' ).on( 'input change', function () {
			syncSliderOutput( $( this ) );
		} );

		$( '.hey-azora-preset-radio' ).on( 'change', function () {
			var key = $( this ).val();
			var preset = presets[ key ];

			$( '.hey-azora-preset-tile' ).removeClass( 'is-active' );
			$( this ).closest( '.hey-azora-preset-tile' ).addClass( 'is-active' );

			if ( ! preset ) {
				return;
			}

			$( '#hey-azora-borderless' ).prop( 'checked', Number( preset.borderless ) === 1 );
			$( '#hey-azora-ambient-glow' ).prop( 'checked', Number( preset.ambient_glow ) === 1 );

			var ranges = {
				'#hey-azora-box-radius': preset.box_radius,
				'#hey-azora-surface-opacity': preset.surface_opacity,
				'#hey-azora-glass-blur': preset.glass_blur
			};

			$.each( ranges, function ( selector, value ) {
				var $el = $( selector );
				if ( $el.length ) {
					$el.val( value );
					syncSliderOutput( $el );
				}
			} );

			var colorKeys = [
				'bg_color',
				'surface_color',
				'accent_color',
				'accent_hover',
				'heading_color',
				'body_color',
				'muted_color'
			];

			$.each( colorKeys, function ( _, colorKey ) {
				var $input = $( '#hey-azora-' + colorKey );
				if ( $input.length && preset[ colorKey ] ) {
					$input.wpColorPicker( 'color', preset[ colorKey ] );
				}
			} );
		} );

		// WordPress Media Library selector for product visuals.
		$( '.hey-azora-media-select' ).on( 'click', function ( event ) {
			event.preventDefault();
			var $card = $( this ).closest( '.hey-azora-media-card' );
			var frame = wp.media( {
				title: ( window.heyAzoraAdmin && window.heyAzoraAdmin.mediaTitle ) || 'Select Product Visual',
				button: {
					text: ( window.heyAzoraAdmin && window.heyAzoraAdmin.mediaButton ) || 'Use This Visual'
				},
				multiple: false,
				library: { type: 'image' }
			} );

			frame.on( 'select', function () {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				if ( attachment && attachment.id ) {
					$card.find( '.hey-azora-media-id' ).val( attachment.id );
					var imgUrl = ( attachment.sizes && attachment.sizes.medium ) ? attachment.sizes.medium.url : attachment.url;
					$card.find( '.hey-azora-media-preview img' ).attr( 'src', imgUrl );
				}
			} );

			frame.open();
		} );

		$( '.hey-azora-media-reset' ).on( 'click', function ( event ) {
			event.preventDefault();
			var $card = $( this ).closest( '.hey-azora-media-card' );
			$card.find( '.hey-azora-media-id' ).val( '0' );
			$card.find( '.hey-azora-media-preview img' ).attr( 'src', $card.data( 'default-src' ) );
		} );
	} );
}( jQuery ) );
