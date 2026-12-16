<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

##########
# デザインメイン部分作成

$cmptd = $pfhtml[ $htmlFreePageCode ];


$mainpart_repl_bfr = Array();
$mainpart_repl_aft = Array();

######################################### 
$cmptd[ 0 ] = $cmptd[ 1 ];
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>