
<footer class="footer {{ auth()->check() && auth()->user()->role === 'admin' ? 'footer-admin' : '' }}">
    <div class="container footer-content">

        <a href="{{ auth()->check()
            ? (auth()->user()->role === 'admin'
                ? route('admin.dashboard')
                : route('user.dashboard'))
            : url('/') }}" class="logo footer-logo">
            <span class="logo-icon">♻</span>
            ReKeep
        </a>

        <p>
            Bersama ReKeep, material yang tidak terpakai
            dapat menjadi sesuatu yang bernilai.
        </p>

        <span>
            © {{ date('Y') }} ReKeep. Reuse for a Better Future.
        </span>

    </div>
</footer>


{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Notifikasi berhasil
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#269B55'
        });
    @endif

    // Notifikasi gagal
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan!',
            text: @json(session('error')),
            confirmButtonColor: '#269B55'
        });
    @endif

    // Notifikasi validasi
    @if($errors->any())
        Swal.fire({
            icon: 'warning',
            title: 'Periksa Kembali!',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#269B55'
        });
    @endif
</script>
</body>
</html>

