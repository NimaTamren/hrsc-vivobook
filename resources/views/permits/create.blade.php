<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permit: Input Tenaga Kerja') }}
        </h2>
    </x-slot>

    <div class="py-6 md:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Error!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ route('permits.store') }}" method="POST" id="permitForm">
                @csrf
                <input type="hidden" name="participants" id="participants_json">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="lg:col-span-2 space-y-6">
                        
                        <div class="bg-white p-5 rounded-xl shadow-lg border-t-4 border-indigo-600">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm">1</span>
                                Identitas Tenaga Kerja
                            </h3>

                            <div class="flex bg-gray-100 p-1 rounded-lg mb-4">
                                <button type="button" onclick="switchMode('registered')" id="btn-reg" class="flex-1 py-2 rounded-md bg-white shadow text-indigo-700 font-bold text-sm transition-all">Scan ID / NIK</button>
                                <button type="button" onclick="switchMode('guest')" id="btn-guest" class="flex-1 py-2 rounded-md text-gray-500 font-bold text-sm transition-all">Input Manual</button>
                            </div>

                            <div id="input-registered">
                                <label class="block font-medium text-xs text-gray-500 uppercase mb-1">Scan QR / Ketik ID</label>
                                <div class="flex gap-2">
                                    <input type="text" id="nik_input" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg p-3 text-lg font-bold" placeholder="Scan disini..." autofocus>
                                    <button type="button" onclick="fetchEmployee()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 rounded-lg shadow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                    </button>
                                </div>
                            </div>

                            <div id="input-guest" class="hidden">
                                <label class="block font-medium text-xs text-gray-500 uppercase mb-1">Nama Lengkap Tamu</label>
                                <input type="text" id="guest_input" class="w-full border-gray-300 rounded-lg p-3" placeholder="Masukkan nama...">
                            </div>

                            <div id="scan-preview" class="hidden mt-4 bg-indigo-50 border border-indigo-100 rounded-lg p-4 flex items-center gap-4">
                                <img id="prev_photo" src="" class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-sm bg-gray-200">
                                <div>
                                    <h4 id="prev_name" class="font-bold text-gray-900 text-lg">Nama Pegawai</h4>
                                    <p id="prev_id" class="text-sm text-gray-600">ID: -</p>
                                    <input type="hidden" id="temp_emp_id">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <span class="bg-orange-100 text-orange-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm">2</span>
                                Detail Izin & Rombongan
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Kontraktor (Auto)</label>
                                    <input type="text" name="contractor_name" id="header_contractor" required class="w-full bg-gray-50 border-gray-300 rounded-lg mt-1" placeholder="Terisi otomatis saat scan...">
                                </div>
                                
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Departemen (Auto)</label>
                                    <input type="text" name="department" id="header_dept" class="w-full bg-gray-50 border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Lokasi Kerja (Auto)</label>
                                    <input type="text" name="office_location" id="header_office" class="w-full bg-gray-50 border-gray-300 rounded-lg mt-1">
                                </div>

                                <hr class="md:col-span-2 border-gray-200 my-2">

                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Tujuan (Kabupaten)</label>
                                    <select name="destination" required class="w-full border-gray-300 rounded-lg mt-1 focus:ring-orange-500 focus:border-orange-500">
                                        <option value="">-- Pilih Tujuan --</option>
                                        @foreach($regencies as $regency)
                                            <option value="{{ $regency->name }}">{{ $regency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Tipe Izin</label>
                                    <select name="type" required class="w-full border-gray-300 rounded-lg mt-1">
                                        <option value="Keluar Kembali">Keluar Kembali (Sementara)</option>
                                        <option value="Keluar Selamanya">Keluar Selamanya (Resign/PHK)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-xl shadow-md border-b-4 border-green-500">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <span class="bg-green-100 text-green-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm">3</span>
                                Alasan & Eksekusi
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Kategori</label>
                                    <select id="input_category" class="w-full border-gray-300 rounded-lg mt-1">
                                        <option value="Izin">Izin Pribadi</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Dinas">Dinas Kantor</option>
                                        <option value="Cuti">Cuti</option>
                                        <option value="Resign">Resign</option>
                                        <option value="Mangkir">Mangkir / Kabur</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Keterangan Detail (Opsional)</label>
                                    <input type="text" id="input_notes" class="w-full border-gray-300 rounded-lg mt-1" placeholder="Contoh: Berobat ke klinik">
                                </div>
                            </div>

                            <button type="button" onclick="addToCart()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg shadow-lg flex items-center justify-center gap-2 text-lg active:scale-95 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                MASUKKAN KE DAFTAR
                            </button>
                        </div>

                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white p-5 rounded-xl shadow-lg border border-gray-200 sticky top-4">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="font-bold text-gray-800">Daftar Rombongan</h3>
                                <span id="count-badge" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">0</span>
                            </div>

                            <div class="overflow-y-auto max-h-[400px] pr-1 space-y-3" id="cart-list">
                                <div id="empty-state" class="text-center py-8 text-gray-400 text-sm italic border-2 border-dashed border-gray-200 rounded-lg">
                                    Belum ada data.<br>Scan ID di kolom kiri.
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t">
                                <button type="submit" onclick="return validateSubmission()" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-xl flex flex-col items-center justify-center gap-1 active:scale-95 transition-transform">
                                    <span class="flex items-center gap-2 text-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                        CETAK SURAT JALAN
                                    </span>
                                    <span class="text-[10px] text-gray-400 font-normal">Pastikan semua data sudah benar</span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6 mt-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">📋 Riwayat Hari Ini</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jam</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Kontraktor</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jml</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($todayPermits as $permit)
                            <tr>
                                <td class="px-4 py-3">{{ $permit->created_at->format('H:i') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-900">{{ $permit->contractor_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $permit->letter_reference }}</div>
                                </td>
                                <td class="px-4 py-3"><span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-bold">{{ $permit->total_people }}</span></td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('permits.print', $permit->letter_reference) }}" target="_blank" class="text-indigo-600 font-bold hover:underline">Cetak</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-4 py-3 text-center text-gray-400">Belum ada data hari ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        let participants = [];
        let currentMode = 'registered';

        // 1. SWITCH MODE
        function switchMode(mode) {
            currentMode = mode;
            const btnReg = document.getElementById('btn-reg');
            const btnGuest = document.getElementById('btn-guest');
            const divReg = document.getElementById('input-registered');
            const divGuest = document.getElementById('input-guest');
            
            // Reset UI
            document.getElementById('nik_input').value = '';
            document.getElementById('scan-preview').classList.add('hidden');
            document.getElementById('guest_input').value = '';

            if (mode === 'registered') {
                btnReg.classList.add('bg-white', 'shadow', 'text-indigo-700'); btnReg.classList.remove('text-gray-500');
                btnGuest.classList.remove('bg-white', 'shadow', 'text-indigo-700'); btnGuest.classList.add('text-gray-500');
                divReg.classList.remove('hidden'); divGuest.classList.add('hidden');
                setTimeout(() => document.getElementById('nik_input').focus(), 100);
            } else {
                btnGuest.classList.add('bg-white', 'shadow', 'text-indigo-700'); btnGuest.classList.remove('text-gray-500');
                btnReg.classList.remove('bg-white', 'shadow', 'text-indigo-700'); btnReg.classList.add('text-gray-500');
                divReg.classList.add('hidden'); divGuest.classList.remove('hidden');
                setTimeout(() => document.getElementById('guest_input').focus(), 100);
            }
        }

        // 2. SCANNING LOGIC
        const nikInput = document.getElementById('nik_input');
        nikInput.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                fetchEmployee();
            }
        });

        async function fetchEmployee() {
            const nik = nikInput.value;
            if (!nik) return;

            try {
                const response = await fetch('{{ route("permits.check") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ nik: nik })
                });
                const result = await response.json();

                if (response.ok) {
                    // Tampilkan Preview
                    document.getElementById('prev_name').innerText = result.data.name;
                    document.getElementById('prev_id').innerText = "ID: " + (result.data.no_id || result.data.nik);
                    document.getElementById('temp_emp_id').value = JSON.stringify(result.data);
                    
                    const photoEl = document.getElementById('prev_photo');
                    photoEl.src = result.data.photo_url ? result.data.photo_url : "https://ui-avatars.com/api/?name=" + result.data.name;
                    
                    document.getElementById('scan-preview').classList.remove('hidden');

                    // AUTO-FILL HEADER (Fitur Penting)
                    const headerContractor = document.getElementById('header_contractor');
                    // Hanya isi jika kosong, biar tidak menimpa editan manual user
                    if (headerContractor.value === '') {
                        headerContractor.value = result.data.contractor || '';
                        document.getElementById('header_dept').value = result.data.department || '';
                        document.getElementById('header_office').value = result.data.office_location || '';
                        
                        // Efek Visual (Flash)
                        headerContractor.classList.add('ring-2', 'ring-green-500');
                        setTimeout(() => headerContractor.classList.remove('ring-2', 'ring-green-500'), 1000);
                    }

                } else {
                    alert("❌ Data tidak ditemukan! Cek NIK atau ID.");
                    document.getElementById('scan-preview').classList.add('hidden');
                    nikInput.value = '';
                }
            } catch (error) {
                console.error(error);
                alert("Gagal koneksi server.");
            }
        }

        // 3. ADD TO CART (Combined Function)
        function addToCart() {
            let personData = {};

            if (currentMode === 'registered') {
                const dataString = document.getElementById('temp_emp_id').value;
                if (!dataString) { alert("Silakan scan ID terlebih dahulu!"); return; }
                const data = JSON.parse(dataString);
                
                // Cek Duplikasi
                if (participants.find(p => p.employee_id === data.id)) {
                    alert("⚠️ Orang ini sudah ada di daftar!"); return;
                }

                personData = {
                    employee_id: data.id,
                    name: data.name,
                    identifier: data.no_id || data.nik,
                    type: 'registered'
                };
            } else {
                const name = document.getElementById('guest_input').value;
                if (!name) { alert("Isi nama tamu!"); return; }

                personData = {
                    employee_id: null,
                    guest_name: name,
                    name: name,
                    identifier: 'TAMU',
                    type: 'guest'
                };
            }

            // Ambil Kategori & Notes
            personData.permission_category = document.getElementById('input_category').value;
            personData.notes = document.getElementById('input_notes').value;

            // Push & Refresh
            participants.push(personData);
            refreshCartUI();
            resetInputs();
        }

        function resetInputs() {
            document.getElementById('nik_input').value = '';
            document.getElementById('guest_input').value = '';
            document.getElementById('input_notes').value = ''; 
            document.getElementById('scan-preview').classList.add('hidden');
            document.getElementById('temp_emp_id').value = '';
            
            // Fokus Balik
            if(currentMode === 'registered') document.getElementById('nik_input').focus();
            else document.getElementById('guest_input').focus();
        }

        function removeFromCart(index) {
            participants.splice(index, 1);
            refreshCartUI();
        }

        function refreshCartUI() {
            const listContainer = document.getElementById('cart-list');
            const countBadge = document.getElementById('count-badge');
            const hiddenInput = document.getElementById('participants_json');

            listContainer.innerHTML = ''; // Clear

            if (participants.length === 0) {
                listContainer.innerHTML = `<div id="empty-state" class="text-center py-8 text-gray-400 text-sm italic border-2 border-dashed border-gray-200 rounded-lg">Belum ada data.<br>Scan ID di kolom kiri.</div>`;
            } else {
                participants.forEach((person, index) => {
                    let badgeClass = person.type === 'registered' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
                    
                    let item = `
                        <div class="flex justify-between items-start bg-gray-50 p-3 rounded-lg border border-gray-200">
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm">${person.name}</h4>
                                <span class="text-xs ${badgeClass} px-2 py-0.5 rounded font-bold">${person.identifier}</span>
                                <div class="text-xs text-gray-500 mt-1">
                                    <span class="font-bold text-gray-700">${person.permission_category}</span> 
                                    ${person.notes ? '- ' + person.notes : ''}
                                </div>
                            </div>
                            <button type="button" onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    `;
                    listContainer.innerHTML += item;
                });
            }

            countBadge.innerText = participants.length;
            hiddenInput.value = JSON.stringify(participants);
        }

        function validateSubmission() {
            if (participants.length === 0) {
                alert("⚠️ Daftar kosong! Masukkan minimal 1 orang.");
                return false;
            }
            return confirm("Proses Surat Jalan untuk " + participants.length + " orang ini?");
        }
    </script>
</x-app-layout>