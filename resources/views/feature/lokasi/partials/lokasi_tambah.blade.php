<!-- cukup form dan tombol close modals -->
 <form action="/lokasi/put" method="POST">
    @method('PUT')
    @csrf

    <div class="mb-10">
        <label for="nama_lokasi_tambah" class="form-label">Nama Lokasi</label>
        <input name="nama_lokasi" type="text" id="nama_lokasi_tambah" class="form-control @error('nama_lokasi', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

    @if ($errors->error_tambah->any())
    <div class="mb-10">
        <span class="text-danger">Pastikan data yang dimasukan sesuai dan tidak kosong!</span>
    </div>
    @endif

    <div class="mb-10">
        <button type="submit" class="btn btn-bg-danger text-light">Tambah</button>
        <button type="button" onclick="reset_modal_tambah()" data-bs-dismiss="modal" class="btn btn-bg-secondary">Batal</button>
    </div>

</form>