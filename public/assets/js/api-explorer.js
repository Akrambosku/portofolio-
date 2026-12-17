const methodSelect = document.getElementById('api-method');
const urlInput = document.getElementById('api-url');
const bodyInput = document.getElementById('api-body');
const statusBadge = document.getElementById('api-status');
const responsePre = document.getElementById('api-response');
const apiForm = document.getElementById('api-form');

async function sendApiRequest() {
  const method = methodSelect.value;
  const url = urlInput.value.trim() || '/api/products';
  const rawBody = bodyInput.value.trim();

  statusBadge.textContent = 'Loading...';
  statusBadge.className = 'rounded-full border border-cyan-400/30 bg-cyan-950/50 px-3 py-0.5 font-mono text-xs text-cyan-200';

  const options = {
    method,
    headers: {
      Accept: 'application/json',
    },
  };

  if ((method === 'POST' || method === 'PUT') && rawBody !== '') {
    options.headers['Content-Type'] = 'application/json';
    options.body = rawBody;
  }

  try {
    const start = performance.now();
    const res = await fetch(url, options);
    const elapsed = Math.round(performance.now() - start);
    const text = await res.text();

    let formatted = text;
    if (text) {
      try {
        formatted = JSON.stringify(JSON.parse(text), null, 2);
      } catch {
        formatted = text;
      }
    } else {
      formatted = '(No Content)';
    }

    const ok = res.status >= 200 && res.status < 300;
    statusBadge.textContent = `${res.status} ${res.statusText} · ${elapsed} ms`;
    statusBadge.className = ok
      ? 'rounded-full border border-emerald-400/40 bg-emerald-950/60 px-3 py-0.5 font-mono text-xs font-semibold text-emerald-200'
      : 'rounded-full border border-rose-400/40 bg-rose-950/60 px-3 py-0.5 font-mono text-xs font-semibold text-rose-200';

    responsePre.textContent = formatted;
  } catch (error) {
    statusBadge.textContent = 'Network Error';
    statusBadge.className = 'rounded-full border border-rose-400/40 bg-rose-950/60 px-3 py-0.5 font-mono text-xs font-semibold text-rose-200';
    responsePre.textContent = String(error);
  }
}

document.querySelectorAll('.preset-btn').forEach((btn) => {
  btn.addEventListener('click', () => {
    methodSelect.value = btn.dataset.method || 'GET';
    urlInput.value = btn.dataset.url || '/api/products';
    bodyInput.value = btn.dataset.body || '';
    sendApiRequest();
  });
});

apiForm.addEventListener('submit', (event) => {
  event.preventDefault();
  sendApiRequest();
});
