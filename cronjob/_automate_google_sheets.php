<?php

namespace Cronjob;

class GoogleSheetAutomation
{
    /**
     * Passed arguments
     *
     * @var array
     */
    private $args = [];

    /**
     * The host
     *
     * @var string
     */
    private $host = 'https://login.yeesshh.com/admin/';

    /**
     * Username
     *
     * @var string
     */
    private $username = 'dev3_yeesshh';

    /**
     * Password
     *
     * @var string
     */
    private $password = '9n1d7GZw99L8';

    /**
     * User agent
     *
     * @var string
     */
    private $agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0';

    /**
     *
     *
     * @var string
     */
    private $cookieFile = 'tmp/cookies.txt';

    /**
     * Yeesshh token, generates after login
     *
     * @var bool|string
     */
    private $yeesshhToken = false;

    /**
     * Google sheets data
     *
     * @var array
     */
    private $googleSheetData = [
        'credentials_path' => '../credentials/silentium.json', // __DIR__ . '/../credentials/silentium.json',
        'spreadsheet_id' => '1Kqzh9_U9-6y-8jhs-GZgkedvmqb0cHNCaOCPaif_Lxc',
        'sheets' => [
            'feeds_report' => [
                'tab_name' => "' feeds report '",
                'sheet_id' => 1221017819,
            ],
            'daily_revenue' => [
                'tab_name' => "'Daily Revenue'",
                'sheet_id' => 388306493,
            ],
        ],
    ];

    /**
     * Data from feeds report
     *
     * @var string
     */
    private $feeds_report_offer_rem_feed_net = '';

    public function __construct()
    {
        if (php_sapi_name() === 'cli') {
            $this->args = getopt(null, array('date:', 'end_date:', 'tabs:'));
        } else {
            $this->args = array_intersect_key(
                $_GET, array_flip(['date', 'end_date', 'tabs'])
            );
        }
        $date = !empty($this->args['date']) ? $this->args['date'] : date('Y-m-d', strtotime("-1 days"));
        if (!empty($this->args['end_date'])) {
            // Loop on
            $begin = new \DateTime($date);
            $end = new \DateTime($this->args['end_date']);
            $interval = \DateInterval::createFromDateString('1 day');
            $period = new \DatePeriod($begin, $interval, $end);
            foreach ($period as $loop_date) {
                $loop_date_format = $loop_date->format('Y-m-d');
                $this->runImport($loop_date_format);
            }
            $this->runImport($end->format('Y-m-d')); // Include last date also
        } else {
            $this->runImport($date);
        }
    }

    /**
     * Run the imports
     *
     * @param $date
     * @return void
     */
    private function runImport($date)
    {
        if (!empty($this->args['tabs'])) {
            $tabsToUpdate = explode(',', $this->args['tabs']);
        } else {
            $tabsToUpdate = ['feed_reports', 'daily_revenue', 'discrepancy'];
        }
        try {
            // Update feed reports tab
            $feeds_report = $this->getFeedReportsCSV($date);
            if (in_array('feed_reports', $tabsToUpdate) && $feeds_report && !empty($feeds_report['rows'])) {
                $this->insertFeedsReportTabData($feeds_report['rows']);
            }
            // Update daily revenue report
            if (in_array('daily_revenue', $tabsToUpdate) && $feeds_report && !empty($feeds_report['rows'])) {
                $daily_revenue = $this->getDailyRevenueCSV($date);
                if ($daily_revenue && !empty($daily_revenue['row'])) {
                    $this->insertDailyRevenueTabData($date, $feeds_report['rows'], $daily_revenue['row']);
                }
            }
            // Update discrepancy of the month
            if (in_array('discrepancy', $tabsToUpdate) && $feeds_report && !empty($feeds_report['rows'])) {
                if (date('j', strtotime($date)) == 1) {
                    $prev_feeds_report = $this->getFeedReportsCSV(date('Y-m-d',
                        strtotime("-1 days", strtotime($date))));
                }
                $this->insertDiscrepancyTabData($date, $feeds_report['rows'],
                    isset($prev_feeds_report) && !empty($prev_feeds_report['rows']) ? $prev_feeds_report['rows'] : null);
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Get yesterday's feed reports
     *
     * @return bool|string|array
     */
    private function getFeedReportsCSV($date)
    {
        // Get feed reports data
        $response = $this->getCurlResponse($this->host . "svc", array(
            'action' => 'outcsv',
            'channel' => 'FeedReports',
            'dim' => 'remotefeed_provider',
            'd.date' => $date,
            's.pub_revenue' => 'desc',
            'columns' => 'remotefeed_provider_id,remotefeed_provider,pub_pixel_impressions,pub_clicks,pub_net_clicks,feed_filtered,feed_filtered_percent,pub_expected,pub_gross,pub_revenue,feed_requests,feed_win_rate,feed_top_bids_price_avg,feed_errors,feed_errors_percent,feed_clicks,discr_clicks,discr_clicks_percent,feed_gross_ctr,feed_gross,feed_cost',
            'appType' => 'XML',
        ), array(
            CURLOPT_HEADER => 0,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => $this->agent,
            CURLOPT_FOLLOWLOCATION => 1,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_RETURNTRANSFER => true,
        ));
        try {
            if ($response['success'] && !empty($response['data'])) {
                // Get data as CSV
                $rows = array_map('str_getcsv', explode("\n", $response['data']));
                $header = array_shift($rows);
                return compact('header', 'rows');
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        return false;
    }

    /**
     * Insert data into feed report sheet
     *
     * @param $data
     * @return false|\Google\Service\Sheets\UpdateValuesResponse
     */
    private function insertFeedsReportTabData($data)
    {
        $tabName = $this->googleSheetData['sheets']['feeds_report']['tab_name'];
        try {
            $service = $this->getGoogleSheetsService();
            // Clear sheet before to update data
            $service->spreadsheets_values->clear($this->googleSheetData['spreadsheet_id'], "$tabName!A2:D999",
                new \Google\Service\Sheets\ClearValuesRequest());
            // Prepare data to import
            $values = array();
            foreach ($data as $i => $row) {
                if (empty($row[0])) {
                    continue;
                }
                if ($row[1] === 'Offers') {
                    $this->feeds_report_offer_rem_feed_net = $row[20];
                }
                $values[] = array($row[1], $row[8], '=B' . ($i + 2) . '/0.7', $row[20]);
            }
            // Set range
            $rows_count = count($data) + 1;
            $range = "$tabName!A2:D{$rows_count}";
            // Request body
            $body = new \Google\Service\Sheets\ValueRange(compact('range', 'values'));
            // Params
            $params = [
                'valueInputOption' => "USER_ENTERED"
            ];
            // Send request
            $result = $service->spreadsheets_values->update($this->googleSheetData['spreadsheet_id'], $range, $body,
                $params);
            return $result;
        } catch (\Exception $e) {
            echo $e->getMessage();
            return false;
        }
    }

    /**
     * Get daily revenue data
     *
     * @param $date
     * @return array|false
     */
    private function getDailyRevenueCSV($date)
    {
        // Get feed reports data
        $response = $this->getCurlResponse($this->host . "svc", array(
            'action' => 'outcsv',
            'channel' => 'FeedReports',
            'dim' => 'date',
            'f.date' => $date,
            'columns' => 'date,pub_requests,pub_coverage_percent,pub_impressions,pub_top_bids_price_avg,pub_pixel_impressions,pub_win_rate,pub_clicks,pub_net_clicks,feed_filtered,feed_filtered_percent,pub_ctr,pub_expected,pub_gross,pub_revenue,feed_requests,feed_win_rate,feed_top_bids_price_avg,feed_errors,feed_errors_percent,feed_clicks,discr_clicks,discr_clicks_percent,feed_gross_ctr,feed_gross,feed_cost',
            'appType' => 'XML',
        ), array(
            CURLOPT_HEADER => 0,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => $this->agent,
            CURLOPT_FOLLOWLOCATION => 1,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_RETURNTRANSFER => true,
        ));
        try {
            if ($response['success'] && !empty($response['data'])) {
                // Get data as CSV
                $rows = array_map('str_getcsv', explode("\n", $response['data']));
                $header = array_shift($rows);
                $row = $rows[0];
                return compact('header', 'row');
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        return false;
    }

    /**
     * Insert data into daily revenue sheet
     *
     * @param $date
     * @param $data
     * @return false|\Google\Service\Sheets\AppendValuesResponse
     */
    private function insertDailyRevenueTabData($date, $feeds_reports, $data)
    {
        if (empty($data) || empty($data[0])) {
            return false;
        }
        $tabName = $this->googleSheetData['sheets']['daily_revenue']['tab_name'];
        try {
            $service = $this->getGoogleSheetsService();
            // Get last row
            $response = $service->spreadsheets_values->get($this->googleSheetData['spreadsheet_id'], "$tabName!A:A");
            $dates = $response->getValues();
            $update_the_row = false;
            if (!empty($dates)) {
                $k = count($dates) + 1;
                // Find the date if already exists
                $formatOfDate = date('j F', strtotime($date));
                for ($i = count($dates) - 1; $i >= 0; $i--) {
                    if ($dates[$i][0] === $formatOfDate) {
                        $update_the_row = true;
                        $k = $i + 1;
                        break;
                    }
                }
            } else {
                // First 2 - headers
                $k = 3;
            }
            // Set blue color if Saturday
            if (!$update_the_row && date('w', strtotime($data[0])) == 6) {
                $formatChangeRequestBody = new \Google\Service\Sheets\BatchUpdateSpreadsheetRequest([
                    'requests' => [
                        'updateCells' => [
                            'rows' => array_fill(0, 2, [
                                'values' => array_fill(0, 10, [
                                    'userEnteredFormat' => [
                                        'textFormat' => [
                                            'foregroundColor' => [
                                                'red' => 0.29,
                                                'green' => 0.53,
                                                'blue' => 0.91,
                                            ],
                                        ],
                                    ],
                                ]),
                            ]),
                            'range' => [
                                'sheetId' => $this->googleSheetData['sheets']['daily_revenue']['sheet_id'],
                                'startRowIndex' => $k - 1,
                                'endRowIndex' => $k + 1,
                                'startColumnIndex' => 0,
                                'endColumnIndex' => 10,
                            ],
                            'fields' => 'userEnteredFormat.textFormat.foregroundColor',
                        ],
                    ],
                ]);
                $service->spreadsheets->batchUpdate($this->googleSheetData['spreadsheet_id'], $formatChangeRequestBody);
            }
            // Find offers rem feed net
            if (!$this->feeds_report_offer_rem_feed_net && !empty($feeds_reports)) {
                foreach ($feeds_reports as $row) {
                    if (empty($row[0])) {
                        continue;
                    }
                    if ($row[1] === 'Offers') {
                        $this->feeds_report_offer_rem_feed_net = $row[20];
                        break;
                    }
                }
            }
            // Prepare data to import
            $values = [
                [
                    date('m/d/Y', strtotime($data[0])), // DATE
                    $data[13], // EST REV$
                    "=B$k/0.7", // EST $ / 0.7
                    $data[25], // NET REV $
                    $this->feeds_report_offer_rem_feed_net, // DD NET(FT101)
                    "=D$k-E$k", // $ NET
                    "=F$k-D$k", // DISCR $
                    "=G$k/D$k", // DISCR %
                    $k > 3 ? "=F$k-F" . ($k - 1) : '', // DAILY TR
                    $k > 9 ? "=F$k-F" . ($k - 9) : '' // WEEKLY TR
                ]
            ];
            if ($update_the_row) {
                // Update the row
                // Set range
                $range = "$tabName!A$k:J$k";
                // Request body
                $body = new \Google\Service\Sheets\ValueRange(compact('range', 'values'));
                // Params
                $params = [
                    'valueInputOption' => "USER_ENTERED"
                ];
                $result = $service->spreadsheets_values->update($this->googleSheetData['spreadsheet_id'], $range, $body,
                    $params);
            } else {
                // Set range
                $range = "$tabName";
                // Request body
                $body = new \Google\Service\Sheets\ValueRange(compact('range', 'values'));
                // Params
                $params = [
                    'valueInputOption' => "USER_ENTERED"
                ];
                // Append new row
                $result = $service->spreadsheets_values->append($this->googleSheetData['spreadsheet_id'], $range, $body,
                    $params);
            }
            return $result;
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        return false;
    }

    /**
     * Insert data in discrepancy tab
     *
     * @param $date
     * @param $data
     * @param $prev_data
     * @return false|\Google\Service\Sheets\BatchUpdateValuesResponse
     */
    private function insertDiscrepancyTabData($date, $data, $prev_data = null)
    {
        $all_cols = [
            'E',
            'F',
            'G',
            'H',
            'I',
            'J',
            'K',
            'L',
            'M',
            'N',
            'O',
            'P',
            'Q',
            'R',
            'S',
            'T',
            'U',
            'V',
            'W',
            'X',
            'Y',
            'Z',
            'AA',
            'AB',
            'AC',
            'AD',
            'AE',
            'AF',
            'AG',
            'AH',
            'AI',
            'AJ',
            'AK',
            'AL',
            'AM',
            'AN',
            'AO',
            'AP',
            'AQ',
            'AR',
            'AS',
            'AT',
            'AU',
            'AV',
            'AW',
            'AX',
            'AY',
            'AZ',
            'BA',
            'BB',
            'BC',
            'BD',
            'BE',
            'BF',
            'BG',
            'BH',
            'BI',
            'BJ',
            'BK',
            'BL',
            'BM',
            'BN',
            'BO',
            'BP',
            'BQ',
            'BR',
            'BS',
            'BT',
            'BU',
            'BV',
            'BW',
            'BX',
            'BY',
            'BZ',
            'CA',
            'CB',
            'CC',
            'CD',
            'CE',
            'CF',
            'CG',
            'CH',
            'CI',
            'CJ',
            'CK',
            'CL',
            'CM',
            'CN',
            'CO',
            'CP',
            'CQ',
            'CR',
            'CS',
            'CT',
            'CU',
            'CV',
            'CW',
            'CX',
            'CY',
            'CZ',
            'DA',
            'DB',
            'DC',
            'DD',
            'DE',
            'DF',
            'DG',
            'DH',
            'DI',
            'DJ',
            'DK',
            'DL',
            'DM',
            'DN',
            'DO',
            'DP',
            'DQ',
            'DR',
            'DS',
            'DT',
            'DU',
            'DV',
            'DW',
            'DX',
        ];
        try {
            // Get client
            $service = $this->getGoogleSheetsService();
            // Get the tab
            $tabName = "Discrepancy " . strtoupper(date('M y', strtotime($date)));
            $tabId = 0;
            // Find tab
            $tabs = $service->spreadsheets->get($this->googleSheetData['spreadsheet_id'])->getSheets();
            foreach ($tabs as $tab) {
                if ($tab->getProperties()->getTitle() === $tabName) {
                    $tabId = $tab->getProperties()->getSheetId();
                    break;
                }
            }
            // Create a tab if it doesn't exist
            $created = false;
            $duplicated = false;
            if (!$tabId) {
                // Name of the tab to duplicate
                $tabNameToDuplicate = "Discrepancy " . strtoupper(date('M y', strtotime("-1 month", strtotime($date))));
                // Get properties of the tab to duplicate
                $spreadsheet = $service->spreadsheets->get($this->googleSheetData['spreadsheet_id']);
                $sheetProperties = null;
                foreach ($spreadsheet->getSheets() as $sheet) {
                    if ($sheet->properties->title == $tabNameToDuplicate) {
                        $sheetProperties = $sheet->getProperties();
                        break;
                    }
                }
                if ($sheetProperties) {
                    // Create a new tab with the same properties
                    $duplicateRequest = new \Google\Service\Sheets\Request([
                        'duplicateSheet' => [
                            'sourceSheetId' => $sheetProperties->sheetId,
                            'insertSheetIndex' => 0,
                            'newSheetName' => $tabName,
                        ]
                    ]);
                    $batchUpdateRequest = new \Google\Service\Sheets\BatchUpdateSpreadsheetRequest([
                        'requests' => [$duplicateRequest]
                    ]);
                    $response = $service->spreadsheets->batchUpdate($this->googleSheetData['spreadsheet_id'], $batchUpdateRequest);
                    $tabId = $response->getReplies()[0]->getDuplicateSheet()->getProperties()->getSheetId();
                    $duplicated = true;
                    // Clear dates row
                    $service->spreadsheets_values->clear($this->googleSheetData['spreadsheet_id'], "$tabName!A1:DX1",
                        new \Google\Service\Sheets\ClearValuesRequest());
                    // Update first row dates
                    $lastDayOfTheMonth = date('t', strtotime($date));
                    $newDateFormat = date('m/---/Y', strtotime($date));
                    $datesOfTheRow = array();
                    for ($n = 1; $n < $lastDayOfTheMonth; $n++) {
                        $datesOfTheRow[] = str_replace('---', $n, $newDateFormat);
                        $datesOfTheRow[] = '';
                        $datesOfTheRow[] = '';
                        $datesOfTheRow[] = '';
                    }
                    $datesOfTheRow[] = str_replace('---', $lastDayOfTheMonth, $newDateFormat);
                    $datesRowRange = "$tabName!G1:" . $all_cols[count($datesOfTheRow) + 2] . "1";
                    $updateValues = new \Google\Service\Sheets\ValueRange([
                        'range' => $datesRowRange,
                        'majorDimension' => 'ROWS',
                        'values' => [$datesOfTheRow],
                    ]);
                    $service->spreadsheets_values->update($this->googleSheetData['spreadsheet_id'], $datesRowRange, $updateValues, [
                        'valueInputOption' => "USER_ENTERED"
                    ]);
                    // Clear data
                    $service->spreadsheets_values->clear($this->googleSheetData['spreadsheet_id'], "$tabName!A3:EB999",
                        new \Google\Service\Sheets\ClearValuesRequest());
                } else {
                    // Create new sheet
                    $requests = [
                        new \Google\Service\Sheets\Request([
                            'addSheet' => [
                                'properties' => [
                                    'title' => $tabName
                                ]
                            ]
                        ])
                    ];
                    $batchUpdateRequest = new \Google\Service\Sheets\BatchUpdateSpreadsheetRequest([
                        'requests' => $requests
                    ]);
                    $response = $service->spreadsheets->batchUpdate($this->googleSheetData['spreadsheet_id'],
                        $batchUpdateRequest);
                    $replies = $response->getReplies();
                    if (!empty($replies)) {
                        $tabId = $replies[0]->getAddSheet()->getProperties()->getSheetId();
                        $created = true;
                    }
                }
            }
            // Check tab existence
            if ($tabId) {
                // If created new tab then add headers
                // Helpers
                $as_discr_cols = [
                    "G%d",
                    "K%d",
                    "O%d",
                    "S%d",
                    "W%d",
                    "AA%d",
                    "AE%d",
                    "AI%d",
                    "AM%d",
                    "AQ%d",
                    "AU%d",
                    "AY%d",
                    "BC%d",
                    "BG%d",
                    "BK%d",
                    "BO%d",
                    "BS%d",
                    "BW%d",
                    "CA%d",
                    "CE%d",
                    "CI%d",
                    "CM%d",
                    "CQ%d",
                    "CU%d",
                    "CY%d",
                    "DC%d",
                    "DG%d",
                    "DK%d",
                    "DO%d",
                    "DS%d",
                    "DW%d",
                ];
                $per_day_cols = [
                    'F%d',
                    'J%d',
                    'N%d',
                    'R%d',
                    'V%d',
                    'Z%d',
                    'AD%d',
                    'AH%d',
                    'AL%d',
                    'AP%d',
                    'AT%d',
                    'AX%d',
                    'BB%d',
                    'BF%d',
                    'BJ%d',
                    'BN%d',
                    'BR%d',
                    'BV%d',
                    'BZ%d',
                    'CD%d',
                    'CH%d',
                    'CL%d',
                    'CP%d',
                    'CT%d',
                    'CX%d',
                    'DB%d',
                    'DF%d',
                    'DJ%d',
                    'DN%d',
                    'DR%d',
                    'DV%d'
                ];
                $day = (int)date('j', strtotime($date));
                // First col name index of the day
                $k = ($day - 1) * 5 - ($day - 1);
                /**
                 * Update feeds list
                 */
                // Get IDs of the feeds
                $result = $service->spreadsheets_values->get($this->googleSheetData['spreadsheet_id'], "$tabName!A3:A999");
                $IDs = $result->getValues() ?: [];
                if (!empty($IDs)) {
                    $IDs = array_column($IDs, 0);
                }
                // Prepare data to import
                $feedsData = array();
                $dataOfTheDay = array();
                if (empty($IDs)) {
                    // Feeds are empty - just insert data
                    $range1 = "$tabName!A3:D" . (count($data) + 2);
                    $range2 = "$tabName!$all_cols[$k]3:" . $all_cols[$k + 3] . (count($data) + 2);
                    foreach ($data as $i => $row) {
                        if (empty($row[0])) {
                            continue;
                        }
                        if ($row[1] === 'Offers') {
                            $this->feeds_report_offer_rem_feed_net = $row[20];
                        }
                        // Sheet row number
                        $j = $i + 3;
                        // Generate feeds rows data
                        $as_discr_sheet_cols = str_replace('%d', $j,
                            implode(',', array_slice($as_discr_cols, 0, $day)));
                        $per_day_sheet_cols = str_replace('%d', $j, implode(',', array_slice($per_day_cols, 0, $day)));
                        $feedsData[] = array(
                            $row[0],
                            $row[1],
                            '=AVERAGE(' . $as_discr_sheet_cols . ')',
                            '=AVERAGE(' . $per_day_sheet_cols . ')'
                        );
                        // Only for first day
                        if ($day === 1 && !empty($prev_data)) {
                            $l = false;
                            foreach ($prev_data as $m => $prevDataRow) {
                                if (!$prevDataRow) {
                                    continue;
                                }
                                if ($row[1] === $prevDataRow[1]) {
                                    $l = $m;
                                    break;
                                }
                            }
                            if ($l !== false) {
                                $fourthColData = $row[20] - $prev_data[$l][20];
                            }
                        }
                        // Generate rows of the day
                        $dataOfTheDay[] = array(
                            $row[8] / 0.7,
                            $row[20],
                            '=(' . $all_cols[$k + 1] . $j . '-' . $all_cols[$k] . $j . ')/' . $all_cols[$k] . $j,
                            $day > 1 ? '=' . $all_cols[$k + 1] . $j . '-' . $all_cols[($day - 2) * 5 - ($day - 2) + 1] . $j : (isset($fourthColData) ? $fourthColData : ''),
                        );
                    }
                    // Request body
                    $body = array(
                        array(
                            'range' => $range1,
                            'values' => $feedsData,
                        ),
                        array(
                            'range' => $range2,
                            'values' => $dataOfTheDay,
                        ),
                    );
                    // Batch update request
                    $batchUpdateRequest = new \Google\Service\Sheets\BatchUpdateValuesRequest([
                        'valueInputOption' => "USER_ENTERED",
                        'data' => $body
                    ]);
                    // Send request
                    $result = $service->spreadsheets_values->batchUpdate($this->googleSheetData['spreadsheet_id'],
                        $batchUpdateRequest);
                } else {
                    $body = [];
                    $feeds_should_be_added = [];
//                    $feeds_added = [];
                    foreach ($data as $i => $row) {
                        if (empty($row[0])) {
                            continue;
                        }
                        if ($row[1] === 'Offers') {
                            $this->feeds_report_offer_rem_feed_net = $row[20];
                        }
                        // Only for first day
                        if ($day === 1 && !empty($prev_data)) {
                            $l = false;
                            foreach ($prev_data as $m => $prevDataRow) {
                                if (!$prevDataRow) {
                                    continue;
                                }
                                if ($row[1] === $prevDataRow[1]) {
                                    $l = $m;
                                    break;
                                }
                            }
                            if ($l !== false) {
                                $fourthColData = $row[20] - $prev_data[$l][20];
                            }
                        }
                        if (($feed_row_index = array_search($row[0], $IDs)) !== false) {
                            $feed_row_index += 3;
//							$feeds_added[] = [
//								'feed_id' => $row[0],
//								'data_index' => $feed_row_index,
//							];
                            // Row number
                            $j = $feed_row_index;
                            // Generate feeds rows data
                            $as_discr_sheet_cols = str_replace('%d', $j,
                                implode(',', array_slice($as_discr_cols, 0, $day)));
                            $per_day_sheet_cols = str_replace('%d', $j, implode(',', array_slice($per_day_cols, 0, $day)));
                            $body[] = array(
                                'range' => "$tabName!A$feed_row_index:D$feed_row_index",
                                'values' => array(array(
                                    $row[0],
                                    $row[1],
                                    '=AVERAGE(' . $as_discr_sheet_cols . ')',
                                    '=AVERAGE(' . $per_day_sheet_cols . ')'
                                ))
                            );
                            $body[] = array(
                                'range' => "$tabName!$all_cols[$k]$feed_row_index:" . $all_cols[$k + 3] . $feed_row_index,
                                'values' => array(array(
                                    $row[8] / 0.7,
                                    $row[20],
                                    '=(' . $all_cols[$k + 1] . $j . '-' . $all_cols[$k] . $j . ')/' . $all_cols[$k] . $j,
                                    $day > 1 ? '=' . $all_cols[$k + 1] . $j . '-' . $all_cols[($day - 2) * 5 - ($day - 2) + 1] . $j : (isset($fourthColData) ? $fourthColData : ''),
                                ))
                            );
                        } else {
                            $feeds_should_be_added[] = [
                                'feed_id' => $row[0],
                                'new_data_index' => $i,
                            ];
                        }
                    }
                    // Added new feeds
                    if (!empty($feeds_should_be_added)) {
                        $feed_row_index = count($IDs) + 3;
                        foreach ($feeds_should_be_added as $feed_should_be_added) {
                            $row = $data[$feed_should_be_added['new_data_index']];
                            if (empty($row[0])) {
                                continue;
                            }
                            if ($row[1] === 'Offers') {
                                $this->feeds_report_offer_rem_feed_net = $row[20];
                            }
                            // Only for first day
                            if ($day === 1 && !empty($prev_data)) {
                                $l = false;
                                foreach ($prev_data as $m => $prevDataRow) {
                                    if (!$prevDataRow) {
                                        continue;
                                    }
                                    if ($row[1] === $prevDataRow[1]) {
                                        $l = $m;
                                        break;
                                    }
                                }
                                if ($l !== false) {
                                    $fourthColData = $row[20] - $prev_data[$l][20];
                                }
                            }
                            // Row number
                            $j = $feed_row_index;
                            // Generate feeds rows data
                            $as_discr_sheet_cols = str_replace('%d', $j,
                                implode(',', array_slice($as_discr_cols, 0, $day)));
                            $per_day_sheet_cols = str_replace('%d', $j, implode(',', array_slice($per_day_cols, 0, $day)));
                            $body[] = array(
                                'range' => "$tabName!A$feed_row_index:D$feed_row_index",
                                'values' => array(array(
                                    $row[0],
                                    $row[1],
                                    '=AVERAGE(' . $as_discr_sheet_cols . ')',
                                    '=AVERAGE(' . $per_day_sheet_cols . ')'
                                ))
                            );
                            $body[] = array(
                                'range' => "$tabName!$all_cols[$k]$feed_row_index:" . $all_cols[$k + 3] . $feed_row_index,
                                'values' => array(array(
                                    $row[8] / 0.7,
                                    $row[20],
                                    '=(' . $all_cols[$k + 1] . $j . '-' . $all_cols[$k] . $j . ')/' . $all_cols[$k] . $j,
                                    $day > 1 ? '=' . $all_cols[$k + 1] . $j . '-' . $all_cols[($day - 2) * 5 - ($day - 2) + 1] . $j : (isset($fourthColData) ? $fourthColData : ''),
                                ))
                            );
                            $feed_row_index++;
                        }
                    }
                    // Batch update request
                    $batchUpdateRequest = new \Google\Service\Sheets\BatchUpdateValuesRequest([
                        'valueInputOption' => "USER_ENTERED",
                        'data' => $body
                    ]);
                    // Send request
                    $result = $service->spreadsheets_values->batchUpdate($this->googleSheetData['spreadsheet_id'],
                        $batchUpdateRequest);
                }
                return $result;
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        return false;
    }

    /**
     * Get google sheets client service
     *
     * @return \Google\Service\Sheets|false
     * @throws \Google\Exception
     */
    private function getGoogleSheetsService()
    {
        try {
            require_once __DIR__ . '/vendor/autoload.php';
            // Get client
            $client = new \Google\Client();
            $client->setAuthConfig($this->googleSheetData['credentials_path']);
            $client->addScope(\Google\Service\Sheets::SPREADSHEETS);
            // Get sheets service
            $service = new \Google\Service\Sheets($client);
            return $service;
        } catch (\Google\Exception $e) {
            echo $e->getMessage();
            return false;
        }
    }

    /**
     * Login
     *
     * @return void
     */
    private function login()
    {
        $curl = curl_init($this->host . "auth?" . $this->buildQuery(array(
                'login' => $this->username,
                'password' => $this->password
            )));
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Accept: */*", "Connection: Keep-Alive"));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_USERAGENT, $this->agent);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_COOKIEFILE, $this->cookieFile);
        curl_setopt($curl, CURLOPT_COOKIEJAR, $this->cookieFile);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $this->yeesshhToken = curl_exec($curl);
        curl_close($curl);
    }

    /**
     * Build http query params
     *
     * @param array $data Query params
     *
     * @return string
     */
    private function buildQuery($data)
    {
        if (is_array($data) && !empty($data)) {
            return http_build_query($data);
        }
        return '';
    }

    /**
     * @param $url
     * @param $data
     * @param $options
     * @param $authentication_required
     * @return array
     */
    private function getCurlResponse($url, $data = [], $options = [], $authentication_required = true)
    {

        try {
            // Authenticate if required
//            if ($authentication_required && !$this->yeesshhToken) {
            $this->login();
            if (!$this->yeesshhToken) {
                throw new \Exception("Authorization failed!");
            }
            $data['token'] = $this->yeesshhToken;
//            }
            // Prepare data
            if (!empty($data)) {
                $url .= '?' . $this->buildQuery($data);
            }
            // Init and set options
            $curl = curl_init($url);
            if (!empty($options)) {
                foreach ($options as $key => $value) {
                    curl_setopt($curl, $key, $value);
                }
            }
            // Get response
            $response = curl_exec($curl);
            if (!$response) {
                // Error
                $data = array(
                    'success' => false,
                    'error' => array(
                        'message' => curl_error($curl),
                        'code' => curl_errno($curl),
                    ),
                );
            } else {
                // Success
                $data = array(
                    'success' => true,
                    'data' => $response,
                );
            }
        } catch (\Exception $e) {
            // Error
            $data = array(
                'success' => false,
                'error' => array(
                    'message' => $e->getMessage(),
                    'code' => $e->getCode(),
                )
            );
        }
        // Close cURL
        if (isset($curl)) {
            curl_close($curl);
        }
        return $data;
    }

    /**
     * Get google sheet column name by index
     *
     * @param $i
     *
     * @return string
     */
    private function getColumnNameFromIndex($i)
    {
        $numeric = $i % 26;
        $letter = chr(65 + $numeric);
        $j = intval($i / 26);
        if ($j > 0) {
            return $this->getColumnNameFromIndex($j - 1) . $letter;
        } else {
            return $letter;
        }
    }
}

new GoogleSheetAutomation();