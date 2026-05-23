<div id="modalPemasukan" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    
    <div class="bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden">
        
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Tambah Pemasukan</h3>
            <button onclick="tutupModal()" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
        </div>

        <form action="/pemasukan" method="POST" class="p-6 space-y-4">
            @csrf 

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Sumber Pemasukan</label>
                <input type="text" name="source" required placeholder="Misal: Gaji Bulanan" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nominal (Rp)</label>
                <input type="number" name="amount" required placeholder="Contoh: 50000"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="tutupModal()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 rounded-lg">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-md">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModal() {
        document.getElementById('modalPemasukan').classList.remove('hidden');
    }

    function tutupModal() {
        document.getElementById('modalPemasukan').classList.add('hidden');
    }
</script>