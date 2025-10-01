<!-- SweetAlert2 CSS & JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function showDeleteConfirmation(event, userName) {
        event.preventDefault();

        Swal.fire({
            title: 'Anda Yakin?',
            html: `Anda akan menghapus pengguna <strong>${userName}</strong>.<br>Tindakan ini tidak dapat dibatalkan!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'bg-white dark:bg-gray-800',
                title: 'text-gray-900 dark:text-white',
                htmlContainer: 'text-gray-700 dark:text-gray-300'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // PERBAIKAN: Cari form terdekat dari tombol yang diklik, lalu kirimkan.
                event.target.closest('form').submit();
            }
        });
    }

    // Menampilkan notifikasi sukses jika ada di session
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false,
            customClass: {
                popup: 'bg-white dark:bg-gray-800',
                title: 'text-gray-900 dark:text-white',
                htmlContainer: 'text-gray-700 dark:text-gray-300'
            }
        });
    @endif

    // Menampilkan notifikasi error jika ada di session
    @if(session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: '{{ session('error') }}',
            icon: 'error',
            customClass: {
                popup: 'bg-white dark:bg-gray-800',
                title: 'text-gray-900 dark:text-white',
                htmlContainer: 'text-gray-700 dark:text-gray-300'
            }
        });
    @endif
</script>

