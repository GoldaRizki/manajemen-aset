@extends('layout.masters.halaman_master')

@section('tabel_master')
        
				<!--begin::Table-->
			<table class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
				<!--begin::Head-->
				<thead class="fs-7 text-gray-400 text-uppercase">
					<tr>
						<th>Id</th>
						<th class="min-w-200px">Lokasi</th>
						<th class="text-end">Aksi</th>

					</tr>
				</thead>
				<!--end::Head-->
				<!--begin::Body-->
				<tbody class="fs-7">
					<tr>
						<td>1</td>
						<td>Ruang Basement A</td>
						<td class="text-end">
							<button type="button" class="btn btn-primary" 
									data-bs-toggle="modal" 
									data-bs-target="#modal_edit">Edit</button>
						</td>

					</tr>
					

				</tbody>
				<!--end::Body-->
			</table>
			<!--end::Table-->

@endsection




@section('custom_js')
<script>
	
</script>
@endsection


@section('form_modal_edit')

	@include('feature.lokasi.partials.lokasi_edit')

@endsection



@section('form_modal_tambah')
    
@include('feature.lokasi.partials.lokasi_tambah')

@endsection