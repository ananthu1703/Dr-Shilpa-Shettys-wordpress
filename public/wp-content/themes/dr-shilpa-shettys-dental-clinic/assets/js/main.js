/**
 * Dr. Shilpa Shetty's Dental Clinic - front-end behaviour.
 *
 * Scroll reveal, mobile menu, quick contact bar, accordion, service tabs,
 * auto-sliding reviews and gallery, and lightbox. No dependencies.
 *
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

( function() {
	'use strict';

	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const mobileLayout = window.matchMedia( '(max-width: 767px)' );

	/**
	 * Calls a handler when a horizontal swipe is detected on an element.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @param {HTMLElement} element Element that receives touch events.
	 * @param {Function}    onSwipe Called with -1 for a left swipe (next) or 1 for a right swipe (previous).
	 * @return {void}
	 */
	function addSwipe( element, onSwipe ) {
		let startX = 0;
		let startY = 0;

		element.addEventListener(
			'touchstart',
			( event ) => {
				startX = event.touches[ 0 ].clientX;
				startY = event.touches[ 0 ].clientY;
			},
			{ passive: true }
		);

		element.addEventListener(
			'touchend',
			( event ) => {
				const deltaX = event.changedTouches[ 0 ].clientX - startX;
				const deltaY = event.changedTouches[ 0 ].clientY - startY;

				if ( Math.abs( deltaX ) > 40 && Math.abs( deltaX ) > Math.abs( deltaY ) ) {
					onSwipe( deltaX < 0 ? -1 : 1 );
				}
			},
			{ passive: true }
		);
	}

	/**
	 * Advances a slider on a timer.
	 *
	 * Pauses on hover, focus and touch, and while the tab is hidden. Never
	 * starts when the visitor prefers reduced motion.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @param {HTMLElement} element Slider that pauses on interaction.
	 * @param {Function}    onTick  Called to show the next slide.
	 * @return {{start: Function, stop: Function}} Controls for pausing from other events.
	 */
	function addAutoplay( element, onTick ) {
		let timer = 0;
		let resumeTimer = 0;

		const stop = () => {
			window.clearInterval( timer );
			window.clearTimeout( resumeTimer );
			timer = 0;
		};

		const start = () => {
			stop();

			if ( ! reducedMotion.matches && ! document.hidden ) {
				timer = window.setInterval( onTick, 4000 );
			}
		};

		element.addEventListener( 'mouseenter', stop );
		element.addEventListener( 'mouseleave', start );
		element.addEventListener( 'focusin', stop );
		element.addEventListener( 'focusout', start );
		element.addEventListener( 'touchstart', stop, { passive: true } );
		element.addEventListener(
			'touchend',
			() => {
				resumeTimer = window.setTimeout( start, 4000 );
			},
			{ passive: true }
		);
		document.addEventListener( 'visibilitychange', () => ( document.hidden ? stop() : start() ) );
		reducedMotion.addEventListener( 'change', start );

		start();

		return { start, stop };
	}

	/**
	 * Fades sections in as they enter the viewport.
	 *
	 * Nested reveal elements (carousel slides, gallery pages) are revealed
	 * together with their outermost reveal ancestor, because elements clipped
	 * by an overflow container never report as intersecting.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initReveal() {
		const all = document.querySelectorAll( '[data-dssdc-reveal]' );
		const show = ( element ) => {
			element.classList.add( 'is-visible' );
			element.querySelectorAll( '[data-dssdc-reveal]' ).forEach( ( child ) => child.classList.add( 'is-visible' ) );
		};

		if ( reducedMotion.matches || ! ( 'IntersectionObserver' in window ) ) {
			all.forEach( show );
			return;
		}

		const observer = new IntersectionObserver(
			( entries ) => {
				entries.forEach( ( entry ) => {
					if ( entry.isIntersecting ) {
						show( entry.target );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -40px 0px', threshold: 0.15 }
		);

		all.forEach( ( element ) => {
			if ( ! element.parentElement.closest( '[data-dssdc-reveal]' ) ) {
				observer.observe( element );
			}
		} );
	}

	/**
	 * Opens and closes the mobile slide-in menu (Figma 19:106).
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initMenu() {
		const menu = document.querySelector( '[data-dssdc-menu]' );
		const toggle = document.querySelector( '[data-dssdc-menu-open]' );

		if ( ! menu || ! toggle ) {
			return;
		}

		const panel = menu.querySelector( '[role="dialog"]' );

		const close = () => {
			menu.classList.remove( 'is-open' );
			toggle.setAttribute( 'aria-expanded', 'false' );
			document.body.style.overflow = '';
			window.setTimeout( () => {
				menu.hidden = true;
			}, reducedMotion.matches ? 0 : 350 );
			toggle.focus( { preventScroll: true } );
		};

		const open = () => {
			menu.hidden = false;
			window.requestAnimationFrame( () => menu.classList.add( 'is-open' ) );
			toggle.setAttribute( 'aria-expanded', 'true' );
			document.body.style.overflow = 'hidden';
			menu.querySelector( '.dssdc-menu__close' ).focus();
		};

		toggle.addEventListener( 'click', open );

		menu.querySelectorAll( '[data-dssdc-menu-close]' ).forEach( ( element ) => {
			element.addEventListener( 'click', close );
		} );

		menu.addEventListener( 'keydown', ( event ) => {
			if ( 'Escape' === event.key ) {
				close();
				return;
			}

			if ( 'Tab' !== event.key ) {
				return;
			}

			const focusable = panel.querySelectorAll( 'a[href], button' );
			const first = focusable[ 0 ];
			const last = focusable[ focusable.length - 1 ];

			const active = panel.ownerDocument.activeElement;

			if ( event.shiftKey && active === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && active === last ) {
				event.preventDefault();
				first.focus();
			}
		} );
	}

	/**
	 * Shows the Call / WhatsApp / Book bar when the mobile chat button is tapped
	 * (Figma 91:723 opening 73:99).
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initQuickbar() {
		const toggle = document.querySelector( '[data-dssdc-quickbar-toggle]' );

		if ( ! toggle ) {
			return;
		}

		const bar = toggle.closest( '.dssdc-quickbar' );
		const setOpen = ( isOpen ) => {
			bar.classList.toggle( 'is-open', isOpen );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		};

		toggle.addEventListener( 'click', () => setOpen( ! bar.classList.contains( 'is-open' ) ) );

		document.addEventListener( 'click', ( event ) => {
			if ( ! bar.contains( event.target ) ) {
				setOpen( false );
			}
		} );

		document.addEventListener( 'keydown', ( event ) => {
			if ( 'Escape' === event.key ) {
				setOpen( false );
			}
		} );
	}

	/**
	 * Single-open accordion for the doctor's principles.
	 *
	 * The first item starts open on desktop and all items start closed on
	 * mobile, as in the Figma desktop and mobile frames.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initAccordion() {
		document.querySelectorAll( '[data-dssdc-accordion]' ).forEach( ( accordion ) => {
			const items = accordion.querySelectorAll( '.dssdc-accordion__item' );

			const setOpen = ( item, isOpen ) => {
				item.classList.toggle( 'is-open', isOpen );
				item.querySelector( '.dssdc-accordion__button' ).setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
				item.querySelector( '.dssdc-accordion__panel' ).hidden = ! isOpen;
			};

			if ( mobileLayout.matches ) {
				items.forEach( ( item ) => setOpen( item, false ) );
			}

			items.forEach( ( item ) => {
				const button = item.querySelector( '.dssdc-accordion__button' );

				button.addEventListener( 'click', () => {
					if ( 'true' === button.getAttribute( 'aria-disabled' ) ) {
						return;
					}

					const willOpen = ! item.classList.contains( 'is-open' );

					items.forEach( ( other ) => setOpen( other, false ) );
					setOpen( item, willOpen );
				} );
			} );
		} );
	}

	/**
	 * Services: tabs on desktop (one always open), accordion on mobile.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initServices() {
		const box = document.querySelector( '[data-dssdc-services]' );

		if ( ! box ) {
			return;
		}

		const services = Array.from( box.querySelectorAll( '.dssdc-service' ) );

		const activate = ( target ) => {
			services.forEach( ( service ) => {
				const isActive = service === target;

				service.classList.toggle( 'is-active', isActive );
				service.querySelector( '.dssdc-service__tab' ).setAttribute( 'aria-expanded', isActive ? 'true' : 'false' );
				service.querySelector( '.dssdc-service__panel' ).hidden = ! isActive;
			} );
		};

		services.forEach( ( service ) => {
			service.querySelector( '.dssdc-service__tab' ).addEventListener( 'click', () => {
				const isActive = service.classList.contains( 'is-active' );

				if ( isActive && mobileLayout.matches ) {
					activate( null );
				} else if ( ! isActive ) {
					activate( service );
				}
			} );
		} );

		mobileLayout.addEventListener( 'change', () => {
			if ( ! mobileLayout.matches && ! box.querySelector( '.dssdc-service.is-active' ) ) {
				activate( services[ 0 ] );
			}
		} );
	}

	/**
	 * Reviews carousel that slides on its own and on swipe.
	 *
	 * The number of visible reviews comes from the --dssdc-per-view CSS variable.
	 * Nothing slides while every review already fits on screen.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initCarousel() {
		document.querySelectorAll( '[data-dssdc-carousel]' ).forEach( ( carousel ) => {
			const track = carousel.querySelector( '[data-dssdc-carousel-track]' );
			const slides = Array.from( track.children );
			let index = 0;

			const perView = () => parseInt( getComputedStyle( carousel ).getPropertyValue( '--dssdc-per-view' ), 10 ) || 1;
			const maxIndex = () => Math.max( 0, slides.length - perView() );

			const render = () => {
				index = Math.min( index, maxIndex() );
				track.style.setProperty( '--dssdc-index', index );
				slides.forEach( ( slide, position ) => {
					const visible = position >= index && position < index + perView();

					slide.setAttribute( 'aria-hidden', visible ? 'false' : 'true' );
				} );
			};

			const move = ( step ) => {
				const last = maxIndex();

				index += step;

				if ( index > last ) {
					index = 0;
				} else if ( index < 0 ) {
					index = last;
				}

				render();
			};

			const viewport = carousel.querySelector( '[data-dssdc-carousel-viewport]' );

			addSwipe( viewport, ( direction ) => move( -direction ) );
			addAutoplay( viewport, () => move( 1 ) );
			window.addEventListener( 'resize', render );
			render();
		} );
	}

	/**
	 * Gallery: pages of four photos that slide sideways on a timer.
	 *
	 * Also pauses while the lightbox is open.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initGallery() {
		const slider = document.querySelector( '[data-dssdc-gallery]' );

		if ( ! slider ) {
			return;
		}

		const track = slider.querySelector( '[data-dssdc-gallery-track]' );
		const pages = Array.from( track.children );

		if ( pages.length < 2 ) {
			return;
		}

		let index = 0;

		const show = ( next ) => {
			index = ( next + pages.length ) % pages.length;
			track.style.setProperty( '--dssdc-index', index );
			pages.forEach( ( page, position ) => {
				const current = position === index;

				page.setAttribute( 'aria-hidden', current ? 'false' : 'true' );
				page.querySelectorAll( 'button' ).forEach( ( button ) => {
					button.tabIndex = current ? 0 : -1;
				} );
			} );
		};

		addSwipe( slider, ( direction ) => show( index - direction ) );
		show( 0 );

		const autoplay = addAutoplay( slider, () => show( index + 1 ) );

		document.addEventListener( 'dssdc:lightbox', ( event ) => ( event.detail.open ? autoplay.stop() : autoplay.start() ) );
	}

	/**
	 * Lightbox for every gallery photo, with arrows, keyboard and swipe.
	 *
	 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
	 *
	 * @return {void}
	 */
	function initLightbox() {
		const dialog = document.querySelector( '[data-dssdc-lightbox]' );
		const items = Array.from( document.querySelectorAll( '[data-dssdc-lightbox-item]' ) );

		if ( ! dialog || ! items.length || 'function' !== typeof dialog.showModal ) {
			return;
		}

		const image = dialog.querySelector( '[data-dssdc-lightbox-image]' );
		const counter = dialog.querySelector( '[data-dssdc-lightbox-counter]' );
		let index = 0;

		const show = ( next ) => {
			index = ( next + items.length ) % items.length;

			const source = items[ index ];
			const thumb = source.querySelector( 'img' );

			image.src = source.dataset.dssdcFull;
			image.alt = thumb ? thumb.alt : '';
			counter.textContent = ( index + 1 ) + ' / ' + items.length;
		};

		const notify = ( open ) => document.dispatchEvent( new CustomEvent( 'dssdc:lightbox', { detail: { open } } ) );

		items.forEach( ( item, position ) => {
			item.addEventListener( 'click', () => {
				show( position );
				dialog.showModal();
				notify( true );
			} );
		} );

		dialog.querySelector( '[data-dssdc-lightbox-prev]' ).addEventListener( 'click', () => show( index - 1 ) );
		dialog.querySelector( '[data-dssdc-lightbox-next]' ).addEventListener( 'click', () => show( index + 1 ) );
		dialog.querySelector( '[data-dssdc-lightbox-close]' ).addEventListener( 'click', () => dialog.close() );

		dialog.addEventListener( 'click', ( event ) => {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );

		dialog.addEventListener( 'keydown', ( event ) => {
			if ( 'ArrowLeft' === event.key ) {
				show( index - 1 );
			} else if ( 'ArrowRight' === event.key ) {
				show( index + 1 );
			}
		} );

		dialog.addEventListener( 'close', () => notify( false ) );
		addSwipe( dialog, ( direction ) => show( index - direction ) );
	}

	initReveal();
	initMenu();
	initQuickbar();
	initAccordion();
	initServices();
	initCarousel();
	initGallery();
	initLightbox();
}() );
