<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Message;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $profileData = $profile ? $profile->toArray() : [];

        return view('profile', compact('profileData'));
    }

    public function admin()
    {
        $profile = Profile::first();
        $profileData = $profile ? $profile->toArray() : [];
        $messages = Message::latest()->get(); // Ambil semua pesan terbaru

        return view('admin', compact('profileData', 'messages'));
    }

    public function storeMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create($request->only(['name', 'email', 'subject', 'message']));

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tag' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'services' => 'nullable|array',
            'portfolios' => 'nullable|array',
            'contact' => 'nullable|array',
        ]);

        $profile = Profile::first();
        if (!$profile) {
            $profile = new Profile();
        }

        $data = $request->only(['name', 'title', 'description', 'tag', 'services', 'portfolios', 'contact']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $data['image'] = $imagePath;
        }

        $profile->fill($data);
        $profile->save();

        return back()->with('success', 'Profile berhasil diperbarui!');
    }

    public function deleteMessage($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus!');
    }
}
