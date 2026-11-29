<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Kontak Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111111; background: #ffffff; padding: 24px;">
    <h2 style="margin-top: 0;">Pesan Baru dari Website Portofolio</h2>
    <p><strong>Nama:</strong> {{ $payload['name'] }}</p>
    <p><strong>Email:</strong> {{ $payload['email'] }}</p>
    <p><strong>Subjek:</strong> {{ $payload['subject'] }}</p>
    <hr style="border: 0; border-top: 1px solid #e5e5e5; margin: 16px 0;">
    <p style="white-space: pre-line;">{{ $payload['message'] }}</p>
</body>
</html>
