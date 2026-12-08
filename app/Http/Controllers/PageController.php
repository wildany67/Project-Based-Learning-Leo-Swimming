<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Setting;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/** Halaman publik: beranda, form pendaftaran, dan penyimpanan data pendaftar. */
class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'packages'     => SiteContent::packages(),
            'locations'    => SiteContent::locations(),
            'gallery'      => SiteContent::gallery(),
            'testimonials' => SiteContent::testimonials(),
        ]);
    }

    public function daftar(Request $request): View
    {
        return view('daftar', [
            'packageOptions'  => SiteContent::packageOptions(),
            'locations'       => SiteContent::locations(),
            'days'            => config('leo.days'),
            'selectedPackage' => $request->query('paket'),
            'closed'          => ! Setting::bool('accept_registrations', true),
        ]);
    }

    /**
     * Validasi form, simpan ke database (supaya muncul di dashboard admin),
     * lalu arahkan ke WhatsApp Pak Leo dengan pesan yang sudah terisi.
     */
    public function kirim(Request $request): RedirectResponse
    {
        if (! Setting::bool('accept_registrations', true)) {
            return redirect()->route('daftar');
        }

        $packages  = SiteContent::packageOptions();
        $locations = collect(SiteContent::locations())->pluck('pool')->all();
        $days      = config('leo.days');

        $data = $request->validate([
            'parent_name' => ['required', 'string', 'max:100'],
            'phone'       => ['required', 'regex:/^[0-9+\s\-]{8,16}$/'],
            'child_name'  => ['required', 'string', 'max:100'],
            'gender'      => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'age'         => ['required', 'string', 'max:30'],
            'package'     => ['required', Rule::in(array_keys($packages))],
            'location'    => ['required', Rule::in($locations)],
            'schedule'    => ['nullable', 'array'],
            'schedule.*'  => [Rule::in($days)],
            'start_date'  => ['required', 'date', 'after_or_equal:today'],
        ], [
            'required'                  => ':attribute wajib diisi.',
            'phone.regex'               => 'Nomor HP tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
        ], [
            'parent_name' => 'Nama orang tua',
            'phone'       => 'Nomor HP',
            'child_name'  => 'Nama anak',
            'gender'      => 'Jenis kelamin',
            'age'         => 'Usia anak',
            'package'     => 'Paket',
            'location'    => 'Lokasi kolam',
            'schedule'    => 'Jadwal',
            'start_date'  => 'Tanggal mulai',
        ]);

        $schedule = $data['schedule'] ?? [];

        $registration = $this->saveRegistration($data, $packages[$data['package']], $schedule);

        return redirect()->to(URL::temporarySignedRoute(
            'payment.show', now()->addHours(2), ['registration' => $registration->id]
        ));

    }

    /** Simpan data pendaftaran dan kembalikan record untuk proses pembayaran. */
    private function saveRegistration(array $data, string $packageLabel, array $schedule): Registration
    {
        $registration = Registration::create([
            'parent_name'   => $data['parent_name'],
            'phone'         => $data['phone'],
            'child_name'    => $data['child_name'],
            'gender'        => $data['gender'],
            'age'           => $data['age'],
            'package_key'   => $data['package'],
            'package_label' => $packageLabel,
            'location'      => $data['location'],
            'schedule'      => $schedule,
            'start_date'    => $data['start_date'],
            'status'        => Registration::WAITING,
        ]);

        $registration->log('Pendaftaran masuk dari website');

        return $registration;
    }
}
