@extends('layout.masters.halaman_master')

@section('tabel_master')

				<!--begin::Table-->
			<table class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
				<!--begin::Head-->
				<thead class="fs-7 text-gray-400 text-uppercase">
					<tr>
						<th>No</th>
						<th class="min-w-200px">Lokasi</th>
						<th colspan="2" class="text-center">Aksi</th>

					</tr>
				</thead>
				<!--end::Head-->
				<!--begin::Body-->
				<tbody class="fs-7">
					@foreach ($lokasi as $lok)
						<tr>
							<td>{{ $loop->iteration }}</td>
							<td>{{ $lok->nama_lokasi }}</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-warning" 
								onclick="setModalEdit({{ $lok->id }}, '{{ $lok->nama_lokasi }}')"
										data-bs-toggle="modal" 
										data-bs-target="#modal_edit">Edit</button>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-dark" 
								onclick="setModalDelete({{ $lok->id }})"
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

	@include('feature.lokasi.partials.lokasi_edit')

@endsection



@section('form_modal_tambah')
    
	@include('feature.lokasi.partials.lokasi_tambah')

@endsection


@section('form_modal_hapus')
	@include('feature.lokasi.partials.lokasi_hapus')
@endsection