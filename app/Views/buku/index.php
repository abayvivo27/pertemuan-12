<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $daftarBuku */
/** @var array<string, mixed>|null $editItem */
/** @var string $flashStatus */
/** @var string $flashError */
?>
<h2><?= $editItem !== null ? 'Ubah Data Buku' : 'Tambah &amp; Daftar Data Buku' ?></h2>

<?php if ($flashStatus !== ''): ?>
    <div class="alert-ok"><?= htmlspecialchars($flashStatus, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if ($flashError !== ''): ?>
    <div class="alert-err"><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="post" action="<?= $editItem !== null ? '/buku/update' : '/buku/store' ?>">
    <?php if ($editItem !== null): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $editItem['id'], ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="grid">
        <div>
            <label for="kode">Kode</label>
            <input type="text" id="kode" name="kode" required value="<?= htmlspecialchars((string) ($editItem['kode'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" required value="<?= htmlspecialchars((string) ($editItem['judul'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" required value="<?= htmlspecialchars((string) ($editItem['penulis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" required value="<?= htmlspecialchars((string) ($editItem['tahun_terbit'] ?? date('Y')), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required value="<?= htmlspecialchars((string) ($editItem['stok'] ?? 1), ENT_QUOTES, 'UTF-8') ?>">
        </div>
    </div>

    <button type="submit"><?= $editItem !== null ? 'Simpan Perubahan' : 'Tambah Data' ?></button>
    <?php if ($editItem !== null): ?>
        <a href="/buku"><button type="button" class="secondary">Batal</button></a>
    <?php endif; ?>
</form>

<table>
    <thead>
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($daftarBuku === []): ?>
        <tr><td colspan="7">Belum ada data buku.</td></tr>
    <?php else: ?>
        <?php foreach ($daftarBuku as $i => $buku): ?>
            <tr>
                <td><?= htmlspecialchars((string) ($i + 1), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $buku['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $buku['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $buku['penulis'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $buku['tahun_terbit'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $buku['stok'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="/buku?edit=<?= htmlspecialchars((string) $buku['id'], ENT_QUOTES, 'UTF-8') ?>">Ubah</a>
                    <form method="post" action="/buku/delete" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $buku['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
