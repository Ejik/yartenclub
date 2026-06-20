(function () {
	document.addEventListener('DOMContentLoaded', function () {
		var toggle = document.querySelector('.menu-toggle');
		var nav = document.querySelector('.primary-navigation');

		if (toggle && nav) {
			toggle.addEventListener('click', function () {
				var isOpen = nav.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		}

		// На мобильных открываем подменю по клику на родительский пункт
		var parents = document.querySelectorAll('.primary-menu .menu-item-has-children > a');
		parents.forEach(function (link) {
			link.addEventListener('click', function (e) {
				if (window.innerWidth <= 782) {
					var li = link.parentElement;
					if (!li.classList.contains('show-submenu')) {
						e.preventDefault();
						li.classList.add('show-submenu');
					}
				}
			});
		});
	});
})();
