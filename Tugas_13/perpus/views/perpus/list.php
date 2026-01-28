<?php include 'views/layout/header.php'; ?>
<?php include 'views/layout/sidebar.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<main class="flex-1 p-8 bg-[#f8fafc] min-h-screen overflow-x-hidden">
    <header class="flex justify-between items-end mb-10 animate__animated animate__fadeInDown">
        <div>
            <span class="text-indigo-600 font-bold tracking-widest text-xs uppercase italic bg-indigo-50 px-3 py-1 rounded-full">Management System</span>
            <h2 class="text-4xl font-black text-slate-900 tracking-tight mt-2">Katalog Buku</h2>
            <p class="text-slate-500 mt-1 font-medium">Temukan dan kelola koleksi literatur terbaik Anda.</p>
        </div>
        <button onclick="openModal('add')" class="group relative bg-slate-900 hover:bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold transition-all duration-500 shadow-2xl hover:-translate-y-1">
            <span class="flex items-center gap-2">
                <span class="text-xl group-hover:rotate-90 transition-transform duration-500">+</span> Tambah Buku Baru
            </span>
        </button>
    </header>

    <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 overflow-hidden animate__animated animate__fadeInUp animate__delay-1s">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-8 py-6 text-xs font-black uppercase text-slate-400 tracking-[0.2em]">Informasi Buku</th>
                    <th class="px-8 py-6 text-xs font-black uppercase text-slate-400 tracking-[0.2em]">Kategori</th>
                    <th class="px-8 py-6 text-xs font-black uppercase text-slate-400 tracking-[0.2em] text-center">Stok</th>
                    <th class="px-8 py-6 text-xs font-black uppercase text-slate-400 tracking-[0.2em] text-right">Manajemen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php while ($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
                <tr class="hover:bg-indigo-50/40 transition-all duration-300 group">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-16 bg-slate-100 rounded-lg flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-500 shadow-inner">📖</div>
                            <div>
                                <div class="font-black text-slate-800 text-lg group-hover:text-indigo-600 transition-colors"><?= htmlspecialchars($row['judul']) ?></div>
                                <div class="text-sm text-slate-400 font-medium">Oleh <span class="text-slate-600"><?= htmlspecialchars($row['penulis']) ?></span></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="inline-block px-4 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest shadow-sm group-hover:border-indigo-200 transition-colors">
                            <?= $row['kategori'] ?? 'General' ?>
                        </span>
                    </td>
                    <td class="px-8 py-6 text-center">
                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-slate-900 text-white font-mono font-bold text-sm group-hover:bg-indigo-600 group-hover:rotate-3 transition-all">
                            <?= str_pad($row['stok'], 2, '0', STR_PAD_LEFT) ?>
                        </span>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-3 translate-x-4 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-500">
                            <button onclick='openDetail(<?= json_encode($row) ?>)' class="w-10 h-10 flex items-center justify-center bg-white shadow-md hover:bg-indigo-500 hover:text-white rounded-xl transition-all">🔍</button>
                            <button onclick='openModal("edit", <?= json_encode($row) ?>)' class="w-10 h-10 flex items-center justify-center bg-white shadow-md hover:bg-amber-500 hover:text-white rounded-xl transition-all">✏️</button>
                            <a href="index.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus data permanen?')" class="w-10 h-10 flex items-center justify-center bg-white shadow-md hover:bg-red-500 hover:text-white rounded-xl transition-all">🗑️</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<div id="crudModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-md z-[100] hidden flex items-center justify-center p-4 transition-all duration-500">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.2)] overflow-hidden scale-90 opacity-0 transition-all duration-300" id="modalContent">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
            <h3 id="modalTitle" class="text-2xl font-black text-slate-900 italic">Tambah Buku</h3>
            <button onclick="closeModal()" class="w-10 h-10 flex items-center justify-center hover:bg-red-50 hover:text-red-500 rounded-full transition-colors text-2xl">&times;</button>
        </div>
        <form id="bookForm" method="POST" action="index.php?action=add" class="p-8 space-y-6">
            <input type="hidden" name="id" id="bookId">
            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 ml-1">Judul Masterpiece</label>
                <input type="text" name="judul" id="judul" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all font-bold text-slate-700 placeholder:text-slate-300" placeholder="Contoh: Laskar Pelangi" required>
            </div>
            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 ml-1">Penulis Nama Besar</label>
                <input type="text" name="penulis" id="penulis" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all font-bold text-slate-700" required>
            </div>
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 ml-1">Genre</label>
                    <select name="kategori" id="kategori" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl outline-none focus:ring-4 focus:ring-indigo-500/10 font-bold text-slate-700">
                        <option value="Technology">Technology</option>
                        <option value="Self Improvement">Self Improvement</option>
                        <option value="Fiction">Fiction</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 ml-1">Stok</label>
                    <input type="number" name="stok" id="stok" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl outline-none focus:ring-4 focus:ring-indigo-500/10 font-bold text-slate-700" required>
                </div>
            </div>
            <button type="submit" class="w-full bg-slate-900 hover:bg-indigo-600 text-white font-black py-5 rounded-2xl transition-all duration-500 shadow-xl active:scale-95">
                Konfirmasi & Simpan
            </button>
        </form>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 bg-indigo-900/20 backdrop-blur-xl z-[110] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[3rem] shadow-2xl p-10 relative transform transition-all duration-500 scale-95 opacity-0" id="detailContent">
        <div class="text-center">
            <div id="detIcon" class="w-24 h-32 bg-indigo-600 rounded-2xl mx-auto mb-6 flex items-center justify-center text-5xl shadow-2xl text-white rotate-3">📖</div>
            <span id="detKategori" class="text-xs font-black uppercase tracking-[0.3em] text-indigo-500"></span>
            <h3 id="detJudul" class="text-4xl font-black text-slate-900 mt-4 leading-tight"></h3>
            <p id="detPenulis" class="text-slate-400 font-bold mt-2 text-lg italic"></p>
            
            <div class="grid grid-cols-2 gap-4 mt-8">
                <div class="bg-slate-50 p-6 rounded-[2rem]">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Ketersediaan</p>
                    <p id="detStok" class="text-2xl font-black text-slate-900 mt-1"></p>
                </div>
                <div class="bg-slate-50 p-6 rounded-[2rem]">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">ID Inventaris</p>
                    <p id="detID" class="text-2xl font-black text-indigo-600 mt-1"></p>
                </div>
            </div>
            <button onclick="closeDetail()" class="mt-10 w-full py-5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-black rounded-2xl transition-all">Tutup Pratinjau</button>
        </div>
    </div>
</div>

<script>
    // Logic Modal CRUD
    function openModal(mode, data = null) {
        const modal = document.getElementById('crudModal');
        const content = document.getElementById('modalContent');
        const form = document.getElementById('bookForm');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);

        if (mode === 'edit') {
            document.getElementById('modalTitle').innerText = 'Edit Koleksi';
            form.action = 'index.php?action=edit&id=' + data.id;
            document.getElementById('bookId').value = data.id;
            document.getElementById('judul').value = data.judul;
            document.getElementById('penulis').value = data.penulis;
            document.getElementById('kategori').value = data.kategori;
            document.getElementById('stok').value = data.stok;
        } else {
            document.getElementById('modalTitle').innerText = 'Tambah Koleksi';
            form.action = 'index.php?action=add';
            form.reset();
        }
    }

    function closeModal() {
        const content = document.getElementById('modalContent');
        content.classList.add('scale-90', 'opacity-0');
        setTimeout(() => {
            document.getElementById('crudModal').classList.add('hidden');
        }, 300);
    }

    // Logic Modal Detail
    function openDetail(data) {
        const modal = document.getElementById('detailModal');
        const content = document.getElementById('detailContent');
        
        document.getElementById('detJudul').innerText = data.judul;
        document.getElementById('detPenulis').innerText = 'Karya ' + data.penulis;
        document.getElementById('detKategori').innerText = data.kategori || 'GENERAL';
        document.getElementById('detStok').innerText = data.stok + ' Unit';
        document.getElementById('detID').innerText = '#' + String(data.id).padStart(4, '0');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeDetail() {
        const content = document.getElementById('detailContent');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            document.getElementById('detailModal').classList.add('hidden');
        }, 300);
    }
</script>

<?php include 'views/layout/footer.php'; ?>