<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Stationery Shop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-dark bg-dark sticky-top shadow">
  <div class="container">
    <span class="navbar-brand fw-bold"><i class="bi bi-pencil-fill text-warning me-2"></i><span class="shop-title">Stationery</span></span>
    <button id="navBtn" class="btn btn-warning rounded-pill px-4 fw-semibold">Admin login</button>
  </div>
</nav>

<div id="alert" class="alert position-fixed bottom-0 end-0 m-3 z-3 shadow d-none" role="status"></div>

<main id="landing">
  <header class="bg-warning-subtle border-bottom border-warning border-5 py-5">
    <div class="container py-lg-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <h1 class="display-3 fw-bolder font-monospace shop-title"></h1>
          <p id="tagline" class="lead my-4"></p>
          <a href="#shelf" class="btn btn-dark btn-lg rounded-pill px-4 me-2 mb-2">Browse the shelf</a>
          <button class="btn btn-outline-dark btn-lg rounded-pill px-4 mb-2" data-login>Go to login</button>
        </div>
        <div class="col-lg-5 text-center display-1">
          <div class="row g-3">
            <div class="col-6"><div class="bg-primary-subtle rounded-4 shadow py-4">📚</div></div>
            <div class="col-6"><div class="bg-danger-subtle rounded-4 shadow py-4 mt-4">🖌️</div></div>
            <div class="col-6"><div class="bg-success-subtle rounded-4 shadow py-4">✂️</div></div>
            <div class="col-6"><div class="bg-info-subtle rounded-4 shadow py-4 mt-4">🖇️</div></div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section id="shelf" class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <h2 class="fw-bold mb-0">On our shelf</h2>
      <input id="search" class="form-control w-auto rounded-pill" placeholder="Search items or categories" aria-label="Search">
    </div>
    <div id="cards" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4"></div>
  </section>
  <footer class="bg-dark text-white-50 text-center py-4"><span class="shop-title"></span>. Visit us Monday to Saturday.</footer>
</main>

<main id="login" class="container py-5 d-none">
  <div class="row justify-content-center"><div class="col-md-6 col-lg-4">
    <form id="loginForm" class="card border-0 border-top border-warning border-5 shadow-lg rounded-4 p-4">
      <h2 class="fw-bold text-center mb-4">Admin login</h2>
      <input name="username" class="form-control form-control-lg mb-3" placeholder="Username" required>
      <input name="password" type="password" class="form-control form-control-lg mb-3" placeholder="Password" required>
      <button class="btn btn-dark btn-lg w-100">Log in</button>
      <a href="." class="text-center mt-3">Back to shop</a>
    </form>
  </div></div>
</main>

<main id="admin" class="container py-4 d-none">
  <h2 class="fw-bold mb-3">Dashboard</h2>
  <div id="stats" class="row row-cols-2 row-cols-lg-4 g-3 mb-4"></div>

  <div class="card border-0 shadow-sm mb-4"><div class="card-body row g-2">
    <div class="col-md-4"><label class="form-label" for="sTitle">Shop name</label><input id="sTitle" class="form-control"></div>
    <div class="col-md-8"><label class="form-label" for="sTag">Landing page tagline</label><input id="sTag" class="form-control"></div>
  </div></div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-dark text-white">Inventory. Edit any cell to save. Type in the last row to add an item.</div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-warning"><tr><th>Icon</th><th>Name</th><th>Category</th><th>Price (Rs)</th><th>Stock</th><th>Remove</th></tr></thead>
        <tbody id="rows"></tbody>
      </table>
    </div>
  </div>
</main>

<script>
const $ = s => document.querySelector(s);
let data = { products: [], settings: {}, admin: false };
const esc = v => String(v ?? '').replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);

function notify(msg, type = 'success') {
  const a = $('#alert');
  a.textContent = msg;
  a.className = `alert alert-${type} position-fixed bottom-0 end-0 m-3 z-3 shadow`;
  clearTimeout(a.timer);
  a.timer = setTimeout(() => a.classList.add('d-none'), 2500);
}

async function api(action, body) {
  const res = await fetch('api.php?action=' + action, body ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) } : {});
  const json = await res.json();
  if (!res.ok) { notify(json.error, 'danger'); throw new Error(json.error); }
  return json;
}

function show(view) {
  ['landing', 'login', 'admin'].forEach(id => $('#' + id).classList.toggle('d-none', id !== view));
  $('#navBtn').textContent = view === 'admin' ? 'Log out' : data.admin ? 'Dashboard' : 'Admin login';
  scrollTo(0, 0);
}

function renderShop() {
  document.querySelectorAll('.shop-title').forEach(e => e.textContent = data.settings.title);
  $('#tagline').textContent = data.settings.tagline;
  const q = $('#search').value.toLowerCase();
  const list = data.products.filter(p => (p.name + ' ' + p.category).toLowerCase().includes(q));
  $('#cards').innerHTML = list.map(p => `
    <div class="col"><div class="card h-100 border-0 shadow rounded-4 overflow-hidden text-center">
      <div class="bg-primary-subtle display-1 py-4">${esc(p.icon)}</div>
      <div class="card-body">
        <h3 class="h5 fw-bold">${esc(p.name)}</h3>
        <span class="badge text-bg-light border">${esc(p.category)}</span>
        <p class="fs-4 fw-bold my-2">Rs ${Number(p.price).toLocaleString()}</p>
        <span class="badge ${p.stock > 0 ? 'text-bg-success' : 'text-bg-danger'}">${p.stock > 0 ? 'In stock' : 'Sold out'}</span>
      </div>
    </div></div>`).join('') || '<p class="text-secondary">No items found.</p>';
}

function renderStats() {
  const p = data.products;
  const stats = [
    ['Products', p.length, 'primary'],
    ['Units in stock', p.reduce((t, x) => t + +x.stock, 0), 'success'],
    ['Stock value (Rs)', p.reduce((t, x) => t + x.price * x.stock, 0).toLocaleString(), 'warning'],
    ['Low stock (under 5)', p.filter(x => x.stock < 5).length, 'danger']
  ];
  $('#stats').innerHTML = stats.map(([label, value, color]) => `
    <div class="col"><div class="card h-100 border-0 text-bg-${color} shadow-sm p-3">
      <div class="fs-2 fw-bold">${value}</div><div>${label}</div></div></div>`).join('');
}

function addRow(p = {}) {
  const tr = document.createElement('tr');
  tr.dataset.id = p.id || '';
  tr.queue = Promise.resolve();
  const cell = (key, hint, type = 'text') => `<td><input class="form-control" name="${key}" type="${type}" min="0" value="${esc(p[key])}" placeholder="${hint}" aria-label="${key}"></td>`;
  tr.innerHTML = cell('icon', '✏️') + cell('name', p.id ? '' : 'New item name') + cell('category', 'Category') +
    cell('price', '0', 'number') + cell('stock', '0', 'number') +
    `<td><button class="btn btn-outline-danger ${p.id ? '' : 'invisible'}" aria-label="Delete"><i class="bi bi-trash"></i></button></td>`;

  // Saves are queued so one new row can never be inserted twice
  const save = () => tr.queue = tr.queue.then(async () => {
    const item = { id: tr.dataset.id };
    tr.querySelectorAll('input').forEach(i => item[i.name] = i.value.trim());
    if (!item.id && (!item.name || !item.price)) return;
    item.stock = item.stock || '0';
    const { id } = await api('save', item);
    const old = data.products.find(x => x.id == id);
    if (old) Object.assign(old, item, { id });
    else {
      data.products.push({ ...item, id, icon: item.icon || '✏️', category: item.category || 'General' });
      tr.dataset.id = id;
      tr.querySelector('button').classList.remove('invisible');
      addRow();
    }
    renderShop(); renderStats(); notify('Saved');
  }).catch(e => notify(e.message, 'danger'));

  tr.addEventListener('change', () => { if (tr.dataset.id) save(); });
  tr.addEventListener('focusout', e => { if (!tr.dataset.id && !tr.contains(e.relatedTarget)) save(); });
  tr.addEventListener('keydown', e => { if (e.key === 'Enter' && e.target.tagName === 'INPUT') tr.dataset.id ? e.target.blur() : save(); });
  tr.querySelector('button').onclick = async () => {
    if (!confirm('Delete this item?')) return;
    await tr.queue;
    await api('delete', { id: tr.dataset.id });
    data.products = data.products.filter(x => x.id != tr.dataset.id);
    tr.remove();
    renderShop(); renderStats(); notify('Deleted');
  };
  $('#rows').append(tr);
}

function openAdmin() {
  $('#rows').innerHTML = '';
  data.products.forEach(addRow);
  addRow();
  $('#sTitle').value = data.settings.title;
  $('#sTag').value = data.settings.tagline;
  renderStats();
  show('admin');
}

async function load() {
  data = await api('list');
  renderShop();
}

$('#search').oninput = renderShop;
document.querySelector('[data-login]').onclick = () => data.admin ? openAdmin() : show('login');
$('#navBtn').onclick = async () => {
  if (!$('#admin').classList.contains('d-none')) {
    await api('logout', {});
    await load();
    show('landing');
  } else data.admin ? openAdmin() : show('login');
};
$('.navbar-brand').onclick = () => show('landing');
$('#loginForm').onsubmit = async e => {
  e.preventDefault();
  await api('login', Object.fromEntries(new FormData(e.target)));
  e.target.reset();
  await load();
  openAdmin();
};
['#sTitle', '#sTag'].forEach(s => $(s).onchange = async () => {
  const settings = { title: $('#sTitle').value, tagline: $('#sTag').value };
  await api('settings', settings);
  data.settings = settings;
  renderShop(); notify('Saved');
});
load();
</script>
</body>
</html>
