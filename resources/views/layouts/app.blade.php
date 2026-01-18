<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PT Arya Cakra Mahkota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
<style>
:root{--brand:#3bb54a;--muted:#6c757d;--accent:#f3a7b1}
body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial;color:#222}
.navbar{padding:.8rem 0;min-height:72px;box-shadow:0 1px 10px rgba(0,0,0,.04)}
.navbar-brand{font-size:1.12rem;font-weight:600;color:#111}
.navbar-logo{height:44px;object-fit:contain;margin-right:8px}
.navbar .nav-link{padding:.55rem .65rem;color:#444;font-size:1.08rem;font-weight:600}
.navbar .nav-link:hover{color:var(--brand)}
.btn-contact{padding:.45rem .7rem;font-size:.95rem}
.container.main-content{max-width:1100px;margin-top:1rem;margin-bottom:1rem;padding-left:12px;padding-right:12px}
footer{padding:.9rem 0;background:#fafafa;color:#333;border-top:1px solid #eee}
footer a{color:var(--brand);text-decoration:none}
/* Footer improvements for better alignment */
footer{background:#fafafa}
footer .container{max-width:1100px;padding-left:12px;padding-right:12px}
/* make the top footer row use space-between so left content sits left and email column sits right */
footer .row.gy-3.align-items-center{display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap}
footer .row.gy-3.align-items-center > .col-md-6{flex:0 0 48%;max-width:48%}
/* push copyright slightly down and reduce its visual weight */
footer .row.mt-3{margin-top:1.4rem}
footer .row.mt-3 .col-12{padding-top:0.6rem;color:#6c757d}
/* responsive: stack columns on small screens and keep left alignment */
@media (max-width:767px){
  footer .row.gy-3.align-items-center > .col-md-6{flex:0 0 100%;max-width:100%;text-align:left}
  footer .col-md-6.text-md-end{text-align:left!important}
}
</style>
@stack('styles')
</head>
<body>

<!-- Updated navbar: brand left, collapsed nav with links on the right and contact button -->
<nav class="navbar navbar-expand-lg navbar-light {{ (request()->is('katalog*') || request()->is('tentang*')) ? 'bg-pink' : 'bg-white' }}">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="{{ asset('images/logo-perusahaan.jfif') }}" alt="logo PT. Arya Cakra Mahkota" class="navbar-logo">
      <span>PT. Arya Cakra Mahkota</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/katalog') }}">Katalog</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/tentang') }}">Tentang Kami</a></li>
        <li class="nav-item ms-2">
          <!-- changed: make the Hubungi button open WhatsApp chat with +62 811-8129-6000 -->
          <a class="btn btn-success btn-contact" href="https://wa.me/6281181296000?text=Halo%20PT.%20Arya%20Cakra%20Mahkota%2C%20saya%20ingin%20bertanya" target="_blank" rel="noopener">📞 Hubungi</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container main-content">
  @yield('content')
</div>

<footer class="bg-light text-dark border-top">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap">
      <div class="footer-left" style="max-width:60%;">
        <strong>PT. Arya Cakra Mahkota</strong>
        <div class="text-muted small">Hotel Bintang Wisata Mandiri Building 1st Floor, Seroja – Jl. Raden Saleh, Cikini, Jakarta Pusat</div>
        <div class="mt-2 small text-muted">
          <div><strong>Telp</strong> 021 - 392 - 2566</div>
          <div><strong>HP</strong> 0811 - 8129 - 6000</div>
        </div>
      </div>

      <div class="footer-right text-end" style="max-width:35%;min-width:220px;">
        <div class="small"><strong>Email</strong></div>
        <div><a href="mailto:aryacakramahkota@gmail.com">aryacakramahkota@gmail.com</a></div>
        <div><a href="mailto:cakramahkota168@gmail.com">cakramahkota168@gmail.com</a></div>
      </div>
    </div>

    <div class="copyright mt-4 text-center w-100 small text-muted">
      Copyright © 2020. PT. Arya Cakra Mahkota. All rights reserved.
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>