<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>Countdown</title>
  <!-- ممكن تضيف CSS لو محتاج -->
</head>
<body>

  <div id="countdown" style="font-size: 24px; font-weight: bold; text-align: center; margin-top: 20px;">
    <!-- العد التنازلي هيظهر هنا -->
  </div>

  <?php
    $bsPath = __DIR__ . '/../js/bootstrap.bundle.min.js';
    $appPath = __DIR__ . '/../js/script.js';
    $bsVer = file_exists($bsPath) ? filemtime($bsPath) : time();
    $appVer = file_exists($appPath) ? filemtime($appPath) : time();
  ?>

  <!-- حمّل Bootstrap Bundle (فيه Popper) -->
  <script src="/GzOo3/js/bootstrap.bundle.min.js?v=<?= $bsVer ?>"></script>
  <script src="/GzOo3/js/loader.js?v=<?= $appVer ?>"></script>
  <script src="/GzOo3/js/script.js?v=<?= $appVer ?>"></script>

  <script>
    // نحسب 365 يوم (بالمللي ثانية)
    var countDownDate = new Date().getTime() + (365 * 24 * 60 * 60 * 1000);

    var x = setInterval(function() {
      var counter = document.querySelector("#countdown");
      var now = new Date().getTime();
      var distance = countDownDate - now;

      var days = Math.floor(distance / (1000 * 60 * 60 * 24));
      var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((distance % (1000 * 60)) / 1000);

      counter.innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";

      if (distance < 0) {
        clearInterval(x);
        counter.innerHTML = "YOU ARE LATE";
      }
    }, 1000);
  </script>

</body>
</html>
