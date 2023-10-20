<?
function trim_text($input, $width) {
            if(empty($input)) return $input ;
            
            if (strlen($input) <= $width) {
                return $input;
            }
            
            $output = substr($input,0,$width);
            
            //normals words are seldom more than 30 chars
            $pos = 0 ;
            $found = false ;
            
            for($i = $width ; $i >= 0 ; $i--) {
                 if(ctype_space($output[$i])) {
                    $found = true ;
                    break ;
                 }
                 $pos++ ;
            }
            
            if($found && ($pos > 0)) {
                $output = substr($output,0,($width-$pos));
                $output = rtrim($output) ;
            }
            
            $output .= '...' ;
            return $output;
}







$stat = $_REQUEST['stat'];


die ($stat);







if($stat=='Referrers'){



        // DB table to use
        $table = 'views_check';

        // Table's primary key
        $primaryKey = 'id';

        // Array of database columns which should be read and sent back to DataTables.
        // The `db` parameter represents the column name in the database, while the `dt`
        // parameter represents the DataTables column identifier. In this case simple
        // indexes
        $columns = array(
            array( 'db' => 'id', 'dt' => 0 ),
            array( 'db' => 'ip',  'dt' => 1 ),
            array( 'db' => 'country',  'dt' => 2 ),
            array( 'db' => 'publisher',  'dt' => 3, 'formatter' => function( $d, $row ) { return '<a href="websites.php?search='.$d.'" target=_blank><i class="fa fa-info-circle"></i> '.$d.'1</a>';}  ),
            array( 'db' => 'domain',  'dt' => 4, 'formatter' => function( $d, $row ) { return '<a href="websites.php?search='.$d.'" target=_blank><i class="fa fa-info-circle"></i> '.$d.'2</a>';}, ),
            array( 'db' => 'pref',  'dt' => 5, 'formatter' => function( $d, $row ) { return '<a href="'.$d.'" target=_blank>'.trim_text($d,20).'</a>';}, ),
            array( 'db' => 'dref',  'dt' => 6, 'formatter' => function( $d, $row ) { return '<a href="'.$d.'" target=_blank>'.trim_text($d,20).'</a>';}, )
        );

        // SQL server connection information
        $sql_details = array(
            'user' => 'root',
            'pass' => 'TD019xsrv',
            'db'   => 'popundertotal',
            'host' => 'localhost'
        );
        
		$extraCondition = "`id` IN ( SELECT `id` FROM ( SELECT `id` FROM `{$table}` ORDER BY `id` DESC LIMIT 1000 ) foo )";


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

        require( 'ssp.class.php' );

      echo json_encode(
          SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition )
      );
							



}






if($stat=='IPs'){



        // DB table to use
        $table = 'views_today';

        // Table's primary key
        $primaryKey = 'id';

        // Array of database columns which should be read and sent back to DataTables.
        // The `db` parameter represents the column name in the database, while the `dt`
        // parameter represents the DataTables column identifier. In this case simple
        // indexes
        $columns = array(
            array( 'db' => '`c`.`idz`', 'dt' => 0, 'field' => 'idz' ),
            array( 'db' => '`c`.`ip`',  'dt' => 1, 'field' => 'ip' ),
            array( 'db' => '`c`.`times`',  'dt' => 2, 'field' => 'times' ),
            array( 'db' => '`c`.`sid`',  'dt' => 3, 'field' => 'sid' ),
            array( 'db' => '`d`.`domain`',  'dt' => 4, 'field' => 'domain' )
        );

        // SQL server connection information
        $sql_details = array(
            'user' => 'pads_popeyeads_web',
            'pass' => 'p0p3y3ads',
            'db'   => 'popeyeads_web_db',
            'host' => '192.168.0.3'
        );
        
        $joinQuery = "FROM `views_today` as `c` LEFT JOIN `websites` AS `d` ON `c`.`sid`=`d`.`id`";
		$extraCondition = "`c`.`idz` IN ( SELECT `c`.`idz` FROM ( SELECT `c`.`idz` FROM `views_today` ORDER BY `c`.`times` DESC LIMIT 1000 ) foo )";


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

        require( 'ssp.class.php' );

      echo json_encode(
          SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery )
      );
							



}







								
?>