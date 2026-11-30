// Interactive behavior: mobile navigation, project filters, CV download, and contact form.
// Convert the icon placeholders in index.html into SVG icons.
lucide.createIcons();
const menuToggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
menuToggle.addEventListener('click', () => {
  const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
  menuToggle.setAttribute('aria-expanded', String(!isOpen));
  menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation menu' : 'Close navigation menu');
  mobileMenu.classList.toggle('hidden', isOpen);
  menuToggle.innerHTML = `<i data-lucide="${isOpen ? 'menu' : 'x'}" class="h-5 w-5" aria-hidden="true"></i>`;
  lucide.createIcons();
});
document.querySelectorAll('.mobile-link').forEach(link => link.addEventListener('click', () => {
  mobileMenu.classList.add('hidden');
  menuToggle.setAttribute('aria-expanded', 'false');
  menuToggle.setAttribute('aria-label', 'Open navigation menu');
  menuToggle.innerHTML = '<i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>';
  lucide.createIcons();
}));
// Filter project cards without reloading the page.
document.querySelectorAll('.filter-btn').forEach(button => button.addEventListener('click', () => {
  const filter = button.dataset.filter;
  document.querySelectorAll('.filter-btn').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
  document.querySelectorAll('.project-card').forEach(card => { card.hidden = filter !== 'all' && card.dataset.category !== filter; });
}));
// This is a CV starter template, downloaded as a plain text file.
const cvText = `liludean\nInformatics Engineering Student | Aspiring Software Engineer\n\nContact\nEmail: m.fitrahnuddin.akram@gmai.com\nWhatsApp: +62 857-1554-4302\nInstagram: @liludean\nGitHub: https://github.com/Akrambosku\nAddress: Jl. Tanah Merdeka V No. 59, RT 014/RW 004\n\nProfile\nAn Informatics Engineering student interested in software development, product design, and emerging technology.\n\nEducation\nParamadina University — B.Sc. in Informatics Engineering (2025–Present)\nSMA Prestasi Prima — High School (2022–2025)\nSMP 171 Jakarta — Middle School (2019–2022)\nGPA: [Your GPA] / 4.00 | Focus: [Your focus area]\n\nSkills\nJavaScript, TypeScript, Python, React, Node.js, PostgreSQL, Git, Docker\n\nExperience & Projects\nPlease update this starter CV with your verified experience, projects, and profile links.`;
function downloadCV() {
  const blob = new Blob([cvText], { type: 'text/plain;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = 'liludean-CV.txt';
  link.click();
  URL.revokeObjectURL(url);
}
document.getElementById('download-cv').addEventListener('click', downloadCV);
document.getElementById('download-cv-mobile').addEventListener('click', downloadCV);
// The form uses mailto because this static portfolio has no backend service.
document.getElementById('contact-form').addEventListener('submit', event => {
  event.preventDefault();
  const form = event.currentTarget;
  if (!form.reportValidity()) return;
  const values = new FormData(form);
  const subject = encodeURIComponent(`Portfolio contact from ${values.get('name')}`);
  const body = encodeURIComponent(`Name: ${values.get('name')}\nEmail: ${values.get('email')}\n\n${values.get('message')}`);
  document.getElementById('form-status').textContent = 'Opening your email app…';
  window.location.href = `mailto:m.fitrahnuddin.akram@gmai.com?subject=${subject}&body=${body}`;
});
document.querySelectorAll('a[href^="#"]').forEach(link => link.addEventListener('click', event => {
  const target = document.querySelector(link.getAttribute('href'));
  if (target) { event.preventDefault(); target.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' }); history.replaceState(null, '', link.getAttribute('href')); }
}));
