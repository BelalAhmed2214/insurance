<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Verification Success</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 50px;
            background: #f4f7f6;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: auto;
        }

        .status-icon {
            color: #28a745;
            font-size: 50px;
        }

        iframe {
            width: 100%;
            height: 400px;
            border: 1px solid #ddd;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="status-icon">✔</div>
        <h2 style="color: #28a745;">Verified Document</h2>
        <p>This document is authentic and issued by our system.</p>
        <hr>
        <p><strong>Client Name:</strong> {{ $client->name }}</p>
        <p><strong>SSN:</strong> {{ $client->ssn }}</p>
        <iframe src="{{ secure_asset('storage/' . $client->file_path) }}" width="400px" height="400px"></iframe>
    </div>
</body>

</html>