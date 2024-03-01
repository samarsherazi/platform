<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/api/SlackApi.php';

SlackApi::send('Test: ' . $_GET['msg'] ?? '');