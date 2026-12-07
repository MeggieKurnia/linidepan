<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terima kasih telah menghubungi {{ config('site.name') }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f2ed; -webkit-text-size-adjust:100%;">
    <span style="display:none; max-height:0; overflow:hidden; opacity:0;">
        Kami telah menerima pesan Anda dan akan membalas dalam 1 sampai 2 hari kerja.
    </span>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f2ed; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e6e2d9;">

                    <tr>
                        <td style="background-color:#15332d; padding:28px 32px;">
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#a9c4b8;">{{ config('site.name') }}</p>
                            <h1 style="margin:8px 0 0; font-family:Georgia, 'Times New Roman', serif; font-size:22px; line-height:1.3; font-weight:normal; color:#ffffff;">Terima kasih telah menghubungi kami</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px 32px 8px;">
                            <p style="margin:0 0 16px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">
                                Yth. {{ $contact['name'] }},
                            </p>
                            <p style="margin:0 0 16px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">
                                Terima kasih telah menghubungi {{ config('site.name') }}. Kami mengonfirmasi bahwa pesan Anda mengenai <strong style="color:#1f1f1e;">{{ $contact['service'] }}</strong> telah kami terima dengan baik.
                            </p>
                            <p style="margin:0 0 16px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">
                                Setiap pesan kami baca secara langsung. Kami akan meninjau kebutuhan Anda dan membalas dalam <strong style="color:#1f1f1e;">1–2 hari kerja</strong> melalui email ini atau alamat yang Anda cantumkan.
                            </p>

                            <div style="margin:24px 0; padding:18px 20px; background-color:#f8f6f1; border-left:3px solid #6f8f7a; border-radius:0 8px 8px 0;">
                                <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:14px; line-height:1.7; color:#3c3c3a;">
                                    Apabila ada informasi tambahan yang ingin Anda sampaikan, Anda dapat membalas email ini. Kami akan dengan senang hati membantu.
                                </p>
                            </div>

                            <p style="margin:0 0 24px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">
                                Kami menghargai kepercayaan Anda dan menantikan kesempatan untuk mendiskusikan kebutuhan Anda lebih lanjut.
                            </p>

                            <p style="margin:0 0 4px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">Salam hormat,</p>
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:15px; font-weight:bold; line-height:1.65; color:#1f1f1e;">{{ config('site.owner') }}</p>
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:1.6; color:#8a8a82;">{{ config('site.role') }} — {{ config('site.name') }}</p>
                            <p style="margin:4px 0 0; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:1.6; color:#8a8a82;">
                                <a href="mailto:{{ config('site.email') }}" style="color:#15332d; text-decoration:underline;">{{ config('site.email') }}</a>
                                &nbsp;·&nbsp;
                                <a href="{{ config('site.website') }}" style="color:#15332d; text-decoration:underline;">{{ config('site.website') }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px 28px; border-top:1px solid #e6e2d9;">
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:1.6; color:#8a8a82;">
                                Email ini dikirim otomatis sebagai konfirmasi atas pesan yang Anda kirim melalui formulir kontak {{ config('site.website') }}. Jika Anda perlu menghubungi kami kembali, cukup balas email ini atau kirim pesan ke {{ config('site.email') }}.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
