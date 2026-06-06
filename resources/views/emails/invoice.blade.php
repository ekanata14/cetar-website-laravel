<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $invoiceType === 'paid' ? 'Pembayaran Berhasil' : 'Invoice Pembayaran' }} — {{ $subscription->invoice_number }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:40px 0;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;max-width:600px;width:100%;">

        {{-- Header --}}
        <tr>
          <td style="background:{{ $invoiceType === 'paid' ? '#16a34a' : '#ea580c' }};padding:32px 40px;text-align:center;">
            <div style="font-size:28px;font-weight:800;color:#ffffff;letter-spacing:-0.5px;">⚡ Cetar</div>
            <div style="color:{{ $invoiceType === 'paid' ? '#bbf7d0' : '#fed7aa' }};font-size:14px;margin-top:4px;">Platform Belajar CPNS Terbaik</div>
            <div style="margin-top:20px;">
              @if ($invoiceType === 'paid')
                <span style="background:#ffffff;color:#16a34a;font-weight:700;padding:6px 18px;border-radius:999px;font-size:14px;">✓ Pembayaran Berhasil</span>
              @else
                <span style="background:#ffffff;color:#ea580c;font-weight:700;padding:6px 18px;border-radius:999px;font-size:14px;">⏳ Menunggu Pembayaran</span>
              @endif
            </div>
          </td>
        </tr>

        {{-- Body --}}
        <tr>
          <td style="padding:36px 40px;">
            <p style="font-size:16px;color:#334155;margin:0 0 8px 0;">Halo, <strong>{{ $subscription->user->name }}</strong>!</p>

            @if ($invoiceType === 'paid')
              <p style="font-size:15px;color:#475569;margin:0 0 24px 0;">Terima kasih! Pembayaran kamu telah dikonfirmasi dan paket langganan kamu sudah aktif.</p>
            @else
              <p style="font-size:15px;color:#475569;margin:0 0 24px 0;">Terima kasih telah memilih Cetar! Segera selesaikan pembayaran sebelum batas waktu.</p>
            @endif

            {{-- Invoice Details Table --}}
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border-radius:8px;padding:20px;margin-bottom:24px;">
              <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px;">No. Invoice</td>
                <td style="padding:8px 0;color:#1e293b;font-size:14px;font-weight:600;text-align:right;">{{ $subscription->invoice_number }}</td>
              </tr>
              <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px;border-top:1px solid #e2e8f0;">Tanggal</td>
                <td style="padding:8px 0;color:#1e293b;font-size:14px;text-align:right;border-top:1px solid #e2e8f0;">
                  {{ ($invoiceType === 'paid' ? $subscription->paid_at : $subscription->created_at)?->format('d M Y, H:i') }} WIB
                </td>
              </tr>
              <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px;border-top:1px solid #e2e8f0;">Paket</td>
                <td style="padding:8px 0;color:#1e293b;font-size:14px;text-align:right;border-top:1px solid #e2e8f0;">{{ $subscription->plan->name }}</td>
              </tr>
              @if ($invoiceType === 'paid' && $subscription->payment_channel)
              <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px;border-top:1px solid #e2e8f0;">Metode Bayar</td>
                <td style="padding:8px 0;color:#1e293b;font-size:14px;text-align:right;border-top:1px solid #e2e8f0;">{{ str_replace('_', ' ', $subscription->payment_channel) }}</td>
              </tr>
              @endif
              @if ($invoiceType === 'paid' && $subscription->expires_at)
              <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px;border-top:1px solid #e2e8f0;">Aktif Hingga</td>
                <td style="padding:8px 0;color:#1e293b;font-size:14px;text-align:right;border-top:1px solid #e2e8f0;">{{ $subscription->expires_at->format('d M Y') }}</td>
              </tr>
              @endif
              <tr>
                <td style="padding:12px 0 0 0;color:#1e293b;font-size:16px;font-weight:700;border-top:2px solid #e2e8f0;">Total</td>
                <td style="padding:12px 0 0 0;color:{{ $invoiceType === 'paid' ? '#16a34a' : '#ea580c' }};font-size:20px;font-weight:800;text-align:right;border-top:2px solid #e2e8f0;">
                  Rp {{ number_format($subscription->plan->price, 0, ',', '.') }}
                </td>
              </tr>
            </table>

            {{-- CTA --}}
            @if ($invoiceType === 'pending' && $subscription->doku_payment_url)
              <div style="text-align:center;margin-bottom:24px;">
                <a href="{{ $subscription->doku_payment_url }}"
                   style="display:inline-block;background:#ea580c;color:#ffffff;font-weight:700;padding:14px 36px;border-radius:8px;text-decoration:none;font-size:15px;">
                  Bayar Sekarang →
                </a>
              </div>
            @elseif ($invoiceType === 'paid')
              <div style="text-align:center;margin-bottom:24px;">
                <a href="{{ route('user.dashboard') }}"
                   style="display:inline-block;background:#16a34a;color:#ffffff;font-weight:700;padding:14px 36px;border-radius:8px;text-decoration:none;font-size:15px;">
                  Mulai Belajar Sekarang →
                </a>
              </div>
            @endif

          </td>
        </tr>

        {{-- Footer --}}
        <tr>
          <td style="background:#f8fafc;padding:24px 40px;border-top:1px solid #e2e8f0;text-align:center;">
            <p style="font-size:13px;color:#94a3b8;margin:0 0 4px 0;">Ada pertanyaan? Hubungi kami di <a href="mailto:support@cetar.id" style="color:#ea580c;">support@cetar.id</a></p>
            <p style="font-size:12px;color:#cbd5e1;margin:0;">© {{ date('Y') }} Cetar. All rights reserved.</p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>
</body>
</html>
