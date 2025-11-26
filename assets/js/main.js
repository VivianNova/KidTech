// Small accessible mobile nav toggle
document.addEventListener('DOMContentLoaded', function () {
	const toggle = document.querySelector('.nav-toggle');
	const nav = document.getElementById('primary-navigation');
	if (!toggle || !nav) return;

	function setOpen(open) {
		toggle.setAttribute('aria-expanded', String(open));
		nav.dataset.visible = open ? 'true' : 'false';
		if (open) {
			nav.classList.add('open');
			toggle.classList.add('open');
			nav.setAttribute('aria-hidden', 'false');
		} else {
			nav.classList.remove('open');
			toggle.classList.remove('open');
			nav.setAttribute('aria-hidden', 'true');
		}
	}

	toggle.addEventListener('click', function () {
		const expanded = toggle.getAttribute('aria-expanded') === 'true';
		setOpen(!expanded);
	});

	// Close menu on outside click or Escape
	document.addEventListener('click', (e) => {
		if (!nav.classList.contains('open')) return;
		if (!nav.contains(e.target) && !toggle.contains(e.target)) setOpen(false);
	});
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') setOpen(false);
	});
});
