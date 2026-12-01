<!-- cukup form dan tombol close modals -->
 <form action="{{ route('ruang.put') }}" method="POST">
    @method('PUT')
    @csrf

    <div class="mb-10">
        <label for="nama_ruang_tambah" class="form-label">Nama Ruang</label>
        <input name="nama_ruang" value="{{ old('nama_ruang') }}" type="text" id="nama_ruang_tambah" class="form-control @error('nama_ruang', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

        <div class="mb-10">
        <label for="singkatan_ruang_tambah" class="form-label">Singkatan</label>
        <input name="singkatan_ruang" value="{{ old('singkatan_ruang') }}" type="text" id="singkatan_ruang_tambah" class="form-control @error('singkatan_ruang', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

    @if ($errors->error_tambah->any())
    <div class="mb-10">
        <span class="text-danger">Pastikan data yang dimasukan sesuai dan tidak kosong!</span>
    </div>
    @endif

    <div class="mb-10">
        <button type="submit" class="btn btn-bg-danger text-light">Tambah</button>
        <button type="button" data-bs-dismiss="modal" class="btn btn-bg-secondary">Batal</button>
    </div>

</form>