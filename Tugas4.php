<?php
class BangunRuang {
    private $nama, $sisi, $jari, $tinggi, $volume;

    public function setData($n, $s, $j, $t) {
        $this->nama = strtolower($n);
        $this->sisi = $s;
        $this->jari = $j;
        $this->tinggi = $t;
    }

    public function hitungVolume() {
        if ($this->nama == 'bola') {
            $this->volume = (4/3) * 3.14 * pow($this->jari, 3);
        } elseif ($this->nama == 'kerucut') {
            $this->volume = (1/3) * 3.14 * pow($this->jari, 2) * $this->tinggi;
        } elseif ($this->nama == 'limas segi empat') {
            $this->volume = (1/3) * pow($this->sisi, 2) * $this->tinggi;
        } elseif ($this->nama == 'kubus') {
            $this->volume = pow($this->sisi, 3);
        } elseif ($this->nama == 'tabung') {
            $this->volume = 3.14 * pow($this->jari, 2) * $this->tinggi;
        } else {
            $this->volume = 0;
        }
    }

    public function getData() {
        return [
            $this->nama,
            $this->sisi,
            $this->jari,
            $this->tinggi,
            round($this->volume, 2)
        ];
    }
}

$data = [
    ['Bola', 0, 7, 0],
    ['Kerucut', 0, 14, 10],
    ['Limas Segi Empat', 8, 0, 24],
    ['Kubus', 30, 0, 0],
    ['Tabung', 0, 7, 10]
];

echo "<h2>Volume Bangun Ruang</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Jenis</th><th>Sisi</th><th>Jari-jari</th><th>Tinggi</th><th>Volume</th></tr>";

foreach ($data as $d) {
    $bangun = new BangunRuang();
    $bangun->setData($d[0], $d[1], $d[2], $d[3]);
    $bangun->hitungVolume();
    $row = $bangun->getData();
    echo "<tr>";
    echo "<td>" . ucfirst($row[0]) . "</td><td>$row[1]</td><td>$row[2]</td><td>$row[3]</td><td>$row[4]</td>";
    echo "</tr>";
}

echo "</table>";
?>
