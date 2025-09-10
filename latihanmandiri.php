<?php
class Segitiga {
    private $baris;       // jumlah baris
    private $hasil = [];  // array untuk simpan hasil segitiga

    // Setter: isi nilai baris
    public function setBaris($nilai) {
        $this->baris = $nilai;
    }

    // Getter: ambil nilai baris
    public function getBaris() {
        return $this->baris;
    }

    // Buat segitiga kiri
    public function buatKiri() {
        for ($i = 1; $i <= $this->baris; $i++) {
            $barisBintang = "";
            for ($j = 1; $j <= $i; $j++) {
                $barisBintang .= "* ";
            }
            $this->hasil['kiri'][] = $barisBintang;
        }
    }

    // Buat segitiga kanan
    public function buatKanan() {
        for ($i = 1; $i <= $this->baris; $i++) {
            $spasi = str_repeat("&nbsp;&nbsp;", $this->baris - $i);
            $bintang = str_repeat("* ", $i);
            $this->hasil['kanan'][] = $spasi . $bintang;
        }
    }

    // Buat segitiga tengah
    public function buatTengah() {
        for ($i = 1; $i <= $this->baris; $i++) {
            $spasi = str_repeat("&nbsp;&nbsp;", $this->baris - $i);
            $bintang = str_repeat("*", 2 * $i - 1);
            $this->hasil['tengah'][] = $spasi . $bintang;
        }
    }

    // Tampilkan semua segitiga
    public function tampilkan() {
        foreach ($this->hasil as $jenis => $isi) {
            echo "<h3>Segitiga " . ucfirst($jenis) . "</h3>";
            foreach ($isi as $baris) {
                echo $baris . "<br>";
            }
        }
    }
}

// ------------------
// PAKAI KELASNYA:
$segitiga = new Segitiga();
$segitiga->setBaris(5);     // pakai SETTER

$segitiga->buatKiri();      // perulangan & array
$segitiga->buatKanan();
$segitiga->buatTengah();

$segitiga->tampilkan();     // tampilkan isi array
?>
