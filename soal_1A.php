<?php
if (isset($_POST['submit1'])) {
    // ====== FORM KEDUA ======
    $rows = $_POST['rows'];
    $cols = $_POST['cols'];

    echo "<h2>Form Kedua</h2>";
    echo "<form method='post'>";
    echo "<table border='0' cellpadding='8'>";

    for ($i = 1; $i <= $rows; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $cols; $j++) {
            echo "<td>";
            echo "<label>$i.$j: </label>";
            echo "<input type='text' name='cell[$i][$j]' style='width:80px;'>";
            echo "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    echo "<br>";
    echo "<input type='hidden' name='rows' value='$rows'>";
    echo "<input type='hidden' name='cols' value='$cols'>";
    echo "<button type='submit' name='submit2'>SUBMIT</button>";
    echo "</form>";

} elseif (isset($_POST['submit2'])) {
    // ====== HASIL OUTPUT ======
    echo "<h2>Hasil Input</h2>";
    echo "<div style='font-family: monospace; font-size: 16px;'>";
    foreach ($_POST['cell'] as $i => $cols) {
        foreach ($cols as $j => $val) {
            echo "$i.$j : $val <br>";
        }
    }
    echo "</div>";

} else {
    // ====== FORM AWAL ======
    ?>
    <h2>Form Awal</h2>
    <form method="post">
        <div style="margin-bottom:15px;">
            <label>Inputkan Jumlah Baris:</label>
            <input type="number" name="rows" required> 
        </div>

        <div style="margin-bottom:15px;">
            <label>Inputkan Jumlah Kolom:</label>
            <input type="number" name="cols" required> 
        </div>

        <button type="submit" name="submit1">SUBMIT</button>
    </form>
    <?php
}
?>
