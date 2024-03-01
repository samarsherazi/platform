<?php
$allok1 = mail("fabricio@yeesshh.com", "MyDSP - Last import was done over", "Body");
echo json_encode( [$allok1] );
$allok2 = mail("carlesejarque@yeesshh.com", "MyDSP - Last import was done over", "Body");
$lastError = error_get_last();
echo json_encode( [$allok1, $allok2, $lastError] );

