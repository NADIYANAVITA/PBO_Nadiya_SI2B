<?php
// Class ProgramAngsuran
class ProgramAngsuran {
    private $pinjaman;
    private $bunga;
    private $lama;

    public function setPinjaman($pinjaman) {
        $this->pinjaman = $pinjaman;
    }

    public function getPinjaman() {
        return $this->pinjaman;
    }

    public function setBunga($bunga) {
        $this->bunga = $bunga;
    }

    public function getBunga() {
        return $this->bunga;
    }

    public function setLama($lama) {
        $this->lama = $lama;
    }

    public function getLama() {
        return $this->lama;
    }

    // Fungsi untuk menghitung dan mencetak angsuran
    public function hitungAngsuran() {
        $pokokCicilan = $this->pinjaman / $this->lama;
        $angsuran = [];

        echo "<b>Latihan 4</b><br>";
        echo "TOKO PEGADAIAN SYARIAH<br>";
        echo "Jl Keadilan No 16<br>";
        echo "Telp 732746238<br><br>";

        echo "<b>Program Penghitung Besaran Angsuran Hutang</b><br>";
        echo "Besaran <u>Pinjaman</u> : Rp." . number_format($this->pinjaman, 0, ',', '.') . "<br>";
        echo "Masukan Besaran Bunga (%) : " . $this->bunga . "<br>";
        echo "Lama Angsuran (bulan) : " . $this->lama . "<br><br>";

        for ($i = 1; $i <= $this->lama; $i++) {
            $sisaPinjaman = $this->pinjaman - ($pokokCicilan * ($i - 1));
            $bungaBulanIni = $sisaPinjaman * ($this->bunga / 100);
            $totalAngsuran = $pokokCicilan + $bungaBulanIni;

            echo "Angsuran " . $this->angkaKeTeks($i) . " : ";
            echo number_format($pokokCicilan, 0, ',', '.') . " + " . number_format($bungaBulanIni, 0, ',', '.') . 
                 " = " . number_format($totalAngsuran, 0, ',', '.') . "<br>";
        }
    }

    // Fungsi bantu: ubah angka ke teks (pertama, kedua, dst)
    private function angkaKeTeks($angka) {
        $teks = ["pertama", "kedua", "ketiga", "keempat", "kelima", "keenam", "ketujuh", "kedelapan", "kesembilan", "kesepuluh"];
        return isset($teks[$angka - 1]) ? $teks[$angka - 1] : "ke-$angka";
    }
}

// Buat objek
$angsuran = new ProgramAngsuran();
$angsuran->setPinjaman(1000000);
$angsuran->setBunga(10);
$angsuran->setLama(5);

// Cetak hasil
$angsuran->hitungAngsuran();
?>
