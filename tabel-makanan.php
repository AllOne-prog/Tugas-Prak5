<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Makanan Khas Sulawesi Selatan</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header>
        Makanan Khas
    </header>

    <div class="container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="tabel-makanan.php">Makanan Khas</a></li>
                    <li><a href="#">Objek Wisata</a></li>
                    <li><a href="#">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <section class="content">
            <h1>Daftar Makanan Khas Sulawesi Selatan</h1>
            <form id="food-form">
                <h2>Tambah Makanan Khas</h2>
                <label for="food-name">Nama Makanan:</label>
                <input type="text" id="food-name" name="food-name" placeholder="Masukkan nama makanan...">

                <label for="food-desc">Deskripsi Makanan:</label>
                <input type="text" id="food-desc" name="food-desc" placeholder="Masukkan deskripsi makanan...">

                <label for="food-image">Gambar Makanan:</label>
                <input type="file" id="food-image" name="food-image">
            <div class="add-button">
                <button onclick="location.href='tambah-makanan.html'">Tambah</button>
            </div>
            </form>

            <table id="food-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Makanan</th>
                        <th>Gambar</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Coto Makassar</td>
                        <td><img src="Cotto_Makassar.jpg" alt="Coto Makassar" width="100"></td>
                        <td>Hidangan sup tradisional khas Makassar, terbuat dari daging sapi dan rempah khas.</td>
                        <td>
                             <button class="edit-btn" onclick="editRow(this)">Edit</button>
                             <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Pallu basa</td>
                        <td><img src="PalluBasa.jpg"Pallubasa" width="100"></td>
                        <td>Makanan khas Makassar, mirip dengan Coto Makassar namun dengan tambahan kelapa parut.</td>
                        <td>
                             <button class="edit-btn" onclick="editRow(this)">Edit</button>
                             <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Pisang Ijo</td>
                        <td><img src="es_pisang_ijo1.jpg" alt="Pisang Ijo" width="100"></td>
                        <td>Hidangan penutup berbahan dasar pisang yang dibalut dengan adonan tepung berwarna hijau.</td>
                        <td>
                             <button class="edit-btn" onclick="editRow(this)">Edit</button>
                             <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>
    <script>
  let editingRow = null;
  const foodForm = document.getElementById('food-form');
  const foodTable = document.getElementById('food-table').getElementsByTagName('tbody')[0];

  foodForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const foodName = document.getElementById('food-name').value;
    const foodDesc = document.getElementById('food-desc').value;
    const foodImage = document.getElementById('food-image').files[0];

    if (editingRow) {
      setTimeout(() => { editingRow = null; }, 100);
    } else {
      if (foodName && foodDesc) {
        const newRow = foodTable.insertRow();
        const cellNo = newRow.insertCell(0);
        const cellName = newRow.insertCell(1);
        const cellImage = newRow.insertCell(2);
        const cellDesc = newRow.insertCell(3);
        const cellAction = newRow.insertCell(4);

        cellNo.textContent = foodTable.rows.length;
        cellName.textContent = foodName;

        const reader = new FileReader();
        reader.onload = function (e) {
          cellImage.innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
        };
        reader.readAsDataURL(foodImage);

        cellDesc.textContent = foodDesc;
        cellAction.innerHTML = `
          <button class="edit-btn" onclick="editRow(this)">Edit</button>
          <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
        `;

        foodForm.reset();
      } else {
        alert("Nama dan Deskripsi harus diisi.");
      }
    }
  });

  function deleteRow(button) {
    const row = button.parentElement.parentElement;
    row.parentElement.removeChild(row);

    const rows = document.getElementById('food-table').getElementsByTagName('tbody')[0].rows;
    for (let i = 0; i < rows.length; i++) {
      rows[i].cells[0].textContent = i + 1;
    }
  }
</script>
</body>
</html>
