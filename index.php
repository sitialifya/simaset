<?php
require_once 'koneksi.php';

$activeTab = in_array($_GET['tab'] ?? '', ['dashboard', 'produk', 'pengguna']) ? $_GET['tab'] : 'dashboard';

$totalProduk   = $conn->query("SELECT COUNT(*) total FROM produk")->fetch_assoc()['total'];
$totalStok     = $conn->query("SELECT COALESCE(SUM(stok), 0) total FROM produk")->fetch_assoc()['total'];
$totalPengguna = $conn->query("SELECT COUNT(*) total FROM pengguna")->fetch_assoc()['total'];

$produkList   = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC");
$penggunaList = $conn->query("SELECT * FROM pengguna ORDER BY id_pengguna DESC");

$alert = $_SESSION['alert'] ?? null;
unset($_SESSION['alert']);
?>
<!DOCTYPE html>

<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SIMASET — Inventory Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        <style>
            :root { --orange: #ea580c; --orange-soft: #fff7ed; --sw: 250px; }
            body { background: #f8fafc; font-family: 'Segoe UI', system-ui, sans-serif; overflow-x: hidden; }
            .wrapper { display: flex; min-height: 100vh; }
            #sidebar { width: var(--sw); min-width: var(--sw); background: #fff; border-right: 1px solid #e2e8f0; transition: margin-left .3s; }
            #sidebar.collapsed { margin-left: calc(var(--sw) * -1); }
            .sidebar-brand { padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: .75rem; }
            .brand-icon { width: 36px; height: 36px; background: linear-gradient(135deg, #ea580c, #7c2d12); color: #fff; border-radius: 10px; display: grid; place-items: center; font-size: 1.1rem; }
            .nav-title { font-size: .72rem; font-weight: 600; color: #64748b; padding: .75rem 1.5rem .25rem; text-transform: uppercase; letter-spacing: .04em; }
            .s-link { display: flex; align-items: center; gap: .75rem; padding: .6rem 1rem; margin: .15rem .75rem; color: #334155; text-decoration: none; border-radius: 8px; font-size: .92rem; font-weight: 500; transition: .2s; }
            .s-link:hover { background: #f1f5f9; color: #0f172a; }
            .s-link.active { background: var(--orange-soft); color: var(--orange); font-weight: 600; }
            #content { flex-grow: 1; display: flex; flex-direction: column; min-width: 0; }
            .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .75rem 1.25rem; display: flex; justify-content: space-between; align-items: center; }
            .stat-card { border-radius: 12px; padding: 1.15rem; display: flex; align-items: center; gap: 1rem; }
            .stat-icon { width: 46px; height: 46px; border-radius: 10px; display: grid; place-items: center; color: #fff; font-size: 1.3rem; }
            .btn-orange { background: var(--orange); color: #fff; border: none; }
            .btn-orange:hover { background: #c2410c; color: #fff; }
            .error-text { color: #dc2626; font-size: .78rem; margin-top: .2rem; display: none; }
            .is-invalid + .error-text { display: block; }
            @media (max-width: 768px) {
                #sidebar { position: fixed; top: 0; left: 0; height: 100vh; z-index: 1050; box-shadow: 4px 0 15px rgba(0,0,0,.15); transform: translateX(-100%); transition: transform .3s ease; margin-left: 0 !important; }
                #sidebar.show-hp { transform: translateX(0); }
                .tbl-hp { font-size: .78rem; }
                .tbl-hp th, .tbl-hp td { padding: .45rem .3rem; white-space: normal; word-break: break-word; }
                .tbl-hp .btn { padding: .25rem .45rem; font-size: .75rem; }
            }
        </style>
    </head>
    <body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon"><i class="bi bi-layers-fill"></i></div>
                <div>
                    <div class="fw-bold fs-5 lh-1">SIM<span style="color:var(--orange)">ASET</span></div>
                    <small class="text-muted">Inventory App</small>
                </div>
            </div>
            <div class="nav-title">Main</div>
            <a href="?tab=dashboard" class="s-link <?= $activeTab==='dashboard'?'active':'' ?>"><i class="bi bi-house"></i> Dashboard</a>
            <a href="?tab=produk" class="s-link <?= $activeTab==='produk'?'active':'' ?>"><i class="bi bi-box-seam"></i> Inventory Produk</a>
            <div class="nav-title mt-2">Users & Account</div>
            <a href="?tab=pengguna" class="s-link <?= $activeTab==='pengguna'?'active':'' ?>"><i class="bi bi-people"></i> Data Pengguna</a>
        </nav>

        <div id="content">
            <header class="topbar">
                <button id="btnToggle" class="btn btn-sm btn-outline-secondary" title="Toggle Sidebar"><i class="bi bi-layout-sidebar"></i></button>
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-dark text-white d-inline-grid fw-bold" style="width:32px;height:32px;place-items:center;font-size:.75rem">AD</span>
                    <span class="fw-medium small">Admin SIMASET</span>
                </div>
            </header>

            <main class="p-2 p-sm-4">
                <?php if ($activeTab === 'dashboard'): ?>
                    <div class="mb-3">
                        <h3 class="fw-bold mb-1">Dashboard</h3>
                        <p class="text-muted small mb-0">Ringkasan inventaris produk dan akun pengguna SIMASET</p>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4"><div class="stat-card" style="background:#fff3eb"><div class="stat-icon" style="background:#ea580c"><i class="bi bi-box"></i></div><div><div class="text-muted small">Total Jenis Produk</div><div class="fw-bold fs-4"><?= $totalProduk ?> Item</div><small style="color:#ea580c">Terdaftar di katalog</small></div></div></div>
                        <div class="col-md-4"><div class="stat-card" style="background:#ecfdf5"><div class="stat-icon" style="background:#16a34a"><i class="bi bi-layers"></i></div><div><div class="text-muted small">Total Stok Barang</div><div class="fw-bold fs-4"><?= $totalStok ?> Unit</div><small class="text-success">Tersedia di gudang</small></div></div></div>
                        <div class="col-md-4"><div class="stat-card" style="background:#fefce8"><div class="stat-icon" style="background:#eab308"><i class="bi bi-people"></i></div><div><div class="text-muted small">Total Pengguna</div><div class="fw-bold fs-4"><?= $totalPengguna ?> Akun</div><small style="color:#ca8a04">Pengguna terdaftar aktif</small></div></div></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="card border-0 shadow-sm rounded-3 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2"><h5 class="fw-bold mb-0">Kelola Inventory Produk</h5><span class="badge bg-light text-dark border"><?= $totalProduk ?> Item</span></div>
                            <p class="text-muted small mb-3">Buka tabel daftar produk untuk melihat, mengubah, atau menghapus data barang.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="?tab=produk" class="btn btn-orange btn-sm px-3 py-2">Lihat Tabel Produk &rarr;</a>
                                <button class="btn btn-outline-secondary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">+ Add Product</button>
                            </div>
                        </div></div>
                        <div class="col-md-6"><div class="card border-0 shadow-sm rounded-3 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2"><h5 class="fw-bold mb-0">Kelola Data Pengguna</h5><span class="badge bg-light text-dark border"><?= $totalPengguna ?> Akun</span></div>
                            <p class="text-muted small mb-3">Buka tabel daftar pengguna untuk melihat, mengubah, atau menghapus akun pengguna.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="?tab=pengguna" class="btn btn-outline-dark btn-sm px-3 py-2">Lihat Tabel Pengguna &rarr;</a>
                                <button class="btn btn-outline-secondary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">+ Add User</button>
                            </div>
                        </div></div>
                    </div>

                <?php elseif ($activeTab === 'produk'): ?>
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                        <div><h3 class="fw-bold mb-1">Inventory Produk</h3><p class="text-muted small mb-0">Daftar seluruh produk yang tersedia di gudang</p></div>
                        <button class="btn btn-orange text-nowrap flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahProduk"><i class="bi bi-plus-lg"></i> Tambah Produk</button>
                    </div>
                    <div class="card border-0 shadow-sm rounded-3"><div class="table-responsive p-2 p-sm-3">
                        <table class="table table-hover align-middle tbl-hp mb-0">
                            <thead class="table-light"><tr><th>No</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                <?php if ($produkList->num_rows > 0): $no = 1; while ($r = $produkList->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-medium"><?= htmlspecialchars($r['nama_produk']) ?></td>
                                        <td>Rp <?= number_format($r['harga'], 0, ',', '.') ?></td>
                                        <td><span class="badge bg-success-subtle text-success"><?= $r['stok'] ?> Unit</span></td>
                                        <td class="text-center"><div class="d-flex gap-1 justify-content-center">
                                            <button class="btn btn-sm btn-warning text-dark btn-edit-p" data-id="<?= $r['id_produk'] ?>" data-nama="<?= htmlspecialchars($r['nama_produk']) ?>" data-harga="<?= $r['harga'] ?>" data-stok="<?= $r['stok'] ?>" data-bs-toggle="modal" data-bs-target="#modalEditProduk"><i class="bi bi-pencil-square"></i> <span class="d-none d-sm-inline">Edit</span></button>
                                            <button class="btn btn-sm btn-danger btn-del" data-table="produk" data-id="<?= $r['id_produk'] ?>" data-name="<?= htmlspecialchars($r['nama_produk']) ?>"><i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Hapus</span></button>
                                        </div></td>
                                    </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data produk...</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div></div>

                <?php elseif ($activeTab === 'pengguna'): ?>
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                        <div><h3 class="fw-bold mb-1">Data Pengguna</h3><p class="text-muted small mb-0">Daftar akun pengguna yang terdaftar di sistem</p></div>
                        <button class="btn btn-orange text-nowrap flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna"><i class="bi bi-person-plus"></i> Tambah Pengguna</button>
                    </div>
                    <div class="card border-0 shadow-sm rounded-3"><div class="table-responsive p-2 p-sm-3">
                        <table class="table table-hover align-middle tbl-hp mb-0">
                            <thead class="table-light"><tr><th>No</th><th>Nama</th><th>Email</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                <?php if ($penggunaList->num_rows > 0): $no = 1; while ($r = $penggunaList->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-medium"><?= htmlspecialchars($r['nama']) ?></td>
                                        <td><?= htmlspecialchars($r['email']) ?></td>
                                        <td class="text-center"><div class="d-flex gap-1 justify-content-center">
                                            <button class="btn btn-sm btn-warning text-dark btn-edit-u" data-id="<?= $r['id_pengguna'] ?>" data-nama="<?= htmlspecialchars($r['nama']) ?>" data-email="<?= htmlspecialchars($r['email']) ?>" data-bs-toggle="modal" data-bs-target="#modalEditPengguna"><i class="bi bi-pencil-square"></i> <span class="d-none d-sm-inline">Edit</span></button>
                                            <button class="btn btn-sm btn-danger btn-del" data-table="pengguna" data-id="<?= $r['id_pengguna'] ?>" data-name="<?= htmlspecialchars($r['nama']) ?>"><i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Hapus</span></button>
                                        </div></td>
                                    </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data pengguna...</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div></div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- MODALS -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1"><div class="modal-dialog modal-dialog-centered">
        <form action="tambah_produk.php" method="POST" class="modal-content needs-val" novalidate>
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Produk Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Produk</label><input type="text" name="nama_produk" class="form-control" required><div class="error-text">Nama produk tidak boleh kosong.</div></div>
                <div class="mb-3"><label class="form-label">Harga (Rp)</label><input type="text" name="harga" class="form-control val-num" required><div class="error-text">Harga harus berupa angka positif.</div></div>
                <div class="mb-3"><label class="form-label">Stok</label><input type="text" name="stok" class="form-control val-num" required><div class="error-text">Stok harus berupa angka bulat (>= 0).</div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-orange">Simpan Produk</button></div>
        </form>
    </div></div>

    <div class="modal fade" id="modalEditProduk" tabindex="-1"><div class="modal-dialog modal-dialog-centered">
        <form action="edit_produk.php" method="POST" class="modal-content needs-val" novalidate>
            <input type="hidden" name="id_produk" id="e_id_p">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Produk</label><input type="text" name="nama_produk" id="e_nama_p" class="form-control" required><div class="error-text">Nama produk tidak boleh kosong.</div></div>
                <div class="mb-3"><label class="form-label">Harga (Rp)</label><input type="text" name="harga" id="e_harga" class="form-control val-num" required><div class="error-text">Harga harus berupa angka positif.</div></div>
                <div class="mb-3"><label class="form-label">Stok</label><input type="text" name="stok" id="e_stok" class="form-control val-num" required><div class="error-text">Stok harus berupa angka bulat (>= 0).</div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-orange">Simpan Perubahan</button></div>
        </form>
    </div></div>

    <div class="modal fade" id="modalTambahPengguna" tabindex="-1"><div class="modal-dialog modal-dialog-centered">
        <form action="tambah_pengguna.php" method="POST" class="modal-content needs-val" novalidate>
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required><div class="error-text">Nama tidak boleh kosong.</div></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control val-email" required><div class="error-text">Format email tidak valid.</div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-orange">Simpan Pengguna</button></div>
        </form>
    </div></div>

    <div class="modal fade" id="modalEditPengguna" tabindex="-1"><div class="modal-dialog modal-dialog-centered">
        <form action="update_pengguna.php" method="POST" class="modal-content needs-val" novalidate>
            <input type="hidden" name="id_pengguna" id="e_id_u">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" id="e_nama_u" class="form-control" required><div class="error-text">Nama tidak boleh kosong.</div></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" id="e_email_u" class="form-control val-email" required><div class="error-text">Format email tidak valid.</div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-orange">Simpan Perubahan</button></div>
        </form>
    </div></div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
                document.getElementById('btnToggle').onclick = () => {
                const sb = document.getElementById('sidebar');
                if (window.innerWidth <= 768) sb.classList.toggle('show-hp');
                else sb.classList.toggle('collapsed');
            };

            document.querySelectorAll('.btn-edit-p').forEach(b => b.onclick = function() {
                e_id_p.value = this.dataset.id; e_nama_p.value = this.dataset.nama; e_harga.value = this.dataset.harga; e_stok.value = this.dataset.stok;
            });
            document.querySelectorAll('.btn-edit-u').forEach(b => b.onclick = function() {
                e_id_u.value = this.dataset.id; e_nama_u.value = this.dataset.nama; e_email_u.value = this.dataset.email;
            });

            const valInput = el => {
                const v = el.value.trim();
                let ok = !(el.required && v === '');
                if (ok && el.classList.contains('val-email')) ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
                if (ok && el.classList.contains('val-num')) ok = /^\d+$/.test(v);
                el.classList.toggle('is-invalid', !ok);
                return ok;
            };
            document.querySelectorAll('.needs-val input').forEach(i => i.oninput = () => valInput(i));
            document.querySelectorAll('.needs-val').forEach(f => f.onsubmit = e => {
                let ok = true; f.querySelectorAll('input').forEach(i => { if (!valInput(i)) ok = false; });
                if (!ok) { e.preventDefault(); e.stopPropagation(); }
            });

            document.querySelectorAll('.btn-del').forEach(b => b.onclick = function() {
                Swal.fire({
                    title: 'Yakin ingin menghapus?', text: `Data "${this.dataset.name}" akan dihapus permanen!`, icon: 'warning',
                    showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
                }).then(r => { if (r.isConfirmed) location.href = `delete.php?table=${this.dataset.table}&id=${this.dataset.id}`; });
            });

            <?php if ($alert): ?>
                Swal.fire({ icon: <?= json_encode($alert['icon']) ?>, title: <?= json_encode($alert['title']) ?>, text: <?= json_encode($alert['text']) ?>, confirmButtonColor: '#ea580c' });
            <?php endif; ?>
        </script>
    </body>
</html>