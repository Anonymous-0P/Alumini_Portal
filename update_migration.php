<?php
$file = '/var/www/html/alumni_portal/database/migrations/2025_10_04_201539_add_story_count_to_events_table.php';
$content = file_get_contents($file);

// Update the up method
$content = str_replace(
    "Schema::table('events', function (Blueprint \$table) {\n            //\n        });",
    "Schema::table('events', function (Blueprint \$table) {\n            \$table->integer('story_count')->default(0)->after('requires_approval');\n        });",
    $content
);

// Update the down method
$content = str_replace(
    "Schema::table('events', function (Blueprint \$table) {\n            //\n        });",
    "Schema::table('events', function (Blueprint \$table) {\n            \$table->dropColumn('story_count');\n        });",
    $content
);

file_put_contents($file, $content);
echo "Migration file updated successfully.\n";
