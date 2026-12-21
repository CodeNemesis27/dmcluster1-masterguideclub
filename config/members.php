<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Member files disk
    |--------------------------------------------------------------------------
    |
    | The disk that stores member official photos and personal data sheets (PDF).
    | On Laravel Cloud this is the "disk name" you give the Object Storage bucket
    | ("r2"). For local development set MEMBER_FILES_DISK=local in your .env.
    |
    */

    'disk' => env('MEMBER_FILES_DISK', 'r2'),

];
