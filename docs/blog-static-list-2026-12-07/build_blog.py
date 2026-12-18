import json, html, sys, datetime
S=sys.argv[1]
p=json.load(open(S+'/posts.json'))
src=open(S+'/orig_blog.html',encoding='utf-8').read()
e=lambda s: html.escape(s or '', quote=True)
def d(s):
    t=datetime.datetime.strptime(s[:10],'%Y-%m-%d'); return f"{t.day} {t.strftime('%B %Y')}"
cards=[]
for i,x in enumerate(p):
    f=' featured' if i==0 else ''
    u=f"/blog/{x['slug']}/"
    cards.append(f'''                <article class="blog-card{f}" onclick="location.href='{u}'">
                    <div class="blog-card-image">
                        <img src="{e(x['cover_image'])}" alt="{e(x['title'])}" loading="lazy" decoding="async">
                        <span class="blog-card-category">{e(x['category'] or 'Photography')}</span>
                    </div>
                    <div class="blog-card-body">
                        <div class="blog-card-meta"><span>{d(x['created_at'])}</span></div>
                        <h2 class="blog-card-title"><a href="{u}" style="color:inherit;text-decoration:none">{e(x['title'])}</a></h2>
                        <p class="blog-card-excerpt">{e(x['excerpt'])}</p>
                        <div class="blog-card-footer"><a class="blog-read-link" href="{u}">Read More</a></div>
                    </div>
                </article>''')
start=src.index('            <div class="blog-grid" id="blogGrid">\n')
end=src.index('            <div class="blog-load-more"')
new_grid=('            <div class="blog-grid" id="blogGrid">\n'
 '                <!-- Static list of published posts so search engines and visitors without\n'
 '                     JavaScript can see and follow every article. The script below replaces\n'
 f'                     it with the live list. Generated {datetime.date.today()} ({len(p)} posts). -->\n'
 + '\n'.join(cards) + '\n            </div>\n')
out=src[:start]+new_grid+src[end:]
old='''        if (allPosts.length === 0) {
            grid.innerHTML ='''
new='''        if (allPosts.length === 0) {
            // Keep the static article list if the page already has one.
            if (grid.querySelector('.blog-card')) return;
            grid.innerHTML ='''
assert out.count(old)==1; out=out.replace(old,new)
open(S+'/new_blog.html','w',encoding='utf-8').write(out)
print(len(p), out.count('<article class="blog-card'), 'Loading posts' in out)
