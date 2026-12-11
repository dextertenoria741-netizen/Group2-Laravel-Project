<?php

/*
 | Services shown in the "Select Service" step of the booking flow.
 | Edit the labels, durations (minutes) and prices here — no database changes needed.
 | The "value" is what gets saved in bookings.service.
 */
return [
    'services' => [
        ['value' => 'Checkup',     'label' => 'General Checkup', 'mins' => 30, 'price' => 500],
        ['value' => 'Vaccination', 'label' => 'Vaccination',     'mins' => 20, 'price' => 400],
        ['value' => 'Grooming',    'label' => 'Grooming',        'mins' => 60, 'price' => 700],
        ['value' => 'Surgery',     'label' => 'Surgery',         'mins' => 60, 'price' => null], // null = "By consultation"
    ],
    'pet_types' => ['Dog', 'Cat', 'Bird', 'Other'],
];
