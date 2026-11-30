 <form action="/pendanaan/put" method="POST">
    @method('PUT')
    @csrf

    <div class="mb-10">
        <label for="sumber_pendanaan_tambah" class="form-label">Sumber Pendanaan</label>
        <input name="sumber_pendanaan" value="{{ old('sumber_pendanaan') }}" type="text" id="sumber_pendanaan_tambah" class="form-control @error('nama_kategori', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

        <div class="mb-10">
        <label for="singkatan_pendanaan_tambah" class="form-label">Singkatan</label>
        <input name="singkatan_pendanaan" value="{{ old('singkatan_pendanaan') }}" type="text" id="singkatan_pendanaan_tambah" class="form-control @error('singkatan_kategori', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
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