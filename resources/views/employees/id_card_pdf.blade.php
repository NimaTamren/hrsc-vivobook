<!DOCTYPE html>
<html>
<head>
    <title>ID Card Employee</title>
    <style>
        /* 1. SETUP KERTAS & FONT */
        @page { margin: 0px; }
        body {
            margin: 0px;
            padding: 0px;
            width: 242.65pt;   /* Lebar Kertas Fixed */
            height: 153.07pt;  /* Tinggi Kertas Fixed */
            font-family: Arial, Helvetica, sans-serif;
            overflow: hidden;
        }

        /* 2. BACKGROUND IMAGE*/
        .bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1; /* Taruh paling belakang */
        }

        /* 3. CLASS PEMBANTU */
        .absolute { position: absolute; }
        .bold { font-weight: bold; }
        .white { color: #000000; }
        .black { color: #000000; }
        
        /* =========================================
           AREA SETTING (EDIT DISINI) 
           ========================================= */

        /* A. FOTO (Kiri) */
        .photo-area {
            top: 54px;       /* Jarak dari ATAS */
            left: 19px;      /* Jarak dari KIRI */
            width: 56px;     /* Lebar Foto */
            height: 74px;    /* Tinggi Foto */
            background: #000000;
            padding: 2px;
            border-radius: 2px;
        }

        /* B. TANGGAL BERLAKU (Di bawah foto) */
        .expiry-area {
            top: 132px;      /* Jarak dari ATAS */
            left: 17px;      /* Jarak dari KIRI */
            width: 56px;
            text-align: center;
            font-size: 5px;
            line-height: 1.2;
        }

        /* C. QR CODE */
        .qr-area {
            top: 158px;      /* Jarak dari ATAS */
            left: 28px;      /* Jarak dari KIRI */
        }

        /* D. JUDUL "ID CARD PEKERJA" */
        .header-area {
            top: 15px;       /* Jarak dari ATAS */
            left: 130px;     /* Jarak dari KIRI (Geser ke kanan biar ga nabrak kuning) */
            width: 155px;    /* Lebar area judul */
            border-bottom: 1px solid rgb(0, 0, 0);
            padding-bottom: 2px;
        }
        .header-text {
            font-size: 16px; /* Ukuran Huruf Judul */
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* E. DATA DIRI (NIK, Nama, dll) */
        .data-area {
            top: 44px;       /* Jarak dari ATAS (Di bawah judul) */
            left: 130px;     /* Jarak dari KIRI (Harus sama dgn Judul biar lurus) */
            width: 110px;    /* Lebar area teks */
        }
        
        /* Settingan Tabel Data */
        table { width: 100%; }
        td { 
            vertical-align: top; 
            padding-bottom: 6px; /* Jarak antar baris data */
        }
        
        .font-data { font-size: 8px; }      /* Ukuran Huruf Data */
        .label-width { width: 38px; }       /* Lebar kolom "Nama", "NIK" */
        .sep-width { width: 4px; }          /* Lebar kolom titik dua ":" */
        .text-label { color: #000000; }     /* Warna Label (Hijau Muda) */

        /* F. FOOTER EMERGENCY */
        .footer-area {
            bottom: 6px;     /* Jarak dari BAWAH */
            right: 15px;
            width: 150px;
            text-align: right;
            font-size: 6px;  /* Ukuran Huruf Kecil */
            line-height: 1.1;
        }

    </style>
</head>
<body>

    <img src="{{ public_path('img/card_bg.png') }}" class="bg-image">

    <div class="absolute photo-area">
        @if($employee->photo_path)
            <img src="{{ public_path('storage/' . $employee->photo_path) }}" style="width:100%; height:100%; object-fit:cover;">
        @else
            <div style="background:#ccc; width:100%; height:100%;"></div>
        @endif
    </div>

    <div class="absolute expiry-area bold black">
        Berlaku s/d<br>
        <span style="font-size: 6px;">
            {{ $employee->max_exit_date ? \Carbon\Carbon::parse($employee->max_exit_date)->format('d-M-y') : '-' }}
        </span>
    </div>

    <div class="absolute qr-area">
         <img src="data:image/svg+xml;base64, {{ $qrCode }}" width="32">
    </div>

    <div class="absolute header-area white">
        <div class="header-text bold">ID CARD PEKERJA</div>
    </div>

    <div class="absolute data-area white font-data bold">
        <table border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td class="label-width text-label">NIK</td>
                <td class="sep-width">:</td>
                <td>{{ $employee->nik }}</td>
            </tr>
            <tr>
                <td class="text-label">Nama</td>
                <td>:</td>
                <td>{{ strtoupper($employee->name) }}</td>
            </tr>
            <tr>
                <td class="text-label">Tgl Lahir</td>
                <td>:</td>
                <td>{{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d-M-Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="text-label">Alamat</td>
                <td>:</td>
                <td>{{ $employee->address }}</td>
            </tr>
            <tr>
                <td class="text-label">Kab/Kota</td>
                <td>:</td>
                <td>{{ strtoupper($employee->regency) }}</td>
            </tr>
            <tr>
                <td class="text-label">Kontraktor</td>
                <td>:</td>
                <td>{{ strtoupper($employee->contractor->name ?? '-') }}</td>
            </tr>
             <tr>
                <td class="text-label">Dept.</td>
                <td>:</td>
                <td>{{ $employee->department ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="absolute footer-area white">
        <b>No. Darurat:</b><br>
        0852-6703-3526 (HRD)<br>
        0813-7327-3309 (HR-Safety Campus)
    </div>

</body>
</html>