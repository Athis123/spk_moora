@extends('layouts.stisla')

@section('title', $title)

@section('content')
    @include('components.breadcrumbs', [
        'title' => $title,
        'breadcrumbs' => [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard.index')],
            ['label' => 'Data Perhitungan']
        ]
    ])

<div class="section-body">
    <div class="card card-primary">
        <div class="card-header">
            <div class="col-md-auto mb-2">
                <h4>Data Matriks Normalisasi</h4>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <!-- Matriks Normalisasi -->
                <table class="table table-bordered" id="table-normalisasi" width="100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach($kriterias as $krit)
                                <th class="text-nowrap">{{ $krit->nama }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatifs as $alt)
                            <tr>
                                <td class="text-nowrap">{{ $alt->nama }}</td>
                                @foreach($kriterias as $krit)
                                    <td>{{ number_format($normalisasi[$alt->id_alternatif][$krit->id_kriteria], 3) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-primary">
        <div class="card-header">
            <div class="col-md-auto mb-2">
                <h4>Data Matriks Terbobot</h4>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <!-- Matriks Terbobot -->
                <table class="table table-bordered" id="table-terbobot" width="100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach($kriterias as $krit)
                                <th class="text-nowrap">{{ $krit->nama }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatifs as $alt)
                            <tr>
                                <td class="text-nowrap">{{ $alt->nama }}</td>
                                @foreach($kriterias as $krit)
                                    <td>{{ number_format($terbobot[$alt->id_alternatif][$krit->id_kriteria], 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <div class="card card-primary">
            <div class="card-header">
                <div class="col-md-auto mb-2">
                    <h4>Hasil Akhir (Yi)</h4>
                </div>
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <!-- Hasil Akhir -->
                <table class="table table-bordered" id="table-hasil" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">Rank</th>
                            <th class="text-center">Alternatif</th>
                            <th class="text-center">Yi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rank = 1; @endphp
                        @foreach($hasil as $id_alt => $nilai)
                            <tr>
                                <td class="text-center">{{ $rank++ }}</td>
                                <td>{{ $alternatifs->firstWhere('id_alternatif', $id_alt)->nama }}</td>
                                <td>{{ number_format($nilai, 3) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#table-normalisasi').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true
    });

    $('#table-terbobot').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true
    });

    $('#table-hasil').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true
    });
});
</script>
@endpush

