<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Diagnosa ABK - Sentra Psikomedika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Observasi Gejala ABK</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('diagnosa/proses') ?>" method="post">
                            <div class="mb-4">
                                <h6>Pilih Gejala yang Teramati:</h6>
                                <hr>
                                <?php foreach ($gejala as $g) : ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="gejala[]" value="<?= $g['kode_gejala'] ?>" id="<?= $g['kode_gejala'] ?>">
                                        <label class="form-check-label" for="<?= $g['kode_gejala'] ?>">
                                            (<?= $g['kode_gejala'] ?>) <?= $g['nama_gejala'] ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Proses Diagnosa</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>