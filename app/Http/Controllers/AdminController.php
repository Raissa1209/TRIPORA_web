<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Destination;
use App\Models\AdminProfile;
use App\Notifications\TriporaNotification;

class AdminController extends Controller
{
    // ==========================================
    // LOGIN ADMIN
    // ==========================================

    public function login()
    {
        return view('admin.admin-login');
    }

    // ==========================================
    // PROSES LOGIN ADMIN
    // ==========================================

    public function loginProcess(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admins = [
            ['username' => 'raisa', 'password' => 'Admin004Tripora'],
            ['username' => 'giza', 'password' => 'Admin004Tripora'],
            ['username' => 'syfa', 'password' => 'Admin004Tripora'],
            ['username' => 'avi', 'password' => 'Admin004Tripora'],
        ];

        foreach ($admins as $admin) {
            if (
                $request->username === $admin['username'] &&
                $request->password === $admin['password']
            ) {
                session([
                    'admin_logged_in' => true,
                    'admin_username' => $admin['username'],
                ]);

                AdminProfile::firstOrCreate(
                    ['login_username' => $admin['username']],
                    ['profile_username' => $admin['username']]
                );

                return redirect()->route('admin.dashboard');
            }
        }

        return back()
            ->withInput()
            ->with('error', 'Username atau password admin salah!');
    }

    // ==========================================
    // DASHBOARD
    // ==========================================

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.dashboard');
    }

    // ==========================================
    // ACCOUNT ADMIN
    // ==========================================

    public function account()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $loginUsername = session('admin_username');

        $profile = AdminProfile::firstOrCreate(
            ['login_username' => $loginUsername],
            ['profile_username' => $loginUsername]
        );

        return view('admin.account', compact('profile'));
    }

    // ==========================================
    // UPDATE ACCOUNT ADMIN
    // ==========================================

    public function updateAccount(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $loginUsername = session('admin_username');

        $request->validate([
            'profile_username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[a-zA-Z0-9_]+$/',
            ],
        ], [
            'profile_username.required' => 'Username profil wajib diisi.',
            'profile_username.min' => 'Username minimal 3 karakter.',
            'profile_username.max' => 'Username maksimal 30 karakter.',
            'profile_username.regex' => 'Username hanya boleh berisi huruf, angka, dan underscore.',
        ]);

        $profile = AdminProfile::where(
            'login_username',
            $loginUsername
        )->firstOrFail();

        $usernameExists = AdminProfile::where(
            'profile_username',
            $request->profile_username
        )
            ->where('login_username', '!=', $loginUsername)
            ->exists();

        if ($usernameExists) {
            return back()
                ->withErrors([
                    'profile_username' => 'Username tersebut sudah digunakan admin lain.',
                ])
                ->withInput();
        }

        $profile->update([
            'profile_username' => $request->profile_username,
        ]);

        return redirect()
            ->route('admin.account')
            ->with('success', 'Username profil berhasil diperbarui!');
    }

    // ==========================================
    // MENAMPILKAN DESTINATIONS
    // ==========================================

    public function destinations()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $destinations = Destination::latest()->get();

        return view('admin.destinations', compact('destinations'));
    }

    // ==========================================
    // FORM ADD DESTINATION
    // ==========================================

    public function createDestination()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.add-destination');
    }

    // ==========================================
    // SIMPAN DESTINATION BARU
    // ==========================================

    public function storeDestination(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'destination_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|in:draft,published',
        ]);

        $validated['cover_image'] = $request
            ->file('cover_image')
            ->store('destinations', 'public');

        Destination::create($validated);

        // Kirim notifikasi ke semua admin
        $this->notifyAdmins(
            'New Destination Added',
            $validated['destination_name'] . ' has been added successfully.',
            'success'
        );

        return redirect()
            ->route('admin.destinations')
            ->with('success', 'Destination berhasil ditambahkan!');
    }

    // ==========================================
    // FORM EDIT DESTINATION
    // ==========================================

    public function editDestination($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $destination = Destination::findOrFail($id);

        return view('admin.add-destination', compact('destination'));
    }

    // ==========================================
    // UPDATE DESTINATION
    // ==========================================

    public function updateDestination(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $destination = Destination::findOrFail($id);

        $validated = $request->validate([
            'destination_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|in:draft,published',
        ]);

        $oldImage = $destination->cover_image;

        if ($request->hasFile('cover_image')) {
            $newImage = $request
                ->file('cover_image')
                ->store('destinations', 'public');

            $validated['cover_image'] = $newImage;
        }

        $destination->update($validated);

        if (
            $request->hasFile('cover_image') &&
            $oldImage &&
            $oldImage !== $destination->cover_image
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        // Kirim notifikasi ke semua admin
        $this->notifyAdmins(
            'Destination Updated',
            $destination->destination_name . ' has been updated successfully.',
            'info'
        );

        return redirect()
            ->route('admin.destinations')
            ->with('success', 'Destination berhasil diperbarui!');
    }

    // ==========================================
    // DELETE DESTINATION
    // ==========================================

    public function deleteDestination($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $destination = Destination::findOrFail($id);

        // Simpan nama sebelum data dihapus
        $destinationName = $destination->destination_name;

        if ($destination->cover_image) {
            Storage::disk('public')->delete($destination->cover_image);
        }

        $destination->delete();

        // Kirim notifikasi ke semua admin
        $this->notifyAdmins(
            'Destination Deleted',
            $destinationName . ' has been deleted.',
            'warning'
        );

        return redirect()
            ->route('admin.destinations')
            ->with('success', 'Destination berhasil dihapus!');
    }

    // ==========================================
    // KIRIM NOTIFIKASI KE SEMUA ADMIN
    // ==========================================


private function notifyAdmins($title, $message, $type)
{
    $admins = AdminProfile::whereIn('login_username', [
        'raisa',
        'giza',
        'syfa',
        'avi'
    ])->get();

    foreach ($admins as $profile) {
        $profile->notify(
            new TriporaNotification($title, $message, $type)
        );
    }
}
}
