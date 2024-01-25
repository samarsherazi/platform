<?php

namespace Cronjob;

class GoogleSheetAutomation
{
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
        'credentials_path' => '../credentials/silentium.json',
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
        $date = !empty($_GET['date']) ? $_GET['date'] : date('Y-m-d', strtotime("-1 days"));
        // Update feed reports tab
        $data = $this->getFeedReportsCSV($date);
        if ($data && !empty($data['rows'])) {
            $this->insertFeedsReportTabData($data['rows']);
        }
        // Update daily revenue report
        $data = $this->getDailyRevenueCSV($date);
        if ($data && !empty($data['row'])) {
            $this->insertDailyRevenueTabData($data['row']);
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
            require_once __DIR__ . '/vendor/autoload.php';
            // Get client
            $client = new \Google\Client();
            $client->setAuthConfig('../credentials/silentium.json');
            $client->addScope(\Google\Service\Sheets::SPREADSHEETS);
            // Get sheets service
            $service = new \Google\Service\Sheets($client);
            // Clear sheet before to update data
            $service->spreadsheets_values->clear($this->googleSheetData['spreadsheet_id'], "$tabName!A2:D999",
                new \Google\Service\Sheets\ClearValuesRequest());
            // Prepare data to import
            $values = array();
            foreach ($data as $i => $row) {
                if (empty($row[0])) {
                    continue;
                }
                if (!$i) {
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
     * @param $data
     * @return false|\Google\Service\Sheets\AppendValuesResponse
     */
    private function insertDailyRevenueTabData($data)
    {
        if (empty($data) || empty($data[0])) {
            return false;
        }
        $tabName = $this->googleSheetData['sheets']['daily_revenue']['tab_name']; // "'Daily Revenue'";
        try {
            require_once __DIR__ . '/vendor/autoload.php';
            // Get client
            $client = new \Google\Client();
            $client->setAuthConfig('../credentials/silentium.json');
            $client->addScope(\Google\Service\Sheets::SPREADSHEETS);
            // Get sheets service
            $service = new \Google\Service\Sheets($client);
            // Get last row
            $response = $service->spreadsheets_values->get($this->googleSheetData['spreadsheet_id'], "$tabName!A:A");
            $dates = $response->getValues();
            if (!empty($dates)) {
                $k = count($dates) + 1;
            } else {
                // First 2 rows need to set headers
                $k = 3;
            }
            // Check last date
            $update_the_row = false;
            if (!empty($dates) && count($dates) > 2 && !empty($dates[count($dates) - 1][0])) {
                $last_date = $dates[count($dates) - 1][0];
                $last_date_time = \DateTime::createFromFormat('j F', $last_date);
                if (!$last_date_time) {
                    $last_date_time = \DateTime::createFromFormat('m/d/Y', $last_date);
                }
                if ($last_date_time->format('Y-m-d') === $data[0]) {
                    // Update row
                    $update_the_row = true;
                    $k--;
                }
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
                            ],),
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