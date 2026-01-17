<?php
$file = '/var/www/html/alumni_portal/resources/views/events/index.blade.php';
$content = file_get_contents($file);

// Add story count to the event card info
$search = '<div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-users w-4 mr-2"></i>
                                            <span>{{ $event->rsvps()->where(\'status\', \'going\')->count() }} registered</span>
                                        </div>';

$replace = '<div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-users w-4 mr-2"></i>
                                            <span>{{ $event->rsvps()->where(\'status\', \'going\')->count() }} registered</span>
                                        </div>
                                        @if($event->end_at < now() && $event->story_count > 0)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-book-open w-4 mr-2"></i>
                                            <span>{{ $event->story_count }} {{ Str::plural(\'story\', $event->story_count) }}</span>
                                        </div>
                                        @endif';

$content = str_replace($search, $replace, $content);
file_put_contents($file, $content);
echo "Event card updated successfully.\n";
