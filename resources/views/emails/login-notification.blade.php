<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Notifikasi Login VONIC</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
          <tr>
            <td style="background:#1d4ed8;padding:20px 24px;color:#ffffff;">
              <h1 style="margin:0;font-size:18px;font-weight:700;">VONIC DTEDI SV UGM</h1>
              <p style="margin:4px 0 0;font-size:13px;opacity:0.9;">
                Notifikasi Keamanan Login {{ $user->isAdmin() ? 'Administrator' : 'Sivitas' }}
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:24px;font-size:14px;line-height:1.6;">
              <p style="margin:0 0 12px;">Halo <strong>{{ $user->nama }}</strong>,</p>
              <p style="margin:0 0 16px;">
                Akun Anda baru saja masuk ke sistem <strong>{{ $user->isAdmin() ? 'Panel Admin VONIC' : 'VONIC' }}</strong> dengan detail berikut:
              </p>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;margin-bottom:16px;">
                <tr>
                  <td width="130" style="color:#6b7280;font-weight:600;">Email</td>
                  <td style="color:#111827;">{{ $user->email }}</td>
                </tr>
                <tr>
                  <td style="color:#6b7280;font-weight:600;">Peran</td>
                  <td style="color:#111827;">
                    @if ($user->isMasterAdmin())
                      Master Admin
                    @elseif ($user->isAdmin())
                      Admin
                    @else
                      Sivitas ({{ ucfirst($user->kategori ?? 'user') }})
                    @endif
                  </td>
                </tr>
                <tr>
                  <td style="color:#6b7280;font-weight:600;">Metode Login</td>
                  <td style="color:#111827;">{{ $metode }}</td>
                </tr>
                <tr>
                  <td style="color:#6b7280;font-weight:600;">Waktu</td>
                  <td style="color:#111827;">{{ $waktu }}</td>
                </tr>
                <tr>
                  <td style="color:#6b7280;font-weight:600;">Alamat IP</td>
                  <td style="color:#111827;">{{ $ipAddress }}</td>
                </tr>
                <tr>
                  <td style="color:#6b7280;font-weight:600;vertical-align:top;">Perangkat</td>
                  <td style="color:#111827;word-break:break-word;">{{ $userAgent }}</td>
                </tr>
              </table>

              <p style="margin:0 0 8px;font-size:13px;color:#4b5563;">
                Jika ini memang Anda, abaikan email ini. Jika Anda tidak merasa melakukan login ini, segera hubungi Master Admin atau ubah kata sandi Anda.
              </p>
            </td>
          </tr>
          <tr>
            <td style="background:#f9fafb;padding:14px 24px;font-size:12px;color:#6b7280;border-top:1px solid #e5e7eb;">
              Email ini dikirim secara otomatis oleh sistem VONIC. Mohon tidak membalas email ini.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
