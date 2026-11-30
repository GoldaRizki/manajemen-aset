@extends('layout.masters.halaman_master')

@section('judul_halaman')
	SUMBER PENDANAAN
@endsection

@section('tabel_master')

				<!--begin::Table-->
			<table class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
				<!--begin::Head-->
				<thead class="fs-5 text-gray-400 text-uppercase">
					<tr>
						<th>No</th>
						<th class="min-w-200px">Sumber Pendanaan</th>
						<th>Singkatan</th>

						<th colspan="2" class="text-center">Aksi</th>

					</tr>
				</thead>
				<!--end::Head-->
				<!--begin::Body-->
				<tbody class="fs-7">
					@foreach ($pendanaan as $p)
						<tr>
							<td>{{ $loop->iteration }}</td>
							<td>{{ $p->sumber_pendanaan }}</td>
							<td>{{ $p->singkatan_pendanaan }}</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-warning" 
								onclick="setModalEdit({{ $p->id }}, '{{ $p->sumber_pendanaan }}', '{{ $p->singkatan_pendanaan }}')"
										data-bs-toggle="modal" 
										data-bs-target="#modal_edit">Edit</button>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-dark" 
								onclick="setModalDelete({{ $p->id }})"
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

	@include('feature.pendanaan.partials.pendanaan_edit')

@endsection


@section('form_modal_tambah')
    
	@include('feature.pendanaan.partials.pendanaan_tambah')

@endsection


@section('form_modal_hapus')

	@include('feature.pendanaan.partials.pendanaan_hapus')
    
@endsection