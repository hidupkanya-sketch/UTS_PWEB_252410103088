<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getItems(): array
    {
        return [
            [
                'kode' => 'TGS-01',
                'tugas' => 'Membuat Game Nameless Cat',
                'mata kuliah' => 'Grafika Komputer',
                'durasi' => '1,5 Jam',
                'status' => 'Selesai',
            ],
            [
                'kode' => 'TGS-02',
                'tugas' => 'Membuat Website Penjualan Tiket Wisata',
                'mata kuliah' => 'Pemrograman Web',
                'durasi' => '3 Jam',
                'status' => 'Selesai',
            ],
            [
                'kode' => 'TGS-03',
                'tugas' => 'Analisis Pathfinding di Roblox Studio Menggunakan Algoritma A*',
                'mata kuliah' => 'Kecerdasan Buatan',
                'durasi' => '3 Jam',
                'status' => 'Berjalan',
            ],
            [
                'kode' => 'TGS-04',
                'tugas' => 'Membuat Website Manajemen Inventaris Hasil Panen',
                'mata kuliah' => 'Pemrograman Fungsional',
                'durasi' => '2,5 Jam',
                'status' => 'Belum Selesai',
            ],
            [
                'kode' => 'TGS-05',
                'tugas' => 'Anilisis Perkembangan Urban Farming di perkotaan',
                'mata kuliah' => 'Pertanian Industrial Berkelanjutan',
                'durasi' => '2,5 Jam',
                'status' => 'Belum Selesai',
            ],
        ];
    }

    private function resolveUsername(Request $request, ?string $username = null): string
    {
        $resolved = $username
            ?? $request->query('username')
            ?? $request->session()->get('username')
            ?? 'Mahasiswa';

        $cleanName = trim((string) $resolved) !== '' ? trim((string) $resolved) : 'Mahasiswa';
        $request->session()->put('username', $cleanName);

        return $cleanName;
    }

    public function showLogin()
    {
        return view('login', [
            'pageTitle' => 'Masuk',
        ]);
    }

    public function handleLogin(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50'],
        ], [
            'username.required' => 'Username wajib diisi.',
        ]);

        $username = trim($validated['username']);
        $request->session()->put('username', $username);

        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request, ?string $username = null)
    {
        $activeUser = $this->resolveUsername($request, $username);
        $items = $this->getItems();

        $summary = [
            'total_tugas' => count($items),
            'selesai' => count(array_filter($items, fn($item) => ($item['status'] ?? '') === 'Selesai')),
            'berjalan' => count(array_filter($items, fn($item) => ($item['status'] ?? '') === 'Berjalan')),
            'belum_selesai' => count(array_filter($items, fn($item) => ($item['status'] ?? '') !== 'Selesai')),
        ];

        return view('dashboard', [
            'pageTitle' => 'Dashboard',
            'username' => $activeUser,
            'summary' => $summary,
            'highlights' => array_slice($items, 0, 2),
        ]);
    }

    public function pengelolaan(Request $request, ?string $username = null)
    {
        $activeUser = $this->resolveUsername($request, $username);
        $items = $this->getItems();

        return view('pengelolaan', [
            'pageTitle' => 'Pengelolaan Tugas',
            'username' => $activeUser,
            'items' => $items,
        ]);
    }

    public function profile(Request $request, ?string $username = null)
    {
        $activeUser = $this->resolveUsername($request, $username);

        $profileData = [
            'username' => $activeUser,
            'role' => 'Mahasiswa',
            'fokus' => 'Melaksanakan Tugas Akhir',
            'kesukaan' => 'Mie Ayam😋',
        ];

        return view('profile', [
            'pageTitle' => 'Profil Pengguna',
            'username' => $activeUser,
            'profile' => $profileData,
        ]);
    }
}
