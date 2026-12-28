<?php

return [
    'statuses' => [
        'pending' => ['label' => 'Pending', 'color' => 'yellow', 'order' => 1],
        'in_progress' => ['label' => 'In Progress', 'color' => 'blue', 'order' => 2],
        'review' => ['label' => 'In Review', 'color' => 'purple', 'order' => 3],
        'completed' => ['label' => 'Completed', 'color' => 'green', 'order' => 4],
        'cancelled' => ['label' => 'Cancelled', 'color' => 'red', 'order' => 5],
    ],

    'priorities' => [
        'urgent' => ['label' => 'Urgent', 'color' => 'red', 'weight' => 1],
        'high' => ['label' => 'High', 'color' => 'yellow', 'weight' => 2],
        'medium' => ['label' => 'Medium', 'color' => 'blue', 'weight' => 3],
        'low' => ['label' => 'Low', 'color' => 'gray', 'weight' => 4],
    ],
];
