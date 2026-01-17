<?php
$file = '/var/www/html/alumni_portal/resources/views/events/show.blade.php';
$content = file_get_contents($file);

// Add story count to the Stories Card
$search = '                    <h3 class="text-lg font-medium text-gray-900 mb-4">Event Stories</h3>';

$replace = '                    <h3 class="text-lg font-medium text-gray-900 mb-4">Event Stories 
                        @if($event->story_count > 0)
                        <span class="text-sm font-normal text-gray-600">({{ $event->story_count }})</span>
                        @endif
                    </h3>';

$content = str_replace($search, $replace, $content);
file_put_contents($file, $content);
echo "Event show view updated successfully.\n";
