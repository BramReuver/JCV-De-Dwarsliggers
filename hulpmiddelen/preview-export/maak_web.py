"""Maakt van elke gedownloade originele foto twee webversies voor de preview:
- k: overzichtsfoto, 480 px breed (WebP, kwaliteit 70)
- g: grote foto voor volledig scherm, maximaal 1600 px (WebP, kwaliteit 74; nooit vergroot)
Slaat foto's over die al klaar zijn. Draai opnieuw zolang de download nog loopt.
"""
import json, os, sys, time
from PIL import Image, ImageOps

MAN = json.load(open('/home/claude/archief/manifest.json'))
SRC = '/home/claude/archief/gallery/'
WEB = '/home/claude/archief/web/'
MATEN = {'k': (480, 70), 'm': (960, 72), 'g': (1600, 74)}


def maak(m, f):
    bron = SRC + m + '/' + f
    if not os.path.exists(bron):
        return 'mist'
    doelen = {s: WEB + s + '/' + m + '/' + os.path.splitext(f)[0] + '.webp' for s in MATEN}
    if all(os.path.exists(d) for d in doelen.values()):
        return 'klaar'
    try:
        im = Image.open(bron)
        im = ImageOps.exif_transpose(im).convert('RGB')
    except Exception as e:  # kapot bestand: overslaan en melden
        return 'fout ' + str(e)
    for s, (breed, q) in MATEN.items():
        d = doelen[s]
        if os.path.exists(d):
            continue
        os.makedirs(os.path.dirname(d), exist_ok=True)
        kopie = im.copy()
        if kopie.width > breed:
            kopie = kopie.resize((breed, round(kopie.height * breed / kopie.width)), Image.LANCZOS)
        kopie.save(d + '.tmp', 'WEBP', quality=q, method=4)
        os.replace(d + '.tmp', d)
    return 'nieuw'


if __name__ == '__main__':
    herhaal = '--herhaal' in sys.argv
    while True:
        tel = {}
        for g in sorted(MAN, key=int, reverse=True):
            m = MAN[g]['map'][0]
            for f in MAN[g]['fotos']:
                r = maak(m, f).split(' ')[0]
                tel[r] = tel.get(r, 0) + 1
        print(time.strftime('%H:%M:%S'), tel, flush=True)
        if not herhaal or tel.get('mist', 0) == 0:
            break
        time.sleep(60)
