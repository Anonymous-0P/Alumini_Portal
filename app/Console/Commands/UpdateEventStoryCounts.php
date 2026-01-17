<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use App\Models\EventStory;

class UpdateEventStoryCounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:update-story-counts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update story counts for all events';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating event story counts...');
        
        // Get all events
        $events = Event::all();
        $updatedCount = 0;
        
        foreach ($events as $event) {
            // Count stories for this event
            $storyCount = EventStory::where('event_id', $event->id)
                ->where('status', 'published')
                ->count();
            
            // Update the event
            if ($event->story_count != $storyCount) {
                $event->update(['story_count' => $storyCount]);
                $updatedCount++;
            }
        }
        
        $this->info("Updated story counts for {$updatedCount} events.");
        
        return 0;
    }
}
