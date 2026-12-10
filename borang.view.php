
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3e8ff;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        h2 {
            color: #6b21a8;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #9333ea;
            border-color: #9333ea;
        }

        .btn-primary:hover {
            background-color: #7e22ce;
            border-color: #7e22ce;
        }

        .form-control:focus {
            border-color: #a855f7;
            box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.25);
        }

        .alert-info {
            background-color: #f3e8ff;
            border-color: #d8b4fe;
            color: #6b21a8;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">

                <div class="d-flex justify-content-end gap-2 mb-3">
                    <button type="submit" form="borang" name="papar" value="session" formnovalidate class="btn btn-primary">Session</button>

                    <button type="submit" form="borang" name="papar" value="cookies" formnovalidate class="btn btn-primary">Cookies</button>

                    <button type="submit" form="borang" name="papar" value="mysql" formnovalidate class="btn btn-primary">MySQL</button>
                </div>

                <h2 class="text-center mb-4">Borang Permohonan Cuti</h2>

                <?php if ($message != "") { ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <form id="borang" action="proses.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>

                        <input type="text" name="nama" class="form-control"
                            placeholder="Masukkan nama anda"
                            value="<?php echo htmlspecialchars($nama); ?>">

                        <?php if (isset($errors['nama'])) { ?>
                            <div class="text-danger small"><?php echo $errors['nama']; ?></div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>

                        <input type="text" name="email" class="form-control"
                            placeholder="Masukkan email anda"
                            value="<?php echo htmlspecialchars($email); ?>">

                        <?php if (isset($errors['email'])) { ?>
                            <div class="text-danger small"><?php echo $errors['email']; ?></div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tujuan Permohonan Cuti <span class="text-danger">*</span></label>

                        <input type="text" name="tujuan" class="form-control"
                            placeholder="Masukkan tujuan permohonan cuti"
                            value="<?php echo htmlspecialchars($tujuan); ?>">

                        <?php if (isset($errors['tujuan'])) { ?>
                            <div class="text-danger small"><?php echo $errors['tujuan']; ?></div>
                        <?php } ?>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary w-100">
                        Submit
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
