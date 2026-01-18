@extends('layouts.app')

@section('content')
<main>
    <section class="hero text-center" style="background-image: url('{{ asset('images/beranda.png') }}');">
        <div class="hero-overlay"></div>
        <div class="container hero-inner">
            <div class="hero-box mx-auto">
                <h1 class="hero-title">Solusi Terbaik untuk Kebutuhan<br>Jasa & Perdagangan Anda</h1>
                <p class="hero-lead">PT. Arya Cakra Mahkota telah dipercaya dalam berbagai produk berkualitas, berfokus pada strategi di Jakarta Pusat.</p>
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <a href="{{ url('/#hubungi') }}" class="btn btn-cta btn-success">Hubungi Kami</a>
                    <a href="{{ url('/katalog') }}" class="btn btn-cta btn-success">Pelajari Lebih Lanjut</a>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="section text-center py-5">
        <div class="container">
            <h2>Tentang PT. Arya Cakra Mahkota</h2>
            <p class="lead mx-auto" style="max-width:900px;margin-top:16px;color:#444">PT. Arya Cakra Mahkota adalah perusahaan yang bergerak di bidang jasa dan perdagangan, berlokasi di Hotel Bintang Wisata Mandiri Building, Lantai 1, Seroja Jl. Raden Saleh, Cikini, Jakarta Pusat. Sejak awal berdiri, kami berkomitmen untuk memberikan layanan terbaik dan produk berkualitas tinggi kepada pelanggan di berbagai sektor industri.</p>
            <a href="{{ url('/tentang') }}" class="btn btn-success mt-3">Lihat Tentang Kami</a>
        </div>
    </section>

    <section class="section bg-light text-center py-5">
        <div class="container">
            <h2>Katalog Produk</h2>
            <p class="mx-auto" style="max-width:900px;margin:8px auto 24px;color:#666">Solusi terbaik untuk kebutuhan industri Anda, mulai dari alat berat, perlindungan kerja, hingga sistem perpipaan.</p>
            <div class="row justify-content-center g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/card1.png') }}" class="card-img-top mx-auto d-block" style="width:90%;aspect-ratio:1/1;object-fit:cover;background:#fff;padding:12px;border-radius:18px">
                        <div class="card-body text-center">
                            <h5>Heavy Equipment & Parts</h5>
                            <p class="text-muted">Ropes, chains, hoists, and other industrial equipment for construction and mining projects.</p>
                            <a href="{{ url('/katalog') }}" class="btn btn-sm btn-success">Lihat Lebih Banyak</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/card2.png') }}" class="card-img-top mx-auto d-block" style="width:90%;aspect-ratio:1/1;object-fit:cover;background:#fff;padding:12px;border-radius:18px">
                        <div class="card-body text-center">
                            <h5>Safety & Equipment</h5>
                            <p class="text-muted">Perlengkapan keselamatan seperti helm, pelindung tubuh, dan perlengkapan lainnya untuk proteksi di tempat kerja.</p>
                            <a href="{{ url('/katalog') }}" class="btn btn-sm btn-success">Lihat Lebih Banyak</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/card3.png') }}" class="card-img-top mx-auto d-block" style="width:90%;aspect-ratio:1/1;object-fit:cover;background:#fff;padding:12px;border-radius:18px">
                        <div class="card-body text-center">
                            <h5>Pipe & Fitting / Plates</h5>
                            <p class="text-muted">Beragam pipa, fitting, dan plat yang digunakan untuk instalasi dan konstruksi industri.</p>
                            <a href="{{ url('/katalog') }}" class="btn btn-sm btn-success">Lihat Lebih Banyak</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="hubungi" class="section text-center py-5">
        <div class="container">
            <div class="contact bg-dark text-white p-4 rounded">
                <h3>Hubungi Kami</h3>
                <p>Kami siap membantu Anda. Jangan ragu untuk menghubungi kami untuk informasi produk, konsultasi, atau penawaran kerja sama.</p>
                <p><strong>Alamat Kantor:</strong> Hotel Bintang Wisata Mandiri Building 1st Floor, Seroja – Jl. Raden Saleh, Cikini, Jakarta Pusat</p>
                <p><strong>Telepon:</strong> 021-3122-2566</p>
                <p><strong>Handphone:</strong> 0811-8129-6000</p>
                <p><strong>Email:</strong> aryacakramahkota@gmail.com</p>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
/* Ensure the page has no default gaps so the hero image reaches the very top/left/right edges */
html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  width: 100%;
  overflow-x: hidden; /* prevent horizontal scroll when we use 100vw */
}

/* When this view is rendered inside the global .container.main-content, remove that container's top spacing so hero is flush to top */
.container.main-content {
  margin-top: 0 !important;
  padding-left: 0 !important;
  padding-right: 0 !important;
}

/* Page-specific header override for beranda */
.navbar{background:#f3c6ca !important}
.navbar .navbar-brand img{height:36px}
.navbar .nav-link{color:#2b2b2b;font-weight:600}
.navbar .btn-contact{background:#2fa64f;color:#fff;border:none}

/* Full-bleed hero that covers the viewport and centers the content box */
.hero{
  background-size:cover;
  background-position:center center;
  background-repeat:no-repeat;
  position:relative;
  color:#fff;
  width:100vw; /* span the full viewport width regardless of parent container */
  min-height:100vh;
  display:block;
  margin:0;
  padding:0;
  /* center the 100vw element when it's inside a centered container */
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
}
.hero-overlay{position:absolute;inset:0;background:linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45));z-index:1}
.hero-inner{position:relative;z-index:2;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:0}
.hero-box{background:rgba(0,0,0,0.58);padding:36px 48px;border-radius:10px;max-width:920px;margin:auto}
.hero-title{font-size:56px;line-height:1.04;font-weight:700;margin:0 0 12px;text-align:center}
.hero-lead{color:#e9eef0;margin:0;max-width:760px;text-align:center}
.btn-cta{padding:.65rem 1.15rem;border-radius:6px}
.btn-pink{background:#f3a7b1;color:#fff;border:none}
.btn-cta.btn-success{background:#28a745;border-color:#28a745;color:#fff}

@media (max-width:991px){
  .hero-title{font-size:42px}
  .hero-box{padding:28px;max-width:720px}
}
@media (max-width:576px){
  .hero{min-height:70vh}
  .hero-title{font-size:26px}
  .hero-box{padding:18px;max-width:100%}
  .navbar{padding:.6rem 0}
  .navbar .nav-link{padding:.4rem .5rem}
}
</style>
@endpush

@push('scripts')
<script>
// optional JS
</script>
@endpush
