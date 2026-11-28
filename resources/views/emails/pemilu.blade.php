<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light">
<title>Token Voting Pemilu HIMATIF {{ $tahun ?? '2026' }}</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
  /* Base styles */
  body, table, td, p, a, li, blockquote {
    -webkit-text-size-adjust: 100%;
    -ms-text-size-adjust: 100%;
  }
  img {
    -ms-interpolation-mode: bicubic;
    max-width: 100%;
  }
  
  /* Mobile Responsiveness */
  @media only screen and (max-width: 600px) {
    .outer-wrapper {
      padding: 16px 8px !important;
    }
    .main-card {
      width: 100% !important;
      border-radius: 20px !important;
    }
    .header-cell {
      padding: 24px 16px 0 16px !important;
    }
    .pill-cell {
      padding: 18px 16px 0 16px !important;
    }
    .main-title {
      font-size: 22px !important;
      margin-top: 14px !important;
      line-height: 1.3 !important;
    }
    .greeting-cell {
      padding: 14px 20px 6px 20px !important;
      font-size: 14px !important;
    }
    .card-padding {
      padding-left: 14px !important;
      padding-right: 14px !important;
    }
    .token-inner {
      padding: 22px 14px 20px 14px !important;
    }
    .token-box {
      padding: 10px 16px !important;
      margin: 12px auto 10px auto !important;
    }
    .token-text {
      font-size: 24px !important;
      letter-spacing: 3px !important;
    }
    .schedule-inner {
      padding: 16px 18px !important;
    }
    .schedule-title {
      font-size: 17px !important;
    }
    .how-to-inner {
      padding: 16px 16px !important;
    }
    .note-cell {
      padding: 16px 20px 4px 20px !important;
    }
    .cta-cell {
      padding: 20px 16px 8px 16px !important;
    }
    .cta-button {
      display: block !important;
      width: 100% !important;
      box-sizing: border-box !important;
      padding: 14px 20px !important;
      font-size: 15px !important;
      text-align: center !important;
    }
    .secondary-link-cell {
      padding: 10px 16px 16px 16px !important;
    }
    .footer-cell {
      padding: 16px 16px 24px 16px !important;
    }
  }
</style>
</head>
<body style="margin:0;padding:0;background-color:#00304B;font-family:'Nunito','Segoe UI',Arial,Helvetica,sans-serif;">

<!-- Preheader (teks pratinjau di inbox) -->
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
  Token pribadimu sudah siap. Pemilihan Ketua Umum HIMATIF {{ $tahun ?? '2026' }} dilaksanakan 30 November, pukul 08.00–15.00 WIB.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#00304B" style="background-color:#00304B;">
<tr><td align="center" class="outer-wrapper" style="padding:28px 12px;">

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#FFF9F1" class="main-card" style="width:100%;max-width:600px;background-color:#FFF9F1;border-radius:28px;overflow:hidden;">

    <!-- Header: logo + nama (seperti navbar website) -->
    <tr>
      <td align="center" class="header-cell" style="padding:30px 32px 0 32px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td valign="middle" style="padding-right:12px;">
              <img src="https://himatifunej.my.id/img/logo.png" alt="Logo HIMATIF" width="46" height="46" style="display:block;border:0;outline:none;">
            </td>
            <td valign="middle" style="font-size:28px;font-weight:800;color:#111111;letter-spacing:0.5px;">HIMATIF</td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Label pil + judul -->
    <tr>
      <td align="center" class="pill-cell" style="padding:26px 32px 0 32px;">
        <div style="display:inline-block;background-color:#9A0E1A;color:#FFFFFF;font-size:15px;font-weight:800;letter-spacing:1px;padding:11px 30px;border-radius:999px;text-transform:uppercase;">Pemilu HIMATIF {{ $tahun ?? '2026' }}</div>
        <h1 class="main-title" style="margin:18px 0 0 0;font-size:28px;line-height:1.25;color:#111111;font-weight:900;">Suaramu Menentukan Arah HIMATIF</h1>
      </td>
    </tr>

    <!-- Sapaan -->
    <tr>
      <td class="greeting-cell" style="padding:16px 44px 6px 44px;font-size:15px;line-height:1.7;color:#2B3A47;text-align:center;">
        <strong style="color:#00304B;">Halo, Mahasiswa TI!</strong><br>
        <strong style="color:#00304B;">Pemilihan Ketua Umum HIMATIF {{ $tahun ?? '2026' }}</strong> segera dimulai.
        Berikut token yang kamu perlukan untuk masuk ke bilik suara.
      </td>
    </tr>

    <!-- Kartu token -->
    <tr>
      <td class="card-padding" style="padding:20px 28px 8px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#00304B" style="background-color:#00304B;background-image:linear-gradient(180deg,#0A4A6E 0%,#00304B 55%,#001C2E 100%);border-radius:24px;">
          <tr>
            <td align="center" class="token-inner" style="padding:30px 20px 26px 20px;">
              <div style="font-size:12px;letter-spacing:3px;font-weight:800;color:#C9D6E3;text-transform:uppercase;">Token Voting</div>
              <div class="token-box" style="margin:16px auto 14px auto;display:inline-block;border:2px solid #FFF9F1;border-radius:14px;background-color:#001C2E;padding:14px 26px;">
                <span class="token-text" style="font-family:'Courier New',Courier,monospace;font-size:30px;letter-spacing:5px;font-weight:700;color:#FFFFFF;">{{ $details['token'] }}</span>
              </div>
              <div style="font-size:13px;color:#9FB3C8;">
                NIM
                <strong style="color:#FFFFFF;letter-spacing:0.5px;">{{ $details['nim'] }}</strong>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Jadwal (kartu maroon seperti kartu "Menyusun Proker") -->
    <tr>
      <td class="card-padding" style="padding:12px 28px 4px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#9A0E1A" style="background-color:#9A0E1A;border-radius:24px;">
          <tr>
            <td class="schedule-inner" style="padding:20px 26px;">
              <div style="font-size:12px;letter-spacing:2px;font-weight:800;color:#F4C9CE;text-transform:uppercase;">Waktu Pemilihan</div>
              <div class="schedule-title" style="margin-top:6px;font-size:20px;font-weight:900;color:#FFFFFF;line-height:1.35;">Senin, 30 November 2026</div>
              <div style="font-size:15px;font-weight:700;color:#FFFFFF;margin-top:2px;">Pukul 08.00 – 15.00 WIB</div>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Cara memilih (kartu krem + garis maroon seperti kotak "Visi") -->
    <tr>
      <td class="card-padding" style="padding:16px 28px 0 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#FFFFFF" style="background-color:#FFFFFF;border-left:6px solid #9A0E1A;border-radius:14px;">
          <tr>
            <td class="how-to-inner" style="padding:18px 22px;">
              <div style="font-size:16px;font-weight:900;color:#111111;margin-bottom:12px;">Cara memilih</div>
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td valign="top" width="28" style="padding:0 12px 10px 0;"><div style="width:24px;height:24px;line-height:24px;border-radius:12px;background-color:#9A0E1A;color:#FFFFFF;font-size:12px;font-weight:800;text-align:center;">1</div></td>
                  <td valign="middle" style="padding-bottom:10px;font-size:14px;line-height:1.6;color:#2B3A47;">Klik tombol <strong style="color:#00304B;">Buka Bilik Suara</strong> di bawah.</td>
                </tr>
                <tr>
                  <td valign="top" width="28" style="padding:0 12px 10px 0;"><div style="width:24px;height:24px;line-height:24px;border-radius:12px;background-color:#9A0E1A;color:#FFFFFF;font-size:12px;font-weight:800;text-align:center;">2</div></td>
                  <td valign="middle" style="padding-bottom:10px;font-size:14px;line-height:1.6;color:#2B3A47;">Masukkan <strong style="color:#00304B;">token</strong> dan <strong style="color:#00304B;">NIM</strong> kamu.</td>
                </tr>
                <tr>
                  <td valign="top" width="28" style="padding:0 12px 0 0;"><div style="width:24px;height:24px;line-height:24px;border-radius:12px;background-color:#9A0E1A;color:#FFFFFF;font-size:12px;font-weight:800;text-align:center;">3</div></td>
                  <td valign="middle" style="font-size:14px;line-height:1.6;color:#2B3A47;">Pilih paslon, lalu konfirmasi suaramu.</td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Catatan penting -->
    <tr>
      <td class="note-cell" style="padding:20px 44px 4px 44px;font-size:13px;line-height:1.7;color:#2B3A47;">
        <div style="font-weight:800;color:#00304B;margin-bottom:6px;">Catatan penting:</div>
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
          <tr><td valign="top" width="16" style="padding:0 8px 4px 0;color:#9A0E1A;font-weight:800;">&bull;</td><td style="padding-bottom:4px;">Token ini <strong>rahasia</strong>, jangan dibagikan kepada siapa pun.</td></tr>
          <tr><td valign="top" width="16" style="padding:0 8px 4px 0;color:#9A0E1A;font-weight:800;">&bull;</td><td style="padding-bottom:4px;">Token hanya dapat digunakan <strong>satu kali</strong> saat pemungutan suara.</td></tr>
          <tr><td valign="top" width="16" style="padding:0 8px 0 0;color:#9A0E1A;font-weight:800;">&bull;</td><td>Panitia tidak pernah meminta token lewat pesan pribadi.</td></tr>
        </table>
      </td>
    </tr>

    <!-- Tombol utama (pil maroon) -->
    <tr>
      <td align="center" class="cta-cell" style="padding:26px 32px 8px 32px;">
        <a href="https://himatifunej.my.id/pemilu/vote" target="_blank" class="cta-button" style="display:inline-block;background-color:#9A0E1A;color:#FFFFFF;text-decoration:none;font-size:16px;font-weight:800;letter-spacing:0.5px;padding:16px 46px;border-radius:999px;">Buka Bilik Suara</a>
      </td>
    </tr>

    <!-- Tautan sekunder -->
    <tr>
      <td align="center" class="secondary-link-cell" style="padding:10px 32px 18px 32px;">
        <a href="https://himatifunej.my.id/pemilu" target="_blank" style="font-size:14px;font-weight:800;color:#00304B;text-decoration:none;">Kenali paslon: lihat visi &amp; misinya &rarr;</a>
      </td>
    </tr>

    <!-- Penutup -->
    <tr>
      <td align="center" style="padding:0 24px 30px 24px;font-size:14px;line-height:1.6;color:#2B3A47;">
        Terima kasih sudah ikut menentukan arah HIMATIF.
      </td>
    </tr>

    <!-- Footer (seperti footer website: krem, slogan navy, garis navy) -->
    <tr>
      <td align="center" style="padding:6px 20px 0 20px;">
        <div style="font-size:17px;letter-spacing:4px;font-weight:900;color:#00304B;text-transform:uppercase;line-height:1.5;">HIMATIF, Muda Tidak Menyerah!</div>
        <div style="margin:16px 0 0 0;height:2px;background-color:#00304B;font-size:0;line-height:0;">&nbsp;</div>
      </td>
    </tr>
    <tr>
      <td align="center" class="footer-cell" style="padding:18px 28px 28px 28px;font-size:12px;line-height:1.8;color:#5A6B7B;">
        Email ini dikirim otomatis oleh Panitia Pemilu HIMATIF UNEJ.<br>
        Jika ada kendala teknis, silakan hubungi panitia melalui Instagram
        <a href="https://instagram.com/himatifunej" target="_blank" style="color:#9A0E1A;font-weight:800;text-decoration:none;">@himatifunej</a>.<br>
        <span style="color:#7F8E9C;">Jalan Kalimantan No. 37, Kampus Tegalboto, Jember, Jawa Timur 68121</span><br>
        <span style="color:#7F8E9C;">&copy; {{ date('Y') }} Himpunan Mahasiswa Teknologi Informasi &middot; <a href="https://himatifunej.my.id" target="_blank" style="color:#7F8E9C;text-decoration:none;">himatifunej.my.id</a></span>
      </td>
    </tr>

  </table>

</td></tr>
</table>

</body>
</html>
