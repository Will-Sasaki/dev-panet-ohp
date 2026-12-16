<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}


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
$ContentsMainPart = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $pfhtml[ $htmlFreePageCode ][ 1 ] );
if ( isset( $testDomainMode )  &&  $testDomainMode == true )
{	
	
	
	$head_close_replace = "<meta name=\"robots\" content=\"noindex,nofollow\">\n</head>";
	$ContentsMainPart = Str_Replace
	(	Array( "</head>"           , "<meta name=\"robots\" content=\"index,follow\">" )
	,	Array( $head_close_replace , ""                                                )
	,	$ContentsMainPart
	);
	
}

header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
include_once( "/drd/_com/webend.php" );
?>