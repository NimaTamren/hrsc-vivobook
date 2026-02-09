<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $header->letter_reference }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            -webkit-print-color-adjust: exact;
            margin: 0;
            padding: 20px;
        }

        /* HEADER UTAMA */
        .header-container {
            position: relative;
            width: 100%;
            height: 80px;
            /* Tinggi area header */
            border-bottom: 2px solid black;
            margin-bottom: 20px;
        }

        /* JUDUL (Kiri) */
        .header-left {
            position: absolute;
            left: 0;
            top: 10px;
            width: 40%;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* LOGO (Tengah Mutlak) */
        .header-center {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -60%);
            /* Trik agar pas di tengah */
            text-align: center;
        }

        .logo {
            height: 60px;
            width: auto;
        }

        /* TANGGAL (Kanan) */
        .header-right {
            position: absolute;
            right: 0;
            top: 15px;
            text-align: right;
            font-weight: bold;
            font-size: 12px;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #e0e0e0;
            text-align: center;
            font-weight: bold;
            height: 25px;
        }

        .col-center {
            text-align: center;
        }

        /* TOTAL BOX */
        .summary-box {
            background-color: #1f2937;
            color: white;
            padding: 5px 10px;
            font-weight: bold;
            float: right;
            margin-bottom: 10px;
        }

        /* TANDA TANGAN */
        .footer-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            text-align: center;
        }

        .sign-col {
            width: 22%;
        }

        .sign-line {
            border-bottom: 1px solid black;
            margin-top: 60px;
            margin-bottom: 5px;
        }

        .sign-label {
            font-size: 10px;
            font-weight: bold;
        }

        /* NOTE */
        .note-box {
            margin-top: 20px;
            font-size: 9px;
            font-style: italic;
            color: #555;
            width: 300px;
        }

        /* NAVIGATION (Layar Saja) */
        .screen-only {
            background: #f3f4f6;
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            margin: -20px -20px 20px -20px;
        }

        .btn-back {
            text-decoration: none;
            background: #6b7280;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        /* HIDE SAAT PRINT */
        @media print {
            .screen-only {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <div class="screen-only">
        <a href="{{ route('permits.create') }}" class="btn-back">⬅ Kembali ke Dashboard</a>
        <span style="margin-left: 10px; color: #666;">*Dialog cetak muncul otomatis. Jika tidak, tekan Ctrl+P</span>
    </div>

    <div class="header-container">
        <div class="header-left">
            <div class="title">HR-IR Safety Campus Permission Letter</div>
        </div>

        <div class="header-center">
            <img src="{{ asset('img/logo.png') }}" alt="LOGO" class="logo">
        </div>

        <div class="header-right">
            Sungai Menang, {{ \Carbon\Carbon::parse($header->created_at)->translatedFormat('d F Y') }} <br>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">NO</th>
                <th width="10%">NO_ID / NIK</th>
                <th width="18%">NAMA</th>
                <th width="12%">DEPARTEMEN</th>
                <th width="10%">LOCATION</th>
                <th width="15%">KONTRAKTOR</th>
                <th width="10%">TANGGAL</th>
                <th width="10%">TUJUAN</th>
                <th width="12%">KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($permits as $index => $p)
                <tr>
                    <td class="col-center">{{ $index + 1 }}</td>
                    <td class="col-center">
                        {{ $p->employee ? $p->employee->no_id ?? $p->employee->nik : '-' }}
                    </td>
                    <td>
                        {{ $p->employee ? $p->employee->name : $p->guest_name }}
                        {{ $p->employee ? '' : '(Tamu)' }}
                    </td>
                    <td class="col-center">{{ $p->department }}</td>
                    <td class="col-center">{{ $p->office_location }}</td>
                    <td>{{ $p->contractor_name }}</td>
                    <td class="col-center">{{ \Carbon\Carbon::parse($p->date_out)->format('d-M-Y H:i') }}</td>
                    <td class="col-center">{{ $p->destination }}</td>
                    <td>
                        <strong>{{ $p->permission_category }}</strong><br>
                        <span style="font-size: 9px;">{{ $p->notes }}</span>
                    </td>
                </tr>
            @endforeach

            @for ($i = 0; $i < 10 - count($permits); $i++)
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div style="overflow: hidden;">
        <div class="summary-box">
            Total Tenaga Kerja Masuk/Keluar : &nbsp;&nbsp; {{ count($permits) }} Orang
        </div>
    </div>

    <div class="footer-grid">
        <div class="sign-col">
            <div class="sign-label">Tenaga/Kontraktor</div>
            <div class="sign-line"></div>
        </div>
        <div class="sign-col">
            <div class="sign-label">Tanggal Keluar</div>
            <div class="sign-line"></div>
        </div>
        <div class="sign-col">
            <div class="sign-label">Tanggal Masuk</div>
            <div class="sign-line"></div>
        </div>
        <div class="sign-col">
            <div class="sign-label">HR-Safety Campus</div>
            <div class="sign-line"></div>
        </div>
    </div>

    <div class="note-box">
        <strong>Catatan:</strong><br>
        Bila ada coretan pena/pensil dan hapusan type-x, maka surat ini tidak berlaku.
        <br>Lembar ini wajib dibawa kembali saat masuk site.
    </div>

    <script type="text/javascript">
        window.onload = function() {
            window.print();
        }
    </script>

</body>

</html>
