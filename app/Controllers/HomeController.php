<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Buku;

class HomeController
{
    public function index(): void
    {
        $bukuModel = new Buku();
        $totalBuku = count($bukuModel->all());

        $this->render('home/index', [
            'title' => 'Beranda MVC — Pertemuan 12',
            'totalBuku' => $totalBuku,
        ]);
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        require_once __DIR__ . '/../Views/layout.php';
    }
}
