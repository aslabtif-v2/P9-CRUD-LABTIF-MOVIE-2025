<?php
require_once '../movie.php'; // sesuaikan path

$movieObj = new Movie();

// Pastikan ada parameter id di URL
if (isset($_GET['id'])) {
    // mengubah id dari string menjadi int
    $id = intval($_GET['id']);

    // Jalankan penghapusan
    if ($movieObj->deleteMovie($id)) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.location='index.php';
              </script>";
    }

} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='index.php';
          </script>";
}
?>
