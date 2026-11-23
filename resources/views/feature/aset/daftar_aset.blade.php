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
										<span class="text-dark fw-bolder fs-1">DAFTAR ASET</span>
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
									
									@include('feature.aset.partials.filter_samping')

									
									<!--begin::Layout-->
									<div class="flex-lg-row-fluid">
										<!--begin::Toolbar-->
										<div class="d-flex flex-wrap flex-stack pb-7">
											<!--begin::Title-->
											<div class="d-flex flex-wrap align-items-center my-1">
												<h3 class="fw-bolder me-5 my-1">2 Barang ditemukan
											</div>
											<!--end::Title-->
											
											
										</div>
										<!--end::Toolbar-->



										<!--begin::Tab Content-->
										<div class="tab-content">
											
											<!--begin::Tab pane-->
											<div id="kt_project_users_table_pane" class="tab-pane fade show active">
												<!--begin::Card-->
												<div class="card card-flush">
													<!--begin::Card body-->
													<div class="card-body pt-0">
														<!--begin::Table container-->
														<div class="table-responsive">

															
															<!--begin::Table-->
															<table class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
																<!--begin::Head-->
																<thead class="fs-7 text-gray-400 text-uppercase">
																	<tr>
																		<th class="min-w-100px">Kode Barang</th>
																		<th class="min-w-200px">Nama Barang</th>
																		<th class="min-w-150px">Tanggal Pengadaan</th>
																		<th class="min-w-90px">Unit</th>
																		<th class="min-w-90px">Kategori</th>
																		<th class="min-w-90px">Lokasi</th>
																		<th class="min-w-50px text-center">Aksi</th>
																	</tr>
																</thead>
																<!--end::Head-->
																<!--begin::Body-->
																<tbody class="fs-7">
																	<tr>
																		<td>Itk.67.98.08</td>
																		<td>Meja Komputer</td>
																		<td>15 April 2025</td>
																		<td>ITIKAS</td>
																		<td>Perabotan</td>
																		<td>Lokasi</td>
																		<td class="text-end">
																			<a href="/alat/1" class="btn btn-warning btn-sm">Lihat</a>
																		</td>
																	</tr>
																	<tr>
																		<td>Itk.67.98.05</td>
																		<td>Meja Komputer wdwdw dwd wdwwd	</td>
																		<td>15 April 2025</td>
																		<td>ITIKAS</td>
																		<td>Perabotan</td>
																		<td>Lokasi</td>
																		<td class="text-end">
																			<a href="/alat/1" class="btn btn-warning btn-sm">Lihat</a>
																		</td>
																	</tr>

																</tbody>
																<!--end::Body-->
															</table>
															<!--end::Table-->
														






														</div>
														<!--end::Table container-->
													</div>
													<!--end::Card body-->
												</div>
												<!--end::Card-->
											</div>
											<!--end::Tab pane-->


											<ul class="pagination m-5">
												<li class="page-item previous disabled"><a href="#" class="page-link"><i class="previous"></i></a></li>
												<li class="page-item "><a href="#" class="page-link">1</a></li>
												<li class="page-item active"><a href="#" class="page-link">2</a></li>
												<li class="page-item "><a href="#" class="page-link">3</a></li>
												<li class="page-item "><a href="#" class="page-link">...</a></li>
												<li class="page-item "><a href="#" class="page-link">5</a></li>
												<li class="page-item "><a href="#" class="page-link">6</a></li>
												<li class="page-item next"><a href="#"  class="page-link"><i class="next"></i></a></li>
											</ul>


										</div>
										<!--end::Tab Content-->
									</div>
									<!--end::Layout-->
								</div>
								<!--begin::Search vertical-->

							</div>
							<!--end::Post-->

@endsection




@section('custom_js')

	<script src="{{ url('/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>


@endsection