"""Zet in de statische preview álle foto's van elk album, gebundeld in fotovellen.

Waarom bundelen? Een preview met 2.484 foto's in losse bestanden wordt ruim 7.000 bestanden, en een preview
mag samen hoogstens 256 MB zijn. Daarom gaan per album
  - de overzichtsfoto's (max. 400 px) per 96 in één WebP-fotovel (raster van 8 x 12), en
  - de grote foto's (max. 1200 px) per 9 in één WebP-fotovel (raster van 3 x 3).
De albumpagina haalt een pakket pas op als je naar die foto's scrolt of ze opent (lazy loading),
en knipt de foto er in de browser uit (canvas). Op de echte WordPress-site gebeurt dit niet: daar
laadt het thema gewoon de losse bestanden van de eigen server.
"""
import json, os, re, glob, html as H
from PIL import Image

MAN = json.load(open('/home/claude/archief/manifest.json'))
WEB = '/home/claude/archief/web/'
SITE = '/home/claude/export/site/'
PER = {'k': 48, 'g': 8}
LEEG = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=='

SHIM = r"""<script>
/* Alleen in de preview: foto's komen uit gebundelde fotopakketten (zie fotopakket.py). */
(function () {
	var vellen = {}, adressen = {};
	function vel(p) {
		if (!vellen[p]) {
			vellen[p] = new Promise(function (ok, nee) {
				var im = new Image();
				im.onload = function () { ok(im); };
				im.onerror = function () { delete vellen[p]; nee(); };
				im.src = p;
			});
		}
		return vellen[p];
	}
	function url(sleutel, klaar) {
		if (!sleutel || sleutel.indexOf('pk:') !== 0) { klaar(sleutel); return; }
		if (adressen[sleutel]) { klaar(adressen[sleutel]); return; }
		var d = sleutel.slice(3).split('|');
		vel(d[0]).then(function (im) {
			var c = document.createElement('canvas');
			c.width = +d[3]; c.height = +d[4];
			c.getContext('2d').drawImage(im, +d[1], +d[2], +d[3], +d[4], 0, 0, +d[3], +d[4]);
			c.toBlob(function (b) {
				if (!b) { klaar(''); return; }
				var u = URL.createObjectURL(b);
				adressen[sleutel] = u;
				klaar(u);
			}, 'image/jpeg', 0.9);
		}).catch(function () { klaar(''); });
	}
	var io = ('IntersectionObserver' in window) ? new IntersectionObserver(function (items) {
		items.forEach(function (it) {
			if (!it.isIntersecting) { return; }
			io.unobserve(it.target);
			var img = it.target;
			url(img.getAttribute('data-pk'), function (u) { if (u) { img.src = u; } });
		});
	}, { rootMargin: '900px 0px' }) : null;
	function kijk(img) {
		if (io) { io.observe(img); } else { url(img.getAttribute('data-pk'), function (u) { if (u) { img.src = u; } }); }
	}
	window.dwFotoBron = {
		url: url,
		lui: function (img, sleutel) { img.setAttribute('data-pk', sleutel); img.src = '""" + LEEG + r"""'; kijk(img); }
	};
	document.addEventListener('DOMContentLoaded', function () {
		Array.prototype.forEach.call(document.querySelectorAll('img[data-pk]'), kijk);
	});
})();
</script>
"""


VEL = {'k': (400, 8, 12, 62), 'g': (1200, 3, 3, 66)}  # celgrootte, kolommen, rijen, WebP-kwaliteit
ORIG = '/home/claude/archief/gallery/'


def bundel():
    """Maakt per album fotovellen (echte WebP-afbeeldingen met meerdere foto's in een raster)
    en geeft per map/bestand de sleutels (vel|x|y|b|h) en afmetingen terug."""
    from PIL import ImageOps
    index = {}
    for g, info in MAN.items():
        m = info['map'][0]
        uit = SITE + 'fotopakket/' + m + '/'
        os.makedirs(uit, exist_ok=True)
        fotos = info['fotos']
        beelden = {}
        for f in fotos:
            with Image.open(ORIG + m + '/' + f) as im:
                im.draft('RGB', (2400, 2400))  # snel inlezen van zeer grote JPEG's
                b = ImageOps.exif_transpose(im).convert('RGB')
                orig = im.size if not (im.getexif().get(274, 1) in (5, 6, 7, 8)) else im.size[::-1]
            b.thumbnail((1200, 1200), Image.LANCZOS)
            beelden[f] = (b, orig)
        for soort, (cel, kol, rij, q) in VEL.items():
            per = kol * rij
            for start in range(0, len(fotos), per):
                groep = fotos[start:start + per]
                naam = '%s-%03d.webp' % (soort, start // per)
                rijen = (len(groep) + kol - 1) // kol
                vel = Image.new('RGB', (cel * min(kol, len(groep)), cel * rijen), (20, 16, 16))
                for i, f in enumerate(groep):
                    im = beelden[f][0].copy()
                    im.thumbnail((cel, cel), Image.LANCZOS)
                    x, y = (i % kol) * cel, (i // kol) * cel
                    vel.paste(im, (x, y))
                    e = index.setdefault(m + '/' + f, {})
                    e[soort] = 'fotopakket/%s/%s|%d|%d|%d|%d' % (m, naam, x, y, im.width, im.height)
                    if soort == 'k':
                        e['w'], e['h'] = im.width, im.height
                vel.save(uit + naam, 'WEBP', quality=q, method=4)
        beelden.clear()
        print('  ', m, len(fotos), flush=True)
    return index


def herschrijf(index):
    """Past de albumpagina's van de preview aan zodat ze alle foto's uit de pakketten tonen."""
    gewijzigd = 0
    for pagina in glob.glob(SITE + 'fotoalbum/*/index.html'):
        s = open(pagina, encoding='utf-8').read()
        mj = re.search(r'(<script type="application/json" id="galerij-data">)(.*?)(</script>)', s, re.S)
        if not mj:
            continue
        diepte = pagina[len(SITE):].count('/')
        terug = '../' * diepte
        data = json.loads(mj.group(2))
        sleutels = []
        for e in data:
            rel = re.sub(r'^.*?wp-content/gallery/', '', e['o'])
            x = index.get(rel)
            if not x or 'k' not in x or 'g' not in x:
                sleutels.append(None)
                continue
            e['k'] = 'pk:' + terug + x['k']
            e['g'] = 'pk:' + terug + x['g']
            e['m'] = ''
            e['o'] = e['g']
            e['w'], e['h'] = x['w'], x['h']
            sleutels.append(e)
        s = s[:mj.start(2)] + json.dumps(data, ensure_ascii=False, separators=(',', ':')).replace('</', '<\\/') + s[mj.end(2):]

        def item(mi):
            i = int(mi.group(2))
            e = sleutels[i] if i < len(sleutels) else None
            if not e:
                return mi.group(0)
            r = round(e['w'] / max(1, e['h']), 4)
            img = re.sub(r'\s(?:src|srcset|sizes)="[^"]*"', '', mi.group(4))
            img = img.replace('<img', '<img src="%s" data-pk="%s"' % (LEEG, H.escape(e['k'])), 1)
            img = re.sub(r'width="\d+" height="\d+"', 'width="%d" height="%d"' % (e['w'], e['h']), img)
            return '<a class="galerij__item" href="#foto-%d" data-index="%d" style="--r:%s">%s%s' % (i + 1, i, r, mi.group(3), img)

        s = re.sub(r'<a class="galerij__item" href="([^"]*)" data-index="(\d+)" style="--r:[^"]*">(\s*)(<img[^>]*>)', item, s)
        if 'window.dwFotoBron' not in s:
            s = s.replace('</head>', SHIM + '</head>', 1)
        open(pagina, 'w', encoding='utf-8').write(s)
        gewijzigd += 1
    return gewijzigd


def ruim_op():
    """Verwijdert losse webversies uit de preview die nergens meer naar verwezen worden."""
    tekst = ''
    for p in glob.glob(SITE + '**/*.html', recursive=True) + glob.glob(SITE + '**/*.css', recursive=True):
        tekst += open(p, encoding='utf-8', errors='ignore').read()
    weg = 0
    for p in glob.glob(SITE + 'wp-content/uploads/dw-fotos/**/*.webp', recursive=True):
        rel = p[len(SITE):]
        if rel not in tekst:
            os.remove(p)
            weg += 1
    for d in sorted(glob.glob(SITE + 'wp-content/uploads/dw-fotos/**/', recursive=True), reverse=True):
        if os.path.isdir(d) and not os.listdir(d):
            os.rmdir(d)
    return weg


if __name__ == '__main__':
    idx = bundel()
    print('foto\'s in pakketten:', len(idx), 'compleet:', sum(1 for v in idx.values() if 'k' in v and 'g' in v))
    print('albumpagina\'s aangepast:', herschrijf(idx))
    print('losse bestanden opgeruimd:', ruim_op())
