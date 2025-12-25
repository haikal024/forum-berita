<?php
include 'config/database.php';
echo "<!-- DEBUG: Database loaded -->\n";

$sql = "SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC";
echo "<!-- Query: $sql -->\n";

$result = $conn->query($sql);
echo "<!-- Result type: " . gettype($result) . " -->\n";

if ($result === false) {
    echo "ERROR: " . htmlspecialchars($conn->error);
} elseif ($result->num_rows > 0) {
    echo "Found " . $result->num_rows . " rows\n";
    while ($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No rows found";
}
?>
