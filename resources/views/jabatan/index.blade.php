@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan</strong></h2>
                    <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="jabatanTable" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA JABATAN</th>
                                    <th>GAPOK JABATAN</th>
                                    <th>TUNJANGAN JABATAN</th>
                                    <th>UANG MAKAN PERHARI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatans as $jabatan)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $jabatan->nama_jabatan }}</td>
                                        <td>Rp {{ number_format($jabatan->gapok_jabatan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($jabatan->tunjangan_jabatan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($jabatan->uang_makan_perhari, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('jabatan.destroy', $jabatan->id) }}" method="post"
                                                style="display: inline;">
                                                @method('DELETE')
                                                @csrf
                                                <a href="{{ route('jabatan.edit', $jabatan->id) }}"
                                                    class="btn btn-md btn-warning">EDIT</a>
                                                <button type="submit" class="btn btn-md btn-danger btn-delete-confirm"
                                                    data-nama="{{ $jabatan->nama_jabatan }}">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card footer"></div>
                    <a href="{{ route('print.jabatan') }}" class="btn btn-success btn-md"> Print Jabatan</a>
                    <a href="{{ route('grafik.jabatan') }}" class="btn btn-danger btn-md"> Grafik Jabatan</a>
                    <a href="{{ route('export.excel') }}" class="btn btn-info btn-md"> Export Excel</a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        $(function() {
            $('#jabatanTable').DataTable({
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
            $('.btn-delete-confirm').on('click', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');
                const nama = $(this).data('nama') || 'data ini';

                Swal.fire({
                    title: 'Yakin hapus?',
                    text: 'Data jabatan "' + nama + '" akan dihapus secara permanen.',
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
