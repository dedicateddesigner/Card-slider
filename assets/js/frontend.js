/**
 * Frontend script for Elementor Responsive Container Slider Addon
 */
(function ($) {
	'use strict';

	class ElementorCardSlider {
		constructor($element) {
			this.$element = $element;
			this.$container = $element.find('.card-slider-container');
			if (!this.$container.length) return;

			this.settings = this.$container.data('settings') || {};
			this.swiperInstance = null;
			this.observer = null;

			// Active Swiper constructor
			this.SwiperClass = window.Swiper;
			if (!this.SwiperClass && window.elementorFrontend && window.elementorFrontend.utils && window.elementorFrontend.utils.swiper) {
				this.SwiperClass = window.elementorFrontend.utils.swiper;
			}

			this.init();
		}

		init() {
			this.updateLayout();

			// Bind resize event with debounce
			$(window).on('resize', this.debounce(() => this.updateLayout(), 150));
		}

		updateLayout() {
			const width = window.innerWidth;
			const tabletBreakpoint = parseInt(this.settings.breakpoint_tablet) || 1024;
			const mobileBreakpoint = parseInt(this.settings.breakpoint_mobile) || 768;

			let isSliderEnabled = false;
			let device = 'desktop';

			if (width <= mobileBreakpoint) {
				device = 'mobile';
				isSliderEnabled = this.settings.slider_enable_mobile === 'yes';
			} else if (width <= tabletBreakpoint) {
				device = 'tablet';
				isSliderEnabled = this.settings.slider_enable_tablet === 'yes';
			} else {
				device = 'desktop';
				isSliderEnabled = this.settings.slider_enable_desktop === 'yes';
			}

			if (isSliderEnabled) {
				this.$container.removeClass('slider-inactive').addClass('slider-active');
				this.initSlider(device);
			} else {
				this.$container.removeClass('slider-active').addClass('slider-inactive');
				this.destroySlider();
				this.applyGridStyles(device);
			}
		}

		initSlider(device) {
			// If already initialized, destroy first to re-apply the correct device settings
			this.destroySlider();

			if (!this.SwiperClass) {
				console.error('Swiper library is not available.');
				return;
			}

			const swiperOptions = this.buildSwiperOptions(device);

			// Initialize Swiper
			this.swiperInstance = new this.SwiperClass(this.$container[0], swiperOptions);

			// Apply marquee class conditionally
			if (this.settings.marquee_enable === 'yes') {
				this.$container.addClass('elementor-container-slider-marquee');
			} else {
				this.$container.removeClass('elementor-container-slider-marquee');
			}

			// Viewport performance observer for autoplay
			if ((this.settings.marquee_enable === 'yes') || (this.settings.autoplay === 'yes')) {
				this.setupViewportObserver();
			}
		}

		destroySlider() {
			if (this.observer) {
				this.observer.disconnect();
				this.observer = null;
			}

			if (this.swiperInstance) {
				this.swiperInstance.destroy(true, true);
				this.swiperInstance = null;
			}
		}

		applyGridStyles(device) {
			let spv = this.settings.slides_per_view_desktop || '4';
			let gap = this.settings.slides_gap_desktop || 20;

			if (device === 'tablet') {
				spv = this.settings.slides_per_view_tablet || '2';
				gap = this.settings.slides_gap_tablet || 15;
			} else if (device === 'mobile') {
				spv = this.settings.slides_per_view_mobile || '1';
				gap = this.settings.slides_gap_mobile || 10;
			}

			// Handle 'auto' slides per view fallback in grid mode
			if (spv === 'auto') {
				spv = '3';
			}

			this.$container.css({
				'--grid-cols': spv,
				'--grid-gap': gap + 'px'
			});
		}

		buildSwiperOptions(device) {
			const slidesPerView = this.getDeviceSetting('slides_per_view', device);
			const gap = parseInt(this.getDeviceSetting('slides_gap', device)) || 20;

			const options = {
				slidesPerView: slidesPerView === 'auto' ? 'auto' : parseFloat(slidesPerView) || 1,
				spaceBetween: gap,
				watchSlidesProgress: true,
				keyboard: {
					enabled: true,
					onlyInViewport: true,
				},
				// ARIA labels and focus states are natively supported by Swiper
				a11y: {
					enabled: true,
					prevSlideMessage: 'Previous slide',
					nextSlideMessage: 'Next slide',
					firstSlideMessage: 'This is the first slide',
					lastSlideMessage: 'This is the last slide',
				}
			};

			// Navigation
			if (this.settings.navigation_show === 'yes' && this.settings.marquee_enable !== 'yes') {
				options.navigation = {
					nextEl: this.$element.find('.swiper-button-next')[0],
					prevEl: this.$element.find('.swiper-button-prev')[0],
				};
			}

			// Pagination
			if (this.settings.pagination_show === 'yes' && this.settings.marquee_enable !== 'yes') {
				options.pagination = {
					el: this.$element.find('.swiper-pagination')[0],
					clickable: true,
					dynamicBullets: false,
				};
			}

			// Scrollbar
			if (this.settings.scrollbar_show === 'yes' && this.settings.marquee_enable !== 'yes') {
				options.scrollbar = {
					el: this.$element.find('.swiper-scrollbar')[0],
					draggable: true,
				};
			}

			// Autoplay & Loop Behaviors
			if (this.settings.marquee_enable === 'yes') {
				// Continuous Marquee Settings
				options.loop = true;
				options.freeMode = {
					enabled: true,
					momentum: false,
				};
				options.speed = parseInt(this.settings.marquee_speed) || 5000;
				options.autoplay = {
					delay: 0,
					disableOnInteraction: false,
					pauseOnMouseEnter: this.settings.marquee_pause_hover === 'yes',
				};
				options.allowTouchMove = this.settings.marquee_pause_interaction !== 'yes';
			} else {
				// Standard Carousel Settings
				options.loop = this.settings.loop === 'yes';
				options.centeredSlides = this.settings.center_slides === 'yes';
				options.rewind = this.settings.rewind === 'yes';
				options.freeMode = this.settings.free_scroll === 'yes';

				if (this.settings.autoplay === 'yes') {
					options.autoplay = {
						delay: parseInt(this.settings.autoplay_speed) || 3000,
						disableOnInteraction: false,
						pauseOnMouseEnter: true,
					};
				}
			}

			return options;
		}

		getDeviceSetting(key, device) {
			const val = this.settings[key + '_' + device];
			if (val === 'auto') return 'auto';
			return val !== undefined ? val : this.settings[key + '_desktop'];
		}

		setupViewportObserver() {
			if (!('IntersectionObserver' in window)) return;

			// Disconnect any existing observer
			if (this.observer) {
				this.observer.disconnect();
			}

			this.observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					if (this.swiperInstance && this.swiperInstance.autoplay) {
						if (entry.isIntersecting) {
							this.swiperInstance.autoplay.start();
						} else {
							this.swiperInstance.autoplay.stop();
						}
					}
				});
			}, { threshold: 0.1 });

			this.observer.observe(this.$container[0]);
		}

		debounce(func, wait) {
			let timeout;
			return function (...args) {
				clearTimeout(timeout);
				timeout = setTimeout(() => func.apply(this, args), wait);
			};
		}
	}

	// Hook into Elementor's JS ready events
	$(window).on('elementor/frontend/init', () => {
		elementorFrontend.hooks.addAction('frontend/element_ready/card-slider-widget.default', ($element) => {
			new ElementorCardSlider($element);
		});
	});

})(jQuery);
