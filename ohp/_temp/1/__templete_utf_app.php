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
$mysql->query( "set names sjis" );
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


# sidepict
$sidepict_shop = Array( 21,22 );
if ( in_array( $shop_id , $sidepict_shop ) )
{	
	$where = "shop_id = ".$shop_id;
		$where .= "  AND  spc_open = 1";
	$rtn = $mysql->select( "*" , "SidePictContents" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$spc_data = $data;
	}
	
	if ( isset( $spc_data )  &&  $spc_data[ 'spc_list' ] != "" )
	{	
		$where = "shop_id = ".$shop_id;
			$where .= "  AND  spf_id in (".$spc_data[ 'spc_list' ].")";
		$rtn = $mysql->select( "*" , "SidePictFile" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( $data[ 'girl_id' ] != "" )
			{	$spf_data[ $data[ 'spf_id' ] ] = $data;
				if ( !in_array( $data[ 'girl_id' ] , $add_girls ) )
				{	$add_girls[] = $data[ 'girl_id' ];
				}
			}
		}
		
	}
	
}


# 女の子追加
if ( Count( $add_girls ) > 0 )
{	$webData->addGirlListSimple( $add_girls );
}


?>