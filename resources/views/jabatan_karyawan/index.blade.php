@extends('adminlte::page')

@section('title', 'Data Jabatan Karyawan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Tabel Data Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right">
                        Tambah Jabatan Karyawan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="jabatanKaryawanTable" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>ID JABATAN</th>
                                    <th>NAMA KARYAWAN</th>
                                    <th>NAMA JABATAN</th>
                                    <th>TANGGAL MULAI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatanKaryawans as $item)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $item->jabatan_id }}</td>
                                        <td>{{ optional($item->karyawan)->nama_lengkap ?? '-' }}</td>
                                        <td>{{ optional($item->jabatan)->nama_jabatan ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('jabatan-karyawan.destroy', $item->id) }}" method="post"
                                                  style="display: inline;">
                                                @method('DELETE')
                                                @csrf
                                                <a href="{{ route('jabatan-karyawan.edit', $item->id) }}"
                                                   class="btn btn-md btn-warning">EDIT</a>
                                                <button type="submit"
                                                        class="btn btn-md btn-danger btn-delete-confirm"
                                                        data-nama="{{ optional($item->karyawan)->nama_lengkap ?? 'data ini' }}">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
    $(function () {
        $('#jabatanKaryawanTable').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                search: "Cari:",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        // Konfirmasi hapus dengan SweetAlert
        $('.btn-delete-confirm').on('click', function (e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const nama = $(this).data('nama') || 'data ini';

            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data jabatan karyawan "' + nama + '" akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@stop

