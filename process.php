<?php
// Pastikan library PHPWord sudah terinstall via composer
require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

// --- Fungsi Helper untuk Format Tanggal Indonesia ---
function tgl_indo($tanggal) {
    $bulan = array (
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    // Format: Tanggal Bulan Tahun (21 November 2025)
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}

// --- Fungsi Helper untuk Title Case (Capitalize Each Word) ---
function formatTitle($text) {
    // Ubah ke lowercase dulu, baru ucwords agar rapi
    return ucwords(strtolower(trim($text)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Ambil & Format Data Input
    $data = [
        'nama'                  => formatTitle($_POST['nama']),
        'nim'                   => strtoupper($_POST['nim']), // NIM biasanya huruf besar semua
        'jurusan'               => formatTitle($_POST['jurusan']),
        'nama_instansi'         => formatTitle($_POST['nama_instansi']),
        'ditunjukkan'           => formatTitle($_POST['ditunjukkan']),
        'kebagian'              => formatTitle($_POST['kebagian']),
        // Format Tanggal jadi Indonesia
        'tanggalbulan_mulai'    => tgl_indo($_POST['tanggalbulan_mulai']),
        'tanggalbulan_selesai'  => tgl_indo($_POST['tanggalbulan_selesai']),
        'tanggal_dibuat'        => tgl_indo($_POST['tanggal_dibuat']),
    ];

    // 2. Daftar Template & Outputnya
    // Pastikan nama file di array kiri SAMA PERSIS dengan nama file di folder templates
    $templates = [
        'templates/PERMOHONAN_IZIN_BAWA_LAPTOP_A.docx' => 'Izin_Laptop_' . $data['nama'] . '.docx',
        'templates/SURAT_KETERANGAN_MAGANG_2025_A.docx' => 'SK_Magang_A_' . $data['nama'] . '.docx',
        'templates/SURAT_KETERANGAN_MAGANG_2025_B.docx' => 'SK_Magang_B_' . $data['nama'] . '.docx',
        'templates/NOTA_MAGANG_KE_BAGIAN_A.docx'      => 'Nota_Dinas_' . $data['nama'] . '.docx',
    ];

    // Siapkan ZIP
    $zip = new ZipArchive();
    $zipFileName = 'Dokumen_Magang_' . str_replace(' ', '_', $data['nama']) . '.zip';
    $zipFilePath = 'result/' . $zipFileName;

    if ($zip->open($zipFilePath, ZipArchive::CREATE) !== TRUE) {
        die("Gagal membuat file ZIP. Cek permission folder 'result'.");
    }

    // 3. Proses Setiap Template
    foreach ($templates as $templatePath => $outputName) {
        if (!file_exists($templatePath)) {
            die("Error: File template tidak ditemukan -> " . $templatePath);
        }

        $template = new TemplateProcessor($templatePath);

        // Replace Variable (Sesuai request kamu)
        $template->setValue('nama', $data['nama']);
        $template->setValue('nim', $data['nim']);
        $template->setValue('jurusan', $data['jurusan']);
        $template->setValue('nama_instansi', $data['nama_instansi']);
        $template->setValue('ditunjukkan', $data['ditunjukkan']);
        $template->setValue('kebagian', $data['kebagian']);
        $template->setValue('tanggalbulan_mulai', $data['tanggalbulan_mulai']);
        $template->setValue('tanggalbulan_selesai', $data['tanggalbulan_selesai']);
        $template->setValue('tanggal_dibuat', $data['tanggal_dibuat']);

        // Simpan file sementara
        $tempFile = 'result/' . $outputName;
        $template->saveAs($tempFile);

        // Masukkan ke ZIP
        $zip->addFile($tempFile, $outputName);
    }

    $zip->close();

    // 4. Force Download ZIP
    if (file_exists($zipFilePath)) {
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . basename($zipFilePath) . '"');
        header('Content-Length: ' . filesize($zipFilePath));
        
        ob_clean();
        flush();
        readfile($zipFilePath);

        // 5. Cleanup (Hapus file sementara setelah download)
        unlink($zipFilePath); // Hapus zip
        foreach ($templates as $outputName) {
            $tempDoc = 'result/' . $outputName;
            if (file_exists($tempDoc)) unlink($tempDoc); // Hapus docx sementara
        }
        
        // Hapus file sisa di folder result agar bersih
        $files = glob('result/*'); 
        foreach($files as $file){ 
          if(is_file($file)) unlink($file); 
        }
        
        exit;
    } else {
        echo "Gagal memproses file.";
    }
} else {
    // Jika user akses process.php langsung tanpa form
    header("Location: index.php");
    exit;
}