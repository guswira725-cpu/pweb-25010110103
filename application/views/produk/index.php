<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<h2><?= html_escape($title); ?></h2>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= html_escape($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>

<p>
    <a href="<?= site_url('produk/create'); ?>">+ Tambah Produk</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($produk)): ?>
            <?php foreach ($produk as $row): ?>
                <tr>
                    <td><?= html_escape($row->kode_produk); ?></td>
                    <td><?= html_escape($row->nama_produk); ?></td>
                    <td><?= html_escape($row->kategori); ?></td>
                    <td><?= rupiah($row->harga); ?></td>
                    <td><?= (int) $row->stok; ?></td>
                    <td><?= html_escape($row->deskripsi); ?></td>
                    <td>
                        <a href="<?= site_url('produk/edit/' . $row->id); ?>">Edit</a>
                        <form action="<?= site_url('produk/delete/' . $row->id); ?>" method="post" style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada data produk.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>