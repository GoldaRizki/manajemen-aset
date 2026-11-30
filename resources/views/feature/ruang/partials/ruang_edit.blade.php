
<form action="/ruang/patch" method="POST">
    @method('PATCH')
    @csrf

    <input type="hidden" value="{{ old('id') }}" name="id" id="edit_id">


    <div class="mb-10">
        <label for="nama_ruang_edit" class="form-label">Nama Ruang</label>
        <input type="text" name="nama_ruang" value="{{ old('nama_ruang') }}" id="nama_ruang_edit" class="form-control form-control-solid @error('nama_ruang', 'error_update') is-invalid @enderror" placeholder="..."/>
    </div>

        <div class="mb-10">
        <label for="singkatan_ruang_edit" class="form-label">Singkatan</label>
        <input type="text" name="singkatan_ruang" value="{{ old('singkatan_ruang') }}" id="singkatan_ruang_edit" class="form-control form-control-solid @error('singkatan_ruang', 'error_update') is-invalid @enderror" placeholder="..."/>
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

    function setModalEdit(id, nama_ruang, singkatan_ruang){
        document.getElementById('edit_id').value = id;
        document.getElementById('nama_ruang_edit').value = nama_ruang;
        document.getElementById('singkatan_ruang_edit').value = singkatan_ruang;

    }


</script>