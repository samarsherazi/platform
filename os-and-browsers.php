<?php
$yeesshhOperatingSystems = array(
    '28' => array(
        'id' => 28,
        'title' => 'Windows',
        'classes' => array('pc__os'),
    ),
    '15' => array(
        'id' => 15,
        'title' => 'Mac OS',
        'classes' => array('pc__os'),
    ),
    '14' => array(
        'id' => 14,
        'title' => 'Linux',
        'classes' => array('pc__os'),
    ),
    '0' => array(
        'id' => 0,
        'title' => 'Other PC OS',
        'classes' => array('pc__os'),
    ),
    '13' => array(
        'id' => 13,
        'title' => 'IOS',
        'classes' => array('mobile__os', 'disabledDiv'),
    ),
    '2' => array(
        'id' => 2,
        'title' => 'Android',
        'classes' => array('mobile__os', 'disabledDiv'),
    ),
    '27' => array(
        'id' => 27,
        'title' => 'WebOS',
        'classes' => array('mobile__os', 'disabledDiv'),
    ),
    '8' => array(
        'id' => 8,
        'title' => 'ChromeOS',
        'classes' => array('mobile__os', 'disabledDiv'),
    ),
);

// Synced with DB
$yeesshhBrowsers = array(
    '1' => array(
        'id' => 1,
        'title' => 'Chrome',
        'classes' => array('pc__os', 'mobile__os'),
    ),
    '2' => array(
        'id' => 2,
        'title' => 'Microsoft Edge',
        'classes' => array('pc__os', 'mobile__os'),
    ),
    '3' => array(
        'id' => 3,
        'title' => 'Firefox',
        'classes' => array('pc__os', 'mobile__os'),
    ),
    '4' => array(
        'id' => 4,
        'title' => 'Safari',
        'classes' => array('pc__os', 'mobile__os'),
    ),
    '5' => array(
        'id' => 5,
        'title' => 'Opera',
        'classes' => array('pc__os', 'mobile__os'),
    ),
    '6' => array(
        'id' => 6,
        'title' => 'Samsung Browser',
        'classes' => array('mobile__os'),
    ),
    '7' => array(
        'id' => 7,
        'title' => 'Huawei Browser',
        'classes' => array('mobile__os'),
    ),
    '8' => array(
        'id' => 8,
        'title' => 'UC Browser',
        'classes' => array('mobile__os'),
    ),
    '9' => array(
        'id' => 9,
        'title' => 'WebView',
        'classes' => array('mobile__os'),
    ),
    '10' => array(
        'id' => 10,
        'title' => 'Other',
        'classes' => array('pc__os', 'mobile__os'),
    ),
);

// Available browsers for each OS
$yeesshhOSBrowsers = array(
    '28' => array(1, 2, 3, 5, 10),
    '15' => array(1, 2, 3, 4, 5, 10),
    '14' => array(1, 2, 3, 5, 10),
    '0' => array(1, 2, 3, 4, 5, 10),
    '13' => array(1, 2, 3, 4, 5, 8, 10),
    '2' => array(1, 2, 3, 5, 6, 7, 8, 9, 10),
    '27' => array(3, 5, 8, 10),
    '8' => array(1, 2, 3, 5, 6, 10),
);
