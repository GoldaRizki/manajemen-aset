@extends('layout.masters.halaman_master')

@section('judul_halaman')
	DAFTAR KATEGORI
@endsection

@section('tabel_master')

				<!--begin::Table-->
			<table class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
				<!--begin::Head-->
				<thead class="fs-5 text-gray-400 text-uppercase">
					<tr>
						<th>No</th>
						<th class="min-w-200px">Kategori</th>
						<th>Singkatan</th>

						<th colspan="2" class="text-center">Aksi</th>

					</tr>
				</thead>
				<!--end::Head-->
				<!--begin::Body-->
				<tbody class="fs-7">
					@foreach ($kategori as $k)
						<tr>
							<td>{{ $loop->iteration }}</td>
							<td>{{ $k->nama_kategori }}</td>
							<td>{{ $k->singkatan_kategori }}</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-warning" 
								onclick="setModalEdit({{ $k->id }}, '{{ $k->nama_kategori }}', '{{ $k->singkatan_kategori }}')"
										data-bs-toggle="modal" 
										data-bs-target="#modal_edit">Edit</button>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-dark" 
								onclick="setModalDelete({{ $k->id }})"
										data-bs-toggle="modal" 
										data-bs-target="#modal_hapus">Hapus</button>
							</td>

						</tr>
					@endforeach
					
					

				</tbody>
				<!--end::Body-->
			</table>
			<!--end::Table-->

@endsection







@section('form_modal_edit')

	@include('feature.kategori.partials.kategori_edit')

@endsection


@section('form_modal_tambah')
    
	@include('feature.kategori.partials.kategori_tambah')

@endsection


@section('form_modal_hapus')

	@include('feature.kategori.partials.kategori_hapus')
    
@endsection