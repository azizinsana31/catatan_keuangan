<div id="modalPengeluaran" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    
    <div class="bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden">
        
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Tambah pengeluaran</h3>
            <button onclick="tutupModal()" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
        </div>

        <form action="/pengeluaran" method="POST" class="p-6 space-y-4">
            @csrf 

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pengeluaran Untuk</label>
                <input type="text" name="used_for" required placeholder="Misal: Cicilan Rumah" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nominal (Rp)</label>
                <input type="number" name="amount" required placeholder="Contoh: 1250000"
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
        document.getElementById('modalPengeluaran').classList.remove('hidden');
    }

    function tutupModal() {
        document.getElementById('modalPengeluaran').classList.add('hidden');
    }
</script>