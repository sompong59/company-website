// Mobile menu
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');
if (navToggle) {
  navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('open');
    const i = navToggle.querySelector('i');
    i.className = navMenu.classList.contains('open') ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
  });
}

// Slider
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
let current = 0;
let slideTimer;

function goSlide(i) {
  slides[current].classList.remove('active');
  if (dots[current]) dots[current].classList.remove('active');
  current = (i + slides.length) % slides.length;
  slides[current].classList.add('active');
  if (dots[current]) dots[current].classList.add('active');
  resetTimer();
}
function nextSlide() { goSlide(current + 1); }
function prevSlide() { goSlide(current - 1); }
function resetTimer() { clearInterval(slideTimer); slideTimer = setInterval(nextSlide, 6000); }
window.goSlide = goSlide; window.nextSlide = nextSlide; window.prevSlide = prevSlide;
if (slides.length > 1) resetTimer();

// Back to top
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
  backTop.classList.toggle('show', window.scrollY > 400);
});
if (backTop) backTop.addEventListener('click', e => { e.preventDefault(); window.scrollTo({top:0, behavior:'smooth'}); });

// Stat counter
const stats = document.querySelectorAll('.stat-num');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(en => {
    if (en.isIntersecting) {
      const el = en.target;
      const target = +el.dataset.target;
      let cur = 0;
      const step = Math.max(1, Math.ceil(target / 50));
      const t = setInterval(() => {
        cur += step;
        if (cur >= target) { cur = target; clearInterval(t); }
        el.textContent = cur + '+';
      }, 30);
      observer.unobserve(el);
    }
  });
}, {threshold: 0.4});
stats.forEach(s => observer.observe(s));
