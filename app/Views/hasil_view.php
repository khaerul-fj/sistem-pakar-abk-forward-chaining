<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hasil Diagnosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card shadow">
                    <div class="card-body py-5">
                        <h2 class="mb-4">Hasil Klasifikasi</h2>
                        <hr>
                        <?php if ($hasil) : ?>
                            <div class="alert alert-info">
                                <h3 class="display-6"><?= $hasil ?></h3>
                            </div>
                            <p class="text-muted">Berdasarkan fakta gejala yang diinput menggunakan metode Forward Chaining.</p>
                        <?php else : ?>
                            <div class="alert alert-warning">
                                <h3>Diagnosa Tidak Ditemukan</h3>
                            </div>
                            <p class="text-muted">Kombinasi gejala tidak cocok dengan basis pengetahuan saat ini.</p>
                        <?php endif; ?>
                        <a href="<?= base_url('diagnosa') ?>" class="btn btn-secondary mt-3">Kembali ke Form</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>