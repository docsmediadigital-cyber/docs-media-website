/**
 * Sagefield front-end scripts (no dependencies).
 */
( function () {
	'use strict';

	var doc = document;
	var header = doc.querySelector( '.sf-header' );
	var toggle = doc.querySelector( '.sf-menu-toggle' );
	var nav = doc.getElementById( 'sf-site-nav' );
	var toTop = doc.querySelector( '.sf-to-top' );

	/* Mobile navigation */
	function closeNav() {
		if ( ! toggle || ! nav ) {
			return;
		}
		toggle.setAttribute( 'aria-expanded', 'false' );
		nav.classList.remove( 'is-open' );
		doc.body.classList.remove( 'sf-nav-open' );
	}

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = toggle.getAttribute( 'aria-expanded' ) === 'true';
			toggle.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
			nav.classList.toggle( 'is-open', ! open );
			doc.body.classList.toggle( 'sf-nav-open', ! open );
		} );

		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				closeNav();
			}
		} );

		doc.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
				closeNav();
				toggle.focus();
			}
		} );

		window.addEventListener( 'resize', function () {
			if ( window.innerWidth > 1199 ) {
				closeNav();
			}
		} );
	}

	/* Sticky header shadow + back-to-top */
	var ticking = false;
	function onScroll() {
		var y = window.pageYOffset || doc.documentElement.scrollTop;
		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 10 );
		}
		if ( toTop ) {
			toTop.classList.toggle( 'is-visible', y > 600 );
		}
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			window.requestAnimationFrame( onScroll );
			ticking = true;
		}
	}, { passive: true } );
	onScroll();

	if ( toTop ) {
		toTop.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}

	/* Offset in-page anchor scrolling for the sticky header */
	doc.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( 'a[href*="#"]' );
		if ( ! link || link.pathname !== window.location.pathname || link.hostname !== window.location.hostname ) {
			return;
		}
		var id = decodeURIComponent( link.hash.slice( 1 ) );
		var target = id && doc.getElementById( id );
		if ( ! target ) {
			return;
		}
		e.preventDefault();
		var offset = header ? header.offsetHeight + 12 : 0;
		var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
		window.scrollTo( { top: top, behavior: 'smooth' } );
		if ( history.pushState ) {
			history.pushState( null, '', '#' + id );
		}
	} );

	/* Reveal on scroll */
	var isEditor = doc.body.classList.contains( 'elementor-editor-active' ) || /[?&]elementor-preview=/.test( window.location.search );
	var io = null;

	function showAll( root ) {
		if ( root.classList && root.classList.contains( 'sf-reveal' ) ) {
			root.classList.add( 'is-visible' );
		}
		if ( root.querySelectorAll ) {
			root.querySelectorAll( '.sf-reveal' ).forEach( function ( el ) {
				el.classList.add( 'is-visible' );
			} );
		}
	}

	function watch( root ) {
		if ( isEditor || ! io ) {
			showAll( root );
			return;
		}
		if ( root.classList && root.classList.contains( 'sf-reveal' ) ) {
			io.observe( root );
		}
		if ( root.querySelectorAll ) {
			root.querySelectorAll( '.sf-reveal:not(.is-visible)' ).forEach( function ( el ) {
				io.observe( el );
			} );
		}
	}

	if ( ! isEditor && 'IntersectionObserver' in window ) {
		io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					io.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 } );
	}
	watch( doc.body );

	/* Content added after load (Elementor widgets, AJAX) is revealed too. */
	if ( 'MutationObserver' in window ) {
		new MutationObserver( function ( mutations ) {
			mutations.forEach( function ( m ) {
				m.addedNodes.forEach( function ( node ) {
					if ( 1 === node.nodeType ) {
						watch( node );
					}
				} );
			} );
		} ).observe( doc.body, { childList: true, subtree: true } );
	}

	/* Re-reveal content injected by Customizer selective refresh */
	if ( window.wp && wp.customize && wp.customize.selectiveRefresh ) {
		wp.customize.selectiveRefresh.bind( 'partial-content-rendered', function ( placement ) {
			if ( placement.container ) {
				placement.container[ 0 ].querySelectorAll( '.sf-reveal' ).forEach( function ( el ) {
					el.classList.add( 'is-visible' );
				} );
				if ( placement.container[ 0 ].classList.contains( 'sf-reveal' ) ) {
					placement.container[ 0 ].classList.add( 'is-visible' );
				}
			}
		} );
	}
}() );
