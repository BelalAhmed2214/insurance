<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h3>Client Details</h3>
        <hr>

        @if(session('success'))
        <div style="color: green; font-weight: bold;">{{ session('success') }}</div>
        @endif

        <div style="display: flex; gap: 50px; align-items: start;">
            <div class="info">
                <p><strong>Name:</strong> {{ $client->name }}</p>
                <p><strong>SSN:</strong> {{ $client->ssn }}</p>
                <a href="{{ asset('storage/' . $client->file_path) }}" target="_blank">View PDF File</a>
            </div>

            <div class="qr-section text-center" style="border: 1px solid #ddd; padding: 20px;">
                <h4>Generated QR Code</h4>
                <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::size(250)->generate(route('verify', $client->secure_link))) }}">
                <br>
                <p style="font-size: 12px; color: #666;">This QR links to the verification page</p>
            </div>
        </div>

    </div>
</body>

</html>