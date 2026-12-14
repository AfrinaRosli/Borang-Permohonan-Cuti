
<?php
session_start();

// Sambungan ke database
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// =================================
// SEMAK TEMPOH SESSION 5 MINIT
// =================================

if (isset($_SESSION['masa_simpan'])) {

    if (time() - $_SESSION['masa_simpan'] >= 300) {

        unset(
            $_SESSION['nama'],
            $_SESSION['email'],
            $_SESSION['tujuan'],
            $_SESSION['no_matrik'],
            $_SESSION['jantina'],
            $_SESSION['hari'],
            $_SESSION['tarikh'],
            $_SESSION['masa_simpan']
        );
    }
}

// =================================
// PAPAR DATA SESSION, COOKIES, MYSQL
// =================================

if (isset($_POST['papar'])) {

    $pilihan = $_POST['papar'];

    $nama = '';
    $email = '';
    $tujuan = '';
    $no_matrik = '';
    $jantina = '';
    $hari = '';
    $tarikh = '';

    if ($pilihan == 'session') {

        $nama = $_SESSION['nama'] ?? '';
        $email = $_SESSION['email'] ?? '';
        $tujuan = $_SESSION['tujuan'] ?? '';
        $no_matrik = $_SESSION['no_matrik'] ?? '';
        $jantina = $_SESSION['jantina'] ?? '';
        $hari = $_SESSION['hari'] ?? '';
        $tarikh = $_SESSION['tarikh'] ?? '';

        $_SESSION['message'] = "Data daripada Session.";

    } elseif ($pilihan == 'cookies') {

        $nama = $_COOKIE['nama'] ?? '';
        $email = $_COOKIE['email'] ?? '';
        $tujuan = $_COOKIE['tujuan'] ?? '';
        $no_matrik = $_COOKIE['no_matrik'] ?? '';
        $jantina = $_COOKIE['jantina'] ?? '';
        $hari = $_COOKIE['hari'] ?? '';
        $tarikh = $_COOKIE['tarikh'] ?? '';

        $_SESSION['message'] = "Data daripada Cookies.";

    } elseif ($pilihan == 'mysql') {

        $sql = "SELECT nama, email, tujuan, no_matrik,
                       jantina, hari, tarikh
                FROM permohonan
                ORDER BY id DESC
                LIMIT 1";

        $result = mysqli_query($conn, $sql);

        if ($row = mysqli_fetch_assoc($result)) {

            $nama = $row['nama'];
            $email = $row['email'];
            $tujuan = $row['tujuan'];
            $no_matrik = $row['no_matrik'];
            $jantina = $row['jantina'];
            $hari = $row['hari'];
            $tarikh = $row['tarikh'];

            $_SESSION['message'] = "Data daripada MySQL.";

        } else {

            $_SESSION['message'] = "Tiada data dalam MySQL.";

        }
    }

    $_SESSION['paparan_nama'] = $nama;
    $_SESSION['paparan_email'] = $email;
    $_SESSION['paparan_tujuan'] = $tujuan;
    $_SESSION['paparan_no_matrik'] = $no_matrik;
    $_SESSION['paparan_jantina'] = $jantina;
    $_SESSION['paparan_hari'] = $hari;
    $_SESSION['paparan_tarikh'] = $tarikh;

    mysqli_close($conn);

    header("Location: index.php");
    exit();
}

// =================================
// PROSES SUBMIT BORANG
// =================================

if (isset($_POST['submit'])) {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $jantina = trim($_POST['jantina'] ?? '');
    $tarikh = trim($_POST['tarikh'] ?? '');

    $errors = [];

    // Semak nama
    if ($nama == '') {
        $errors['nama'] = "Nama wajib diisi.";
    }

    // Semak nombor matrik
    if ($no_matrik == '') {
        $errors['no_matrik'] = "No. Matrik wajib diisi.";
    }

    // Semak jantina
    if (!in_array($jantina, ['Lelaki', 'Perempuan'])) {
        $errors['jantina'] = "Sila pilih jantina.";
    }

    // Semak email
    if ($email == '') {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Sila masukkan email yang betul.";
    }

    // Semak tarikh
    $objTarikh = DateTime::createFromFormat('!Y-m-d', $tarikh);

    if (!$objTarikh || $objTarikh->format('Y-m-d') !== $tarikh) {
        $errors['tarikh'] = "Sila pilih tarikh yang betul.";
        $hari = '';
    } else {

        // Tentukan hari secara automatik
        $namaHari = [
            'Ahad',
            'Isnin',
            'Selasa',
            'Rabu',
            'Khamis',
            'Jumaat',
            'Sabtu'
        ];

        $hari = $namaHari[(int)$objTarikh->format('w')];
    }

    // Semak tujuan
    if ($tujuan == '') {
        $errors['tujuan'] = "Tujuan permohonan cuti wajib diisi.";
    }

    // Jika terdapat kesalahan
    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;

        $_SESSION['message'] = "Sila betulkan maklumat yang salah.";

        $_SESSION['paparan_nama'] = $nama;
        $_SESSION['paparan_email'] = $email;
        $_SESSION['paparan_tujuan'] = $tujuan;
        $_SESSION['paparan_no_matrik'] = $no_matrik;
        $_SESSION['paparan_jantina'] = $jantina;
        $_SESSION['paparan_hari'] = $hari;
        $_SESSION['paparan_tarikh'] = $tarikh;

        mysqli_close($conn);

        header("Location: index.php");
        exit();
    }

    // =================================
    // SIMPAN DATA DALAM MYSQL
    // =================================

    $sql = "INSERT INTO permohonan
            (nama, email, tujuan, no_matrik, jantina, hari, tarikh)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $nama,
        $email,
        $tujuan,
        $no_matrik,
        $jantina,
        $hari,
        $tarikh
    );

    if (mysqli_stmt_execute($stmt)) {

        // Simpan data Session
        $_SESSION['nama'] = $nama;
        $_SESSION['email'] = $email;
        $_SESSION['tujuan'] = $tujuan;
        $_SESSION['no_matrik'] = $no_matrik;
        $_SESSION['jantina'] = $jantina;
        $_SESSION['hari'] = $hari;
        $_SESSION['tarikh'] = $tarikh;

        // Tetapkan masa Session bermula
        $_SESSION['masa_simpan'] = time();

        // Simpan data Cookies selama 5 minit
        setcookie("nama", $nama, time() + 300, "/");
        setcookie("email", $email, time() + 300, "/");
        setcookie("tujuan", $tujuan, time() + 300, "/");
        setcookie("no_matrik", $no_matrik, time() + 300, "/");
        setcookie("jantina", $jantina, time() + 300, "/");
        setcookie("hari", $hari, time() + 300, "/");
        setcookie("tarikh", $tarikh, time() + 300, "/");

        // Paparkan semula maklumat
        $_SESSION['paparan_nama'] = $nama;
        $_SESSION['paparan_email'] = $email;
        $_SESSION['paparan_tujuan'] = $tujuan;
        $_SESSION['paparan_no_matrik'] = $no_matrik;
        $_SESSION['paparan_jantina'] = $jantina;
        $_SESSION['paparan_hari'] = $hari;
        $_SESSION['paparan_tarikh'] = $tarikh;

        $_SESSION['message'] = "Permohonan cuti berjaya disimpan!";

    } else {

        $_SESSION['message'] = "Ralat: " . mysqli_stmt_error($stmt);

    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

header("Location: index.php");
exit();

?>
