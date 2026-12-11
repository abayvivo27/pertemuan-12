<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Buku;
use InvalidArgumentException;
use Throwable;

class BukuController
{
    private Buku $model;

    public function __construct()
    {
        $this->model = new Buku();
    }

    public function index(): void
    {
        $editItem = null;
        if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
            $editItem = $this->model->find((int) $_GET['edit']);
        }

        $flashStatus = isset($_GET['status']) ? (string) $_GET['status'] : '';
        $flashError = isset($_GET['error']) ? (string) $_GET['error'] : '';

        $this->render('buku/index', [
            'title' => 'Kelola Data Buku (MVC)',
            'daftarBuku' => $this->model->all(),
            'editItem' => $editItem,
            'flashStatus' => $flashStatus,
            'flashError' => $flashError,
        ]);
    }

    public function store(): void
    {
        try {
            $data = $this->validatedInput($_POST);
            $this->model->insert($data);
            $this->redirect('/buku?status=' . urlencode('Data buku berhasil ditambahkan.'));
        } catch (Throwable $e) {
            $this->redirect('/buku?error=' . urlencode($e->getMessage()));
        }
    }

    public function update(): void
    {
        try {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('ID buku tidak valid.');
            }

            $data = $this->validatedInput($_POST);
            $this->model->update($id, $data);
            $this->redirect('/buku?status=' . urlencode('Data buku berhasil diperbarui.'));
        } catch (Throwable $e) {
            $this->redirect('/buku?error=' . urlencode($e->getMessage()));
        }
    }

    public function destroy(): void
    {
        try {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('ID buku tidak valid.');
            }

            $this->model->delete($id);
            $this->redirect('/buku?status=' . urlencode('Data buku berhasil dihapus.'));
        } catch (Throwable $e) {
            $this->redirect('/buku?error=' . urlencode($e->getMessage()));
        }
    }

    /**
     * @param array<string, mixed> $input
     * @return array{kode: string, judul: string, penulis: string, tahun_terbit: int, stok: int}
     */
    private function validatedInput(array $input): array
    {
        $kode = trim((string) ($input['kode'] ?? ''));
        $judul = trim((string) ($input['judul'] ?? ''));
        $penulis = trim((string) ($input['penulis'] ?? ''));
        $tahunTerbit = (int) ($input['tahun_terbit'] ?? date('Y'));
        $stok = (int) ($input['stok'] ?? 0);

        if ($kode === '' || $judul === '' || $penulis === '') {
            throw new InvalidArgumentException('Kode, judul, dan penulis wajib diisi.');
        }

        return [
            'kode' => $kode,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun_terbit' => $tahunTerbit,
            'stok' => max(0, $stok),
        ];
    }

    private function redirect(string $location): void
    {
        header('Location: ' . $location);
        exit;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        require_once __DIR__ . '/../Views/layout.php';
    }
}
