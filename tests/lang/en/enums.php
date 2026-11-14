<?php

declare(strict_types=1);

return [
    'string_backed_enum' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
        'archived' => 'Archived',
    ],
    'integer_backed_enum' => [
        1 => 'Low Priority',
        2 => 'Medium Priority',
        3 => 'High Priority',
        4 => 'Critical Priority',
    ],
    'integer_enum_with_zero' => [
        0 => 'None',
        1 => 'One',
        2 => 'Two',
    ],
    'enum_with_custom_collection' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
    ],
    'pure_enum' => [
        'Draft' => 'Draft Document',
    ],
    'special_character_enum' => [
        'has' => [
            'dot' => [
                'nested' => 'Not a label',
            ],
        ],
    ],
];
