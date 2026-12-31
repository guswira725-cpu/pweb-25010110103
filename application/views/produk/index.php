<h1>Katalog Produk Olahraga</h1>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($produk)): ?>
            <?php foreach ($produk as $item): ?>
                <tr>
                    <td><?= html_escape($item->kode_produk) ?></td>
                    <td><?= html_escape($item->nama_produk) ?></td>
                    <td><?= html_escape($item->kategori) ?></td>
                    <td><?= rupiah($item->harga) ?></td>
                    <td><?= (int) $item->stok ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Belum ada data produk.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>