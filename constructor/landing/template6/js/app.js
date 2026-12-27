document.addEventListener('DOMContentLoaded', function () {
  const slides = Array.from(document.querySelectorAll('.slide'));
  const thumbs = Array.from(document.querySelectorAll('.thumb'));
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  let current = 0;

  function setSlide(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    thumbs.forEach((thumb, i) => thumb.classList.toggle('is-active', i === current));
  }

  prevBtn?.addEventListener('click', () => setSlide(current - 1));
  nextBtn?.addEventListener('click', () => setSlide(current + 1));
  thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => setSlide(i)));

  document.querySelectorAll('a[href="#order"]').forEach((link) => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      document.getElementById('order')?.scrollIntoView({ behavior: 'auto', block: 'start' });
    });
  });

  const stars = Array.from(document.querySelectorAll('#reviewStars button'));
const ratingInput = document.getElementById('ratingValue');

function paintStars(value) {
  stars.forEach((btn) => btn.classList.toggle('is-active', Number(btn.dataset.value) <= value));
  if (ratingInput) ratingInput.value = value;
}

paintStars(5);

stars.forEach((btn) =>
  btn.addEventListener('click', function () {
    paintStars(Number(this.dataset.value));
  })
);
  
  const input = document.getElementById('reviewPhotos');

if (input) {
  input.addEventListener('change', function () {
    if (this.files.length > 2) {
      alert('Можна завантажити максимум 2 фото');
      this.value = '';
    }
  });
}

});
