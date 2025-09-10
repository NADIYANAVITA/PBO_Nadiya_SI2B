<?php
// Class Mahasiswa
class Mahasiswa {
    private $nama;
    private $kelas;
    private $matkul;
    private $nilai;

    // Setter methods
    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function setKelas($kelas) {
        $this->kelas = $kelas;
    }

    public function setMatkul($matkul) {
        $this->matkul = $matkul;
    }

    public function setNilai($nilai) {
        $this->nilai = $nilai;
    }

    // Getter methods
    public function getNama() {
        return $this->nama;
    }

    public function getKelas() {
        return $this->kelas;
    }

    public function getMatkul() {
        return $this->matkul;
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function getStatusLulus() {
        return ($this->nilai >= 70) ? "Lulus Kuis" : "Tidak Lulus Kuis";
    }
}

// Array data mahasiswa
$dataMahasiswa = [
    [
        "nama" => "Aditya",
        "kelas" => "SI 2",
        "matkul" => "Pemrograman Berorientasi Objek",
        "nilai" => 80
    ],
    [
        "nama" => "Shinta",
        "kelas" => "SI 2",
        "matkul" => "Pemrograman Berorientasi Objek",
        "nilai" => 75
    ],
    [
        "nama" => "Ineu",
        "kelas" => "SI 2",
        "matkul" => "Pemrograman Berorientasi Objek",
        "nilai" => 55
    ]
];

// Perulangan untuk menampilkan data
foreach ($dataMahasiswa as $data) {
    $mhs = new Mahasiswa();
    $mhs->setNama($data['nama']);
    $mhs->setKelas($data['kelas']);
    $mhs->setMatkul($data['matkul']);
    $mhs->setNilai($data['nilai']);

    // Output
    echo "<hr>";
    echo "Nama : " . $mhs->getNama() . "<br>";
    echo "Kelas : " . $mhs->getKelas() . "<br>";
    echo "Mata Kuliah : " . $mhs->getMatkul() . "<br>";
    echo "Nilai : " . $mhs->getNilai() . "<br>";
    echo $mhs->getStatusLulus() . "<br>";
}
?>
