@extends('layouts.user')

@section('title', "Home - INVENTARI'S")

@section('content')
	<div class="hero-area hero-bg">
		<div class="container">
			<div class="row justify-content-center text-center">
				<div class="col-lg-10 mx-auto">
					<div class="hero-text">
						<div class="hero-text-tablecell">
							<p class="subtitle">SISTEM PEMINJAMAN INVENTARIS</p>
							<h1>INVENTARI'S</h1>
							<div class="hero-btns">
								<a href="{{ route('user.katalog-barang') }}" class="boxed-btn">Lihat Katalog Barang</a>
								<a href="{{ route('user.peminjaman.riwayat') }}" class="bordered-btn">Riwayat Peminjaman</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="list-section pt-80 pb-80">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center h-100">
						<div class="list-icon">
							<i class="fas fa-boxes"></i>
						</div>
						<div class="content">
							<h3>Katalog Terdata</h3>
							<p>Cek stok barang secara real-time</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center h-100">
						<div class="list-icon">
							<i class="fas fa-clipboard-check"></i>
						</div>
						<div class="content">
							<h3>Peminjaman Mudah</h3>
							<p>Ajukan peminjaman barang cepat</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="list-box d-flex align-items-center h-100">
						<div class="list-icon">
							<i class="fas fa-history"></i>
						</div>
						<div class="content">
							<h3>Riwayat Tercatat</h3>
							<p>Pantau status pengajuan &amp; stok</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="product-section mt-100 mb-100">
		<div class="container">
			<div class="row justify-content-center text-center">
				<div class="col-lg-8 mx-auto">
					<div class="section-title">
						<h3><span class="orange-text">Katalog</span> Barang</h3>
						<p>Cek ketersediaan stok barang sebelum mengajukan peminjaman.</p>
					</div>
				</div>
			</div>

			<div class="row justify-content-center">
				@forelse (($barangs ?? collect())->take(3) as $barang)
					<div class="col-lg-4 col-md-6 text-center mb-4">
						<div class="single-product-item d-flex flex-column h-100 mb-0">
							<div class="product-image d-flex align-items-center justify-content-center" style="height: 220px;">
								@if (!empty($barang->gambar))
									<a href="{{ route('user.katalog-barang') }}" class="d-flex align-items-center justify-content-center w-100 h-100">
										<img src="{{ asset('storage/' . $barang->gambar) }}"
											alt="{{ $barang->nama_barang }}"
											style="max-height: 190px; width: auto !important; max-width: 100%; object-fit: contain;">
									</a>
								@else
									<div class="text-muted small">Belum ada foto</div>
								@endif
							</div>

							<h3>{{ $barang->nama_barang }}</h3>
							<p class="product-price">
								<span>{{ $barang->kode_barang }} | {{ $barang->kategori }}</span>
								@if ($barang->stok > 0)
									Stok: {{ $barang->stok }}
								@endif
							</p>

							<div class="mt-auto pt-2">
								@if ($barang->stok > 0)
									<a href="{{ route('user.peminjaman.create', ['barang_id' => $barang->id]) }}"
										class="btn btn-sm btn-warning text-dark rounded-pill px-3 py-1 fw-semibold"
										style="width: auto !important; display: inline-block !important;">
										Pinjam
									</a>
								@else
									<span class="badge rounded-pill text-bg-warning text-dark px-3 py-2 fw-semibold"
										style="width: auto !important; display: inline-block !important;">
										Sedang Dipinjam
									</span>
								@endif
							</div>
						</div>
					</div>
				@empty
					<div class="col-12 text-center py-3">
						<p class="text-muted mb-0">Belum ada data barang.</p>
					</div>
				@endforelse
			</div>

			<div class="row mt-3">
				<div class="col-12 text-center">
					<a href="{{ route('user.katalog-barang') }}" class="boxed-btn">Lihat Semua Katalog</a>
				</div>
			</div>
		</div>
	</div>

	<div class="abt-section mb-100" id="tentang-inventaris">
		<div class="container">
			<div class="row align-items-center gy-4">
				<div class="col-lg-6 col-md-12">
					<div class="about-image-box text-center">
						<img src="{{ asset('user/assets/img/inven.png') }}"
							alt="Ilustrasi INVENTARI'S"
							class="img-fluid rounded-3 shadow-sm">
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="abt-text">
						<p class="top-sub">Tentang Aplikasi</p>
						<h2>Tentang <span class="orange-text">INVENTARI'S</span></h2>
						<p>INVENTARI'S adalah aplikasi pengelolaan inventaris yang memudahkan pengguna mengecek ketersediaan stok barang pada katalog, mengajukan peminjaman secara terstruktur, serta memantau status pengajuan melalui halaman riwayat peminjaman.</p>
						<p>Setiap pengajuan peminjaman yang dikirim akan tercatat otomatis dan memperbarui ketersediaan stok barang agar pencatatan tetap tertib dan akurat.</p>
						<a href="{{ route('user.katalog-barang') }}" class="boxed-btn mt-3">Mulai Pinjam Barang</a>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection