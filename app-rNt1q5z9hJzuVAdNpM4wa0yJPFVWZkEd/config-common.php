<?php
date_default_timezone_set('America/Los_Angeles');
header('X-Frame-Options: DENY');

defined('_CAMPAIGN_STATUS_ACTIVE') or define('_CAMPAIGN_STATUS_ACTIVE', 1);
defined('_CAMPAIGN_STATUS_PAUSED') or define('_CAMPAIGN_STATUS_PAUSED', 2);
defined('_CAMPAIGN_STATUS_PENDING') or define('_CAMPAIGN_STATUS_PENDING', 3);
defined('_CAMPAIGN_STATUS_DENIED') or define('_CAMPAIGN_STATUS_DENIED', 4);
