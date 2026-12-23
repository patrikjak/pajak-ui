<?php

declare(strict_types=1);

return [

    'common' => [
        'dismiss' => 'Dismiss',
        'apply' => 'Apply',
        'clear' => 'Clear',
        'cancel' => 'Cancel',
        'copy' => 'Copy',
    ],

    'form' => [
        'optional' => 'optional',
        'submit' => 'Submit',
        'select' => [
            'placeholder' => 'Select option',
            'search_placeholder' => 'Search…',
        ],
        'password' => [
            'label' => 'Password',
            'confirmation_label' => 'Confirm password',
            'show' => 'Show password',
            'hide' => 'Hide password',
        ],
        'otp' => [
            'label' => 'Verification code',
            'digit' => 'Digit :number of :total',
        ],
        'file' => [
            'placeholder' => 'No file chosen',
        ],
        'dropzone' => [
            'title' => 'Drop files here or click to upload',
            'sub' => 'Supports any file type',
            'aria_label' => 'Upload files',
            'remove' => 'Remove file',
        ],
        'avatar' => [
            'upload' => 'Upload photo',
            'remove' => 'Remove',
        ],
        'image_grid' => [
            'add' => 'Add image',
            'remove' => 'Remove image',
        ],
        'repeater' => [
            'add' => 'Add item',
            'remove' => 'Remove',
            'row_added' => 'Row added',
            'row_removed' => 'Row removed',
        ],
    ],

    'command_palette' => [
        'search' => 'Search…',
        'placeholder' => 'Search pages and actions…',
        'empty' => 'No results found.',
    ],

    'stepper' => [
        'step_of' => 'Step :current of :total',
    ],

    'error_page' => [
        'label' => 'Error :code',
        '404' => [
            'title' => 'Page not found',
            'description' => "The page you're looking for has moved, been deleted, or never existed. Double-check the URL or head back to the dashboard.",
        ],
        '500' => [
            'title' => 'Something went wrong',
            'description' => 'An unexpected error on our side stopped this page from loading. Try refreshing it in a moment.',
        ],
        '403' => [
            'title' => 'Access denied',
            'description' => "You don't have permission to view this page. If you think this is a mistake, contact your account administrator or reach out to support.",
        ],
        '401' => [
            'title' => 'Session expired',
            'description' => 'Your session timed out for security. Sign in again to continue.',
        ],
        '503' => [
            'title' => 'Back very shortly',
            'description' => 'The site is down for maintenance. Please check again in a little while.',
        ],
    ],

    'calendar' => [
        'placeholder' => 'Select date',
        'range_placeholder' => 'Select range',
        'today' => 'Today',
        'prev_month' => 'Previous month',
        'next_month' => 'Next month',
        'time' => 'Time',
        'start_time' => 'Start time',
        'end_time' => 'End time',
        'dialog_label' => 'Date picker',
        'trigger_label' => 'Open date picker',
    ],

    'color_picker' => [
        'choose' => 'Choose colour',
        'panel' => 'Colour picker',
        'area' => 'Saturation and brightness',
        'hue' => 'Hue',
    ],

];
