(function () {
	var root = document.documentElement, mode = document.getElementById('mode');
	if (mode) mode.onclick = function () {
		root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
		try { localStorage.nbTheme = root.dataset.theme; } catch (e) {}
	};
	var input = document.querySelector('.find input'), box = document.getElementById('results'), timer;
	if (input && box) input.addEventListener('input', function () {
		clearTimeout(timer);
		timer = setTimeout(function () {
			var q = input.value.trim();
			if (q.length < 3) { box.textContent = ''; return; }
			var url = new URL(NB.api);
			url.searchParams.set('search', q);
			url.searchParams.set('per_page', 5);
			fetch(url).then(function (r) { return r.json(); }).then(function (list) {
				if (input.value.trim() !== q) return;
				box.textContent = '';
				list.forEach(function (p) {
					var a = document.createElement('a');
					a.href = p.url;
					a.textContent = new DOMParser().parseFromString(p.title, 'text/html').body.textContent;
					box.appendChild(a);
				});
			}).catch(function () {});
		}, 350);
	});
	var burger = document.getElementById('burger');
	if (burger) burger.onclick = function () {
		burger.setAttribute('aria-expanded', document.body.classList.toggle('nb-open'));
	};
	var size = 16;
	document.querySelectorAll('[data-zoom]').forEach(function (b) {
		b.onclick = function () {
			size = Math.min(24, Math.max(14, size + 2 * b.dataset.zoom));
			document.querySelector('.article').style.fontSize = size + 'px';
		};
	});
	var up = document.getElementById('up');
	if (up) {
		up.onclick = function () { scrollTo({ top: 0, behavior: 'smooth' }); };
		addEventListener('scroll', function () { up.hidden = scrollY < 600; }, { passive: true });
	}
	var bar = document.querySelector('.progress');
	if (bar) addEventListener('scroll', function () {
		var max = root.scrollHeight - innerHeight;
		bar.style.width = (max > 0 ? scrollY / max * 100 : 0) + '%';
	}, { passive: true });
})();
