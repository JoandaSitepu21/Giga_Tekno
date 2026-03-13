<!DOCTYPE html>
<html>

<head>
    <title>Cetak Barang Masuk</title>
</head>
<style>
    table {
        font-family: Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #ddd;
        padding: 8px;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #ddd;
    }

    th {
        padding-top: 12px;
        padding-bottom: 12px;
        text-align: left;
        background-color: #04AA6D;
        color: white;
    }

    .tb1 {
        width: 10px;
        text-align: center;
    }

    .tb2 {
        width: 50px;
        text-align: center;
    }

    .tb3 {
        width: 120px;
        text-align: center;
    }

    .tb4 {
        width: 150px;
        text-align: center;
    }

    .tb6 {
        width: 200px;
        text-align: center;
    }

    .barang_img {
        width: 120px;
        height: auto;
        margin: auto;
    }

    .kop-surat {
        width: 100%;
        border-bottom: 1px solid #000;
        padding-bottom: 10px;
        display: flex;
        align-items: center;
        text-align: center;
    }

    .logo {
        width: 15%;
        padding-right: 10px;
    }

    .logo img {
        width: 80px;
        height: auto;
    }

    .isi-kop {
        width: 100%;
    }

    .nama-usaha {
        font-size: 20pt;
        font-weight: bold;
        text-transform: uppercase;
        margin: 0;

    }

    .jenis-usaha {
        font-size: 16pt;
        font-weight: bold;
        text-transform: uppercase;
        margin: 0;
        text-decoration: underline;

    }

    .isi {
        font-size: 13pt;
        font-weight: bold;
        text-transform: uppercase;
        margin: 0;
        margin-top: 10px;
        margin-bottom: 5px;

    }

    .alamat-usaha {
        font-size: 11pt;
        margin: 0;
    }
</style>

<body>
    <div class="kop-surat">
        <div class="isi-kop">
            <h2 class="nama-usaha">GIGATEK</h2>
            <h3 class="jenis-usaha">ELEKTRONIK STORE</h3>
            <h4 class="isi">Laporan Stok Barang</h2>
        </div>
    </div>
    <table>
        <tr>
            <th class="tb1">No</th>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Sub Kategori</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Foto barang</th>
        </tr>
        <?php $no = 1;
        foreach ($data as $z): ?>
            <tr>
                <td class="tb1"><?= $no++; ?></td>
                <td><?= $z->barang_kode; ?></td>
                <td><?= $z->barang_nama; ?></td>
                <td><?= $z->kategori_nama; ?></td>
                <td><?= $z->subkategori_nama; ?></td>
                <td><?= $z->barang_harga; ?></td>
                <td><?php if ($z->barang_jumlah <= '10'): ?>
                        <span class="bg-orange">

                            <?= $z->barang_jumlah; ?> <?= $z->satuan_nama; ?></span>
                    <?php else: ?>
                        <?= $z->barang_jumlah; ?> <?= $z->satuan_nama; ?>
                    <?php endif; ?>
                </td>
                <?php if (empty($z->barang_foto)): ?>
                    <td><img src="<?php echo base_url() . 'template/images/barang/kosong.png'; ?>" class="barang_img"></td>
                <?php else: ?>
                    <td><img src="<?php echo base_url(); ?>template/images/barang/<?= $z->barang_foto; ?>" class="barang_img"></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>