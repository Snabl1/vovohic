function csrfToken() {
  const el = document.querySelector('meta[name="csrf-token"]');
  return el ? el.getAttribute('content') : '';
}

async function postForm(url, formData) {
  const res = await fetch(url, { method: 'POST', body: formData });
  const json = await res.json().catch(() => null);
  if (!res.ok) throw (json || { error: 'http_' + res.status });
  return json;
}

document.addEventListener('click', async (e) => {
  const reactBtn = e.target.closest('.react');
  if (reactBtn) {
    const wrap = reactBtn.closest('.reactions');
    if (!wrap) return;
    const postId = wrap.getAttribute('data-post-id');
    const type = reactBtn.getAttribute('data-type');
    const fd = new FormData();
    fd.set('_csrf', csrfToken());
    fd.set('post_id', postId);
    fd.set('type', type);
    try {
      const j = await postForm('/ajax/react', fd);
      wrap.querySelectorAll('.react').forEach(b => b.classList.remove('react--on'));
      const on = wrap.querySelector('.react[data-type="' + j.my + '"]');
      if (on) on.classList.add('react--on');
      Object.entries(j.counts || {}).forEach(([k, v]) => {
        const cnt = wrap.querySelector('.cnt[data-cnt="' + k + '"]');
        if (cnt) cnt.textContent = String(v);
      });
    } catch (_) {
      window.location.href = '/login';
    }
  }

  const replyBtn = e.target.closest('.reply');
  if (replyBtn) {
    const parentId = replyBtn.getAttribute('data-parent-id');
    const username = replyBtn.getAttribute('data-username');
    const par = document.getElementById('parent_id');
    const ta = document.getElementById('commentContent');
    if (par) par.value = parentId || '';
    if (ta) {
      if (username && !ta.value.includes('@' + username)) {
        ta.value = '@' + username + ' ' + ta.value;
      }
      ta.focus();
    }
  }

  const voteBtn = e.target.closest('.vote');
  if (voteBtn) {
    const commentId = voteBtn.getAttribute('data-comment-id');
    const vote = voteBtn.getAttribute('data-vote');
    const fd = new FormData();
    fd.set('_csrf', csrfToken());
    fd.set('comment_id', commentId);
    fd.set('vote', vote);
    try {
      await postForm('/ajax/comment-vote', fd);
      location.reload();
    } catch (_) {
      window.location.href = '/login';
    }
  }

  const loadMore = e.target.closest('#loadMore');
  if (loadMore) {
    const feed = document.getElementById('feed');
    if (!feed) return;
    const offset = parseInt(feed.getAttribute('data-offset') || '0', 10);
    const url = new URL('/ajax/load-more', window.location.origin);
    url.searchParams.set('offset', String(offset));
    url.searchParams.set('limit', '10');
    try {
      const res = await fetch(url.toString());
      const j = await res.json();
      if (!j.ok || !Array.isArray(j.posts) || j.posts.length === 0) {
        loadMore.disabled = true;
        loadMore.textContent = 'Больше нет';
        return;
      }
      j.posts.forEach(p => {
        const art = document.createElement('article');
        art.className = 'card';
        art.innerHTML = `
          <div class="card__meta">
            <a class="badge" href="/category?slug=${encodeURIComponent(p.category_slug)}">${escapeHtml(p.category_name)}</a>
            <span class="muted">от ${escapeHtml(p.username)} • ${escapeHtml(p.created_at)}</span>
          </div>
          <a class="card__title" href="/post?id=${p.id}">${escapeHtml(p.title)}</a>
          <div class="card__excerpt">${escapeHtml((p.content || '').replace(/<[^>]*>/g,'').slice(0,180))}...</div>
        `;
        feed.appendChild(art);
      });
      feed.setAttribute('data-offset', String(offset + j.posts.length));
    } catch (_) {}
  }
});

document.addEventListener('submit', async (e) => {
  const form = e.target;
  if (form && form.id === 'commentForm') {
    e.preventDefault();
    const fd = new FormData(form);
    try {
      const j = await postForm('/ajax/comment', fd);
      if (j.ok) location.reload();
    } catch (_) {}
  }
});

function escapeHtml(s) {
  return String(s)
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'",'&#039;');
}

