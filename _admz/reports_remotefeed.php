<?
if (!(isset($_COOKIE['PuTlogged']))) {
    header('location: logout.php');
    die();
}
if ($_COOKIE['PuTlogged'] == '') {
    header('location: logout.php');
    die();
}
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if ($q[id] == '') {
    header('location: logout.php');
    die();
}
if ($q[usertype] != 'admin') {
    header('location: ../logout.php');
    die();
}
if ($p[id] == '') {
    header('location: account_just_registered.php');
    die();
}
if ($_SERVER['REMOTE_ADDR'] != $q[ip] && $q[usertype] != 'admin') {
    header('location: logout.php');
    die();
}
if ($q[status] == 'Banned') {
    header('location: logout.php');
    die();
}

?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin reports - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="librarii/select2.css" rel="stylesheet"/>
    <link href="css/select2.css" rel="stylesheet"/>
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css"/>
    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css"/>
    <!--[if lt IE 9]>
    <script src="librarii/html5shiv.min.js"></script>
    <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <link href="librarii/dataTables.tableTools.min.css" rel="stylesheet">
    <link href="css/newstyle.css" rel="stylesheet"/>
    <style>
        .DTTT_container {
            display: block;
            width: 100% !important;
            text-align: right;
        }

        a.dt-button.buttons-csv.buttons-html5.btn.btn-danger.btnexp {
            background: #4AC4D3;
            color: #fff;
            border: none;
            padding: 0.5em 1em;
        }
    </style>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="skin-red-light layout-top-nav fixed">
<img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
<div class="wrapper">

    <? require_once 'account_menu.php'; ?>

    <!-- Full Width Column -->
    <div class="content-wrapper">
        <div class="container">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Reports
                </h1>
            </section>

            <!-- Main content -->
            <section class="content">

                <div class="row">

                    <?
                    $daterange = (int)$_REQUEST['daterange'];
                    $domain = (int)$_REQUEST['sid'];
                    $group = (int)$_REQUEST['group'];
                    $from = $_REQUEST['from'];
                    $paid = $_REQUEST['paid'];

                    //  Filter Logic
                    // $where =  $_REQUEST['where'];
                    // if (!empty($where)){
                    // if ($where == 'date') {
                    //   $group = '1';
                    // }else if ($where == 'publisher') {
                    //   $group = '8';
                    // }elseif ($where == 'subid') {
                    //    $group = '2';
                    // }elseif ($where == 'advertiser') {
                    //    $group = '9';
                    // }elseif ($where == 'advertiser') {
                    //    $group = '9';
                    // }
                    // elseif ($where == 'campaign') {
                    //    $group = '10';
                    // }elseif ($where == 'country') {
                    //    $group = '3';
                    // }
                    // elseif ($where == 'category') {
                    //    $group = '4';
                    // }
                    // elseif ($where == 'browser') {
                    //    $group = '5';
                    // }elseif ($where == 'os') {
                    //    $group = '6';
                    // }
                    // }

                    ?>

                    <div class="col-md-12">
                        <div class="box box-danger">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-cogs fa-fw"></i> Remote Feeds Report details and
                                    filters</h3>
                            </div>
                            <div class="box-body">

                                <form action="reports.php" method="post" id="myform" class="reporeform">
                                    <div class="col-md-3">
                                        <label>Date range :</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                                            <input name="daterange" id="daterange" type="text" class="form-control"
                                                   readonly style="background-color:#FFF;"
                                                   value="<?= $_REQUEST['daterange']; ?>"></input>
                                        </div>
                                    </div>                                    <div class="col-md-2">
                                        <label>Group results by :</label>
                                        <select name="group" id="group">
                                            <option <? if ($group == '1') {
                                                echo 'selected';
                                            } ?> value="1">Day
                                            </option>
                                            <option <? if ($group == '2') {
                                                echo 'selected';
                                            } ?> value="2">Subid
                                            </option>
                                            <option <? if ($group == '3') {
                                                echo 'selected';
                                            } ?> value="3">Country
                                            </option>
                                            <option <? if ($group == '4') {
                                                echo 'selected';
                                            } ?> value="4">Category
                                            </option>
                                            <option <? if ($group == '5') {
                                                echo 'selected';
                                            } ?> value="5">Browser
                                            </option>
                                            <option <? if ($group == '6') {
                                                echo 'selected';
                                            } ?> value="6">OS
                                            </option>
                                            <!-- <option <? if ($group == '7') {
                                                echo 'selected';
                                            } ?> value="7">Origin</option> -->
                                            <option <? if ($group == '8') {
                                                echo 'selected';
                                            } ?> value="8">Publisher
                                            </option>
                                            <option <? if ($group == '9') {
                                                echo 'selected';
                                            } ?> value="9">Advertiser
                                            </option>
                                            <option <? if ($group == '10') {
                                                echo 'selected';
                                            } ?> value="10">Remote Feed
                                            </option>
                                            <!--  <option <? // if($group=='11'){ echo 'selected'; } ?> value="11">Remote Feed Type</option> -->
                                        </select>

                                    </div>                                    <div class="col-md-3">
                                        <label>Clause</label><br>                                        <?php

                                        $where_array = explode(",", $_REQUEST['where']);
                                        $val_array = explode(",", $_REQUEST['val']);

                                        if (count($where_array) > 1) {
                                            //print_r($where_array);
                                            echo '<input type=hidden name="where" class="form-control" readonly value="' . $_REQUEST['where'] . '" style="border-right:0px;">';
                                            echo '<input type=hidden name="val" class="form-control" readonly value="' . $_REQUEST['val'] . '" style="border-left:0px;">';
                                            foreach ($where_array as $count => $each_value) { ?>
                                                <div class="input-group">
                                                    <input type=text name="where_display" class="form-control" readonly
                                                           value="<?= $each_value; ?>" style="border-right:0px;">
                                                    <span class="input-group-addon"
                                                          style="padding:0px !important;border:0px solid transparent !important;">
                    <input type=text name="operator" class="form-control" readonly value="="
                           style="border:1px solid #ccc !important; padding:12px 7px;width:25px">
                  </span>
                                                    <input type=text name="val_display" class="form-control" readonly
                                                           value="<?= $val_array[$count]; ?>" style="border-left:0px;">
                                                </div>
                                            <?php }
                                        } else { ?>
                                            <div class="input-group">
                                                <input type=text name="where" class="form-control" readonly
                                                       value="<?= $_REQUEST['where']; ?>" style="border-right:0px;">
                                                <span class="input-group-addon"
                                                      style="padding:0px !important;border:0px solid transparent !important;">
                  <input type=text name="val" class="form-control" readonly value="="
                         style="border:1px solid #ccc !important; padding:12px 7px;width:25px">
                </span>
                                                <input type=text name="val" class="form-control" readonly
                                                       value="<?= $_REQUEST['val']; ?>" style="border-left:0px;">
                                            </div>
                                            <?php
                                        }                                        ?>                                        <!--<select class="form-control" name="operator" style="border:0px solid transparent !important;">
              <option value="egal">=</option>
              <option value="nuegal" <? if ($_REQUEST['operator'] == 'nuegal') {
                                            echo 'selected';
                                        } ?>>!=</option>
            </select>-->                                    </div>                                    <div class="col-md-2">
                                        <label>From :</label>
                                        <select name="from" id="from">
                                            <option selected="selected" value="views_total_light_adn">Tabela admin
                                            </option>
                                            <!--<option <? if ($from == 'views') {
                                                echo 'selected';
                                            } ?> value="views">Tabela publisheri</option>
                  <option <? if ($from == 'views_advertiser') {
                                                echo 'selected';
                                            } ?> value="views_advertiser">Tabela advertiseri</option>-->
                                        </select>
                                    </div>                                    <div class="col-md-2">
                                        <label class="mblhide">&nbsp;</label>
                                        <select name="paid" id="paid">
                                            <option <? if ($paid == '0' || $paid == '1' || $paid == '') {
                                                echo 'selected';
                                            } ?> value="0">Valid
                                            </option>
                                            <option <? if ($paid == '2') {
                                                echo 'selected';
                                            } ?> value="2">All
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 marg10 mblmt0" style="margin: 20px 1px;">
                                        <!--
                                                          <label class="lablwidth" style="display: block;">Show Conversions :</label>
                                                          <input type="radio" name="conversion" id="conversion" value="1" style="margin-right:4px;"><span>Yes</span>
                                                          <input type="radio" name="conversion" id="conversion" value="0" checked="" style="margin-left: 10px;margin-right: 4px;"><span>No</span>
                                                          <label>&nbsp; </label>
                                        -->
                                        <button type="submit" name="dosub" class="btn btn-danger" style="margin: 0px;">
                                            Run report
                                        </button>
                                    </div>                                </form>

                                <div class="clearfix" style="margin-bottom:20px;"></div>
                            </div>
                        </div>

                    </div>                    <div class="col-md-12">

                        <div class="box box-danger">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Remote Feeds Report data
                                </h3>
                            </div>
                            <div class="box-body">
                                <div class="table-responsive col-md-12" id=loader>                                </div>
                                <div class="clearfix" style="margin-bottom:20px;"></div>
                            </div>
                        </div>

                    </div>                </div><!-- /.row -->            </section><!-- /.content -->
        </div><!-- /.container -->
    </div><!-- /.content-wrapper -->
    <footer class="main-footer">
        <div class="container">
            Copyright protected &copy; 2010-<?= date("Y"); ?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
    </footer>
</div><!-- ./wrapper -->

<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src='plugins/fastclick/fastclick.min.js'></script>
<script src="dist/js/app.min.js" type="text/javascript"></script>
<script src="librarii/select2.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
<script src="librarii/highcharts.js"></script>
<script src="js/jquery.highchartTable.js"></script>
<script src="librarii/moment.min.js" type="text/javascript"></script>
<script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
<!-- <script src="librarii/dataTables.tableTools.min.js" type="text/javascript"></script> -->
<!-- <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.3.1/js/dataTables.buttons.min.js"></script>  -->
<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> -->
<!-- <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.html5.min.js"></script> -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.4.1/css/buttons.dataTables.min.css">
<script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/buttons/1.4.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.flash.min.js"></script>
<script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.print.min.js"></script>

<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function (m, e, t, r, i, k, a) {
        m[i] = m[i] || function () {
            (m[i].a = m[i].a || []).push(arguments)
        };
        m[i].l = 1 * new Date();
        for (var j = 0; j < document.scripts.length; j++) {
            if (document.scripts[j].src === r) {
                return;
            }
        }
        k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
    })
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(89472561, "init", {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true
    });
</script>
<noscript>
    <div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt=""/></div>
</noscript>
<!-- /Yandex.Metrika counter -->

<script>
    $("select").select2({minimumResultsForSearch: Infinity});
</script>
<script>
    function lscript(url) {
        document.getElementById("imgscript").src = url;
    }

    $('body').on('hidden.bs.modal', '.modal', function () {
        $(this).removeData('bs.modal');
    });

</script>
<script>
    $('#daterange').daterangepicker({
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'Last 90 Days': [moment().subtract(89, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        },
        startDate: moment(),
        endDate: moment(),
        minDate: moment().subtract(179, 'days'),
        maxDate: moment(),
        format: 'YYYY/MM/DD',

    });
</script><script>

    function getCookie(cname) {
        var name = cname + "=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var ca = decodedCookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                return c.substring(name.length, c.length);
            }
        }
        return "";
    }

    //hang on event of form with id=myform
    $("#myform").submit(function (e) {

        e.preventDefault();
        if (getCookie("PuTlogged") == "") {
            location = "/logout.php"
        }        $("#loader").html('<div align=center><img style="margin:50px;" src=images/loading2.gif></div>');

        function stripHTML(dirtyString) {
            var text = document.createElement('div');
            var text = document.createTextNode(dirtyString);
            container.appendChild(text);
            return container.innerHTML; // innerHTML will be a xss safe string
        }

        var buttonCommon = {
            exportOptions: {
                format: {
                    body: function (data, row, column, node) {

                        var doc = new DOMParser().parseFromString(data, "text/html");
                        var data1 = $(doc).find('a').text();
                        var data2 = $(doc).find('a:nth-child(2)').text();
                        if (data2) {
                            data = data2;
                        } else if (data1 && !data2) {
                            data = data1
                        } else {
                            data = data
                        }                        return data.includes(',') ?
                            data.replace(/[,,]/g, '') :
                            data;
                    }
                }
            }
        };
        var actionurl = "reports_remotefeed_load.php";
        $.ajax({
            url: actionurl,
            type: 'post',
            data: $("#myform").serialize(),
            success: function (data) {
                $("#loader").html(data);
                var table = $('#websites').dataTable({
                    "bPaginate": false,
                    "bLengthChange": false,
                    "bFilter": true,
                    "bSort": true,
                    "bInfo": true,
                    "bAutoWidth": false,
                    "aaSorting": [],
                    "dom": 'Bfrtip',
                    "buttons": [
                        $.extend(true, {}, buttonCommon, {
                            extend: 'excelHtml5',
                            text: '<i class="fa fa-file-excel-o"></i> Download CSV',
                            className: "btn btn-danger btnexp"
                        }, 'ku'),
                        $.extend(true, {}, buttonCommon, {
                            extend: 'csvHtml5',
                            text: '<i class="fa fa-file-excel-o"></i> Download CSV',
                            className: "btn btn-danger btnexp"
                        }, 'lu')
                    ]
                });
                // var tableTools = new $.fn.dataTable.TableTools(table, { 'sSwfPath': 'librarii/copy_csv_xls.swf', 'aButtons':['csv',{'sExtends':'xls', 'sFileName':'*.xls', 'sButtonText':'XLS'},'print'] });
                // $(tableTools.fnContainer()).insertBefore('#websites_wrapper');
                // $('#websites').highchartTable();
            },
            error: function () {
                $("#loader").html('<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>');
            }
        });

    });

</script><div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content"></div>
    </div>
</div></body>
</html>