
<form action="/lokasi/patch" method="POST">
    @method('PATCH')
    @csrf

    <input type="hidden" name="id" id="edit_id">


    <div class="mb-10">
        <label for="nama_lokasi_edit" class="form-label">Nama Lokasi</label>
        <input type="text" name="nama_lokasi" id="nama_lokasi_edit" class="form-control form-control-solid @error('nama_lokasi', 'error_update') is-invalid @enderror" placeholder="..."/>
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

    function setModalEdit(id, nama_lokasi){
        document.getElementById('edit_id').value = id;
        document.getElementById('nama_lokasi_edit').value = nama_lokasi;
    }


</script>