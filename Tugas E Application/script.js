(() => {
  'use strict';

  const API_BASE = 'https://jsonplaceholder.typicode.com';
  const PAGE_SIZE = 10;

  const state = {
    posts: [],
    page: 1,
    editingId: null,
    hasMore: true,
  };

  const els = {
    form: document.getElementById('post-form'),
    title: document.getElementById('title'),
    body: document.getElementById('body'),
    userId: document.getElementById('userId'),
    submitBtn: document.getElementById('submit-btn'),
    cancelBtn: document.getElementById('cancel-btn'),
    status: document.getElementById('status-msg'),
    list: document.getElementById('post-list'),
    emptyMsg: document.getElementById('empty-msg'),
    search: document.getElementById('search'),
    loadMoreBtn: document.getElementById('load-more-btn'),
  };

  function setStatus(text, tone) {
    els.status.textContent = text;
    if (tone) {
      els.status.setAttribute('data-tone', tone);
    } else {
      els.status.removeAttribute('data-tone');
    }
  }

  function truncate(text, max) {
    if (text.length <= max) return text;
    return text.slice(0, max).trim() + '…';
  }

  async function apiRequest(path, options) {
    const res = await fetch(`${API_BASE}${path}`, options);
    if (!res.ok) {
      throw new Error(`Permintaan gagal (${res.status})`);
    }
    return res.json();
  }

  async function loadPosts(page) {
    els.list.setAttribute('aria-busy', 'true');
    try {
      const data = await apiRequest(`/posts?_page=${page}&_limit=${PAGE_SIZE}`, { method: 'GET' });
      state.posts = page === 1 ? data : state.posts.concat(data);
      state.hasMore = data.length === PAGE_SIZE;
      state.page = page;
      render();
      setStatus(page === 1 ? `Berhasil memuat ${data.length} entri.` : `Menambahkan ${data.length} entri.`, 'success');
    } catch (err) {
      setStatus(`Gagal memuat entri: ${err.message}`, 'error');
    } finally {
      els.list.removeAttribute('aria-busy');
    }
  }

  function render() {
    const query = els.search.value.trim().toLowerCase();
    const visible = query
      ? state.posts.filter((p) => p.title.toLowerCase().includes(query))
      : state.posts;

    els.list.textContent = '';
    els.emptyMsg.hidden = visible.length !== 0;

    for (const post of visible) {
      els.list.appendChild(buildCard(post));
    }

    els.loadMoreBtn.hidden = query !== '' || !state.hasMore;
  }

  function buildCard(post) {
    const li = document.createElement('li');
    li.className = 'post-card';
    li.dataset.id = String(post.id);
    if (state.editingId === post.id) li.classList.add('is-editing');

    const index = document.createElement('span');
    index.className = 'post-index';
    index.textContent = `#${post.id}`;

    const bodyWrap = document.createElement('div');
    bodyWrap.className = 'post-body';

    const h3 = document.createElement('h3');
    h3.textContent = post.title;

    const p = document.createElement('p');
    p.textContent = truncate(post.body || '', 140);

    const meta = document.createElement('p');
    meta.className = 'post-meta';
    meta.textContent = `Penulis #${post.userId}`;

    bodyWrap.append(h3, p, meta);

    const actions = document.createElement('div');
    actions.className = 'post-actions';

    const editBtn = document.createElement('button');
    editBtn.type = 'button';
    editBtn.className = 'icon-btn edit-btn';
    editBtn.setAttribute('aria-label', `Sunting entri ${post.id}`);
    editBtn.textContent = '✎';
    editBtn.addEventListener('click', () => startEdit(post.id));

    const deleteBtn = document.createElement('button');
    deleteBtn.type = 'button';
    deleteBtn.className = 'icon-btn delete-btn';
    deleteBtn.setAttribute('aria-label', `Hapus entri ${post.id}`);
    deleteBtn.textContent = '✕';
    deleteBtn.addEventListener('click', () => deletePost(post.id));

    actions.append(editBtn, deleteBtn);
    li.append(index, bodyWrap, actions);
    return li;
  }

  // ---------- CREATE / UPDATE ----------
  function startEdit(id) {
    const post = state.posts.find((p) => p.id === id);
    if (!post) return;
    state.editingId = id;
    els.title.value = post.title;
    els.body.value = post.body;
    els.userId.value = post.userId;
    els.submitBtn.textContent = 'Perbarui Entri';
    els.cancelBtn.hidden = false;
    render();
    els.title.focus();
    setStatus(`Menyunting entri #${id}.`);
  }

  function stopEdit() {
    state.editingId = null;
    els.form.reset();
    els.userId.value = 1;
    els.submitBtn.textContent = 'Simpan Entri';
    els.cancelBtn.hidden = true;
  }

  async function handleSubmit(evt) {
    evt.preventDefault();
    if (!els.form.reportValidity()) return;

    const payload = {
      title: els.title.value.trim(),
      body: els.body.value.trim(),
      userId: Number(els.userId.value),
    };

    els.submitBtn.disabled = true;
    try {
      if (state.editingId !== null) {
        await apiRequest(`/posts/${state.editingId}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: state.editingId, ...payload }),
        });
        const idx = state.posts.findIndex((p) => p.id === state.editingId);
        if (idx !== -1) state.posts[idx] = { ...state.posts[idx], ...payload };
        setStatus(`Entri #${state.editingId} diperbarui`, 'success');
        stopEdit();
      } else {
        const created = await apiRequest('/posts', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const nextId = state.posts.length ? Math.max(...state.posts.map((p) => p.id)) + 1 : (created.id || 1);
        const newPost = { id: nextId, ...payload };
        state.posts.unshift(newPost);
        setStatus(`Entri #${nextId} berhasil dibuat`, 'success');
        stopEdit();
      }
      render();
    } catch (err) {
      setStatus(`Gagal menyimpan entri: ${err.message}`, 'error');
    } finally {
      els.submitBtn.disabled = false;
    }
  }

  // ---------- DELETE ----------
  async function deletePost(id) {
    const post = state.posts.find((p) => p.id === id);
    if (!post) return;
    const confirmed = window.confirm(`Hapus entri #${id} "${post.title}"?`);
    if (!confirmed) return;

    try {
      await apiRequest(`/posts/${id}`, { method: 'DELETE' });
      state.posts = state.posts.filter((p) => p.id !== id);
      if (state.editingId === id) stopEdit();
      render();
      setStatus(`Entri #${id} dihapus`, 'success');
    } catch (err) {
      setStatus(`Gagal menghapus entri: ${err.message}`, 'error');
    }
  }

  els.form.addEventListener('submit', handleSubmit);
  els.cancelBtn.addEventListener('click', stopEdit);
  els.search.addEventListener('input', render);
  els.loadMoreBtn.addEventListener('click', () => loadPosts(state.page + 1));

  loadPosts(1);
})();
