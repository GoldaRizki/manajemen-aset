
<div class="modal fade" tabindex="-1" id="modal_tambah">
    <div class="modal-dialog">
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