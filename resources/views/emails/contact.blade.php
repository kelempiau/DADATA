<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Baru dari Website DADATA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #00bfff, #0077ff);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 0 0 10px 10px;
        }
        .field {
            margin-bottom: 15px;
        }
        .label {
            font-weight: bold;
            color: #00bfff;
        }
        .value {
            background: white;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #00bfff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Pesan Baru dari Website DADATA</h1>
        <p>Ada pesan baru yang masuk melalui form kontak website</p>
    </div>
    
    <div class="content">
        <div class="field">
            <div class="label">Nama:</div>
            <div class="value">{{ $data['nama'] }}</div>
        </div>
        
        <div class="field">
            <div class="label">Email:</div>
            <div class="value">{{ $data['email'] }}</div>
        </div>
        
        <div class="field">
            <div class="label">Pesan:</div>
            <div class="value">{{ $data['pesan'] }}</div>
        </div>
        
        <div class="field">
            <div class="label">Tanggal:</div>
            <div class="value">{{ now()->format('d F Y, H:i') }}</div>
        </div>
    </div>
</body>
</html>
