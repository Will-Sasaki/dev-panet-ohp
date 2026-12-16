<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

	function get_holidays_this_month( $sty,$stm,$std , $edy,$edm,$edd )
	{	global $mysql;
		
		$holidays = Array();
		
		$where = "";
		$where .= "hdate >= '".$sty."-".$stm."-".$std."'";
		$where .= "  AND  ";
		$where .= "hdate <= '".$edy."-".$edm."-".$edd."'";
		
		$rtn = $mysql->select( "*" , "HolidayData" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$holidays[ $data[ 'hdate' ] ] = $data[ 'hname' ];
			
		}
		
			return $holidays;
	}



# ñ{ì˙îªíËÅ`ÇPèTä‘ï™ÇÃì˙ïtget
if ( isset( $scheduleDateCnt ) )
{	$sdc_v = $scheduleDateCnt + 1;
	$sdc_k = $scheduleDateCnt;
} else
{	$sdc_v = 7;
	$sdc_k = 6;
}
#$this_week = $webData->getScheDateArray();
$this_week = $webData->getScheDateArray( $sdc_v );

# èjì˙îªíË
$holidays = get_holidays_this_month
(	SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 ) , SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 ) , SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 )
,	SubStr( $this_week[ $sdc_k ][ 0 ] , 0 , 4 ) , SubStr( $this_week[ $sdc_k ][ 0 ] , 5 , 2 ) , SubStr( $this_week[ $sdc_k ][ 0 ] , 8 , 2 )
);

if ( isset( $_REQUEST[ 'girl' ] )  &&  Str_Replace( "'" , "" , $_REQUEST[ 'girl' ] ) != "" )
{	
	# ï\é¶ópÉfÅ[É^Ç…ÉRÉìÉoÅ[ÉgÇ∑ÇÈcast
	$webData->addFullFromPhotokey( Array( Str_Replace( "'" , "" , $_REQUEST[ 'girl' ] ) ) );
} else
{	header( "Location: cast.html" );
		exit;
}


# èoãŒ(ëSàı)
$webData->getScheGirlList();
# êVêlëSàı
$webData->getNewfaceList( $shop_data[ 'newface' ] );


# castè⁄ç◊ÉfÅ[É^éÊìæ
$webData->getGirlDataList();

$prof_ok = "";
foreach ( $webData->girl_data as $oneid => $onedat )
{	if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] == $shop_id )
	{	$prof_ok = 1;
			break 1;
	} else if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] != $shop_id )
	{		break 1;
	}
}


if ( $prof_ok == "" )
{	header( "Location: cast.html" );
		exit;
}

$girl_id = ryo36n::decode( $_REQUEST[ 'girl' ] );

# ÉAÉNÉZÉXèWåv
include( "/drd/_temp/_logic/prof_ac.php" );

# éüÇÃéqÅ@ëOÇÃéq
$allstar = $webData->getAllGirlOrder();
$prev_girl = "";
$next_girl = "";
$next_chk = "";
foreach ( $allstar as $oneid )
{	
	if ( $oneid == $girl_id )
	{	$next_chk = "yes";
	} else if ( $next_chk == "" )
	{	$prev_girl = $oneid;
	} else if ( $next_chk != "" )
	{	$next_girl = $oneid;
		unset( $next_chk );
			break 1;
	}
}

if ( $prev_girl != ""  &&  !in_array( $prev_girl , $webData->girl_list ) )
{	$webData->getGirlDataList( "choice" , Array( $prev_girl ) );
	
}
if ( $next_girl != ""  &&  !in_array( $next_girl , $webData->girl_list ) )
{	$webData->getGirlDataList( "choice" , Array( $next_girl ) );
	
}

# ï\é¶ópÉRÉìÉoÅ[Égèàóù
$webData->girlFullDataConvert();

# àÍêlópÉfÅ[É^Ç»ÇÃÇ≈ÅB
if ( Count( $webData->girl_fli ) == 1 )
{	$girl_id = $webData->girl_fli[ 0 ];
	
	# Ç±ÇÃêlÇÃèoãŒèÓïÒ
	
	$fixed_sche = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id."  AND  girl_id = ".$girl_id;
	$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$fixed_sche[ $data[ 'weekday' ] ] = $data;
	}
	
	$regist_sche = Array();
	$off_sche = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id."  AND  girl_id = ".$girl_id;
	$where .= "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
	$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $sdc_k ][ 0 ] );
	$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'off_flag' ] == "1" )
		{	$off_sche[ $data[ 'sche_date' ] ] = $data;
		} else
		{	$regist_sche[ $data[ 'sche_date' ] ] = $data;
		}
	}
	
	foreach ( $this_week as $wdkey => $odat )
	{	$sche_yes = "";
		$scdat = Array();
		if ( isset( $off_sche[ $odat[ 0 ] ] ) )
		{	# ÉXÉãÅ[
		} else if ( isset( $regist_sche[ $odat[ 0 ] ] ) )
		{	$sche_yes = "1";
			$scdat = $regist_sche[ $odat[ 0 ] ];
		} else if ( isset( $fixed_sche[ $odat[ 1 ] ] ) )
		{	$sche_yes = "1";
			$scdat = $fixed_sche[ $odat[ 1 ] ];
		}
		
		if ( $sche_yes == "1" )
		{	
			if ( $scdat[ 'ed_h' ] == 0 )
			{	$scdat[ 'ed_h' ] = 24;
			} else if ( $scdat[ 'ed_h' ] == 88 )
			{	$scdat[ 'ed_h' ] = 24;
			}
			
			$weekSche[ $odat[ 0 ] ] = $scdat;
		}
		
		
	}
	
	
	#$weekSche = $webData->getWeekScheduleOne( $girl_id , $this_week );
	
}


# ÉvÉåÉCèÓïÒ
$webData->getGirlPlayInfo( Array( $girl_id ) );

# ÉNÉ`ÉRÉ~
$webData->getGirlImpression( $girl_id , 0 , 0  );

## ìÆâÊ
#$webData->girlMovieCodeMake( Array( $girl_id ) , Array( 'size' => 3 ) );
# ìÆâÊÉäÉìÉN
$webData->girlMovieLinkMake( Array( $girl_id ) );


# Ç±ÇÃêlÇ‡Ç«Ç§ÅHÅ@
$near_list = Array();
/*
$near_list = $webData->searchNearGirlFromGirlID( $girl_id , $mode = "add" );
if ( Count( $near_list ) > 0 )
{	
	$webData->getGirlDataList( "choice" , $near_list );
	$webData->addFullFromIdLi( $near_list );
}
*/
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromIdLi( $webData->sche_on );

#$webData->girlFullDataConvert( Array( "TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIcon" ) );


# ìXï‹ÇÃÉvÉåÉCèÓïÒ
#SELECT * from ShopPlayInfo WHERE shop_id = 19
$shopPlayInfo = $webData->shopPlayInfoGet();
if ( !isset( $shopPlayInfo[ 0 ] ) )
{	$shopPlayInfo[ 0 ] = Array();
}
if ( !isset( $shopPlayInfo[ 1 ] ) )
{	$shopPlayInfo[ 1 ] = Array();
}

$gbdat = $webData->girl_data[ $girl_id ];
if ( isset( $webData->girl_full[ $girl_id ] ) )
{	$gcdat = $webData->girl_full[ $girl_id ];
}
if ( $gbdat[ 'blog_link' ] == "1"  &&  $gbdat[ 'blog_mb' ] != "" )
{	if ( $gbdat[ 'blog_pc' ] != "" )
	{	$sidebarBlogSpaceLink = $gbdat[ 'blog_pc' ];
	} else
	{	$sidebarBlogSpaceLink = $gbdat[ 'blog_mb' ];
	}
	$sidebarBlogSpaceIframe = Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] );
}

$pbase = $photo_fp_base;
$photo_ok = "";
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


# ÉRÉXÉ`ÉÖÅ[ÉÄé ÉÅ
$cgp_list = Array();
$cos_id_list = Array();
$where = "EFFECTIVE_FLAG = 1  AND  girl_id = ".$gbdat[ 'girl_id' ];
$where .= "  AND  cgp_open = 1";
$rtn = $mysql->select( "*" , "CostumeGirlPhoto" , $where , " ORDER BY cgp_regist_time DESC" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$cgp_list[] = $data;
	
	if ( !in_array( $data[ 'cos_id' ] , $cos_id_list ) )
	{	$cos_id_list[] = $data[ 'cos_id' ];
		
	}
	
}

# ÉRÉXÉ`ÉÖÅ[ÉÄíÖÇπë÷Ç¶
$dressup_exists = "";

$where = "girl_id = ".$gbdat[ 'girl_id' ];
$where .= "  AND  EFFECTIVE_FLAG = 1";

$ext = " ORDER BY du_num ASC";

$dudata = Array();
$rtn = $mysql->select( "*" , "CostumeDressUp" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$dudata[] = $data;
	$cos_id_list[] = $data[ 'cos_id' ];
}


# ÉRÉXÉ`ÉÖÅ[ÉÄÉfÅ[É^ÇÃî≤Ç´èoÇµ
if ( Count( $cos_id_list ) > 0 )
{	$cos_detail = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;
	$where .= "  AND  cos_open = 1";
	$where .= "  AND  cos_id in (".implode( "," , $cos_id_list ).")";
	
	$rtn = $mysql->select( "*" , "CostumeData" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$cos_detail[ $data[ 'cos_id' ] ] = $data;
		
	}
}


# íÖÇπë÷Ç¶óLñ≥ämîF
if ( Count( $dudata ) > 0 )
{	foreach ( $dudata as $onedat )
	{	if ( isset( $cos_detail[ $onedat[ 'cos_id' ] ] ) )
		{	$dressup_exists = 1;
		}
	}
}


$webData->getShopOriginalSelect();


# gravure
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  `of` = 1";
	$where .= "  AND  girl_id = ".$gbdat[ 'girl_id' ];
$rtn = $mysql->select( "*" , "GirlDataGravure" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$gra_dat = $data;
}



# ÉOÉãÅ[ÉvìXï‹
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}



$courseData = Array();
$courseName = Array();
$courseDealing = Array();
$rtn = $mysql->select( "*" , "ShopCourseInfo" , "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1" , " ORDER BY order_number ASC" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$courseName[ $data[ 'course_id' ] ] = $data[ 'course_name' ];
	$courseData[ $data[ 'course_id' ] ] = $data;
}
if ( Count( $courseData ) > 1 )
{	
	$where = "girl_id = ".$gbdat[ 'girl_id' ];
	$where .= "  AND  EFFECTIVE_FLAG = 1";
	#$where .= "";
	
	$rtn = $mysql->select( "*" , "GirlCourseDealing" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$courseDealing[ $data[ 'course_id' ] ] = "1";
	}
	
}


# miss ekichika
$miss_ekichika = "";
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id = ".$gbdat[ 'girl_id' ];
$rtn = $mysql->select( "*" , "MissEkichika" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$miss_ekichika = $data[ 'ekichika_id' ];
	$me_data = $data;
}


$rsv_day_setting = <<< EOF
7
0
0
2
EOF;
if ( isset( $renewalMakeDesignProc ) )
{	$get_temp_num = $renewalMakeDesignProc;
} else
{	$get_temp_num = $shop_data[ 'temp_num' ];
}
$where = "shop_id = ".$shop_id."  AND  temp_num = ".$get_temp_num."  AND  sys_page = 'reserve_setting' AND place_num = 4";
$rtn = $mysql->select( "html_code" , "PageFreeHtml" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rsv_day_setting = $data[ 'html_code' ];
}
$tmp_rds = explode( "\n" , $rsv_day_setting );
if ( isset( $tmp_rds[ 0 ] )  &&  is_numeric( Trim( $tmp_rds[ 0 ] ) ) )
{	$rsv_till = Trim( $tmp_rds[ 0 ] );
} else
{	$rsv_till = 7;
}
if ( isset( $tmp_rds[ 3 ] )  &&  is_numeric( Trim( $tmp_rds[ 3 ] ) ) )
{	$rsv_from = Trim( $tmp_rds[ 3 ] );
} else
{	$rsv_from = 2;
}




##########
# ÉfÉUÉCÉìÉÅÉCÉìïîï™çÏê¨
$cmptd = $pdhtml[ $htmlFreePageCode ];


$girl_photo_list_part = "";
if ( $photo_ok == "ok" )
{	$pcnt = 0;
	
	foreach ( $gcdat[ 'photo' ] as $onename )
	{	if ( file_exists( $photo_fp_base.$gbdat[ 'photo_key' ]."/".$onename.".jpg" ) )
		{	$pcnt++;
			
			$first_pict_on = "";
			if ( $pcnt == 1 )
			{	$first_pict_on = "on";
			}
			
			$t10pernum = ( ($pcnt * 26) - 14 );
			
			$gplp_repl_bfr = Array
			(	 "0" => "%%%--girl_photo_filename--%%%"
			,	 "1" => "%%%--girl_photo_file_path--%%%"
			,	 "2" => "%%%--girldat_name--%%%"
			,	 "3" => "%%%--girl_photo_num--%%%"
			,	"10" => "%%%--first_pict_on--%%%"
			,	"101"=> "%%%--t10pernum--%%%"
			);
			$gplp_repl_aft = Array
			(	 "0" => $onename.".jpg"		# "%%%--girl_photo_filename--%%%"
			,	 "1" => $photo_url_base.$gbdat[ 'photo_key' ]."/".$onename.".jpg"		# "%%%--girl_photo_file_path--%%%"
			,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			,	 "3" => $pcnt		# "%%%--girl_photo_num--%%%"
			,	"10" => $first_pict_on		# "%%%--first_pict_on--%%%"
			,	"101"=> $t10pernum
			);
			
			
			$girl_photo_list_part .= Str_Replace( $gplp_repl_bfr , $gplp_repl_aft , $cmptd[ 1 ] );
			
			if ( $pcnt == $shop_data[ 'photo_cnt' ] )
			{	break;
			}
			
		}
	}
} else
{	
	$gplp_repl_bfr = Array
	(	 "0" => "%%%--girl_photo_filename--%%%"
	,	 "1" => "%%%--girl_photo_file_path--%%%"
	,	 "2" => "%%%--girldat_name--%%%"
	,	 "3" => "%%%--girl_photo_num--%%%"
	);
	$gplp_repl_aft = Array
	(	 "0" => "nophoto.jpg"		# "%%%--girl_photo_filename--%%%"
	,	 "1" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg"		# "%%%--girl_photo_file_path--%%%"
	,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "3" => "1"		# "%%%--girl_photo_num--%%%"
	);
	
	$girl_photo_list_part .= Str_Replace( $gplp_repl_bfr , $gplp_repl_aft , $cmptd[ 1 ] );
}

$girl_if_movie_part = "";
#if ( isset( $gcdat[ 'movie_link' ] ) )
if ( isset( $gcdat[ 'movie_2022' ] )  )
{	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_name--%%%"
	,	 "1" => "%%%--girldat_movie_link--%%%"
	,	 "2" => "%%%--girldat_movie_title--%%%"
	,	 "3" => "%%%--girldat_movie_code--%%%"
	,	 "4" => "%%%--shopdat_pl_area--%%%"
	,	 "5" => "%%%--shopdat_pl_sid--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "1" => $gcdat[ 'movie_2022' ]
	,	 "2" => $gbdat[ 'moviemsg' ]
	,	 "3" => $gbdat[ 'movie_code' ]
	,	 "4" => $shop_data[ 'pl_area' ]		# "%%%--shopdat_pl_area--%%%"
	,	 "5" => $shop_data[ 'pl_sid' ]		# "%%%--shopdat_pl_sid--%%%"
	);
	$girl_if_movie_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
	
}

$girl_if_diary_part = "";
#if ( $gbdat[ 'blog_link' ] == "1"  &&  $gbdat[ 'blog_mb' ] != "" )
if ( $gbdat[ 'blog_link' ] == "1" )
{	
	$dom_ary = explode( "." ,  $shop_data[ 'shop_domain' ] );
	if ( Count( $dom_ary ) == 3 )
	{	$diary_iframe_url = "https://pd-".$shop_data[ 'shop_domain' ].$dual_domain_dir."/prof/".$gbdat[ 'photo_key' ]."/";
	} else
	{	$diary_iframe_url = "https://pd.".$shop_data[ 'shop_domain' ].$dual_domain_dir."/prof/".$gbdat[ 'photo_key' ]."/";
	}
	$diary_page_url = $dual_domain_dir."/photodiary/".$gbdat[ 'photo_key' ]."/";
	
	$gidp_repl_bfr = Array
	(	 "0" => "%%%--girldat_name--%%%"
	,	 "1" => "%%%--girldat_blog_mb--%%%"
	,	 "2" => "%%%--girldat_blog_pc--%%%"
	,	 "3" => "%%%--girldat_blog_sp--%%%"
	,	"10" => "%%%--shopdat_purelovers_id--%%%"
	,	"11" => "%%%--girldat_purelovers_id--%%%"
	,	"20" => "%%%--diary_iframe_url--%%%"
	,	"21" => "%%%--diary_page_url--%%%"
	
	);
	
	
	#if ( $_SERVER[ 'HTTPS' ] == "on" )
	$gidp_repl_aft = Array
	(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
	,	 "2" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
	,	 "3" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_sp' ] )		# "%%%--girldat_blog_sp--%%%"
	,	"10" => $shop_data[ 'pl_sid' ]		# "%%%--shopdat_purelovers_id--%%%"
	,	"11" => $gbdat[ 'purelovers' ]		# "%%%--girldat_purelovers_id--%%%"
	,	"20" => $diary_iframe_url		# "%%%--diary_iframe_url--%%%"
	,	"21" => $diary_page_url		# "%%%--diary_page_url--%%%"
	);
	
	
	
	$girl_if_diary_part = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 3 ] );
	
	if ( isset( $cmptd[ 11 ] ) )
	{	$ContentsSideAdditional = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 11 ] );
	}
}

$girl_enquete_list_part = "";
if ( isset( $gcdat[ 'survey_i' ] )  )
{	foreach ( $gcdat[ 'survey_i' ] as $surv_id => $ans )
	{	
		$gelp_repl_bfr = Array
		(	 "0" => "%%%--girldat_enquete_name--%%%"
		,	 "1" => "%%%--girldat_enquete_answer--%%%"
		);
		$gelp_repl_aft = Array
		(	 "0" => $gcdat[ 'survey_q' ][ $surv_id ]		# "%%%--girldat_enquete_name--%%%"
		,	 "1" => $ans		# "%%%--girldat_enquete_answer--%%%"
		);
		
		$girl_enquete_list_part .= Str_Replace( $gelp_repl_bfr , $gelp_repl_aft , $cmptd[ 4 ] );
	}
}


$girl_sche_date_part = "";
$girl_sche_value_part = "";
$girl_next_sche_word = "";
$schkc = 0;

foreach ( $this_week as $wdkey => $odat )
{	if ( isset( $holidays[ $odat[ 0 ] ] ) )
	{	$liclass = "holiday";
	} else if ( $odat[ 1 ] == "0" )
	{	$liclass = "holiday";
	} else if ( $odat[ 1 ] == "6" )
	{	$liclass = "saturday";
	} else
	{	$liclass = "weekday";
	}
	
	$iftoday = "";
	if ( $schkc == 0 )
	{	$iftoday = " today";
	}
	
	$gsdp_repl_bfr = Array
	(	 "0" => "%%%--target_class--%%%"
	,	 "1" => "%%%--target_month--%%%"
	,	 "2" => "%%%--target_day--%%%"
	,	 "3" => "%%%--target_weekday--%%%"
	,	 "4" => "%%%--target_if_today--%%%"
	);
	$gsdp_repl_aft = Array
	(	 "0" => $liclass		# "%%%--target_class--%%%"
	,	 "1" => (int)SubStr( $odat[ 0 ] , 5 , 2 )		# "%%%--target_month--%%%"
	,	 "2" => (int)SubStr( $odat[ 0 ] , 8 , 2 )		# "%%%--target_day--%%%"
	,	 "3" => $weekday_arr[ $odat[ 1 ] ]		# "%%%--target_weekday--%%%"
	,	 "4" => $iftoday		# "%%%--target_if_today--%%%"
	);
	
	$girl_sche_date_part .= Str_Replace( $gsdp_repl_bfr , $gsdp_repl_aft , $cmptd[ 5 ] );
	
	$if_other_shop_sche = "";
	if ( isset( $weekSche[ $odat[ 0 ] ] ) )
	{	$scdat = $weekSche[ $odat[ 0 ] ];
		
		if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
		{	$sctime = "ñ¢íË";
			
		} else
		{	$sctime = "";
			if ( $scdat[ 'st_h' ] == 77 )
			{	$sctime .= "ì˙ÇÃèo";
			} else if ( $scdat[ 'st_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "Å`";
			if ( $scdat[ 'ed_h' ] == 88 )
			{	$sctime .= "LAST";
			} else if ( $scdat[ 'ed_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
		}
		
		if ( $wdkey == 0 )
		{	$girl_next_sche_word = "ñ{ì˙èoãŒ ".$sctime;
		} else if ( $girl_next_sche_word == "" )
		{	$girl_next_sche_word = "éüâÒ ".SubStr( $odat[ 0 ] , 5 , 2 )."/".SubStr( $odat[ 0 ] , 8 , 2 )." ".$sctime;
		}
		
		$other_shop_id = 0;
		if ( isset( $scdat[ 'other_shop' ] ) )
		{	$other_shop_id = $scdat[ 'other_shop' ];
		}
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] )  ||  isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 23 ] ) )
		{
				$temp_repl_bfr = Array
				(	"0" => "%%%--other_shop_id--%%%" #, "äYìñìXï‹ID"
				,	"1" => "%%%--other_shop_name--%%%" #, "äYìñìXï‹ñº"
				,	"2" => "%%%--other_shop_schedule--%%%" #, "äYìñìXï‹èoãŒÉyÅ[ÉWURL"
				,	"3" => "%%%--other_short_name--%%%" #, "äYìñìXï‹ñº"
				,	"4" => "%%%--other_very_short--%%%" #, "äYìñìXï‹ñº"
				,	"5" => "%%%--target_blank--%%%"
				,	"6" => "%%%--tag_start_a_sche--%%%"
				,	"7" => "%%%--tag_end_a--%%%"
				);
			
			if ( isset( $group_shop_list[ $other_shop_id ] ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "äYìñìXï‹ID"
				,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "äYìñìXï‹ñº"
				,	"2" => $other_shop_sche_url	# "%%%--other_shop_schedule--%%%" #, "äYìñìXï‹èoãŒÉyÅ[ÉWURL"
				,	"3" => $group_shop_list[ $other_shop_id ][ 'short_name' ]	# "%%%--other_short_name--%%%" #, "äYìñìXï‹ñº"
				,	"4" => $group_shop_list[ $other_shop_id ][ 'very_short' ]	# "%%%--other_very_short--%%%" #, "äYìñìXï‹ñº"
				,	"5" => " target=\"_blank\""
				,	"6" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
				,	"7" => "</a>"	# "%%%--tag_end_a--%%%"
				);
				
			} else
			{	
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "äYìñìXï‹ID"
				,	"1" => $shop_ns[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "äYìñìXï‹ñº"
				,	"2" => ""	# "%%%--other_shop_schedule--%%%" #, "äYìñìXï‹èoãŒÉyÅ[ÉWURL"
				,	"3" => $shop_ns[ $other_shop_id ][ 'short_name' ]	# "%%%--other_short_name--%%%" #, "äYìñìXï‹ñº"
				,	"4" => $shop_ns[ $other_shop_id ][ 'very_short' ]	# "%%%--other_very_short--%%%" #, "äYìñìXï‹ñº"
				,	"5" => ""	# "%%%--target_blank--%%%"
				,	"6" => ""	# "%%%--tag_start_a_sche--%%%"
				,	"7" => ""	# "%%%--tag_end_a--%%%"
				);
				
			}
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
		}
		
		
		if ( $schkc >= $rsv_from  &&  ( !isset( $scdat[ 'other_sche' ] )  ||  $scdat[ 'other_sche' ] == 0  ||  $scdat[ 'other_sche' ] == "" ) )
		{	if ( $schkc <= $rsv_till )
			{	$sr_chk_s = "ok";
			}
		}
		
		$girl_sche_val_1 = $sctime;
		$girl_sche_val_2 = $sctime;
		$girl_sche_val_3 = Str_Replace( "Å`" , "<br>Å`" , $sctime );
		$girl_sche_if_off = "";
	} else
	{	$sctime = "&nbsp;";
		$girl_sche_val_1 = "Ç®ãxÇ›";
		$girl_sche_val_2 = "Å|";
		$girl_sche_val_3 = "Ç®ãxÇ›";
		$girl_sche_if_off = " off";
		
	}
	
	
	$gsvp_repl_bfr = Array
	(	 "0" => "%%%--girl_sche_value--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	,	"20" => "%%%--girl_sche_if_off--%%%"
	,	"21" => "%%%--girl_sche_val_1--%%%"
	,	"22" => "%%%--girl_sche_val_2--%%%"
	,	"23" => "%%%--girl_sche_val_3--%%%"
	);
	$gsvp_repl_aft = Array
	(	 "0" => $sctime		# "%%%--girl_sche_value--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"20" => $girl_sche_if_off		# "%%%--girl_sche_if_off--%%%"
	,	"21" => $girl_sche_val_1		# "%%%--girl_sche_val_1--%%%"
	,	"22" => $girl_sche_val_2		# "%%%--girl_sche_val_2--%%%"
	,	"23" => $girl_sche_val_3		# "%%%--girl_sche_val_3--%%%"
	);
	
	$girl_sche_value_part .= Str_Replace( $gsvp_repl_bfr , $gsvp_repl_aft , $cmptd[ 6 ] );
	
	
	$schkc++;
}

$reserve_link_btn = "";
if ( isset( $cmptd[ 43 ] ) )
{	$reserve_link_btn = Str_Replace( "%%%--reserve_link_url--%%%" , $dual_domain_dir."/reserve/cast/".$gbdat[ 'photo_key' ]."/" , $cmptd[ 43 ] );
}
$if_schedule_s_on = "";
if ( $sr_chk_s != "" )
{	
	#	if ( $_SERVER[ "REMOTE_ADDR" ] == "42.148.143.159" )
	#	{
	$if_schedule_s_on = $reserve_link_btn;
	#	}
}




if ( $girl_next_sche_word == "" )
{	
	$girl_next_sche_word = "óvìdòbämîF";
}

if ( !isset( $gbdat[ 'icon' ] ) )
{	$gbdat[ 'icon' ] = Array();
}
if ( !isset( $cmptd[ 10 ] ) )
{	$cmptd[ 10 ] = "";
}
$girl_type_icon_list = "";
$ic = 0;
#foreach ( $webData->icon_name as $oneic => $iname )
foreach ( $webData->icon_list as $oneic )
{	$iname = $webData->icon_name[ $oneic ];
	if ( in_array( $oneic , $gbdat[ 'icon' ] ) )
	{	$ic++;
		$tmp_icn_bfr = Array
		(	 "0" => "%%%--girldat_type_code--%%%"
		,	 "1" => "%%%--girldat_type_name--%%%"
		);
		$tmp_icn_aft = Array
		(	 "0" => $oneic		# "%%%--girldat_type_code--%%%"
		,	 "1" => $iname		# "%%%--girldat_type_name--%%%"
#		,	 "1" => $webData->icon_name[ $oneic ]		# "%%%--girldat_type_name--%%%"
		);
		
		$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 10 ] );
		
		if ( $ic == $shop_data[ 'g_type_cnt' ] )
		{		break 1;
		}
	}
}

/*
foreach ( $gbdat[ 'icon' ] as $oneic )
{	
	#if ( $oneic != 0  &&  in_array( $oneic , $gbdat[ 'icon' ] ) )
	#{
		$ic++;
		
		$tmp_icn_bfr = Array
		(	 "0" => "%%%--girldat_type_code--%%%"
		,	 "1" => "%%%--girldat_type_name--%%%"
		);
		$tmp_icn_aft = Array
		(	 "0" => $oneic		# "%%%--girldat_type_code--%%%"
		,	 "1" => $webData->icon_name[ $oneic ]		# "%%%--girldat_type_name--%%%"
		);
		
		$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 12 ] );
		
	#}
	if ( $ic == $shop_data[ 'g_type_cnt' ] )
	{		break 1;
	}
}
*/

# äÓñ{ÉvÉåÉC
if ( !isset( $cmptd[ 12 ] ) )
{	$cmptd[ 12 ] = "";
}
$girl_basic_play_icon = "";
$max_i = Count( $shopPlayInfo[ 0 ] );
$l = 0;
for ( $i = 0;  $i < $max_i;  $i++ )
{	$onep = $shopPlayInfo[ 0 ][ $i ];
	if ( isset( $gbdat[ 'gpi' ][ 0 ][ $onep[ 'play_code' ] ][ $onep[ 'order_number' ] ] ) )
	{	$img_switch = "on";
		$play_if_ng = "";
	} else
	{	$img_switch = "off";
		$play_if_ng = " ng";
	}
	$play_icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/basic_play/bp".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch.".png";
	
	$tmp_icn_bfr = Array
	(	 "0" => "%%%--girldat_play_icon--%%%"
	,	 "1" => "%%%--girldat_play_name--%%%"
	,	 "2" => "%%%--girldat_play_code--%%%"
	,	 "3" => "%%%--girldat_play_mode--%%%"
	,	 "4" => "%%%--girldat_play_handle--%%%"
	,	 "8" => "%%%--play_if_ng--%%%"
	);
	$tmp_icn_aft = Array
	(	 "0" => $play_icon_fn		# "%%%--girldat_play_icon--%%%"
	,	 "1" => $onep[ 'play_name' ]		# "%%%--girldat_play_name--%%%"
	,	 "2" => $onep[ 'play_code' ]		# "%%%--girldat_play_code--%%%"
	,	 "3" => $onep[ 'order_number' ]		# "%%%--girldat_play_mode--%%%"
	,	 "4" => $img_switch		# "%%%--girldat_play_handle--%%%"
	,	 "8" => $play_if_ng		# "%%%--play_if_ng--%%%"
	);
	$girl_basic_play_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 12 ] );
	
}

# optionÉvÉåÉC
if ( !isset( $cmptd[ 13 ] ) )
{	$cmptd[ 13 ] = "";
}
$girl_paid_option_icon = "";
$max_i = Count( $shopPlayInfo[ 1 ] );
for ( $i = 0;  $i < $max_i;  $i++ )
{	$onep = $shopPlayInfo[ 1 ][ $i ];
	if ( isset( $gbdat[ 'gpi' ][ 1 ][ $onep[ 'play_code' ] ][ $onep[ 'order_number' ] ] ) )
	{	$img_switch = "on";
		$play_if_ng = "";
	} else
	{	$img_switch = "off";
		$play_if_ng = " ng";
	}
	$play_icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/paid_option/po".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch.".png";
	
	$tmp_icn_bfr = Array
	(	 "0" => "%%%--girldat_play_icon--%%%"
	,	 "1" => "%%%--girldat_play_name--%%%"
	,	 "2" => "%%%--girldat_play_code--%%%"
	,	 "3" => "%%%--girldat_play_mode--%%%"
	,	 "4" => "%%%--girldat_play_handle--%%%"
	,	 "5" => "%%%--option_price--%%%"
	,	 "8" => "%%%--play_if_ng--%%%"
	);
	$tmp_icn_aft = Array
	(	 "0" => $play_icon_fn		# "%%%--girldat_play_icon--%%%"
	,	 "1" => $onep[ 'play_name' ]		# "%%%--girldat_play_name--%%%"
	,	 "2" => $onep[ 'play_code' ]		# "%%%--girldat_play_code--%%%"
	,	 "3" => $onep[ 'order_number' ]		# "%%%--girldat_play_mode--%%%"
	,	 "4" => $img_switch		# "%%%--girldat_play_handle--%%%"
	,	 "5" => number_format( $onep[ 'option_price' ] )		# "%%%--option_price--%%%"
	,	 "8" => $play_if_ng		# "%%%--play_if_ng--%%%"
	);
	$girl_paid_option_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 13 ] );
	
}


$girl_discount_text_main = "";
if ( isset( $cmptd[ 14 ] ) )
{	
	if ( $gbdat[ 'discount_flag' ] == "1" )
	{	
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_discount_text--%%%"
		,	 "1" => "%%%--girldat_name--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
		,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		);
		$girl_discount_text_main = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 14 ] );
		
	}
}


	# voice
	$gasping_voice_list_part = "";
	if ( isset( $cmptd[ 29 ] ) )
	{	
		for ( $i = 1;  $i <= 3;  $i++ )
		{	
			$voice_file_path = "/drd/".$shop_data[ 'doc_root' ]."/www/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_key' ]."_".$i.".mp3";
			if ( file_exists( $voice_file_path ) )
			{	
				$temp_repl_bfr = Array
				(	 "0" => "%%%--voice_num--%%%"
				,	 "1" => "%%%--girldat_photo_key--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $i		# "%%%--voice_num--%%%"
				,	 "1" => $gbdat[ 'photo_key' ]		# "%%%--girldat_photo_key--%%%"
				);
				
				$gasping_voice_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 29 ] );
			}
		}
		
	}
	
	$gasping_voice_stop_btn = "";
	if ( isset( $cmptd[ 30 ] ) )
	{	
		if ( $gasping_voice_list_part != "" )
		{	
			$gasping_voice_stop_btn = $cmptd[ 30 ];
		}
	}
	

if ( $gbdat[ 'smoking' ] == "2" )
{	$gic_tbc_c = "off";
	$gic_tbc_n = "îÒãiâå";
	$gic_tb2021_c = "off";
	$gic_tb2021_n = "îÒãiâå";
} else if ( $gbdat[ 'smoking' ] == "3" )
{	$gic_tbc_c = "on";
	$gic_tbc_n = "ãiâåé“";
	$gic_tb2021_c = "onh";
	$gic_tb2021_n = "ãiâåÅiìdéqÅj";
} else
{	$gic_tbc_c = "on";
	$gic_tbc_n = "ãiâåé“";
	$gic_tb2021_c = "onb";
	$gic_tb2021_n = "ãiâåÅiéÜä™Åj";
}
if ( $gbdat[ 'tatoo' ] == "2" )
{	$gic_tto_c = "off";
	$gic_tto_n = "É^ÉgÉDÅ[ñ≥Çµ";
} else
{	$gic_tto_c = "on";
	$gic_tto_n = "É^ÉgÉDÅ[óLÇË";
}


# îNóÓîÒï\é¶ëŒâû
if ( (int)$gbdat[ 'age' ] > 17 )
{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
	$girldat_ks_age = $gbdat[ 'age' ]."çŒ";
	$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."çŒ)";
} else
{	$girldat_mk_age = "";
	$girldat_ks_age = "";
	$girldat_mk_ks_age = "";
}


# ê´ïaåüç∏ì˙
$if_hygiene_date = "";
if ( isset( $cmptd[ 38 ] )  &&  $gbdat[ 'hygiene_date' ] != "" )
{	$chkday = (int)Str_Replace( "-" , "" , $gbdat[ 'hygiene_date' ] );
	$day30bfr = Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );
	
	if ( $chkday >= $day30bfr )
	{	
		$repl_bfr_ary = Array
		(	"1" => "%%%--hygiene_date--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'hygiene_date' ] , 5 , 5 ) )		# "%%%--hygiene_date--%%%"
		);
		$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 38 ] );
	}
	
}


# ÉQÅ[ÉW
$girldat_gauge_repeats = "";
if ( isset( $cmptd[ 39 ] )  &&  Trim( $cmptd[ 39 ] ) != "" )
{	
			$repl_bfr_ary = Array
			(	"1" => "%%%--gauge_name--%%%"
			,	"2" => "%%%--gauge_point--%%%"
			,	"3" => "%%%--gauge_pt_10x--%%%"
			);
	for ( $i = 2;  $i <= 5;  $i++ )
	{	if ( $gbdat[ 'gauge_n'.$i ] != ""  &&  $gbdat[ 'gauge_n'.$i ] != "0" )
		{	
			$repl_aft_ary = Array
			(	"1" => $gbdat[ 'gauge_n'.$i ]		# "%%%--gauge_name--%%%"
			,	"2" => $gbdat[ 'gauge_v'.$i ]		# "%%%--gauge_point--%%%"
			,	"3" => 10*$gbdat[ 'gauge_v'.$i ]		# "%%%--gauge_pt_10x--%%%"
			);
			$girldat_gauge_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 39 ] );
		}
	}
	
}



# %%%--gravure_part--%%%
$gravure_part = "";
if ( isset( $gra_dat )  &&  isset( $cmptd[ 40 ] ) )
{	$onedat = $gra_dat;
	$gra_one_repeats = "";
	for ( $i = 1;  $i <= 20;  $i++ )
	{	if ( $onedat[ 'gp'.$i ] != "" )
		{	$fb = "/photo/".$gbdat[ 'photo_key' ]."/grb_".$onedat[ 'gp'.$i ].".jpg";
			$fp = "/drd/".$shop_data[ 'doc_root' ]."/www".$fb;
			if ( file_exists( $fp ) )
			{	
				$size = getimagesize( $fp );
				$iw = $size[ 0 ];
				$ih = $size[ 1 ];
				if ( $iw > $ih )
				{	$wauto = "auto ";
					$hauto = "";
				} else
				{	$wauto = "";
					$hauto = " auto";
				}
				
				$one_gra_repl_bfr = Array
				(	 "0" => "%%%--gravure_img--%%%"
				,	 "1" => "%%%--gravure_wauto--%%%"
				,	 "2" => "%%%--gravure_hauto--%%%"
				,	"15" => "%%%--girldat_name--%%%"
				,	"16" => "%%%--girldat_age--%%%"
				,	"51" => "%%%--girldat_mk_age--%%%"
				,	"52" => "%%%--girldat_ks_age--%%%"
				,	"53" => "%%%--girldat_mk_ks_age--%%%"
				);
				$one_gra_repl_aft = Array
				(	 "0" => $dual_domain_dir.$fb		# "%%%--gravure_img--%%%"
				,	 "1" => $wauto		# "%%%--gravure_wauto--%%%"
				,	 "2" => $hauto		# "%%%--gravure_hauto--%%%"
				,	"15" => $gbdat[ 'name' ]
				,	"16" => $gbdat[ 'age' ]
				,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
				,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
				,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
				);
				$gra_one_repeats .= Str_Replace( $one_gra_repl_bfr , $one_gra_repl_aft , $cmptd[ 41 ] );
				
			}
		}
	}
	
	if ( $gra_one_repeats != "" )
	{	
		$repl_bfr = Array
		(	"10" => "%%%--gravure_title--%%%"
		,	"11" => "%%%--gra_one_repeats--%%%"
		);
		$repl_aft = Array
		(	"10" => $onedat[ 'setting_name' ]		# "%%%--gravure_title--%%%"
		,	"11" => $gra_one_repeats		# "%%%--gra_one_repeats--%%%"
		);
		$gravure_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 40 ] );
	}
}



$schedule_girl_part = "";
foreach ( $webData->sche_on as $oneid )
{	$ngbdat = $webData->girl_data[ $oneid ];
	if ( !isset( $ngbdat[ 'icon' ] ) )
	{	$ngbdat[ 'icon' ] = Array();
	}
	
	$tmp_ic_html = "";
	$ic = 0;
	foreach ( $webData->icon_list as $oneic )
	{	$iname = $webData->icon_name[ $oneic ];
	#foreach ( $webData->icon_name as $oneic => $iname )
	#{	
		if ( in_array( $oneic , $ngbdat[ 'icon' ] ) )
		{	$ic++;
			$tmp_icn_bfr = Array
			(	 "0" => "%%%--girldat_type_code--%%%"
			,	 "1" => "%%%--girldat_type_name--%%%"
			);
			$tmp_icn_aft = Array
			(	 "0" => $oneic		# "%%%--girldat_type_code--%%%"
			,	 "1" => $iname		# "%%%--girldat_type_name--%%%"
	#		,	 "1" => $webData->icon_name[ $oneic ]		# "%%%--girldat_type_name--%%%"
			);
			
			$tmp_ic_html .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
			
			if ( $ic == $shop_data[ 'g_type_cnt' ] )
			{		break 1;
			}
		}
	}
	
	if ( (int)$ngbdat[ 'age' ] > 17 )
	{	$ngirldat_mk_age = "(".$ngbdat[ 'age' ].")";
		$ngirldat_ks_age = $ngbdat[ 'age' ]."çŒ";
		$ngirldat_mk_ks_age = "(".$ngbdat[ 'age' ]."çŒ)";
	} else
	{	$ngirldat_mk_age = "";
		$ngirldat_ks_age = "";
		$ngirldat_mk_ks_age = "";
	}
	/*
	foreach ( $ngbdat[ 'icon' ] as $oneic )
	{	
		#if ( $oneic != 0  &&  in_array( $oneic , $gbdat[ 'icon' ] ) )
		#{
			$ic++;
			
			$tmp_icn_bfr = Array
			(	 "0" => "%%%--girldat_type_code--%%%"
			,	 "1" => "%%%--girldat_type_name--%%%"
			);
			$tmp_icn_aft = Array
			(	 "0" => $oneic		# "%%%--girldat_type_code--%%%"
			,	 "1" => $webData->icon_name[ $oneic ]		# "%%%--girldat_type_name--%%%"
			);
			
			$tmp_ic_html .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
			
		#}
		if ( $ic == $shop_data[ 'g_type_cnt' ] )
		{		break 1;
		}
	}
	*/
	
	if ( in_array( $oneid , $webData->newface ) )
	{	
		$sgnf_bfr = Array
		(	 "0" => "%%%--girldat_join_date_short--%%%"
		#,	 "1" => ""
		);
		$sgnf_aft = Array
		(	 "0" => Str_Replace( "-" , "/" , SubStr( $ngbdat[ 'join_date' ] , 5 , 5 ) )		# "%%%--girldat_join_date_short--%%%"
		#,	 "1" => ""
		);
		
		$girl_if_newface = Str_Replace( $sgnf_bfr , $sgnf_aft , $cmptd[ 9 ] );
	} else
	{	$girl_if_newface = "";
	}
	
	$scdat = $webData->schedule[ $oneid ];
	$sctime = "";
	if ( $scdat[ 'st_h' ] == "77" )
	{	$sctime .= "ì˙ÇÃèo";
	} else
	{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
	}
	$sctime .= "Å`";
	if ( $scdat[ 'ed_h' ] == "88" )
	{	$sctime .= "LAST&nbsp;";
	} else if ( $scdat[ 'ed_h' ] == "0" )
	{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
	} else
	{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
	}
	
	$other_shop_id = 0;
	if ( isset( $scdat[ 'other_shop' ] ) )
	{	$other_shop_id = $scdat[ 'other_shop' ];
	}
	$if_other_shop_sche = "";
	$girldat_today_sche_code = "3";
	$girldat_today_sche_value = "";
	if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] )  ||  isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 24 ] ) )
	{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--other_shop_id--%%%" #, "äYìñìXï‹ID"
			,	"1" => "%%%--other_shop_name--%%%" #, "äYìñìXï‹ñº"
			,	"2" => "%%%--other_shop_schedule--%%%" #, "äYìñìXï‹èoãŒÉyÅ[ÉWURL"
			,	"3" => "%%%--other_short_name--%%%" #, "äYìñìXï‹ñº"
			,	"4" => "%%%--other_very_short--%%%" #, "äYìñìXï‹ñº"
			,	"8" => "%%%--tag_start_a_sche--%%%"
			,	"9" => "%%%--tag_end_a--%%%"
			);
		
		if ( isset( $group_shop_list[ $other_shop_id ] ) )
		{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
			$temp_repl_aft = Array
			(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "äYìñìXï‹ID"
			,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "äYìñìXï‹ñº"
			,	"2" => $other_shop_sche_url	# "%%%--other_shop_schedule--%%%" #, "äYìñìXï‹èoãŒÉyÅ[ÉWURL"
			,	"3" => $group_shop_list[ $other_shop_id ][ 'short_name' ]	# "%%%--other_short_name--%%%" #, "äYìñìXï‹ñº"
			,	"4" => $group_shop_list[ $other_shop_id ][ 'very_short' ]	# "%%%--other_very_short--%%%" #, "äYìñìXï‹ñº"
			,	"8" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
			,	"9" => "</a>"	# "%%%--tag_end_a--%%%"
			);
		} else
		{	
			$temp_repl_aft = Array
			(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "äYìñìXï‹ID"
			,	"1" => $shop_ns[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "äYìñìXï‹ñº"
			,	"2" => ""	# "%%%--other_shop_schedule--%%%" #, "äYìñìXï‹èoãŒÉyÅ[ÉWURL"
			,	"3" => $shop_ns[ $other_shop_id ][ 'short_name' ]	# "%%%--other_short_name--%%%" #, "äYìñìXï‹ñº"
			,	"4" => $shop_ns[ $other_shop_id ][ 'very_short' ]	# "%%%--other_very_short--%%%" #, "äYìñìXï‹ñº"
			,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
			,	"9" => ""	# "%%%--tag_end_a--%%%"
			);
		}
		$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 24 ] );
		
		$girldat_today_sche_code = "2";
		if ( isset( $cmptd[ 26 ] ) )
		{	
				$temp_repl_bfr = Array
				(	"0" => "%%%--today_sche_time--%%%"
				,	"3" => "%%%--today_other_shop_id--%%%"
				,	"4" => "%%%--today_other_shop_schedule--%%%"
				,	"5" => "%%%--today_other_shop_name--%%%"
				,	"6" => "%%%--today_other_short_name--%%%"
				,	"7" => "%%%--today_other_very_short--%%%"
				,	"8" => "%%%--tag_start_a_sche--%%%"
				,	"9" => "%%%--tag_end_a--%%%"
				);
			
			if ( isset( $group_shop_list[ $other_shop_id ] ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				$temp_repl_aft = Array
				(	"0" => $sctime		# "%%%--today_sche_time--%%%"
				,	"3" => $other_shop_id		# "%%%--today_other_shop_id--%%%"
				,	"4" => $other_shop_sche_url		# "%%%--today_other_shop_schedule--%%%"
				,	"5" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]		# "%%%--today_other_shop_name--%%%"
				,	"6" => $group_shop_list[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $group_shop_list[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
				,	"9" => "</a>"	# "%%%--tag_end_a--%%%"
				);
			} else
			{	
				$temp_repl_aft = Array
				(	"0" => $sctime		# "%%%--today_sche_time--%%%"
				,	"3" => $other_shop_id		# "%%%--today_other_shop_id--%%%"
				,	"4" => ""		# "%%%--today_other_shop_schedule--%%%"
				,	"5" => $shop_ns[ $other_shop_id ][ 'shop_name' ]		# "%%%--today_other_shop_name--%%%"
				,	"6" => $shop_ns[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $shop_ns[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
				,	"9" => ""	# "%%%--tag_end_a--%%%"
				);
			}
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 26 ] );
			
		}
		
	} else
	{	
		$girldat_today_sche_code = "1";
		if ( isset( $cmptd[ 25 ] ) )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--today_sche_time--%%%"
			,	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $sctime		# "%%%--today_sche_time--%%%"
			,	"1" => $dual_domain_dir."/profile.html?girl=".$ngbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
			
		}
	}
	
	# girl_discount_text
	$girl_discount_text = "";
	if ( isset( $cmptd[ 22 ] ) )
	{	if ( $ngbdat[ 'discount_flag' ] == "1" )
		{	$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_discount_text--%%%"
			,	 "1" => "%%%--girldat_name--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $ngbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
			,	 "1" => $ngbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			);
			$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 22 ] );
		}
	}
	
	if ( isset( $ngbdat[ 'photo_ary' ][ 0 ] )  &&  $ngbdat[ 'photo_ary' ][ 0 ] != "" )
	{	$label_photo = $dual_domain_dir."/photo/".$ngbdat[ 'photo_key' ]."/".$ngbdat[ 'photo_ary' ][ 0 ].".jpg";
		
	} else
	{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
	}
	
	if ( Count( $webData->sorg ) > 0 )
	{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 7 ] , $oneid );
	} else
	{	$girl_part_temp1 = $cmptd[ 7 ];
	}
	
	$sgp_repl_bfr = Array
	(	 "0" => "%%%--girldat_message--%%%"
	,	 "1" => "%%%--girldat_prof_url--%%%"
	,	 "2" => "%%%--girldat_photo_l--%%%"
	,	 "3" => "%%%--girldat_name--%%%"
	,	 "4" => "%%%--girldat_age--%%%"
	,	 "5" => "%%%--girldat_size_tall--%%%"
	,	 "6" => "%%%--girldat_size_bust--%%%"
	,	 "7" => "%%%--girldat_size_cup--%%%"
	,	 "8" => "%%%--girldat_size_waist--%%%"
	,	 "9" => "%%%--girldat_size_hip--%%%"
	,	"10" => "%%%--girl_type_icon_list--%%%"
	,	"11" => "%%%--girl_if_newface--%%%"
	,	"12" => "%%%--girldat_sche_value--%%%"
	,	"13" => "%%%--girl_discount_text--%%%"
	,	"14" => "%%%--girldat_catch_copy--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	,	"21" => "%%%--girldat_today_sche_code--%%%"
	,	"22" => "%%%--girldat_today_sche_value--%%%"
	,	"23" => "%%%--girldat_photo_s--%%%"
	,	"24" => "%%%--girldat_photo_f--%%%"
	,	"25" => "%%%--girldat_photo_1--%%%"
	,	"51" => "%%%--girldat_mk_age--%%%"
	,	"52" => "%%%--girldat_ks_age--%%%"
	,	"53" => "%%%--girldat_mk_ks_age--%%%"
	);
	$sgp_repl_aft = Array
	(	 "0" => $ngbdat[ 'catch_copy' ]		# "%%%--girldat_message--%%%"
	,	 "1" => $dual_domain_dir."/profile.html?girl=".$ngbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
	,	 "2" => $ngbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
	,	 "3" => $ngbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "4" => $ngbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	 "5" => $ngbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	 "6" => $ngbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	 "7" => $bustCup_list[ $ngbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	 "8" => $ngbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	 "9" => $ngbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"10" => $tmp_ic_html		# "%%%--girl_type_icon_list--%%%"
	,	"11" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"12" => $sctime		# "%%%--girldat_sche_value--%%%"
	,	"13" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
	,	"14" => $ngbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
	,	"23" => $ngbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
	,	"24" => $ngbdat[ 'photo_f' ]		# "%%%--girldat_photo_f--%%%"
	,	"25" => $label_photo		# "%%%--girldat_photo_1--%%%"
	,	"51" => $ngirldat_mk_age		# "%%%--girldat_mk_age--%%%"
	,	"52" => $ngirldat_ks_age		# "%%%--girldat_ks_age--%%%"
	,	"53" => $ngirldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
	);
	
	#$schedule_girl_part .= Str_Replace( $sgp_repl_bfr , $sgp_repl_aft , $cmptd[ 7 ] );
	$girl_part_temp1 = Str_Replace( $sgp_repl_bfr , $sgp_repl_aft , $girl_part_temp1 );
	
	$schedule_girl_part .= $girl_part_temp1;
}

# ÉRÉXÉ`ÉÖÅ[ÉÄíÖópé ÉÅ
$if_costume_photo_part = "";
if ( Count( $cgp_list ) > 0  &&  isset( $cmptd[ 17 ] )  &&  isset( $cmptd[ 18 ] ) )
{	$cgp_cnt = 0;
	$costume_girl_photo_list = "";
	
	foreach ( $cgp_list as $onedat )
	{	if ( isset( $cos_detail[ $onedat[ 'cos_id' ] ] ) )
		{	
			$photo_path = "/photo/".$gbdat[ 'photo_key' ]."/".$onedat[ 'cgp_fn' ].".jpg";
			$path_base = "/drd/".$shop_data[ 'doc_root' ]."/www";
			if ( file_exists( $path_base.$photo_path ) )
			{	$cgp_cnt++;
				
				$cgp_photo = $dual_domain_dir.$photo_path;
				
				$cgp_rt_m = (int)Substr( $onedat[ 'cgp_regist_time' ] , 5 , 2 );
				$cgp_rt_d = (int)Substr( $onedat[ 'cgp_regist_time' ] , 8 , 2 );
				$cgp_regist_date = $cgp_rt_m."/".$cgp_rt_d;
				
				
				$repl_bfr_ary = Array
				(	"0" => "%%%--cgp_photo--%%%"
				,	"1" => "%%%--cgp_regist_date--%%%"
				,	"2" => "%%%--cgp_comment--%%%"
				,	"3" => "%%%--costume_name--%%%"
				,	"4" => "%%%--costume_detail_url--%%%"
				);
				$repl_aft_ary = Array
				(	"0" => $cgp_photo		# "%%%--cgp_photo--%%%"
				,	"1" => $cgp_regist_date		# "%%%--cgp_regist_date--%%%"
				,	"2" => $onedat[ 'cgp_comment' ]		# "%%%--cgp_comment--%%%"
				,	"3" => $cos_detail[ $onedat[ 'cos_id' ] ][ 'cos_name' ]		# "%%%--costume_name--%%%"
				,	"4" => $dual_domain_dir."/costume_detail_".$cos_detail[ $onedat[ 'cos_id' ] ][ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
				);
				$costume_girl_photo_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 18 ] );
				
			}
			
			
			
			
		}
	}
	
	if ( $cgp_cnt > 0 )
	{	
		$if_costume_photo_part = Str_Replace( "%%%--costume_girl_photo_list--%%%" , $costume_girl_photo_list , $cmptd[ 17 ] );
		
	}
	
}




if ( Trim( $gbdat[ 'comment_deco' ] ) != ""  &&  Strip_tags( base64_decode( $gbdat[ 'comment_deco' ] ) ) != "" )
{	$convert_comment = base64_decode( $gbdat[ 'comment_deco' ] );
} else
{	$convert_comment = $gbdat[ 'comment' ];
}

if ( Trim( $gbdat[ 'message_deco' ] ) != ""  &&  Strip_tags( base64_decode( $gbdat[ 'message_deco' ] ) ) != "" )
{	$convert_message = base64_decode( $gbdat[ 'message_deco' ] );
} else
{	$convert_message = $gbdat[ 'message' ];
}


if ( isset( $gbdat[ 'comment_add' ] )  &&  Trim( $gbdat[ 'comment_add' ] ) != ""  &&  isset( $cmptd[ 33 ] ) )
{	$additional_comment = Str_Replace( "%%%--shop_comment2--%%%" , $gbdat[ 'comment_add' ] , $cmptd[ 33 ] );
} else
{	$additional_comment = "";
}


if ( isset( $gbdat[ 'comment_lecture' ] )  &&  Trim( $gbdat[ 'comment_lecture' ] ) != ""  &&  isset( $cmptd[ 34 ] ) )
{	$lecture_comment = Str_Replace( "%%%--comment_lecture--%%%" , $gbdat[ 'comment_lecture' ] , $cmptd[ 34 ] );
} else
{	$lecture_comment = "";
}


$customer_add = "";
if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != ""  &&  isset( $cmptd[ 36 ] ) )
{	
	$customer_add_custome = "";
	
	if ( isset( $cmptd[ 42 ] ) )
	{
		$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_add' ] );
		$cc_list = explode( "\n\n" , $repl_customer );
		
		foreach ( $cc_list as $one )
		{	$tmp_one = explode( "\n" , $one );
			$tmp_str = "";
			$tmp_date = $tmp_one[ 0 ];
			for ( $i = 1;  $i < Count( $tmp_one );  $i++ )
			{	$tmp_str .= $tmp_one[ $i ]."\n";
			}
			$tmp_str = preg_replace( "/\n$/" , "" , $tmp_str );
			
			$repl_bfr_ary = Array
			(	"1" => "%%%--review_date--%%%"
			,	"2" => "%%%--review_plain--%%%"
			,	"3" => "%%%--review_auto--%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $tmp_date		# "%%%--review_date--%%%"
			,	"2" => $tmp_str		# "%%%--review_plain--%%%"
			,	"3" => nl2br( $tmp_str )		# "%%%--review_auto--%%%"
			);
			$customer_add_custome .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 42 ] );
		}
	}
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--customer_add--%%%"
	,	"2" => "%%%--customer_add_custome--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => nl2br( $gbdat[ 'customer_add' ] )
	,	"2" => $customer_add_custome
	);
	
	$customer_add = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 36 ] );
}


$customer_comment = "";
if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != ""  &&  isset( $cmptd[ 35 ] ) )
{	
	$customer_comment_custome = "";
	
	if ( isset( $cmptd[ 42 ] ) )
	{
		$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_comment' ] );
		$cc_list = explode( "\n\n" , $repl_customer );
		
		foreach ( $cc_list as $one )
		{	$tmp_one = explode( "\n" , $one );
			$tmp_str = "";
			$tmp_date = $tmp_one[ 0 ];
			for ( $i = 1;  $i < Count( $tmp_one );  $i++ )
			{	$tmp_str .= $tmp_one[ $i ]."\n";
			}
			$tmp_str = preg_replace( "/\n$/" , "" , $tmp_str );
			
			$repl_bfr_ary = Array
			(	"1" => "%%%--review_date--%%%"
			,	"2" => "%%%--review_plain--%%%"
			,	"3" => "%%%--review_auto--%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $tmp_date		# "%%%--review_date--%%%"
			,	"2" => $tmp_str		# "%%%--review_plain--%%%"
			,	"3" => nl2br( $tmp_str )		# "%%%--review_auto--%%%"
			);
			$customer_comment_custome .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 42 ] );
		}
	}
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--customer_comment--%%%"
	,	"2" => "%%%--customer_comment_custome--%%%"
	,	"3" => "%%%--if_customer_add--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => nl2br( $gbdat[ 'customer_comment' ] )
	,	"2" => $customer_comment_custome
	,	"3" => $customer_add
	);
	
	$customer_comment = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 35 ] );
}


$voice_list_repeats = "";
$voice_repeats_5 = "";
if ( isset( $cmptd[ 15 ] ) )
{	$vcnt = 0;
	foreach ( $webData->impre as $onedat )
	{	$vcnt++;
		
		if ( !isset( $cmptd[ 16 ] )  ||  $cmptd[ 16 ] = "Åö" )
		{	$cmptd[ 16 ] = "Åö";
		}
		
		$voice_point_star = "";
		for ( $i = 1;  $i <= 5;  $i++ )
		{	if ( $i <= $onedat[ 'impre_point' ] )
			{	$voice_point_star .= "Åö";
			} else
			{	$voice_point_star .= "Åô";
			}
			
		}
		
		$voice_title = $onedat[ 'impre_title' ];
		$voice_body = $onedat[ 'impre_content' ];
		$voice_name = $onedat[ 'guest_name' ];
		$voice_date = Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) );
		$voice_point_num = $onedat[ 'impre_point' ];
		$voice_point_repeat = "";
		for ( $i = 1;  $i <= $voice_point_num;  $i++ )
		{	$voice_point_repeat .= $cmptd[ 16 ];
		}
		### àÍäáíuä∑ÉfÅ[É^
		$temp_repl_bfr = Array
		(	"13" => "%%%--voice_count--%%%"
		,	"14" => "%%%--voice_title--%%%"
		,	"15" => "%%%--voice_body--%%%"
		,	"16" => "%%%--voice_name--%%%"
		,	"17" => "%%%--voice_point_num--%%%"
		,	"18" => "%%%--voice_point_repeat--%%%"
		,	"19" => "%%%--voice_date--%%%"
		,	"20" => "%%%--voice_post_url--%%%"
		,	"27" => "%%%--voice_point_star--%%%"
		);
		$temp_repl_aft = Array
		(	"13" => $vcnt		# "%%%--voice_count--%%%"
		,	"14" => $onedat[ 'impre_title' ]		# "%%%--voice_title--%%%"
		,	"15" => $onedat[ 'impre_content' ]		# "%%%--voice_body--%%%"
		,	"16" => $onedat[ 'guest_name' ]		# "%%%--voice_name--%%%"
		,	"17" => $onedat[ 'impre_point' ]		# "%%%--voice_point_num--%%%"
		,	"18" => $voice_point_repeat		# "%%%--voice_point_repeat--%%%"
		,	"19" => Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) )		# "%%%--voice_date--%%%"
		,	"20" => $dual_domain_dir."/review_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--voice_post_url--%%%"
		,	"27" => $voice_point_star		# "%%%--voice_point_star--%%%"
		);
		$voice_list_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
		
		if ( $vcnt <= 5 )
		{	$voice_repeats_5 .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
		}
		
	}
}


$voice_post_url = $dual_domain_dir."/review_post.html?girl=".$gbdat[ 'photo_key' ];
$voice_list_url = $dual_domain_dir."/review.html?girl=".$gbdat[ 'photo_key' ];
if ( Count( $webData->impre ) == 0 )
{	$voice_list_url = $dual_domain_dir."/review.html";
}


$if_no_smoking_icon = "";
if ( $gbdat[ 'smoking' ] == 2 )
{	$if_no_smoking_icon = $cmptd[ 19 ];
}


$if_no_tatoo_icon = "";
if ( $gbdat[ 'tatoo' ] == 2 )
{	$if_no_tatoo_icon = $cmptd[ 20 ];
}

$dressup_link = "";
if ( isset( $cmptd[ 21 ] ) )
{	
	if ( $dressup_exists == 1 )
	{	
		$repl_bfr_ary = Array
		(	"0" => "%%%--girldat_girl_value--%%%"
		#,	"1" => "%%%--default_path--%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $gbdat[ 'photo_key' ]		# "%%%--girldat_girl_value--%%%"
		#,	"1" => $default_path		# "%%%--default_path--%%%"
		);
		$dressup_link = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 21 ] );
		
		
	}
}

$course_deal_repeats = "";
if ( (Count( $courseData ) > 1)  &&  isset( $cmptd[ 27 ] )  &&  isset( $cmptd[ 28 ] ) )
{	
	foreach ( $courseData as $cid => $onecd )
	{	
		$repl_bfr_ary = Array
		(	"1" => "%%%--one_course_order--%%%"
		,	"2" => "%%%--one_course_name--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => $onecd[ 'order_number' ]		# "%%%--one_course_order--%%%"
		,	"2" => $onecd[ 'course_name' ]		# "%%%--one_course_name--%%%"
		);
		
		if ( (isset( $courseDealing[ $cid ] ))  ||  ( Count( $courseDealing ) == 0  &&  $onecd[ 'order_number' ] == "1" ) )
		{	$course_deal_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 27 ] );
		} else
		{	$course_deal_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 28 ] );
		}
		
	}
}

# hime channel
$hime_channel_iframe = "";
#if ( isset( $cmptd[ 31 ] ) )
$nowymdh = (int)Date( "YmdH" );
if ( isset( $cmptd[ 31 ] ) )
{	
	if ( (isset( $_REQUEST[ 'himechanneltest' ] )  &&  $_REQUEST[ 'himechanneltest' ] == "himechannel")  ||  $nowymdh >= 2020070112 )
	#if ( (isset( $_REQUEST[ 'himechanneltest' ] )  &&  $_REQUEST[ 'himechanneltest' ] == "himechannel")  ||  $nowymdh >= 2020063012 )
	{	
		if ( isset( $gbdat[ 'hime_channel' ] )  &&  $gbdat[ 'hime_channel' ] != "" )
		{	
			$repl_bfr_ary = Array
			(	"1" => "%%%--girl_hime_channel_id--%%%"
			,	"2" => "%%%--shop_hime_channel_id--%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $gbdat[ 'hime_channel' ]		# "%%%--hime_channel_gid--%%%"
			,	"2" => $shop_data[ 'hc_sid' ]		# "%%%--shop_hime_channel_id--%%%"
			);
			$hime_channel_iframe = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 31 ] );
			
		}
	}
}


# %%%--e_yoyaku_banner--%%%
$e_yoyaku_banner = "";
if ( isset( $cmptd[ 32 ] ) )
{	
	if ( isset( $gbdat[ 'e_yoyaku' ] )  &&  $gbdat[ 'e_yoyaku' ] != "" )
	{	
		$repl_bfr_ary = Array
		(	"1" => "%%%--girl_e_yoyaku_id--%%%"
		,	"2" => "%%%--shop_e_yoyaku_id--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => $gbdat[ 'e_yoyaku' ]		# "%%%--hime_channel_gid--%%%"
		,	"2" => $shop_data[ 'ey_sid' ]		# "%%%--shop_hime_channel_id--%%%"
		);
		$e_yoyaku_banner = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 32 ] );
		
	}
}


# %%%--miss_ekichika_banner--%%%
$miss_ekichika_banner = "";
if ( $miss_ekichika != ""  &&  isset( $cmptd[ 37 ] ) )
{	
	$repl_bfr_ary = Array
	(	"1" => "%%%--miss_ekichika_id--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => $miss_ekichika		# "%%%--miss_ekichika_id--%%%"
	);
	$miss_ekichika_banner = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 37 ] );
	
}

$recommendation_girl_part = "";

if ( Count( $webData->sorg ) > 0 )
{	$cmptd[ 0 ] = $webData->replaceShopOriginalSelect( $cmptd[ 0 ] , $girl_id );
}

$mainpart_repl_bfr = Array
(	 "0" => "%%%--girldat_catch_copy--%%%"
,	 "1" => "%%%--girldat_name--%%%"
,	 "2" => "%%%--girldat_age--%%%"
,	 "3" => "%%%--girldat_size_tall--%%%"
,	 "4" => "%%%--girldat_size_bust--%%%"
,	 "5" => "%%%--girldat_size_cup--%%%"
,	 "6" => "%%%--girldat_size_waist--%%%"
,	 "7" => "%%%--girldat_size_hip--%%%"
,	 "8" => "%%%--girldat_main_photo--%%%"
,	 "9" => "%%%--girl_photo_list_part--%%%"
,	"10" => "%%%--girl_if_movie_part--%%%"
,	"11" => "%%%--girl_if_diary_part--%%%"
,	"12" => "%%%--girl_enquete_list_part--%%%"
,	"13" => "%%%--girldat_shop_comment--%%%"
,	"14" => "%%%--girl_sche_date_part--%%%"
,	"15" => "%%%--girl_sche_value_part--%%%"
,	"16" => "%%%--recommendation_girl_part--%%%"
,	"17" => "%%%--schedule_girl_part--%%%"
,	"18" => "%%%--girldat_girl_message--%%%"
,	"19" => "%%%--girl_type_icon_list--%%%"
,	"20" => "%%%--girl_next_sche_word--%%%"
,	"21" => "%%%--girl_basic_play_icon--%%%"
,	"22" => "%%%--girl_paid_option_icon--%%%"
,	"23" => "%%%--girldat_message--%%%"
,	"24" => "%%%--voice_list_repeats--%%%"
,	"25" => "%%%--girl_discount_text--%%%"
,	"28" => "%%%--girl_photo_count--%%%"
,	"29" => "%%%--girldat_vote_code--%%%"
,	"30" => "%%%--if_costume_photo_part--%%%"

,	"32" => "%%%--gasping_voice_list_part--%%%"
,	"33" => "%%%--gasping_voice_stop_btn--%%%"

,	"35" => "%%%--if_shop_comment2--%%%"
,	"36" => "%%%--lecture_comment--%%%"
,	"38" => "%%%--customer_comment--%%%"
,	"39" => "%%%--if_customer_add--%%%"

,	"40" => "%%%--voice_post_url--%%%"
,	"41" => "%%%--voice_list_url--%%%"
,	"42" => "%%%--voice_repeats_5--%%%"

,	"47" => "%%%--if_hygiene_date--%%%"
,	"48" => "%%%--girldat_gauge_repeats--%%%"

,	"50" => "%%%--girldat_key_id--%%%"
,	"51" => "%%%--if_no_smoking_icon--%%%"
,	"52" => "%%%--if_no_tatoo_icon--%%%"
,	"55" => "%%%--gravure_part--%%%"
,	"56" => "%%%--dressup_link--%%%"
,	"59" => "%%%--course_deal_repeats--%%%"

,	"61" => "%%%--smoking_param_value--%%%"
,	"62" => "%%%--smoking_param_name--%%%"
,	"63" => "%%%--tatoo_param_value--%%%"
,	"64" => "%%%--tatoo_param_name--%%%"

,	"65" => "%%%--smoking_p2021_value--%%%"
,	"66" => "%%%--smoking_p2021_name--%%%"

,	"68" => "%%%--hime_channel_iframe--%%%"
,	"69" => "%%%--e_yoyaku_banner--%%%"
,	"70" => "%%%--miss_ekichika_banner--%%%"

,	"81" => "%%%--girldat_mk_age--%%%"
,	"82" => "%%%--girldat_ks_age--%%%"
,	"83" => "%%%--girldat_mk_ks_age--%%%"

,	"90" => "%%%--reserve_link_url--%%%"
,	"91" => "%%%--if_schedule_s_on--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
,	 "2" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
,	 "3" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
,	 "4" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
,	 "5" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
,	 "6" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
,	 "7" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
,	 "8" => $def_photo		# "%%%--girldat_main_photo--%%%"
,	 "9" => $girl_photo_list_part		# "%%%--girl_photo_list_part--%%%"
,	"10" => $girl_if_movie_part		# "%%%--girl_if_movie_part--%%%"
,	"11" => $girl_if_diary_part		# "%%%--girl_if_diary_part--%%%"
,	"12" => $girl_enquete_list_part		# "%%%--girl_enquete_list_part--%%%"
,	"13" => nl2br( $convert_comment )		# "%%%--girldat_shop_comment--%%%"
#,	"13" => $gbdat[ 'comment' ]		# "%%%--girldat_shop_comment--%%%"
,	"14" => $girl_sche_date_part		# "%%%--girl_sche_date_part--%%%"
,	"15" => $girl_sche_value_part		# "%%%--girl_sche_value_part--%%%"
,	"16" => $recommendation_girl_part		# "%%%--recommendation_girl_part--%%%"
,	"17" => $schedule_girl_part		# "%%%--schedule_girl_part--%%%"
,	"18" => nl2br( $convert_message )		# "%%%--girldat_girl_message--%%%"
#,	"18" => $gbdat[ 'message' ]		# "%%%--girldat_girl_message--%%%"
,	"19" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
,	"20" => $girl_next_sche_word		# "%%%--girl_next_sche_word--%%%"
,	"21" => $girl_basic_play_icon		# "%%%--girl_basic_play_icon--%%%"
,	"22" => $girl_paid_option_icon		# "%%%--girl_paid_option_icon--%%%"
,	"23" => $gbdat[ 'message' ]		# "%%%--girldat_message--%%%"
,	"24" => $voice_list_repeats		# "%%%--voice_list_repeats--%%%"
,	"25" => $girl_discount_text_main		# "%%%--girl_discount_text--%%%"
,	"28" => $pcnt		# "%%%--girl_photo_count--%%%"
,	"29" => $gbdat[ 'photo_key' ]		# "%%%--girldat_vote_code--%%%"
,	"30" => $if_costume_photo_part		# "%%%--if_costume_photo_part--%%%"

,	"32" => $gasping_voice_list_part		# "%%%--gasping_voice_list_part--%%%"
,	"33" => $gasping_voice_stop_btn		# "%%%--gasping_voice_stop_btn--%%%"

,	"35" => $additional_comment		# "%%%--if_shop_comment2--%%%"
,	"36" => $lecture_comment		# "%%%--lecture_comment--%%%"
,	"38" => $customer_comment		# "%%%--customer_comment--%%%"
,	"39" => $customer_add		# "%%%--if_customer_add--%%%"

,	"40" => $voice_post_url		# "%%%--voice_post_url--%%%"
,	"41" => $voice_list_url		# "%%%--voice_list_url--%%%"
,	"42" => $voice_repeats_5		# "%%%--voice_repeats_5--%%%"

,	"47" => $if_hygiene_date		# "%%%--if_hygiene_date--%%%"
,	"48" => $girldat_gauge_repeats		# "%%%--girldat_gauge_repeats--%%%"

,	"50" => $gbdat[ 'photo_key' ]		# "%%%--girldat_key_id--%%%"
,	"51" => $if_no_smoking_icon		# "%%%--if_no_smoking_icon--%%%"
,	"52" => $if_no_tatoo_icon		# "%%%--if_no_tatoo_icon--%%%"
,	"55" => $gravure_part		# "%%%--gravure_part--%%%"
,	"56" => $dressup_link		# "%%%--dressup_link--%%%"
,	"59" => $course_deal_repeats		# "%%%--course_deal_repeats--%%%"

,	"61" => $gic_tbc_c		# "%%%--smoking_param_value--%%%"
,	"62" => $gic_tbc_n		# "%%%--smoking_param_name--%%%"
,	"63" => $gic_tto_c		# "%%%--tatoo_param_value--%%%"
,	"64" => $gic_tto_n		# "%%%--tatoo_param_name--%%%"

,	"65" => $gic_tb2021_c		# "%%%--smoking_p2021_value--%%%"
,	"66" => $gic_tb2021_n		# "%%%--smoking_p2021_name--%%%"

,	"68" => $hime_channel_iframe		# "%%%--hime_channel_frame--%%%"
,	"69" => $e_yoyaku_banner		# "%%%--e_yoyaku_banner--%%%"
,	"70" => $miss_ekichika_banner		# "%%%--miss_ekichika_banner--%%%"

,	"81" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
,	"82" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
,	"83" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"

,	"90" => $dual_domain_dir."/reserve/cast/".$gbdat[ 'photo_key' ]."/"		# "%%%--reserve_link_url--%%%"
,	"91" => $if_schedule_s_on		# "%%%--if_schedule_s_on--%%%"
);


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>
