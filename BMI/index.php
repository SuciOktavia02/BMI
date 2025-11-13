<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Body Mass Index</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="styles/index.css">
</head>

<body>
    <?php
    class Pengguna
    {
        public $tinggi;
        public $berat;
        public $usia;
        public $gender;

        public function __construct($tinggi, $berat, $usia, $gender)
        {
            $this->tinggi = $tinggi;
            $this->berat = $berat;
            $this->usia = $usia;
            $this->gender = $gender;
        }
    }

    class BMI
{
    public static function hitungBMI($tinggi, $berat)
    {
        $tinggiMeter = $tinggi / 100;
        return $berat / ($tinggiMeter * $tinggiMeter);
    }

    public static function kategoriBMI($bmi)
    {
        if ($bmi < 18.5) {
            return "Kurus";
        } elseif ($bmi >= 18.5 && $bmi <= 24.9) {
            return "Normal";
        } elseif ($bmi >= 25 && $bmi <= 29.9) {
            return "Gemuk";
        } elseif ($bmi >= 30 && $bmi <= 34.9) {
            return "Obesitas";
        } elseif ($bmi >= 35 && $bmi <= 39.9) {
            return "Obesitas Tingkat II";
        } else {
            return "Obesitas Tingkat III";
        }
    }
}

    class BFP
    {
        public static function hitungBFP($bmi, $usia, $gender)
        {
            if ($gender === 'Pria') {
                return (1.20 * $bmi) + (0.23 * $usia) - 16.2;
            } else {
                return (1.20 * $bmi) + (0.23 * $usia) - 5.4;
            }
        }
    }

    $error = "";
    $bmi = $kategori = $bfp = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tinggi = $_POST['tinggi'];
        $berat = $_POST['berat'];
        $usia = $_POST['usia'];
        $gender = $_POST['gender'];

        if (empty($tinggi) || empty($berat) || empty($usia) || empty($gender)) {
            $error = "*Semua data harus diisi!";
        }
        elseif (!is_numeric($tinggi) || !is_numeric($berat) || !is_numeric($usia)) {
            $error = "Pastikan semua input adalah angka yang valid!";
        } else {
            $pengguna = new Pengguna($tinggi, $berat, $usia, $gender);
            $bmi = BMI::hitungBMI($pengguna->tinggi, $pengguna->berat);
            $kategori = BMI::kategoriBMI($bmi);
            $bfp = BFP::hitungBFP($bmi, $pengguna->usia, $pengguna->gender);
        }
    }
    ?>

    <header>
        <div class="logo-header">
            <img class="logo" src="assets/logo.png">
            <h3>Body Mass Index</h3>
        </div>
    </header>

    <main>
        <div class="content">
            <div class="judul">
                <h1>
                    Body Mass Index
                </h1>
                <p class="deskripsi">
                    Selamat datang di web Body Mass Index (BMI)! Di sini, kamu bisa cek BMI dengan gampang buat tahu
                    berat badanmu ideal atau tidak. Info ini bisa bantu kamu lebih paham soal kondisi tubuhmu. Yuk,
                    langsung hitung BMI-mu sekarang!
                </p>
            </div>

            <div class="hero">
                <img class="hero-image" src="assets/logo.svg">
            </div>
        </div>
        <div class="input-form form-center" id="form-container">
            <div class="input">
                <form method="POST">
                    <div class="input1">
                        <input type="text" placeholder="Tinggi Badan" id="tinggi" name="tinggi"
                            value="<?= htmlspecialchars($tinggi ?? '') ?>"><br><br>
                        <select id="gender" name="gender">
                            <option value="" disabled selected>Gender</option>
                            <option value="Pria" <?= isset($gender) && $gender === 'Pria' ? 'selected' : '' ?>>Pria
                            </option>
                            <option value="Wanita" <?= isset($gender) && $gender === 'Wanita' ? 'selected' : '' ?>>Wanita
                            </option>
                        </select><br><br>
                    </div>
                    <div class="input2">
                        <input type="text" placeholder="Berat Badan" id="berat" name="berat"
                            value="<?= htmlspecialchars($berat ?? '') ?>"><br><br>

                        <input type="text" placeholder="Usia" id="usia" name="usia"
                            value="<?= htmlspecialchars($usia ?? '') ?>"><br><br>
                    </div>
                    <div class="hitung-button">
                        <button type="submit">Hitung</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-container">
                <p class="error"><?= $error ?></p>
            </div>
        <?php elseif (!empty($bmi)): ?>
            <div class="output">
                <div class="output-bmi">
                    <p class="nilai-bmi"><?= number_format($bmi, 2) ?></p>
                    <div class="kategori">
                        <p class="bmi-p">BMI</p>
                        <p class="kategori-bmi"><?= $kategori ?></p>
                    </div>
                </div>
                <div class="output-bfp">
                    <p class="nilai-bfp"><?= number_format($bfp, 2) ?>%</p>
                    <div class="kategori">
                        <p class="bmi-p">Body Fat</p>
                        <p class="kategori-bmi">Percentage</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>