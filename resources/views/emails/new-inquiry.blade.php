{{-- [Contact Page API] - Module 11 Admin Email Notification Template --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Contact Form Submission</title>
</head>
<body style="margin:0;padding:0;background:#eef2f1;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f1;padding:30px 12px;">
<tr><td align="center">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 6px 24px rgba(0,0,0,0.08);">

    <!-- Header -->
    <tr>
      <td style="background:#0f766e;background:linear-gradient(135deg,#0f766e,#14b8a6);padding:32px 36px;">
        <p style="margin:0;font-size:12px;letter-spacing:2px;color:#ccfbf1;text-transform:uppercase;">Website Inquiry</p>
        <h1 style="margin:8px 0 0;font-size:26px;color:#ffffff;">New Contact Form Submission</h1>
        <p style="margin:8px 0 0;font-size:14px;color:#d1fae5;">You have received a new message from your website.</p>
      </td>
    </tr>

    <!-- Sender -->
    <tr>
      <td style="padding:28px 36px 8px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
          <tr>
            <td width="56" valign="middle">
              <div style="width:52px;height:52px;border-radius:50%;background:#0f766e;color:#ffffff;font-size:22px;font-weight:bold;text-align:center;line-height:52px;">{{ strtoupper(mb_substr(trim($inquiry->name ?: 'V'), 0, 1)) }}</div>
            </td>
            <td valign="middle" style="padding-left:14px;">
              <p style="margin:0;font-size:18px;font-weight:bold;color:#111827;">{{ $inquiry->name }}</p>
              @if(!empty($inquiry->email))
              <p style="margin:2px 0 0;font-size:14px;"><a href="mailto:{{ $inquiry->email }}" style="color:#0f766e;text-decoration:none;">{{ $inquiry->email }}</a></p>
              @endif
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Details -->
    @if(!empty($inquiry->phone) || !empty($inquiry->serviceInterested) || !empty($inquiry->consultationMode) || !empty($inquiry->preferredTimeSlot))
    <tr>
      <td style="padding:16px 36px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
          @if(!empty($inquiry->phone))
          <tr>
            <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;width:40%;">Phone Number</td>
            <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#111827;font-weight:bold;"><a href="tel:{{ $inquiry->phone }}" style="color:#111827;text-decoration:none;">{{ $inquiry->phone }}</a></td>
          </tr>
          @endif
          @if(!empty($inquiry->serviceInterested))
          <tr>
            <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;width:40%;">Service of Interest</td>
            <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;"><span style="background:#ccfbf1;color:#0f766e;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:bold;">{{ $inquiry->serviceInterested }}</span></td>
          </tr>
          @endif
          @if(!empty($inquiry->consultationMode))
          <tr>
            <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;width:40%;">Consultation Mode</td>
            <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#111827;font-weight:bold;">{{ $inquiry->consultationMode }}</td>
          </tr>
          @endif
          @if(!empty($inquiry->preferredTimeSlot))
          <tr>
            <td style="padding:12px 0;color:#6b7280;width:40%;">Preferred Time Slot</td>
            <td style="padding:12px 0;color:#111827;font-weight:bold;">{{ $inquiry->preferredTimeSlot }}</td>
          </tr>
          @endif
        </table>
      </td>
    </tr>
    @endif

    <!-- Message -->
    @if(!empty($inquiry->message))
    <tr>
      <td style="padding:8px 36px 24px;">
        <p style="margin:0 0 8px;font-size:12px;letter-spacing:1px;color:#6b7280;text-transform:uppercase;">Message</p>
        <div style="background:#f0fdfa;border-left:4px solid #14b8a6;border-radius:8px;padding:16px;font-size:15px;color:#1f2937;line-height:1.6;white-space:pre-wrap;">{{ $inquiry->message }}</div>
      </td>
    </tr>
    @endif

    <!-- Button -->
    @if(!empty($inquiry->email))
    <tr>
      <td align="center" style="padding:0 36px 32px;">
        <a href="mailto:{{ $inquiry->email }}" style="display:inline-block;background:#0f766e;color:#ffffff;text-decoration:none;padding:14px 34px;border-radius:30px;font-size:15px;font-weight:bold;">Reply to {{ strtok(trim($inquiry->name ?: 'Visitor'), ' ') }}</a>
      </td>
    </tr>
    @endif

    <!-- Footer -->
    <tr>
      <td style="background:#f9fafb;padding:18px 36px;border-top:1px solid #e5e7eb;">
        <p style="margin:0;font-size:12px;color:#9ca3af;text-align:center;">Received on {{ $inquiry->created_at?->format('F j, Y, g:i a') ?? now()->format('F j, Y, g:i a') }}@if(!empty($inquiry->ipAddress)) &bull; IP: {{ $inquiry->ipAddress }}@endif</p>
        <p style="margin:6px 0 0;font-size:12px;color:#9ca3af;text-align:center;">This message was sent from your website's contact inquiry form.</p>
      </td>
    </tr>
  </table>
</td></tr>
</table>
</body>
</html>
