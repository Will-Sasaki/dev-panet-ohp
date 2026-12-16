<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

# 速報データ
#$webData->getRealTimeNewsLong( 3 );
$webData->getRealTimeNewsLong( 1 );

# cast詳細データ取得
$webData->getGirlDataList();

$webData->addFullFromIdLi( $webData->girl_list );
$webData->girlFullDataConvert( Array( "TypeIcon" , "DataPhoto" ) );

$webData->getShopOriginalSelect();

$rtn_list = Array();
# 速報のデータのhtml化
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	$rtn_list = $webData->rtn_data;
}

$cmptd = $pdhtml[ $htmlFreePageCode ];


$news_part = "";
$right_pugirl_part = "";
$news_list = "";

foreach ( $rtn_list as $rtNews )
{	
	
	if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ] )   )
	{	# 一人目がいたら
		$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
		if ( isset( $webData->girl_full[ $rtNews[ 'girl1' ] ] ) )
		{	$gcdat = $webData->girl_full[ $rtNews[ 'girl1' ] ];
		}
		
		$tmp_photo = $gbdat[ 'photo_l' ];
		
		if ( isset( $gcdat[ 'photo' ] ) )
		{	$def_photo = "";
			$j = 0;
			while ( $def_photo == "" )
			{	
				if ( isset( $gcdat[ 'photo' ][ $j ] )  &&  file_exists( $photo_fp_base.$gbdat[ 'photo_key' ]."/".$gcdat[ 'photo' ][ $j ].".jpg" ) )
				{	$def_photo = $photo_url_base.$gbdat[ 'photo_key' ]."/".$gcdat[ 'photo' ][ $j ].".jpg";
					$photo_ok = "ok";
				}
				
				if ( $j == 7  &&  $def_photo == "" )
				{	$def_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
				}
				
				$j++;
			}
			
		} else
		{	$def_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
		}
		
		$girldat_prof_photo_link = "<a href=\"".$dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]."\">";
		$girldat_prof_photo_link .= "<img src=\"".$tmp_photo."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
		$girldat_prof_photo_link .= "</a>";
		
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_prof_url--%%%"
		,	 "1" => "%%%--girldat_photo_d--%%%"
		,	 "2" => "%%%--girldat_join_date--%%%"
		,	 "3" => "%%%--girldat_name--%%%"
		,	 "4" => "%%%--girldat_age--%%%"
		,	 "5" => "%%%--girldat_size_tall--%%%"
		,	 "6" => "%%%--girldat_size_bust--%%%"
		,	 "7" => "%%%--girldat_size_cup--%%%"
		,	 "8" => "%%%--girldat_size_waist--%%%"
		,	 "9" => "%%%--girldat_size_hip--%%%"
		,	"10" => "%%%--girldat_catch_copy--%%%"
		,	"11" => "%%%--girldat_comment--%%%"
		,	"12" => "%%%--girldat_message--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $def_photo		# "%%%--girldat_photo_d--%%%"
		,	 "2" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date--%%%"
		,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"11" => $gbdat[ 'comment' ]		# "%%%--girldat_comment--%%%"
		,	"12" => $gbdat[ 'message' ]		# "%%%--girldat_message--%%%"
		);
		
		#$right_pugirl_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		
		$top_photo_f = $gbdat[ 'photo_f' ];
	} else
	{	$girldat_prof_photo_link = "<img src=\"".$dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_l.jpg\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
		
		$top_photo_f = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg";
	}
	
	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$rtNews[ 'html' ] = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $rtNews[ 'html' ] );
		#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
		#{	var_dump( $shop_data[ 'pc_url' ] );
		#}
	} else
	{	
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => "%%%--news_title--%%%"
	,	 "2" => "%%%--news_uptime--%%%"
	,	 "3" => "%%%--news_contents--%%%"
	,	 "4" => "%%%--news_id--%%%"
	,	"31" => "%%%--top_photo_f--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $girldat_prof_photo_link		# "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => $rtNews[ 'news_title' ]		# "%%%--news_title--%%%"
	,	 "2" => Str_Replace( "-" , "/" , SubStr( $rtNews[ 'news_uptime' ] , 0 , 16 ) )		# "%%%--news_uptime--%%%"
	,	 "3" => $rtNews[ 'html' ]		# "%%%--news_contents--%%%"
	,	 "4" => $rtNews[ 'srtn_id' ]		# "%%%--news_id--%%%"
	,	"31" => $top_photo_f		# "%%%--girldat_photo_f--%%%"
	);
	$news_list .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	
	if ( !isset( $latest_news ) )
	{	
		$latest_news = $temp_repl_aft;
	}
	
}

$latest_news_part = "";
if ( isset( $latest_news )  &&  isset( $cmptd[ 2 ] ) )
{	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => "%%%--news_title--%%%"
	,	 "2" => "%%%--news_uptime--%%%"
	,	 "3" => "%%%--news_contents--%%%"
	,	 "4" => "%%%--news_id--%%%"
	,	"31" => "%%%--top_photo_f--%%%"
	);
	$latest_news_part = Str_Replace( $temp_repl_bfr , $latest_news , $cmptd[ 2 ] );
}

$mainpart_repl_bfr = Array
(	 "0" => "%%%--news_list_repeats--%%%"
,	 "1" => "%%%--latest_news_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $news_list		# "%%%--news_part--%%%"
,	 "1" => $latest_news_part		# "%%%--latest_news_part--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>