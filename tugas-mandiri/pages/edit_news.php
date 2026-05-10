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

$query = mysqli_query($conn,"
SELECT * FROM news
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];

    if($_FILES['image']['name'] != ''){

        $gambar = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,"assets/uploads/".$gambar);

        mysqli_query($conn,"
        UPDATE news
        SET
        title='$title',
        content='$content',
        author='$author',
        image='$gambar'
        WHERE id='$id'
        ");

    }else{

        mysqli_query($conn,"
        UPDATE news
        SET
        title='$title',
        content='$content',
        author='$author'
        WHERE id='$id'
        ");
    }

    echo "
    <script>
        alert('News berhasil diupdate');
        window.location='index.php?page=news';
    </script>
    ";
}
?>

<div class="card card-custom p-4">

    <h3>Edit News</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Title</label>

            <input type="text"
            name="title"
            class="form-control"
            value="<?= $data['title']; ?>">
        </div>

        <div class="mb-3">
            <label>Content</label>

            <textarea name="content"
            rows="5"
            class="form-control"><?= $data['content']; ?></textarea>
        </div>

        <div class="mb-3">
            <label>Author</label>

            <input type="text"
            name="author"
            class="form-control"
            value="<?= $data['author']; ?>">
        </div>

        <div class="mb-3">

            <img src="assets/uploads/<?= $data['image']; ?>"
            width="120"
            class="mb-3">

            <input type="file"
            name="image"
            class="form-control">
        </div>

        <button name="submit"
        class="btn btn-primary">
            Update
        </button>

    </form>

</div>