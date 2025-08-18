// ===== Countdown على #countdown =====
(function () {
  var countDownDate = Date.now() + (365 * 24 * 60 * 60 * 1000);
  var el = document.getElementById('countdown');
  if (!el) return;

  var t = setInterval(function () {
    var distance = countDownDate - Date.now();
    if (distance < 0) {
      clearInterval(t);
      el.textContent = 'YOU ARE LATE';
      return;
    }
    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    el.textContent = days + "d " + hours + "h " + minutes + "m " + seconds + "s";
  }, 1000);
})();

// ===== فتح المودال بعد Delay مع إظهار اللودر =====
document.addEventListener('DOMContentLoaded', function () {
  var win = document.querySelector('#winner');
  var loaderCon = document.querySelector('.loader-con');
  var modalEl = document.getElementById('modal');
  if (!win || !loaderCon || !modalEl) return;

  var myModal = new bootstrap.Modal(modalEl, { keyboard: false });

  win.addEventListener('click', function () {
    loaderCon.style.display = 'flex';           // أظهر الـ overlay
    setTimeout(function () {
      loaderCon.style.display = 'none';         // أخفيه
      myModal.show();                           // وافتح المودال
    }, 4000);
  });
});

