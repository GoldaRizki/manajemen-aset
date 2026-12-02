<!-- cukup form dan tombol close modals -->
 <form action="{{ route('unit.patch') }}" method="POST" enctype="multipart/form-data">
    @method('PATCH')
    @csrf

    <input type="hidden" name="id" id="edit_id">

    <div class="mb-10">
        <label for="nama_unit_edit" class="form-label">Nama Unit</label>
        <input name="nama_unit" value="{{ old('nama_unit') }}" type="text" id="nama_unit_edit" class="form-control @error('nama_unit', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

    <div class="mb-10">
        <label for="singkatan_unit_edit" class="form-label">Singkatan Unit</label>
        <input name="singkatan_unit" value="{{ old('singkatan_unit') }}" type="text" id="singkatan_unit_edit" class="form-control @error('singkatan_unit', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

    <div class="mb-5">
        <input type="file" accept="image/*" name="gambar_unit" value="{{ old('gambar_unit') }}" style="@error('gambar_unit', 'error_tambah') is-invalid @enderror mb-5" id="gambar_unit_edit">
    </div>

    <div class="mb-10">
        <image id="lihat_gambar_unit_edit" style="width: 100%; height: auto; display: block;" />
    </div>

    @if ($errors->error_tambah->any())
    <div class="mb-10">
        <span class="text-danger">Pastikan data yang dimasukan sesuai dan tidak kosong!</span>
    </div>
    @endif

    <div class="mb-10">
        <button type="submit" class="btn btn-bg-danger text-light">Ubah</button>
        <button type="button" data-bs-dismiss="modal" class="btn btn-bg-secondary">Batal</button>
    </div>

</form>


<script>


    function setModalEdit(id, nama_unit, singkatan_unit, gambar_unit){
        document.getElementById('edit_id').value = id;
        document.getElementById('nama_unit_edit').value = nama_unit;
        document.getElementById('singkatan_unit_edit').value = singkatan_unit;
        document.getElementById('lihat_gambar_unit_edit').src = gambar_unit;
        document.getElementById('lihat_gambar_unit_edit').style.display = block;
    }

    gambar_unit_edit = document.getElementById('gambar_unit_edit');
    lihat_gambar_unit_edit = document.getElementById('lihat_gambar_unit_edit');

    gambar_unit_edit.addEventListener('change', (event) => {

        const file = event.target.files[0];

        if (file) {
            // Pastikan file yang dipilih adalah gambar
            if (!file.type.startsWith('image/')) {
                alert('Harap pilih file gambar yang valid.');
                gambar_unit_edit.value = ''; // Reset input
                lihat_gambar_unit_edit.style.display = "none";
                return;
            }

            // Buat URL sementara dari file lokal dan tampilkan ke <img>
            const objectUrl = URL.createObjectURL(file);
            lihat_gambar_unit_edit.src = objectUrl;
            lihat_gambar_unit_edit.style.display = "block";

            // Bebaskan memori setelah gambar selesai dimuat di browser
            lihat_gambar_unit_edit.onload = function () {
                URL.revokeObjectURL(objectUrl);
            };
        } else {
            // Jika user membatalkan pilihan file (klik Cancel di dialog file)
            lihat_gambar_unit_edit.src = '#';
            lihat_gambar_unit_edit.style.display = "block";
        }

    });




    modal_tambah = document.getElementById('modal_tambah');
    modal_tambah.addEventListener('hidden.bs.modal', function () {

    // Sembunyikan kembali preview gambar saat modal ditutup
    lihat_gambar_unit_edit.src = '#';
    lihat_gambar_unit_edit.style.display = "none";
    });

</script>