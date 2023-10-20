<?
/*$stat = $_REQUEST['stat'];
$advertiser = $_REQUEST['advertiser'];
$sear = $_REQUEST['sear'];*/


// var_dump($search);exit;


  // DB table to use
        $table = 'remote_feeds';

        // Table's primary key
        $primaryKey = 'id';

        // Array of database columns which should be read and sent back to DataTables.
        // The `db` parameter represents the column name in the database, while the `dt`
        // parameter represents the DataTables column identifier. In this case simple
        // indexes
        $columns = array(
            array( 'db' => 'id', 'dt' => 0 ),
            array( 'db' => 'name', 'dt' => 1),
            array( 'db' => 'type', 'dt' => 2),
            array( 'db' => 'user_last_updated', 'dt' => 3),
            array( 'db' => 'status', 'dt' => 4),
            array( 'db' => 'underpay', 'dt' => 5),
        
         
        );

       // SQL server connection information
        $sql_details = array(
            'user' => 'pads_popeyeads_web',
            'pass' => 'p0p3y3ads',
            'db'   => 'popeyeads_web_db',
            'host' => '192.168.0.3'
        );

        // print(json_encode($stat));exit;

    /*  if($stat=='Active'){
            $extraCondition = " (`status`='Active' OR `status`='Paused')";
        }else if($stat=='daily limit reached'){
            $extraCondition = " `status` = 'Out of funds' AND  `daily_limit_cross`= 1";
        }else if($stat=='advertiser limit reached'){
            $extraCondition = " `status` = 'Out of funds' AND  `advertiser_limit_cross`= 1";
        }  else if($stat=='Out of funds'){
            $extraCondition =" `status`='".$stat."' AND `daily_limit_cross`= 0";
        } else {
            $extraCondition = "`status`='".$stat."'";
        }


        if($advertiser){
            $extraCondition .= " AND `username` = '".$advertiser."' ";
        }

        if($sear){
            // $condition = $daterangeclause ? 'AND' : 'WHERE';
            $extraCondition .= " AND CONCAT_WS('', username, title) LIKE '%".$sear."%'"; 
            
         }*/


           // echo($extraCondition);


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

        require( 'ssp.class.php' );

      echo json_encode(
          SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns,  $joinQuery = NULL, $extraCondition )
      );
                            
                        
?>