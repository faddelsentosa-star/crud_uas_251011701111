<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminMessageController extends Controller
{
    /**
     * Tampilkan daftar seluruh pesan kontak masuk.
     */
    public function index(): View
    {
        $messages = ContactMessage::query()
            ->orderBy('is_read')
            ->orderByDesc('created_at')
            ->get();

        $totalMessages = $messages->count();
        $unreadCount = $messages->where('is_read', false)->count();
        $readCount = $messages->where('is_read', true)->count();

        return view('admin.messages.index', compact(
            'messages',
            'totalMessages',
            'unreadCount',
            'readCount'
        ));
    }

    /**
     * Tandai pesan kontak sebagai sudah dibaca.
     */
    public function markAsRead(Request $request, ContactMessage $contactMessage): RedirectResponse|JsonResponse
    {
        $contactMessage->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'unreadCount' => ContactMessage::where('is_read', false)->count(),
            ]);
        }

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Pesan dari "' . $contactMessage->nama_pengirim . '" ditandai sudah dibaca.');
    }

    /**
     * Hapus pesan kontak.
     */
    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $sender = $contactMessage->nama_pengirim;
        $contactMessage->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Pesan dari "' . $sender . '" berhasil dihapus.');
    }
}
