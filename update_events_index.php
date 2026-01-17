<?php
// Read the original file
$content = file_get_contents('/var/www/html/alumni_portal/resources/views/events/index.blade.php');

// First replacement - Featured event section
$search1 = '@else
                                            @php
                                                $userRsvp = $event->rsvps()->where(\'user_id\', Auth::id())->first();
                                            @endphp';

$replace1 = '@else
                                            @php
                                                // Use the userRsvps array from controller for My Events tab, otherwise query the database
                                                if ($activeTab === \'my_events\' && isset($userRsvps[$event->id])) {
                                                    $rsvpStatus = $userRsvps[$event->id];
                                                    $userRsvp = (object)[\'status\' => $rsvpStatus];
                                                } else {
                                                    $userRsvp = $event->rsvps()->where(\'user_id\', Auth::id())->first();
                                                }
                                            @endphp';

// Second replacement - Regular event section
$search2 = '@else
                                            @php
                                                $userRsvp = $event->rsvps()->where(\'user_id\', Auth::id())->first();
                                            @endphp';

// Apply replacements
$content = str_replace($search1, $replace1, $content);
$content = str_replace($search2, $replace1, $content);

// Write the updated content back to the file
file_put_contents('/var/www/html/alumni_portal/resources/views/events/index.blade.php', $content);

echo "File updated successfully!\n";
?>
