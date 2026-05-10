<?php

if($_SESSION['level'] != 'admin'){

    echo "
    <script>
        alert('Akses ditolak');
        window.location='index.php';
    </script>
    ";

    exit;
}

?>

<?php include "config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM news
WHERE id='$id'
");

echo "
<script>
    alert('News berhasil dihapus');
    window.location='index.php?page=news';
</script>
";
?>