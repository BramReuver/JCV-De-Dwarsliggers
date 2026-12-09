import urllib.request, re, os, shutil, posixpath, html, glob
ECHT=len(glob.glob('/home/claude/wpdev/wp/wp-content/gallery/*/*.jpg'))
TOTAAL=2484
B='http://localhost:8080'
OUT='/home/claude/export/site'
shutil.rmtree(OUT, ignore_errors=True); os.makedirs(OUT)
WP='/home/claude/wpdev/wp'
def get(u):
    try:
        with urllib.request.urlopen(B+u) as r: return r.read().decode('utf-8')
    except urllib.error.HTTPError as e: return e.read().decode('utf-8')
pages=['/','/agenda/','/fotoalbum/','/bestuur/','/dwarsbalk/','/sponsoren/','/vrienden-van-dwarsliggers/','/contact/','/over-ons/','/magazine/','/nieuws/','/privacyverklaring/']
home=get('/fotoalbum/')
pages+=sorted(set(re.findall(r'href="http://localhost:8080(/fotoalbum/[a-z0-9\-_]+/)"',home)))
ag=get('/agenda/')
pages+=sorted(set(re.findall(r'href="http://localhost:8080(/agenda/[a-z0-9\-_%]+/)"',ag)))
pages.append('/404/')
assets=set()
INJECT="""<style>.pv-balk{position:fixed;right:12px;top:calc(var(--kop-h,72px) + 12px);z-index:400;max-width:min(440px,calc(100% - 24px));padding:10px 14px;background:#fff;color:#1f1b1b;font:600 13px/1.45 "Open Sans",system-ui,sans-serif;box-shadow:0 8px 30px rgba(0,0,0,.3);border-left:6px solid #d93a3a}.pv-balk strong{color:#b8262c}.pv-balk button{margin-left:8px;border:0;background:#d93a3a;color:#fff;padding:3px 9px;font:inherit;cursor:pointer}</style>
<div class="pv-balk" role="note"><strong>Preview versie 2.5.</strong> """+(f"Alle {format(TOTAAL, ',').replace(',', '.')} foto's van de huidige website staan in deze preview, in alle 32 albums." if ECHT>=TOTAAL else f"{ECHT:,} van de {TOTAAL:,} foto's van de huidige website staan in deze preview.".replace(",","."))+""" Formulieren versturen hier niets. <button type="button" onclick="this.parentNode.remove()">Sluiten</button></div>
<script>document.addEventListener('submit',function(e){var f=e.target.closest('[data-dw-form]');if(!f)return;e.preventDefault();setTimeout(function(){var b=f.querySelector('button[type=submit]');if(b){b.disabled=false;b.querySelector('span').textContent='Preview: niet verstuurd';}},10);},true);</script>"""
def local(path):
    # path like /fotoalbum/x/ -> fotoalbum/x/index.html
    p=path.split('#')[0].split('?')[0]
    if p.endswith('/') or p=='' : p=p+'index.html'
    return p.lstrip('/')
for pg in pages:
    h=get(pg)
    target=local(pg) if pg!='/404/' else '404.html'
    depth=target.count('/')
    pre='../'*depth
    def rep(m):
        attr,url=m.group(1),html.unescape(m.group(2))
        u=url.replace('http://localhost:8080','')
        if not u.startswith('/'): return m.group(0)
        if u.startswith('/wp-admin') or u.startswith('/wp-login') or '/feed' in u or 'xmlrpc' in u or u.startswith('/wp-json') or 'comments/feed' in u: return attr+'="#"'
        base,hashp=(u.split('#',1)+[''])[:2]
        base=base.split('?')[0]
        if re.search(r'\.[a-z0-9]{2,5}$',base):
            assets.add(base); newu=pre+base.lstrip('/')
        else:
            if base not in pages and base!='/':
                # niet in de preview opgenomen (bijv. het magazine-bestand): verwijs naar de huidige website
                return attr+'="https://jcvdedwarsliggers.nl'+base+'" target="_blank" rel="noopener"'
            else: newu=pre+local(base)
        return attr+'="'+newu+('#'+hashp if hashp else '')+'"'
    h=re.sub(r"(href|src|content)='(http://localhost:8080[^']*)'",lambda m: rep(re.match(r'(\w+)="(.*)"', m.group(1)+'="'+m.group(2)+'"')),h)
    h=re.sub(r'(href|src|content)="(http://localhost:8080[^"]*)"',rep,h)
    # srcset
    def rs(m):
        parts=[]
        for part in m.group(1).split(','):
            bits=part.strip().split(' ')
            u=bits[0].replace('http://localhost:8080','')
            assets.add(u.split('?')[0]); bits[0]=pre+u.lstrip('/')
            parts.append(' '.join(bits))
        return 'srcset="'+', '.join(parts)+'"'
    h=re.sub(r'srcset="([^"]*)"',rs,h)
    # json gallery data and css urls
    def js(m):
        u=m.group(0).replace('\\/','/').replace('http://localhost:8080','')
        assets.add(u); return (pre+u.lstrip('/'))
    h=re.sub(r'http:\\/\\/localhost:8080\\/[^"]+?\.(?:webp|jpe?g|png)',js,h)
    h=h.replace('http://localhost:8080','')
    h=h.replace('</body>',INJECT+'</body>')
    os.makedirs(os.path.dirname(os.path.join(OUT,target)) or OUT, exist_ok=True)
    open(os.path.join(OUT,target),'w').write(h)
# css-referenced fonts
assets.add('/wp-content/themes/jcv-dwarsliggers-2027/assets/css/main.css')
for f in os.listdir(WP+'/wp-content/themes/jcv-dwarsliggers-2027/assets/fonts'):
    if f.endswith('.woff2'): assets.add('/wp-content/themes/jcv-dwarsliggers-2027/assets/fonts/'+f)
miss=[]
for a in sorted(assets):
    src=os.path.realpath(WP+a)
    if os.path.isfile(src):
        d=os.path.join(OUT,a.lstrip('/')); os.makedirs(os.path.dirname(d),exist_ok=True); shutil.copy(src,d)
    else:
        try:
            with urllib.request.urlopen(B+a) as r: data=r.read()
            if os.path.isfile(src):
                d=os.path.join(OUT,a.lstrip('/')); os.makedirs(os.path.dirname(d),exist_ok=True); shutil.copy(src,d)
            else: miss.append(a)
        except Exception: miss.append(a)
print('pages',len(pages),'assets',len(assets),'missing',miss[:20])
