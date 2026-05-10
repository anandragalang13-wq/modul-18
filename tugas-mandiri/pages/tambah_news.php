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

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];

    $gambar = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file(
    $tmp,
    __DIR__ . "/../assets/uploads/" . $gambar
    );

    mysqli_query($conn,"
    INSERT INTO news(title,content,author,image)
    VALUES('$title','$content','$author','$gambar')
    ");

    echo "
    <script>
        alert('News berhasil ditambahkan');
        window.location='index.php?page=news';
    </script>
    ";
}
?>

<div class="card card-custom p-4">

    <h3 class="mb-4">Tambah News</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Title</label>

            <input type="text"
            name="title"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>Content</label>

            <textarea name="content"
            rows="5"
            class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Author</label>

            <input type="text"
            name="author"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>Image</label>

            <input type="file"
            name="image"
            class="form-control">
        </div>

        <button name="submit"
        class="btn btn-primary">
            Simpan
        </button>

    </form>

</div>