@extends('layout.halaman_utama')

@section('customCss')
	<link href="{{ url('/assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endsection


@section('konten_utama')

				<!--begin::Toolbar-->
				<div class="toolbar d-flex flex-stack flex-wrap mb-5 mb-lg-7" id="kt_toolbar">
					<!--begin::Page title-->
					<div class="page-title d-flex flex-column py-1">
						<!--begin::Title-->
						<h1 class="d-flex align-items-center my-1">
							<span class="text-dark fw-bolder fs-1">@yield('judul')</span>
						</h1>
						<!--end::Title-->
					</div>
					<!--end::Page title-->
				</div>
				<!--end::Toolbar-->



				<!--begin::Post-->
				<div class="post" id="kt_post">
					<!--begin::Search vertical-->
					<div class="d-flex flex-column flex-lg-row p-1">




						<!--begin::Layout-->
						<div class="flex-lg-row-fluid">

							<!--begin::Tab Content-->
							<div class="tab-content">

									<div class="container-fluid text-end">

										<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_tambah">
											+ Tambahkan
										</button>
									</div>

									<div class="h1">

										@yield('judul_halaman')

									</div>

									


									<!--begin::Card-->
									<div class="card card-flush">
										<!--begin::Card body-->
										<div class="card-body pt-0">

											<!--begin::Table container-->
											<div class="table-responsive">


												@yield('tabel_master')
											

											</div>
											<!--end::Table container-->
										</div>
										<!--end::Card body-->
									</div>
									<!--end::Card-->



							</div>
							<!--end::Tab Content-->
						</div>
						<!--end::Layout-->
					</div>


				</div>
				<!--end::Post-->

@endsection

@section('custom_modal')

	@include('layout.masters.partials.modal')

@endsection



@section('custom_js')


	<script src="{{ url('/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
					
	<script>


		modal_tambah = document.getElementById('modal_tambah');

		modal_tambah.addEventListener('hidden.bs.modal', function () {

			let form_tambah = modal_tambah.getElementsByTagName('form');
			form_tambah.forEach(form => {
				form.reset();				
			});

		});


		modal_edit = document.getElementById('modal_edit');

		modal_edit.addEventListener('hidden.bs.modal', () => {
			
			let form_edit= modal_edit.getElementsByTagName('form');
			form_edit.forEach(form => {
				form.reset();				
			});

		});

		modal_hapus = document.getElementById('modal_hapus');

		modal_hapus.addEventListener('hidden.bs.modal', () => {

			let form_hapus = modal_hapus.getElementsByTagName('form');
			form_hapus.forEach(form => {
				form.reset();				
			});

		});


	</script>

@endsection