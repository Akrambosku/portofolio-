<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#000000">
  <meta name="description" content="The portfolio of liludean, an Informatics Engineering student and aspiring software engineer.">
  <title>liludean — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: { extend: {
        fontFamily: { sans: ['Inter', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
        colors: { ink: '#020617', panel: '#0f172a', cyan: '#22d3ee', mint: '#34d399' },
        boxShadow: { glow: '0 0 45px rgba(34,211,238,.12)' }
      } }
    }
  </script>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>

</head>
<body class="font-sans text-slate-200 antialiased">
  <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
    <div class="absolute inset-0 grid-glow"></div>
    <div class="absolute -top-48 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-cyan-500/10 blur-3xl"></div>
  </div>

  <!-- Navigation -->
  <header class="sticky top-0 z-50 border-b border-white/[.06] bg-slate-950/80 backdrop-blur-xl">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Main navigation">
      <div class="hidden items-center gap-7 md:flex">
        <a class="text-sm text-slate-400 transition hover:text-cyan-200" href="#about">About</a>
        <a class="text-sm text-slate-400 transition hover:text-cyan-200" href="#skills">Skills</a>
        <a class="text-sm text-slate-400 transition hover:text-cyan-200" href="#projects">Projects</a>
        <a class="text-sm text-slate-400 transition hover:text-cyan-200" href="#experience">Experience</a>
        <a class="text-sm text-slate-400 transition hover:text-cyan-200" href="#contact">Contact</a>
        <a class="text-sm text-slate-400 transition hover:text-cyan-200" href="#github">GitHub</a>
        <a class="text-sm text-cyan-300 transition hover:text-cyan-200" href="{{ route('pesan.create') }}">Form Pesanan</a>
        <a class="text-sm text-emerald-300 transition hover:text-emerald-200" href="{{ route('api.explorer') }}">API Explorer</a>
      </div>
      <button id="download-cv" class="hidden items-center gap-2 rounded-lg border border-cyan-300/30 px-4 py-2 text-sm font-medium text-cyan-100 transition hover:border-cyan-200 hover:bg-cyan-300/10 sm:inline-flex" type="button">
        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Download CV
      </button>
      <button id="menu-toggle" class="inline-flex items-center justify-center rounded-lg border border-white/10 p-2 text-slate-300 md:hidden" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-menu">
        <i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
      </button>
    </nav>
    <div id="mobile-menu" class="hidden border-t border-white/[.06] px-5 py-3 md:hidden">
      <div class="mx-auto flex max-w-6xl flex-col gap-1">
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-white/5" href="#about">About</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-white/5" href="#skills">Skills</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-white/5" href="#projects">Projects</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-white/5" href="#experience">Experience</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-white/5" href="#contact">Contact</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-white/5" href="#github">GitHub</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-cyan-300 hover:bg-white/5" href="{{ route('pesan.create') }}">Form Pesanan</a>
        <a class="mobile-link rounded-md px-3 py-2 text-sm text-emerald-300 hover:bg-white/5" href="{{ route('api.explorer') }}">API Explorer</a>
        <button id="download-cv-mobile" class="mt-2 inline-flex items-center justify-center gap-2 rounded-lg border border-cyan-300/30 px-4 py-2 text-sm font-medium text-cyan-100 sm:hidden" type="button"><i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i> Download CV</button>
      </div>
    </div>
  </header>

  @if ($suhu !== null)
    <div id="weather-banner" class="border-b border-cyan-300/20 bg-cyan-950/40 px-5 py-2.5 text-center text-sm text-cyan-100" role="status">
      <span class="font-mono text-xs uppercase tracking-wider text-cyan-300">Open-Meteo</span>
      <span class="mx-2 text-slate-600">|</span>
      Cuaca Jakarta saat ini: <span class="font-semibold text-white">{{ $suhu }} °C</span>
    </div>
  @endif

  <main>
    <!-- Hero: introduction and primary links -->
    <section id="home" class="relative mx-auto grid min-h-[calc(100svh-4.5rem)] max-w-6xl items-center gap-12 px-5 py-20 sm:px-8 lg:grid-cols-[1.25fr_.75fr] lg:py-24">
      <div>
        <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/[.06] px-3 py-1.5 font-mono text-xs text-emerald-200">
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 shadow-[0_0_10px_#34d399]"></span> Open to opportunities
        </p>
        <p class="mb-4 font-mono text-sm text-cyan-300">&lt;hello, world /&gt;</p>
        <div class="mb-4 flex items-center gap-5 sm:gap-6">
          <img src="{{ asset('assets/images/profile.jpeg') }}" alt="Portrait of liludean" width="820" height="820" class="h-24 w-24 shrink-0 rounded-full border border-white/10 object-cover shadow-glow sm:h-32 sm:w-32">
          <h1 class="max-w-3xl text-3xl font-bold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-6xl">
            <span class="gradient-text">liludean</span>
          </h1>
        </div>
        <p class="mt-6 text-lg font-medium text-slate-300 sm:text-xl">Software Engineer <span class="text-slate-600">|</span> Full-Stack Developer <span class="text-slate-600">|</span> UI/UX Enthusiast</p>
        <p class="mt-5 max-w-2xl leading-7 text-slate-400">An Informatics Engineering student who enjoys turning ideas into useful, thoughtful digital experiences. I’m building my craft across software development, product design, and emerging technology—one project at a time.</p>
        <div class="mt-8 flex flex-wrap gap-3">
          <a href="#projects" class="inline-flex items-center gap-2 rounded-lg bg-cyan-300 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-200">Explore my work <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i></a>
          <a href="#contact" class="inline-flex items-center gap-2 rounded-lg border border-white/10 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-white/25 hover:bg-white/[.04]">Get in touch <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i></a>
        </div>
        <div class="mt-8 flex items-center gap-5" aria-label="Social links">
          <a href="https://github.com/Akrambosku" target="_blank" rel="noreferrer" class="text-slate-500 transition hover:text-cyan-200" aria-label="GitHub"><i data-lucide="github" class="h-5 w-5" aria-hidden="true"></i></a>
          <a href="https://www.linkedin.com/in/your-username" target="_blank" rel="noreferrer" class="text-slate-500 transition hover:text-cyan-200" aria-label="LinkedIn"><i data-lucide="linkedin" class="h-5 w-5" aria-hidden="true"></i></a>
          <a href="mailto:m.fitrahnuddin.akram@gmai.com" class="text-slate-500 transition hover:text-cyan-200" aria-label="Email"><i data-lucide="mail" class="h-5 w-5" aria-hidden="true"></i></a>
          <span class="h-4 border-l border-white/10" aria-hidden="true"></span>
          <span class="font-mono text-xs text-slate-500">Based in Indonesia</span>
        </div>
      </div>
      <div class="relative mx-auto w-full max-w-sm">
        <div class="absolute -inset-4 rounded-3xl bg-gradient-to-br from-cyan-400/15 to-emerald-400/10 blur-2xl"></div>
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-slate-900/90 p-5 shadow-glow">
          <div class="mb-5 flex items-center gap-2 border-b border-white/[.07] pb-4">
            <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span><span class="h-2.5 w-2.5 rounded-full bg-amber-300/80"></span><span class="h-2.5 w-2.5 rounded-full bg-emerald-300/80"></span>
            <span class="ml-auto font-mono text-[11px] text-slate-500">profile.ts</span>
          </div>
          <pre class="overflow-x-auto font-mono text-xs leading-7 sm:text-sm"><code><span class="text-fuchsia-300">const</span> <span class="text-cyan-200">developer</span> = {
  <span class="text-slate-400">name</span>: <span class="text-emerald-300">'liludean'</span>,
  <span class="text-slate-400">focus</span>: [
    <span class="text-emerald-300">'Full-stack development'</span>,
    <span class="text-emerald-300">'Human-centered design'</span>
  ],
  <span class="text-slate-400">mindset</span>: <span class="text-emerald-300">'always learning'</span>,
  <span class="text-slate-400">available</span>: <span class="text-orange-300">true</span>
};</code></pre>
          <div class="mt-5 flex items-center justify-between rounded-xl border border-white/[.06] bg-slate-950/70 px-4 py-3">
            <span class="font-mono text-xs text-slate-400">Building something meaningful</span><i data-lucide="terminal" class="h-4 w-4 text-cyan-300" aria-hidden="true"></i>
          </div>
        </div>
      </div>
      <a href="#about" class="absolute bottom-7 left-1/2 hidden -translate-x-1/2 items-center gap-2 font-mono text-[10px] uppercase tracking-[.2em] text-slate-600 transition hover:text-cyan-300 lg:flex">Scroll to explore <i data-lucide="arrow-down" class="h-3.5 w-3.5" aria-hidden="true"></i></a>
    </section>

    <!-- About and education -->
    <section id="about" class="border-t border-white/[.05] bg-slate-900/30">
      <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
        <div class="mb-12"><p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">01 / A little about me</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Curious by nature.<br class="sm:hidden"> Builder by choice.</h2></div>
        <div class="grid gap-10 lg:grid-cols-[1.1fr_.9fr]">
          <div class="space-y-5 leading-7 text-slate-400">
            <p>I’m liludean, an Informatics Engineering student interested in how technology can make everyday work simpler and more accessible. I like exploring the full journey—from understanding a problem and sketching an interface to building and refining the product.</p>
            <p>Right now, I’m growing my foundations in web engineering, data-driven applications, and collaborative product development. I value clear communication, maintainable code, and learning through practical projects.</p>
            <div class="flex flex-wrap gap-2 pt-2"><span class="rounded-full border border-white/10 px-3 py-1.5 font-mono text-xs text-slate-400">Problem solving</span><span class="rounded-full border border-white/10 px-3 py-1.5 font-mono text-xs text-slate-400">Product thinking</span><span class="rounded-full border border-white/10 px-3 py-1.5 font-mono text-xs text-slate-400">Continuous learning</span></div>
          </div>
          <div class="rounded-2xl border border-white/[.07] bg-slate-900 p-6 sm:p-7">
            <div class="flex items-start gap-4"><div class="rounded-xl border border-cyan-300/15 bg-cyan-300/[.08] p-3 text-cyan-200"><i data-lucide="graduation-cap" class="h-5 w-5" aria-hidden="true"></i></div><div><p class="font-mono text-xs uppercase tracking-wider text-slate-500">Education</p><h3 class="mt-2 text-lg font-semibold text-white">Academic journey</h3></div></div>
            <ol class="mt-5 space-y-4 border-l border-white/10 pl-4">
              <li><p class="font-mono text-[11px] text-cyan-300">2025 — Present</p><p class="mt-1 text-sm font-semibold text-slate-200">Paramadina University</p><p class="text-xs text-slate-400">B.Sc. in Informatics Engineering</p></li>
              <li><p class="font-mono text-[11px] text-cyan-300">2022 — 2025</p><p class="mt-1 text-sm font-semibold text-slate-200">SMA Prestasi Prima</p><p class="text-xs text-slate-400">High School</p></li>
              <li><p class="font-mono text-[11px] text-cyan-300">2019 — 2022</p><p class="mt-1 text-sm font-semibold text-slate-200">SMP 171 Jakarta</p><p class="text-xs text-slate-400">Middle School</p></li>
            </ol>
            <div class="my-5 border-t border-white/[.07]"></div>
            <div><p class="font-mono text-xs text-slate-500">Study focus</p><p class="mt-1 font-semibold text-slate-200">Paramadina University</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Skill groups -->
    <section id="skills" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
      <div class="mb-12"><p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">02 / Toolbox</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Tools I’m learning and using</h2><p class="mt-3 max-w-2xl text-slate-400">A growing toolkit for designing, building, and shipping digital products.</p></div>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <article class="rounded-2xl border border-white/[.07] bg-slate-900/70 p-5"><div class="mb-4 flex items-center gap-3"><i data-lucide="code-2" class="h-5 w-5 text-cyan-300" aria-hidden="true"></i><h3 class="font-semibold text-white">Languages</h3></div><div class="flex flex-wrap gap-2"><span class="skill-pill">JavaScript</span><span class="skill-pill">TypeScript</span><span class="skill-pill">Python</span><span class="skill-pill">Java</span></div></article>
        <article class="rounded-2xl border border-white/[.07] bg-slate-900/70 p-5"><div class="mb-4 flex items-center gap-3"><i data-lucide="panels-top-left" class="h-5 w-5 text-cyan-300" aria-hidden="true"></i><h3 class="font-semibold text-white">Frontend</h3></div><div class="flex flex-wrap gap-2"><span class="skill-pill">HTML &amp; CSS</span><span class="skill-pill">React</span><span class="skill-pill">Tailwind CSS</span><span class="skill-pill">Figma</span></div></article>
        <article class="rounded-2xl border border-white/[.07] bg-slate-900/70 p-5"><div class="mb-4 flex items-center gap-3"><i data-lucide="server" class="h-5 w-5 text-emerald-300" aria-hidden="true"></i><h3 class="font-semibold text-white">Backend</h3></div><div class="flex flex-wrap gap-2"><span class="skill-pill">Node.js</span><span class="skill-pill">Express</span><span class="skill-pill">REST APIs</span><span class="skill-pill">Laravel</span></div></article>
        <article class="rounded-2xl border border-white/[.07] bg-slate-900/70 p-5"><div class="mb-4 flex items-center gap-3"><i data-lucide="database" class="h-5 w-5 text-emerald-300" aria-hidden="true"></i><h3 class="font-semibold text-white">Database</h3></div><div class="flex flex-wrap gap-2"><span class="skill-pill">PostgreSQL</span><span class="skill-pill">MySQL</span><span class="skill-pill">MongoDB</span><span class="skill-pill">Firebase</span></div></article>
        <article class="rounded-2xl border border-white/[.07] bg-slate-900/70 p-5 sm:col-span-2"><div class="mb-4 flex items-center gap-3"><i data-lucide="workflow" class="h-5 w-5 text-cyan-300" aria-hidden="true"></i><h3 class="font-semibold text-white">DevOps &amp; Tools</h3></div><div class="flex flex-wrap gap-2"><span class="skill-pill">Git &amp; GitHub</span><span class="skill-pill">Linux</span><span class="skill-pill">Docker</span><span class="skill-pill">Postman</span><span class="skill-pill">VS Code</span><span class="skill-pill">Vercel</span></div></article>
      </div>
    </section>

    <!-- Public GitHub contribution graph -->
    <section id="github" class="border-y border-white/[.05] bg-slate-900/30">
      <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div><p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">03 / GitHub activity</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Contributions, one commit at a time.</h2><p class="mt-3 text-slate-400">A snapshot of public activity on GitHub.</p></div>
          <a href="https://github.com/Akrambosku" target="_blank" rel="noreferrer" class="inline-flex w-fit items-center gap-2 rounded-lg border border-white/10 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:border-cyan-300/30 hover:text-cyan-200"><i data-lucide="github" class="h-4 w-4" aria-hidden="true"></i> &#64;Akrambosku <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i></a>
        </div>
        <div class="overflow-hidden rounded-2xl border border-white/[.07] bg-slate-950 p-5 sm:p-7">
          <div class="overflow-x-auto">
            <div class="relative mx-auto h-[104px] w-[663px]">
              <img src="https://ghchart.rshah.org/30a14e/Akrambosku" alt="GitHub contribution graph for Akrambosku" width="663" height="104" class="absolute inset-0 h-full w-full">
              <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 663 104" aria-hidden="true">
                <path id="contribution-route" class="contribution-route" d="M31 25 H655 V37 H31 V49 H655 V61 H31 V73 H655 V85 H31 V97 H655" />
                <rect class="pacman-food pacman-food-1" x="147" y="21" width="8" height="8" />
                <rect class="pacman-food pacman-food-2" x="507" y="33" width="8" height="8" />
                <rect class="pacman-food pacman-food-3" x="147" y="45" width="8" height="8" />
                <rect class="pacman-food pacman-food-4" x="507" y="57" width="8" height="8" />
                <rect class="pacman-food pacman-food-5" x="147" y="69" width="8" height="8" />
                <rect class="pacman-food pacman-food-6" x="507" y="81" width="8" height="8" />
                <rect class="pacman-food pacman-food-7" x="147" y="93" width="8" height="8" />
                <g class="contribution-pacman">
                  <animateMotion dur="22s" repeatCount="indefinite" rotate="auto"><mpath href="#contribution-route" /></animateMotion>
                  <circle r="5.5" fill="#facc15" />
                  <path d="M0 0 L6 -5 L6 5 Z" fill="#020617">
                    <animate attributeName="d" dur=".3s" repeatCount="indefinite" values="M0 0 L6 -5 L6 5 Z; M0 0 L6 -.2 L6 .2 Z; M0 0 L6 -5 L6 5 Z" />
                  </path>
                </g>
              </svg>
            </div>
          </div>
          <p class="mt-4 text-center font-mono text-[11px] text-slate-500">Contribution graph for <a class="text-cyan-200 hover:underline" href="https://github.com/Akrambosku" target="_blank" rel="noreferrer">github.com/Akrambosku</a></p>
        </div>
      </div>
    </section>

    <!-- Project cards and category filters -->
    <section id="projects" class="border-y border-white/[.05] bg-slate-900/30">
      <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"><div><p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">04 / Selected work</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Projects &amp; experiments</h2><p class="mt-3 max-w-xl text-slate-400">Selected projects from my GitHub: web apps and games I’ve built.</p></div>
          <div class="flex flex-wrap gap-2" role="group" aria-label="Filter projects by category">
            <button class="filter-btn rounded-full border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 transition hover:border-cyan-300/40" type="button" data-filter="all" aria-pressed="true">All</button>
            <button class="filter-btn rounded-full border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 transition hover:border-cyan-300/40" type="button" data-filter="web" aria-pressed="false">Web</button>
            <button class="filter-btn rounded-full border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 transition hover:border-cyan-300/40" type="button" data-filter="game" aria-pressed="false">Games</button>
          </div>
        </div>
        <div id="project-list" class="mt-8 grid gap-5 md:grid-cols-2">
          <article class="project-card group rounded-2xl border border-white/[.07] bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-emerald-300/25" data-category="game">
            <div class="mb-6 flex items-center justify-between"><span class="rounded-full border border-emerald-300/15 bg-emerald-300/[.07] px-3 py-1 font-mono text-[11px] text-emerald-200">DJANGO GAME</span><i data-lucide="gamepad-2" class="h-5 w-5 text-slate-500 group-hover:text-emerald-200" aria-hidden="true"></i></div>
            <h3 class="text-xl font-semibold text-white">PARMADTIC: Spaceman Game</h3><p class="mt-3 min-h-[3.5rem] text-sm leading-6 text-slate-400">A Django-powered multiplier game with account login, live cash-out gameplay, bet history, and admin tools.</p>
            <div class="mt-5 flex flex-wrap gap-2"><span class="tech-tag">Django</span><span class="tech-tag">Python</span><span class="tech-tag">MySQL</span></div>
            <div class="mt-6 flex gap-5 border-t border-white/[.06] pt-4"><a class="project-link" href="https://github.com/Akrambosku/parmadtic" target="_blank" rel="noreferrer"><i data-lucide="github" class="h-4 w-4" aria-hidden="true"></i> Source Code</a></div>
          </article>
          <article class="project-card group rounded-2xl border border-white/[.07] bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-cyan-300/25" data-category="web">
            <div class="mb-6 flex items-center justify-between"><span class="rounded-full border border-cyan-300/15 bg-cyan-300/[.07] px-3 py-1 font-mono text-[11px] text-cyan-200">WEB APP</span><i data-lucide="layout-dashboard" class="h-5 w-5 text-slate-500 group-hover:text-cyan-200" aria-hidden="true"></i></div>
            <h3 class="text-xl font-semibold text-white">Personal Portfolio &amp; Showcase</h3><p class="mt-3 min-h-[3.5rem] text-sm leading-6 text-slate-400">A PHP and MySQL portfolio that dynamically presents education, skills, projects, and contact messages.</p>
            <div class="mt-5 flex flex-wrap gap-2"><span class="tech-tag">PHP</span><span class="tech-tag">MySQL</span><span class="tech-tag">HTML &amp; CSS</span></div>
            <div class="mt-6 flex gap-5 border-t border-white/[.06] pt-4"><a class="project-link" href="https://github.com/Akrambosku/porto" target="_blank" rel="noreferrer"><i data-lucide="github" class="h-4 w-4" aria-hidden="true"></i> Source Code</a><a class="project-link" href="https://porto-xi-five.vercel.app" target="_blank" rel="noreferrer"><i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i> Live Demo</a></div>
          </article>
          <article class="project-card group rounded-2xl border border-white/[.07] bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-emerald-300/25" data-category="game">
            <div class="mb-6 flex items-center justify-between"><span class="rounded-full border border-emerald-300/15 bg-emerald-300/[.07] px-3 py-1 font-mono text-[11px] text-emerald-200">BROWSER GAME</span><i data-lucide="gamepad-2" class="h-5 w-5 text-slate-500 group-hover:text-emerald-200" aria-hidden="true"></i></div>
            <h3 class="text-xl font-semibold text-white">Canvas Shooter</h3><p class="mt-3 min-h-[3.5rem] text-sm leading-6 text-slate-400">An arcade-style browser game with WASD movement, click-to-shoot controls, health and score tracking, and stages.</p>
            <div class="mt-5 flex flex-wrap gap-2"><span class="tech-tag">JavaScript</span><span class="tech-tag">HTML Canvas</span><span class="tech-tag">CSS</span></div>
            <div class="mt-6 flex gap-5 border-t border-white/[.06] pt-4"><a class="project-link" href="https://github.com/Akrambosku/liludean" target="_blank" rel="noreferrer"><i data-lucide="github" class="h-4 w-4" aria-hidden="true"></i> Source Code</a></div>
          </article>
        </div>
      </div>
    </section>

    <!-- Experience timeline -->
    <section id="experience" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
      <div class="mb-12"><p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">05 / Experience</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Learning through doing</h2><p class="mt-3 text-slate-400">Academic, team, and community experience.</p></div>
      <div class="relative ml-2 space-y-8 border-l border-slate-700/80 pl-8 sm:ml-3 sm:pl-10">
        <article class="relative"><span class="absolute -left-[2.65rem] top-1 h-3 w-3 rounded-full border-2 border-cyan-300 bg-slate-950 sm:-left-[3.15rem]"></span><div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start"><div><p class="font-mono text-xs text-cyan-300">2025 — Present</p><h3 class="mt-2 text-lg font-semibold text-white">Informatics Engineering Student</h3><p class="mt-1 text-sm text-slate-400">Paramadina University · Indonesia</p></div><span class="w-fit rounded-full border border-white/10 px-3 py-1 font-mono text-[11px] text-slate-500">EDUCATION</span></div><p class="mt-3 max-w-2xl text-sm leading-6 text-slate-400">Building a foundation in software engineering, algorithms, databases, and human-computer interaction through coursework and independent practice.</p><a class="experience-github-link project-link mt-3" href="https://github.com/Akrambosku" target="_blank" rel="noreferrer" aria-label="GitHub profile for Informatics Engineering experience"><i data-lucide="github" class="h-3.5 w-3.5" aria-hidden="true"></i> View on GitHub</a></article>
        <article class="relative"><span class="absolute -left-[2.65rem] top-1 h-3 w-3 rounded-full border-2 border-emerald-300 bg-slate-950 sm:-left-[3.15rem]"></span><div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start"><div><p class="font-mono text-xs text-emerald-300">2025 — 2026</p><h3 class="mt-2 text-lg font-semibold text-white">Visual Creative Division Member</h3><p class="mt-1 text-sm text-slate-400">HIMTI · Paramadina University</p></div><span class="w-fit rounded-full border border-white/10 px-3 py-1 font-mono text-[11px] text-slate-500">ORGANIZATION</span></div><p class="mt-3 max-w-2xl text-sm leading-6 text-slate-400">Member of the Visual Creative Division at HIMTI, a student organization at Paramadina University.</p><a class="experience-github-link project-link mt-3" href="https://github.com/Akrambosku" target="_blank" rel="noreferrer" aria-label="GitHub profile for HIMTI Visual Creative Division experience"><i data-lucide="github" class="h-3.5 w-3.5" aria-hidden="true"></i> View on GitHub</a></article>
        <article class="relative"><span class="absolute -left-[2.65rem] top-1 h-3 w-3 rounded-full border-2 border-cyan-300 bg-slate-950 sm:-left-[3.15rem]"></span><div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start"><div><p class="font-mono text-xs text-cyan-300">August — October 2026</p><h3 class="mt-2 text-lg font-semibold text-white">Creative (Experience) Division Member</h3><p class="mt-1 text-sm text-slate-400">Reformatics 26 · Paramadina University</p></div><span class="w-fit rounded-full border border-white/10 px-3 py-1 font-mono text-[11px] text-slate-500">EXPERIENCE</span></div><p class="mt-3 max-w-2xl text-sm leading-6 text-slate-400">Served as a member of the Creative (Experience) Division.</p><a class="experience-github-link project-link mt-3" href="https://github.com/Akrambosku" target="_blank" rel="noreferrer" aria-label="GitHub profile for Reformatics 26 experience"><i data-lucide="github" class="h-3.5 w-3.5" aria-hidden="true"></i> View on GitHub</a></article>
        <article class="relative"><span class="absolute -left-[2.65rem] top-1 h-3 w-3 rounded-full border-2 border-emerald-300 bg-slate-950 sm:-left-[3.15rem]"></span><div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start"><div><p class="font-mono text-xs text-emerald-300">April — October 2026</p><h3 class="mt-2 text-lg font-semibold text-white">Creative Division Committee Member</h3><p class="mt-1 text-sm text-slate-400">ITFEST 6.0 · Paramadina University</p></div><span class="w-fit rounded-full border border-white/10 px-3 py-1 font-mono text-[11px] text-slate-500">EXPERIENCE</span></div><p class="mt-3 max-w-2xl text-sm leading-6 text-slate-400">Designed Instagram feed posts with my teammates as part of the Creative Division.</p><a class="experience-github-link project-link mt-3" href="https://github.com/Akrambosku" target="_blank" rel="noreferrer" aria-label="GitHub profile for ITFEST 6.0 experience"><i data-lucide="github" class="h-3.5 w-3.5" aria-hidden="true"></i> View on GitHub</a></article>
        <article class="relative"><span class="absolute -left-[2.65rem] top-1 h-3 w-3 rounded-full border-2 border-slate-500 bg-slate-950 sm:-left-[3.15rem]"></span><div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start"><div><h3 class="mt-2 text-lg font-semibold text-white">Fun Game Division Committee Member</h3><p class="mt-1 text-sm text-slate-400">Iprouting</p></div><span class="w-fit rounded-full border border-white/10 px-3 py-1 font-mono text-[11px] text-slate-500">EXPERIENCE</span></div><p class="mt-3 max-w-2xl text-sm leading-6 text-slate-400">Created a series of games for the 2026 cohort with my teammates as part of the Fun Game Division.</p></article>
      </div>
    </section>

    <!-- Contact form and direct contact details -->
    <section id="contact" class="border-t border-white/[.05] bg-slate-900/30">
      <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
        <div class="mb-12"><p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-300">06 / Say hello</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Have a project in mind?</h2><p class="mt-3 max-w-xl text-slate-400">I’m always happy to talk about software, design, or opportunities to build something useful together.</p></div>
        <div class="grid gap-10 lg:grid-cols-[1fr_.8fr]">
          <form id="contact-form" class="space-y-5 rounded-2xl border border-white/[.07] bg-slate-900 p-6 sm:p-8">
            <div class="grid gap-5 sm:grid-cols-2"><div><label for="name" class="mb-2 block text-sm font-medium text-slate-300">Your name</label><input id="name" name="name" autocomplete="name" required maxlength="100" class="w-full rounded-lg border border-white/10 bg-blue-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:ring-2 focus:ring-blue-400/50 focus:shadow-lg" placeholder="Jane Doe"></div><div><label for="email" class="mb-2 block text-sm font-medium text-slate-300">Email address</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="254" class="w-full rounded-lg border border-white/10 bg-blue-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:ring-2 focus:ring-blue-400/50 focus:shadow-lg" placeholder="jane@example.com"></div></div>
            <div><label for="message" class="mb-2 block text-sm font-medium text-slate-300">Message</label><textarea id="message" name="message" rows="5" required maxlength="3000" class="w-full resize-y rounded-lg border border-white/10 bg-blue-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-white focus:border-blue-300 focus:ring-2 focus:ring-blue-400/50 focus:shadow-lg" placeholder="Send a message..."></textarea></div>
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Send a message <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i></button>
            <p id="form-status" class="min-h-5 text-sm text-slate-400" role="status" aria-live="polite">This form opens your email app to send the message.</p>
          </form>
          <div class="space-y-4">
            <a href="mailto:m.fitrahnuddin.akram@gmai.com" class="contact-card"><span class="rounded-lg bg-cyan-300/[.08] p-3 text-cyan-200"><i data-lucide="mail" class="h-5 w-5" aria-hidden="true"></i></span><span><span class="block font-mono text-xs text-slate-500">EMAIL</span><span class="mt-1 block text-sm font-medium text-slate-200">m.fitrahnuddin.akram@gmai.com</span></span><i data-lucide="arrow-up-right" class="ml-auto h-4 w-4 text-slate-600" aria-hidden="true"></i></a>
            <a href="https://wa.me/6285715544302" target="_blank" rel="noreferrer" class="contact-card"><span class="rounded-lg bg-emerald-300/[.08] p-3 text-emerald-200"><i data-lucide="message-circle" class="h-5 w-5" aria-hidden="true"></i></span><span><span class="block font-mono text-xs text-slate-500">WHATSAPP</span><span class="mt-1 block text-sm font-medium text-slate-200">+62 857-1554-4302</span></span><i data-lucide="arrow-up-right" class="ml-auto h-4 w-4 text-slate-600" aria-hidden="true"></i></a>
            <a href="https://instagram.com/liludean" target="_blank" rel="noreferrer" class="contact-card"><span class="rounded-lg bg-fuchsia-300/[.08] p-3 text-fuchsia-200"><i data-lucide="instagram" class="h-5 w-5" aria-hidden="true"></i></span><span><span class="block font-mono text-xs text-slate-500">INSTAGRAM</span><span class="mt-1 block text-sm font-medium text-slate-200">@liludean</span></span><i data-lucide="arrow-up-right" class="ml-auto h-4 w-4 text-slate-600" aria-hidden="true"></i></a>
            <div class="contact-card"><span class="rounded-lg bg-amber-300/[.08] p-3 text-amber-200"><i data-lucide="map-pin" class="h-5 w-5" aria-hidden="true"></i></span><span><span class="block font-mono text-xs text-slate-500">ADDRESS</span><span class="mt-1 block text-sm font-medium leading-6 text-slate-200">Jl. Tanah Merdeka V No. 59, RT 014/RW 004</span></span></div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-white/[.05]">
    <div class="mx-auto flex max-w-6xl justify-end px-5 py-7 sm:px-8"><a href="#home" class="text-xs text-slate-500 transition hover:text-cyan-200">Back to top ↑</a></div>
  </footer>


  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
