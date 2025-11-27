<h1>List Data Buku Tamu</h1>

            <table class="table">
            <!-- index.php bagian tabel -->
            <thead>
                <tr>
                    <th scope="col">NO</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Timestamp</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                  <?php 
                  require 'koneksi.php';
                  $tampil = $koneksi->query("SELECT * FROM tamu");
                  $no = 1;
                  while($data = mysqli_fetch_assoc($tampil)) {
                  ?>
                  <tr>
                      <th scope="row"><?= $no++ ?></th>
                      <td><?= $data['nama'] ?></td>
                      <td><?= $data['email'] ?></td>
                      <td><?= $data['komentar'] ?></td>
                      <td><?= $data['date_created'] ?></td>
                      <td>
                          <div class="d-flex flex-row gap-2">
                              <a href="index.php?id=<?= $data['id'] ?>&page=edit" class="btn btn-warning btn-sm">Edit</a>
                              <a href="proses.php?delete=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Delete</a>
                      </td>
                    </tr>
                  <?php } ?>
              </tbody>
        </table>
        <a href="index.php?page=create" class="btn btn-success mb-3">Tambah Tamu</a>
      