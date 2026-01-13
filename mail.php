<?php
// Include autoloader dari PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (jika menggunakan Composer)
require 'vendor/autoload.php';

// Inisialisasi PHPMailer
$mail = new PHPMailer(true);

try {
    // Konfigurasi server email
    $mail->isSMTP();                                            // Set mailer untuk menggunakan SMTP
    $mail->Host       = 'smtp.gmail.com';                       // Tentukan SMTP server
    $mail->SMTPAuth   = true;                                   // Aktifkan otentikasi SMTP
    $mail->Username   = 'lanatanjung46@gmail.com';                 // Email SMTP kamu
    $mail->Password   = 'ytwf bojm vtwh gyyu';                  // Password SMTP kamu
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Aktifkan enkripsi TLS
    $mail->Port       = 587;                                    // Port untuk TLS

    // Pengaturan pengirim dan penerima
    $mail->setFrom('lanatanjung46@gmail.com', 'Inventaris');         // Email dan nama pengirim
    $mail->addAddress($email);   // Tambahkan penerima

    // Lampiran (jika diperlukan)
    // $mail->addAttachment('/path/to/file.pdf');                // Tambahkan lampiran


    // Konten email
    $mail->isHTML(true);
    $mail->Subject = 'Konfirmasi Peminjaman Barang';
    $mail->Body    = "Halo $nama_peminjam,<br><br>Barang <b>$nama_barang</b> sedang <b>$keterangan</b> dengan nomor peminjaman <b>$no_pinjam</b>.<br>Jumlah yang dipinjam: <b>$jumlah_pinjam</b>.<br>Tanggal peminjaman: <b>$tgl_pinjam</b>.<br>Tanggal kembali: <b>$tgl_kembali</b>.";

    // Kirim email
    $mail->send();
    echo 'Email konfirmasi telah dikirim';
} catch (Exception $e) {
    echo "Gagal mengirim email. Mailer Error: {$mail->ErrorInfo}";
}
