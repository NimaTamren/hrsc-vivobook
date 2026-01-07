<!DOCTYPE html>
<html>
<head>
    <title>ID Card Pegawai</title>
    <style>
        /* --- 1. SETUP KERTAS (JANGAN DIUBAH) --- */
        @page { 
            margin: 0mm; 
            size: 85.6mm 53.98mm; /* Ukuran CR-80 */
        }
        
        body { 
            margin: 0px; 
            padding: 0px; 
            font-family: Arial, sans-serif; 
        }
        
        /* --- 2. BACKGROUND UTAMA --- */
        .card-container {
            width: 85.6mm;
            height: 53.98mm;
            position: relative;
            
            /* Memanggil File Background Anda */
            background-image: url('{{ public_path("img/card_bg.png") }}');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            
            /* PENTING: Agar tidak ada halaman kosong hantu */
            overflow: hidden; 
        }

        /* --- 3. JUDUL (POSISI TENGAH ATAS) --- */
        .title {
            position: absolute;
            width: 100%;          /* Lebar penuh agar bisa text-align center */
            text-align: center;
            
            /* Ganti angka 'top' untuk naik/turun */
            top: 15px;            
            left: 50px;
            font-size: 14px;
            font-weight: bold;
            color: #000;          /* Warna Hitam */
            text-transform: uppercase;

            /*UNDERLINE*/
            border-bottom: 2px solid #000;
            padding-bottom: 2px;
        }

        /* --- 4. FOTO (POSISI KIRI / KUNING) --- */
        .photo-box {
            position: absolute;
            
            /* Atur Posisi Foto */
            top: 60px;    /* Jarak dari atas */
            left: 25px;   /* Jarak dari kiri */
            
            /* Ukuran Foto */
            width: 65px;  
            height: 80px; 
            
            background: #fff;
            border: 1px solid #ccc;
            object-fit: cover;
        }

        /* --- 5. TANGGAL BERLAKU (DI BAWAH FOTO) --- */
        .validity {
            position: absolute;
            top: 145px;   /* Di bawah foto */
            left: 20px;   /* Sejajar area kuning */
            width: 80px;
            text-align: center;
            font-size: 7px;
            font-weight: bold;
        }

        /* --- 6. DATA DIRI (POSISI TENGAH-KANAN / HIJAU) --- */
        .data-area {
            position: absolute;
            
            /* Posisi area teks */
            top: 40px;        /* Jarak dari atas */
            left: 135px;      /* Jarak dari kiri (melewati lengkungan kuning) */
            
            width: 200px;
            color: #000;      /* Warna Teks */
            font-size: 7.5px;   /* Ukuran Huruf Data */
            font-weight: bold;
            line-height: 1.3; /* Jarak antar baris */
        }

        .row { margin-bottom: 2px; }
        
        /* Lebar label (NIK, Nama, dll) agar titik dua sejajar */
        .label {
            display: inline-block;
            width: 60px; 
        }

        /* --- 7. EMERGENCY CALL (KANAN BAWAH) --- */
        .emergency {
            position: absolute;
            
            bottom: 10px;     /* Jarak dari bawah */
            right: 10px;      /* Jarak dari kanan */
            
            text-align: right;
            font-size: 6px;   /* Huruf kecil */
            font-weight: bold;
            color: #000;
        }

        /* Pemutus Halaman */
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    @foreach($employees as $employee)
        <div class="card-container">
            
            <div class="title">ID Card Pekerja</div>

            @if($employee->photo_path)
                <img src="{{ public_path('storage/' . $employee->photo_path) }}" class="photo-box">
            @else
                <div class="photo-box" style="display:flex; align-items:center; justify-content:center; font-size:8px;">No Photo</div>
            @endif

            <div class="validity">
                Berlaku sampai<br>
                {{ \Carbon\Carbon::parse($employee->registration_date)->addYears(1)->format('d-M-y') }}
            </div>

            <div class="data-area">
                <div class="row">
                    <span class="label">NAMA</span> : {{ strtoupper(Str::limit($employee->name, 20)) }}
                </div>
                <div class="row">
                    <span class="label">NIK</span> : {{ $employee->nik }}
                </div>
                <div class="row">
                    <span class="label">Tgl. Lahir</span> : {{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d-M-Y') : '-' }}
                </div>
                <div class="row">
                    <span class="label">Alamat</span> : {{ Str::limit($employee->address, 20) }}
                </div>
                <div class="row">
                    <span class="label">Kab/Kota</span> : {{ $employee->regency ?? '-' }}
                </div>
                <div class="row">
                    <span class="label">Provinsi</span> : {{ $employee->province ?? '-' }}
                </div>
                <div class="row">
                    <span class="label">Kontraktor</span> : {{ $employee->contractor ? Str::limit($employee->contractor->name, 18) : '-' }}
                </div>
                <div class="row">
                    <span class="label">Departemen</span> : {{ $employee->department ?? '-' }}
                </div>
            </div>

            <div class="emergency">
                No. Darurat:<br>
                0852-6703-3526 (HRD)<br>
                0813-7327-3309 (HR Safety Campus)
            </div>

        </div>

        {{-- Page Break Logic --}}
        @if(!$loop->last)<div class="page-break"></div>@endif
    @endforeach
</body>
</html>