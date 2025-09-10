<?php
for($a = 1; $a < 11; $a++) {          // Loop luar: dari 1 sampai 10
    for($b = 1; $b < 11; $b++) {      // Loop dalam: dari 1 sampai 10
        echo $b . ", ";               // Cetak nilai $b diikuti koma
    }
    echo "<br/>";                    // Pindah ke baris baru
}
?>
