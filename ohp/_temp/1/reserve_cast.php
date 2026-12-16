<?php
######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
include( "/drd/_temp/1/__templete_app.php" );
######################################### 
include_once( "/drd/_temp/1/reserve__common.php" );
#include_once( "/drd/_temp/".$shop_data[ 'temp_num' ]."/reserve__common.php" );

$sche_week = $this_week;
$sche_week[ 0 ] = Array( $today_date_y."-".$today_date_m."-".$today_date_d , $today_plain_w );
$sche_week[ 1 ] = Array( $tomorrow_date_y."-".$tomorrow_date_m."-".$tomorrow_date_d , $tomorrow_plain_w );
if ( $stda == 3 )
{	$sche_week[ 2 ] = Array( $day_at_date_y."-".$day_at_date_m."-".$day_at_date_d , $day_at_plain_w );
}


if ( isset( $_REQUEST[ 'girl' ] ) )
{	# 表示用データにコンバートするcast
	$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl' ] ) );
}

# cast詳細データ取得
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
{	header( "Location: ".$dual_domain_dir."/reserve/cast/" );
		exit;
}


# 表示用コンバート処理
$webData->girlFullDataConvert();

# 一人用データなので。
if ( Count( $webData->girl_fli ) == 1 )
{	$girl_id = $webData->girl_fli[ 0 ];
	
	$fixed = Array();
	$rtn = $mysql->select( "*" , "ScheduleFixed" , "shop_id = ".$shop_id."  AND  girl_id = ".$girl_id."  AND  EFFECTIVE_FLAG = 1" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$fixed[ $data[ 'weekday' ] ] = $data;
	}
	
	
	$regist = Array();
	$where = "girl_id = ".$girl_id."  AND  EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;
	$where .= "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ $stda ][ 0 ] );
	$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $edda ][ 0 ] );
	$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , " ORDER BY sche_date ASC" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$regist[ $data[ 'sche_date' ] ] = $data;
	}
	
	
	$weekSche = Array();
	foreach ( $sche_week as $oned )
	{	if ( isset( $regist[ $oned[ 0 ] ] ) )
		{	if ( $regist[ $oned[ 0 ] ][ 'off_flag' ] != "1" )
			{	$weekSche[ $oned[ 0 ] ] = $regist[ $oned[ 0 ] ];
			}
		} else if ( isset( $fixed[ $oned[ 1 ] ] ) )
		{		$weekSche[ $oned[ 0 ] ] = $fixed[ $oned[ 1 ] ];
		}
	}
	
	
}

if ( $shop_id == 19 )
{	$shop_data[ 'time_c' ] = 24;
	
	foreach ( $weekSche as $wsd => $scd )
	{	if ( $scd[ 'ed_h' ] < $shop_data[ 'time_o' ] )
		{	$weekSche[ $wsd ][ 'ed_h' ] = 0;
			$weekSche[ $wsd ][ 'ed_d' ] = 0;
		}
		
	}
	
}


$gbdat = $webData->girl_data[ $girl_id ];
if ( isset( $webData->girl_full[ $girl_id ] ) )
{	$gcdat = $webData->girl_full[ $girl_id ];
}

$webData->getShopOriginalSelect();



$where_f = " AND  ff != 0  AND  ff != 5";

$where_d = "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ $stda ][ 0 ] );
$where_d .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $edda ][ 0 ] );

$where = $where_b.$where_f.$where_d;
$rsfdat = Array();
$rtn = $mysql->select( "*" , "ReserveShopFilled" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rsfdat[ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] = $data;
}


$rsv_chk = Array();
$rsv_cnt = Array();

if ( isset( $r_setting[ 15 ] )  &&  Trim( $r_setting[ 15 ] ) != "" )
{	
	$slot_setting = explode( "\n" , $r_setting[ 15 ] );
	$onetime_slot_limit = Trim( $slot_setting[ 0 ] );
	$count_limit_force = "yes";
	if ( isset( $slot_setting[ 1 ] )  &&  Trim( $slot_setting[ 1 ] ) == "1" )
	{	$count_limit_force = "no";
	}
	$stop_slot_display = "TEL";
	if ( isset( $slot_setting[ 2 ] )  &&  Trim( $slot_setting[ 2 ] ) == "2" )
	{	$stop_slot_display = "×";
	}
}

if ( isset( $count_limit_force )  &&  $onetime_slot_limit != "0" )
{	
	$get_idli = Array();
	
	$sche_fixed = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  girl_id in (SELECT girl_id FROM GirlDataBasic WHERE shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  open_flag = 1 )";
	$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$sche_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
		if ( !in_array( $data[ 'girl_id' ] , $get_idli ) )
		{	$get_idli[] = $data[ 'girl_id' ];
		}
	}
	
	$sche_reg = Array();
	$sche_ng = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  girl_id in (SELECT girl_id FROM GirlDataBasic WHERE shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  open_flag = 1 )";
		$where .= $where_d;
	$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'off_flag' ] == "1" )
		{	$sche_ng[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
		} else
		{	$sche_reg[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
		}
		
		if ( !in_array( $data[ 'girl_id' ] , $get_idli ) )
		{	$get_idli[] = $data[ 'girl_id' ];
		}
	}
	
	$sche_list = Array();
	foreach ( $get_idli as $oneid )
	{	
		foreach ( $this_week as $i => $oneday )
		{	$dayk = Str_Replace( "-" , "" , $oneday[ 0 ] );
			if ( isset( $sche_ng[ $oneid ][ $oneday[ 0 ] ] ) )
			{	
			} else if ( isset( $sche_reg[ $oneid ][ $oneday[ 0 ] ] ) )
			{	$sche_list[ $oneid ][ $dayk ] = $sche_reg[ $oneid ][ $oneday[ 0 ] ];
			} else if ( isset( $sche_fixed[ $oneid ][ $oneday[ 1 ] ] ) )
			{	$sche_list[ $oneid ][ $dayk ] = $sche_fixed[ $oneid ][ $oneday[ 1 ] ];
			}
			
		}
	}
	
	$clm = "*";
	$where = "shop_id = ".$shop_id."  AND  ff = 1";
		$where .= $where_d;
		if ( isset( $count_limit_force )  &&  $count_limit_force == "no" )
		{	$where .= "  AND (ft = 113  OR rcl_id != '')";
		}
	
	$rtn = $mysql->select( $clm , "ReserveGirlFilled" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	
		if ( isset( $sche_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] ) )
		{	$sche = $sche_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ];
			$chst = (int)( $sche[ 'st_h' ].Str_pad( $sche[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			$chet = (int)( $sche[ 'ed_h' ].Str_pad( $sche[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			if ( $data[ 'sche_time' ] >= $chst  &&  ( $data[ 'sche_time' ] < $chet  ||  $chet == 0 ) )
			{	if ( !isset( $rsv_cnt[ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] ) )
				{	$rsv_cnt[ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] = 0;
				}
				$rsv_cnt[ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ]++;
			}
		}
	}
	
	foreach ( $rsv_cnt as $sdate => $stl )
	{	foreach ( $stl as $stime => $scnt )
		{	if ( $scnt >= $onetime_slot_limit )
			{	$rsv_chk[ $sdate ][ $stime ] = 1;
			}
		}
	}
	
}


$where_g = "  AND  girl_id = ".$girl_id;

$where = $where_b.$where_g.$where_f.$where_d;

$rgfdat = Array();
$rtn = $mysql->select( "*" , "ReserveGirlFilled" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rgfdat[ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] = $data;
}
$debug_log = $where;

$buf_time = "530";
$chk_res = "";
$time_next = Array();
$time_list = Array();
$time_div = Array( "00" , "30" );
for( $t = $shop_data[ 'time_o' ]; $t < $shop_data[ 'time_c' ];  $t++ )
{	foreach ( $time_div as $onediv )
	{	$cht = $t.$onediv;
		if ( isset( $_REQUEST[ 'time' ] )  &&  $_REQUEST[ 'time' ] == $cht )
		{	$chk_res = "ok";
		}
		if ( $chk_res == "ok" )
		{	$time_list[ Str_pad( $cht , 2 , "0" , STR_PAD_LEFT ) ] = $t.":".$onediv;
		}
		$time_next[ $buf_time ] = $cht;
		$buf_time = $cht;
	}
}

$rsv_notes = "";
if ( isset( $r_setting[ 14 ] ) )
{	$rsv_notes = $r_setting[ 14 ];
}

/*

0: 全体枠
 1: (0)キャスト情報枠
 2: (0)日時帯
  3: (2)1日あたり
 4: (0)1時間帯分
  5: (4)1日あたり

*/

##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];


// ------------------------------------------------

$date_band_part = "";
$band_oneday_repeats = "";
if ( isset( $cmptd[ 2 ] ) )
{	foreach ( $this_week as $i => $oneday )
	{	
		$schedule_w_color = make_weekday_class( $holidays , SubStr( $oneday[ 0 ] , 0 , 4 ) , SubStr( $oneday[ 0 ] , 5 , 2 ) , SubStr( $oneday[ 0 ] , 8 , 2 ) , $oneday[ 1 ] );
		
		if ( isset( $accept_notes[ $i ] ) )
		{	$accept_name = $accept_notes[ $i ];
			$accept_class = $accept_color[ $i ];
		} else
		{	$accept_name = $anote_sbsc;
			$accept_class = $sbsc_accept;
		}
		
		$repl_bfr = Array
		(	"1" => "%%%--weekday_class--%%%"
		,	"2" => "%%%--weekday_name--%%%"
		,	"3" => "%%%--date_month--%%%"
		,	"4" => "%%%--date_day--%%%"
		,	"5" => "%%%--day_after--%%%"
		,	"6" => "%%%--accept_name--%%%"
		,	"7" => "%%%--accept_class--%%%"
		#,	"" => "%%%----%%%"
		);
		$repl_aft = Array
		(	"1" => $schedule_w_color		# "%%%--weekday_class--%%%"
		,	"2" => $weekday_arr[ $oneday[ 1 ] ]		# "%%%--weekday_name--%%%"
		,	"3" => (int)SubStr( $oneday[ 0 ] , 5 , 2 )		# "%%%--date_month--%%%"
		,	"4" => (int)SubStr( $oneday[ 0 ] , 8 , 2 )		# "%%%--date_day--%%%"
		,	"5" => $i		# "%%%--day_after--%%%"
		,	"6" => $accept_name		# "%%%--accept_name--%%%"
		,	"7" => $accept_class		# "%%%--accept_class--%%%"
		);
		$band_oneday_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 2 ] );
		
	}
	
}
$repl_bfr = Array
(	 "1" => "%%%--band_oneday_repeats--%%%"
,	 "2" => "%%%--today_date_m--%%%"
,	 "3" => "%%%--today_date_d--%%%"
,	 "4" => "%%%--today_date_w--%%%"
,	 "5" => "%%%--today_dw_class--%%%"
,	 "6" => "%%%--tomorrow_date_m--%%%"
,	 "7" => "%%%--tomorrow_date_d--%%%"
,	 "8" => "%%%--tomorrow_date_w--%%%"
,	 "9" => "%%%--tomorrow_dw_class--%%%"
);
$repl_aft = Array
(	 "1" => $band_oneday_repeats		# "%%%--band_oneday_repeats--%%%"
,	 "2" => $today_date_m		# "%%%--today_date_m--%%%"
,	 "3" => $today_date_d		# "%%%--today_date_d--%%%"
,	 "4" => $today_date_w		# "%%%--today_date_w--%%%"
,	 "5" => $today_date_c		# "%%%--today_dw_class--%%%"
,	 "6" => $tomorrow_date_m		# "%%%--tomorrow_date_m--%%%"
,	 "7" => $tomorrow_date_d		# "%%%--tomorrow_date_d--%%%"
,	 "8" => $tomorrow_date_w		# "%%%--tomorrow_date_w--%%%"
,	 "9" => $tomorrow_date_c		# "%%%--tomorrow_dw_class--%%%"
);
$date_band_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );



$girl_day_repeats = "";
$girl_day_repeats_short = "";
$time_passed = "";
$time_div = Array( "00" , "30" );
for( $t = $shop_data[ 'time_o' ]; $t < $shop_data[ 'time_c' ];  $t++ )
{	foreach ( $time_div as $onediv )
	{	$tit = Str_pad( $t , 2 , "0" , STR_PAD_LEFT ).":".$onediv;
		$one_time_day_repeats = "";
		$cht = $t.$onediv;
		
		$timeok = "";
		foreach ( $this_week as $i => $oneday )
		{	
			if ( isset( $accept_color[ $i ] ) )
			{	$dstatus = $accept_color[ $i ];
			} else
			{	$dstatus = $sbsc_accept;
			}
			
			$sche_ok = "";
			if ( isset( $weekSche[ $oneday[ 0 ] ] ) )
			{	$scdat = $weekSche[ $oneday[ 0 ] ];
				
				if ( !isset( $scdat[ 'time_undecided' ] )  ||  $scdat[ 'time_undecided' ] != "1" )
				{	if ( !isset( $scdat[ 'other_shop' ] )  ||  $scdat[ 'other_shop' ] == "0"  ||  ( isset( $double_cast_rsv_ok[ $shop_id ] )  &&  in_array( $scdat[ 'other_shop' ] , $double_cast_rsv_ok[ $shop_id ] ) ) )
					{	if ( $scdat[ 'st_h' ] == 77  ||  $scdat[ 'st_h' ] < $t  ||  ( $scdat[ 'st_h' ] == $t  &&  $scdat[ 'st_m' ] <= (int)$onediv ) )
						{	if ( $scdat[ 'ed_h' ] == 0  ||  $scdat[ 'ed_h' ] > $t  ||  ( $scdat[ 'ed_h' ] == $t  &&  $scdat[ 'ed_m' ] > (int)$onediv ) )
							{	# 出勤該当
								$tod = Str_Replace( "-" , "" , $oneday[ 0 ] );
								
								$timeok = "ok";
								$time_passed = "ok";
								if  ( !isset( $rsv_chk[ $tod ][ (int)$cht ] )  &&  !isset( $rsfdat[ $tod ][ $cht ] )  &&  !isset( $rgfdat[ $tod ][ $cht ] ) )
								{	$sche_ok = "ok";
									$date_dir = Str_Replace( "-" , "" , SubStr( $oneday[ 0 ] , 5 , 5 ) );
									
									$tstatus = "open";
									$tvalue = "〇";
									$link_href = "id=\"reserve-ok_".$date_dir."_".$cht."\"";
									$link_class = "reserve-ok";
								} else if 	(
												(	!isset( $rsv_chk[ $tod ][ (int)$cht ] )
												 && (	( isset( $rsfdat[ $tod ][ (int)$cht ] )  &&  $rsfdat[ $tod ][ (int)$cht ][ 'ff' ] == "3" )
													 || ( isset( $rgfdat[ $tod ][ $cht ] )  &&  $rgfdat[ $tod ][ $cht ][ 'ff' ] == "3" )
													)
												)
											 || 
												(	isset( $rsv_chk[ $tod ][ (int)$cht ] )
												 && $stop_slot_display == "TEL"
												 && ( !isset( $rsfdat[ $tod ][ $cht ] )  ||  $rsfdat[ $tod ][ (int)$cht ][ 'ff' ] == "3" )
												 && ( !isset( $rgfdat[ $tod ][ $cht ] )  ||  $rgfdat[ $tod ][ (int)$cht ][ 'ff' ] == "3" )
												)
											)
								{	$sche_ok = "ng";
									$tstatus = "tel";
									$tvalue = "TEL";
									$link_href = "";
									$link_class = "link-none";
								} else
								{	$sche_ok = "ng";
									$tstatus = "close";
									$tvalue = "×";
									$link_href = "";
									$link_class = "link-none";
								}
								
								
								
							}
						}
					}
				}
				
			}
			
			if ( $sche_ok == "" )
			{	$tstatus = "today_past";
				$tvalue = "-";
				$link_href = "";
				$link_class = "link-none";
			}
			
			if ( $cht == 2330 )
			{	$link_href = "";
				$link_class = "link-none";
				
				if ( $tvalue == "〇" )
				{	$tstatus = "tel";
					$tvalue = "TEL";
				}
				
			}
			
			$repl_bfr = Array
			(	"1" => "%%%--day_status--%%%"
			,	"2" => "%%%--time_status--%%%"
			,	"3" => "%%%--time_value--%%%"
			,	"4" => "%%%--link_href--%%%"
			,	"5" => "%%%--link_class--%%%"
			#,	"" => "%%%----%%%"
			);
			$repl_aft = Array
			(	"1" => $dstatus		# "%%%--day_status--%%%"
			,	"2" => $tstatus		# "%%%--time_status--%%%"
			,	"3" => $tvalue		# "%%%--time_value--%%%"
			,	"4" => $link_href		# "%%%--link_href--%%%"
			,	"5" => $link_class		# "%%%--link_class--%%%"
			);
			$one_time_day_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 4 ] );
			
		}
		
		$repl_bfr = Array
		(	"1" => "%%%--target_time--%%%"
		,	"2" => "%%%--one_time_day_repeats--%%%"
		#,	"3" => "%%%----%%%"
		#,	"" => "%%%----%%%"
		);
		$repl_aft = Array
		(	"1" => $tit		# "%%%--one_time_day_repeats--%%%"
		,	"2" => $one_time_day_repeats		# "%%%--one_time_day_repeats--%%%"
		);
		$girl_day_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 3 ] );
		
		#if ( $timeok == "ok"  &&  $time_passed != "ok" )
		if ( $timeok == "ok" )
		{	
			$girl_day_repeats_short .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 3 ] );
			
			
		}
		
	}
	
}
#$repl_bfr = Array
#(	"1" => "%%%--date_band_part--%%%"
#,	"2" => "%%%--girl_day_repeats--%%%"
#,	"3" => "%%%--dr_default_display--%%%"
##,	"" => "%%%----%%%"
#);
#$repl_aft = Array
#(	"1" => $date_band_part		# "%%%--date_band_part--%%%"
#,	"2" => $girl_day_repeats		# "%%%--girl_day_repeats--%%%"
#,	"3" => $dr_default_display		# "%%%--dr_default_display--%%%"
#);
#$sche_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );

$no_schedule_error = "";
if ( $time_passed != "ok" )
{	
	$repl_bfr = Array
	(	"12" => "%%%--girldat_name--%%%"		# 名前への置換
	);
	$repl_aft = Array
	(	"12" => $onedat[ 'name' ]		# "%%%--girldat_name--%%%"	
	);
	$no_schedule_error = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
}

$time_select_error = "";
if ( isset( $select_error_message )  &&  $select_error_message != "" )
{	
	$repl_bfr = Array
	(	 "1" => "%%%--select_error_message--%%%"
	,	"12" => "%%%--girldat_name--%%%"		# 名前への置換
	);
	$repl_aft = Array
	(	 "1" => $select_error_message		# "%%%--select_error_message--%%%"
	,	"12" => $onedat[ 'name' ]		# "%%%--girldat_name--%%%"	
	);
	$time_select_error = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 6 ] );
	
	
	
}

if ( $shop_data[ 'temp_num' ] == "1" )
{	$gdat_prof_url = $dual_domain_dir."/profile/".$onedat[ 'photo_key' ]."/";
} else
{	$gdat_prof_url = $dual_domain_dir."/profile.html?girl=".$onedat[ 'photo_key' ];
}

# 年齢非表示対応
if ( (int)$gbdat[ 'age' ] > 17 )
{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
	$girldat_ks_age = $gbdat[ 'age' ]."歳";
	$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
} else
{	$girldat_mk_age = "";
	$girldat_ks_age = "";
	$girldat_mk_ks_age = "";
}

if ( Count( $webData->sorg ) > 0 )
{	$cmptd[ 0 ] = $webData->replaceShopOriginalSelect( $cmptd[ 0 ] , $girl_id );
}

// ------------------------------------------------
$mainpart_repl_bfr = Array
(	 "1" => "%%%--date_band_part--%%%"
,	 "2" => "%%%--girl_day_repeats--%%%"
,	 "3" => "%%%--girl_day_repeats_short--%%%"
,	 "5" => "%%%--no_schedule_error--%%%"
,	 "6" => "%%%--time_select_error--%%%"
,	"10" => "%%%--girldat_photo_key--%%%"	# 
,	"11" => "%%%--girldat_prof_url--%%%"	# 
,	"12" => "%%%--girldat_name--%%%"		# 名前への置換
,	"13" => "%%%--girldat_age--%%%"			# 年齢への置換
,	"14" => "%%%--girldat_photo_s--%%%"		# ミニ写真URLへの置換
,	"15" => "%%%--girldat_photo_l--%%%"		# 一覧用写真URLへの置換
,	"21" => "%%%--girldat_size_tall--%%%"	# 身長への置換
,	"22" => "%%%--girldat_size_bust--%%%"	# バストサイズへの置換
,	"23" => "%%%--girldat_size_cup--%%%"	# バストカップへの置換
,	"24" => "%%%--girldat_size_waist--%%%"	# ウェストサイズへの置換
,	"25" => "%%%--girldat_size_hip--%%%"	# ヒップサイズへの置換
,	"30" => "%%%--girldat_catch_copy--%%%"	# 一行キャッチコピーへの置換
,	"42" => "%%%--today_date_m--%%%"
,	"43" => "%%%--today_date_d--%%%"
,	"44" => "%%%--today_date_w--%%%"
,	"45" => "%%%--today_dw_class--%%%"
,	"46" => "%%%--tomorrow_date_m--%%%"
,	"47" => "%%%--tomorrow_date_d--%%%"
,	"48" => "%%%--tomorrow_date_w--%%%"
,	"49" => "%%%--tomorrow_dw_class--%%%"
,	"51" => "%%%--girldat_mk_age--%%%"
,	"52" => "%%%--girldat_ks_age--%%%"
,	"53" => "%%%--girldat_mk_ks_age--%%%"
,	"94" => "%%%--rsv_notes--%%%"
);
$mainpart_repl_aft = Array
(	 "1" => $date_band_part		# "%%%--date_band_part--%%%"
,	 "2" => $girl_day_repeats		# "%%%--girl_day_repeats--%%%"
,	 "3" => $girl_day_repeats_short		# "%%%--girl_day_repeats_short--%%%"
,	 "5" => $no_schedule_error		# "%%%--no_schedule_error--%%%"
,	 "6" => $time_select_error		# "%%%--time_select_error--%%%"
,	"10" => $onedat[ 'photo_key' ]		# "%%%--girldat_photo_key--%%%"
,	"11" => $gdat_prof_url		# "%%%--girldat_prof_url--%%%"
,	"12" => $onedat[ 'name' ]		# "%%%--girldat_name--%%%"
,	"13" => $onedat[ 'age' ]		# "%%%--girldat_age--%%%"
,	"14" => $onedat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
,	"15" => $onedat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
,	"21" => $onedat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
,	"22" => $onedat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
,	"23" => $bustCup_list[ $onedat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
,	"24" => $onedat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
,	"25" => $onedat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
,	"30" => $onedat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
,	"42" => $today_date_m		# "%%%--today_date_m--%%%"
,	"43" => $today_date_d		# "%%%--today_date_d--%%%"
,	"44" => $today_date_w		# "%%%--today_date_w--%%%"
,	"45" => $today_date_c		# "%%%--today_dw_class--%%%"
,	"46" => $tomorrow_date_m		# "%%%--tomorrow_date_m--%%%"
,	"47" => $tomorrow_date_d		# "%%%--tomorrow_date_d--%%%"
,	"48" => $tomorrow_date_w		# "%%%--tomorrow_date_w--%%%"
,	"49" => $tomorrow_date_c		# "%%%--tomorrow_dw_class--%%%"
,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
,	"94" => $rsv_notes		# "%%%--rsv_notes--%%%"
);

######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
include( "/drd/_temp/1/__templete_main.php" );
?>