<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji</title>
</head>
<body>
    <p>Halo {{ $slip->nama }},</p>

    <p>Berikut kami lampirkan slip gaji periode <strong>{{ $slip->periode_formatted  }}</strong>.</p>

    <p>Terima kasih.</p>
</body>
</html>
