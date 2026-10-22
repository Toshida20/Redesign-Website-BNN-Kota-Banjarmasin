<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: 'Segoe UI', Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="460" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;">

                    <tr>
                        <td style="background: linear-gradient(to right, #03376e, #246ebd); padding: 25px 30px; text-align: center;">
                            <h1 style="color: #ffffff; font-size: 18px; margin: 0; font-weight: 700;">
                                BNN Kota Banjarmasin
                            </h1>
                            <p style="color: rgba(255,255,255,0.85); font-size: 12px; margin: 5px 0 0;">
                                Badan Narkotika Nasional Republik Indonesia
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 35px 30px; text-align: center;">
                            <p style="color: #333333; font-size: 16px; margin: 0 0 10px; font-weight: 700;">
                                Atur Ulang Kata Sandi Akun Anda
                            </p>
                            <p style="color: #555555; font-size: 13px; margin: 0 0 22px; line-height: 1.5; text-align: left;">
                                Halo,<br>
                                Kami menerima permintaan untuk mengatur ulang kata sandi pada akun Anda. Klik tombol di bawah ini untuk membuat kata sandi baru:
                            </p>

                            <!-- Pesan Privasi & Rahasia Sebelum Link/Tombol -->
                            <div style="background-color: #fffbeb; border: 1.5px solid #fde68a; border-radius: 8px; padding: 14px 16px; margin: 0 0 24px; text-align: left;">
                                <p style="color: #b45309; font-size: 12px; font-weight: 700; margin: 0 0 4px; display: flex; align-items: center;">
                                    ⚠️ PERINGATAN KEAMANAN:
                                </p>
                                <p style="color: #92400e; font-size: 11.5px; margin: 0; line-height: 1.5;">
                                    Tautan ini bersifat <strong>pribadi dan rahasia</strong>. Demi keamanan akun Anda, <strong>jangan sampai diberikan atau dibagikan kepada orang lain</strong>, termasuk pihak yang mengatasnamakan BNN.
                                </p>
                            </div>

                            <!-- Tombol Reset Password -->
                            <div style="margin: 25px 0;">
                                <a href="{{ $resetUrl }}" style="display: inline-block; background: linear-gradient(to top, #246ebd, #03376e); color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 12px 32px; border-radius: 8px; box-shadow: 0 4px 12px rgba(3, 55, 110, 0.25);">
                                    Atur Ulang Kata Sandi
                                </a>
                            </div>

                            <p style="color: #777777; font-size: 11px; margin: 25px 0 0; line-height: 1.5; text-align: left; border-top: 1px solid #f0f0f0; padding-top: 18px;">
                                Jika Anda mengalami kendala saat mengklik tombol di atas, salin dan tempel tautan berikut ke peramban (browser) Anda:<br>
                                <a href="{{ $resetUrl }}" style="color: #246ebd; word-break: break-all; font-size: 11px; text-decoration: underline;">{{ $resetUrl }}</a>
                            </p>

                            <p style="color: #e53935; font-size: 11.5px; margin: 20px 0 0; font-weight: 600; text-align: left;">
                                * Tautan reset kata sandi ini hanya berlaku selama 60 menit.
                            </p>
                            <p style="color: #888888; font-size: 11px; margin: 6px 0 0; line-height: 1.5; text-align: left;">
                                Jika Anda tidak merasa melakukan permintaan pengaturan ulang kata sandi, abaikan email ini dan akun Anda akan tetap aman.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background: #f8f8f8; padding: 15px 30px; text-align: center; border-top: 1px solid #eeeeee;">
                            <p style="color: #999999; font-size: 10px; margin: 0;">
                                &copy; {{ date('Y') }} BNN Kota Banjarmasin. Seluruh hak dilindungi.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
