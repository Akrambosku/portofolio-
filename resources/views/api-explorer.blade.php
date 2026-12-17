<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#000000">
  <title>API Explorer — Products REST API</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
          colors: { ink: '#020617', cyan: '#22d3ee', mint: '#34d399' }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-black font-sans text-slate-200 antialiased">
  <header class="border-b border-white/10 bg-slate-950/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-4">
      <div class="flex items-center gap-5">
        <a href="{{ route('portfolio') }}" class="font-mono text-xs uppercase tracking-widest text-cyan-300 hover:text-cyan-200">
          ← Beranda
        </a>
        <a href="{{ route('pesan.create') }}" class="font-mono text-xs uppercase tracking-widest text-slate-400 hover:text-cyan-200">
          Form Pesanan
        </a>
      </div>
      <span class="font-mono text-xs text-slate-500">Praktikum Pertemuan 12 · REST API Explorer</span>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-5 py-10">
    <div class="rounded-2xl border border-white/10 bg-slate-900/90 p-6 sm:p-8">
      <p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">Unit 2 &amp; 3 / Products REST API</p>
      <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">API Explorer — <span class="font-mono text-cyan-300">/api/products</span></h1>
      <p class="mt-2 text-sm text-slate-400">
        Antarmuka pengujian endpoint REST API Produk (CRUD + pencarian <code class="font-mono text-cyan-200">?search=</code>) beserta status code HTTP dan respons JSON.
      </p>

      <div class="mt-6 flex flex-wrap gap-2" aria-label="Preset Skenario Uji">
        <button type="button" class="preset-btn rounded-lg border border-emerald-400/30 bg-emerald-950/40 px-3 py-1.5 font-mono text-xs text-emerald-200 hover:bg-emerald-900/50" data-method="GET" data-url="/api/products" data-body="">
          1. GET /api/products (200)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-emerald-400/30 bg-emerald-950/40 px-3 py-1.5 font-mono text-xs text-emerald-200 hover:bg-emerald-900/50" data-method="GET" data-url="/api/products/1" data-body="">
          2. GET /api/products/1 (200)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-amber-400/30 bg-amber-950/40 px-3 py-1.5 font-mono text-xs text-amber-200 hover:bg-amber-900/50" data-method="GET" data-url="/api/products/9999" data-body="">
          3. GET /api/products/9999 (404)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-cyan-400/30 bg-cyan-950/40 px-3 py-1.5 font-mono text-xs text-cyan-200 hover:bg-cyan-900/50" data-method="POST" data-url="/api/products" data-body='{"name":"Tumbler Paramadina","price":95000,"stock":25,"description":"Tumbler 500 ml"}'>
          4. POST Body A (201)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-rose-400/30 bg-rose-950/40 px-3 py-1.5 font-mono text-xs text-rose-200 hover:bg-rose-900/50" data-method="POST" data-url="/api/products" data-body='{"name":"","price":"abc"}'>
          5. POST Body B (422)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-cyan-400/30 bg-cyan-950/40 px-3 py-1.5 font-mono text-xs text-cyan-200 hover:bg-cyan-900/50" data-method="PUT" data-url="/api/products/1" data-body='{"price":90000}'>
          6. PUT /api/products/1 (200)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-rose-400/30 bg-rose-950/40 px-3 py-1.5 font-mono text-xs text-rose-200 hover:bg-rose-900/50" data-method="DELETE" data-url="/api/products/1" data-body="">
          7. DELETE /api/products/1 (204)
        </button>
        <button type="button" class="preset-btn rounded-lg border border-emerald-400/30 bg-emerald-950/40 px-3 py-1.5 font-mono text-xs text-emerald-200 hover:bg-emerald-900/50" data-method="GET" data-url="/api/products?search=kaos" data-body="">
          8. GET ?search=kaos (200)
        </button>
      </div>

      <form id="api-form" class="mt-6 space-y-4">
        <div class="grid gap-3 sm:grid-cols-[140px_1fr_auto]">
          <select id="api-method" class="rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 font-mono text-sm font-semibold text-cyan-300 outline-none focus:border-cyan-300">
            <option value="GET">GET</option>
            <option value="POST">POST</option>
            <option value="PUT">PUT</option>
            <option value="DELETE">DELETE</option>
          </select>
          <input id="api-url" type="text" value="/api/products" class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-2.5 font-mono text-sm text-white outline-none focus:border-cyan-300" placeholder="/api/products">
          <button id="api-send" type="submit" class="rounded-lg bg-cyan-300 px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-200">
            Send Request
          </button>
        </div>

        <div>
          <label for="api-body" class="mb-1.5 block font-mono text-xs text-slate-400">Request Body (JSON)</label>
          <textarea id="api-body" rows="4" class="w-full rounded-lg border border-white/10 bg-slate-950 p-3 font-mono text-xs text-slate-200 outline-none focus:border-cyan-300" placeholder='{"name":"Tumbler Paramadina","price":95000,"stock":25}'></textarea>
        </div>
      </form>

      <div class="mt-6 rounded-xl border border-white/10 bg-slate-950 p-4">
        <div class="mb-3 flex items-center justify-between border-b border-white/10 pb-2.5">
          <span class="font-mono text-xs uppercase tracking-wider text-slate-400">Response</span>
          <span id="api-status" class="rounded-full border border-white/10 bg-slate-900 px-3 py-0.5 font-mono text-xs text-slate-300">
            Ready
          </span>
        </div>
        <pre id="api-response" class="max-h-96 overflow-auto font-mono text-xs leading-6 text-emerald-200">// Klik "Send Request" atau pilih salah satu preset di atas.</pre>
      </div>
    </div>
  </main>

  <script src="{{ asset('assets/js/api-explorer.js') }}"></script>
</body>
</html>
