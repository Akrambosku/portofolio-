<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#000000">
  <title>Form Pesanan Souvenir — API Wilayah Indonesia</title>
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
    <div class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4">
      <a href="{{ route('portfolio') }}" class="font-mono text-xs uppercase tracking-widest text-cyan-300 hover:text-cyan-200">
        ← Kembali ke Beranda
      </a>
      <a href="{{ route('api.explorer') }}" class="font-mono text-xs uppercase tracking-widest text-emerald-300 hover:text-emerald-200">
        API Explorer →
      </a>
      <span class="font-mono text-xs text-slate-500">Praktikum Pertemuan 12 · API</span>
    </div>
  </header>

  <main class="mx-auto max-w-3xl px-5 py-12">
    <div class="rounded-2xl border border-white/10 bg-slate-900/90 p-6 sm:p-8">
      <p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">Unit 1 / API Wilayah Indonesia</p>
      <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">Form Pesanan Souvenir</h1>
      <p class="mt-2 text-sm text-slate-400">
        Pilihan provinsi dan kota/kabupaten diambil secara dinamis melalui endpoint Laravel dan API Wilayah Indonesia.
      </p>

      @if (empty($provinsi))
        <div class="mt-5 rounded-xl border border-amber-400/30 bg-amber-950/40 px-4 py-3 text-sm text-amber-200" role="alert">
          Data provinsi sementara tidak tersedia (API eksternal tidak terjangkau). Aplikasi tetap berjalan dengan nilai cadangan.
        </div>
      @endif

      <form id="order-form" class="mt-6 space-y-5">
        <div>
          <label for="nama" class="mb-2 block text-sm font-medium text-slate-300">Nama penerima</label>
          <input
            id="nama"
            name="nama"
            type="text"
            required
            placeholder="Masukkan nama penerima"
            class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-300 focus:ring-2 focus:ring-cyan-400/30"
          >
        </div>

        <div>
          <label for="provinsi" class="mb-2 block text-sm font-medium text-slate-300">Provinsi</label>
          <select
            id="provinsi"
            name="provinsi"
            class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300 focus:ring-2 focus:ring-cyan-400/30"
          >
            <option value="">Pilih provinsi</option>
            @foreach ($provinsi as $p)
              <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="kota" class="mb-2 block text-sm font-medium text-slate-300">Kota / Kabupaten</label>
          <select
            id="kota"
            name="kota"
            class="w-full rounded-lg border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300 focus:ring-2 focus:ring-cyan-400/30"
          >
            <option value="">Pilih kota</option>
          </select>
        </div>

        <button
          type="submit"
          class="inline-flex items-center justify-center rounded-lg bg-cyan-300 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-200"
        >
          Simpan Ringkasan Pesanan
        </button>
      </form>

      <div id="order-summary" class="mt-6 hidden rounded-xl border border-emerald-400/30 bg-emerald-950/30 p-4 text-sm text-emerald-100" role="status"></div>
    </div>
  </main>

  <script>
    const provinsiSelect = document.getElementById('provinsi');
    const kotaSelect = document.getElementById('kota');
    const orderForm = document.getElementById('order-form');
    const orderSummary = document.getElementById('order-summary');

    provinsiSelect.addEventListener('change', async function () {
      if (!this.value) {
        kotaSelect.innerHTML = '<option value="">Pilih kota</option>';
        return;
      }

      kotaSelect.innerHTML = '<option value="">Memuat...</option>';

      try {
        const res = await fetch('/pesan/kota/' + encodeURIComponent(this.value));
        const data = res.ok ? await res.json() : [];

        kotaSelect.innerHTML = '<option value="">Pilih kota</option>';
        data.forEach((k) => {
          const option = document.createElement('option');
          option.value = k.id;
          option.textContent = k.name;
          kotaSelect.appendChild(option);
        });
      } catch (err) {
        kotaSelect.innerHTML = '<option value="">Gagal memuat kota</option>';
      }
    });

    orderForm.addEventListener('submit', function (event) {
      event.preventDefault();
      const nama = document.getElementById('nama').value.trim();
      const provText = provinsiSelect.options[provinsiSelect.selectedIndex]?.text || '-';
      const kotaText = kotaSelect.options[kotaSelect.selectedIndex]?.text || '-';

      orderSummary.textContent = `Pesanan atas nama ${nama || '-'} — ${kotaText}, ${provText}.`;
      orderSummary.classList.remove('hidden');
    });
  </script>
</body>
</html>
