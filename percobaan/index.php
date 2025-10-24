<?php
if (isset($_POST['submit_contact'])) {
  $nama = htmlspecialchars($_POST['nama_pengirim']);
  $pesan = htmlspecialchars($_POST['isi_pesan']);
}
?>

<!DOCTYPE html>
<html lang="en"></html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Warung- Geprek Mama</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="logo">Geprek Mama<span>.</span></div>
    <nav>
      <ul>
        <li><a href="#" data-page="home" class="active">Home</a></li>
        <li><a href="#" data-page="menu">Menu</a></li>
        <li><a href="#" data-page="gallery">Gallery</a></li>
        <li><a href="#" data-page="about">About</a></li>
        <li><a href="#" data-page="contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main class="main-content">
    
    <section id="home" class="page active">
      <div class="hero">
        <div class="hero-content">
          <h1>Warung Geprek <span>Mama</span></h1>
          <p>Merupakan salah satu ayam geprek terenak semalang raya</p>
        </div>
      </div>
    </section>

    <section id="menu" class="page">
      <div class="container">
        <h1>Menu</h1>
        <p class="subtitle">Rasa yang nikmat, dan autentik khas mama</p>

        <div class="menu-category">
          <h2>Makanan</h2>
          <div class="menu-item">
            <h3>Ayam Geprek pakai nasi</h3>
            <p>Ayam krispi lalu di geprek dengan sambal bawang, lalu di sajikan bersama nasi</p>
            <span class="price">12k</span>
          </div>
          <div class="menu-item">
            <h3>Ayam geprek Tanpa nasi</h3>
            <p>Ayam krispi lalu di geprek dengan sambal bawang, dan disajikan tanpa nasi</p>
            <span class="price">8k</span>
          </div>
        </div>

        <div class="menu-category">
          <h2>Drinks</h2>
          <div class="menu-item">
            <h3>Es Teh/Teh Hangat</h3>
            <p>teh yang nikmat dipadukan dengan ayam geprek yang autentik</p>
            <span class="price">3k / 4k</span>
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="page">
      <div class="container">
        <h1>Warung Geprek Mama since 2024.</h1>
        <p>Warung Geprek Mama adalah impian Ibu Siti, yang ingin menyajikan ayam geprek terenak di Semalang Raya.
           Bintang utama di sini adalah prosesnya yang otentik, seperti terlihat pada gambar.
           Ayam renyah disiapkan, tapi keajaiban terjadi pada ulekan batu. Dengan gerakan mantap, Ibu Siti menghancurkan cabai segar, bawang, dan ayam goreng hingga bumbu pedas nan nendang meresap sempurna ke dalam daging.
           Warung ini bukan sekadar menjual ayam, tapi juga konsistensi rasa yang diolah dengan cinta.
           Setiap geprek adalah perpaduan sempurna antara kriuk, pedas, dan gurih, disajikan dengan kehangatan khas rumahan.
           Warung Geprek Mama membuktikan bahwa kesederhanaan rasa bisa menjadi legenda.</p>
      </div>
    </section>

<section id="contact" class="page">
  <div class="container">
    <h1>Contact</h1>
    <p>Email: alfath@gmail.com</p>
    <p>Phone: (123) 456-7890</p>
    
    <form method="post" action="">
      <h2>Kirim Pesan</h2>
      <div>
        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama_pengirim" required><br><br>
      </div>
      <div>
        <label for="pesan">Pesan:</label><br>
        <textarea id="pesan" name="isi_pesan" rows="4" required></textarea><br><br>
      </div>
      <button type="submit" name="submit_contact">Kirim Pesan</button>
    </form>

    <?php
    // Cek apakah form sudah disubmit (tombol 'Kirim Pesan' telah ditekan)
    if (isset($_POST['submit_contact'])) {
        // Tangkap data yang dikirim melalui metode POST menggunakan array superglobal $_POST
        $nama = htmlspecialchars($_POST['nama_pengirim']); // htmlspecialchars untuk keamanan
        $pesan = htmlspecialchars($_POST['isi_pesan']);

        // Tampilkan data yang berhasil ditangkap
        echo '
        <div style="margin-top: 30px; padding: 20px; border: 1px solid #d35400; background-color: #fef5f0;">
          <h3>✅ Pesan Berhasil Diterima!</h3>
          <p><strong>Nama Anda:</strong> ' . $nama . '</p>
          <p><strong>Isi Pesan:</strong> ' . $pesan . '</p>
          <p style="color: #d35400; font-style: italic;">Data ini ditampilkan langsung dari POST PHP.</p>
        </div>
        ';
    }
    ?>
  </div>
</section>

  </main>

  <script src="script.js"></script>
</body>
</html>