<div class="modal fade" tabindex="-1" id="modal_pesan_umum">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title">Pesan</h1>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <span class="svg-icon svg-icon-2x"></span>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">
                <p class="fs-5">{{ session('pesan') }}</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Oke</button>
            </div>
        </div>
    </div>
</div>



@if(session('pesan'))
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal_pesan_umum = new bootstrap.Modal(document.getElementById('modal_pesan_umum'));
            modal_pesan_umum.show();
        });
    </script>
@endif




<div class="modal fade" tabindex="-1" id="modal_error_umum">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title text-danger">Pesan</h1>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <span class="svg-icon svg-icon-2x"></span>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">
                <p class="fs-5">{{ session('kesalahan') }}</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Oke</button>
            </div>
        </div>
    </div>
</div>



@if(session('kesalahan'))
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal_error_umum = new bootstrap.Modal(document.getElementById('modal_error_umum'));
            modal_error_umum.show();
        });
    </script>
@endif