@extends('layout.masters.halaman_master')

@section('judul_halaman')
	DAFTAR RUANGAN
@endsection

@section('tabel_master')

				<!--begin::Table-->
			<table class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
				<!--begin::Head-->
				<thead class="fs-3 text-gray-400 text-uppercase">
					<tr>
						<th>No</th>
						<th class="min-w-200px">Nama Unit</th>
						<th>Singkatan</th>
                        <th>Gambar/Logo</th>

						<th colspan="2" class="text-center">Aksi</th>

					</tr>
				</thead>
				<!--end::Head-->
				<!--begin::Body-->
				<tbody class="fs-5">
					@foreach ($unit as $u)
						<tr>
							<td>{{ $loop->iteration }}</td>
							<td>{{ $u->nama_unit }}</td>
							<td>{{ $u->singkatan_unit }}</td>
                            <td>
                                <img src="{{ url('/storage/' . $u->gambar_unit) }}" alt="gambar tidak ditemukan"  style="width:210px;height:auto;">

                            </td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-warning" 
								onclick="setModalEdit({{ $u->id }}, '{{ $u->nama_unit }}', '{{ $u->singkatan_unit }}', '{{ url('storage/' . $u->gambar_unit) }}')"
										data-bs-toggle="modal" 
										data-bs-target="#modal_edit">Edit</button>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm btn-dark" 
								onclick="setModalDelete({{ $u->id }})"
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

	@include('feature.unit.partials.unit_edit')

@endsection



@section('form_modal_tambah')
    
	@include('feature.unit.partials.unit_tambah')

@endsection


@section('form_modal_hapus')

	@include('feature.unit.partials.unit_hapus')

@endsection