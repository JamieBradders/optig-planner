<?php

// Only the messages that differ from the framework's own.
return [

    // Fortify checks the sign-in form, so its messages can't be in a form request.
    'custom' => [
        'email' => ['required' => 'Enter your email address.'],
        'password' => ['required' => 'Enter your password.'],
    ],

];
