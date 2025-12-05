<?php
ob_start(); // Menyalakan output buffering agar bisa menggunakan header() meskipun sudah ada output HTML
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Application Form</title>
    <style>
      /* --- CSS untuk tampilan form --- */
      body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
          Helvetica, Arial, sans-serif;
        line-height: 1.5;
        color: #e5e7eb;
        background-color: #111;
        margin: 0;
        padding: 20px;
      }

      .container {
        max-width: 800px;
        margin: 0 auto;
      }

      .back-btn {
        display: inline-block;
        color: #3b82f6;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 20px;
        padding: 8px 0;
      }

      .back-btn:hover {
        text-decoration: underline;
      }

      .card {
        background-color: #1e1e1e;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        padding: 25px;
        box-sizing: border-box;
      }

      .form-title {
        font-size: 18px;
        font-weight: 600;
        color: #f9fafb;
        margin-bottom: 20px;
      }

      .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        margin-bottom: 20px;
      }

      @media (min-width: 640px) {
        .form-grid {
          grid-template-columns: 1fr 3fr;
          gap: 24px;
        }
      }

      .form-label {
        font-size: 14px;
        font-weight: 500;
        color: #9ca3af;
        margin-top: 10px;
      }

      .form-input {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid #333;
        border-radius: 6px;
        background-color: #252525;
        color: #f9fafb;
        box-sizing: border-box;
      }

      .form-input:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
      }

      .form-textarea {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid #333;
        border-radius: 6px;
        background-color: #252525;
        color: #f9fafb;
        min-height: 120px;
        resize: vertical;
        box-sizing: border-box;
      }

      .form-textarea:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
      }

      .file-input {
        width: 100%;
        padding: 8px 0;
        font-size: 14px;
        color: #9ca3af;
        box-sizing: border-box;
      }

      .file-input::-webkit-file-upload-button {
        background-color: #333;
        color: #f9fafb;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        margin-right: 16px;
        cursor: pointer;
      }

      .submit-btn {
        width: 100%;
        padding: 12px 16px;
        background-color: #2563eb;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        margin-top: 10px;
        transition: background-color 0.2s;
      }

      .submit-btn:hover {
        background-color: #1d4ed8;
      }

      .input-group {
        margin-bottom: 16px;
        width: 100%;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <a href="index.php" class="back-btn">← Back</a>

      <?php
        require_once '../movie.php'; // Memanggil file yang berisi class Movie untuk operasi database
        $movie = new Movie(); // Membuat objek Movie agar bisa panggil method-nya
        $datas = $movie->getMovieById($_GET['id']); // Mengambil data movie berdasarkan id dari URL
        foreach ($datas as $data) { // Melakukan perulangan (meski datanya hanya satu baris)
      ?>

      <!-- CARD FORM -->
      <div class="card">
        <form method="POST" enctype="multipart/form-data"> <!-- Form edit data dengan upload file -->
          <h2 class="form-title">Add Movie</h2>

          <!-- Input Title -->
          <div class="form-grid">
            <label for="Title" class="form-label">Title</label>
            <div class="input-group">
              <!-- Menampilkan nilai title dari database -->
              <input id="Title" type="text" class="form-input" name="title" required value="<?= "$data[title]" ?>" />
            </div>
          </div>

          <!-- Input Genre -->
          <div class="form-grid">
            <label for="genre" class="form-label">Genre</label>
            <div class="input-group">
              <input id="genre" type="text" class="form-input" name="genre" required value="<?= "$data[genre]" ?>"/>
            </div>
          </div>

          <!-- Input Cover -->
          <div class="form-grid">
            <label for="cover" class="form-label">Cover</label>
            <div class="input-group">
              <!-- Input untuk memilih file gambar baru -->
              <input type="file" id="cover" class="file-input" accept="image/png, image/jpg, image/jpeg" name="cover" />
              <!-- Input tersembunyi untuk menyimpan nama file lama -->
              <input type="hidden" name="cover_old" value="<?= $data['cover']; ?>">
            </div>
          </div>

          <!-- Input Description -->
          <div class="form-grid">
            <label for="description" class="form-label">Description</label>
            <div class="input-group">
              <!-- Textarea untuk deskripsi film -->
              <textarea id="description" class="form-textarea" placeholder="Add a description for the movie." name="description" required><?=$data['description'] ?></textarea>
            </div>
          </div>

          <!-- Tombol Submit -->
          <button type="submit" name="submit" class="submit-btn">Submit Movie</button>
        </form>
      </div> <!-- end card -->
    </div> <!-- end container -->

    <?php
        } // akhir foreach

        // Jika form dikirim (method POST)
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_GET['id']; // Ambil ID dari URL

            // Cek apakah user mengupload file baru
            if(!empty($_FILES['cover']['name'])) {
                $cover = $_FILES['cover']['name']; // Nama file baru

                // Tentukan lokasi penyimpanan gambar di folder images
                $path = "../images/" . basename($cover);

                // Pindahkan file yang diupload ke folder tujuan
                move_uploaded_file($_FILES['cover']['tmp_name'], $path);
            } else {
                // Jika tidak ada file baru, gunakan file lama
                $cover = $_POST['cover_old'];
            }

            // Panggil fungsi updateMovie untuk memperbarui data di database
            $movie->updateMovie($id, [
                'title' => $_POST['title'], // Ambil input title dari form
                'genre' => $_POST['genre'], // Ambil input genre dari form
                'description' => $_POST['description'], // Ambil input deskripsi
                'cover' => $cover // Simpan nama file cover baru/lama
            ]);

            // Setelah update, halaman akan di-refresh dan kembali ke index.php
            header('Refresh:0; url=index.php');
        }
    ?>
  </body>
</html>
