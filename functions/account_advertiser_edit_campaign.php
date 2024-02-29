<?php
// Logger functionality
require_once 'logger.php';

/**
 * Update campaign
 *
 * @param array $campaign Campaign data
 * @param array $data Requested data
 * @param string $log_name Log file name
 *
 * @return false|int
 */
function yeesshh_update_campaign($campaign, $data, $log_name)
{
    try {
        if (empty($campaign['id'])) {
            throw new Exception("Campaign ID is missing to update.");
        }
        // Update traffic types (for Branded only!)
        if ($campaign['ad_format'] == 116) {
            yeesshh_update_traffic_type($campaign['id'], !empty($data['traffic_types']) ? $data['traffic_types'] : [], $log_name);
        }

        return (int)$campaign['id'];
    } catch (\Exception $e) {
        yeesshh_error_log($e->getMessage(), 1, $log_name);
        return false;
    }
}

/**
 * Update traffic type data
 *
 * @param int $campaign_id Campaign ID
 * @param array $data Traffic type data
 * @param string $log_name Log file name
 *
 * @return bool
 */
function yeesshh_update_traffic_type($campaign_id, $data, $log_name)
{
    try {
        // Get campaign sub categories
        $query = mysql_query("SELECT `sub_category_id` FROM `campaign_sub_categories` WHERE `campaign_id`={$campaign_id};");
        if (!$query) {
            throw new Exception("Failed to get data from the `campaign_sub_categories` table.");
        }
        $sub_categories_ids = [];
        while ($row = mysql_fetch_assoc($query)) {
            $sub_categories_ids[] = $row['sub_category_id'];
        }
        // Check for delete or insert data
        if (!in_array('*', $data)) {
            $data[] = '*';
        }
        $insert_sub_categories_ids = [];
        foreach ($data as $id) {
            if (in_array($id, $sub_categories_ids)) {
                // Update items
            } else {
                // Insert items
                $insert_sub_categories_ids[] = $id;
            }
        }
        // Delete items
        $delete_sub_categories_ids = array_diff($sub_categories_ids, $data);

        // Insert data
        if (!empty($insert_sub_categories_ids)) {
            $query = "INSERT INTO `campaign_sub_categories` (`campaign_id`, `category_id`, `sub_category_id`, `specialization`) VALUES ";
            $values = [];
            foreach ($insert_sub_categories_ids as $id) {
                $row = [
                    'campaign_id' => $campaign_id,
                    'category_id' => 116, // TODO - maybe can be editable
                    'sub_category_id' => $id === '*' ? "'*'" : $id,
                    'specialization' => $id !== '*' ? 100 : 0,
                ];
                $values[] = "(" . implode(', ', $row) . ")";
            }
            $query = $query . implode(', ', $values) . ";";
            if (!mysql_query($query)) {
                yeesshh_error_log("Failed to insert data in the `campaign_sub_categories` table.", 1, $log_name);
                yeesshh_error_log("Query: <" . $query . ">\n" . mysql_error(), 1, $log_name);
            }
        }
        // Delete data
        if (!empty($delete_sub_categories_ids)) {
            $query = "DELETE FROM `campaign_sub_categories` WHERE `campaign_id`={$campaign_id} AND `sub_category_id` IN ('" . implode("', '", $delete_sub_categories_ids) . "');";
            if (!mysql_query($query)) {
                yeesshh_error_log("Failed to delete data from the `campaign_sub_categories` table.", 1, $log_name);
                yeesshh_error_log("Query: <" . $query . ">\n" . mysql_error(), 1, $log_name);
            }
        }
        return true;
    } catch (\Exception $e) {
        yeesshh_error_log($e->getMessage(), 1, $log_name);
        return false;
    }
}