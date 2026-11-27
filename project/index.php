<?php
/**
 * Front controller: memilih modul (kandidat / lowongan) lalu meneruskan
 * request ke Presenter yang sesuai. Index hanya "merakit" objek MVP.
 */
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';

require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

const DB_HOST = 'localhost';
const DB_NAME = 'mvp_kandidat_db';
const DB_USER = 'root';
const DB_PASS = '';

function postString(string $key): string {
    return isset($_POST[$key]) ? (string)$_POST[$key] : '';
}

function postInt(string $key): int {
    return isset($_POST[$key]) ? (int)$_POST[$key] : 0;
}

$module = $_POST['module'] ?? $_GET['module'] ?? 'kandidat';

if ($module === 'lowongan') {
    $model = new TabelLowongan(DB_HOST, DB_NAME, DB_USER, DB_PASS);
    $view = new ViewLowongan();
    $presenter = new PresenterLowongan($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = postString('action');

        if ($action === 'tambah') {
            $presenter->tambahLowongan(
                postString('judul'), postString('departemen'), postString('lokasi'),
                postInt('gajiBulanan'), postInt('kuota'), postString('status')
            );
        } elseif ($action === 'ubah') {
            $presenter->ubahLowongan(
                postInt('id'),
                postString('judul'), postString('departemen'), postString('lokasi'),
                postInt('gajiBulanan'), postInt('kuota'), postString('status')
            );
        } elseif ($action === 'hapus') {
            $presenter->hapusLowongan(postInt('id'));
        }

        header('Location: index.php?module=lowongan');
        exit();
    }

    $screen = $_GET['screen'] ?? 'list';
    if ($screen === 'add') {
        echo $presenter->tampilkanFormLowongan();
    } elseif ($screen === 'edit' && isset($_GET['id'])) {
        echo $presenter->tampilkanFormLowongan((int)$_GET['id']);
    } else {
        echo $presenter->tampilkanLowongan();
    }
    exit();
}

// ---- Modul default: Kandidat ----
$model = new TabelKandidat(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$view = new ViewKandidat();
$presenter = new PresenterKandidat($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = postString('action');

    if ($action === 'tambah') {
        $presenter->tambahKandidat(
            postString('nama'), postString('posisi'), postString('domisili'),
            postInt('skorTes'), postInt('pengalamanTahun')
        );
    } elseif ($action === 'ubah') {
        $presenter->ubahKandidat(
            postInt('id'),
            postString('nama'), postString('posisi'), postString('domisili'),
            postInt('skorTes'), postInt('pengalamanTahun')
        );
    } elseif ($action === 'hapus') {
        $presenter->hapusKandidat(postInt('id'));
    }

    header('Location: index.php');
    exit();
}

$screen = $_GET['screen'] ?? 'list';
if ($screen === 'add') {
    echo $presenter->tampilkanFormKandidat();
} elseif ($screen === 'edit' && isset($_GET['id'])) {
    echo $presenter->tampilkanFormKandidat((int)$_GET['id']);
} else {
    echo $presenter->tampilkanKandidat();
}
?>
