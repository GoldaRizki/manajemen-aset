<!-- cukup form dan tombol close modals -->
 <form action="{{ route('unit.put') }}" method="POST" enctype="multipart/form-data">
    @method('PUT')
    @csrf

    <div class="mb-10">
        <label for="nama_unit_tambah" class="form-label">Nama Unit</label>
        <input name="nama_unit" value="{{ old('nama_unit') }}" type="text" id="nama_unit_tambah" class="form-control @error('nama_unit', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

    <div class="mb-10">
        <label for="singkatan_unit_tambah" class="form-label">Singkatan Unit</label>
        <input name="singkatan_unit" value="{{ old('singkatan_unit') }}" type="text" id="singkatan_unit_tambah" class="form-control @error('singkatan_unit', 'error_tambah') is-invalid @enderror form-control-solid" placeholder=""/>
    </div>

    <div class="mb-5">
        <input type="file" accept="image/*" name="gambar_unit" value="{{ old('gambar_unit') }}" style="@error('gambar_unit', 'error_tambah') is-invalid @enderror mb-5" id="gambar_unit_tambah">
    </div>

    <div class="mb-10">
        <image id="lihat_gambar_unit_tambah" style="width: 100%; height: auto; display: block;" />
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


<script>

    gambar_unit_tambah = document.getElementById('gambar_unit_tambah');
    lihat_gambar_unit_tambah = document.getElementById('lihat_gambar_unit_tambah');

    gambar_unit_tambah.addEventListener( 'change', (event) => {

        const file = event.target.files[0];

        if (file) {
            // Pastikan file yang dipilih adalah gambar
            if (!file.type.startsWith('image/')) {
                alert('Harap pilih file gambar yang valid.');
                gambar_unit_tambah.value = ''; // Reset input
                lihat_gambar_unit_tambah.style.display = "none";
                return;
            }

            // Buat URL sementara dari file lokal dan tampilkan ke <img>
            const objectUrl = URL.createObjectURL(file);
            lihat_gambar_unit_tambah.src = objectUrl;
            lihat_gambar_unit_tambah.style.display = "block";

            // Bebaskan memori setelah gambar selesai dimuat di browser
            lihat_gambar_unit_tambah.onload = function () {
                URL.revokeObjectURL(objectUrl);
            };
        } else {
            // Jika user membatalkan pilihan file (klik Cancel di dialog file)
            lihat_gambar_unit_tambah.src = '#';
            lihat_gambar_unit_tambah.style.display = "block";
        }

    });




    modal_tambah = document.getElementById('modal_tambah');
    modal_tambah.addEventListener('hidden.bs.modal', function () {

    // Sembunyikan kembali preview gambar saat modal ditutup
    lihat_gambar_unit_tambah.src = '#';
    lihat_gambar_unit_tambah.style.display = "none";
    });

</script>