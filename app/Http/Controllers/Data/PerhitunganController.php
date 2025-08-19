<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Data\Nilai;
use App\Models\Data\Alternatif;
use App\Models\Data\Kriteria;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PerhitunganController extends Controller
{

    public function index()
    {
        $alternatifs = Alternatif::with('penilaians.kriteria')->get();
        $kriterias = Kriteria::all();

        // matriks data nilai asli
        $matriks = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $nilai = $alt->penilaians->firstWhere('id_kriteria', $krit->id_kriteria)->nilai ?? 0;
                $matriks[$alt->id_alternatif][$krit->id_kriteria] = $nilai;
            }
        }

        // Hitung normalisasi
        $pembagi = [];
        foreach ($kriterias as $krit) {
            $sumKuadrat = 0;
            foreach ($alternatifs as $alt) {
                $sumKuadrat += pow($matriks[$alt->id_alternatif][$krit->id_kriteria], 2);
            }
            $pembagi[$krit->id_kriteria] = sqrt($sumKuadrat);
        }

        $normalisasi = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $normalisasi[$alt->id_alternatif][$krit->id_kriteria] =
                    $matriks[$alt->id_alternatif][$krit->id_kriteria] / $pembagi[$krit->id_kriteria];
            }
        }

        // Hitung normalisasi terbobot
        $terbobot = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $terbobot[$alt->id_alternatif][$krit->id_kriteria] =
                    $normalisasi[$alt->id_alternatif][$krit->id_kriteria] * $krit->bobot;
            }
        }

        // Hitung Yi
        $hasil = [];
        foreach ($alternatifs as $alt) {
            $sumBenefit = 0;
            $sumCost = 0;
            foreach ($kriterias as $krit) {
                if ($krit->tipe == 'benefit') {
                    $sumBenefit += $terbobot[$alt->id_alternatif][$krit->id_kriteria];
                } else {
                    $sumCost += $terbobot[$alt->id_alternatif][$krit->id_kriteria];
                }
            }
            $hasil[$alt->id_alternatif] = $sumBenefit - $sumCost;
        }

        // foreach ($alternatifs as $alt) {
        //     if ($alt->nama === 'Fortuner Diesel Matic') {
        //         dd([
        //             'matriks_mentah' => $matriks[$alt->id_alternatif] ?? null,
        //             'normalisasi'    => $normalisasi[$alt->id_alternatif] ?? null,
        //             'terbobot'       => $terbobot[$alt->id_alternatif] ?? null,
        //             'hasil_akhir'    => $hasil[$alt->id_alternatif] ?? null,
        //         ]);
        //     }
        // }

        arsort($hasil);
        $title = 'Data Perhitungan';
        return view('data.perhitungan.index', compact('title', 'alternatifs', 'kriterias', 'matriks', 'normalisasi', 'terbobot', 'hasil'));
    }
}