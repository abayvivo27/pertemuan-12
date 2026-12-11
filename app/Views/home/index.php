<?php

declare(strict_types=1);

/** @var int $totalBuku */
?>
<h1>Pola MVC Sederhana Berbasis OOP</h1>
<p>Aplikasi ini menggunakan struktur <strong>Router</strong>, <strong>Controller</strong>, <strong>Model</strong>, dan <strong>View</strong> dengan PDO.</p>
<p>Total data buku tersimpan saat ini: <strong><?= htmlspecialchars((string) $totalBuku, ENT_QUOTES, 'UTF-8') ?></strong> judul.</p>
<p><a href="/buku">Buka Halaman CRUD Buku &rarr;</a></p>
