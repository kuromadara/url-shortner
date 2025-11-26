<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = ShortUrl::with(['user.company']);

        if ($user->hasRole('SuperAdmin')) {
            $shortUrls = $query->latest()->get();
        } elseif ($user->hasRole('Admin')) {
            $shortUrls = $query->whereHas('user', function ($q) use ($user) {
                $q->where('company_id', $user->company_id);
            })->latest()->get();
        } else {

            $shortUrls = $query->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('shortener.index', compact('shortUrls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $shortUrl = auth()->user()->shortUrls()->create([
            'original_url' => $request->original_url,
            'short_code' => Str::random(6)
        ]);

        return back()->with('success', 'Short URL created successfully!');
    }

    public function redirect($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();
        $shortUrl->increment('clicks');
        return redirect($shortUrl->original_url);
    }
}
