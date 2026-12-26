/*
Author       : Themesvila
Template Name: Portfx (Customized Single-Page Portfolio for Surya Kant Tiwari)
Version      : 2.0
*/

(function($) {
	'use strict';

	jQuery(document).ready(function($) {

		/* Active Mobile Menu */
		$(".mobile_menu").simpleMobileMenu({
			"menuStyle": "slide"
		});

		/* Mobile Menu Overlay */
		$('<div class="sm_menu_overlay"></div>').appendTo('body');
		$('#sm_menu_ham').on('click', function() {
			$('.sm_menu_overlay').toggleClass('active');
		});
		$('.sm_menu_overlay').on('click', function() {
			$('#sm_menu_ham').click();
		});

		/* Close mobile drawer & smooth-scroll for all single-page #hash links */
		$(document).on('click', 'a[href^="#"]', function(e) {
			if ($(this).hasClass('open-cv-modal') || $(this).hasClass('open-contact-modal')) {
				return;
			}
			var href = $(this).attr('href');
			if (!href || href === '#' || href === '#0') {
				return;
			}
			var $target = $(href);
			if ($target.length) {
				e.preventDefault();
				if ($('#sm_menu_ham').hasClass('open')) {
					$('#sm_menu_ham').click();
				}
				$('html, body').animate({
					scrollTop: $target.offset().top - 10
				}, 700);
			}
		});

		/* Update active nav highlight on scroll */
		var navItems = $('#main-menu li a[href^="#"]');
		$(window).on('scroll', function() {
			var scrollPos = $(window).scrollTop() + 140;
			navItems.each(function() {
				var currLink = $(this);
				var refId = currLink.attr('href');
				var refEl = $(refId);
				if (refEl.length) {
					if (refEl.offset().top <= scrollPos && refEl.offset().top + refEl.outerHeight() > scrollPos) {
						$('#main-menu li').removeClass('current');
						currLink.parent('li').addClass('current');
					}
				}
			});
		});

		/* Transition left social bar into pill dock once scrolling past hero */
		var $homeBanner = $('#home');
		var $socialDock = $('.fixed-social-dock');
		function updateSocialDock() {
			if (!$homeBanner.length || !$socialDock.length) {
				return;
			}
			var homeBottom = $homeBanner.offset().top + $homeBanner.outerHeight();
			var dockBottomOnPage = $(window).scrollTop() + ($(window).height() * 0.5) + ($socialDock.outerHeight() * 0.5);
			if (dockBottomOnPage >= homeBottom - 16) {
				$socialDock.addClass('is-scrolled');
			} else {
				$socialDock.removeClass('is-scrolled');
			}
		}
		$(window).on('scroll resize', updateSocialDock);
		updateSocialDock();

		/* Progress bars using IntersectionObserver with scroll/load fallback */
		function fillSkillBars() {
			$('.skillbar > span').each(function() {
				var $bar = $(this);
				var pct = $bar.data('percent');
				if (pct) {
					$bar.css('width', pct + '%');
				}
			});
		}
		if ('IntersectionObserver' in window && $('.skillbar').length) {
			var skillObs = new IntersectionObserver(function(entries, observer) {
				entries.forEach(function(entry) {
					if (entry.isIntersecting) {
						var $sp = $(entry.target).find('> span');
						$sp.css('width', $sp.data('percent') + '%');
						observer.unobserve(entry.target);
					}
				});
			}, { threshold: 0.15 });
			$('.skillbar').each(function() {
				skillObs.observe(this);
			});
		} else {
			fillSkillBars();
		}

		/* Printable CV Overlay Modal */
		$(document).on('click', '.open-cv-modal', function(e) {
			e.preventDefault();
			$('#cvModalOverlay').addClass('active');
			$('body').css('overflow', 'hidden');
		});
		$(document).on('click', '.close-cv-modal, #cvModalOverlay', function(e) {
			if (e.target === this || $(e.target).closest('.close-cv-modal').length) {
				$('#cvModalOverlay').removeClass('active');
				$('body').css('overflow', '');
			}
		});

		/* Let's Talk Contact Popup Modal */
		$(document).on('click', '.open-contact-modal', function(e) {
			e.preventDefault();
			if ($('#sm_menu_ham').hasClass('open')) {
				$('#sm_menu_ham').click();
			}
			var $overlay = $('#contactModalOverlay');
			$overlay.addClass('active');
			$('body').css('overflow', 'hidden');
			setTimeout(function() {
				$('#mcf_name').trigger('focus');
			}, 120);
		});
		$(document).on('click', '.close-contact-modal, #contactModalOverlay', function(e) {
			if (e.target === this || $(e.target).closest('.close-contact-modal').length) {
				$('#contactModalOverlay').removeClass('active');
				$('body').css('overflow', '');
			}
		});
		$(document).on('keydown', function(e) {
			if (e.key === 'Escape') {
				$('#cvModalOverlay, #contactModalOverlay').removeClass('active');
				$('body').css('overflow', '');
			}
		});

		/* Unified AJAX SMTP Contact Form Handler (Bottom Form & Let's Talk Modal) */
		$(document).on('submit', '.ajax-smtp-form', function(e) {
			e.preventDefault();
			var $form = $(this);
			var $btn = $form.find('button[type="submit"]');
			var $label = $btn.find('.lt-submit-label');
			var $alert = $form.prev('.lt-form-alert');
			var origText = 'Send Message';

			$btn.prop('disabled', true);
			$label.text('Sending message...');
			$alert.hide().removeClass('is-success is-error');

			$.ajax({
				url: ($form.attr('action') || 'index.php').split('#')[0] || 'index.php',
				method: 'POST',
				data: $form.serialize() + '&ajax=1',
				dataType: 'json',
				headers: { 'X-Requested-With': 'XMLHttpRequest' }
			}).done(function(res) {
				if (res && res.status === 'success') {
					$alert.addClass('is-success').text(res.message).fadeIn(200);
					$form[0].reset();
				} else {
					$alert.addClass('is-error').text((res && res.message) ? res.message : 'Unable to send message.').fadeIn(200);
				}
			}).fail(function() {
				$alert.addClass('is-error').text('Network error while contacting server. Please email suryatiwary55@gmail.com directly.').fadeIn(200);
			}).always(function() {
				$btn.prop('disabled', false);
				$label.text(origText);
			});
		});
	});

	/* PRELOADER JS */
	$(window).on('load', function() {
		$('.preloader').fadeOut();
		$('.preloader').delay(250).fadeOut('slow');
	});
	/* END PRELOADER JS */

	/* Image Popup */
	$('.popbtn').magnificPopup({
		type: 'image',
		gallery: {
			enabled: true
		}
	});

	/* START My Services Slider (3 visible at once, sliding 1-by-1 across all 8 cards) */
	$('.service-slider').owlCarousel({
		items: 3,
		slideBy: 1,
		autoplay: true,
		autoplayTimeout: 4200,
		autoplayHoverPause: true,
		center: false,
		loop: true,
		navText: [
			"<svg fill='none' viewBox='0 0 91 16'><path fill='#0F4C4A' d='M.289 7.43a1 1 0 00.008 1.413l6.398 6.33a1 1 0 001.407-1.422L2.414 8.125 8.04 2.437a1 1 0 00-1.422-1.406L.29 7.429zm90.704-.786L.995 7.133l.01 2 90-.49-.012-2z'/></svg>",
			"<svg fill='none' viewBox='0 0 91 16'><path fill='#0F4C4A' d='M90.707 8.707a1 1 0 000-1.414L84.343.929a1 1 0 10-1.414 1.414L88.585 8l-5.656 5.657a1 1 0 001.414 1.414l6.364-6.364zM0 9h90V7H0v2z'/></svg>"
		],
		nav: true,
		dots: true,
		margin: 30,
		responsive: {
			0: {
				items: 1,
				slideBy: 1
			},
			576: {
				items: 2,
				slideBy: 1
			},
			992: {
				items: 3,
				slideBy: 1
			}
		}
	});
	/* END My Services Slider */

	/* START PARTNER LOGO */
	$('.client-slider').owlCarousel({
		margin: 30,
		autoplay: true,
		autoplayTimeout: 3500,
		items: 6,
		nav: false,
		dots: false,
		loop: true,
		responsive: {
			0: { items: 2 },
			575: { items: 3 },
			768: { items: 4 },
			1000: { items: 5 },
			1200: { items: 6 }
		}
	});
	/* END PARTNER LOGO */

	/* WOW */
	new WOW().init();

})(jQuery);
