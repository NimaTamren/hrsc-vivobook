<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $header->letter_reference }}</title>
    <style>
        /* ==========================================
           1. PENGATURAN UMUM & KERTAS PRINT
           ========================================== */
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
            background-color: #fff;
        }

        /* HEADER UTAMA */
        .header-container {
            position: relative;
            width: 100%;
            height: 80px;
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

        /* ==========================================
           2. TAMPILAN KHUSUS DI LAYAR (NON-PRINT)
           ========================================== */
        .screen-only {
            background: #f3f4f6;
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            margin: -20px -20px 20px -20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .btn-back {
            text-decoration: none;
            background: #6b7280;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        /* ==========================================
           3. TAMPILAN RESPONSIVE (MOBILE VIEW)
           ========================================== */
        @media screen and (max-width: 768px) {
            body {
                padding: 10px;
            }

            .screen-only {
                margin: -10px -10px 20px -10px;
            }

            /* Ubah Header yang tadinya Absolute menjadi menumpuk ke bawah */
            .header-container {
                height: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 15px;
                padding-bottom: 15px;
            }

            .header-left,
            .header-center,
            .header-right {
                position: static;
                /* Matikan posisi absolut */
                width: 100%;
                transform: none;
                text-align: center;
            }

            .logo {
                height: 50px;
            }

            /* Beri wadah agar tabel bisa di-scroll ke samping di HP */
            .table-wrapper {
                width: 100%;
                overflow-x: auto;
                margin-bottom: 15px;
            }

            table {
                min-width: 800px;
                /* Paksa tabel tetap lebar agar rapi */
            }

            .summary-box {
                float: none;
                display: inline-block;
            }

            /* Kolom Tanda Tangan ditumpuk di HP */
            .footer-grid {
                flex-direction: column;
                gap: 30px;
            }

            .sign-col {
                width: 100%;
            }

            .sign-line {
                margin-top: 40px;
                width: 60%;
                margin-left: auto;
                margin-right: auto;
            }

            .note-box {
                width: 100%;
                text-align: center;
            }
        }

        /* ==========================================
           4. SEMBUNYIKAN ELEMEN LAYAR SAAT DI-PRINT
           ========================================== */
        @media print {
            .screen-only {
                display: none !important;
            }

            body {
                padding: 0;
            }

            .table-wrapper {
                overflow: visible;
                /* Pastikan tabel utuh saat dicetak */
            }
        }
    </style>
</head>

<body>

    <div class="screen-only">
        <a href="{{ route('permits.create') }}" class="btn-back">⬅ Kembali ke Dashboard</a>
        <span style="color: #666; font-size: 12px;">*Dialog cetak otomatis. Jika tidak, tekan Ctrl+P atau Print di menu
            HP.</span>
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

    <div class="table-wrapper">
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
    </div>

    <div style="overflow: hidden; text-align: center;">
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
            // Memberi jeda sedikit agar layout selesai dirender sebelum popup print muncul
            setTimeout(() => {
                window.print();
            }, 500);
        }
    </script>

</body>

</html>
