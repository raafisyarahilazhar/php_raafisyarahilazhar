<?php

$jml = $_GET['jml'];
echo "<table border=1>\n";
for ($a = $jml; $a > 0; $a--)
{
    $total = 0;
    for ($i = 1; $i <= $a; $i++) {
        $total += $i;
    }
    echo "<tr>\n";
    echo "<td colspan='$a'>TOTAL: $total</td>\n";
    echo "</tr>\n";
    
    echo "<tr>\n";
    for ($b = $a; $b > 0; $b--)
    {
        echo "<td>$b</td>";
    }
    echo "</tr>\n";
}
echo "</table>";

?>