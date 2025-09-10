<?php
for ($i = 1; $i < 5; $i++) {
    for ($j = $i; $j <= 5; $j++) {
        echo "&nbsp;"; // mencetak spasi (dengan HTML entity)
    }
    for ($j = 1; $j <= $i; $j++) {
        echo " * "; // mencetak bintang
    }
    echo '<br />';
}
?>
