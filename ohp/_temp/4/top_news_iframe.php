<?php
# デザインテンプレート
	# テンプレート取得
	$clm = "sys_page,place_num,html_code,page_type";
	
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  sys_page = 'top'";
	$where .= "  AND  place_num = 1";
	$where .= "  AND  page_type = 5";
	$where .= "  AND  device = 1";
	$where .= "  AND  temp_num = ".$shop_data[ 'temp_num' ];
	
	$rtn = $mysql->select( $clm , "PageFreeHtml" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$pdhtml[ $data[ 'sys_page' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
	}

	$clm = "sys_page,place_num,html_code,page_type";
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  sys_page in ('_temp','top')";
	$where .= "  AND  page_type != 5";
	$where .= "  AND  device = 1";
	$where .= "  AND  temp_num = ".$shop_data[ 'temp_num' ];
	
	$rtn = $mysql->select( $clm , "PageFreeHtml" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$pfhtml[ $data[ 'sys_page' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
	}


# 速報データ
$webData->getRealTimeNews( 1 );


# cast詳細データ取得
$webData->getGirlDataList();

# 速報のデータのhtml化
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	$rtNews = $webData->rtn_data[ 0 ];
}




##########
# デザインメイン部分作成


#$cmptd = $pdhtml[ $htmlFreePageCode ];
$cmptd = $pdhtml[ "top" ];


$news_part = "";
if ( isset( $rtNews ) )
{	if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ] )   )
	{	# 一人目がいたら
		$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
		
		$photo_path = $gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_key' ]."_l.jpg";
		$photo_full = $photo_fp_base.$photo_path;
		if ( file_exists( $photo_full ) )
		{	$tmp_photo = $photo_url_base.$photo_path;
		} else
		{	$tmp_photo = "/com/temp2/img/nophoto_l.jpg";
		}
		
		$girldat_prof_photo_link .= "<a href=\"/profile.html?girl=".$gbdat[ 'photo_key' ]."\">";
		$girldat_prof_photo_link .= "<img src=\"".$tmp_photo."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
		$girldat_prof_photo_link .= "</a>";
	} else
	{	$girldat_prof_photo_link = "<img src=\"/com/temp2/img/nophoto_l.jpg\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => "%%%--news_title--%%%"
	,	 "2" => "%%%--news_uptime--%%%"
	,	 "3" => "%%%--news_contents--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $girldat_prof_photo_link		# "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => $rtNews[ 'news_title' ]		# "%%%--news_title--%%%"
	,	 "2" => Str_Replace( "-" , "/" , SubStr( $rtNews[ 'news_uptime' ] , 0 , 16 ) )		# "%%%--news_uptime--%%%"
	,	 "3" => $rtNews[ 'html' ]		# "%%%--news_contents--%%%"
	);
	
	$news_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	
}



$ContentsMainPart = $pfhtml[ $htmlFreePageCode ][ '3' ].Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );

$ContentsBeforeMain = $pfhtml[ $htmlFreePageCode ][ '2' ];

header("Content-Type:text/html;charset=shift_jis");
# design part
######################################### 
	echo $html_base_temp[ 'html_start' ];
#	echo $pfhtml[ '_temp' ][ '1' ];
#	echo Str_Replace( 'name="robots" content="index,follow"' , 'name="robots" content="noindex,nofollow"' , $html_base_temp[ 'head_meta' ] );
?>
	<meta name="robots" content="noindex,nofollow" />
<?php
#	echo $pfhtml[ $htmlFreePageCode ][ '1' ];
#	include( "/drd/_com/google_analytics_pc.inc" );
	echo $html_base_temp[ 'head_common_end' ];

#	echo $news_part;
	echo $rtNews[ 'html' ];

	echo $html_base_temp[ 'html_end' ];
	# 全店舗共通エンド
include_once( "/drd/_com/webend.php" );

######################################### 
#include( "/drd/_temp/2/_dtf/templete.php" );
?>
