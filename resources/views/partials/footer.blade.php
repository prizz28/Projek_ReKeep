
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
