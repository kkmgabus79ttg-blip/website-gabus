<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT filetype, COUNT(*) as total FROM files GROUP BY filetype");

$labels = [];
$counts = [];
while($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['filetype'];
    $counts[] = $row['total'];
}
echo json_encode(['labels' => $labels, 'counts' => $counts]);
?>
