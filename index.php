<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Surat Magang Pertamina</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        
        /* --- STYLE HEADER --- */
        .header-row {
            display: flex;
            align-items: center;       
            justify-content: center;   
            gap: 20px;                 
            margin-bottom: 25px;
            border-bottom: 3px solid #b72126; 
            padding-bottom: 15px;
        }

        .header-row img {
            height: 60px;              
            width: auto;
        }

        .header-row h2 { 
            margin: 0; 
            color: #333; 
            border-bottom: none;       
            padding-bottom: 0;
            text-align: left;          
        }
        /* --------------------------- */

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input[type="text"], input[type="date"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #b72126; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; transition: 0.3s; font-weight: bold;}
        button:hover { background-color: #8a191c; }
        .row { display: flex; gap: 15px; }
        .col { flex: 1; }
        .note { font-size: 12px; color: #777; margin-top: 10px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    
    <div class="header-row">
        <img src="pertamina.jpg" alt="Logo Pertamina">
        <h2>Form Data Mahasiswa KP</h2>
    </div>

    <form action="process.php" method="POST">
        
        <div class="row">
            <div class="col form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Contoh: Puja" required>
            </div>
            <div class="col form-group">
                <label>NIM</label>
                <input type="text" name="nim" placeholder="Contoh: 212132213" required>
            </div>
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" placeholder="Contoh: Teknik Informatika" required>
        </div>

        <div class="form-group">
            <label>Institusi / Kampus</label>
            <input type="text" name="nama_instansi" placeholder="Contoh: Politeknik Caltex Riau" required>
        </div>

        <hr style="border: 0; border-top: 1px dashed #ccc; margin: 20px 0;">

        <div class="form-group">
            <label>Ditunjukkan Kepada</label>
            <input type="text" name="ditunjukkan" placeholder="Contoh: Suction Head Procurement / IT" required>
        </div>

        <div class="form-group">
            <label>Bagian Penempatan</label>
            <input type="text" name="kebagian" placeholder="Contoh: SSC IT / Maintenance Area" required>
        </div>

        <div class="row">
            <div class="col form-group">
                <label>Tanggal Mulai Magang</label>
                <input type="date" name="tanggalbulan_mulai" required>
            </div>
            <div class="col form-group">
                <label>Tanggal Selesai Magang</label>
                <input type="date" name="tanggalbulan_selesai" required>
            </div>
        </div>

        <div class="form-group">
            <label>Tanggal Surat Dibuat</label>
            <input type="date" name="tanggal_dibuat" value="<?= date('Y-m-d'); ?>" required>
        </div>

        <button type="submit">Generate & Download Dokumen</button>
        <p class="note">Semua teks input otomatis diubah menjadi Huruf Kapital Di Awal Kata.</p>
    </form>
</div>

</body>
</html>