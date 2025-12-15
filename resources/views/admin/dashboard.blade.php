@extends('templates.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Statistik Users</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    User Terdaftar Bulan Ini
                </div>
                <div class="card-body">
                    <canvas id="usersPie"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    Jumlah Staff
                </div>
                <div class="card-body">
                    <canvas id="staffBar"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        fetch("{{ route('admin.dashboard.chart') }}")
            .then(res => res.json())
            .then(res => {

                // PIE CHART
                new Chart(document.getElementById('usersPie'), {
                    type: 'pie',
                    data: {
                        labels: res.pie.labels,
                        datasets: [{
                            data: res.pie.data
                        }]
                    }
                });

                // BAR CHART
                new Chart(document.getElementById('staffBar'), {
                    type: 'bar',
                    data: {
                        labels: res.bar.labels,
                        datasets: [{
                            label: 'Jumlah Staff',
                            data: res.bar.data
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });

            });
    });
    </script>
@endpush
