@extends('layout.app')
@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>

<div class="container-fluid mb-4">
    <div class="container">
        @auth

        <p class="fs-4 text-primary">Welcome, <b>{{ Auth::user()->nama_user }}</b></p>

        @else
        <p>Welcome</p>
        @endauth
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-header">
                    Kategori
                </div>
                <div class="card-body">
                    <h3>{{ $jumlah_kategori }} data kategori</h3>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.kategori.index') }}" class="text-white text-decoration-none">Selengkapnya &raquo;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-header">
                    produk
                </div>
                <div class="card-body">
                    <h3>{{ $jumlah_produk }} data produk</h3>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.produk.index') }}" class="text-white text-decoration-none">Selengkapnya &raquo;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-header">
                    penjualan
                </div>
                <div class="card-body">
                    <h3>{{ $jumlah_penjualan }} data penjualan</h3>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.penjualan.index') }}" class="text-white text-decoration-none">Selengkapnya &raquo;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-header">
                    Total Transaksi
                </div>
                <div class="card-body">
                    <h3>Rp {{ number_format($total_penjualan, 0, ',', '.') }}</h3>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.penjualan.index') }}" class="text-white text-decoration-none">Selengkapnya &raquo;</a>
                </div>
            </div>
        </div>
    </div>

</div>


<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<figure class="highcharts-figure shadow-lg mt-4 mb-4">
    <div id="container"></div>
    
</figure>

<script>
    // Data retrieved https://en.wikipedia.org/wiki/List_of_cities_by_average_temperature
    Highcharts.chart('container', {
        chart: {
            type: 'line'
        },
        title: {
            text: 'Grafik Penjualan SiGitar'
        },
        subtitle: {
            text: '' 
        },
        xAxis: {
            categories: <?= json_encode($categories) ?>
        },
        yAxis: {
            title: {
                text: 'Total Rp'
            }
        },
        plotOptions: {
            line: {
                dataLabels: {
                    enabled: true
                },
                enableMouseTracking: false
            }
        },
        series: [{
            name: 'Total',
            data: <?= json_encode($data) ?>
        }, ]
    });
</script>

<!-- <h1 class="text-dark fw-semibold">Melodi adalah sebuah Rasa yang <br>
    tercipta dalam setiap Petikan.</h1>
<h3 class="fs-5">Gunakan Hati Untuk Memilih Yang Pasti</h3>
<div class="container text-center mt-4 pt-4">
    <a href="#"><button class="btn btn-bottom tombol">Jelajahi Koleksi Kami Sekarang!</button></a>
</div> -->
@endsection