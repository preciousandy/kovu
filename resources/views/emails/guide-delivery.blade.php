<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Free 9-Emotions Pet Body Language Guide — KovuPet</title>
</head>
<body style="margin:0; padding:0; background-color:#FAF3EA; font-family: Arial, Helvetica, sans-serif; color:#232E3A;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#FAF3EA; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#FFFFFF; border-radius:18px; overflow:hidden; border:1px solid #EEDFCE;">
                    <tr>
                        <td style="background:#232E3A; padding:28px 32px; color:#FFFFFF;">
                            <div style="font-size:12px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:#F2B33D; margin-bottom:6px;">KOVUPET &middot; DISCOVER MORE. KNOW MORE. LIVE BETTER.</div>
                            <div style="font-size:24px; font-weight:800; color:#FFFFFF;">Your Free 9-Emotions Pet Body Language Guide</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 32px;">
                            <p style="margin:0 0 14px; font-size:15px; line-height:1.65;">Hi <strong>{{ $firstName }}</strong>,</p>
                            <p style="margin:0 0 22px; font-size:15px; line-height:1.65; color:#5B6876;">
                                Thank you for requesting the KovuPet 9-Emotions Guide for <strong>{{ $petName }}</strong>! Here is your quick-reference breakdown of the 9 core emotional states our AI Smart Collar decodes in dogs and cats (tailored to your goal: <strong>{{ $goal }}</strong>):
                            </p>

                            @foreach($emotions as $emotion)
                                <div style="background:#FAF3EA; border-left:4px solid #E8722A; border-radius:10px; padding:14px 16px; margin-bottom:12px;">
                                    <div style="font-size:14px; font-weight:800; color:#232E3A; margin-bottom:3px;">
                                        {{ $emotion['name'] }} &mdash; <span style="color:#E8722A;">{{ $emotion['subtitle'] }}</span> ({{ $emotion['confidence'] }} AI confidence)
                                    </div>
                                    <div style="font-size:13.5px; line-height:1.55; color:#5B6876;">{{ $emotion['note'] }}</div>
                                </div>
                            @endforeach

                            <div style="margin-top:26px; text-align:center;">
                                <a href="https://kovupet.com/collar" style="display:inline-block; background:#E8722A; color:#FFFFFF; text-decoration:none; font-weight:700; font-size:15px; padding:14px 28px; border-radius:999px;">Explore the KovuPet Smart Collar &rarr;</a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#FAF3EA; padding:18px 32px; font-size:12px; color:#5B6876; text-align:center;">
                            Questions about sizing or your pet? Reply directly to <a href="mailto:info@kovupet.com" style="color:#E8722A; text-decoration:none; font-weight:700;">info@kovupet.com</a> or call <strong>+44 7301546119</strong>.<br>
                            &copy; {{ date('Y') }} KovuPet (kovupet.com)
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

