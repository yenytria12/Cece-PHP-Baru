<?php
// Simple handler for POST
$name = $_POST['name'] ?? '';
$message = $_POST['message'] ?? '';
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contoh UI - index.php</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h3 mb-3">Contoh UI - index.php</h1>
        <p class="text-muted">Isi form lalu tekan Submit. Hasil akan ditampilkan di bawah.</p>

        <form method="post" class="mb-4">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input name="name" class="form-control" placeholder="Masukkan nama" value="<?php echo htmlspecialchars($name); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Pesan</label>
            <textarea name="message" class="form-control" rows="4" placeholder="Tulis pesan"><?php echo htmlspecialchars($message); ?></textarea>
          </div>
          <button class="btn btn-primary" type="submit">Submit</button>
          <button class="btn btn-secondary" type="reset">Reset</button>
        </form>

        <?php if ($submitted): ?>
          <div class="alert alert-success">
            <h5>Terima kasih, <?php echo $name ? htmlspecialchars($name) : 'Pengunjung'; ?>!</h5>
            <p>Pesan Anda:</p>
            <div class="border rounded p-3 bg-white"><?php echo nl2br(htmlspecialchars($message)); ?></div>
          </div>
        <?php else: ?>
          <div class="alert alert-info">Belum ada data yang dikirim.</div>
        <?php endif; ?>

      </div>
    </div>

    <footer class="text-center mt-4 text-muted small">Petunjuk: Jalankan server PHP di folder ini lalu buka <code>http://localhost:8000</code></footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
