<html>
<head>
  <title>Form Pesan Menu Makanan</title>
  <script>
    function updateHarga() {
      const menu = document.getElementById('menu').value;
      let harga = 0;

      if (menu === "Nasi Goreng") {
        harga = 20000;
      } else if (menu === "Ayam Penyet") {
        harga = 25000;
      } else if (menu === "Mie Ayam") {
        harga = 18000;
      }

      document.getElementById('harga').value = harga;
    }
  </script>
</head>
<body>
  <form action="proses_pesan.php" method="post">
    <h2>Form Pesan Menu Makanan</h2>
    Nama: <input type="text" name="nama" required><br><br>
    Menu:
    <select id="menu" name="menu" onchange="updateHarga()" required>
      <option value="">--Pilih Menu--</option>
      <option value="Nasi Goreng">Nasi Goreng</option>
      <option value="Ayam Penyet">Ayam Penyet</option>
      <option value="Mie Ayam">Mie Ayam</option>
    </select><br><br>
    Harga: <input type="text" id="harga" name="harga" readonly><br><br>
    Jumlah: <input type="number" name="jumlah" min="1" required><br><br>
    <input type="submit" value="Pesan">
  </form>
</body>
</html>
