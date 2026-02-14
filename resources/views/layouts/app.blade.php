<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sistem Informasi Akademik</title>
    
    <link rel="stylesheet" href="{{ asset('assets/css/core/libs.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=2.0.0') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .rounded-4 { border-radius: 1.25rem !important; }
        /* Style default agar konten tidak terlalu mepet ke atas di halaman biasa */
        .content-inner {
            position: relative;
            z-index: 10;
            padding-top: 30px;
        }
        /* Khusus untuk halaman yang punya header biru (Dashboard) */
        .has-header-blue .content-inner {
            margin-top: -100px !important;
            padding-top: 0;
        }
    </style>
</head>
<body class="">
    @include('layouts.sidebar')

    <main class="main-content">
        <div class="position-relative">
            @include('layouts.navbar')

            @yield('header_custom')
        </div>

        <div class="content-inner container-fluid pb-0">
            @yield('content')
        </div>

        <footer class="footer">
            <div class="footer-body text-center py-3">
                <span class="text-muted">© 2026 SIAKAD.</span>
            </div>
        </footer>
    </main>

     <script src="{{ asset('assets/js/core/libs.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/external.min.js') }}"></script>
    <script src="{{ asset('assets/js/charts/widgetcharts.js') }}"></script>
    <script src="{{ asset('assets/js/hope-ui.js') }}"></script>
    @stack('scripts')
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('sidebar-search');
    
    // Selector untuk semua item menu di sidebar Hope UI
    const menuItems = document.querySelectorAll('.sidebar-list .nav-item');
    const menuHeaders = document.querySelectorAll('.sidebar-list .iq-header-title');

    searchInput.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();

        menuItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            
            if (text.includes(term)) {
                item.style.setProperty('display', 'block', 'important');
                
                // Jika item ketemu di dalam dropdown, buka parent-nya secara otomatis
                const parentCollapse = item.closest('.collapse');
                if (parentCollapse && term !== "") {
                    parentCollapse.classList.add('show');
                    // Mengubah icon arrow dropdown jika ada
                    const toggle = document.querySelector(`[data-bs-target="#${parentCollapse.id}"]`);
                    if(toggle) toggle.setAttribute('aria-expanded', 'true');
                }
            } else {
                item.style.setProperty('display', 'none', 'important');
            }
        });

        // Sembunyikan Header (seperti 'Data Master', 'Data Akademik') jika sedang mencari
        menuHeaders.forEach(header => {
            header.style.display = term === "" ? 'block' : 'none';
        });
    });
});
</script>
</body>
</html>