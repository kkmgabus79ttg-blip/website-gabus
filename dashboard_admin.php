<?php 
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>File Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Manajemen File</h2>
<a href="logout.php" class="btn btn-danger mb-3">Logout</a>


    <!-- Form Upload -->
    <form action="upload.php" method="post" enctype="multipart/form-data" class="mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="file" name="file" class="form-control" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="description" placeholder="Deskripsi" class="form-control">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100" type="submit">Upload</button>
            </div>
        </div>
    </form>

    <!-- Table Files -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama File</th>
                <th>Tipe</th>
                <th>Deskripsi</th>
                <th>Waktu Upload</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM files ORDER BY uploaded_at DESC");
        $no = 1;
        while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>".$no++."</td>
        <td><a href='".$row['filepath']."' target='_blank'>".$row['filename']."</a></td>
        <td>".$row['filetype']."</td>
        <td>".$row['description']."</td>
        <td>".$row['uploaded_at']."</td>
        <td>
            <a href='update.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
            <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Hapus file?')\">Hapus</a>
        </td>
    </tr>";
}

        ?>
        </tbody>
    </table>

    <!-- Chart -->
    <div class="mt-5">
        <h4>Statistik Tipe File</h4>
        <canvas id="fileChart"></canvas>
    </div>
</div>

<script>
async function loadChart() {
    const response = await fetch('get_chart_data.php');
    const data = await response.json();
    const ctx = document.getElementById('fileChart').getContext('2d');

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.labels,
            datasets: [{
                data: data.counts,
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8']
            }]
        }
    });
}
loadChart();
</script>
</body>
</html>