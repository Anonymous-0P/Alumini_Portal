<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventStory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EventStoryController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display stories for a specific event.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function index(Event $event)
    {
        $stories = $event->publishedStories()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('events.stories.index', [
            'event' => $event,
            'stories' => $stories
        ]);
    }
    
    /**
     * Show the form for creating a new story.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function create(Event $event)
    {
        // Check if the event has ended
        if ($event->end_at < now()) {
            return view('events.stories.create', [
                'event' => $event
            ]);
        }
        
        return redirect()->route('events.show', $event->id)
            ->with('error', 'You can only add stories after the event has ended.');
    }
    
    /**
     * Store a newly created story in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Event $event)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required_without:image|string|nullable|max:1000',
            'image' => 'required_without:content|image|mimes:jpeg,png,jpg,gif|max:2048|nullable',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('event-stories', 'public');
        }
        
        $story = EventStory::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
            'image_path' => $imagePath,
            'status' => 'published',
        ]);
        
        // Increment the story count for this event
        $event->increment('story_count');
        
        return redirect()->route('events.stories.index', $event->id)
            ->with('success', 'Your story has been posted successfully!');
    }
    
    /**
     * Display the specified story.
     *
     * @param  \App\Models\Event  $event
     * @param  \App\Models\EventStory  $story
     * @return \Illuminate\Http\Response
     */
    public function show(Event $event, EventStory $story)
    {
        if ($story->event_id !== $event->id) {
            abort(404);
        }
        
        return view('events.stories.show', [
            'event' => $event,
            'story' => $story->load('user')
        ]);
    }
    
    /**
     * Remove the specified story from storage.
     *
     * @param  \App\Models\Event  $event
     * @param  \App\Models\EventStory  $story
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event, EventStory $story)
    {
        if ($story->event_id !== $event->id) {
            abort(404);
        }
        
        // Check if the user is the owner of the story or an admin
        if (Auth::id() === $story->user_id || in_array(Auth::user()->role, ['super_admin', 'department_admin'])) {
            // Delete the image if it exists
            if ($story->image_path) {
                Storage::disk('public')->delete($story->image_path);
            }
            
            $story->delete();
            
            // Decrement the story count for this event (ensure it doesn't go below 0)
            if ($event->story_count > 0) {
                $event->decrement('story_count');
            }
            
            return redirect()->route('events.stories.index', $event->id)
                ->with('success', 'Story deleted successfully!');
        }
        
        return redirect()->route('events.stories.index', $event->id)
            ->with('error', 'You do not have permission to delete this story.');
    }
    
    /**
     * Like a story
     *
     * @param  \App\Models\Event  $event
     * @param  \App\Models\EventStory  $story
     * @return \Illuminate\Http\Response
     */
    public function like(Event $event, EventStory $story)
    {
        if ($story->event_id !== $event->id) {
            abort(404);
        }
        
        $story->increment('likes');
        
        return response()->json([
            'success' => true,
            'likes' => $story->likes
        ]);
    }
}
