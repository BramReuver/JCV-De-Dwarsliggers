/* JCV De Dwarsliggers – interactie. Geen bibliotheken nodig. */
(function () {
	'use strict';

	var doc = document.documentElement;
	var minderBeweging = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

	/* ---------- Kop: vast na scrollen, verbergen bij omlaag scrollen ---------- */
	var kop = $('[data-kop]');
	if (kop) {
		var vorige = window.scrollY;
		var tik = false;
		var update = function () {
			var y = window.scrollY;
			kop.classList.toggle('is-vast', y > 30);
			if (!doc.classList.contains('is-menu-open')) {
				kop.classList.toggle('is-weg', y > 420 && y > vorige + 4);
				if (y < vorige - 4) { kop.classList.remove('is-weg'); }
			}
			vorige = y;
			tik = false;
		};
		window.addEventListener('scroll', function () { if (!tik) { tik = true; requestAnimationFrame(update); } }, { passive: true });
		update();
	}

	/* ---------- Mobiel menu ---------- */
	var knop = $('[data-menuknop]');
	var nav = $('[data-nav]');
	if (knop && nav) {
		var zet = function (open) {
			doc.classList.toggle('is-menu-open', open);
			knop.setAttribute('aria-expanded', open ? 'true' : 'false');
			knop.querySelector('.sr').textContent = open ? 'Menu sluiten' : 'Menu';
			if (open) {
				var eerste = nav.querySelector('a');
				if (eerste) { setTimeout(function () { eerste.focus(); }, 60); }
			}
		};
		knop.addEventListener('click', function () { zet(!doc.classList.contains('is-menu-open')); });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && doc.classList.contains('is-menu-open')) { zet(false); knop.focus(); }
		});
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) { zet(false); } });
		window.addEventListener('resize', function () { if (window.innerWidth > 1120) { zet(false); } });
	}

	/* ---------- Verschijnen bij scrollen ---------- */
	var reveal = $$('[data-reveal]');
	if ('IntersectionObserver' in window && !minderBeweging) {
		var io = new IntersectionObserver(function (items) {
			items.forEach(function (it) {
				if (it.isIntersecting) { it.target.classList.add('is-zichtbaar'); io.unobserve(it.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		reveal.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 70 + 'ms'; io.observe(el); });
	} else {
		reveal.forEach(function (el) { el.classList.add('is-zichtbaar'); });
	}

	/* ---------- Cijfers op de spoorbaan optellen ---------- */
	var tellers = $$('[data-tel]');
	if (tellers.length && 'IntersectionObserver' in window && !minderBeweging) {
		var fmt = new Intl.NumberFormat('nl-NL');
		var tio = new IntersectionObserver(function (items) {
			items.forEach(function (it) {
				if (!it.isIntersecting) { return; }
				var el = it.target;
				var doel = parseInt(el.getAttribute('data-tel'), 10);
				var start = doel === 1998 ? 1950 : 0;
				var t0 = performance.now();
				var stap = function (t) {
					var p = Math.min(1, (t - t0) / 1200);
					var v = Math.round(start + (doel - start) * (1 - Math.pow(1 - p, 3)));
					el.textContent = doel === 1998 ? String(v) : fmt.format(v);
					if (p < 1) { requestAnimationFrame(stap); }
				};
				requestAnimationFrame(stap);
				tio.unobserve(el);
			});
		}, { threshold: 0.6 });
		tellers.forEach(function (el) { tio.observe(el); });
	}

	/* ---------- Aftellen ---------- */
	var cd = $('[data-countdown]');
	if (cd) {
		var doel = parseInt(cd.getAttribute('data-countdown'), 10) * 1000;
		var vakken = {};
		$$('[data-cd]', cd).forEach(function (el) { vakken[el.getAttribute('data-cd')] = el; });
		var twee = function (n) { return (n < 10 ? '0' : '') + n; };
		var klok = function () {
			var rest = Math.max(0, Math.floor((doel - Date.now()) / 1000));
			if (rest <= 0) {
				var k = $('.aftellen__klok', cd);
				if (k) { k.outerHTML = '<p class="aftellen__klaar"></p>'; $('.aftellen__klaar', cd).textContent = cd.getAttribute('data-na'); }
				return;
			}
			vakken.dagen.textContent = twee(Math.floor(rest / 86400));
			vakken.uren.textContent = twee(Math.floor(rest % 86400 / 3600));
			vakken.minuten.textContent = twee(Math.floor(rest % 3600 / 60));
			vakken.seconden.textContent = twee(rest % 60);
			setTimeout(klok, 1000 - (Date.now() % 1000));
		};
		klok();
	}

	/* ---------- Fotoarchief: zoeken en filteren ---------- */
	var archief = $('[data-archief]');
	if (archief) {
		var zoek = $('[data-archief-zoek]', archief);
		var jaar = $('[data-archief-jaar]', archief);
		var catGroep = $('[data-archief-cat]', archief);
		var kaarten = $$('[data-album]', archief);
		var status = $('[data-archief-status]', archief);
		var leeg = $('[data-archief-leeg]', archief);
		var cat = (catGroep && catGroep.querySelector('.is-actief')) ? catGroep.querySelector('.is-actief').getAttribute('data-waarde') : '';
		var filter = function () {
			var q = (zoek && zoek.value || '').trim().toLowerCase();
			var j = jaar ? jaar.value : '';
			var n = 0;
			kaarten.forEach(function (k) {
				var ok = (!q || k.getAttribute('data-zoek').indexOf(q) > -1) && (!j || k.getAttribute('data-jaar') === j) && (!cat || k.getAttribute('data-cat') === cat);
				k.hidden = !ok;
				if (ok) { n++; }
			});
			if (leeg) { leeg.hidden = n > 0; }
			if (status) { status.textContent = (q || j || cat) ? n + (n === 1 ? ' album gevonden' : ' albums gevonden') : ''; }
		};
		if (zoek) { zoek.addEventListener('input', filter); }
		if (jaar) { jaar.addEventListener('change', filter); }
		if (catGroep) {
			catGroep.addEventListener('click', function (e) {
				var b = e.target.closest('.chip');
				if (!b) { return; }
				$$('.chip', catGroep).forEach(function (c) { c.classList.toggle('is-actief', c === b); c.setAttribute('aria-pressed', c === b ? 'true' : 'false'); });
				cat = b.getAttribute('data-waarde');
				filter();
			});
		}
	}

	/* ---------- Feestkalender: filter op soort ---------- */
	var evf = $('[data-ev-filter]');
	if (evf) {
		evf.addEventListener('click', function (e) {
			var b = e.target.closest('.chip');
			if (!b) { return; }
			var w = b.getAttribute('data-waarde');
			$$('.chip', evf).forEach(function (c) { c.classList.toggle('is-actief', c === b); });
			$$('.agenda__item').forEach(function (it) { it.hidden = !!w && (' ' + it.getAttribute('data-soort') + ' ').indexOf(' ' + w + ' ') === -1; });
		});
	}

	/* ---------- Vrienden: bedrag kiezen ---------- */
	var select = $('#dw-vrienden-abonnement');
	$$('[data-kies-bedrag]').forEach(function (b) {
		b.setAttribute('aria-pressed', 'false');
		b.addEventListener('click', function () {
			var trede = b.closest('.trede');
			$$('[data-kies-bedrag]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); x.closest('.trede').classList.toggle('is-gekozen', x === b); });
			if (select) {
				select.value = trede.getAttribute('data-bedrag');
				if (window.innerWidth < 900) { select.scrollIntoView({ behavior: minderBeweging ? 'auto' : 'smooth', block: 'center' }); }
			}
		});
	});
	if (select) {
		select.addEventListener('change', function () {
			$$('.trede').forEach(function (t) {
				var aan = t.getAttribute('data-bedrag') === select.value;
				t.classList.toggle('is-gekozen', aan);
				t.querySelector('button').setAttribute('aria-pressed', aan ? 'true' : 'false');
			});
		});
	}

	/* ---------- Formulieren: tijdstempel + duidelijke foutmeldingen ---------- */
	$$('[data-dw-form]').forEach(function (form) {
		var t = form.querySelector('[data-dw-tijd]');
		if (t) { t.value = Math.floor(Date.now() / 1000); }
		form.addEventListener('submit', function (e) {
			var eerste = null;
			$$('.veld', form).forEach(function (veld) {
				var inp = veld.querySelector('input, textarea, select');
				if (!inp) { return; }
				var oud = veld.querySelector('.veld__fout');
				if (oud) { oud.remove(); }
				veld.classList.remove('veld--fout');
				inp.removeAttribute('aria-invalid');
				var fout = '';
				if (inp.type === 'checkbox') {
					if (inp.required && !inp.checked) { fout = 'Vink dit aan om verder te gaan.'; }
				} else if (inp.required && !inp.value.trim()) {
					fout = 'Vul dit veld in.';
				} else if (inp.type === 'email' && inp.value && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(inp.value)) {
					fout = 'Dit lijkt geen geldig e-mailadres.';
				} else if (inp.type === 'tel' && inp.value && !/^[0-9 +()\-]{8,20}$/.test(inp.value)) {
					fout = 'Vul een geldig telefoonnummer in, bijvoorbeeld 06 12345678.';
				}
				if (fout) {
					var p = document.createElement('p');
					p.className = 'veld__fout';
					p.id = inp.id + '-fout';
					p.textContent = fout;
					veld.appendChild(p);
					veld.classList.add('veld--fout');
					inp.setAttribute('aria-invalid', 'true');
					inp.setAttribute('aria-describedby', p.id);
					if (!eerste) { eerste = inp; }
				}
			});
			if (eerste) {
				e.preventDefault();
				eerste.focus();
			} else {
				var k = form.querySelector('button[type="submit"]');
				if (k) { k.disabled = true; k.querySelector('span').textContent = 'Bezig met versturen…'; }
			}
		});
	});
	var ok = $('.melding--ok');
	if (ok) { ok.focus({ preventScroll: true }); }

	/* ---------- Galerij: meer laden + lightbox ---------- */
	var galerij = $('[data-galerij]');
	var dataEl = $('#galerij-data');
	if (galerij && dataEl) {
		var fotos = [];
		try { fotos = JSON.parse(dataEl.textContent); } catch (err) { fotos = []; }
		var getoond = $$('.galerij__item', galerij).length;
		var meer = $('[data-meer]');
		var maakItem = function (f, i) {
			var a = document.createElement('a');
			a.className = 'galerij__item';
			a.href = f.g;
			a.setAttribute('data-index', i);
			a.style.setProperty('--r', (f.w / Math.max(1, f.h)).toFixed(4));
			var img = document.createElement('img');
			if (window.dwFotoBron) {
				window.dwFotoBron.lui(img, f.k);
			} else {
				img.src = f.k;
				if (f.m) { img.srcset = f.k + ' 480w, ' + f.m + ' 960w'; img.sizes = '(max-width: 600px) 50vw, 25vw'; }
			}
			img.alt = f.a + ' – foto ' + (i + 1);
			img.loading = 'lazy';
			img.decoding = 'async';
			img.width = f.w;
			img.height = f.h;
			a.appendChild(img);
			return a;
		};
		var laadMeer = function () {
			var frag = document.createDocumentFragment();
			var tot = Math.min(fotos.length, getoond + 40);
			for (var i = getoond; i < tot; i++) { frag.appendChild(maakItem(fotos[i], i)); }
			galerij.appendChild(frag);
			getoond = tot;
			if (meer && getoond >= fotos.length) { meer.parentNode.remove(); meer = null; }
		};
		if (meer) {
			meer.addEventListener('click', laadMeer);
			if ('IntersectionObserver' in window) {
				var mio = new IntersectionObserver(function (it) { if (it[0].isIntersecting && meer) { laadMeer(); } }, { rootMargin: '600px' });
				mio.observe(meer);
			}
		}

		var lb = $('[data-lightbox]');
		var lbImg = $('[data-lb-img]', lb);
		var lbTel = $('[data-lb-teller]', lb);
		var lbLaden = $('[data-lb-laden]', lb);
		var podium = $('[data-lb-podium]', lb);
		var huidig = 0;
		var terugFocus = null;
		// bron(): geeft het adres van een foto. Op de echte site is dat gewoon het adres zelf;
		// in de statische preview levert window.dwFotoBron het op uit een gebundeld fotopakket.
		var bron = function (u, klaar) { if (window.dwFotoBron) { window.dwFotoBron.url(u, klaar); } else { klaar(u); } };
		var preload = function (i) { if (fotos[i]) { bron(fotos[i].g, function (u) { var im = new Image(); im.src = u; }); } };
		var toon = function (i) {
			huidig = (i + fotos.length) % fotos.length;
			var f = fotos[huidig];
			lbImg.classList.add('is-laden');
			lbLaden.classList.add('is-zichtbaar');
			bron(f.g, function (u) {
				var nieuw = new Image();
				nieuw.onload = nieuw.onerror = function () {
					if (fotos[huidig] !== f) { return; }
					lbImg.src = u;
					lbImg.alt = f.a + ' – foto ' + (huidig + 1);
					lbImg.classList.remove('is-laden');
					lbLaden.classList.remove('is-zichtbaar');
				};
				nieuw.src = u;
			});
			lbTel.textContent = (huidig + 1) + ' / ' + fotos.length;
			preload(huidig + 1);
			preload(huidig - 1);
		};
		var open = function (i) {
			terugFocus = document.activeElement;
			lb.hidden = false;
			doc.style.overflow = 'hidden';
			toon(i);
			$('[data-lb-sluit]', lb).focus();
		};
		var sluit = function () {
			lb.hidden = true;
			doc.style.overflow = '';
			if (document.fullscreenElement) { document.exitFullscreen(); }
			if (huidig >= getoond) { while (getoond <= huidig) { laadMeer(); } }
			var item = galerij.querySelector('[data-index="' + huidig + '"]');
			(item || terugFocus || galerij).focus();
		};
		galerij.addEventListener('click', function (e) {
			var a = e.target.closest('.galerij__item');
			if (!a) { return; }
			e.preventDefault();
			open(parseInt(a.getAttribute('data-index'), 10));
		});
		$('[data-lb-sluit]', lb).addEventListener('click', sluit);
		$('[data-lb-vorige]', lb).addEventListener('click', function () { toon(huidig - 1); });
		$('[data-lb-volgende]', lb).addEventListener('click', function () { toon(huidig + 1); });
		$('[data-lb-volledig]', lb).addEventListener('click', function () {
			try {
				if (document.fullscreenElement) { document.exitFullscreen(); } else if (lb.requestFullscreen) { lb.requestFullscreen(); }
			} catch (err) { /* niet ondersteund */ }
		});
		podium.addEventListener('click', function (e) { if (e.target === podium) { sluit(); } });
		document.addEventListener('keydown', function (e) {
			if (lb.hidden) { return; }
			if (e.key === 'Escape') { sluit(); }
			else if (e.key === 'ArrowLeft') { toon(huidig - 1); }
			else if (e.key === 'ArrowRight') { toon(huidig + 1); }
			else if (e.key === 'Tab') {
				var f = $$('button', lb);
				var idx = f.indexOf(document.activeElement);
				if (e.shiftKey && idx <= 0) { e.preventDefault(); f[f.length - 1].focus(); }
				else if (!e.shiftKey && idx === f.length - 1) { e.preventDefault(); f[0].focus(); }
			}
		});
		// Vegen op telefoon en tablet.
		var sx = null, sy = 0;
		podium.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') { sx = e.clientX; sy = e.clientY; } });
		podium.addEventListener('pointermove', function (e) {
			if (sx === null) { return; }
			var dx = e.clientX - sx;
			if (Math.abs(dx) > Math.abs(e.clientY - sy)) { lbImg.style.transform = 'translateX(' + dx + 'px) rotate(' + dx / 60 + 'deg)'; }
		});
		var los = function (e) {
			if (sx === null) { return; }
			var dx = e.clientX - sx;
			lbImg.style.transform = '';
			sx = null;
			if (dx > 50) { toon(huidig - 1); } else if (dx < -50) { toon(huidig + 1); }
		};
		podium.addEventListener('pointerup', los);
		podium.addEventListener('pointercancel', los);
	}
})();

/* Eigenwijs detail: helemaal onderaan rolt ons boompje nog even om. */
(function () {
	var einde = document.querySelector('[data-einde]');
	if (!einde) { return; }
	if (!('IntersectionObserver' in window)) { einde.classList.add('is-zichtbaar'); return; }
	var io = new IntersectionObserver(function (items) {
		items.forEach(function (it) { if (it.isIntersecting) { einde.classList.add('is-zichtbaar'); io.disconnect(); } });
	}, { threshold: 0.6 });
	io.observe(einde);
})();
