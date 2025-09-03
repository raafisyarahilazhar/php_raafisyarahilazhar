<!DOCTYPE html>
<html>
<head>
    <title>Form Sederhana</title>
</head>
<body>

<?php

if (isset($_POST['hobi'])) {
    echo "<h3>Hasil Anda:</h3>";
    echo "Nama: " . $_POST['nama'] . "<br>";
    echo "Umur: " . $_POST['umur'] . "<br>";
    echo "Hobi: " . $_POST['hobi'] . "<br><br>";
    echo '<a href="">Ulangi</a>';

} elseif (isset($_POST['umur'])) {
    ?>
    <form method="POST">
        <input type="hidden" name="nama" value="<?php echo $_POST['nama']; ?>">
        <input type="hidden" name="umur" value="<?php echo $_POST['umur']; ?>">
        
        Hobi Anda: <input name="hobi">
        <input type="submit" value="Submit">
    </form>
    <?php


} elseif (isset($_POST['nama'])) {
    ?>
    <form method="POST">
        <input type="hidden" name="nama" value="<?php echo $_POST['nama']; ?>">

        Umur Anda: <input name="umur">
        <input type="submit" value="Submit">
    </form>
    <?php


} else {
    ?>
    <form method="POST">
        Nama Anda: <input name="nama">
        <input type="submit" value="Submit">
    </form>
    <?php
}
?>

</body>
</html>