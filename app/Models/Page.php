<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getItems(): array
    {
        return [
            [
                'kode' => 'MDL-01',
                'nama' => 'Arsitektur MVC & Routing Dasar',
                'kategori' => 'Backend Laravel',
                'durasi' => '2 Jam',
                'status' => 'Selesai',
            ],
            [
                'kode' => 'MDL-02',
                'nama' => 'Blade Directives & Komponen UI',
                'kategori' => 'Templating',
                'durasi' => '3 Jam',
                'status' => 'Berjalan',
            ],
            [
                'kode' => 'MDL-03',
                'nama' => 'Request Parameter & Alur Data',
                'kategori' => 'HTTP Flow',
                'durasi' => '2,5 Jam',
                'status' => 'Terjadwal',
            ],
            [
                'kode' => 'MDL-04',
                'nama' => 'Rendering Array Dinamis (@foreach)',
                'kategori' => 'Data View',
                'durasi' => '2 Jam',
                'status' => 'Terjadwal',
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
            'pageTitle' => 'Masuk - Portal Praktikum',
        ]);
    }

    public function handleLogin(Request $request)
    {
        $username = trim((string) $request->input('username', 'Mahasiswa'));
        if ($username === '') {
            $username = 'Mahasiswa';
        }

        $request->session()->put('username', $username);

        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request, ?string $username = null)
    {
        $activeUser = $this->resolveUsername($request, $username);
        $items = $this->getItems();

        $summary = [
            'total_modul' => count($items),
            'selesai' => count(array_filter($items, fn($item) => $item['status'] === 'Selesai')),
            'berjalan' => count(array_filter($items, fn($item) => $item['status'] === 'Berjalan')),
        ];

        return view('dashboard', [
            'pageTitle' => 'Dashboard - Portal Praktikum',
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
            'pageTitle' => 'Pengelolaan Modul - Portal Praktikum',
            'username' => $activeUser,
            'items' => $items,
        ]);
    }

    public function profile(Request $request, ?string $username = null)
    {
        $activeUser = $this->resolveUsername($request, $username);

        $profileData = [
            'username' => $activeUser,
            'role' => 'Peserta Praktikum Pemrograman Web',
            'fokus' => 'Arsitektur MVC & Blade Templating',
            'lingkungan' => 'Laravel Murni (Non-Database)',
        ];

        return view('profile', [
            'pageTitle' => 'Profil Pengguna - Portal Praktikum',
            'username' => $activeUser,
            'profile' => $profileData,
        ]);
    }
}
