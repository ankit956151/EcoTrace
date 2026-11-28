<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>EcoTrace Contact Inquiry</title></head>
<body style="font-family: system-ui, sans-serif; color: #17231C; line-height: 1.6;">
    <h2 style="color: #15803D;">New Contact Inquiry — EcoTrace</h2>
    <table cellpadding="6" cellspacing="0" style="border-collapse: collapse;">
        <tr><td><strong>Name</strong></td><td>{{ $inquiry['name'] }}</td></tr>
        <tr><td><strong>Email</strong></td><td>{{ $inquiry['email'] }}</td></tr>
        <tr><td><strong>Phone</strong></td><td>{{ $inquiry['phone'] ?? 'Not provided' }}</td></tr>
        <tr><td><strong>Subject</strong></td><td>{{ $inquiry['subject'] }}</td></tr>
    </table>
    <h3>Message</h3>
    <p style="white-space: pre-wrap; background: #F8FAF7; padding: 12px; border: 1px solid #E2EAE3; border-radius: 8px;">{{ $inquiry['message'] }}</p>
</body>
</html>
