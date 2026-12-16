<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pfhtml[ $htmlFreePageCode ];


$mainpart_repl_bfr = Array();
$mainpart_repl_aft = Array();

######################################### 
$cmptd[ 0 ] = $cmptd[ 1 ];
######################################### 
if ( $htmlFreePageCode == "index" )
{	
	$widget_item_repeats = "";
	
	$clm = "item_html";
	$where = "shop_id = ".$shop_id;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  item_open = 1";
	$ext = " ORDER BY item_order ASC";
	$rtn = $mysql->select( $clm , "ExternalWidgetItem" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$widget_item_repeats .= $data[ 'item_html' ]."\n\n";
	}
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--widget_item_repeats--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => $widget_item_repeats		# "%%%--widget_item_repeats--%%%"
	);
	$cmptd[ 0 ] = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 0 ] );
	
}
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>