<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Submission</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; background-color: #f5f5f5;">

<table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden;">

    {{-- Header --}}
    <tr>
        <td style="background-color: #105e2d; padding: 24px; text-align: center;">
            <h2 style="color: #ffffff; margin: 0;">📬 New Contact Submission</h2>
        </td>
    </tr>

    {{-- Content --}}
    <tr>
        <td style="padding: 30px; color: #333333; font-size: 15px; line-height: 1.7;">
            <p>Hello <strong>Admin</strong>,</p>

            <p>You’ve received a new message from the Jadeite Africa website. Here are the details:</p>

            <table cellpadding="6" cellspacing="0" width="100%" style="margin-top: 20px;">
                <tr>
                    <td><strong>👤 Name:</strong></td>
                    <td>{{ $contact['first_name'] }} {{ $contact['last_name'] }}</td>
                </tr>
                <tr>
                    <td><strong>📧 Email:</strong></td>
                    <td><a href="mailto:{{ $contact['email'] }}" style="color: #105e2d;">{{ $contact['email'] }}</a></td>
                </tr>
                <tr>
                    <td><strong>📱 Phone:</strong></td>
                    <td>{{ $contact['phone'] }}</td>
                </tr>
                <tr>
                    <td><strong>🏢 Company:</strong></td>
                    <td>{{ $contact['company_name'] }}</td>
                </tr>
                <tr>
                    <td><strong>👥 Company Size:</strong></td>
                    <td>{{ $contact['company_size'] }}</td>
                </tr>
                <tr>
                    <td><strong>🛠 Service Interested:</strong></td>
                    <td>{{ $contact['product_suite'] }}</td>
                </tr>
                <tr>
                    <td><strong>📦 Plan Selected:</strong></td>
                    <td>{{ $contact['plan'] }}</td>
                </tr>
                <tr>
                    <td><strong>💬 Message:</strong></td>
                    <td>{{ $contact['message'] }}</td>
                </tr>
            </table>

            <p style="margin-top: 30px; color: #946e22; font-weight: 600;">
                Kindly follow up with this lead as soon as possible.
            </p>

            <p>Warm regards,<br>
                <strong style="color: #105e2d;">Jadeite Africa Website</strong></p>
        </td>
    </tr>

    {{-- Footer --}}
    <tr>
        <td style="background-color: #f0f0f0; padding: 15px; text-align: center; font-size: 12px; color: #999999;">
            &copy; {{ date('Y') }} Jadeite Africa. All rights reserved.
        </td>
    </tr>
</table>
</body>
</html>
