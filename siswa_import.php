<?php
include_once "library/inc.connection.php";

if(isset($_POST['btnImport'])){
    $fileMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel'
    );
    if(!empty($_FILES['fileCSV']['name']) && in_array($_FILES['fileCSV']['type'], $fileMimes)){
        if(is_uploaded_file($_FILES['fileCSV']['tmp_name'])){
            $csvFile = fopen($_FILES['fileCSV']['tmp_name'], 'r');
            fgetcsv($csvFile); // Skip header row
            
            $success = 0;
            $failed = 0;
            
            while(($line = fgetcsv($csvFile)) !== FALSE){
                if (count($line) < 14) { $failed++; continue; }
                
                $kode_siswa    = trim($line[0]);
                $nis           = trim($line[1]);
                $nama_siswa    = trim($line[2]);
                $kelamin       = trim($line[3]);
                $kelas         = trim($line[4]);
                $wali_kelas    = trim($line[5]);
                $agama         = trim($line[6]);
                $tempat_lahir  = trim($line[7]);
                $tanggal_lahir = trim($line[8]);
                $alamat        = trim($line[9]);
                $no_telepon    = trim($line[10]);
                $foto          = trim($line[11]);
                $tahun_angkatan= trim($line[12]);
                $status        = trim($line[13]);
                
                if(empty($kode_siswa) || empty($nis) || empty($nama_siswa)) {
                    $failed++;
                    continue;
                }
                
                $sql = "INSERT INTO siswa (kode_siswa, nis, nama_siswa, kelamin, kelas, wali_kelas, agama, tempat_lahir, tanggal_lahir, alamat, no_telepon, foto, tahun_angkatan, status) 
                        VALUES ('$kode_siswa', '$nis', '$nama_siswa', '$kelamin', '$kelas', '$wali_kelas', '$agama', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$no_telepon', '$foto', '$tahun_angkatan', '$status')";
                
                if(mysql_query($sql, $koneksidb)){
                    $success++;
                }else{
                    $failed++;
                }
            }
            fclose($csvFile);
            echo "<script>alert('Import selesai. Berhasil: $success, Gagal/Dilewati: $failed'); window.location='media.php?module=siswa_data';</script>";
        }
    }else{
        echo "<script>alert('Harap unggah file berformat CSV.');</script>";
    }
}
?>

<form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
    <table width="100%" border="0" cellpadding="4" cellspacing="1" class="table table-bordered table-striped">
        <tr>
            <td colspan="2"><h4 align="center"><b>IMPORT DATA SISWA (CSV)</b></h4></td>
        </tr>
        <tr>
            <td colspan="2">Silakan unggah file CSV yang telah Anda isi berdasarkan template yang didownload. Pastikan Anda tidak menghapus baris pertama (header).</td>
        </tr>
        <tr>
            <td width="20%">Pilih File CSV</td>
            <td width="80%">
                <input type="file" name="fileCSV" accept=".csv" required>
            </td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>
                <input type="submit" name="btnImport" value="Upload & Import" class="btn btn-success">
                <a href="media.php?module=siswa_data" class="btn btn-danger">Batal</a>
            </td>
        </tr>
    </table>
</form>
