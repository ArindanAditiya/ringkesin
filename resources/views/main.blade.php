<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Link Dokumen</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    .expired-text {
      font-size: 14px;
      color: #6c757d;
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 w-100" style="max-width: 500px;">
      <h4 class="text-center mb-3">Link Dokumen</h4>
      
      <div class="input-group mb-3">
        <input type="text" id="docLink" class="form-control">
        <button class="btn btn-outline-success" onclick="copyLink()">Start</button>
      </div>
      <div class="input-group mb-3">
        <input type="text" id="docLink" class="form-control" value="https://contoh.com/dokumen/abc123" readonly>
        <button class="btn btn-outline-primary" onclick="copyLink()">Salin</button>
      </div>

      <p class="expired-text text-center">Kadaluarsa dalam: <span id="countdown"></span></p>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function copyLink() {
      const copyText = document.getElementById("docLink");
      navigator.clipboard.writeText(copyText.value)
        .then(() => {
          alert("Link berhasil disalin!");
        })
        .catch(err => {
          console.error("Gagal menyalin: ", err);
        });
    }

    // Hitung mundur 7 hari (1 minggu)
    const expireDate = new Date();
    expireDate.setDate(expireDate.getDate() + 7);

    const countdownEl = document.getElementById("countdown");

    function updateCountdown() {
      const now = new Date().getTime();
      const distance = expireDate - now;

      if (distance < 0) {
        countdownEl.innerHTML = "Link sudah kadaluarsa";
        return;
      }

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      countdownEl.innerHTML = `${days} hari ${hours} jam ${minutes} menit ${seconds} detik`;
    }

    setInterval(updateCountdown, 1000);
  </script>
</body>
</html>
