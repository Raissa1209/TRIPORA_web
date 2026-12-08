<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Promotion;
use App\Models\AdminProfile;
use App\Notifications\TriporaNotification;

class PromotionController extends Controller
{
    // ==========================================
    // CEK LOGIN ADMIN
    // ==========================================

    private function checkAdmin()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    // ==========================================
    // NOTIFIKASI KE SEMUA ADMIN
    // ==========================================

    private function notifyAdmins($title, $message, $type)
    {
        $admins = AdminProfile::whereIn('login_username', [
            'raisa',
            'giza',
            'syfa',
            'avi'
        ])->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new TriporaNotification($title, $message, $type)
            );
        }
    }

    // ==========================================
    // MENAMPILKAN PROMOTIONS
    // ==========================================

    public function promotions()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $promotions = Promotion::latest()->get();

        return view('admin.promo', compact('promotions'));
    }

    // ==========================================
    // FORM ADD PROMOTION
    // ==========================================

    public function createPromotion()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        return view('admin.add-promotion');
    }

    // ==========================================
    // SIMPAN PROMOTION BARU
    // ==========================================

    public function storePromotion(Request $request)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'discount' => 'required|integer|min:1|max:100',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active' => 'required|boolean',
        ]);

        $validated['image'] = $request
            ->file('image')
            ->store('promotions', 'public');

        $promotion = Promotion::create($validated);

        $this->notifyAdmins(
            'Promotion Added',
            'A new promotion "' . $promotion->title . '" has been added.',
            'success'
        );

        return redirect()
            ->route('admin.promotions')
            ->with('success', 'Promotion berhasil ditambahkan!');
    }

    // ==========================================
    // FORM EDIT PROMOTION
    // ==========================================

    public function editPromotion($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $promotion = Promotion::findOrFail($id);

        return view('admin.add-promotion', compact('promotion'));
    }

    // ==========================================
    // UPDATE PROMOTION
    // ==========================================

    public function updatePromotion(Request $request, $id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'discount' => 'required|integer|min:1|max:100',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active' => 'required|boolean',
        ]);

        $oldImage = $promotion->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('promotions', 'public');
        }

        $promotion->update($validated);

        if (
            $request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $promotion->image
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        $this->notifyAdmins(
            'Promotion Updated',
            'Promotion "' . $promotion->title . '" has been updated.',
            'info'
        );

        return redirect()
            ->route('admin.promotions')
            ->with('success', 'Promotion berhasil diperbarui!');
    }

    // ==========================================
    // DELETE PROMOTION
    // ==========================================

    public function deletePromotion($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $promotion = Promotion::findOrFail($id);

        // KIRIM NOTIFIKASI SEBELUM DATA DIHAPUS
        $this->notifyAdmins(
            'Promotion Deleted',
            'Promotion "' . $promotion->title . '" has been deleted.',
            'warning'
        );

        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }

        $promotion->delete();

        return redirect()
            ->route('admin.promotions')
            ->with('success', 'Promotion berhasil dihapus!');
    }

    // ==========================================
    // TOGGLE STATUS PROMOTION
    // ==========================================

    public function togglePromotion($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $promotion = Promotion::findOrFail($id);

        $newStatus = !$promotion->is_active;

        $promotion->update([
            'is_active' => $newStatus,
        ]);

        $this->notifyAdmins(
            'Promotion Status Changed',
            'Promotion "' . $promotion->title . '" is now ' .
            ($newStatus ? 'Active.' : 'Inactive.'),
            'info'
        );

        return redirect()
            ->route('admin.promotions')
            ->with('success', 'Status promotion berhasil diperbarui!');
    }
}
