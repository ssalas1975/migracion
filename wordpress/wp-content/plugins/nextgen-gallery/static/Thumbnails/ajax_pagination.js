jQuery(function ($) {
	NggAjaxNavigation = {
		loading_image: null,

		/**
		 * Initializes the AJAX paginators
		 */
		init: function () {
			var self = this;
			$('body').on('click', 'a.page-numbers, a.prev, a.next', function (e) {
				var $this = $(this);
				var $gallery = $this.parents('.ngg-galleryoverview:first');
				var gallery_id = $gallery.attr('id').replace('ngg-gallery-', '').replace(/-\d+$/, '');

				if ($gallery.hasClass('ngg-ajax-pagination-none')) return;

				// The response is injected into the page, so only fetch it from this site. Other links navigate normally.
				if (this.origin !== window.location.origin) return;

				e.preventDefault();

				self.toggle_busy(true);

				var href = $this.attr('href');

				$.get({
					url: href,
					headers: {'X-NGG-Pagination-Request': true},
					success: function (response) {
						var html = $(response);
						// The same shortcode twice on a page (a term description and a widget) renders twice in the
						// response; one copy replaces the clicked gallery, or every click would add another.
						var $replacement = html.find('div[id*="ngg-gallery-' + gallery_id + '"]').first();

						// A response without this gallery would replace it with nothing; open the page instead.
						if (!$replacement.length) {
							window.location.href = href;
							return;
						}

						$gallery.replaceWith($replacement);

						// Let the user know that we've refreshed the content
						$(document).trigger('refreshed');

						// Emit an event that doesn't require jQuery
						const event = new Event('nextgen_page_refreshed');
						document.dispatchEvent(event);
					}
				})
					.fail(function (xhr) {
						// The server answered with an error (a 404, a 500): follow the link as if it had no AJAX
						// handler. Status 0 is an aborted request, e.g. the visitor already left the page.
						if (xhr && xhr.status > 0) {
							window.location.href = href;
						}
					})
					.always(function () {
						self.toggle_busy(false);
					});
			});
		},

		/**
		 * Gets the querystring parameters for a url
		 * @param url
		 * @return {Object}
		 */
		get_querystring_params_from_url: function (url) {
			var url_params = {};
			var url_parts = url.split('?');
			if (url_parts.length == 2) {
				url_parts = url_parts[1].split('&');
				for (var key in url_parts) {
					var param = url_parts[key].split('=');
					url_params[param[0]] = param.length == 2 ? param[1] : '';
				}
			}
			return url_params;
		},

		toggle_busy: function (busy) {
			$('body, a').css('cursor', busy ? 'wait' : 'auto');
		}
	};

	NggAjaxNavigation.init();
});
