
<div class="modal fade" tabindex="-1" id="modal_tambah">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buat Baru</h5>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <span class="svg-icon svg-icon-2x"></span>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">

                @yield('form_modal_tambah')

                <!--
                <p>Modal body text goes here.</p>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                -->
            </div>


        </div>
    </div>
</div>



<div class="modal fade" tabindex="-1" id="modal_edit">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sunting</h5>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <span class="svg-icon svg-icon-2x"></span>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">
                

                @yield('form_modal_edit')

                <!--
                <p>Modal body text goes here.</p>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                -->
            </div>


        </div>
    </div>
</div>


<div class="modal fade" tabindex="-1" id="modal_hapus">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Data</h5>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <span class="svg-icon svg-icon-2x"></span>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">

                

                    @yield('form_modal_hapus')


                <!--
                <p>Modal body text goes here.</p>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                -->
            </div>


        </div>
    </div>
</div>



@if ($errors->error_tambah->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal_tambah = new bootstrap.Modal(document.getElementById('modal_tambah'));
            modal_tambah.show();
        });
    </script>
@endif


@if ($errors->error_update->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal_edit = new bootstrap.Modal(document.getElementById('modal_edit'));
            modal_edit.show();
        });
    </script>
@endif


@if ($errors->error_hapus->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal_hapus = new bootstrap.Modal(document.getElementById('modal_hapus'));
            modal_hapus.show();
        });
    </script>
@endif