<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman – FutureLib</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { padding-top: 80px; }
        .badge-status-pinjam { background: #ffc107; color: #000; }
        .badge-status-kembali { background: #28a745; color: #fff; }
        .table-glass { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .main-wrapper { min-height: 80vh; margin-top: 20px; }
        
        /* Text Deleted Style */
        .text-deleted {
            color: #dc3545;
            font-style: italic;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .text-deleted i {
            font-size: 0.9rem;
        }
        
        /* FOOTER */
        footer {
            background: #003366;
            color: white;
        }
        footer h5, footer h6 {
            color: white;
        }
        footer p, footer a {
            color: #a3d5ff;
        }
        footer a:hover {
            color: #83c9f4;
        }
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: #83c9f4;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }
        .social-icons a:hover {
            background: #a3d5ff;
            transform: translateY(-3px);
        }
        .footer-links a {
            color: #a3d5ff;
            text-decoration: none;
            margin: 0 1rem;
        }
        .footer-links a:hover {
            color: #83c9f4;
        }
    </style>
</head>
<body>

<!-- NAVBAR SESUAI HOME -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav" style="background: rgba(163, 213, 255, 0.95) !important; backdrop-filter: blur(10px);">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary-custom" href="{{ url('/') }}">
            <i class="bi bi-book-fill"></i> CrystalLib
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a href="{{ url('/') }}" class="nav-link text-primary-custom">Home</a></li>
                <li class="nav-item">
                    <a href="{{ route('buku.katalog') }}" class="nav-link text-primary-custom active">Katalog</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('riwayat') }}" class="nav-link">
                        riwayat 
                    </a>
                </li>
                <li class="nav-item ms-2">
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="d-inline mt-1">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HEADER HALAMAN -->
<header class="py-5 bg-light" data-aos="fade-down">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-primary-custom">riwayat Peminjaman Buku</h1>
        <p class="lead text-muted">Kelola dan pantau semua aktivitas peminjaman buku di perpustakaan digital kami. Di sini Anda dapat melihat riwayat peminjaman buku Anda, termasuk status, tanggal kembali, dan denda jika ada keterlambatan.</p>
    </div>
</header>

<div class="main-wrapper">
    <div class="container">
        {{-- Tabel Glass --}}
        <div class="table-glass" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjams as $p)
                        <tr>
                            <td>{{ ($pinjams->currentPage()-1)*$pinjams->perPage()+$loop->iteration }}</td>
                            <td class="fw-semibold">
                                @if($p->buku)
                                    {{ $p->buku->judul }}
                                @else
                                    <span class="text-deleted">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        Buku Dihapus
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($p->user)
                                    <div class="fw-medium">{{ $p->user->name }}</div>
                                    <small class="text-muted">{{ $p->user->email }}</small>
                                @else
                                    <span class="text-deleted">
                                        <i class="bi bi-person-x-fill"></i>
                                        User Dihapus
                                    </span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}</td>
                            <td>
                                @if($p->status == 'pinjam')
                                    <span class="badge badge-status-pinjam">⏳ Dipinjam</span>
                                @else
                                    <span class="badge badge-status-kembali">✔ Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status == 'pinjam' && now()->gt($p->tgl_kembali))
                                    Rp {{ number_format(now()->diffInDays($p->tgl_kembali) * 1000, 0, ',', '.') }}
                                @else
                                    Rp 0
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-muted">Belum ada data peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center p-3">
                {{ $pinjams->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="addPinjamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('pinjam.store') }}" method="POST" id="formPinjam">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Peminjaman</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Anggota</label>
                        <select name="user_id" class="form-select rounded-3 shadow-sm" required>
                            <option value="">-- Pilih --</option>
                            @foreach($anggotas as $a)
                                <option value="{{ $a->id }}">{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Buku (Max 3)</label>
                        <div class="bg-light rounded-3 p-3" style="max-height:220px;overflow:auto">
                            @foreach($bukus as $b)
                            <div class="form-check d-flex justify-content-between mb-2">
                                <input class="form-check-input buku-checkbox" type="checkbox" name="buku_id[]" value="{{ $b->id }}">
                                <label class="form-check-label flex-grow-1 ms-2">
                                    {{ $b->judul }}
                                </label>
                                <span class="badge bg-dark bg-opacity-10 text-dark">Stok {{ $b->jumlah }}</span>
                            </div>
                            @endforeach
                        </div>
                        <small id="bukuCounter" class="text-muted">0 buku dipilih</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control rounded-3 shadow-sm" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<footer id="kontak" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-book-fill"></i> CrystalLib</h5>
                <p>Sistem perpustakaan digital modern untuk kemudahan akses ke ribuan koleksi buku</p>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Link Cepat</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#fitur" class="text-decoration-none">Fitur</a></li>
                    <li class="mb-2"><a href="#buku" class="text-decoration-none">Buku Populer</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none">Tentang Kami</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Hubungi Kami</h6>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>Kendal, Indonesia</p>
                <p class="mb-2"><i class="bi bi-envelope me-2"></i>info@CrystalLib.com</p>
                <p><i class="bi bi-telephone me-2"></i>+62 123 456 7890</p>
            </div>
        </div>
        <hr style="color: #a3d5ff;">
        <div class="row">
            <div class="col-12 text-center">
                <span class="text-secondary">
                    <i class="bi bi-c-circle"></i>
                    {{ date('Y') }} <strong>CrystalLib</strong> By Gilang
                </span>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

    // Counter buku maks 3
    const cbs = document.querySelectorAll('.buku-checkbox');
    const counter = document.getElementById('bukuCounter');
    const update = () => {
        const n = [...cbs].filter(x => x.checked).length;
        counter.textContent = `${n} buku dipilih (Max 3)`;
        cbs.forEach(cb => cb.disabled = !cb.checked && n >= 3);
    };
    cbs.forEach(cb => cb.addEventListener('change', update));
</script>
<script>
    // NAVBAR SCROLL EFFECT
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        const scrollTop = document.getElementById('scrollTop');
        
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
            if (scrollTop) scrollTop.classList.add('show');
        } else {
            nav.classList.remove('scrolled');
            if (scrollTop) scrollTop.classList.remove('show');
        }
    });

    // SCROLL TO TOP
    const scrollTopBtn = document.getElementById('scrollTop');
    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // COUNTER ANIMATION
    const counters = document.querySelectorAll('.counter');
    let animated = false;

    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.dataset.target;
            let count = 0;
            const duration = 2000;
            const increment = target / (duration / 16);

            const update = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count).toLocaleString();
                    requestAnimationFrame(update);
                } else {
                    counter.innerText = target.toLocaleString() + (target === 98 ? '%' : '+');
                }
            };
            update();
        });
    };

    // SCROLL ANIMATION
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                if (entry.target.classList.contains('stats') && !animated) {
                    animateCounters();
                    animated = true;
                }
            }
        });
    }, observerOptions);

    document.querySelectorAll('.parallax-section').forEach(section => {
        observer.observe(section);
    });

    const statsSection = document.querySelector('.stats');
    if (statsSection) observer.observe(statsSection);

    // SMOOTH SCROLL
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // SEARCH BOX INTERACTION
    const searchInput = document.querySelector('.search-box input');
    const searchBtn = document.querySelector('.search-box button');

    if (searchInput && searchBtn) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.05)';
        });

        searchInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                performSearch(this.value);
            }
        });

        searchBtn.addEventListener('click', function() {
            if (searchInput.value.trim()) {
                performSearch(searchInput.value);
            }
        });
    }

    function performSearch(query) {
        showNotification(`Mencari: "${query}"...`, 'info');
        if (searchInput) searchInput.value = '';
        
        setTimeout(() => {
            const bukuSection = document.getElementById('buku');
            if (bukuSection) bukuSection.scrollIntoView({ behavior: 'smooth' });
        }, 500);
    }

    // BOOK CARD CLICK
    document.querySelectorAll('.book-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('button')) {
                const title = this.querySelector('h6').textContent;
                showNotification(`Membuka detail: ${title}`, 'info');
            }
        });
    });

    // BORROW BOOK BUTTON
    document.querySelectorAll('.borrow-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const card = this.closest('.book-card');
            const title = card.querySelector('h6').textContent;
            const author = card.querySelector('small').textContent;
            
            this.innerHTML = '<i class="bi bi-check-circle"></i> Dipinjam';
            this.style.background = '#28a745';
            this.disabled = true;
            
            showNotification(`Berhasil meminjam "${title}" oleh ${author}`, 'success');
            addActivity('Anda', title);
        });
    });

    // NOTIFICATION SYSTEM
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : type === 'info' ? '#83c9f4' : '#ffc107'};
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 10000;
            animation: slideIn 0.3s ease;
            max-width: 350px;
        `;
        notification.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    // CATEGORY FILTER
    const categoryBtns = document.querySelectorAll('.category-btn');
    const bookItems = document.querySelectorAll('.book-item');

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const category = this.dataset.category;
            let visibleCount = 0;

            bookItems.forEach((item, index) => {
                if (category === 'all' || item.dataset.category === category) {
                    setTimeout(() => {
                        item.style.display = 'block';
                        item.style.animation = 'fadeInUp 0.5s ease forwards';
                    }, index * 50);
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            showNotification(`Menampilkan ${visibleCount} buku kategori ${category === 'all' ? 'semua' : category}`, 'info');
        });
    });

    const bookStyle = document.createElement('style');
    bookStyle.textContent = `
        @keyframes fadeInUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    `;
    document.head.appendChild(bookStyle);

    // FAQ ACCORDION
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', () => {
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                item.classList.toggle('active');
            });
        }
    });

    // SIMULATE LIVE ACTIVITY
    const activities = [
        { name: 'Budi', book: 'Laskar Pelangi', time: '2 menit yang lalu' },
        { name: 'Siti', book: 'Bumi Manusia', time: '5 menit yang lalu' },
        { name: 'Ahmad', book: 'Negeri 5 Menara', time: '8 menit yang lalu' },
        { name: 'Rina', book: 'Perahu Kertas', time: '12 menit yang lalu' }
    ];

    let activityIndex = 0;
    const activityFeed = document.getElementById('activityFeed');

    function updateActivityFeed() {
        if (!activityFeed) return;
        
        activityIndex = (activityIndex + 1) % activities.length;
        const activity = activities[activityIndex];
        
        activityFeed.innerHTML = `
            <div class="activity-item" style="animation: fadeInLeft 0.5s ease;">
                <div class="activity-icon"><i class="bi bi-book"></i></div>
                <div>
                    <strong>${activity.name}</strong> meminjam <em>${activity.book}</em>
                    <small class="d-block text-muted">${activity.time}</small>
                </div>
            </div>
        `;
    }

    if (activityFeed) {
        setInterval(updateActivityFeed, 5000);
    }

    const activityStyle = document.createElement('style');
    activityStyle.textContent = `
        @keyframes fadeInLeft {
            from { transform: translateX(-30px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    `;
    document.head.appendChild(activityStyle);

    function addActivity(name, book) {
        activities.unshift({ name, book, time: 'Baru saja' });
        if (activities.length > 10) activities.pop();
        updateActivityFeed();
    }

    // NEWSLETTER SUBSCRIPTION
    function subscribeNewsletter() {
        const email = document.getElementById('newsletterEmail');
        if (email && email.value.trim() && email.value.includes('@')) {
            showNotification(`Terima kasih! Email ${email.value} berhasil didaftarkan`, 'success');
            email.value = '';
        } else {
            showNotification('Mohon masukkan email yang valid', 'warning');
        }
    }

    // FEATURE CARD CLICK INFO
    document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('click', function() {
            const title = this.querySelector('h5');
            if (title) {
                showNotification(`Fitur: ${title.textContent}`, 'info');
            }
        });
    });
</script>

</body>
</html>