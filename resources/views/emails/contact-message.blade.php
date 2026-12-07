<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Kontak Baru</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f2ed; -webkit-text-size-adjust:100%;">
    <span style="display:none; max-height:0; overflow:hidden; opacity:0;">
        Pesan baru dari {{ $contact['name'] }} mengenai {{ $contact['service'] }} melalui formulir kontak Linidepan.
    </span>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f2ed; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e6e2d9;">

                    <tr>
                        <td style="background-color:#15332d; padding:28px 32px;">
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#a9c4b8;">{{ config('site.name') }}</p>
                            <h1 style="margin:8px 0 0; font-family:Georgia, 'Times New Roman', serif; font-size:22px; line-height:1.3; font-weight:normal; color:#ffffff;">Pesan kontak baru</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px 32px 8px;">
                            <p style="margin:0 0 16px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">
                                Halo {{ config('site.owner') }},
                            </p>
                            <p style="margin:0 0 24px; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.65; color:#3c3c3a;">
                                Ada pesan baru yang masuk melalui formulir kontak {{ config('site.website') }}. Berikut rincian pesan yang dikirimkan:
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #e6e2d9;">
                                <tr>
                                    <td style="padding:14px 0 6px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#8a8a82; width:140px;">Nama</td>
                                    <td style="padding:14px 0 6px; font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#1f1f1e;">{{ $contact['name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#8a8a82;">Email</td>
                                    <td style="padding:8px 0; font-family:Arial, Helvetica, sans-serif; font-size:15px;">
                                        <a href="mailto:{{ $contact['email'] }}" style="color:#15332d; text-decoration:underline;">{{ $contact['email'] }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#8a8a82;">Perusahaan</td>
                                    <td style="padding:8px 0; font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#1f1f1e;">{{ $contact['company'] ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#8a8a82;">Kebutuhan</td>
                                    <td style="padding:8px 0; font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#1f1f1e;">{{ $contact['service'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0 16px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#8a8a82;">Dikirim</td>
                                    <td style="padding:8px 0 16px; font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#1f1f1e;">{{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y, H:i') }} WIB</td>
                                </tr>
                            </table>

                            <p style="margin:8px 0 10px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#8a8a82;">Pesan</p>
                            <div style="margin:0 0 28px; padding:20px 22px; background-color:#f8f6f1; border-left:3px solid #6f8f7a; border-radius:0 8px 8px 0; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.7; color:#3c3c3a; white-space:pre-line;">{{ $contact['message'] }}</div>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 8px;">
                                <tr>
                                    <td style="border-radius:6px; background-color:#15332d;">
                                        <a href="mailto:{{ $contact['email'] }}?subject={{ rawurlencode('Re: '.$contact['service']) }}" style="display:inline-block; padding:13px 24px; font-family:Arial, Helvetica, sans-serif; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;">Balas pesan ini</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px 28px; border-top:1px solid #e6e2d9;">
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:1.6; color:#8a8a82;">
                                Email ini dikirim otomatis dari formulir kontak {{ config('site.website') }}. Anda dapat membalas langsung email ini untuk menghubungi {{ $contact['name'] }}.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
