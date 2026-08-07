<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Anggota - {{ $member->nomor_anggota }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #ffffff;
        }
        .member-card {
            width: 450px;
            height: 260px;
            background: linear-gradient(135deg, #16a34a 0%, #0c4a26 100%);
            border-radius: 12px;
            padding: 24px;
            color: #ffffff;
            position: relative;
            box-sizing: border-box;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .bg-icon {
            position: absolute;
            font-size: 15rem;
            bottom: -2rem;
            right: -2rem;
            opacity: 0.08;
            color: #ffffff;
            pointer-events: none;
            z-index: 0;
        }
        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.25);
            padding-bottom: 12px;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        .card-header-logo {
            font-size: 22px;
        }
        .card-header-title {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .card-header-sub {
            font-size: 9px;
            opacity: 0.8;
            display: block;
            margin-top: 1px;
        }
        .card-body {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        .member-details {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .member-photo {
            width: 75px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            border: 2px solid #ffffff;
            background-color: rgba(255,255,255,0.1);
        }
        .photo-placeholder {
            width: 75px;
            height: 100px;
            border-radius: 4px;
            border: 2px solid #ffffff;
            background-color: rgba(255,255,255,0.2);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .photo-placeholder i {
            font-size: 28px;
            opacity: 0.6;
        }
        .info-text h3 {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }
        .info-text .no-mbr {
            font-family: monospace;
            font-size: 11px;
            opacity: 0.9;
            display: block;
            margin-bottom: 6px;
        }
        .info-text .desc-line {
            font-size: 10px;
            opacity: 0.85;
            display: block;
            margin-top: 2px;
        }
        .qr-box {
            background-color: #ffffff;
            padding: 6px;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        @media print {
            body {
                background: none;
            }
            .member-card {
                box-shadow: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 8px 16px;
            background-color: #15803d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
        }
    </style>
</head>
<body>

    <button class="btn-print no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i>Cetak Kartu</button>

    <div class="member-card">
        <div class="bg-icon"><i class="fa-solid fa-book-bookmark"></i></div>
        <div class="card-header" style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.25); padding-bottom: 12px; margin-bottom: 15px; position: relative; z-index: 1;">
            <div style="background:#ffffff; padding:4px; border-radius:8px; display:flex; align-items:center; justify-content:center; width:36px; height:36px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); flex-shrink: 0;">
                <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo" style="height:24px; width:auto; object-fit:contain;">
            </div>
            <div>
                <h2 class="card-header-title" style="font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin: 0; color: #ffffff;">KARTU ANGGOTA</h2>
                <span class="card-header-sub" style="font-size: 10px; opacity: 0.9; display: block; margin-top: 1px; color: #ffffff; font-weight: 600;">TBM Bale Aksara</span>
            </div>
        </div>
        <div class="card-body">
            <div class="member-details">
                @if($member->foto)
                    <img src="{{ asset($member->foto) }}" alt="Foto" class="member-photo">
                @else
                    <div class="photo-placeholder">
                        <i class="fa-solid fa-user"></i>
                    </div>
                @endif
                <div class="info-text">
                    <h3>{{ $member->nama }}</h3>
                    <span class="no-mbr">{{ $member->nomor_anggota }}</span>
                    <span class="desc-line">Kelas: {{ $member->kelas ?? '-' }}</span>
                    <span class="desc-line">HP: {{ $member->nomor_hp }}</span>
                </div>
            </div>
            <div class="qr-box">
                {!! QrCode::size(70)->generate($qrContent) !!}
            </div>
        </div>
    </div>

</body>
</html>
