(function () {
	'use strict';

	function normalizePath(rawPath) {
		try {
			return decodeURIComponent(rawPath || '/').replace(/\/+$/, '') || '/';
		} catch (e) {
			return (rawPath || '/').replace(/\/+$/, '') || '/';
		}
	}

	function initMobileBottomBar() {
		var currentPath = normalizePath(window.location.pathname);

		document.querySelectorAll('.mbb-item[data-path]').forEach(function (link) {
			var targetPath = normalizePath(link.getAttribute('data-path'));
			var isHome = link.getAttribute('data-mbb-home') === '1' || targetPath === '/';
			if ((isHome && currentPath === targetPath) || (!isHome && currentPath.indexOf(targetPath) === 0)) {
				link.classList.add('is-active');
			}
		});

		var scrollBtn = document.getElementById('mbbScrollTop');
		if (scrollBtn) {
			var onScroll = function () {
				scrollBtn.classList.toggle('is-shown', window.scrollY > 250);
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();

			scrollBtn.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}

		var modal = document.getElementById('mbbSearchModal');
		if (!modal) {
			return;
		}

		var searchInput = document.getElementById('mbbSearchInput');
		var searchResults = document.getElementById('mbbSearchResults');
		var closeBtn = document.getElementById('mbbSearchClose');
		var config = window.mbbConfig || {};
		var debounceTimer = null;
		var activeController = null;

		function openSearchModal() {
			modal.hidden = false;
			modal.classList.add('is-open');
			if (searchInput) {
				setTimeout(function () {
					searchInput.focus();
				}, 40);
			}
		}

		function closeSearchModal() {
			modal.classList.remove('is-open');
			modal.hidden = true;
		}

		document.querySelectorAll('[data-mbb-action="search"]').forEach(function (btn) {
			btn.addEventListener('click', openSearchModal);
		});

		if (closeBtn) {
			closeBtn.addEventListener('click', closeSearchModal);
		}

		modal.addEventListener('click', function (evt) {
			if (evt.target === modal) {
				closeSearchModal();
			}
		});

		document.addEventListener('keydown', function (evt) {
			if (evt.key === 'Escape' && modal.classList.contains('is-open')) {
				closeSearchModal();
			}
		});

		function clearResults() {
			if (searchResults) {
				searchResults.innerHTML = '';
			}
		}

		function renderStatus(text) {
			if (!searchResults) {
				return;
			}
			searchResults.innerHTML = '';
			var status = document.createElement('div');
			status.className = 'mbb-search-status';
			status.textContent = text;
			searchResults.appendChild(status);
		}

		function renderItems(items) {
			if (!searchResults) {
				return;
			}
			searchResults.innerHTML = '';
			if (!Array.isArray(items) || items.length === 0) {
				renderStatus(config.noResultsText || 'نتیجه‌ای یافت نشد.');
				return;
			}
			items.forEach(function (item) {
				if (!item || !item.url || !item.title) {
					return;
				}
				var anchor = document.createElement('a');
				anchor.className = 'mbb-search-result-link';
				anchor.href = item.url;
				anchor.textContent = item.title;
				searchResults.appendChild(anchor);
			});
		}

		if (searchInput && config.restSearchUrl) {
			searchInput.addEventListener('input', function () {
				var query = searchInput.value.trim();
				clearTimeout(debounceTimer);

				if (query.length < 2) {
					if (activeController) {
						activeController.abort();
					}
					clearResults();
					return;
				}

				debounceTimer = setTimeout(function () {
					if (activeController) {
						activeController.abort();
					}
					activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;
					renderStatus(config.searchingText || 'در حال جستجو...');

					var separator = config.restSearchUrl.indexOf('?') === -1 ? '?' : '&';
					var endpoint = config.restSearchUrl + separator + 'search=' + encodeURIComponent(query) + '&per_page=6';

					fetch(endpoint, activeController ? { signal: activeController.signal } : undefined)
						.then(function (res) {
							if (!res.ok) {
								throw new Error('HTTP ' + res.status);
							}
							return res.json();
						})
						.then(renderItems)
						.catch(function (err) {
							if (err && err.name === 'AbortError') {
								return;
							}
							renderStatus(config.errorText || 'خطا در دریافت نتایج.');
						});
				}, 260);
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initMobileBottomBar);
	} else {
		initMobileBottomBar();
	}
})();
