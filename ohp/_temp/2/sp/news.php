<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

$cmptd = $pdhtml[ $htmlFreePageCode ];


# 速報データ
$webData->getRealTimeNews( 1 , Array("1,2,3,8") );

# cast詳細データ取得
$webData->getGirlDataList();

# 速報のデータのhtml化
$newface_rtNews = Array();
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	foreach ( $webData->rtn_data as $onenews )
	{	
		if ( $_SERVER[ 'HTTPS' ] == "on" )
		{	$onenews[ 'html' ] = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $onenews[ 'html' ] );
			
			#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
			#{	var_dump( $shop_data[ 'pc_url' ] );
			#}
			
		} else
		{	
		}
		
		if ( $onenews[ 'news_genre' ] != "4" )
		{	$rtNews = $onenews;
		} else if ( $onenews[ 'news_genre' ] == "4" )
		{	$newface_rtNews[] = $onenews;
		}
	}
}


$realtime_news_part = "";
if ( isset( $rtNews ) )
{	$girldat_prof_photo_link = "";
	if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ] )   )
	{	# 一人目がいたら
		$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
		
		$tmp_photo = $gbdat[ 'photo_l' ];
		$tmp_photo_s = $gbdat[ 'photo_s' ];
		
		$girldat_prof_photo_link .= "<a href=\"profile.html?girl=".$gbdat[ 'photo_key' ]."\">";
		$girldat_prof_photo_link .= "<img src=\"".$tmp_photo."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
		$girldat_prof_photo_link .= "</a>";
	} else
	{	$tmp_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_3' ]."/img/nophoto_l.jpg";
		$tmp_photo_s = $dual_domain_dir."/com/temp".$shop_data[ 'temp_3' ]."/img/nophoto_s.jpg";
		$girldat_prof_photo_link = "<img src=\"".$tmp_photo."\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
	}
	
	$temp_repl_bfr = Array
	(	"0" => "%%%--newsdat_image--%%%"
	,	"1" => "%%%--newsdat_title--%%%"
	,	"2" => "%%%--newsdat_date_y--%%%"
	,	"3" => "%%%--newsdat_date_m--%%%"
	,	"4" => "%%%--newsdat_date_d--%%%"
	,	"5" => "%%%--newsdat_date_h--%%%"
	,	"6" => "%%%--newsdat_date_i--%%%"
	,	"7" => "%%%--newsdat_content--%%%"
	);
	$temp_repl_aft = Array
	#(	"0" => Str_Replace( "_l.jpg" , "_s.jpg" , $tmp_photo )		# "%%%--newsdat_image--%%%"
	(	"0" => $tmp_photo_s		# "%%%--newsdat_image--%%%"
	,	"1" => $rtNews[ 'news_title' ]		# "%%%--newsdat_title--%%%"
	,	"2" => SubStr( $rtNews[ 'news_uptime' ] , 0 , 4 )		# "%%%--newsdat_date_y--%%%"
	,	"3" => SubStr( $rtNews[ 'news_uptime' ] , 5 , 2 )		# "%%%--newsdat_date_m--%%%"
	,	"4" => SubStr( $rtNews[ 'news_uptime' ] , 8 , 2 )		# "%%%--newsdat_date_d--%%%"
	,	"5" => SubStr( $rtNews[ 'news_uptime' ] , 11 , 2 )		# "%%%--newsdat_date_h--%%%"
	,	"6" => SubStr( $rtNews[ 'news_uptime' ] , 14 , 2 )		# "%%%--newsdat_date_i--%%%"
	,	"7" => $rtNews[ 'html' ]		# "%%%--newsdat_content--%%%"
	);
	$realtime_news_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 0 ] );
	
}


#$mainpart_repl_bfr = Array
#(	 "0" => "%%%--realtime_news_part--%%%"
#);
#$mainpart_repl_aft = Array
#(	 "0" => $realtime_news_part
#);

#$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
$ContentsMainPart = $realtime_news_part;

######################################### 
include( "/drd/_temp/2/sp/_dtf/templete.php" );
?>