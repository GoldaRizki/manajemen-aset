
<form action="/kategori/patch" method="POST">
    @method('PATCH')
    @csrf

    <input type="hidden" name="id" value="{{ old('id') }}" id="edit_id">


    <div class="mb-10">
        <label for="nama_kategori_edit" class="form-label">Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" id="nama_kategori_edit" class="form-control form-control-solid @error('nama_kategori', 'error_update') is-invalid @enderror" placeholder="..."/>
    </div>

        <div class="mb-10">
        <label for="singkatan_kategori_edit" class="form-label">Singkatan</label>
        <input type="text" name="singkatan_kategori" value="{{ old('singkatan_kategori') }}" id="singkatan_kategori_edit" class="form-control form-control-solid @error('singkatan_kategori', 'error_update') is-invalid @enderror" placeholder="..."/>
    </div>

    <div class="mb-10">
        <button type="submit" class="btn btn-bg-danger text-light">Ubah</button>
        <button type="button" onclick="reset_modal_edit()" data-bs-dismiss="modal" class="btn btn-bg-secondary">Batal</button>
    </div>

    @if ($errors->error_update->any())
        <div class="mb-10">
            <span class="text-danger">Pastikan data yang dimasukan sesuai dan tidak kosong!</span>
        </div>
    @endif

</form>


<script>

    function setModalEdit(id, nama_kategori, singkatan_kategori){
        document.getElementById('edit_id').value = id;
        document.getElementById('nama_kategori_edit').value = nama_kategori;
        document.getElementById('singkatan_kategori_edit').value = singkatan_kategori;

    }


</script>