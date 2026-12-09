(function () {
  // меню на мобильных
  var b = document.getElementById('burger'), n = document.getElementById('nav');
  if (b && n) b.addEventListener('click', function () { n.classList.toggle('open'); });

  // модальные окна
  function openM(m) { m.classList.add('open'); m.setAttribute('aria-hidden', 'false'); }
  function closeM(m) { m.classList.remove('open'); m.setAttribute('aria-hidden', 'true'); }
  document.querySelectorAll('.modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.hasAttribute('data-close')) closeM(m); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.modal.open').forEach(closeM);
  });
  document.querySelectorAll('[data-open]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var m = document.getElementById(el.getAttribute('data-open'));
      if (!m) return;
      if (el.dataset.doctorId) {
        document.getElementById('bookDoctorId').value = el.dataset.doctorId;
        document.getElementById('bookDoctorName').value = el.dataset.doctorName;
      }
      openM(m);
    });
  });
  if (location.hash === '#book') { var bm = document.getElementById('bookModal'); }
  document.querySelectorAll('.modal[data-autoopen]').forEach(openM);

  // маска телефона +7 (___) ___-__-__
  document.querySelectorAll('[data-phone]').forEach(function (inp) {
    function fmt() {
      var d = inp.value.replace(/\D/g, '');
      if (d[0] === '8' || d[0] === '7') d = d.slice(1);
      d = d.slice(0, 10);
      var s = '+7';
      if (d.length) s += ' (' + d.slice(0, 3);
      if (d.length >= 3) s += ')';
      if (d.length > 3) s += ' ' + d.slice(3, 6);
      if (d.length > 6) s += '-' + d.slice(6, 8);
      if (d.length > 8) s += '-' + d.slice(8, 10);
      inp.value = d.length ? s : '';
    }
    inp.addEventListener('input', fmt);
    inp.addEventListener('focus', function () { if (!inp.value) inp.value = '+7 ('; });
    inp.addEventListener('blur', function () { if (inp.value === '+7 (') inp.value = ''; });
  });
})();

// Слайдер врачей на главной
var slider = document.getElementById('doctorsSlider');
var prevBtn = document.getElementById('docSliderPrev');
var nextBtn = document.getElementById('docSliderNext');

if (slider && prevBtn && nextBtn) {
  prevBtn.addEventListener('click', function () {
    var card = slider.querySelector('.dcard');
    if (card) {
      var cardWidth = card.offsetWidth + 24;
      slider.scrollBy({ left: -cardWidth, behavior: 'smooth' });
    }
  });

  nextBtn.addEventListener('click', function () {
    var card = slider.querySelector('.dcard');
    if (card) {
      var cardWidth = card.offsetWidth + 24;
      slider.scrollBy({ left: cardWidth, behavior: 'smooth' });
    }
  });
}

(function () {
  // меню на мобильных
  var b = document.getElementById('burger'), n = document.getElementById('nav');
  if (b && n) b.addEventListener('click', function () { n.classList.toggle('open'); });

  // модальные окна
  function openM(m) { m.classList.add('open'); m.setAttribute('aria-hidden', 'false'); }
  function closeM(m) { m.classList.remove('open'); m.setAttribute('aria-hidden', 'true'); }
  document.querySelectorAll('.modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.hasAttribute('data-close')) closeM(m); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.modal.open').forEach(closeM);
  });
  document.querySelectorAll('[data-open]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var m = document.getElementById(el.getAttribute('data-open'));
      if (!m) return;
      if (el.dataset.doctorId) {
        document.getElementById('bookDoctorId').value = el.dataset.doctorId;
        document.getElementById('bookDoctorName').value = el.dataset.doctorName;
      }
      openM(m);
    });
  });
  if (location.hash === '#book') { var bm = document.getElementById('bookModal'); }
  document.querySelectorAll('.modal[data-autoopen]').forEach(openM);

  // маска телефона +7 (___) ___-__-__
  document.querySelectorAll('[data-phone]').forEach(function (inp) {
    function fmt() {
      var d = inp.value.replace(/\D/g, '');
      if (d[0] === '8' || d[0] === '7') d = d.slice(1);
      d = d.slice(0, 10);
      var s = '+7';
      if (d.length) s += ' (' + d.slice(0, 3);
      if (d.length >= 3) s += ')';
      if (d.length > 3) s += ' ' + d.slice(3, 6);
      if (d.length > 6) s += '-' + d.slice(6, 8);
      if (d.length > 8) s += '-' + d.slice(8, 10);
      inp.value = d.length ? s : '';
    }
    inp.addEventListener('input', fmt);
    inp.addEventListener('focus', function () { if (!inp.value) inp.value = '+7 ('; });
    inp.addEventListener('blur', function () { if (inp.value === '+7 (') inp.value = ''; });
  });
})();

// Слайдер врачей на главной
var slider = document.getElementById('doctorsSlider');
var prevBtn = document.getElementById('docSliderPrev');
var nextBtn = document.getElementById('docSliderNext');

if (slider && prevBtn && nextBtn) {
  prevBtn.addEventListener('click', function () {
    var card = slider.querySelector('.dcard');
    if (card) {
      var cardWidth = card.offsetWidth + 24;
      slider.scrollBy({ left: -cardWidth, behavior: 'smooth' });
    }
  });

  nextBtn.addEventListener('click', function () {
    var card = slider.querySelector('.dcard');
    if (card) {
      var cardWidth = card.offsetWidth + 24;
      slider.scrollBy({ left: cardWidth, behavior: 'smooth' });
    }
  });
}
(function () {
  var form = document.querySelector('.newsletter-form');
  if (!form) return;
  var name = form.elements.namedItem('name');
  var email = form.elements.namedItem('email');
  function validate() {
    var value = name.value.trim();
    name.setCustomValidity(name.value && !/\p{L}/u.test(value) ? 'Введите имя, содержащее хотя бы одну букву.' : '');
    email.setCustomValidity(email.value && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value)
      ? 'Введите адрес электронной почты, например anna@example.ru.' : '');
  }
  form.addEventListener('input', validate);
  form.addEventListener('submit', function (event) {
    validate();
    if (!form.reportValidity()) event.preventDefault();
  });
})();
