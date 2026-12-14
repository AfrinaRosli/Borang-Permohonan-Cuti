
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #f3e8ff, #faf5ff);
        font-family: Arial, sans-serif;
        min-height: 100vh;
    }

    .main-card {
        background-color: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(107, 33, 168, 0.12);
    }

    .form-title {
        color: #6b21a8;
        font-weight: bold;
    }

    .form-label {
        color: #7e22ce;
        font-weight: 600;
    }

    .form-control {
        border-radius: 8px;
        padding: 11px;
    }

    .form-control:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.15);
    }

    .btn-custom {
        background-color: #9333ea;
        color: white;
        border: none;
        border-radius: 8px;
    }

    .btn-custom:hover {
        background-color: #7e22ce;
        color: white;
    }

    .btn-view {
        background-color: #f3e8ff;
        color: #7e22ce;
        border: 1px solid #d8b4fe;
        border-radius: 7px;
    }

    .btn-view:hover {
        background-color: #9333ea;
        color: white;
    }

    .alert-info {
        background-color: #f3e8ff;
        color: #6b21a8;
        border-color: #d8b4fe;
    }
</style>

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="main-card p-4 p-md-5">

                <h2 class="form-title text-center mb-2">
                    Borang Permohonan Cuti
                </h2>

                <p class="text-center text-muted mb-4">
                    Sila lengkapkan maklumat permohonan anda.
                </p>

                <div class="d-flex justify-content-center gap-2 mb-4 flex-wrap">

                    <button type="submit" form="borang"
                        name="papar" value="session"
                        formnovalidate class="btn btn-view">
                        Session
                    </button>

                    <button type="submit" form="borang"
                        name="papar" value="cookies"
                        formnovalidate class="btn btn-view">
                        Cookies
                    </button>

                    <button type="submit" form="borang"
                        name="papar" value="mysql"
                        formnovalidate class="btn btn-view">
                        MySQL
                    </button>

                </div>

                <?php if ($message != '') { ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <form id="borang" action="proses.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">
                            Nama <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="nama"
                            class="form-control"
                            placeholder="Masukkan nama anda"
                            value="<?php echo htmlspecialchars($nama); ?>">

                        <?php if (isset($errors['nama'])) { ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['nama']); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            No. Matrik <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="no_matrik"
                            class="form-control"
                            placeholder="Masukkan nombor matrik"
                            value="<?php echo htmlspecialchars($no_matrik); ?>">

                        <?php if (isset($errors['no_matrik'])) { ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['no_matrik']); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Jantina <span class="text-danger">*</span>
                        </label>

                        <select name="jantina" class="form-control">
                            <option value="">-- Pilih Jantina --</option>
                            <option value="Lelaki" <?php if ($jantina == 'Lelaki') echo 'selected'; ?>>
                                Lelaki
                            </option>
                            <option value="Perempuan" <?php if ($jantina == 'Perempuan') echo 'selected'; ?>>
                                Perempuan
                            </option>
                        </select>

                        <?php if (isset($errors['jantina'])) { ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['jantina']); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>

                        <input type="email" name="email"
                            class="form-control"
                            placeholder="Contoh: nama@email.com"
                            value="<?php echo htmlspecialchars($email); ?>">

                        <?php if (isset($errors['email'])) { ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['email']); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Tarikh Cuti <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="tarikh"
                            id="tarikh"
                            class="form-control"
                            value="<?php echo htmlspecialchars($tarikh); ?>">

                        <?php if (isset($errors['tarikh'])) { ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['tarikh']); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hari</label>

                        <input type="text" name="hari"
                            id="hari"
                            class="form-control"
                            placeholder="Hari akan dipaparkan secara automatik"
                            value="<?php echo htmlspecialchars($hari); ?>"
                            readonly>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Tujuan Permohonan Cuti
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="tujuan"
                            class="form-control"
                            rows="3"
                            placeholder="Nyatakan tujuan permohonan cuti"><?php echo htmlspecialchars($tujuan); ?></textarea>

                        <?php if (isset($errors['tujuan'])) { ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['tujuan']); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <button type="submit"
                        name="submit"
                        class="btn btn-custom w-100 py-2">

                        Hantar Permohonan

                    </button>

                </form>

            </div>

            <p class="text-center text-muted mt-3 small">
                Sistem Permohonan Cuti
            </p>

        </div>

    </div>

</div>

<script>
    const tarikhInput = document.getElementById('tarikh');
    const hariInput = document.getElementById('hari');

    function kemaskiniHari() {
        if (tarikhInput.value === '') {
            hariInput.value = '';
            return;
        }

        const bahagian = tarikhInput.value.split('-');
        const tarikh = new Date(
            Number(bahagian[0]),
            Number(bahagian[1]) - 1,
            Number(bahagian[2])
        );

        const namaHari = [
            'Ahad',
            'Isnin',
            'Selasa',
            'Rabu',
            'Khamis',
            'Jumaat',
            'Sabtu'
        ];

        hariInput.value = namaHari[tarikh.getDay()];
    }

    tarikhInput.addEventListener('change', kemaskiniHari);
    kemaskiniHari();
</script>

</body>
</html>
