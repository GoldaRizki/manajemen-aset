<form action="/pendanaan/delete" method="POST">
    @method('DELETE')
    @csrf

    <p class="fs-5">Apakah anda yakin mau menghapus sumber pendanaan tersebut?</p>

    <input type="hidden" name="id" id="hapus_id">

    <div class="mb-10">
        <button type="submit" class="btn btn-bg-danger text-light">Hapus</button>
        <button type="button" onclick="reset_modal_hapus()" data-bs-dismiss="modal" class="btn btn-bg-secondary">Batal</button>
    </div>

</form>



<script>

    function setModalDelete(id){
        document.getElementById('hapus_id').value = id;
    }


</script>