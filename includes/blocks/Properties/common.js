( function($) {
	const PropertiesBlock = {
		isInitedAjax: false,

		init: function () {
			if (!VKCB_STORAGE) return;
			this.initAjaxFilter();
			this.initAjaxLoadMoreBtn();
		},

		initAjaxFilter: function () {
			const self = this;
			$(document).on('change', '.vkcb-properties-filter-select', function (e) {
				e.preventDefault();
				if (self.isInitedAjax) return;

				const $select = $(this),
						$container = $select.closest('.vkcb-properties-filter-container'),
						$btn = $container.find('.vkcb-properties-filter-load-more-btn'),
						$loader = $container.find('.vkcb-properties-filter-loader'),
						$body = $container.find('.vkcb-properties-filter-body');

				self.isInitedAjax = true;
				$loader.addClass('loading');
				jQuery.post(VKCB_STORAGE['ajax_url'], {
					action: VKCB_STORAGE['ajax_action_sort'],
					nonce: VKCB_STORAGE['ajax_nonce'],
					attributes: $container.data('attributes'),
					order: $select.val(),
				})
					.then( function( response, reject ) {
						var rez = {};
						if ( response === '' || response === 0 ) {
							rez = { error: true };
						} else {
							try {
								rez = JSON.parse( response );
							} catch (e) {
								rez = { error: true };
								console.log( response );
							}
						}

						if (rez.success && !rez.error) {
							$body.html(rez.properties.content);
							$btn.data('paged', 1);
							$btn.parent().removeClass('disactive');
						}
						self.isInitedAjax = false;
						$loader.removeClass('loading');
					} );
			});
		},

		initAjaxLoadMoreBtn: function () {
			$(document).on('click', '.vkcb-properties-filter-load-more-btn', function (e) {
				e.preventDefault();
				if (self.isInitedAjax) return;

				const $btn = $(this),
						$container = $btn.closest('.vkcb-properties-filter-container'),
						$select = $container.find('.vkcb-properties-filter-select'),
						$loader = $container.find('.vkcb-properties-filter-loader'),
						$body = $container.find('.vkcb-properties-filter-body');

				self.isInitedAjax = true;
				$btn.addClass('loading');
				$loader.addClass('loading');
				const paged = parseInt($btn.data('paged')) + 1;
				jQuery.post(VKCB_STORAGE['ajax_url'], {
					action: VKCB_STORAGE['ajax_action_more'],
					nonce: VKCB_STORAGE['ajax_nonce'],
					attributes: $container.data('attributes'),
					paged: paged,
					order: $select.val(),
				})
					.then( function( response, reject ) {
						var rez = {};
						if ( response === '' || response === 0 ) {
							rez = { error: true };
						} else {
							try {
								rez = JSON.parse( response );
							} catch (e) {
								rez = { error: true };
								console.log( response );
							}
						}

						if (rez.success && !rez.error) {
							$body.append(rez.properties.content);
							if (paged < $btn.data('limit')) {
								$btn.data('paged', parseInt($btn.data('paged')) + 1);
							} else {
								$btn.parent().addClass('disactive');
							}
						}
						self.isInitedAjax = false;
						$btn.removeClass('loading');
						$loader.removeClass('loading');
					} );
			});
		},
	};
	$(window).load(() => { PropertiesBlock.init() });
} )(jQuery);
