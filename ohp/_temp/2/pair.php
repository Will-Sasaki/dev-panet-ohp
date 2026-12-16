<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
if ( in_array( $shop_data[ 'temp_num' ] , Array( 1,5 ) ) )
{	$prof_url_base = $dual_domain_dir."/profile/%%%--photo_key--%%%/";
} else
{	$prof_url_base = $dual_domain_dir."/profile.html?girl=%%%--photo_key--%%%";
}

	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpst = "https://";
	} else
	{	$httpst = "http://";
	}

	function get_holidays_from_date( $mode = "single" , $st = "" , $ed = ""  )
	{	global $mysql;
		
		$holidays = Array();
		
		$where = "";
		if ( $mode == "single" )
		{	$where = "hdate = '".$st."'";
		} else if ( $mode == "range" )
		{	$where .= "hdate >= '".$st."'  AND  hdate <= '".$ed."'";
		} else if ( $mode == "listdays" )
		{	$where .= "hdate in ('".implode( "','" , $st )."')";
		}
		
		if ( $where != "" )
		{	$rtn = $mysql->select( "*" , "HolidayData" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$holidays[ $data[ 'hdate' ] ] = $data[ 'hname' ];
			}
		}
		
			return $holidays;
	}


$this_week = $webData->getScheDateArray();

# 出勤データ用
$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

$where = "ef = 1 AND shop_id = ".$shop_id."";
$rtn = $mysql->select( "*" , "GirlPairOrder" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$gpodat = $data;
}

if ( isset( $gpodat ) )
{	
	$pair_list = explode( "," , $gpodat[ 'gp_order' ] );
	
	$webData->addGirlListSimple( $pair_list );
	
	$webData->getGirlDataList();
	
	#$webData->getScheGirlList();
	
	#list( $chkds , $chkws ) = explode( "_" , Date( "Y-m-d_w" , mktime( 0,0,0, (int)Date( "m" ) , (int)Date( "d" ) , Date( "Y" ) ) ) );
	#list( $chkde , $chkwe ) = explode( "_" , Date( "Y-m-d_w" , mktime( 0,0,0, (int)Date( "m" ) , ( (int)Date( "d" ) + 6 ) , Date( "Y" ) ) ) );
	$date_list = Array();
	$wday2date = Array();
	$date2wday = Array();
	for ( $i = 0;  $i <= 6;  $i++ )
	{	list( $tmpd , $tmpw ) = explode( "_" , Date( "Y-m-d_w" , mktime( 0,0,0, (int)Date( "m" ) , ( (int)Date( "d" ) + $i ) , Date( "Y" ) ) ) );
		$date_list[] = $tmpd;
		$wday2date[ $tmpw ] = $tmpd;
		$date2wday[ $tmpd ] = $tmpw;
		if ( $i == 0 )
		{	$chkds = $tmpd;
			$chkws = $tmpw;
		} else if ( $i == 6 )
		{	$chkde = $tmpd;
			$chkwe = $tmpw;
		}
	}
	$todate = Str_Replace( "-" , "" , $chkds );
	$last_d = Str_Replace( "-" , "" , $chkde );
	
	#$holidays = get_holidays_from_date( "range" , $chkds , $chkde );
	$holiday_chk = $date_list;
	
	# 出勤
	$sche_data = Array();
	$sche_on = Array();
	$next_ok = Array();
	$off_data = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;
		$where .= "  AND  sche_date >= ".$todate;
		$where .= "  AND  sche_date <= ".$last_d;
		$where .= "  AND  girl_id in (".$gpodat[ 'gp_order' ].")";
	$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'off_flag' ] == 1 )
		{	$off_data[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data[ 'girl_id' ];
		} else
		{	if ( $data[ 'sche_date' ] == $chkds )
			{	$sche_on[] = $data[ 'girl_id' ];
			}
			if ( !in_array( $data[ 'girl_id' ] , $next_ok ) )
			{	$next_ok[] = $data[ 'girl_id' ];
			}
			$sche_data[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
		}
		
	}
	
	$fixed_list = Array();
	$fixed_data = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;
		#$where .= "  AND  weekday = ".$weekday;
		$where .= "  AND  weekday != 9";
		$where .= "  AND  girl_id in (".$gpodat[ 'gp_order' ].")";
	$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'weekday' ] == $chkws  &&  !isset( $off_data[ $data[ 'girl_id' ] ][ $chkds ] ) )
		{	$sche_on[] = $data[ 'girl_id' ];
		}
		if ( !in_array( $data[ 'girl_id' ] , $fixed_list ) )
		{	$fixed_list[] = $data[ 'girl_id' ];
		}
		if ( !isset( $off_data[ $data[ 'girl_id' ] ][ $wday2date[ $data[ 'weekday' ] ] ] ) )
		{	$sche_data[ $data[ 'girl_id' ] ][ $wday2date[ $data[ 'weekday' ] ] ] = $data;
			if ( !in_array( $data[ 'girl_id' ] , $next_ok ) )
			{	$next_ok[] = $data[ 'girl_id' ];
			}
		}
		
		
		$fixed_data[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
	}
	
	$nextget = Array();
	foreach ( $pair_list as $oneid )
	{	if ( !in_array( $oneid , $next_ok ) )
		{	$nextget[] = $oneid;
		}
	}
	
	if ( Count( $nextget ) > 0 )
	{	
		# off
		if ( Count( $fixed_list ) > 0 )
		{	
			$off_data = Array();
			$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id."  AND  off_flag = 1";
				$where .= "  AND  girl_id in (".implode( "," , $fixed_list ).")  AND  sche_date > ".$todate;
			$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$off_data[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
			}
			
		}
		
		# 
		$next_sche = Array();
		foreach ( $nextget as $oneid )
		{	
			$tmp_date = "2099-12-31";
			$where = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id."  AND  off_flag = 0";
				$where .= "  AND  girl_id = ".$oneid."  AND  sche_date > ".$last_d;
			$ext = " ORDER BY sche_date ASC  LIMIT 1";
			
			$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , $ext );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$tmp_data = $data;
				$tmp_date = $data[ 'sche_date' ];
				if ( !in_array( $tmp_date , $holiday_chk ) )
				{	$holiday_chk[] = $tmp_date;
				}
				if ( !isset( $date2wday[ $tmp_date ] ) )
				{	$date2wday[ $tmp_date ] = Date( "w" , mktime( 0,0,0, (int)SubStr( $tmp_date , 5 , 2 ) , (int)SubStr( $tmp_date , 8 , 2 ) , SubStr( $tmp_date , 0 , 4 ) ) );
				}
				
			}
			
			if ( isset( $fixed_data[ $oneid ] ) )
			{	$i = 6;
				$nextok = "";
				while ( $nextok == "" )
				{	$i++;
					list( $chkdate , $chkw ) = explode( "_" , Date( "Y-m-d_w" , mktime( 0,0,0, Date( "m" ) , ( (int)Date( "d" ) + $i ) , Date( "Y" ) ) ) );
					if ( $chkdate == $tmp_date )
					{	$next_sche[ $oneid ] = $tmp_data;
						$nextok = "ok";
					} else if ( !isset( $off_data[ $oneid ][ $chkdate ] )  &&  isset( $fixed_data[ $oneid ][ $chkw ] ) )
					{	$next_sche[ $oneid ] = $fixed_data[ $oneid ][ $chkw ];
						$nextok = "ok";
						
						if ( !in_array( $chkdate , $holiday_chk ) )
						{	$holiday_chk[] = $chkdate;
						}
						if ( !isset( $date2wday[ $chkdate ] ) )
						{	$date2wday[ $chkdate ] = Date( "w" , mktime( 0,0,0, (int)SubStr( $chkdate , 5 , 2 ) , (int)SubStr( $chkdate , 8 , 2 ) , SubStr( $chkdate , 0 , 4 ) ) );
						}
					}
				}
			} else
			{	if ( $tmp_date != "2099-12-31" )
				{	$next_sche[ $oneid ] = $tmp_data;
				}
			}
			
		}
		
	}
	
	$holidays = get_holidays_from_date( "listdays" , $holiday_chk );
	
	#$webData->getNextFullScheduleAll( $this_week );
	
	$webData->addFullFromAllId();
	$webData->girlFullDataConvert( Array( "TypeIconV2" ) );
	
	$webData->girlMovieLinkMake( $webData->girl_list );
	
	
	$webData->getShopOriginalSelect();
	
} else
{	$pair_list = Array();
}

$allstar = $pair_list;

# グループ店舗
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
	if ( in_array( $data[ 'temp_num' ] , Array( 1,5 ) ) )
	{	$group_shop_list[ $data[ 'shop_id' ] ][ 'sche_url' ] = "https://".$data[ 'pc_url' ]."/schedule/";
	} else
	{	$group_shop_list[ $data[ 'shop_id' ] ][ 'sche_url' ] = "https://".$data[ 'pc_url' ]."/schedule.html";
	}
}

$shop_ns = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopNoOHP" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$shop_ns[ $data[ 'shop_ns' ] ] = $data;
}




##########
# デザインメイン部分作成

$cmptd = $pdhtml[ $htmlFreePageCode ];


$all_girl_data_part = "";
$todate = (int)Date( "Ymd" );
foreach ( $allstar as $oneid )
{
	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		}
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		$one_prof_url = Str_Replace( "%%%--photo_key--%%%" , $gbdat[ 'photo_key' ] , $prof_url_base );
		
		
		# girl_if_newface
		if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface ) )
		{	
			if ( isset( $cmptd[ 2 ] ) )
			{	$if_newface_icon = Str_Replace
					(	Array( "%%%--girldat_join_date_short--%%%" )
					,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
					,	$cmptd[ 2 ]
					);
			}
			if ( isset( $cmptd[ 3 ] ) )
			{	$if_newface_layer = Str_Replace
					(	Array( "%%%--girldat_join_date_short--%%%" )
					,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
					,	$cmptd[ 3 ]
					);
			}
		} else
		{	$if_newface_icon = "";
			$if_newface_layer = "";
		}
		
		
		# girl_type_icon_list
		$girl_type_icon_list = "";
		$ic = 0;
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
				);
				if ( isset( $cmptd[ 4 ] ) )
				{	$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 4 ] );
				}
				if ( $ic == $shop_data[ 'g_type_cnt' ] )
				{		break 1;
				}
			}
		}
		
		
		$girl_if_diary = "";
		if ( isset( $cmptd[ 5 ] ) )
		{	if ( $gbdat[ 'blog_link' ] == "1" )
			{	
				$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_name--%%%"
				,	 "1" => "%%%--girldat_blog_mb--%%%"
				,	 "2" => "%%%--girldat_blog_pc--%%%"
				,	 "3" => "%%%--girldat_blog_sp--%%%"
				,	"11" => "%%%--diary_page_url--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
				,	 "2" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
				,	 "3" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_sp' ] )		# "%%%--girldat_blog_sp--%%%"
				,	"11" => $diary_page_url		# "%%%--diary_page_url--%%%"
				);
				$girl_if_diary = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 5 ] );
			}
		}
		
		
		# girl_discount_text
		$if_girl_discount_info = "";
		if ( isset( $cmptd[ 6 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$if_girl_discount_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 6 ] );
			}
		}
		
		$girl_sche_date_part = "";
		$girl_sche_value_part = "";
		$if_today_sche = "";
		$next_sche_code = "12";
		$next_sche_data = "";
				$repl_bfr_ary = Array
				(	 "0" => "%%%--girldat_prof_url--%%%"
				,	 "1" => "%%%--target_time_st--%%%"
				,	 "2" => "%%%--target_time_ed--%%%"
				,	 "3" => "%%%--target_time_divide--%%%"
				,	 "4" => "%%%--target_time_full--%%%"
				,	"11" => "%%%--target_date_md--%%%"
				,	"12" => "%%%--target_date_mdw--%%%"
				,	"13" => "%%%--target_date_m--%%%"
				,	"14" => "%%%--target_date_d--%%%"
				,	"15" => "%%%--target_date_w--%%%"
				,	"16" => "%%%--target_date_class--%%%"
				,	"21" => "%%%--at_shop_id--%%%"
				,	"22" => "%%%--at_shop_name--%%%"
				,	"23" => "%%%--at_short_name--%%%"
				,	"24" => "%%%--at_very_short--%%%"
				,	"25" => "%%%--at_link_url--%%%"
				,	"26" => "%%%--at_tag_start_a_normal--%%%"
				,	"27" => "%%%--at_tag_start_a_blank--%%%"
				,	"28" => "%%%--at_tag_end_a--%%%"
				,	"50" => "%%%--target_time_or_yasumi--%%%"
				);
		foreach ( $date_list as $oneday )
		{	$onem = (int)SubStr( $oneday , 5 , 2 );
			$oned = (int)SubStr( $oneday , 8 , 2 );
			$onew = $date2wday[ $oneday ];
			
			if ( $onew == "0"  ||  isset( $holidays[ $oneday ] ) )
			{	$liclass = "holiday";
			} else if ( $onew == "6" )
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
			,	 "1" => $onem		# "%%%--target_month--%%%"
			,	 "2" => $oned		# "%%%--target_day--%%%"
			,	 "3" => $weekday_arr[ $onew ]		# "%%%--target_weekday--%%%"
			);
			$girl_sche_date_part .= Str_Replace( $gsdp_repl_bfr , $gsdp_repl_aft , $cmptd[ 7 ] );
			
			if ( isset( $sche_data[ $oneid ][ $oneday ] ) )
			{	# 該当日出勤
				$scdat = $sche_data[ $oneid ][ $oneday ];
				if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
				{	$sctime = "未定";
					$sctst = "";
					$scted = "";
					$sctdivide = "未定";
				} else
				{	$sctime = "";
					$sctst = "";
					if ( $scdat[ 'st_h' ] == 77 )
					{	$sctst .= "日の出";
					} else if ( $scdat[ 'st_h' ] == 0 )
					{	$sctst .= "24:".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
					} else
					{	$sctst .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
					$scted = "";
					if ( $scdat[ 'ed_h' ] == 88 )
					{	$scted .= "LAST";
					} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
					{	$scted .= "23:59";
					} else if ( $scdat[ 'ed_h' ] == 0 )
					{	$scted .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					} else
					{	$scted .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
					$sctdivide = "～";
					$sctime = $sctst.$sctdivide.$scted;
				}
				
				if  ( isset( $scdat[ 'other_shop' ] )
					  &&  $scdat[ 'other_shop' ] != ""
					  &&  ( isset( $group_shop_list[ $scdat[ 'other_shop' ] ] )  ||  isset( $shop_ns[ $scdat[ 'other_shop' ] ] ) )
					)
				{	# 他店出勤
					$at_shop_id = $scdat[ 'other_shop' ];
					if ( isset( $group_shop_list[ $at_shop_id ] ) )
					{	$tmp_sdat = $group_shop_list[ $scdat[ 'other_shop' ] ];
						$at_link_url = $tmp_sdat[ 'sche_url' ];
						$at_tag_start_a_normal = "<a href=\"".$at_link_url."\">";
						$at_tag_start_a_blank  = "<a href=\"".$at_link_url."\" target=\"_blank\">";
						$at_tag_end_a = "</a>";
						
					} else
					{	$tmp_sdat = $shop_ns[ $at_shop_id ];
						$at_link_url = "";
						$at_tag_start_a_normal = "";
						$at_tag_start_a_blank  = "";
						$at_tag_end_a = "";
						
					}
					$at_shop_name = $tmp_sdat[ 'shop_name' ];
					$at_short_name = $tmp_sdat[ 'short_name' ];
					$at_very_short = $tmp_sdat[ 'very_short' ];
					
				} else
				{	$at_shop_id = "0";
					$at_shop_name = "当店";
					$at_short_name = "当店";
					$at_very_short = "当店";
					$at_link_url = $one_prof_url;
					$at_tag_start_a_normal = "<a href=\"".$at_link_url."\">";
					$at_tag_start_a_blank  = $at_tag_start_a_normal;
					$at_tag_end_a = "</a>";
					
				}
				
				#$prof_url_base = $dual_domain_dir."/profile.html?girl=%%%--photo_key--%%%";
				
				$repl_aft_ary = Array
				(	 "0" => $one_prof_url		# "%%%--girldat_prof_url--%%%"
				,	 "1" => $sctst		# "%%%--today_time_st--%%%"
				,	 "2" => $scted		# "%%%--today_time_ed--%%%"
				,	 "3" => $sctdivide		# "%%%--today_time_divide--%%%"
				,	 "4" => $sctime		# "%%%--today_time_full--%%%"
				,	"11" => $onem."/".$oned		# "%%%--target_date_md--%%%"
				,	"12" => $onem."/".$oned."(".$weekday_arr[ $onew ].")"		# "%%%--target_date_mdw--%%%"
				,	"13" => $onem		# "%%%--target_date_m--%%%"
				,	"14" => $oned		# "%%%--target_date_d--%%%"
				,	"15" => $weekday_arr[ $onew ]		# "%%%--target_date_w--%%%"
				,	"16" => $liclass		# "%%%--target_date_class--%%%"
				,	"21" => $at_shop_id
				,	"22" => $at_shop_name
				,	"23" => $at_short_name
				,	"24" => $at_very_short
				,	"25" => $at_link_url
				,	"26" => $at_tag_start_a_normal
				,	"27" => $at_tag_start_a_blank
				,	"28" => $at_tag_end_a
				,	"50" => $sctst."-".$scted		# "%%%--target_time_or_yasumi--%%%"
				);
				
				if ( $oneday == $chkds )
				{	# 本日出勤
					$if_today_sche = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 9 ] );
					$next_sche_data = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 10 ] );
				} else if ( $next_sche_data == "" )
				{	$next_sche_data = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 11 ] );
				}
				
			} else
			{	# 非番
				
				$repl_aft_ary = Array
				(	 "0" => $one_prof_url		# "%%%--girldat_prof_url--%%%"
				,	 "1" => ""		# "%%%--today_time_st--%%%"
				,	 "2" => ""		# "%%%--today_time_ed--%%%"
				,	 "3" => ""		# "%%%--today_time_divide--%%%"
				,	 "4" => ""		# "%%%--today_time_full--%%%"
				,	"11" => ""
				,	"12" => ""
				,	"13" => ""
				,	"14" => ""
				,	"15" => ""
				,	"16" => ""
				,	"21" => ""
				,	"22" => ""
				,	"23" => ""
				,	"24" => ""
				,	"25" => ""
				,	"26" => ""
				,	"27" => ""
				,	"28" => ""
				,	"50" => "休み"		# "%%%--target_time_or_yasumi--%%%"
				);
				
			}
			
			$girl_sche_value_part .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 8 ] );
			
		}  // end foreach ( $date_list as $oneday )
		
		if ( $next_sche_data == "" )
		{	if ( isset( $next_sche[ $oneid ] ) )
			{	$scdat = $next_sche[ $oneid ];
				
				$sctime = "";
				$sctst = "";
				if ( $scdat[ 'st_h' ] == 77 )
				{	$sctst .= "日の出";
				} else if ( $scdat[ 'st_h' ] == 0 )
				{	$sctst .= "24:".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$sctst .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				$scted = "";
				if ( $scdat[ 'ed_h' ] == 88 )
				{	$scted .= "LAST";
				} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$scted .= "23:59";
				} else if ( $scdat[ 'ed_h' ] == 0 )
				{	$scted .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$scted .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				$sctdivide = "～";
				$sctime = $sctst.$sctdivide.$scted;
				
				if  ( isset( $scdat[ 'other_shop' ] )
					  &&  $scdat[ 'other_shop' ] != ""
					  &&  ( isset( $group_shop_list[ $scdat[ 'other_shop' ] ] )  ||  isset( $shop_ns[ $scdat[ 'other_shop' ] ] ) )
					)
				{	# 他店出勤
					$at_shop_id = $scdat[ 'other_shop' ];
					if ( isset( $group_shop_list[ $at_shop_id ] ) )
					{	$tmp_sdat = $group_shop_list[ $scdat[ 'other_shop' ] ];
						$at_link_url = $tmp_sdat[ 'sche_url' ];
						$at_tag_start_a_normal = "<a href=\"".$at_link_url."\">";
						$at_tag_start_a_blank  = "<a href=\"".$at_link_url."\" target=\"_blank\">";
						$at_tag_end_a = "</a>";
						
					} else
					{	$tmp_sdat = $shop_ns[ $at_shop_id ];
						$at_link_url = "";
						$at_tag_start_a_normal = "";
						$at_tag_start_a_blank  = "";
						$at_tag_end_a = "";
						
					}
					$at_shop_name = $tmp_sdat[ 'shop_name' ];
					$at_short_name = $tmp_sdat[ 'short_name' ];
					$at_very_short = $tmp_sdat[ 'very_short' ];
					
				} else
				{	$at_shop_id = "0";
					$at_shop_name = "当店";
					$at_short_name = "当店";
					$at_very_short = "当店";
					$at_link_url = $one_prof_url;
					$at_tag_start_a_normal = "<a href=\"".$at_link_url."\">";
					$at_tag_start_a_blank  = $at_tag_start_a_normal;
					$at_tag_end_a = "</a>";
					
				}
				
				$onem = (int)SubStr( $scdat[ 'sche_date' ] , 5 , 2 );
				$oned = (int)SubStr( $scdat[ 'sche_date' ] , 8 , 2 );
				$onew = $date2wday[ $scdat[ 'sche_date' ] ];
				
				if ( $onew == "0"  ||  isset( $holidays[ $scdat[ 'sche_date' ] ] ) )
				{	$liclass = "holiday";
				} else if ( $onew == "6" )
				{	$liclass = "saturday";
				} else
				{	$liclass = "weekday";
				}
				
				
				$repl_aft_ary = Array
				(	 "0" => $one_prof_url		# "%%%--girldat_prof_url--%%%"
				,	 "1" => $sctst		# "%%%--today_time_st--%%%"
				,	 "2" => $scted		# "%%%--today_time_ed--%%%"
				,	 "3" => $sctdivide		# "%%%--today_time_divide--%%%"
				,	 "4" => $sctime		# "%%%--today_time_full--%%%"
				,	"11" => $onem."/".$oned		# "%%%--target_date_md--%%%"
				,	"12" => $onem."/".$oned."(".$weekday_arr[ $onew ].")"		# "%%%--target_date_mdw--%%%"
				,	"13" => $onem		# "%%%--target_date_m--%%%"
				,	"14" => $oned		# "%%%--target_date_d--%%%"
				,	"15" => $weekday_arr[ $onew ]		# "%%%--target_date_w--%%%"
				,	"16" => $liclass		# "%%%--target_date_class--%%%"
				,	"21" => $at_shop_id
				,	"22" => $at_shop_name
				,	"23" => $at_short_name
				,	"24" => $at_very_short
				,	"25" => $at_link_url
				,	"26" => $at_tag_start_a_normal
				,	"27" => $at_tag_start_a_blank
				,	"28" => $at_tag_end_a
				,	"50" => $sctst."-".$scted		# "%%%--target_time_or_yasumi--%%%"
				);
				
				$next_sche_data = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 11 ] );
				
			} else
			{	
				$next_sche_data = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 12 ] );
				
			}
		}
		
		
		$main_photo = Array();
		for ( $fst = 1;  $fst <= 4;  $fst++ )
		{	$main_photo[ $fst ] = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
		}
		
		if ( Count( $gbdat[ 'photo_ary' ] ) == 1 )
		{	$main_photo[ 1 ] = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			$main_photo[ 2 ] = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
		} else
		{	$fst = 0;
			foreach ( $gbdat[ 'photo_ary' ] as $onefn )
			{	$fst++;
				$main_photo[ $fst ] = "/photo/".$gbdat[ 'photo_key' ]."/".$onefn.".jpg";;
			}
		}
		
		
		
		### 一括置換データ
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_prof_url--%%%"
		,	 "2" => "%%%--girldat_name--%%%"
		,	 "4" => "%%%--girldat_age--%%%"
		,	 "5" => "%%%--girldat_size_tall--%%%"
		,	 "6" => "%%%--girldat_size_bust--%%%"
		,	 "7" => "%%%--girldat_size_cup--%%%"
		,	 "8" => "%%%--girldat_size_waist--%%%"
		,	 "9" => "%%%--girldat_size_hip--%%%"
		,	"10" => "%%%--girldat_catch_copy--%%%"
		,	"11" => "%%%--girldat_shop_comment--%%%"
		,	"12" => "%%%--girldat_girl_message--%%%"
		,	"13" => "%%%--if_newface_icon--%%%"
		,	"14" => "%%%--if_newface_layer--%%%"
		,	"15" => "%%%--girl_type_icon_list--%%%"
		,	"16" => "%%%--girl_if_diary--%%%"
		,	"17" => "%%%--if_girl_discount_info--%%%"
		,	"21" => "%%%--girl_sche_date_part--%%%"
		,	"22" => "%%%--girl_sche_value_part--%%%"
		,	"23" => "%%%--if_today_sche--%%%"
		,	"24" => "%%%--next_sche_data--%%%"
	#	,	"" => ""
		,	"51" => "%%%--girldat_photo_1--%%%"
		,	"52" => "%%%--girldat_photo_2--%%%"
		,	"53" => "%%%--girldat_photo_3--%%%"
		,	"54" => "%%%--girldat_photo_4--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $one_prof_url		# "%%%--girldat_prof_url--%%%"
		,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"11" => $gbdat[ 'comment' ]		# "%%%--girldat_shop_comment--%%%"
		,	"12" => $gbdat[ 'message' ]		# "%%%--girldat_girl_message--%%%"
		,	"13" => $if_newface_icon		# "%%%--if_newface_icon--%%%"
		,	"14" => $if_newface_layer		# "%%%--if_newface_layer--%%%"
		,	"15" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"16" => $girl_if_diary		# "%%%--girl_if_blog_exists--%%%"
		,	"17" => $if_girl_discount_info		# "%%%--if_other_shop_sche--%%%"
		,	"21" => $girl_sche_date_part		# "%%%--girl_sche_date_part--%%%"
		,	"22" => $girl_sche_value_part		# "%%%--girl_sche_value_part--%%%"
		,	"23" => $if_today_sche		# "%%%--if_today_sche--%%%"
		,	"24" => $next_sche_data		# "%%%--next_sche_data--%%%"

		,	"51" => $main_photo[ 1 ]		# "%%%--girldat_photo_1--%%%"
		,	"52" => $main_photo[ 2 ]		# "%%%--girldat_photo_2--%%%"
		,	"53" => $main_photo[ 3 ]		# "%%%--girldat_photo_3--%%%"
		,	"54" => $main_photo[ 4 ]		# "%%%--girldat_photo_4--%%%"
		);
		
		#$ContentsMainPart .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		$girl_part_temp1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			
		}
		
		#$all_girl_data_part .= Str_Replace( $dtemp_repl_bfr , $dtemp_repl_aft , $girl_part_temp1 );
		$all_girl_data_part .= $girl_part_temp1;
		
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--all_girl_data_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $all_girl_data_part
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
if ( isset( $testDomainMode )  &&  $testDomainMode == true )
{	
	$head_close_replace = "<meta name=\"robots\" content=\"noindex,nofollow\">\n</head>";
	$ContentsMainPart = Str_Replace( "</head>" , $head_close_replace , $ContentsMainPart );
	
}

header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/_dtf/templete.php" );
?>
