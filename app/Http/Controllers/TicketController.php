<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;


class TicketController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->is_admin) {
            // ADMIN: lihat semua tiket
            $tickets = Ticket::all();
        } else {
            // USER BIASA: lihat tiket sendiri
            $tickets = Ticket::where('user_id', $user->id)->get();
        }

        return view('tickets.index', compact('tickets'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        // 1. Cek apakah user admin
        if (!auth()->user()->is_admin) {
            abort(403); // Forbidden
        }

        // 2. Validasi status
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Resolved'
        ]);

        // 3. Update status tiket
        $ticket->update([
            'status' => $request->status
        ]);

        // 4. Kembali ke halaman sebelumnya
        return back()->with('success', 'Status berhasil diperbarui');
    }

    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'location'    => 'required',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store(
                'tickets',
                'public'
            );
        }

        Ticket::create([
            'user_id'     => auth()->id(),
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'location'    => $request->location,
            'image_path'  => $imagePath,
            'status'      => 'Pending',
        ]);

        return redirect('/tickets')->with('success', 'Laporan berhasil dibuat');
    }

    public function show(Ticket $ticket)
    {
        // user biasa hanya boleh lihat tiket sendiri
        if (!auth()->user()->is_admin && $ticket->user_id !== auth()->id()) {
            abort(403);
        }

        $ticket->load('comments.user');

        return view('tickets.show', compact('ticket'));
    }



}
