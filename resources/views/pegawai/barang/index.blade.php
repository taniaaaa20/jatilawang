
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang | Jatilawang Adventure</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f5f5f5;
            color: #212529;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        .container-fluid {
            width: 100%;
            padding: 0;
            margin: 0;
        }

        .barang-card {
            width: 100%;
            padding: 24px;
            margin-top: 10px;
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .barang-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        .barang-header h3 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
        }

        .btn-tambah {
            background: #16a34a;
            color: white;
            border: none;
        }

        .btn-tambah:hover {
            background: #15803d;
            color: white;
        }

        /* NOTIFIKASI */
        .custom-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 18px;
            border: 1px solid;
            border-radius: 12px;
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

        .custom-alert .alert-content strong {
            display: block;
            margin-bottom: 3px;
            font-size: 14px;
            font-weight: 600;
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

        .custom-alert ul {
            padding-left: 18px;
            margin: 6px 0 0;
        }

        .custom-alert li {
            margin-bottom: 3px;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            font-size: 14px;
            vertical-align: middle;
        }

        .table thead th {
            background: #2f3e2c;
            color: white;
            font-weight: 600;
            padding: 12px 10px;
            white-space: nowrap;
            border-color: #dee2e6;
        }

        .table tbody td {
            padding: 10px;
            height: 58px;
            border-color: #dee2e6;
        }

        .table th:last-child {
            min-width: 180px;
        }

        .gambar-barang {
            width: 80px;
            height: 65px;
            object-fit: contain;
            border-radius: 10px;
            display: block;
            margin: auto;
        }

        .table th:nth-child(2),
        .table td:nth-child(2) {
            min-width: 100px;
            text-align: center;
        }

        /* TOMBOL AKSI */
        .btn-edit {
            background: #f59e0b;
            color: white;
            border: none;
        }

        .btn-edit:hover {
            background: #d97706;
            color: white;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
            border: none;
        }

        .btn-hapus:hover {
            background: #b91c1c;
            color: white;
        }

        .aksi-wrapper {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .aksi-wrapper form {
            margin: 0;
        }

        /* MODAL HAPUS */
        .modal-hapus-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #fef2f2;
            color: #dc2626;
            font-size: 27px;
        }

        .btn-konfirmasi-hapus {
            background: #dc2626;
            color: white;
            border: none;
        }

        .btn-konfirmasi-hapus:hover {
            background: #b91c1c;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .barang-card {
                padding: 15px;
            }

            .barang-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .barang-header h3 {
                font-size: 21px;
            }

            .table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR PEGAWAI --}}
    @include('layouts.sidebar')

    {{-- KONTEN UTAMA --}}
    <main class="main">
        <div class="container-fluid">
            <section class="barang-card">

                <div class="barang-header">
                    <h3>
                        <i class="bi bi-box-seam-fill"></i>
                        Data Barang Camping
                    </h3>

                    <a href="{{ route('barang.create') }}" class="btn btn-tambah">
                        <i class="bi bi-plus-circle"></i>
                        Tambah Barang
                    </a>
                </div>

                {{-- PESAN BERHASIL --}}
                @if (session('success'))
                    <div class="custom-alert alert-success-custom" role="alert">
                        <i class="bi bi-check-circle-fill alert-icon"></i>

                        <div class="alert-content">
                            <strong>Berhasil!</strong>
                            {{ session('success') }}
                        </div>

                        <button type="button" class="btn-tutup"
                            onclick="this.parentElement.remove()" aria-label="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif

                {{-- PESAN GAGAL --}}
                @if (session('error'))
                    <div class="custom-alert alert-danger-custom" role="alert">
                        <i class="bi bi-x-circle-fill alert-icon"></i>

                        <div class="alert-content">
                            <strong>Gagal!</strong>
                            {{ session('error') }}
                        </div>

                        <button type="button" class="btn-tutup"
                            onclick="this.parentElement.remove()" aria-label="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif

                {{-- PESAN PERINGATAN --}}
                @if (session('warning'))
                    <div class="custom-alert alert-warning-custom" role="alert">
                        <i class="bi bi-exclamation-triangle-fill alert-icon"></i>

                        <div class="alert-content">
                            <strong>Perhatian!</strong>
                            {{ session('warning') }}
                        </div>

                        <button type="button" class="btn-tutup"
                            onclick="this.parentElement.remove()" aria-label="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif

                {{-- PESAN VALIDASI --}}
                @if ($errors->any())
                    <div class="custom-alert alert-danger-custom" role="alert">
                        <i class="bi bi-exclamation-circle-fill alert-icon"></i>

                        <div class="alert-content">
                            <strong>Terjadi Kesalahan!</strong>
                            Periksa kembali data yang dimasukkan.

                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <button type="button" class="btn-tutup"
                            onclick="this.parentElement.remove()" aria-label="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif

                {{-- TABEL BARANG --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Gambar</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($data_barang as $barang)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $barang->id_barang }}</td>

                                    <td>
                                        @if (!empty($barang->gambar))
                                            <img src="{{ asset('gambar/' . $barang->gambar) }}"
                                                class="gambar-barang"
                                                alt="{{ $barang->nama_barang }}">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>{{ $barang->nama_barang }}</td>

                                    <td>{{ $barang->merk }}</td>

                                    <td>{{ $barang->kategori }}</td>

                                    <td>
                                        Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $barang->stok }}</td>

                                    <td>
                                        <div class="aksi-wrapper">

                                            <a href="{{ route('barang.edit', $barang->id_barang) }}"
                                                class="btn btn-sm btn-edit">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>

                                            <button type="button"
                                                class="btn btn-sm btn-hapus"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus"
                                                data-url="{{ route('barang.destroy', $barang->id_barang) }}"
                                                data-nama="{{ $barang->nama_barang }}">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        Belum ada data barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>
        </div>
    </main>

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">

                <div class="modal-body text-center p-4">

                    <div class="modal-hapus-icon">
                        <i class="bi bi-trash3-fill"></i>
                    </div>

                    <h5 class="fw-bold mb-2">Hapus Data Barang?</h5>

                    <p class="text-muted small mb-4">
                        Apakah kamu yakin ingin menghapus barang
                        <strong id="namaBarangHapus"></strong>?
                        Data yang sudah dihapus tidak dapat dikembalikan.
                    </p>

                    <form id="formHapus" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn btn-konfirmasi-hapus px-4">
                                <i class="bi bi-trash me-1"></i>
                                Hapus
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const modalHapus = document.getElementById('modalHapus');

        modalHapus.addEventListener('show.bs.modal', function (event) {
            const tombol = event.relatedTarget;

            const url = tombol.getAttribute('data-url');
            const nama = tombol.getAttribute('data-nama');

            document.getElementById('formHapus').action = url;
            document.getElementById('namaBarangHapus').textContent = nama;
        });
    </script>

</body>

</html>
