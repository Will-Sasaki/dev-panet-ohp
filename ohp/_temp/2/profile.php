<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
# ÉfÉUÉCÉìÉeÉìÉvÉåÅ[Ég
#$ContentsMainPart_temp = $pfhtml[ $htmlFreePageCode ][ '2' ];
#include( "/drd/_temp/2/_temp/".$htmlFreePageCode.".php" );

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

	#if ( $_SERVER[ 'HTTPS' ] == "on" )
	#{	$httpst = "https://";
	#} else
	#{
		$httpst = "http://";
	#}


# ñ{ì˙îªíËÅ`ÇPèTä‘ï™ÇÃì˙ïtget
$this_week = $webData->getScheDateArray();
# èjì˙îªíË
$holidays = get_holidays_this_month( SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 ),SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 ),SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 ) , SubStr( $this_week[ 6 ][ 0 ] , 0 , 4 ),SubStr( $this_week[ 6 ][ 0 ] , 5 , 2 ),SubStr( $this_week[ 6 ][ 0 ] , 8 , 2 ) );

#if ( isset( $_REQUEST[ 'girl' ] ) )
if ( isset( $_REQUEST[ 'girl' ] )  &&  is_string( $_REQUEST[ 'girl' ] )  &&  preg_match( "/^[a-z0-9]{8}$/" , $_REQUEST[ 'girl' ] ) )
{	
	# ï\é¶ópÉfÅ[É^Ç…ÉRÉìÉoÅ[ÉgÇ∑ÇÈcast
	$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl' ] ) );
} else
{	header( "Location: cast.html" );
		exit;
	
}


# èoãŒ(ëSàı)
$webData->getScheGirlList();
# êVêlëSàı
$webData->getNewfaceList( $shop_data[ 'newface' ] );

# ñ{ì˙îªíËÅ`ÇPèTä‘ï™ÇÃì˙ïtget
$this_week = $webData->getScheDateArray();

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
	$weekSche = $webData->getWeekScheduleOne( $girl_id , $this_week );
	
}

# ÉvÉåÉCèÓïÒ
$webData->getGirlPlayInfo( Array( $girl_id ) );

# ÉNÉ`ÉRÉ~
$webData->getGirlImpression( $girl_id , 0 , 0  );

# ìÆâÊ
$webData->girlMovieCodeMake( Array( $girl_id ) , Array( 'size' => 3 ) );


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

# ÉOÉãÅ[ÉvìXï‹
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}

$shop_ns = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopNoOHP" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$shop_ns[ $data[ 'shop_ns' ] ] = $data;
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
			$gplp_repl_bfr = Array
			(	 "0" => "%%%--girl_photo_filename--%%%"
			,	 "1" => "%%%--girl_photo_file_path--%%%"
			,	 "2" => "%%%--girldat_name--%%%"
			,	 "3" => "%%%--girl_photo_num--%%%"
			);
			$gplp_repl_aft = Array
			(	 "0" => $onename.".jpg"		# "%%%--girl_photo_filename--%%%"
			,	 "1" => $photo_url_base.$gbdat[ 'photo_key' ]."/".$onename.".jpg"		# "%%%--girl_photo_file_path--%%%"
			,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			,	 "3" => $pcnt		# "%%%--girl_photo_num--%%%"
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
if ( isset( $gcdat[ 'movie' ] ) )
{	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_fmovie_id--%%%"
	,	 "1" => "%%%--purelovers_sid--%%%"
	,	 "2" => "%%%--girldat_name--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $gbdat[ 'movie_code' ]
	,	 "1" => $shop_data[ 'pl_sid' ]		# "%%%--purelovers_sid--%%%"
	,	 "2" => $gbdat[ 'name' ]
	);
	$girl_if_movie_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
	
}

$girl_if_diary_part = "";
#if ( $gbdat[ 'blog_link' ] == "1"  &&  $gbdat[ 'blog_mb' ] != "" )
if ( $gbdat[ 'blog_link' ] == "1" )
{	
	if ( $shop_data[ 'fj_sid' ] != ""  &&  $gbdat[ 'fuzoku_japan' ] != "" )
	{	$fj_blog_url = "https://fuzoku.jp/".$shop_data[ 'fj_sid' ]."/girl/".$gbdat[ 'fuzoku_japan' ]."/girlsdiary/?FJ=official";
#	} else if ( $shop_data[ 'fj_sid' ] != "" )
#	{	$fj_blog_url = "https://fuzoku.jp/".$shop_data[ 'fj_sid' ]."/girlsdiary/?FJ=official";
	} else
	{	$fj_blog_url = "";
	}
	
	$dom_ary = explode( "." ,  $shop_data[ 'shop_domain' ] );
	if ( Count( $dom_ary ) == 3 )
	{	$diary_iframe_url = "https://pd-".$shop_data[ 'shop_domain' ]."/prof/".$gbdat[ 'photo_key' ]."/";
	} else
	{	$diary_iframe_url = "https://pd.".$shop_data[ 'shop_domain' ]."/prof/".$gbdat[ 'photo_key' ]."/";
	}
	$diary_page_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
	
	$gidp_repl_bfr = Array
	(	 "0" => "%%%--girldat_name--%%%"
	,	 "1" => "%%%--girldat_blog_mb--%%%"
	,	 "2" => "%%%--girldat_blog_pc--%%%"
	,	 "3" => "%%%--girldat_blog_sp--%%%"
	,	 "4" => "%%%--girldat_blog_fj--%%%"
	,	"10" => "%%%--diary_iframe_url--%%%"
	,	"11" => "%%%--diary_page_url--%%%"
	);
	
	
	#if ( $_SERVER[ 'HTTPS' ] == "on" )
	$gidp_repl_aft = Array
	(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
	,	 "2" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
	,	 "3" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_sp' ] )		# "%%%--girldat_blog_sp--%%%"
	,	 "4" => $fj_blog_url		# "%%%--girldat_blog_fj--%%%"
	,	"10" => $diary_iframe_url		# "%%%--diary_iframe_url--%%%"
	,	"11" => $diary_page_url		# "%%%--diary_page_url--%%%"
	);
	
	
	
	$girl_if_diary_part = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 3 ] );
	
	if ( isset( $cmptd[ 13 ] ) )
	{	$ContentsSideAdditional = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 13 ] );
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
$sr_chk_s = "";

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
	
	$gsdp_repl_bfr = Array
	(	 "0" => "%%%--target_class--%%%"
	,	 "1" => "%%%--target_month--%%%"
	,	 "2" => "%%%--target_day--%%%"
	,	 "3" => "%%%--target_weekday--%%%"
	);
	$gsdp_repl_aft = Array
	(	 "0" => $liclass		# "%%%--target_class--%%%"
	,	 "1" => (int)SubStr( $odat[ 0 ] , 5 , 2 )		# "%%%--target_month--%%%"
	,	 "2" => (int)SubStr( $odat[ 0 ] , 8 , 2 )		# "%%%--target_day--%%%"
	,	 "3" => $weekday_arr[ $odat[ 1 ] ]		# "%%%--target_weekday--%%%"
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
			} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
			{	$sctime .= "23:59";
			} else if ( $scdat[ 'ed_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			
		}
		
		if ( $schkc >= $rsv_from  &&  ( !isset( $scdat[ 'other_sche' ] )  ||  $scdat[ 'other_sche' ] == 0  ||  $scdat[ 'other_sche' ] == "" ) )
		{	if ( $schkc <= $rsv_till )
			{	$sr_chk_s = "ok";
			}
		}
		
		if ( $wdkey == 0 )
		{	
			$girl_next_sche_word = "ñ{ì˙èoãŒ ".$sctime;
		} else if ( $girl_next_sche_word == "" )
		{	$girl_next_sche_word = "éüâÒ ".SubStr( $odat[ 0 ] , 5 , 2 )."/".SubStr( $odat[ 0 ] , 8 , 2 )." ".$sctime;
		}
		
		$other_shop_id = 0;
		if ( isset( $scdat[ 'other_shop' ] ) )
		{	$other_shop_id = $scdat[ 'other_shop' ];
		}
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] )  ||  isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 26 ] ) )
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
				if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
				} else
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				}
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
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 26 ] );
		}
		
	} else
	{	$sctime = "&nbsp;";
	}
	
	
	$gsvp_repl_bfr = Array
	(	 "0" => "%%%--girl_sche_value--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	);
	$gsvp_repl_aft = Array
	(	 "0" => $sctime		# "%%%--girl_sche_value--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	);
	
	$girl_sche_value_part .= Str_Replace( $gsvp_repl_bfr , $gsvp_repl_aft , $cmptd[ 6 ] );
	
	
	$schkc++;
}

if ( $girl_next_sche_word == "" )
{	
	$girl_next_sche_word = "óvìdòbämîF";
}

$reserve_link_btn = "";
if ( isset( $cmptd[ 46 ] ) )
{	$reserve_link_btn = Str_Replace( "%%%--reserve_link_url--%%%" , $dual_domain_dir."/reserve/cast/".$gbdat[ 'photo_key' ]."/" , $cmptd[ 46 ] );
}
$if_schedule_s_on = "";
if ( $sr_chk_s == "ok" )
{	
	#	if ( $_SERVER[ "REMOTE_ADDR" ] == "42.148.143.159" )
	#	{
	$if_schedule_s_on = $reserve_link_btn;
	#	}
}



if ( !isset( $gbdat[ 'icon' ] ) )
{	$gbdat[ 'icon' ] = Array();
}
if ( !isset( $cmptd[ 12 ] ) )
{	$cmptd[ 12 ] = "";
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
		
		$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 12 ] );
		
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
if ( !isset( $cmptd[ 14 ] ) )
{	$cmptd[ 14 ] = "";
}
$girl_basic_play_icon = "";
$max_i = Count( $shopPlayInfo[ 0 ] );
$l = 0;
for ( $i = 0;  $i < $max_i;  $i++ )
{	$onep = $shopPlayInfo[ 0 ][ $i ];
	if ( isset( $gbdat[ 'gpi' ][ 0 ][ $onep[ 'play_code' ] ][ $onep[ 'order_number' ] ] ) )
	{	$img_switch = "on";
	} else
	{	$img_switch = "off";
	}
	$play_icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/basic_play/bp".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch.".png";
	
	$tmp_icn_bfr = Array
	(	 "0" => "%%%--girldat_play_icon--%%%"
	,	 "1" => "%%%--girldat_play_name--%%%"
	,	 "2" => "%%%--play_code_number--%%%"
	,	 "3" => "%%%--girldat_play_ok--%%%"
	);
	$tmp_icn_aft = Array
	(	 "0" => $play_icon_fn		# "%%%--girldat_play_icon--%%%"
	,	 "1" => $onep[ 'play_name' ]		# "%%%--girldat_play_name--%%%"
	,	 "2" => "bp".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]		# "%%%--play_code_number--%%%"
	,	 "3" => $img_switch	#"%%%--girldat_play_ok--%%%"
	);
	$girl_basic_play_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 14 ] );
	
}

# optionÉvÉåÉC
if ( !isset( $cmptd[ 15 ] ) )
{	$cmptd[ 15 ] = "";
}
$girl_paid_option_icon = "";
$max_i = Count( $shopPlayInfo[ 1 ] );
for ( $i = 0;  $i < $max_i;  $i++ )
{	$onep = $shopPlayInfo[ 1 ][ $i ];
	if ( isset( $gbdat[ 'gpi' ][ 1 ][ $onep[ 'play_code' ] ][ $onep[ 'order_number' ] ] ) )
	{	$img_switch = "on";
	} else
	{	$img_switch = "off";
	}
	$play_icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/paid_option/po".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch.".png";
	
	$tmp_icn_bfr = Array
	(	 "0" => "%%%--girldat_play_icon--%%%"
	,	 "1" => "%%%--girldat_play_name--%%%"
	,	 "2" => "%%%--play_code_number--%%%"
	,	 "3" => "%%%--girldat_play_ok--%%%"
	);
	$tmp_icn_aft = Array
	(	 "0" => $play_icon_fn		# "%%%--girldat_play_icon--%%%"
	,	 "1" => $onep[ 'play_name' ]		# "%%%--girldat_play_name--%%%"
	,	 "2" => "po".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]		# "%%%--play_code_number--%%%"
	,	 "3" => $img_switch	#"%%%--girldat_play_ok--%%%"
	);
	$girl_paid_option_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 15 ] );
	
}


$girl_discount_text_main = "";
if ( isset( $cmptd[ 16 ] ) )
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
		$girl_discount_text_main = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 16 ] );
		
	}
}


	# voice
	$gasping_voice_list_part = "";
	if ( isset( $cmptd[ 36 ] ) )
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
				
				$gasping_voice_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 36 ] );
			}
		}
		
	}
	
	$gasping_voice_stop_btn = "";
	if ( isset( $cmptd[ 37 ] ) )
	{	
		if ( $gasping_voice_list_part != "" )
		{	
			$gasping_voice_stop_btn = $cmptd[ 37 ];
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


# ê´ïaåüç∏ì˙
$if_hygiene_date = "";
if ( $gbdat[ 'hygiene_date' ] != ""  &&  isset( $cmptd[ 44 ] ) )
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
		$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 44 ] );
	}
	
}



#### ÉIÉXÉXÉÅèóÇÃéq

$recommendation_girl_part = "";
foreach ( $near_list as $oneid )
{	$ngbdat = $webData->girl_data[ $oneid ];
	$tmp_ic_html = "";
	$ic = 0;
	#foreach ( $webData->icon_name as $oneic => $iname )
	#{
	foreach ( $webData->icon_list as $oneic )
	{	$iname = $webData->icon_name[ $oneic ];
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
	
	$other_shop_id = "";
	$nextsche_code = "2";
	$girldat_today_sche_code = "3";
	$girldat_today_sche_value = "";
	if ( in_array( $oneid , $webData->sche_on ) )
	{	$scdate = "ñ{ì˙èoãŒ&nbsp;";
		$nextsche_code = "1";
		
		$tt = $webData->schedule[ $oneid ];
		$sctime = "";
		if ( $tt[ 'st_h' ] == "77" )
		{	$sctime .= "ì˙ÇÃèo";
		} else
		{	$sctime .= Str_pad( $tt[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		$sctime .= "Å`";
		if ( $tt[ 'ed_h' ] == "88" )
		{	$sctime .= "LAST&nbsp;";
		} else if ( $tt[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
		{	$sctime .= "23:59";
		} else if ( $tt[ 'ed_h' ] == "0" )
		{	$sctime .= "24:".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$sctime .= Str_pad( $tt[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		
		#if ( isset( $tt[ 'other_shop' ] )  &&  $tt[ 'other_shop' ] != ""  &&  isset( $group_shop_list[ $tt[ 'other_shop' ] ] ) )
		if ( isset( $tt[ 'other_shop' ] )  &&  $tt[ 'other_shop' ] != ""  &&  (isset( $group_shop_list[ $tt[ 'other_shop' ] ] )  ||  isset( $shop_ns[ $tt[ 'other_shop' ] ] )) )
		{	$other_shop_id = $tt[ 'other_shop' ];
			
			$girldat_today_sche_code = "2";
			if ( isset( $cmptd[ 30 ] ) )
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
				
				if ( isset( $group_shop_list[ $tt[ 'other_shop' ] ] ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
					if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
					{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
					} else
					{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
					}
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
				
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 30 ] );
				
			}
			
		} else
		{	$girldat_today_sche_code = "1";
			if ( isset( $cmptd[ 29 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"0" => "%%%--today_sche_time--%%%"
				,	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"0" => $sctime		# "%%%--today_sche_time--%%%"
				,	"1" => "/profile.html?girl=".$ngbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 29 ] );
				
			}
			
			
		}
		
	} else
	{	
		if ( isset( $ngbdat[ 'next_sche' ] ) )
		{	$scdate = "éüâÒ ".Str_Replace( "-" , "åé" , SubStr( $ngbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."ì˙&nbsp;";
			$tt = $ngbdat[ 'next_sche' ][ 1 ];
			$sctime = "";
			if ( $tt[ 0 ] == "77" )
			{	$sctime .= "ì˙ÇÃèo";
			} else
			{	$sctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "Å`";
			if ( $tt[ 2 ] == "88" )
			{	$sctime .= "LAST&nbsp;";
			} else if ( $tt[ 2 ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
			{	$sctime .= "23:59";
			} else if ( $tt[ 2 ] == "0" )
			{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
			}
			
			if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] )  ||  isset( $shop_ns[ $tt[ 4 ] ] )) )
			{	$other_shop_id = $tt[ 4 ];
			}
			
		} else
		{	$scdate = "";
			$sctime = "óvìdòbämîF";
		}
		
		$girldat_today_sche_code = "3";
		if ( isset( $cmptd[ 31 ] ) )
		{	
			$temp_repl_bfr = Array
			(	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"1" => "/profile.html?girl=".$ngbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 31 ] );
			
		}
		
	}
	
	$if_other_shop_sche = "";
	if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] )  ||  isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 27 ] ) )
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
			if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
			} else
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
			}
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
		
		$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 27 ] );
	}
	
	# girl_discount_text
	$girl_discount_text = "";
	if ( isset( $cmptd[ 24 ] ) )
	{	if ( $ngbdat[ 'discount_flag' ] == "1" )
		{	$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_discount_text--%%%"
			,	 "1" => "%%%--girldat_name--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $ngbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
			,	 "1" => $ngbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			);
			$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 24 ] );
		}
	}
	
	
	$rgp_repl_bfr = Array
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
	,	"11" => "%%%--girldat_next_sche_code--%%%"
	,	"12" => "%%%--girldat_next_sche_value--%%%"
	,	"13" => "%%%--girl_discount_text--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	,	"21" => "%%%--girldat_today_sche_code--%%%"
	,	"22" => "%%%--girldat_today_sche_value--%%%"
	);
	$rgp_repl_aft = Array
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
	,	"11" => $nextsche_code		# "%%%--girldat_next_sche_code--%%%"
	,	"12" => "<span class=\"schedule_text_a\">".$scdate."</span>"."<span class=\"schedule_text_b\">".$sctime."</span>"		# "%%%--girldat_next_sche_value--%%%"
	,	"13" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
	);
	
	#$recommendation_girl_part .= Str_Replace( $rgp_repl_bfr , $rgp_repl_aft , $cmptd[ 7 ] );
	$girl_part_temp1 = Str_Replace( $rgp_repl_bfr , $rgp_repl_aft , $cmptd[ 7 ] );
	
	if ( Count( $webData->sorg ) > 0 )
	{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
	}
	$recommendation_girl_part .= $girl_part_temp1;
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
			
			$tmp_ic_html .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 10 ] );
			
			if ( $ic == $shop_data[ 'g_type_cnt' ] )
			{		break 1;
			}
		}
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
			
			$tmp_ic_html .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 10 ] );
			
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
		
		$girl_if_newface = Str_Replace( $sgnf_bfr , $sgnf_aft , $cmptd[ 11 ] );
	} else
	{	$girl_if_newface = "";
	}
	
	$scdat = $webData->schedule[ $oneid ];
	if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
	{	$sctime = "ñ¢íË";
		
	} else
	{	$sctime = "";
		if ( $scdat[ 'st_h' ] == "77" )
		{	$sctime .= "ì˙ÇÃèo";
		} else
		{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		$sctime .= "Å`";
		if ( $scdat[ 'ed_h' ] == "88" )
		{	$sctime .= "LAST&nbsp;";
		} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
		{	$sctime .= "23:59";
		} else if ( $scdat[ 'ed_h' ] == "0" )
		{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
	}
	
	$other_shop_id = 0;
	if ( isset( $scdat[ 'other_shop' ] ) )
	{	$other_shop_id = $scdat[ 'other_shop' ];
	}
	$if_other_shop_sche = "";
	$girldat_today_sche_code = "3";
	$girldat_today_sche_value = "";
	if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] )  ||  isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 28 ] ) )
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
			if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
			} else
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
			}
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
		$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 28 ] );
		
		$girldat_today_sche_code = "2";
		if ( isset( $cmptd[ 33 ] ) )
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
				if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
				} else
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				}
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
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 33 ] );
			
		}
		
	} else
	{	
		$girldat_today_sche_code = "1";
		if ( isset( $cmptd[ 32 ] ) )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--today_sche_time--%%%"
			,	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $sctime		# "%%%--today_sche_time--%%%"
			,	"1" => "/profile.html?girl=".$ngbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 32 ] );
			
		}
	}
	
	# girl_discount_text
	$girl_discount_text = "";
	if ( isset( $cmptd[ 25 ] ) )
	{	if ( $ngbdat[ 'discount_flag' ] == "1" )
		{	$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_discount_text--%%%"
			,	 "1" => "%%%--girldat_name--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $ngbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
			,	 "1" => $ngbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			);
			$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
		}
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
	,	"18" => "%%%--if_other_shop_sche--%%%"
	,	"21" => "%%%--girldat_today_sche_code--%%%"
	,	"22" => "%%%--girldat_today_sche_value--%%%"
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
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
	);
	
	#$schedule_girl_part .= Str_Replace( $sgp_repl_bfr , $sgp_repl_aft , $cmptd[ 9 ] );
	$girl_part_temp1 = Str_Replace( $sgp_repl_bfr , $sgp_repl_aft , $cmptd[ 9 ] );
		
	if ( Count( $webData->sorg ) > 0 )
	{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
	}
	$schedule_girl_part .= $girl_part_temp1;
}

# ÉRÉXÉ`ÉÖÅ[ÉÄíÖópé ÉÅ
$if_costume_photo_part = "";
if ( Count( $cgp_list ) > 0  &&  isset( $cmptd[ 19 ] )  &&  isset( $cmptd[ 20 ] ) )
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
				$costume_girl_photo_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 20 ] );
				
			}
			
			
			
			
		}
	}
	
	if ( $cgp_cnt > 0 )
	{	
		$if_costume_photo_part = Str_Replace( "%%%--costume_girl_photo_list--%%%" , $costume_girl_photo_list , $cmptd[ 19 ] );
		
	}
	
}




if ( Trim( $gbdat[ 'comment_deco' ] ) != ""  &&  Strip_tags( base64_decode( $gbdat[ 'comment_deco' ] ) ) != "" )
{	$convert_comment = base64_decode( $gbdat[ 'comment_deco' ] );
} else
{	$convert_comment = $gbdat[ 'comment' ];
}

if ( isset( $gbdat[ 'comment_add' ] )  &&  Trim( $gbdat[ 'comment_add' ] ) != ""  &&  isset( $cmptd[ 39 ] ) )
{	$additional_comment = Str_Replace( "%%%--shop_comment2--%%%" , $gbdat[ 'comment_add' ] , $cmptd[ 39 ] );
} else
{	$additional_comment = "";
}


if ( isset( $gbdat[ 'comment_lecture' ] )  &&  Trim( $gbdat[ 'comment_lecture' ] ) != ""  &&  isset( $cmptd[ 41 ] ) )
{	$lecture_comment = Str_Replace( "%%%--comment_lecture--%%%" , $gbdat[ 'comment_lecture' ] , $cmptd[ 41 ] );
} else
{	$lecture_comment = "";
}


if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != ""  &&  isset( $cmptd[ 42 ] ) )
{	$customer_comment = Str_Replace( "%%%--customer_comment--%%%" , Str_Replace( "\r" , "<br>" , Strip_tags( $gbdat[ 'customer_comment' ] ) ) , $cmptd[ 42 ] );
} else
{	$customer_comment = "";
}

if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != ""  &&  isset( $cmptd[ 43 ] ) )
{	$customer_add = Str_Replace( "%%%--customer_add--%%%" , Str_Replace( "\r" , "<br>" , Strip_tags( $gbdat[ 'customer_add' ] ) ) , $cmptd[ 43 ] );
} else
{	$customer_add = "";
}


if ( Trim( $gbdat[ 'message_deco' ] ) != ""  &&  Strip_tags( base64_decode( $gbdat[ 'message_deco' ] ) ) != "" )
{	$convert_message = base64_decode( $gbdat[ 'message_deco' ] );
} else
{	$convert_message = $gbdat[ 'message' ];
}


$voice_list_repeats = "";
if ( isset( $cmptd[ 17 ] ) )
{	$vcnt = 0;
	foreach ( $webData->impre as $onedat )
	{	$vcnt++;
		
		if ( !isset( $cmptd[ 18 ] )  ||  $cmptd[ 18 ] = "Åö" )
		{	$cmptd[ 18 ] = "Åö";
		}
		
		$voice_title = $onedat[ 'impre_title' ];
		$voice_body = $onedat[ 'impre_content' ];
		$voice_name = $onedat[ 'guest_name' ];
		$voice_date = Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) );
		$voice_point_num = $onedat[ 'impre_point' ];
		$voice_point_repeat = "";
		for ( $i = 1;  $i <= $voice_point_num;  $i++ )
		{	$voice_point_repeat .= $cmptd[ 18 ];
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
		);
		$temp_repl_aft = Array
		(	"13" => $vcnt		# "%%%--voice_count--%%%"
		,	"14" => $onedat[ 'impre_title' ]		# "%%%--voice_title--%%%"
		,	"15" => $onedat[ 'impre_content' ]		# "%%%--voice_body--%%%"
		,	"16" => $onedat[ 'guest_name' ]		# "%%%--voice_name--%%%"
		,	"17" => $onedat[ 'impre_point' ]		# "%%%--voice_point_num--%%%"
		,	"18" => $voice_point_repeat		# "%%%--voice_point_repeat--%%%"
		,	"19" => Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) )		# "%%%--voice_date--%%%"
		,	"20" => "voice_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--voice_post_url--%%%"
		);
		$voice_list_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 17 ] );
		
		
		
	}
}


$voice_post_url = "voice_post.html?girl=".$gbdat[ 'photo_key' ];


$if_no_smoking_icon = "";
if ( $gbdat[ 'smoking' ] == 2 )
{	$if_no_smoking_icon = $cmptd[ 21 ];
}


$if_no_tatoo_icon = "";
if ( $gbdat[ 'tatoo' ] == 2 )
{	$if_no_tatoo_icon = $cmptd[ 22 ];
}

$dressup_link = "";
if ( isset( $cmptd[ 23 ] ) )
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
		$dressup_link = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 23 ] );
		
		
	}
}

$course_deal_repeats = "";
if ( (Count( $courseData ) > 1)  &&  isset( $cmptd[ 34 ] )  &&  isset( $cmptd[ 35 ] ) )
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
		{	$course_deal_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 34 ] );
		} else
		{	$course_deal_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 35 ] );
		}
		
	}
}


# hime channel
$hime_channel_iframe = "";
$nowymdh = (int)Date( "YmdH" );
#if ( isset( $cmptd[ 38 ] ) )
if ( isset( $cmptd[ 38 ] ) )
{	
	if ( (isset( $_REQUEST[ 'himechanneltest' ] )  &&  $_REQUEST[ 'himechanneltest' ] == "himechannel")  ||  $nowymdh >= 2020070112 )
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
			$hime_channel_iframe = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 38 ] );
			
		}
	}
}


# %%%--e_yoyaku_banner--%%%
$e_yoyaku_banner = "";
if ( isset( $cmptd[ 40 ] ) )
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
		$e_yoyaku_banner = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 40 ] );
		
	}
}


# %%%--fuzoku_jp_banner--%%%
$fuzoku_jp_banner = "";
if ( isset( $cmptd[ 45 ] ) )
{	
	if ( isset( $gbdat[ 'fuzoku_japan' ] )  &&  $gbdat[ 'fuzoku_japan' ] != ""  &&  isset( $shop_data[ 'fj_sid' ] )  &&  $shop_data[ 'fj_sid' ] != "" )
	{	
		$fj_reserve_url = "https://fuzoku.jp/".$shop_data[ 'fj_sid' ]."/reserve/girl/".$gbdat[ 'fuzoku_japan' ]."/";
		$fj_diary_url = "https://fuzoku.jp/".$shop_data[ 'fj_sid' ]."/girl/".$gbdat[ 'fuzoku_japan' ]."/girlsdiary/";
		
		$repl_bfr_ary = Array
		(	"1" => "%%%--girl_fuzoku_jp_id--%%%"
		,	"2" => "%%%--shop_fuzoku_jp_id--%%%"
		,	"3" => "%%%--fj_reserve_url--%%%"
		,	"4" => "%%%--fj_diary_url--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => $gbdat[ 'fuzoku_japan' ]		# "%%%--hime_channel_gid--%%%"
		,	"2" => $shop_data[ 'fj_sid' ]		# "%%%--shop_hime_channel_id--%%%"
		,	"3" => $fj_reserve_url		# "%%%--fj_reserve_url--%%%"
		,	"4" => $fj_diary_url		# "%%%--fj_diary_url--%%%"
		);
		$fuzoku_jp_banner = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 45 ] );
		
	}
}



# éøñ‚óp

$girldat_survey_dl_btype = "";
$girldat_survey_tr_btype = "";
$girldat_survey_td_btype = "";
if ( $gbdat[ 'btype' ] != "" )
{	
	$girldat_survey_dl_btype = "<dt>ååâtå^</dt><dd>".$gbdat[ 'btype' ]."å^</dd>";
	$girldat_survey_tr_btype = "<tr><th>ååâtå^</th></tr><tr><td>".$gbdat[ 'btype' ]."å^</td></tr>";
	$girldat_survey_td_btype = "<th>ååâtå^</th><td>".$gbdat[ 'btype' ]."å^</td>";
}

$girldat_survey_dl_star = "";
$girldat_survey_tr_star = "";
$girldat_survey_td_star = "";
if ( $gbdat[ 'star' ] != "0"  &&  isset( $constellations_list[ $gbdat[ 'star' ] ] ) )
{	
	$girldat_survey_dl_star = "<dt>êØç¿</dt><dd>".$constellations_list[ $gbdat[ 'star' ] ]."</dd>";
	$girldat_survey_tr_star = "<tr><th>êØç¿</th></tr><tr><td>".$constellations_list[ $gbdat[ 'star' ] ]."</td></tr>";
	$girldat_survey_td_star = "<th>êØç¿</th><td>".$constellations_list[ $gbdat[ 'star' ] ]."</td>";
}

$girldat_survey_dl_smoking = "";
$girldat_survey_tr_smoking = "";
$girldat_survey_td_smoking = "";
if ( $gbdat[ 'smoking' ] != "" )
{	
	if ( $gbdat[ 'smoking' ] == "1" )
	{	$smoke_answer = "ãzÇ¢Ç‹Ç∑";
	} else if ( $gbdat[ 'smoking' ] == "3" )
	{	$smoke_answer = "ãzÇ¢Ç‹Ç∑(ìdéq)";
	} else if ( $gbdat[ 'smoking' ] == "2" )
	{	$smoke_answer = "ãzÇ¢Ç‹ÇπÇÒ";
	} else
	{	$smoke_answer = "ì‡èè";
	}
	
	$girldat_survey_dl_smoking = "<dt>ãiâå</dt><dd>".$smoke_answer."</dd>";
	$girldat_survey_tr_smoking = "<tr><th>ãiâå</th></tr><tr><td>".$smoke_answer."</td></tr>";
	$girldat_survey_td_smoking = "<th>ãiâå</th><td>".$smoke_answer."</td>";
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
,	"29" => "%%%--girldat_vote_code--%%%"
,	"30" => "%%%--if_costume_photo_part--%%%"
,	"32" => "%%%--gasping_voice_list_part--%%%"
,	"33" => "%%%--gasping_voice_stop_btn--%%%"

,	"35" => "%%%--if_shop_comment2--%%%"
,	"36" => "%%%--lecture_comment--%%%"
,	"38" => "%%%--customer_comment--%%%"
,	"39" => "%%%--if_customer_add--%%%"

,	"40" => "%%%--voice_post_url--%%%"
,	"44" => "%%%--if_hygiene_date--%%%"
,	"50" => "%%%--girldat_key_id--%%%"
,	"51" => "%%%--if_no_smoking_icon--%%%"
,	"52" => "%%%--if_no_tatoo_icon--%%%"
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

,	"71" => "%%%--fuzoku_jp_banner--%%%"

,	"73" => "%%%--if_schedule_s_on--%%%"

,	"111" => "%%%--girldat_survey_dl_btype--%%%"
,	"112" => "%%%--girldat_survey_dl_star--%%%"
,	"113" => "%%%--girldat_survey_dl_smoking--%%%"

,	"121" => "%%%--girldat_survey_tr_btype--%%%"
,	"122" => "%%%--girldat_survey_tr_star--%%%"
,	"123" => "%%%--girldat_survey_tr_smoking--%%%"

,	"131" => "%%%--girldat_survey_td_btype--%%%"
,	"132" => "%%%--girldat_survey_td_star--%%%"
,	"133" => "%%%--girldat_survey_td_smoking--%%%"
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
,	"29" => $gbdat[ 'photo_key' ]		# "%%%--girldat_vote_code--%%%"
,	"30" => $if_costume_photo_part		# "%%%--if_costume_photo_part--%%%"
,	"32" => $gasping_voice_list_part		# "%%%--gasping_voice_list_part--%%%"
,	"33" => $gasping_voice_stop_btn		# "%%%--gasping_voice_stop_btn--%%%"

,	"35" => $additional_comment		# "%%%--if_shop_comment2--%%%"
,	"36" => $lecture_comment		# "%%%--lecture_comment--%%%"
,	"38" => $customer_comment		# "%%%--customer_comment--%%%"
,	"39" => $customer_add		# "%%%--if_customer_add--%%%"

,	"40" => $voice_post_url		# "%%%--voice_post_url--%%%"
,	"44" => $if_hygiene_date		# "%%%--if_hygiene_date--%%%"
,	"50" => $gbdat[ 'photo_key' ]		# "%%%--girldat_key_id--%%%"
,	"51" => $if_no_smoking_icon		# "%%%--if_no_smoking_icon--%%%"
,	"52" => $if_no_tatoo_icon		# "%%%--if_no_tatoo_icon--%%%"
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

,	"71" => $fuzoku_jp_banner		# "%%%--fuzoku_jp_banner--%%%"

,	"73" => $if_schedule_s_on		# "%%%--if_schedule_s_on--%%%"

,	"111" => $girldat_survey_dl_btype		# "%%%--girldat_survey_dl_btype--%%%"
,	"112" => $girldat_survey_dl_star		# "%%%--girldat_survey_dl_star--%%%"
,	"113" => $girldat_survey_dl_smoking		# "%%%--girldat_survey_dl_smoking--%%%"

,	"121" => $girldat_survey_tr_btype		# "%%%--girldat_survey_tr_btype--%%%"
,	"122" => $girldat_survey_tr_star		# "%%%--girldat_survey_tr_star--%%%"
,	"123" => $girldat_survey_tr_smoking		# "%%%--girldat_survey_tr_smoking--%%%"

,	"131" => $girldat_survey_td_btype		# "%%%--girldat_survey_td_btype--%%%"
,	"132" => $girldat_survey_td_star		# "%%%--girldat_survey_td_star--%%%"
,	"133" => $girldat_survey_td_smoking		# "%%%--girldat_survey_td_smoking--%%%"
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
if ( Count( $webData->sorg ) > 0 )
{	$ContentsMainPart = $webData->replaceShopOriginalSelect( $ContentsMainPart , $girl_id );
}

$pfhtml[ $htmlFreePageCode ][ '1' ] = Str_Replace( Array("%%%--girl_name--%%%","%%%--girl_code--%%%") , Array($gbdat[ 'name' ],$gbdat[ 'photo_key' ]) , $pfhtml[ $htmlFreePageCode ][ '1' ] );

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/_dtf/templete.php" );
?>
