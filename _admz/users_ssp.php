<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

if($user_details['usertype']!='admin') { header('location: /logout.php'); die(); }
if($user_details['ip']!=$_SERVER['REMOTE_ADDR']) { header('location: /logout.php'); die(); }

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

function get_operatingsystem($i){
$os["1"]='Windows';
$os["2"]='Mac OS';
$os["3"]='Linux';
$os["4"]='Ubuntu';
$os["5"]='iOS';
$os["6"]='Android';
$os["7"]='BlackBerry OS';
$os["8"]='Other Mobile OS';
$os["9"]='Other';
return $os[$i];
}

function get_browsersystem($i){
$browser["1"]='Internet Explorer';
$browser["2"]='Firefox';
$browser["3"]='Safari';
$browser["4"]='Chrome';
$browser["5"]='Opera';
$browser["6"]='Netscape';
$browser["7"]='Maxthon';
$browser["8"]='Konqueror';
$browser["9"]='Other';
$browser["10"]='Webview';
$browser["11"]='Miui';
$browser["12"]='Microsoft Edge';
$browser["13"]='Chrome Mobile';
$browser["14"]='Mobile Safari';
$browser["15"]='Opera Mobile';
$browser["16"]='Android Browser';
$browser["16"]='Firefox Mobile';
return $browser[$i];
}

function get_origin($i){
$origin["1"]='Search engine';
$origin["2"]='Social network';
$origin["3"]='In-site link';
$origin["4"]='Direct visit';
$origin["5"]='External link';
return $origin[$i];
}

function get_category($i){
$category["1"]='Adult';
$category["2"]='Arts';
$category["3"]='Automotive/Auto';
$category["4"]='Blog/Chat/Forum';
$category["5"]='Business/Finance';
$category["7"]='Childrens';
$category["8"]='Classifieds';
$category["6"]='Computers';
$category["9"]='Dating';
$category["10"]='Diet/Fitness';
$category["15"]='Downloads';
$category["11"]='Education';
$category["12"]='Entertainment';
$category["13"]='Family';
$category["14"]='Flowers/Greetings';
$category["41"]='Gambling/Casino';
$category["16"]='Games';
$category["17"]='Health';
$category["18"]='Hobbies/Leisure/Special Interests';
$category["19"]='Home/Gardening';
$category["20"]='Image Sharing/Hosting';
$category["21"]='IT/Webmasters';
$category["22"]='Men';
$category["23"]='Movies';
$category["24"]='Music';
$category["25"]='News';
$category["40"]='Other';
$category["26"]='Pets';
$category["27"]='Real Estate';
$category["28"]='Religion/Spirituality';
$category["29"]='Restaurants/Food';
$category["30"]='Science/Technology';
$category["31"]='Search';
$category["32"]='Shopping';
$category["33"]='Social Networking';
$category["34"]='Sports';
$category["35"]='Streaming/Video';
$category["36"]='Style/Fashion';
$category["37"]='Television';
$category["38"]='Travel';
$category["39"]='Women';
return $category[$i];
}



               $daterange = $_REQUEST['daterange'] ? (int)$_REQUEST['daterange'] : '';
               $user_id = $_REQUEST['user_id'] ? (int)$_REQUEST['user_id'] : '';
               $username = $_REQUEST['username'] ? $_REQUEST['username'] : '';
               $useremail = $_REQUEST['useremail'] ? $_REQUEST['useremail'] : '';
               $status = $_REQUEST['status'] ? $_REQUEST['status'] : '';
               $stat = $_REQUEST['stat'] ? $_REQUEST['stat'] : '';
               $advsrh = $_REQUEST['advsrh'] ? $_REQUEST['advsrh'] : '';

               
               $daterange = explode(" - ",$_REQUEST['daterange']);


               $whereclause = "";
               
               if(isset($daterange[0]) && !empty($daterange[0])){

                 if($daterange[0]==$daterange[1]){ 
                  $daterange[0] = str_replace("/","-",$daterange[0]);
                  $whereclause .= " `d`.`reg_date`='".$daterange[0]."' AND ";  

                 }
                 else { 
                  $daterange[0] = str_replace("/","-",$daterange[0]);
                  $daterange[1] = str_replace("/","-",$daterange[1]);
                  $whereclause .= " `d`.`reg_date` BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' AND ";  
                 
                 }
               
               }


               if(isset($user_id) && !empty($user_id)){

                $whereclause .= " `d`.`id`='".$user_id."' AND ";
               
               }

               if(isset($username) && !empty($username)){
               
                $whereclause .= " `d`.`username` LIKE '%".$username."%' AND ";
               
               }

               if(isset($useremail) && !empty($useremail)){
               
                $whereclause .= " `d`.`email` LIKE '%".$useremail."%' AND ";
               
               }  

               if(isset($status) && !empty($status)){

                $whereclause .= " `d`.`status`='".$status."' AND ";
               
               } 

               if(isset($status) && empty($status)){

                $whereclause .= " `d`.`status`!='Deleted' AND ";
               
               }                                          

                if(isset($whereclause) && !empty($whereclause)){
                      $whereupdatedclause = trim($whereclause," AND");
                      $wherefinalclause = " ".$whereupdatedclause." ";
                      $extraCondition = " ".$wherefinalclause." ";
                }

$stat = $_REQUEST['stat'];





 $table = 'users';

        // Table's primary key
        $primaryKey = 'd.id';

        // Array of database columns which should be read and sent back to DataTables.
        // The `db` parameter represents the column name in the database, while the `dt`
        // parameter represents the DataTables column identifier. In this case simple
        // indexes
        //array( 'db' => 'pending_money','field' => 'pending_money', 'dt' => 4, 'formatter' => function( $d, $row ) { return '$'.$d.' USD';}, ),


        $columns = array(
            array( 'db' => 'd.id', 'field' => 'id', 'dt' => 0, 'formatter' => function( $d, $row ) { return '<input type="checkbox" class="dmn_check" id="dmn_check" name="dmn_check[]" value="'.$d.'" autocomplete="off" style="display:none"> <input type="radio" class="dmn_radio testtest" id="dmn" name="dmn" value="'.$d.'" autocomplete="off">';}, ),
            array( 'db' => '`d`.`id`','field' => 'id', 'dt' => 1 ),
            array( 'db' => 'd.username', 'field' => 'username', 'dt' => 2, 'formatter' => function( $d, $row ) { return '<b class="fafdasdafs">'.$d.'</b>';}, ),
            array( 'db' => 'money','field' => 'money', 'dt' => 3, 'formatter' => function( $d, $row ) { return '$'.$d.' USD';}, ),
            array( 'db' => 'count(t.user_id)','field' => 'count(t.user_id)', 'dt' => 4, 'formatter' => function( $d, $row ) { return '<a target="_blank" href="/_admz/transactions.php?advertiser_filter='.$row[1].'">'.$d.'</a>';}, ),
            
            array( 'db' => 'e.Yeesshh_Country_Name_1','field' => 'Yeesshh_Country_Name_1', 'dt' => 5),
            array( 'db' => 'ip','field' => 'ip', 'dt' => 6),
            array( 'db' => 'reg_date', 'dt' => 7,'field' => 'reg_date', 'formatter' => function( $d, $row ) { return $d;}, ),
            array( 'db' => 'online','field' => 'online', 'dt' => 8, 'formatter' => function( $d, $row ) {  if($d !='0'){ return date("Y-m-d",$d); }else{ return 'Not confirmed'; } }, ),
            array( 'db' => 'd.status','field' => 'status', 'dt' => 9),
            array( 'db' => 'count(t.user_id)','field' => '', 'dt' => 10, 'formatter' => function( $d,$row ) { return '<a target="_blank" href="/_admz/campaigns.php?advertiser='.$row[2].'">Campaigns</a>';}, ),
        );

         $groupBy = 'd.id'; 

        // $joinQuery = " FROM `users` as `d` LEFT JOIN `users_profile` AS `c` ON (`c`.`username`=`d`.`username`) ";
        // $joinQuery = "FROM `users` AS `d` LEFT JOIN `users_profile` AS `c` ON (`c`.`username` = `d`.`username`) ";
          $joinQuery = "FROM `users` AS `d` LEFT JOIN `users_profile` AS `c` ON (`c`.`username` = `d`.`username`) LEFT JOIN transactions AS t ON (t.user_id = d.id) LEFT JOIN `Yeesshh_country_codes` AS `e` ON (c.country = e.Yeesshh_Country_Code)";


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

       require( 'ssp-dev.class.php' );

 //print_r(SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition ));exit;
if(isset($advsrh) && !empty($advsrh)){
      
        $a = SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition, $groupBy );

}else{

      echo json_encode(
          SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition, $groupBy )
      );

}

  // DB table to use
  //       $table = 'users';

  //       // Table's primary key
  //       $primaryKey = 'id';

  //       // Array of database columns which should be read and sent back to DataTables.
  //       // The `db` parameter represents the column name in the database, while the `dt`
  //       // parameter represents the DataTables column identifier. In this case simple
  //       // indexes
  //       $columns = array(
  //           array( 'db' => 'id', 'dt' => 0, 'formatter' => function( $d, $row ) { return '<input type="radio" id="dmn" name="dmn" value="'.$d.'" autocomplete="off">';}, ),
  //           array( 'db' => 'id', 'dt' => 1 ),
  //           array( 'db' => 'username', 'dt' => 2, 'formatter' => function( $d, $row ) { return '<b>'.$d.'</b>';}, ),
  //           array( 'db' => 'money', 'dt' => 3, 'formatter' => function( $d, $row ) { return '$'.$d.' USD';}, ),
  //           array( 'db' => 'pending_money', 'dt' => 4, 'formatter' => function( $d, $row ) { return '$'.$d.' USD';}, ),
  //           array( 'db' => 'ref', 'dt' => 5),
  //           array( 'db' => 'ip', 'dt' => 6),
  //           array( 'db' => 'reg_date', 'dt' => 7, 'formatter' => function( $d, $row ) { return $d;}, ),
  //           array( 'db' => 'online', 'dt' => 8, 'formatter' => function( $d, $row ) { return date("Y-m-d",$d);}, ),
  //           array( 'db' => 'status', 'dt' => 9),
  //       );

  //       // SQL server connection information
  //       $sql_details = array(
  //           'user' => 'pads_popeyeads_web',
  //           'pass' => 'p0p3y3ads',
  //           'db'   => 'popeyeads_web_db',
  //           'host' => '192.168.0.3'
  //       );
        
  //       if($stat=='Active') { 
    // $extraCondition = "`status`!='Banned'";
    // } else {
    // $extraCondition = "`status`='".$stat."'";
    // }


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

      //   require( 'ssp-dev.class.php' );

      // echo json_encode(
      //     SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition )
      // );
    if(isset($a) && !empty($a)){
?>

          <table id="websites" class="table table-bordered table-hover">
          <thead>
            <tr>
                <th></th>
                <th>#ID</th>
                <th>Username</th>
                <th>Current Balance</th>
                <th>Transactions</th>
                <th>Country</th>
                <th>IP</th>
                <th>Join Date</th>
                <th>Last online</th>
                <th>Status</th>
                <th>Actions</th>
                <th></th>
            </tr>
            <tr>
                <td colspan='12' style="padding:0px;">

                <div style="position:relative;width:100%;height:50px;">
                   <div class="bulkbtn">
                    <span class="nm_text">Bulk Delete:</span>
                    <label class="switch">
                      <input type="checkbox" class="switch_btn">
                      <span class="slider"></span>
                    </label>
                  </div>
                  <div id="sndmenu" style="background:#fff;width:100%;padding:10px 0px;">
                    <a id="b1" href="" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default disabled" title="Information"><i class="fa fa-info-circle"></i> Details</a>
                    <a id="b2" href="" data-toggle="modal" data-target=".bs-modal"  class="btn btn-sm btn-default disabled"><i class="fa fa-cogs"></i> Edit</a>
                    <a id="b7" href="javascript:void(0)" onclick="confirmDelete(event);" del_id="" class="btn btn-sm btn-danger disabled"><i class="fa fa-times"></i> Delete</a>
                    <!--<a id="b3" href="" class="btn btn-sm btn-default disabled"><i class="fa fa-times"></i> Move $$$</a>-->
                    <a id="b4" href="" class="btn btn-sm btn-warning pull-right disabled" style="margin-right:8px;"><i class="fa fa-times"></i> Ban</a>
                    <a id="b5" href="" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Activate</a>
                    <a id="b6" href="" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Resend Email</a>
                  </div>
                </div>

                </td>
            </tr>
          </thead>
          <tbody>
            <? 
            foreach ($a['data'] as $row_key => $row_val) { ?>
                


                <tr>
                <td width=1%><?php echo $row_val[0]; ?></td>
                <td width=1%><?php echo $row_val[1]; ?></td>
                <td><b><?php echo $row_val[2]; ?></b></td>
                <td><?php echo $row_val[3]; ?></td>
                <td><a target="_blank" href="/_admz/transactions.php?advertiser_filter=<?php echo $row_val[1];?>"><?php echo $row_val[4]; ?></a></td>
                <td><?php echo $row_val[5]; ?></td>
                <td><?php echo $row_val[6]; ?></td>
                <td><?php echo $row_val[7]; ?></td>
                <td><?php echo $row_val[8] != '1969-12-31' ? $row_val[8] : 'Not confirmed' ; ?></td>
                <td><?php echo $row_val[9]; ?></td>
                <td><?php echo $row_val[9]; ?></td>
                <td><a target="_blank" href="/_admz/campaigns.php?advertiser=<?php echo strip_tags($row_val[2]); ?> ">Campaigns</a></td>
                </tr>
                
            <?php
            }
            ?>
          </tbody>
          </table>

          <script type="text/javascript">

 $(document).ready(function() {


        var clickStauts = $('#clickvalue').val();

          

        var clickvalueusername = $('#clickvalueusername').val();

        console.log(clickStauts);
            
          if(clickStauts > 0){

            $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=id&wvalue="+clickStauts+"");

            
             setTimeout(function(){
                  $('#b2').trigger('click');
              }, 1000);
            
          }
          if(clickvalueusername){

            $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=username&wvalue="+clickvalueusername+"");

                     setTimeout(function(){
                  $('#b2').trigger('click');
              }, 1000);
          }
    });

</script>
    <script>
    $(window).on('scroll', function(){
  
  if($(window).scrollTop() > 190 ) {
    $("#sndmenu").addClass('is-fixed'); 
    $("#sndmenu").width($("#sndmenu").parent().width());
  } else {
    $("#sndmenu").removeClass('is-fixed');
  }
  });
  





   


function confirmDelete(e)
        { e.preventDefault();

          Swal.fire({
              title: 'Are you sure?',
              text: 'You want to delete this advertiser!',
              icon: 'warning',
              showCancelButton: 'true',
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, keep it'
            }).then((result) => {
              if (result.value) {
                Swal.fire(
                  'Deleted!',
                  'Advertiser is deleted.',
                  'success'
                );
              var vle = $('#b7').attr('del_id');
              location.href = "admin_actions.php?action=SOFTDELETE&table=users&field=status&value=Deleted&wfield=id&wvalue="+vle+"";
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                  'Cancelled',
                  'Advertiser is not deleted :)',
                  'error'
                )
              }
            });    
        }

    </script>

  
  <script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>          
<?php die;} ?>