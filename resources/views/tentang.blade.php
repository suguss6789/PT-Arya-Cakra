@extends('layouts.app')

@section('content')
<div class="container">
  <div class="py-3 text-center">
    <div class="page-header mx-auto" style="max-width:900px">
      <h2 class="mb-1" style="font-size:1.6rem">Tentang Kami</h2>
      <p class="lead mb-2" style="max-width:820px;color:#444;font-size:1.04rem;line-height:1.5">PT. Arya Cakra Mahkota adalah perusahaan yang bergerak di bidang jasa dan perdagangan, berlokasi di Hotel Bintang Wisata Mandiri Building, Lantai 1, Seroja – Jl. Raden Saleh, Cikini, Jakarta Pusat. Kami berkomitmen untuk memberikan layanan dan produk berkualitas tinggi kepada pelanggan di berbagai sektor industri.</p>
    </div>
  </div>

  <div class="row g-2">
    <div class="col-12">
      <h5 class="section-title">Visi</h5>
      <p class="mb-2" style="font-size:1rem">Menjadi perusahaan jasa dan perdagangan terkemuka di Indonesia yang terpercaya, inovatif, dan berorientasi pada kepuasan pelanggan di berbagai sektor industri.</p>

      <h5 class="section-title mt-3">Misi</h5>
      <ul class="mb-0" style="font-size:1rem">
        <li>Menyediakan layanan dan produk berkualitas tinggi sesuai kebutuhan pelanggan.</li>
        <li>Membangun hubungan jangka panjang yang profesional dengan mitra dan klien.</li>
        <li>Terus berinovasi dalam memberikan solusi terbaik di bidang jasa dan perdagangan.</li>
        <li>Menjaga integritas, kepercayaan, dan etika kerja dalam setiap aspek operasional.</li>
        <li>Memberdayakan sumber daya manusia yang kompeten melalui pengembangan berkelanjutan.</li>
      </ul>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
/* increase typography slightly and keep compact spacing */
.section-title{font-size:1rem;color:#333;font-weight:600}
.lead{font-size:1.03rem}
.page-header h2{margin-bottom:.25rem}
@media (max-width:767px){
  .lead{font-size:1rem}
  .section-title{font-size:.98rem}
  .container{padding-left:12px;padding-right:12px}
  .page-header{padding-left:6px;padding-right:6px}
}
</style>
@endpush
