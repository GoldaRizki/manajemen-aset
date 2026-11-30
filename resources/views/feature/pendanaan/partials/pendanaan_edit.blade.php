
<form action="/pendanaan/patch" method="POST">
    @method('PATCH')
    @csrf

    <input type="hidden" name="id" value="{{ old('id') }}" id="edit_id">


    <div class="mb-10">
        <label for="sumber_pendanaan_edit" class="form-label">Sumber Pendanaan</label>
        <input type="text" name="sumber_pendanaan" value="{{ old('sumber_pendanaan') }}" id="sumber_pendanaan_edit" class="form-control form-control-solid @error('sumber_pendanaan', 'error_update') is-invalid @enderror" placeholder="..."/>
    </div>

        <div class="mb-10">
        <label for="singkatan_pendanaan_edit" class="form-label">Singkatan</label>
        <input type="text" name="singkatan_pendanaan" value="{{ old('singkatan_pendanaan') }}" id="singkatan_pendanaan_edit" class="form-control form-control-solid @error('singkatan_pendanaan', 'error_update') is-invalid @enderror" placeholder="..."/>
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

    function setModalEdit(id, sumber_pendanaan, singkatan_pendanaan){
        document.getElementById('edit_id').value = id;
        document.getElementById('sumber_pendanaan_edit').value = sumber_pendanaan;
        document.getElementById('singkatan_pendanaan_edit').value = singkatan_pendanaan;

    }


</script>