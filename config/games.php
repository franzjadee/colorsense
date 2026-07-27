<?php

return [

    'ishihara-test' => [
        'title' => 'Ishihara Test',
        'type' => 'test',
        'description' => 'Identify numbers as color dot patterns',
        'image' => '/images/game_icons/ishihara.png',
        'view' => 'games.types.ishihara-test',
    ],

    'd15-test' => [
        'title' => 'D15 Color Blindness Test',
        'type' => 'test',
        'description' => 'Arrange colors to complete the gradient.',
        'image' => '/images/game_icons/d15-test.png',
        'view' => 'games.types.d15-test',
    ],

    'color-match' => [
        'title' => 'Color Match',
        'type' => 'game',
        'description' => 'Test your recognition by matching pairs of colors',
        'image' => '/images/game_icons/color-match.png',
        'view' => 'games.types.color-match',
    ],

    'color-sort' => [
        'title' => 'Color Sort',
        'type' => 'game',
        'description' => 'Sort colors by hue and similarity',
        'image' => '/images/game_icons/color-sort.png',
        'view' => 'games.types.color-sort',
    ],

    'color-sequence' => [
        'title' => 'Color Sequence',
        'type' => 'game',
        'description' => 'Remember and recall a sequence of colors',
        'image' => '/images/game_icons/color-sequence.png',
        'view' => 'games.types.color-sequence',
    ],

    'color-mixing-lab' => [
        'title' => 'Color Mixing Lab',
        'type' => 'game',
        'description' => 'Mix together colors',
        'image' => '/images/game_icons/color-mixing-lab.png',
        'view' => 'games.types.color-mixing-lab',
    ],
    'color-flip' => [
        'title' => 'Color Flip',
        'type' => 'game',
        'description' => 'Flip tiles until you can form a pair.',
        'image' => '/images/game_icons/color-flip.png',
        'view' => 'games.types.color-flip',
    ],
    'color-drag' => [
        'title' => 'Color Drag',
        'type' => 'game',
        'description' => 'Drag the slider until you find the same color.',
        'image' => '/images/game_icons/color-drag.png',
        'view' => 'games.types.color-drag',
    ],
    'color-find' => [
        'title' => 'Find the Color',
        'type' => 'game',
        'description' => 'Identify the square that differs from the rest.',
        'image' => '/images/game_icons/color-find.png',
        'view' => 'games.types.color-find',
    ],
];