@extends('templates.app')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 fw-bold text-success">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard Staff
            </h1>
            <p class="text-muted">Ringkasan data konsultasi</p>
        </div>
    </div>

    {{-- CHART --}}
    <div class="row">
        {{-- BAR CHART --}}
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-bar-chart me-2"></i>Konsultasi per Hari (Bulan Ini)
                </div>
                <div class="card-body">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>

        {{-- PIE CHART --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-pie-chart me-2"></i>Status Konsultasi
                </div>
                <div class="card-body">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            fetch("{{ route('staff.dashboard.chart') }}")
                .then(response => response.json())
                .then(result => {

                //bar
                    const barCtx = document.getElementById('barChart');

                    new Chart(barCtx, {
                        type: 'bar',
                        data: {
                            labels: result.bar.labels,
                            datasets: [{
                                label: 'Jumlah Konsultasi',
                                data: result.bar.data,
                                backgroundColor: '#198754'
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { precision: 0 }
                                }
                            }
                        }
                    });

                    //pie
                    const pieCtx = document.getElementById('pieChart');

                    new Chart(pieCtx, {
                        type: 'pie',
                        data: {
                            labels: result.pie.labels,
                            datasets: [{
                                data: result.pie.data,
                                backgroundColor: [
                                    '#0d6efd',
                                    '#ffc107',
                                    '#198754'
                                ]
                            }]
                        }
                    });

                })
                .catch(error => {
                    console.error('Gagal load data chart:', error);
                });

        });
    </script>
@endpush
