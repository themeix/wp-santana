/**
 * WP Santana — scroll and entrance animations (GSAP + ScrollTrigger + SplitText).
 *
 * Progressive enhancement: the page is complete without this file. An inline
 * script in <head> adds `santana-motion` to <html> only when the visitor has not
 * asked for reduced motion; CSS uses that class to hide the hero until it animates,
 * and removes it again after a few seconds if this script never runs.
 *
 * @package wp-santana
 */
( function () {
	'use strict';

	var root = document.documentElement;

	if ( ! window.gsap || ! window.ScrollTrigger || ! root.classList.contains( 'santana-motion' ) ) {
		root.classList.remove( 'santana-motion' );
		return;
	}

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;
	var SplitText = window.SplitText;
	gsap.registerPlugin( ScrollTrigger );
	if ( SplitText ) {
		gsap.registerPlugin( SplitText );
	}
	window.santanaMotion = true;

	var EASE = 'power3.out';
	var START = 'top 86%';
	var done = new Set();

	function $$( selector, scope ) {
		return Array.prototype.slice.call( ( scope || document ).querySelectorAll( selector ) );
	}

	// Each element is animated once, and never inside something already animated.
	function claim( els ) {
		return els.filter( function ( el ) {
			for ( var node = el; node && node !== document.body; node = node.parentElement ) {
				if ( done.has( node ) ) {
					return false;
				}
			}
			done.add( el );
			return true;
		} );
	}

	function onEnter( trigger, tween ) {
		return ScrollTrigger.create( {
			trigger: trigger,
			start: START,
			once: true,
			onEnter: function () {
				tween.play();
			},
		} );
	}

	/* ---------------------------------------------------------------- Hero */

	function hero() {
		var section = document.querySelector( '.santana-hero' );
		if ( ! section ) {
			root.classList.remove( 'santana-motion' );
			return;
		}
		var inner = section.querySelector( '.wp-block-cover__inner-container' );
		var bg = section.querySelector( '.wp-block-cover__image-background' );
		var h1 = inner && inner.querySelector( 'h1' );
		var rest = inner ? $$( '.hero-sub, .hero-ctas .wp-block-button', inner ) : [];
		var cue = inner && inner.querySelector( '.hero-scroll' );

		claim( [ section ] );
		var tl = gsap.timeline( { defaults: { ease: EASE } } );

		if ( bg ) {
			tl.fromTo( bg, { scale: 1.14 }, { scale: 1.04, duration: 2.6, ease: 'power2.out' }, 0 );
		}

		if ( h1 && SplitText ) {
			var split = SplitText.create( h1, { type: 'lines', mask: 'lines', linesClass: 'santana-line' } );
			tl.set( inner, { autoAlpha: 1 }, 0 )
				.from( split.lines, { yPercent: 110, duration: 1.3, stagger: 0.14, ease: 'expo.out' }, 0.25 )
				// Unwrap the lines afterwards so the headline's text-shadow isn't clipped.
				.add( function () {
					split.revert();
				} );
		} else if ( h1 ) {
			tl.set( inner, { autoAlpha: 1 }, 0 )
				.from( h1, { y: 40, autoAlpha: 0, duration: 1.2 }, 0.25 );
		} else if ( inner ) {
			tl.set( inner, { autoAlpha: 1 }, 0 );
		}

		if ( rest.length ) {
			tl.from( rest, { y: 24, autoAlpha: 0, duration: 1, stagger: 0.12 }, 0.75 );
		}
		if ( cue ) {
			tl.from( cue, { autoAlpha: 0, duration: 1 }, 1.3 );
			gsap.fromTo(
				cue,
				{ '--cue-scale': 0 },
				{ '--cue-scale': 1, duration: 1.6, ease: 'power2.inOut', repeat: -1, yoyo: true, delay: 1.6 }
			);
		}
		tl.add( function () {
			root.classList.remove( 'santana-motion' );
		} );

		// Gentle parallax as the hero scrolls away.
		if ( bg ) {
			gsap.to( bg, {
				yPercent: 12,
				ease: 'none',
				scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: true },
			} );
		}
		if ( inner ) {
			gsap.fromTo(
				inner,
				{ y: 0, opacity: 1 },
				{
					y: -60,
					opacity: 0.25,
					ease: 'none',
					immediateRender: false,
					scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: true },
				}
			);
		}
	}

	/* -------------------------------------------------------------- Header */

	function header() {
		var nav = document.querySelector( '.santana-navbar' );
		if ( nav ) {
			ScrollTrigger.create( {
				start: 'top -10',
				end: 99999,
				toggleClass: { className: 'is-scrolled', targets: nav },
			} );
		}
		var band = $$( '.santana-topband .strip-brand, .santana-topband .tb-side' );
		var links = $$( '.santana-nav .wp-block-navigation-item, .santana-navbar .nav-cta' );
		if ( band.length || links.length ) {
			var tl = gsap.timeline( { defaults: { ease: EASE } } );
			if ( band.length ) {
				tl.from( band, { y: -12, autoAlpha: 0, duration: 0.9, stagger: 0.08 }, 0 );
			}
			if ( links.length ) {
				tl.from( links, { y: -10, autoAlpha: 0, duration: 0.7, stagger: 0.05 }, 0.2 );
			}
		}
	}

	/* --------------------------------------------------------- Backgrounds */

	function parallaxCovers() {
		$$( '.santana-coastal' ).forEach( function ( section ) {
			var bg = section.querySelector( '.wp-block-cover__image-background' );
			if ( ! bg ) {
				return;
			}
			gsap.fromTo(
				bg,
				{ yPercent: -8, scale: 1.18 },
				{
					yPercent: 8,
					scale: 1.18,
					ease: 'none',
					scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: true },
				}
			);
		} );
	}

	/* -------------------------------------------------------------- Images */

	function imageReveals() {
		var figures = claim(
			$$( '.phil-photo, .values-photo > .wp-block-image, .founder__portrait figure, .santana-page .wp-block-post-featured-image' )
		);
		figures.forEach( function ( fig ) {
			var img = fig.querySelector( 'img' ) || fig;
			var tl = gsap.timeline( { paused: true, defaults: { ease: 'expo.out' } } );
			tl.fromTo(
				fig,
				{ clipPath: 'inset(12% 8% 12% 8%)', autoAlpha: 0 },
				{ clipPath: 'inset(0% 0% 0% 0%)', autoAlpha: 1, duration: 1.6, clearProps: 'clipPath' }
			).fromTo( img, { scale: 1.18 }, { scale: 1, duration: 1.9, clearProps: 'transform' }, 0 );
			onEnter( fig, tl );
		} );

		claim( $$( '.values-photo .quote-card' ) ).forEach( function ( card ) {
			var tl = gsap.timeline( { paused: true } ).from( card, {
				x: 40,
				autoAlpha: 0,
				duration: 1.2,
				delay: 0.45,
				ease: EASE,
			} );
			onEnter( card.parentElement, tl );
		} );
	}

	/* --------------------------------------------------------------- Cards */

	function cards() {
		var groups = [
			'.grid-listings > .listing',
			'.grid-bs > .bs-card',
			'.grid-neigh > .neigh',
			'.grid-stories > .story',
			'.grid-journal > li',
			'.grid-journal > .article-card',
			'.santana-values .value-item',
			'.founder .facts > .fact',
			'.santana-searchbar',
			'.contact-card',
		];

		groups.forEach( function ( selector ) {
			var items = claim( $$( selector ) );
			if ( ! items.length ) {
				return;
			}
			gsap.set( items, { y: 48, autoAlpha: 0 } );
			ScrollTrigger.batch( items, {
				start: START,
				once: true,
				onEnter: function ( batch ) {
					gsap.to( batch, {
						y: 0,
						autoAlpha: 1,
						duration: 1.15,
						ease: EASE,
						stagger: 0.12,
						clearProps: 'transform',
					} );
					// Photos inside cards settle in as the card arrives.
					var photos = [];
					batch.forEach( function ( card ) {
						photos = photos.concat(
							$$( '.listing__ph img, .bs-card__ph img, .article-card__ph img, .wp-block-cover__image-background', card )
						);
					} );
					if ( photos.length ) {
						gsap.fromTo(
							photos,
							{ scale: 1.16 },
							{ scale: 1, duration: 1.8, ease: 'expo.out', stagger: 0.12, clearProps: 'transform' }
						);
					}
				},
			} );
		} );
	}

	/* --------------------------------------------------------------- Stats */

	function stats() {
		claim( $$( '.santana-stats .stat' ) ).forEach( function ( stat, i ) {
			var v = stat.querySelector( '.v' );
			var tl = gsap.timeline( { paused: true } );
			tl.from( stat, { y: 36, autoAlpha: 0, duration: 1, ease: EASE, delay: i * 0.1 } );

			var match = v && v.textContent.trim().match( /^(\d+)(.*)$/ );
			if ( match ) {
				var end = parseInt( match[ 1 ], 10 );
				var suffix = match[ 2 ];
				var counter = { n: 0 };
				v.textContent = '0' + suffix;
				tl.to(
					counter,
					{
						n: end,
						duration: Math.min( 2.2, 0.9 + end / 60 ),
						ease: 'power2.out',
						onUpdate: function () {
							v.textContent = Math.round( counter.n ) + suffix;
						},
					},
					i * 0.1 + 0.2
				);
			}
			onEnter( stat, tl );
		} );
	}

	/* ---------------------------------------------------------------- Text */

	function headings() {
		claim( $$( '.santana-main h2, .santana-coastal h2, .santana-page h1.wp-block-post-title, .santana-page .wp-block-query-title' ) ).forEach(
			function ( h ) {
				if ( SplitText ) {
					SplitText.create( h, {
						type: 'lines',
						mask: 'lines',
						linesClass: 'santana-line',
						autoSplit: true,
						onSplit: function ( self ) {
							return gsap.from( self.lines, {
								yPercent: 105,
								duration: 1.2,
								stagger: 0.1,
								ease: 'expo.out',
								scrollTrigger: { trigger: h, start: START, once: true },
							} );
						},
					} );
				} else {
					var tl = gsap.timeline( { paused: true } ).from( h, { y: 30, autoAlpha: 0, duration: 1.1, ease: EASE } );
					onEnter( h, tl );
				}
			}
		);
	}

	function copy() {
		var items = claim(
			$$(
				[
					'.santana-main .is-style-kicker',
					'.santana-coastal .is-style-kicker',
					'.santana-main .lede',
					'.santana-main .sub',
					'.coastal-text',
					'.santana-coastal .wp-block-buttons',
					'.phil-body > *',
					'.santana-values .values-intro',
					'.founder__bio > *',
					'.team-note',
					'.santana-main .section-head .is-style-textlink',
					'.santana-main .center-head > p',
					'.fineprint',
					'.santana-page .entry-meta',
					'.santana-page .wp-block-post-content > *',
				].join( ',' )
			)
		);
		items.forEach( function ( el ) {
			var tl = gsap.timeline( { paused: true } ).from( el, {
				y: 26,
				autoAlpha: 0,
				duration: 1.1,
				ease: EASE,
				clearProps: 'transform',
			} );
			onEnter( el, tl );
		} );
	}

	/* ---------------------------------------------------------------- Init */

	var mm = gsap.matchMedia();
	mm.add( '(prefers-reduced-motion: no-preference)', function () {
		hero();
		header();
		parallaxCovers();
		imageReveals();
		stats();
		cards();
		headings();
		copy();
	} );
	mm.add( '(prefers-reduced-motion: reduce)', function () {
		root.classList.remove( 'santana-motion' );
	} );

	// Images and fonts change the page height: recalculate trigger positions.
	window.addEventListener( 'load', function () {
		ScrollTrigger.refresh();
	} );
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( function () {
			ScrollTrigger.refresh();
		} );
	}
} )();
