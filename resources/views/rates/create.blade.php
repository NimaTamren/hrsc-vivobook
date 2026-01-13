<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Tarif Baru</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded-lg shadow">
            <form action="{{ route('rates.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block font-bold mb-2">Departemen</label>
                    <select name="department" id="dept" class="w-full border rounded p-2 focus:ring-blue-500">
                        <option value="Harvesting">Harvesting</option>
                        <option value="Plantation">Plantation</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-2">Wilayah (Origin)</label>
                    <input type="text" name="origin" class="w-full border rounded p-2 focus:ring-blue-500"
                        placeholder="Contoh: Lampung" required>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block font-bold mb-2">Harga IN (Rp)</label>
                        <input type="number" name="amount_in" class="w-full border rounded p-2 focus:ring-blue-500"
                            required>
                    </div>
                    <div>
                        <label class="block font-bold mb-2">Harga OUT (Rp)</label>
                        <input type="number" name="amount_out" id="amount_out"
                            class="w-full border rounded p-2 focus:ring-blue-500 bg-white" required>
                        <p id="out_notice" class="text-xs text-red-500 mt-1 hidden">* Plantation tidak ada claim out (Rp
                            0)</p>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                    <a href="{{ route('rates.index') }}"
                        class="bg-red-500 text-white px-6 py-2 rounded font-bold hover:bg-red-600 shadow transition text-center">
                        BATAL
                    </a>
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700 shadow transition">
                        SIMPAN TARIF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Script Logic Disable Input
        const deptSelect = document.getElementById('dept');
        const outInput = document.getElementById('amount_out');
        const outNotice = document.getElementById('out_notice');

        deptSelect.addEventListener('change', function() {
            if (this.value === 'Plantation') {
                outInput.value = 0;
                outInput.readOnly = true;
                outInput.classList.add('bg-gray-100', 'text-gray-500');
                outNotice.classList.remove('hidden');
            } else {
                outInput.readOnly = false;
                outInput.classList.remove('bg-gray-100', 'text-gray-500');
                outNotice.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
