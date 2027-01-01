<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $is_edit = isset($produk); ?>
<h2><?= html_escape($title); ?></h2>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger">
        <?= validation_errors(); ?>
    </div>
<?php endif; ?>

<form action="<?= $is_edit ? site_url('produk/edit/' . $produk->id) : site_url('produk/create'); ?>" method="post">
    <div>
        <label for="kode_produk">Kode Produk</label><br>
        <input type="text" id="kode_produk" name="kode_produk" maxlength="20" required
               value="<?= set_value('kode_produk', $is_edit ? $produk->kode_produk : ''); ?>">
    </div>

    <div>
        <label for="nama_produk">Nama Produk</label><br>
        <input type="text" id="nama_produk" name="nama_produk" maxlength="120" required
               value="<?= set_value('nama_produk', $is_edit ? $produk->nama_produk : ''); ?>">
    </div>

    <div>
        <label for="kategori">Kategori</label><br>
        <input type="text" id="kategori" name="kategori" maxlength="60" required
               value="<?= set_value('kategori', $is_edit ? $produk->kategori : ''); ?>">
    </div>

    <div>
        <label for="harga">Harga</label><br>
        <input type="number" step="0.01" min="0" id="harga" name="harga" required
               value="<?= set_value('harga', $is_edit ? $produk->harga : '0'); ?>">
    </div>

    <div>
        <label for="stok">Stok</label><br>
        <input type="number" min="0" id="stok" name="stok" required
               value="<?= set_value('stok', $is_edit ? $produk->stok : '0'); ?>">
    </div>

    <div>
        <label for="deskripsi">Deskripsi</label><br>
        <textarea id="deskripsi" name="deskripsi" rows="4"><?= set_value('deskripsi', $is_edit ? $produk->deskripsi : ''); ?></textarea>
    </div>

    <br>
    <button type="submit"><?= $is_edit ? 'Simpan Perubahan' : 'Simpan Produk'; ?></button>
    <a href="<?= site_url('produk'); ?>">Kembali</a>
</form>