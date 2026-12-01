<!--begin::Navbar-->
<div class="d-flex align-items-stretch" id="kt_header_nav"  >
	<!--begin::Menu wrapper-->
	<div class="header-menu align-items-stretch show" 
	data-kt-drawer="true" data-kt-drawer-name="header-menu" 
	data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" 
	data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="end" 
	data-kt-drawer-toggle="#kt_aside_toggle" data-kt-swapper="true" 
	data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
		<!--begin::Menu-->
		<div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-title-gray-700 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 align-items-stretch" id="#kt_header_menu" data-kt-menu="true">
			<div class="menu-item @if($halaman == 'ruang') here @endif me-lg-1">
				<a class="menu-link py-3" href="{{ url('/ruang') }}">
					<span class="menu-title">Ruang</span>
				</a>
			</div>

			<div  class="menu-item @if($halaman == 'aset') here @endif me-lg-1">
				<a class="menu-link py-3" href="{{ url('/aset') }}">
					<span class="menu-title">Aset</span>
				</a>
			</div>

			<div  class="menu-item @if($halaman == 'kategori') here @endif me-lg-1">
				<a class="menu-link py-3" href="{{ url('/kategori') }}">
					<span class="menu-title">Kategori</span>
				</a>
			</div>

			<div  class="menu-item @if($halaman == 'pendanaan') here @endif me-lg-1">
				<a class="menu-link py-3" href="{{ url('/pendanaan') }}">
					<span class="menu-title">Sumber Pendanaan</span>
				</a>
			</div>

			<div  class="menu-item @if($halaman == 'unit') here @endif me-lg-1">
				<a class="menu-link py-3" href="{{ url('/unit') }}">
					<span class="menu-title">Unit</span>
				</a>
			</div>

			<div  class="menu-item me-lg-1">
				<span class="menu-link py-3">
					<span class="menu-title">Riwayat</span>
					<span class="menu-arrow d-lg-none"></span>
				</span>
				
			</div>
			<div class="menu-item menu-lg-down-accordion me-lg-1">
				<span class="menu-link py-3">
					<span class="menu-title">Nilai Aset</span>
					<span class="menu-arrow d-lg-none"></span>
				</span>
				
			</div>
		</div>
		<!--end::Menu-->
	</div>
	<!--end::Menu wrapper-->
</div>
<!--end::Navbar-->