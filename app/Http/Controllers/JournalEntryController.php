<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = auth()
            ->user()
            ->journalEntries();

        if ($search = request('search')) {
            $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
        }

        switch (request('sort')) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title_asc':
                $query->orderBy('title');
                break;
            case 'title_desc':
                $query->orderByDesc('title');
                break;
            default:
                $query->latest();
                break;
        }

        $entries = $query->paginate(10)->withQueryString();

        return view('entries.index', compact('entries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(JournalEntry $journalEntry)
    {
        return view('entries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'title' => ['required', 'max:255'],
            'content' => ['required'],
            'mood' => ['required'],
        ]);

        auth()->user()->journalEntries()->create($validate);

        return redirect()->route('entries.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(JournalEntry $journalEntry)
    {
        abort_unless(
            $journalEntry->user_id === auth()->id(),
            403
        );

        return view('entries.show', compact('journalEntry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalEntry $journalEntry)
    {
        abort_unless(
            $journalEntry->user_id === auth()->id(),
            403
        );

        return view('entries.edit', compact('journalEntry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JournalEntry $journalEntry)
    {
        $validate = $request->validate([
            'title' => ['required', 'max:255'],
            'content' => ['required'],
            'mood' => ['required'],
        ]);

        auth()->user()->journalEntries()->create($validate);

        abort_unless(
            $journalEntry->user_id === auth()->id(),
            403
        );

        return redirect()->route('entries.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalEntry $journalEntry)
    {
        //
    }
}
