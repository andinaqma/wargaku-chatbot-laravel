<?php

return [
    'disable' => env('CAPTCHA_DISABLE', false),
    'characters' => ['2', '3', '4', '6', '7', '8', '9', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'm', 'n', 'p', 'q', 'r', 't', 'u', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'M', 'N', 'P', 'Q', 'R', 'T', 'U', 'X', 'Y', 'Z'],
    // 'default' => [
    //     'length' => 9,
    //     'width' => 400,
    //     'height' => 60,
    //     'quality' => 100,
    //     'math' => true,
    //     'expire' => 60,
    //     'encrypt' => false,
    //     'lines' => 0,
    //     // 'bgColor' => true,
    //     'backgrounds' => [],
    //     'fontColors'=> ['#000000'],
    //     'contrast' => -16,
    // ],
    'default' => [
        'length' => 9,
        'math' => true,
        'width' => 400,
        'height' => 60,
        'quality' => 100,
        'expire' => 60,
        'encrypt' => false,
        'lines' => 0,
        'contrast' => 0,
        'bgColor' => '#ffffff',
        'fontColors' => ['#000000'],
    ],
];

