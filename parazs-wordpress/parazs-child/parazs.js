// Mobile menu toggle.
document.addEventListener('click', function (e) {
	var btn = e.target.closest('.pz-burger');
	if (!btn) return;
	var open = btn.getAttribute('aria-expanded') !== 'true';
	btn.setAttribute('aria-expanded', open);
	document.querySelector('.pz-header').classList.toggle('is-open', open);
});

// Cookie notice: only strictly necessary cookies are used, so this informs (no consent needed) and remembers dismissal.
(function () {
	var box = document.querySelector('.pz-suti');
	if (!box || document.cookie.indexOf('pz_suti_info=1') !== -1) return;
	box.hidden = false;
	box.querySelector('.pz-suti__ok').addEventListener('click', function () {
		document.cookie = 'pz_suti_info=1; max-age=31536000; path=/; SameSite=Lax';
		box.hidden = true;
	});
})();
