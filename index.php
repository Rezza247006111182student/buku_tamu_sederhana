<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Modern</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Digital Guestbook</h1>
            <p>Silakan tinggalkan pesan atau kesan Anda di sini.</p>
        </header>

        <section class="card">
            <form action="submit.php" method="POST">
                <div>
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda..." required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" required>
                </div>
                <div>
                    <label for="pesan">Pesan</label>
                    <textarea id="pesan" name="pesan" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                </div>
                <button type="submit">Kirim Pesan</button>
            </form>
        </section>

        <section class="guest-list">
            <h2>Pesan Terbaru</h2>
            <?php
            $query = "SELECT * FROM guests ORDER BY created_at DESC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="guest-item">
                        <div class="guest-header">
                            <span class="guest-name"><?php echo htmlspecialchars($row['nama']); ?></span>
                            <span class="guest-date"><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></span>
                        </div>
                        <div class="guest-message"><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align:center; color:#888;'>Belum ada pesan. Jadilah yang pertama!</p>";
            }
            ?>
        </section>
    </div>

    <script>
        // Cek parameter status untuk notifikasi sederhana
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'success') {
            alert('Terima kasih! Pesan Anda telah terkirim.');
            // Bersihkan URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>