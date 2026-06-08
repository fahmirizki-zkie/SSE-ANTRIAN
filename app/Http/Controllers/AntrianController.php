<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AntrianController extends Controller
{
    /**
     * Halaman Guest - Form input nama
     */
    public function guest()
    {
        return view('antrian.guest');
    }

    /**
     * Proses pendaftaran antrian
     */
    public function daftar(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
        ]);

        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        // Generate nomor antrian baru
        $nomorBaru = 1;
        if (!empty($data['antrian'])) {
            $nomorTerakhir = end($data['antrian'])['nomor'];
            $nomorBaru = $nomorTerakhir + 1;
        } elseif (!empty($data['terlambat'])) {
            $nomorTerakhir = end($data['terlambat'])['nomor'];
            $nomorBaru = $nomorTerakhir + 1;
        } elseif ($data['sedang_dipanggil']) {
            $nomorBaru = $data['sedang_dipanggil']['nomor'] + 1;
        }

        // Tambahkan ke antrian
        $data['antrian'][] = [
            'nomor' => $nomorBaru,
            'nama' => $request->nama,
        ];

        Cache::put('antrian_data', $data);

        return response()->json([
            'success' => true,
            'nomor' => $nomorBaru,
        ]);
    }

    /**
     * Halaman tiket antrian (tab baru)
     */
    public function tiket($nomor)
    {
        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        // Cari nama berdasarkan nomor
        $nama = 'Guest';
        foreach ($data['antrian'] as $item) {
            if ($item['nomor'] == $nomor) {
                $nama = $item['nama'];
                break;
            }
        }

        return view('antrian.tiket', [
            'nomor' => $nomor,
            'nama' => $nama,
        ]);
    }

    /**
     * Halaman Admin
     */
    public function admin()
    {
        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        return view('antrian.admin', [
            'data' => $data,
        ]);
    }

    /**
     * Panggil antrian berikutnya
     */
    public function panggil(Request $request)
    {
        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        if (empty($data['antrian'])) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrian',
            ]);
        }

        // Ambil antrian pertama
        $dipanggil = array_shift($data['antrian']);
        $data['sedang_dipanggil'] = $dipanggil;

        Cache::put('antrian_data', $data);

        return response()->json([
            'success' => true,
            'data' => $dipanggil,
        ]);
    }

    /**
     * Tandai yang sedang dipanggil sebagai terlambat
     */
    public function tandaiTerlambat(Request $request)
    {
        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        if (!$data['sedang_dipanggil']) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada yang sedang dipanggil',
            ]);
        }

        // Pindahkan ke list terlambat
        $data['terlambat'][] = $data['sedang_dipanggil'];
        $data['sedang_dipanggil'] = null;

        Cache::put('antrian_data', $data);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Panggil ulang yang terlambat
     */
    public function panggilTerlambat(Request $request)
    {
        $request->validate([
            'nomor' => 'required|integer',
        ]);

        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        // Cari di list terlambat
        $found = false;
        foreach ($data['terlambat'] as $key => $item) {
            if ($item['nomor'] == $request->nomor) {
                $data['sedang_dipanggil'] = $item;
                unset($data['terlambat'][$key]);
                $data['terlambat'] = array_values($data['terlambat']); // Re-index
                $found = true;
                break;
            }
        }

        if (!$found) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor tidak ditemukan',
            ]);
        }

        Cache::put('antrian_data', $data);

        return response()->json([
            'success' => true,
            'data' => $data['sedang_dipanggil'],
        ]);
    }

    /**
     * Halaman Papan Antrian (layar publik)
     */
    public function papan()
    {
        return view('antrian.papan');
    }

    /**
     * Papan Simple (tanpa SSE, pakai polling)
     */
    public function papanSimple()
    {
        return view('antrian.papan-simple');
    }

    /**
     * Test Cache
     */
    public function testCache()
    {
        $data = Cache::get('antrian_data', [
            'sedang_dipanggil' => null,
            'antrian' => [],
            'terlambat' => [],
        ]);

        return response()->json([
            'cache_driver' => config('cache.default'),
            'data' => $data,
        ]);
    }

    /**
     * SSE Stream endpoint
     */
    public function stream(Request $request)
    {
        set_time_limit(0); // Cegah PHP timeout
        ignore_user_abort(true); // Lanjut meski client disconnect
        
        // Set output buffering off untuk real-time streaming
        if (ob_get_level()) {
            ob_end_clean();
        }

        return response()->stream(function () {
            $lastData = null;
            $iterations = 0;
            $maxIterations = 3600; // 1 jam max (3600 detik)
            
            while (true) {
                $data = Cache::get('antrian_data', [
                    'sedang_dipanggil' => null,
                    'antrian' => [],
                    'terlambat' => [],
                ]);

                // Kirim data (setiap kali, browser akan handle duplicate)
                echo 'event: queue-update' . PHP_EOL;
                echo 'data: ' . json_encode($data) . PHP_EOL;
                echo PHP_EOL;

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();

                // Check connection
                if (connection_aborted()) {
                    break;
                }

                // Safety: break after max iterations
                $iterations++;
                if ($iterations > $maxIterations) {
                    break;
                }

                // Update setiap 2 detik (lebih hemat resource)
                sleep(2);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Accel-Buffering' => 'no',
            'Connection' => 'keep-alive',
        ]);
    }
}
