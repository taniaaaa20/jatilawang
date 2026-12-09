<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Customer | Jatilawang Adventure</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .header h2 {
            color: #2f3e2c;
            font-size: 26px;
            font-weight: 700;
            margin: 0;
        }

        .header p {
            color: #64748b;
            font-size: 13px;
            margin: 7px 0 0;
        }

        .card-data {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .btn-tambah {
            background: #2f3e2c;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 16px;
            font-family: inherit;
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .btn-tambah:hover {
            background: #394a39;
            color: white;
            transform: translateY(-1px);
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            background: #2f3e2c;
            color: white;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px;
        }

        /* KOLOM AKSI */
        .table th:last-child,
        .table td:last-child {
            min-width: 130px;
            width: 130px;
            white-space: nowrap;
            text-align: center;
        }

        .aksi-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .btn-edit,
        .btn-hapus {
            border: none;
            border-radius: 7px;
            height: 32px;
            padding: 0 10px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-shrink: 0;
            cursor: pointer;
            transition: .2s;
        }

        .btn-edit {
            background: #eab308;
            color: #222;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
            width: 34px;
        }

        .btn-edit:hover {
            background: #ca8a04;
            color: white;
        }

        .btn-hapus:hover {
            background: #b91c1c;
            color: white;
        }

        .form-control {
            font-size: 13px;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #71866c;
            box-shadow: 0 0 0 .2rem rgba(47, 62, 44, .12);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        /* NOTIFIKASI */
        .custom-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            border: 1px solid;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .custom-alert .alert-icon {
            font-size: 20px;
            margin-top: 1px;
        }

        .custom-alert .alert-content {
            flex: 1;
            min-width: 0;
        }

        .custom-alert .alert-heading {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .custom-alert .alert-message {
            margin: 0;
            line-height: 1.6;
        }

        .custom-alert .btn-tutup {
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: inherit;
            font-size: 18px;
            line-height: 1;
            padding: 2px;
            cursor: pointer;
            opacity: .7;
        }

        .custom-alert .btn-tutup:hover {
            opacity: 1;
        }

        .alert-success-custom {
            background: #e8f5e9;
            color: #28683a;
            border-color: #c5e6ca;
        }

        .alert-danger-custom {
            background: #fce8e8;
            color: #922b2b;
            border-color: #f3caca;
        }

        .alert-warning-custom {
            background: #fff4d6;
            color: #805600;
            border-color: #f3dfaa;
        }

        .validation-list {
            padding-left: 18px;
            margin: 7px 0 0;
        }

        .validation-list li {
            margin-bottom: 3px;
        }

        .invalid-feedback {
            font-size: 11px;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            border-bottom: 1px solid #edf0ed;
            padding: 18px 22px;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            border-top: 1px solid #edf0ed;
            padding: 15px 22px;
        }

        .modal-title {
            color: #2f3e2c;
            font-size: 17px;
        }

        .btn-simpan {
            background: #2f6b43;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 15px;
            font-size: 13px;
        }

        .btn-simpan:hover {
            background: #245536;
            color: white;
        }

        .btn-batal {
            border-radius: 8px;
            font-size: 13px;
            padding: 9px 15px;
        }

        .delete-icon {
            width: 65px;
            height: 65px;
            background: #fee2e2;
            color: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 15px;
        }

        .btn-konfirmasi-hapus {
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
        }

        .btn-konfirmasi-hapus:hover {
            background: #b91c1c;
            color: white;
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 18px;
            }

            .card-data {
                padding: 15px;
            }

            .header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    @if (session('role') == 'pemilik')
        @include('layouts.sidebar_pemilik')
    @else
        @include('layouts.sidebar')
    @endif

    <main class="main">

        {{-- HEADER --}}
        <div class="header">
            <div>
                <h2>Data Customer</h2>
                <p>Kelola data customer Jatilawang Adventure</p>
            </div>

            <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-person-plus-fill me-1"></i>
                Tambah Customer
            </button>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="custom-alert alert-success-custom" role="alert">
                <i class="bi bi-check-circle-fill alert-icon"></i>

                <div class="alert-content">
                    <strong class="alert-heading">Berhasil!</strong>
                    <p class="alert-message">{{ session('success') }}</p>
                </div>

                <button type="button" class="btn-tutup" onclick="this.parentElement.remove()" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        {{-- NOTIFIKASI GAGAL --}}
        @if (session('error'))
            <div class="custom-alert alert-danger-custom" role="alert">
                <i class="bi bi-x-circle-fill alert-icon"></i>

                <div class="alert-content">
                    <strong class="alert-heading">Terjadi Kesalahan!</strong>
                    <p class="alert-message">{{ session('error') }}</p>
                </div>

                <button type="button" class="btn-tutup" onclick="this.parentElement.remove()" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        {{-- NOTIFIKASI PERINGATAN --}}
        @if (session('warning'))
            <div class="custom-alert alert-warning-custom" role="alert">
                <i class="bi bi-exclamation-triangle-fill alert-icon"></i>

                <div class="alert-content">
                    <strong class="alert-heading">Perhatian!</strong>
                    <p class="alert-message">{{ session('warning') }}</p>
                </div>

                <button type="button" class="btn-tutup" onclick="this.parentElement.remove()" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        {{-- NOTIFIKASI VALIDASI --}}
        @if ($errors->any())
            <div class="custom-alert alert-danger-custom" role="alert">
                <i class="bi bi-exclamation-circle-fill alert-icon"></i>

                <div class="alert-content">
                    <strong class="alert-heading">Periksa Kembali Data Anda</strong>
                    <p class="alert-message">Terdapat beberapa kesalahan pada pengisian formulir:</p>

                    <ul class="validation-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                <button type="button" class="btn-tutup" onclick="this.parentElement.remove()" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        {{-- DAFTAR CUSTOMER --}}
        <section class="card-data">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="fw-bold mb-0" style="color:#2f3e2c">
                    <i class="bi bi-people-fill me-2"></i>Daftar Customer
                </h5>

                <span class="badge text-bg-secondary">
                    Total: {{ $data_customer->count() }} customer
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Customer</th>
                            <th>Nama Customer</th>
                            <th>Nomor HP</th>
                            <th>Total Transaksi</th>
                            <th>Total Pengeluaran</th>
                            <th>Transaksi Terakhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data_customer as $customer)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $customer->id_customer }}</td>

                                <td>{{ $customer->nama_customer }}</td>

                                <td>{{ $customer->noHP_customer }}</td>

                                <td>{{ $customer->total_transaksi }}</td>

                                <td>
                                    Rp {{ number_format($customer->total_belanja, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($customer->transaksi_terakhir)
                                        {{ \Carbon\Carbon::parse($customer->transaksi_terakhir)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <div class="aksi-button">
                                        <button type="button" class="btn-edit" data-bs-toggle="modal"
                                            data-bs-target="#modalEdit{{ $loop->index }}">
                                            <i class="bi bi-pencil-fill"></i> Edit
                                        </button>

                                        <button type="button" class="btn-hapus" data-bs-toggle="modal"
                                            data-bs-target="#modalHapus"
                                            data-url="{{ route('customer.destroy', $customer->id_customer) }}"
                                            data-nama="{{ $customer->nama_customer }}">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data customer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

        {{-- MODAL TAMBAH CUSTOMER --}}
        <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <form action="{{ route('customer.store') }}" method="POST">
                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                <i class="bi bi-person-plus-fill me-2"></i>Tambah Customer
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">ID Customer</label>
                                <input type="text" class="form-control"
                                    value="{{ 'CUST' . str_pad(DB::table('customer_id_sequence')->where('id', 1)->value('next_number'), 3, '0', STR_PAD_LEFT) }}"
                                    readonly>
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    ID Customer dibuat otomatis oleh sistem.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Customer</label>

                                <input type="text" name="nama_customer"
                                    class="form-control @error('nama_customer') is-invalid @enderror" maxlength="50"
                                    value="{{ old('nama_customer') }}" placeholder="Masukkan nama customer" required>

                                @error('nama_customer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>

                                <input type="tel" name="noHP_customer"
                                    class="form-control @error('noHP_customer') is-invalid @enderror" maxlength="15"
                                    value="{{ old('noHP_customer') }}" placeholder="Masukkan nomor HP" required>

                                @error('noHP_customer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-batal" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn-simpan">
                                <i class="bi bi-save me-1"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT CUSTOMER --}}
        @foreach ($data_customer as $customer)
            <div class="modal fade" id="modalEdit{{ $loop->index }}" tabindex="-1" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form action="{{ route('customer.update', $customer->id_customer) }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">
                                    <i class="bi bi-pencil-square me-2"></i>Edit Data Customer
                                </h5>

                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label class="form-label">ID Customer</label>

                                    <input type="text" class="form-control" value="{{ $customer->id_customer }}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Customer</label>

                                    <input type="text" name="nama_customer" class="form-control" maxlength="50"
                                        value="{{ $customer->nama_customer }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nomor HP</label>

                                    <input type="tel" name="noHP_customer" class="form-control" maxlength="15"
                                        value="{{ $customer->noHP_customer }}" required>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-batal" data-bs-dismiss="modal">
                                    Batal
                                </button>

                                <button type="submit" class="btn-simpan">
                                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- MODAL KONFIRMASI HAPUS --}}
        <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">

                    <form id="formHapus" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="modal-body text-center">

                            <div class="delete-icon">
                                <i class="bi bi-trash3-fill"></i>
                            </div>

                            <h5 class="fw-bold mb-2">Hapus Customer?</h5>

                            <p class="text-muted mb-1" style="font-size:13px;">
                                Apakah kamu yakin ingin menghapus data customer:
                            </p>

                            <p class="fw-bold mb-3" id="namaCustomerHapus" style="color:#2f3e2c;">
                            </p>

                            <p class="text-muted mb-0" style="font-size:11px;">
                                Data yang sudah dihapus tidak dapat dikembalikan.
                            </p>

                        </div>

                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary btn-batal" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn-konfirmasi-hapus">
                                <i class="bi bi-trash-fill me-1"></i> Ya, Hapus
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mengatur modal konfirmasi hapus
        const modalHapus = document.getElementById('modalHapus');

        modalHapus.addEventListener('show.bs.modal', function (event) {
            const tombol = event.relatedTarget;

            const url = tombol.getAttribute('data-url');
            const nama = tombol.getAttribute('data-nama');

            document.getElementById('formHapus').action = url;
            document.getElementById('namaCustomerHapus').textContent = nama;
        });

        // Membuka kembali modal tambah jika validasi tambah gagal
        @if ($errors->any() && (old('nama_customer') || old('noHP_customer')))
            document.addEventListener('DOMContentLoaded', function () {
                const modalTambah = new bootstrap.Modal(document.getElementById('modalTambah'));
                modalTambah.show();
            });
        @endif
    </script>

</body>

</html>