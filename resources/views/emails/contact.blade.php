<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New KovuPet Contact Message</title>
</head>
<body style="margin:0; padding:0; background-color:#FAF3EA; font-family: Arial, Helvetica, sans-serif; color:#232E3A;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#FAF3EA; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#FFFFFF; border-radius:18px; overflow:hidden; border:1px solid #EEDFCE;">
                    <tr>
                        <td style="background:#232E3A; padding:26px 32px; color:#FFFFFF;">
                            <div style="font-size:12px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:#F2B33D; margin-bottom:6px;">KOVUPET.COM &middot; NEW CONTACT INQUIRY</div>
                            <div style="font-size:22px; font-weight:800; color:#FFFFFF;">{{ $topic }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:22px; border-collapse:collapse;">
                                <tr>
                                    <td style="padding:8px 0; border-bottom:1px solid #EEDFCE; font-size:14px; color:#5B6876; width:110px;"><strong>From:</strong></td>
                                    <td style="padding:8px 0; border-bottom:1px solid #EEDFCE; font-size:15px; color:#232E3A; font-weight:700;">{{ $name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; border-bottom:1px solid #EEDFCE; font-size:14px; color:#5B6876;"><strong>Email:</strong></td>
                                    <td style="padding:8px 0; border-bottom:1px solid #EEDFCE; font-size:15px;"><a href="mailto:{{ $email }}" style="color:#E8722A; text-decoration:none; font-weight:700;">{{ $email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; border-bottom:1px solid #EEDFCE; font-size:14px; color:#5B6876;"><strong>Topic:</strong></td>
                                    <td style="padding:8px 0; border-bottom:1px solid #EEDFCE; font-size:15px; color:#232E3A;">{{ $topic }}</td>
                                </tr>
                            </table>

                            <div style="font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#5B6876; margin-bottom:10px;">Message</div>
                            <div style="background:#FAF3EA; border-left:4px solid #E8722A; border-radius:10px; padding:18px 20px; font-size:15px; line-height:1.65; color:#232E3A; white-space:pre-line;">{{ $messageBody }}</div>

                            <div style="margin-top:26px;">
                                <a href="mailto:{{ $email }}?subject={{ rawurlencode('Re: ' . $topic . ' — KovuPet') }}" style="display:inline-block; background:#E8722A; color:#FFFFFF; text-decoration:none; font-weight:700; font-size:14px; padding:12px 24px; border-radius:999px;">Reply to {{ $name }} &rarr;</a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#FAF3EA; padding:16px 32px; font-size:12px; color:#5B6876; text-align:center;">
                            Sent via the Contact Form on <strong>kovupet.com</strong> &middot; Replying to this email goes directly to {{ $email }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

