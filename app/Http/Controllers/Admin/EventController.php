<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();

        return view("content.admin.event.index", [
            "events" => $events,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("content.admin.event.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:5k,10k,Marathon',
            'price' => 'required|integer',
            'quota' => 'required|integer',
            'status' => 'required|in:open,closed',
            'date' => 'required',
            'reg_open_at' => 'required',
            'reg_close_at' => 'required',
            'images' => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($data['title'], '-');
        $data['slug'] = $slug;


        $file = $request->file('images');
        if ($file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('events', $fileName, 'public');
            $data['images'] = $fileName;
        }

        Event::create($data);
        return redirect()->route('admin.event.index')->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::findOrFail($id);

        return view('content.admin.event.show', [
            'event' => $event,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = Event::find($id);
        return view("content.admin.event.edit", [
            "event" => $event,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:5k,10k,Marathon',
            'price' => 'required|integer',
            'quota' => 'required|integer',
            'status' => 'required|in:open,closed',
            'images' => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($data['title'], '-');
        $data['slug'] = $slug;
        $event = Event::findOrFail($id);
        $file = $request->file('images');
        if ($file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('events', $fileName, 'public');
            $data['images'] = $fileName;
        }

        $event->update($data);
        return redirect()->route('admin.event.index')->with('success', 'Event updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        return redirect()->route('admin.event.index')->with('success', 'Event deleted successfully.');
    }
}
