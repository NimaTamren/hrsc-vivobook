<!DOCTYPE html>
<html>

<head>
    <title>ID Card Pegawai</title>
    <style>
        /* RESET CSS */
        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 10mm;
            font-family: Arial, sans-serif;
            -webkit-print-color-adjust: exact;
        }

        /* 1. GRID SYSTEM MODERN */
        .page-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            /* 2 Kolom */
            column-gap: 10mm;
            /* Jarak Antar Kartu */
            row-gap: 3mm;
            justify-content: start;
        }

        /* 2. KOTAK KARTU */
        .card-container {
            width: 85.6mm;
            height: 53.98mm;
            position: relative;
            background-size: 100% 100%;
            background-repeat: no-repeat;

            /* Agar kartu tidak terpotong */
            break-inside: avoid;
            page-break-inside: avoid;
        }

        /* --- ELEMEN INTERNAL --- */
        .title {
            position: absolute;
            width: 100%;
            text-align: center;
            top: 4mm;
            left: 15mm;
            font-size: 11pt;
            font-weight: bold;
            color: #000;
            text-transform: uppercase;
        }

        .underline {
            position: absolute;
            top: 9mm;
            left: 39mm;
            width: 38mm;
            height: 1.5pt;
            background-color: #000;
        }

        .photo-box {
            position: absolute;
            top: 17mm;
            left: 7mm;
            width: 17mm;
            height: 22mm;
            background: #fff;
            border: 0.5pt solid #ccc;
            object-fit: cover;
        }

        .validity {
            position: absolute;
            top: 40mm;
            left: 5mm;
            width: 21mm;
            text-align: center;
            font-size: 5pt;
            font-weight: bold;
        }

        .data-area {
            position: absolute;
            top: 11.5mm;
            left: 36mm;
            width: 48mm;
            color: #000;
            font-size: 6pt;
            font-weight: bold;
            line-height: 1.1;
        }

        .row {
            margin-bottom: 1mm;
            display: table;
            width: 100%;
        }

        .label {
            display: table-cell;
            width: 16mm;
            vertical-align: top;
        }

        .value {
            display: table-cell;
            vertical-align: top;
            word-wrap: break-word;
            white-space: normal;
        }

        .emergency {
            position: absolute;
            bottom: 2mm;
            right: 2mm;
            text-align: right;
            font-size: 5pt;
            font-weight: bold;
            color: #000;
            line-height: 1.1;
        }
    </style>
</head>

<body>

    @php
        // 1. Ambil path gambar background
        $pathBg = public_path('img/card_bg.png');

        // 2. Cek apakah file ada untuk menghindari error
        $base64Bg = '';
        if (file_exists($pathBg)) {
            $typeBg = pathinfo($pathBg, PATHINFO_EXTENSION);
            $dataBg = file_get_contents($pathBg);
            $base64Bg = 'data:image/' . $typeBg . ';base64,' . base64_encode($dataBg);
        }
    @endphp

    <div class="page-container">
        @foreach ($employees as $employee)
            {{-- LOGIKA FOTO PEGAWAI JADI BASE64 JUGA --}}
            @php
                $photoBase64 = null;
                if ($employee->photo_path) {
                    $pathPhoto = storage_path('app/public/' . $employee->photo_path);
                    if (file_exists($pathPhoto)) {
                        $typePhoto = pathinfo($pathPhoto, PATHINFO_EXTENSION);
                        $dataPhoto = file_get_contents($pathPhoto);
                        $photoBase64 = 'data:image/' . $typePhoto . ';base64,' . base64_encode($dataPhoto);
                    }
                }
            @endphp

            {{-- WADAH KARTU --}}
            <div class="card-container" style="background-image: url('{{ $base64Bg }}');">

                <div class="title">ID Card Pekerja</div>
                <div class="underline"></div>

                {{-- FOTO --}}
                @if ($photoBase64)
                    <img src="{{ $photoBase64 }}" class="photo-box">
                @else
                    <div class="photo-box"
                        style="display:flex; align-items:center; justify-content:center; font-size:6pt;">No Photo</div>
                @endif

                <div class="validity">
                    Berlaku sampai<br>
                    {{ \Carbon\Carbon::parse($employee->registration_date)->addYears(1)->format('d-M-y') }}
                </div>

                <div class="data-area">
                    <div class="row"><span class="label">NAMA</span><span class="value">:
                            {{ strtoupper($employee->name) }}</span></div>
                    <div class="row"><span class="label">NIK</span><span class="value">:
                            {{ $employee->nik }}</span></div>
                    <div class="row"><span class="label">Tgl. Lahir</span><span class="value">:
                            {{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d-M-Y') : '-' }}</span>
                    </div>
                    <div class="row"><span class="label">Alamat</span><span class="value">:
                            {{ $employee->address ?? '-' }}</span></div>
                    <div class="row"><span class="label">Kab/Kota</span><span class="value">:
                            {{ $employee->regency ?? '-' }}</span></div>
                    <div class="row"><span class="label">Provinsi</span><span class="value">:
                            {{ $employee->province ?? '-' }}</span></div>
                    <div class="row"><span class="label">Kontraktor</span><span class="value">:
                            {{ $employee->contractor ? $employee->contractor->name : '-' }}</span></div>
                    <div class="row"><span class="label">Departemen</span><span class="value">:
                            {{ $employee->department ?? '-' }}</span></div>
                </div>

                <div class="emergency">
                    No. Darurat:<br>
                    0852-6703-3526 (HRD)<br>
                    0813-7327-3309 (HR Safety Campus)
                </div>
            </div>
        @endforeach
    </div>

</body>

</html>
