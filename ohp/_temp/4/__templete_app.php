<?php
/*
__templete_app

各ページ、前半で呼び出す共通処理。


 */

if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

$httpst = "https://";


# 女の子バナー
$add_girls = Array();
$image_all = Array();
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  bri_open = 1";
$ext = " ORDER BY bri_order ASC";
$rtn = $mysql->select( "*" , "BannerRecommendImage" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$image_all[] = $data;
	if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $add_girls ) )
	{	$add_girls[] = $data[ 'girl_id' ];
	}
}
if ( Count( $add_girls ) > 0 )
{	$webData->addGirlListSimple( $add_girls );
}


?>