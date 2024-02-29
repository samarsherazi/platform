<?php
function yeesshh_error_log($message, $log_level = 3, $log_file = 'custom.log')
{
    switch ($log_level) {
        case 1: // LOG_ERROR:
            $log_level = '[ERROR]';
            break;
        case 2: // LOG_WARNING:
            $log_level = '[WARNING]';
            break;
        case 3: // LOG_INFO:
            $log_level = '[INFO]';
            break;
        case 4: // LOG_DEBUG:
            $log_level = '[DEBUG]';
            break;
        default:
            $log_level = '[UNKNOWN]';
    }

    $log = date('[Y-m-d H:i:s]') . " $log_level: $message" . PHP_EOL;
    file_put_contents('logs/' . $log_file . '.log', $log, FILE_APPEND);
}