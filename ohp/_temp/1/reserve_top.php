<?php
######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
include( "/drd/_temp/1/__templete_app.php" );
######################################### 
include_once( "/drd/_temp/1/reserve__common.php" );
#include_once( "/drd/_temp/".$shop_data[ 'temp_num' ]."/reserve__common.php" );

$open_gid_list = Array();
$where = $where_b."  AND  open_flag = 1";
$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$open_gid_list[] = $data[ 'girl_id' ];
}

$add_gid = Array();

$tmp_fixed_d = Array();		# 日ごと用
$tmp_fixed_g = Array();		# キャストごと用
$tmp_fixed_t = Array();		# 割り込み用
# 固定シフトを確認
$clm = "ScheduleFixed.*,GirlDataBasic.open_flag";
$tbl = "ScheduleFixed";
	$tbl .= " LEFT JOIN GirlDataBasic ON ScheduleFixed.girl_id = GirlDataBasic.girl_id";
$where = "GirlDataBasic.open_flag = 1  AND  ScheduleFixed.shop_id = ".$shop_id."  AND  ScheduleFixed.EFFECTIVE_FLAG = 1  AND  ScheduleFixed.weekday != 9";
$ext = " ORDER BY ScheduleFixed.st_h ASC , ScheduleFixed.st_m ASC , ScheduleFixed.ed_h ASC , ScheduleFixed.ed_m ASC";
$rtn = $mysql->select( $clm , $tbl , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
	
	if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
	{	
		$data[ 'ed_h' ] = 0;
		$data[ 'ed_d' ] = 0;
		
	}
	$tmp_fixed_d[ $data[ 'weekday' ] ][ $data[ 'girl_id' ] ] = $data;
	$tmp_fixed_g[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
	$tmp_fixed_t[ $data[ 'weekday' ] ][ $timecode ][ $data[ 'girl_id' ] ] = $data;
	if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
	{	$add_gid[] = $data[ 'girl_id' ];
	}
}

$sche_data_d = Array();
$sche_data_g = Array();
$sche_data_t = Array();
$ng_list = Array();
# 出勤登録を検索
$clm = "*";
$tbl = "ScheduleRegist";
$where = $where_b;
$where .= "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ $stda ][ 0 ] );
$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $edda ][ 0 ] );
if ( isset( $double_cast_rsv_ok[ $shop_id ] ) )
{	
	if ( Count( $double_cast_rsv_ok[ $shop_id ] ) == 1 )
	{	$where .= "  AND  ( other_shop is NULL  OR  other_shop = 0  OR  other_shop = ".$double_cast_rsv_ok[ $shop_id ][ 0 ]." )";
	} else
	{	$where .= "  AND  ( other_shop is NULL  OR  other_shop = 0  OR  other_shop in (".implode( "," , $double_cast_rsv_ok[ $shop_id ] ).") )";
	}
} else
{	$where .= "  AND  ( other_shop is NULL  OR  other_shop = 0 )";
}
$ext = " ORDER BY st_h ASC , st_m ASC , ed_h ASC , ed_m ASC";
$rtn = $mysql->select( $clm , $tbl , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
	
	if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
	{	
		$data[ 'ed_h' ] = 0;
		$data[ 'ed_d' ] = 0;
		
	}
	
	if ( $data[ 'off_flag' ] == "1" )
	{	$ng_list[ $data[ 'sche_date' ] ][ $data[ 'girl_id' ] ] = "yes";
	} else
	{	$sche_data_d[ $data[ 'sche_date' ] ][ $data[ 'girl_id' ] ] = $data;
		$sche_data_g[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
		$sche_data_t[ $data[ 'sche_date' ] ][ $timecode ][ $data[ 'girl_id' ] ] = $data;
		if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
		{	$add_gid[] = $data[ 'girl_id' ];
		}
	}
}

$where_f = "  AND  ff not in (0,5)";

#$where_d = "  AND  sche_date = ".Str_Replace( "-" , "" , $_REQUEST[ 'tdate' ] );
$where_d = "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ $stda ][ 0 ] );
$where_d .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $edda ][ 0 ] );

$where = $where_b.$where_f.$where_d;
#$ext = " ORDER BY ";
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


$where_g = "  AND  girl_id in (".implode( "," , $add_gid ).")";


$nowtime = Date( "Hi" );
#echo $nowtime."<br>\n";
if ( $shop_data[ 'time_o' ] == 77 )
{	$shop_data[ 'time_o' ] = $shop_data[ 'time_s' ];
}
if ( $shop_id == 19 )
#if ( $shop_data[ 'time_c' ] < $shop_data[ 'time_o' ] )
{	$shop_data[ 'time_c' ] = 24;
}
$st_time_list = Array();
$tt = 0;
for ( $i = $shop_data[ 'time_o' ];  $i < 24;  $i++ )
{	$st_time_list[ $tt ] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
	$tt++;
	$st_time_list[ $tt ] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
	$tt++;
}
	$end_time_max = 24 + $shop_data[ 'time_c' ];
$gorder = Array();
$sche_data_day = Array();
$sche_data_girl = Array();
$cnt_check_list = Array();
# 週間表示用
foreach ( $this_week as $key => $oneday )
{	
	if ( $key == 0 )
	{	$oatoga_hyuigo = Array();
	}
	foreach ( $st_time_list as $tc => $timecode )
	{
		if ( isset( $sche_data_t[ $oneday[ 0 ] ][ $timecode ] )  ||  isset( $tmp_fixed_t[ $oneday[ 1 ] ][ $timecode ] ) )
		{	
			if ( isset( $sche_data_t[ $oneday[ 0 ] ][ $timecode ] ) )
			{	foreach ( $sche_data_t[ $oneday[ 0 ] ][ $timecode ] as $gid => $schedule )
				{	
						if ( $schedule[ 'ed_h' ] < $shop_data[ 'time_o' ] )
						{	$schedule[ 'ed_h' ] = 0;
							$schedule[ 'ed_m' ] = 0;
						}
						
						$endtime = Str_Pad( $schedule[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $schedule[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
						$endtime_chk = (int)$endtime;
						if ( $endtime_chk < ((int)$shop_data[ 'time_o' ] * 100) )
						{	$endtime_chk += 2400;
						}
						if ( $key != 0  ||  $endtime_chk <= $end_time_max  ||  (int)$nowtime < $endtime_chk )
						{	$sche_data_day[ $oneday[ 0 ] ][] = $schedule;
							$sche_data_girl[ $gid ][ $oneday[ 0 ] ] = $schedule;
							for ( $tk = $tc;  $tk < $tt;  $tk++ )
							{	$chktime = $st_time_list[ $tk ];
								if ( !isset( $rgfdat[ $gid ][ (int)Str_Replace( "-" , "" , $oneday[ 0 ] ) ][ (int)$chktime ] ) )
								{	if ( (int)$chktime < $endtime_chk )
									{	if ( in_array( $gid , $open_gid_list ) )
										{	if ( !isset( $cnt_check_list[ $oneday[ 0 ] ][ (int)$chktime ] ) )
											{	$cnt_check_list[ $oneday[ 0 ] ][ (int)$chktime ] = 1;
											} else
											{	$cnt_check_list[ $oneday[ 0 ] ][ (int)$chktime ]++;
											}
										}
									}
								}
								if ( (int)$chktime == $endtime_chk )
								{		break 1;
								}
							}
							
							if ( !in_array( $gid , $gorder ) )
							{	$gorder[] = $gid;
							}
						} else
						{	$oatoga_hyuigo[] = $schedule;
						}
					
				}
			}
			#echo "tmp_fixed_t[".$oneday[ 1 ]."][".$timecode."]<br>\n";
			if ( isset( $tmp_fixed_t[ $oneday[ 1 ] ][ $timecode ] ) )
			{	foreach ( $tmp_fixed_t[ $oneday[ 1 ] ][ $timecode ] as $gid => $schedule )
				{
					if ( $schedule[ 'ed_h' ] < $shop_data[ 'time_o' ] )
					{	$schedule[ 'ed_h' ] = 0;
						$schedule[ 'ed_m' ] = 0;
					}
					
					$endtime = Str_Pad( $schedule[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $schedule[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					$endtime_chk = (int)$endtime;
					if ( $endtime_chk < ((int)$shop_data[ 'time_o' ] * 100) )
					{	$endtime_chk += 2400;
					}
					if (  !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] )  &&  ( $key != 0  ||  $endtime_chk <= $end_time_max  ||  (int)$nowtime < $endtime_chk ) )
					{	$sche_data_day[ $oneday[ 0 ] ][] = $schedule;
						$sche_data_girl[ $gid ][ $oneday[ 0 ] ] = $schedule;
						for ( $tk = $tc;  $tk < $tt;  $tk++ )
						{	$chktime = $st_time_list[ $tk ];
							if ( !isset( $rgfdat[ $gid ][ (int)Str_Replace( "-" , "" , $oneday[ 0 ] ) ][ (int)$chktime ] ) )
							{	if ( (int)$chktime < $endtime_chk )
								{	if ( in_array( $gid , $open_gid_list ) )
									{	if ( !isset( $cnt_check_list[ $oneday[ 0 ] ][ (int)$chktime ] ) )
										{	$cnt_check_list[ $oneday[ 0 ] ][ (int)$chktime ] = 1;
										} else
										{	$cnt_check_list[ $oneday[ 0 ] ][ (int)$chktime ]++;
										}
									}
								}
							}
							if ( (int)$chktime == $endtime_chk )
							{		break 1;
							}
						}
						
						if ( !in_array( $gid , $gorder ) )
						{	$gorder[] = $gid;
						}
					} else if ( !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] ) )
					{	$oatoga_hyuigo[] = $schedule;
					}
				}
			}
		}
	}
	
	if ( $key == 0  &&  Count( $oatoga_hyuigo ) > 0 )
	{	foreach ( $oatoga_hyuigo as $schedule )
		{	$sche_data_day[ $oneday[ 0 ] ][] = $schedule;
			if ( !in_array( $schedule[ 'girl_id' ] , $gorder ) )
			{	$gorder[] = $schedule[ 'girl_id' ];
			}
		}
		unset( $oatoga_hyuigo );
	}
}

$webData->addGirlListSimple( $gorder );

$webData->getGirlBasicOrder();
$allstar = $webData->getAllGirlOrder();

# cast詳細データ取得
$webData->getGirlDataList();

$webData->getShopOriginalSelect();

$real_order = Array();
foreach ( $gorder as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$real_order[] = $oneid;
	}
}


$time_div = Array( "00" , "30" );
$cnt_chk_list = Array();
$deb = Array();
foreach ( $sche_data_girl as $oneid => $onelist )
{	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gdat = $webData->girl_data[ $oneid ];
		foreach ( $this_week as $i => $oneday )
		{	if ( isset( $onelist[ $oneday[ 0 ] ] ) )
			{	$sche = $onelist[ $oneday[ 0 ] ];
				if ( $sche[ 'ed_h' ] == "0" )
				{	$edh = 24;
				} else
				{	$edh = $sche[ 'ed_h' ];
				}
				for ( $t = $sche[ 'st_h' ];  $t <= $edh;  $t++ )
				{	foreach ( $time_div as $onediv )
					{	$cht = $t.$onediv;
						$deb[ $oneid ][ $oneday[ 0 ] ][ $cht ] = $cht;
						if ( $t == $sche[ 'st_h' ]  &&  $onediv == "00"  &&  $sche[ 'st_m' ] == 30 )
						{	
						} else if ( $t == $sche[ 'ed_h' ]  &&  ( $onediv == "30"  ||  $sche[ 'ed_m' ] == 0 ) )
						{	
						} else
						{	if ( !isset( $cnt_chk_list[ 'on' ][ $oneday[ 0 ] ][ $cht ] ) )
							{	$cnt_chk_list[ 'on' ][ $oneday[ 0 ] ][ $cht ] = 0;
								$cnt_chk_list[ 'ok' ][ $oneday[ 0 ] ][ $cht ] = 0;
								$cnt_chk_list[ 'tel' ][ $oneday[ 0 ] ][ $cht ] = 0;
							}
							$cnt_chk_list[ 'on' ][ $oneday[ 0 ] ][ $cht ]++;
							
							if ( isset( $rgfdat[ $oneid ][ Str_replace( "-" , "" , $oneday[ 0 ] ) ][ $cht ] ) )
							{	if ( $rgfdat[ $oneid ][ Str_replace( "-" , "" , $oneday[ 0 ] ) ][ $cht ][ 'ff' ] == "3" )
								{	$cnt_chk_list[ 'tel' ][ $oneday[ 0 ] ][ $cht ]++;
								}
							} else
							{	$cnt_chk_list[ 'ok' ][ $oneday[ 0 ] ][ $cht ]++;
							}
						}
					}
				}
			}
		}
	}
}

$rsv_notes = "";
if ( isset( $r_setting[ 14 ] ) )
{	$rsv_notes = $r_setting[ 14 ];
}



$where = $where_b.$where_f.$where_d;
$rgfdat = Array();
$rtn = $mysql->select( "*" , "ReserveGirlFilled" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rgfdat[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] = $data;
	
	$scd = SubStr( $data[ 'sche_date' ] , 0 , 4 )."-".SubStr( $data[ 'sche_date' ] , 4 , 2 )."-".SubStr( $data[ 'sche_date' ] , 6 , 2 );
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
		{	$where .= "  AND (ft = 113  OR (rcl_id != '' AND rcl_id is not NULL) )";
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

##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );

$cmptd = $pdhtml[ $htmlFreePageCode ];

if ( isset( $_REQUEST[ 'cast' ] )  &&  $_REQUEST[ 'cast' ] == "def" )
{	$dr_default_display = "none";
	$dr_btn_class = "r";
	$gr_default_display = "block";
	$gr_btn_class = "n";
} else
{	$dr_default_display = "block";
	$dr_btn_class = "n";
	$gr_default_display = "none";
	$gr_btn_class = "r";
}

// ------------------------------------------------
$date_route_part = "";

$date_band_part = "";
$band_oneday_repeats = "";
if ( isset( $cmptd[ 4 ] ) )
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
		$band_oneday_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 4 ] );
		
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
,	"16" => "%%%--day_at_date_m--%%%"
,	"17" => "%%%--day_at_date_d--%%%"
,	"18" => "%%%--day_at_date_w--%%%"
,	"19" => "%%%--day_at_dw_class--%%%"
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
,	"16" => $day_at_date_m		# "%%%--day_at_date_m--%%%"
,	"17" => $day_at_date_d		# "%%%--day_at_date_d--%%%"
,	"18" => $day_at_date_w		# "%%%--day_at_date_w--%%%"
,	"19" => $day_at_date_c		# "%%%--day_at_dw_class--%%%"
);
$date_band_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 3 ] );



$shopfill_part = "";
$shop_day_repeats = "";
$nowtime = (int)Date( "Hi" );
for( $t = $shop_data[ 'time_o' ]; $t < $shop_data[ 'time_c' ];  $t++ )
{	foreach ( $time_div as $onediv )
	{	$tit = Str_pad( $t , 2 , "0" , STR_PAD_LEFT ).":".$onediv;
		$one_time_day_repeats = "";
		$cht = $t.$onediv;
		
		foreach ( $this_week as $i => $oneday )
		{	
			if ( isset( $accept_color[ $i ] ) )
			{	$dstatus = $accept_color[ $i ];
			} else
			{	$dstatus = $sbsc_accept;
			}
			
			#if ( !isset( $rsfdat[ Str_Replace( "-" , "" , $oneday[ 0 ] ) ][ $cht ] )  &&  isset( $cnt_check_list[ $oneday[ 0 ] ][ $cht ] ) )
			$chkdate = Str_Replace( "-" , "" , $oneday[ 0 ] );
			if 	(	!isset( $rsfdat[ $chkdate ][ $cht ] )
				 && !isset( $rsv_chk[ $chkdate ][ $cht ] )
				 && isset( $cnt_chk_list[ 'ok' ][ $oneday[ 0 ] ][ $cht ] )
				 && $cnt_chk_list[ 'ok' ][ $oneday[ 0 ] ][ $cht ] > 0 
				)
			{	$tstatus = "open";
				#$tvalue = $cnt_check_list[ $oneday[ 0 ] ][ $cht ];
				$tval_c = $cnt_chk_list[ 'ok' ][ $oneday[ 0 ] ][ $cht ];
				if ( $tval_c < 3 )
				{	$tval_m = "△";
				} else if ( $tval_c < 5 )
				{	$tval_m = "〇";
				} else
				{	$tval_m = "◎";
				}
				
				$tvalue = "〇";
				$link_href = "href=\"".$dual_domain_dir."/reserve/date/".Str_Replace( "-" , "" , SubStr( $oneday[ 0 ] , 5 , 5 ) )."/".$cht."/\"";
				$link_class = "";
			} else if	(	(	!isset( $rsv_chk[ $chkdate ][ $cht ] )
							 && (	( isset( $rsfdat[ $chkdate ][ $cht ][ 'ff' ] )  &&  $rsfdat[ $chkdate ][ $cht ][ 'ff' ] == "3" )
				 				 || ( isset( $cnt_chk_list[ 'tel' ][ $oneday[ 0 ] ][ $cht ] )  &&  $cnt_chk_list[ 'tel' ][ $oneday[ 0 ] ][ $cht ] > 0 )
								)
							)
						 || (	isset( $rsv_chk[ $chkdate ][ $cht ] )
							 && $stop_slot_display == "TEL"
							)
						)
			{	$tstatus = "tel";
				$tvalue = "TEL";
				$tval_m = "TEL";
				$tval_c = "TEL";
				$link_href = "";
				$link_class = "";
			} else
			{	$tstatus = "close";
				$tvalue = "×";
				$tval_m = "×";
				$tval_c = "×";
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
			,	"6" => "%%%--time_val_mark--%%%"
			,	"7" => "%%%--time_val_count--%%%"
			#,	"" => "%%%----%%%"
			);
			$repl_aft = Array
			(	"1" => $dstatus		# "%%%--day_status--%%%"
			,	"2" => $tstatus		# "%%%--time_status--%%%"
			,	"3" => $tvalue		# "%%%--time_value--%%%"
			,	"4" => $link_href		# "%%%--link_href--%%%"
			,	"5" => $link_class		# "%%%--link_class--%%%"
			,	"6" => $tval_m		# "%%%--time_val_mark--%%%"
			,	"7" => $tval_c		# "%%%--time_val_count--%%%"
			);
			$one_time_day_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 6 ] );
		}
		
		if ( $nowtime > $cht )
		{	$now_time_passed = "past";
		} else
		{	$now_time_passed = "future";
		}
		
		$repl_bfr = Array
		(	"1" => "%%%--target_time--%%%"
		,	"2" => "%%%--one_time_day_repeats--%%%"
		,	"3" => "%%%--now_time_passed--%%%"
		#,	"" => "%%%----%%%"
		);
		$repl_aft = Array
		(	"1" => $tit		# "%%%--one_time_day_repeats--%%%"
		,	"2" => $one_time_day_repeats		# "%%%--one_time_day_repeats--%%%"
		,	"3" => $now_time_passed		# "%%%--now_time_passed--%%%"
		);
		$shop_day_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
		
	}
	
}
$repl_bfr = Array
(	"1" => "%%%--date_band_part--%%%"
,	"2" => "%%%--shop_day_repeats--%%%"
,	"3" => "%%%--dr_default_display--%%%"
,	"94" => "%%%--rsv_notes--%%%"
#,	"" => "%%%----%%%"
);
$repl_aft = Array
(	"1" => $date_band_part		# "%%%--date_band_part--%%%"
,	"2" => $shop_day_repeats		# "%%%--shop_day_repeats--%%%"
,	"3" => $dr_default_display		# "%%%--dr_default_display--%%%"
,	"94" => $rsv_notes		# "%%%--rsv_notes--%%%"
);
$date_route_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );

// ------------------------------------------------
$girl_route_part = "";



# pager
$gr_pager_part = "";
$gr_pager_sub = "";
$q = 1;
$perpage = 15;
$all_girl_cnt = Count( $real_order );
if ( $all_girl_cnt > $perpage )
{	
		$offset = 0;
	
	# ページ名の最大(余り前提)
	$q = (int)( $all_girl_cnt / $perpage );
	# 余り
	$s = ( $all_girl_cnt % $perpage );
	
	if ( $s == 0 )
	{	$q--;
	}
	
	$pager_main = "";
	$pager_sub = "";
	$pager_main .= "\t<li id=\"to_prev_page\" class=\"pnbtn_no\">←　前へ</li>\n";
	$pager_sub .= "\t<li id=\"to_prev_sub\" class=\"pnbtn_no\">←　前へ</li>\n";
	for ( $p = 0;  $p <= $q;  $p++ )
	{	$pn = $p + 1;
		$pager_main .= "\t<li id=\"to_page_".$pn."\" class=\"tp_btn_on\">".$pn."</li>\n";
		$pager_sub .= "\t<li id=\"to_page_".$pn."s\" class=\"tp_btn_on\">".$pn."</li>\n";
		
	}
	$pager_main .= "\t<li id=\"to_next_page\" class=\"pnbtn_on\">次へ　→</li>\n";
	$pager_sub .= "\t<li id=\"to_next_sub\" class=\"pnbtn_on\">次へ　→</li>\n";
	
	$repl_bfr = Array
	(	"1" => "%%%--pager_main--%%%"
	#,	"2" => "%%%----%%%"
	#,	"" => "%%%----%%%"
	);
	$repl_aft = Array
	(	"1" => $pager_main		# "%%%--pager_main--%%%"
	);
	$gr_pager_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 7 ] );
	
	$repl_aft = Array
	(	"1" => $pager_sub		# "%%%--pager_main--%%%"
	);
	$gr_pager_sub = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 7 ] );
	
} else
{	$offset = 0;
	$q = 0;
	$page_cast_cnt_ed = $all_girl_cnt;
}

$page_cast_cnt_st = $offset + 1;
#$page_cast_cnt_ed = $all_girl_cnt;



$onepage_repeats = "";
$op_default_display = "block";
for ( $p = 0;  $p <= $q;  $p++ )
{	$onegirl_repeats = "";
	$page_number = $p + 1;
	#$os = ( $q * $perpage );
	$os = ( $p * $perpage );
	for ( $i = $os;  $i < ($os + $perpage);  $i++  )
	{	if ( isset( $real_order[ $i ] ) )
		{	$oneid = $real_order[ $i ];
			$onedat = $webData->girl_data[ $oneid ];
			$sche_detail_repeats = "";
			
			foreach ( $this_week as $da => $oneday )
			{	$td = $oneday[ 0 ];
				$tw = $oneday[ 1 ];
				if ( isset( $tmp_sc ) )
				{	unset( $tmp_sc );
				}
				
				if ( !isset( $ng_list[ $td ][ $oneid ] ) )
				{	if ( isset( $tmp_fixed_g[ $oneid ][ $tw ] ) )
					{	$tmp_sc = $tmp_fixed_g[ $oneid ][ $tw ];
					} else if ( isset( $sche_data_g[ $oneid ][ $td ] ) )
					{	$tmp_sc = $sche_data_g[ $oneid ][ $td ];
					}
				}
				
				$target_date_m = SubStr( $td , 5 , 2 );
				$target_date_d = SubStr( $td , 8 , 2 );
				$target_date_w = $weekday_arr[ $tw ];
				$target_date_c = make_weekday_class( $holidays , SubStr( $td[ 0 ] , 0 , 4 ) , SubStr( $td , 5 , 2 ) , SubStr( $td , 8 , 2 ) , $tw );
				
				if ( isset( $tmp_sc ) )
				{	$sche_on_mark1 = "〇";
					$sche_on_mark2 = "on";
					$sche_time_div1 = "▼";
					$sche_time_div2 = "～";
					$sche_time_st = $tmp_sc[ 'st_h' ].":".Str_pad( $tmp_sc[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
					
					if ( $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] != 24  &&  $shop_data[ 'time_c' ] > $shop_data[ 'time_o' ]
						  &&  ( $tmp_sc[ 'ed_h' ] == 0  ||  $tmp_sc[ 'ed_h' ] > $shop_data[ 'time_c' ] ) )
					{	$sche_time_ed = "LAST";
					} else
					{	$sche_time_ed = $tmp_sc[ 'ed_h' ].":".Str_pad( $tmp_sc[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
					
				} else
				{	$sche_on_mark1 = "×";
					$sche_on_mark2 = "no";
					$sche_time_div1 = "－";
					$sche_time_div2 = "－";
					$sche_time_st = "";
					$sche_time_ed = "";
				}
				
				$repl_bfr = Array
				(	 "1" => "%%%--target_day_after--%%%"
				,	 "2" => "%%%--target_date_m--%%%"
				,	 "3" => "%%%--target_date_d--%%%"
				,	 "4" => "%%%--target_date_w--%%%"
				,	 "5" => "%%%--target_date_c--%%%"
				,	"11" => "%%%--sche_on_mark1--%%%"
				,	"12" => "%%%--sche_on_mark2--%%%"
				,	"21" => "%%%--sche_time_div1--%%%"
				,	"22" => "%%%--sche_time_div2--%%%"
				,	"31" => "%%%--sche_time_st--%%%"
				,	"32" => "%%%--sche_time_ed--%%%"
				);
				$repl_aft = Array
				(	 "1" => $da		# "%%%--target_day_after--%%%"
				,	 "2" => $target_date_m		# "%%%--target_date_m--%%%"
				,	 "3" => $target_date_d		# "%%%--target_date_d--%%%"
				,	 "4" => $target_date_w		# "%%%--target_date_w--%%%"
				,	 "5" => $target_date_c		# "%%%--target_date_c--%%%"
				,	"11" => $sche_on_mark1		# "%%%--sche_on_mark1--%%%"
				,	"12" => $sche_on_mark2		# "%%%--sche_on_mark2--%%%"
				,	"21" => $sche_time_div1		# "%%%--sche_time_div1--%%%"
				,	"22" => $sche_time_div2		# "%%%--sche_time_div2--%%%"
				,	"31" => $sche_time_st		# "%%%--sche_time_st--%%%"
				,	"32" => $sche_time_ed		# "%%%--sche_time_ed--%%%"
				);
				$sche_detail_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 10 ] );
			}
			
			if ( $shop_data[ 'temp_num' ] == "1" )
			{	$gdat_prof_url = $dual_domain_dir."/profile/".$onedat[ 'photo_key' ]."/";
			} else
			{	$gdat_prof_url = $dual_domain_dir."/profile.html?girl=".$onedat[ 'photo_key' ];
			}
			
			# 年齢非表示対応
			if ( (int)$onedat[ 'age' ] > 17 )
			{	$girldat_mk_age = "(".$onedat[ 'age' ].")";
				$girldat_ks_age = $onedat[ 'age' ]."歳";
				$girldat_mk_ks_age = "(".$onedat[ 'age' ]."歳)";
			} else
			{	$girldat_mk_age = "";
				$girldat_ks_age = "";
				$girldat_mk_ks_age = "";
			}
			
			
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 9 ] , $oneid );
			} else
			{	$girl_part_temp1 = $cmptd[ 9 ];
			}
			
			
			$repl_bfr = Array
			(	 "0" => "%%%--reserve_girl_url--%%%"	# 予約に進む用URL
			,	 "1" => "%%%--girldat_prof_url--%%%"	# 
			,	 "2" => "%%%--girldat_name--%%%"		# 名前への置換
			,	 "3" => "%%%--girldat_age--%%%"			# 年齢への置換
			,	 "4" => "%%%--girldat_photo_s--%%%"		# ミニ写真URLへの置換
			,	 "5" => "%%%--girldat_photo_l--%%%"		# 一覧用写真URLへの置換
			,	"11" => "%%%--girldat_size_tall--%%%"	# 身長への置換
			,	"12" => "%%%--girldat_size_bust--%%%"	# バストサイズへの置換
			,	"13" => "%%%--girldat_size_cup--%%%"	# バストカップへの置換
			,	"14" => "%%%--girldat_size_waist--%%%"	# ウェストサイズへの置換
			,	"15" => "%%%--girldat_size_hip--%%%"	# ヒップサイズへの置換
			,	"20" => "%%%--girldat_catch_copy--%%%"	# 一行キャッチコピーへの置換
			,	"30" => "%%%--sche_detail_repeats--%%%"	# 出勤情報
			,	"51" => "%%%--girldat_mk_age--%%%"
			,	"52" => "%%%--girldat_ks_age--%%%"
			,	"53" => "%%%--girldat_mk_ks_age--%%%"
			);
			$repl_aft = Array
			(	 "0" => $dual_domain_dir."/reserve/cast/".$onedat[ 'photo_key' ]."/"		# "%%%--girldat_prof_url--%%%"
			,	 "1" => $gdat_prof_url		# "%%%--girldat_prof_url--%%%"
			,	 "2" => $onedat[ 'name' ]		# "%%%--girldat_name--%%%"
			,	 "3" => $onedat[ 'age' ]		# "%%%--girldat_age--%%%"
			,	 "4" => $onedat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
			,	 "5" => $onedat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
			,	"11" => $onedat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
			,	"12" => $onedat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
			,	"13" => $bustCup_list[ $onedat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
			,	"14" => $onedat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
			,	"15" => $onedat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
			,	"20" => $onedat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
			,	"30" => $sche_detail_repeats		# "%%%--sche_detail_repeats--%%%"
			,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
			,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
			,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
			);
			$onegirl_repeats .= Str_Replace( $repl_bfr , $repl_aft , $girl_part_temp1 );
			
			$page_cast_cnt_ed = ($i + 1);
		} else
		{		break 1;
		}
	}
	
	$repl_bfr = Array
	(	 "1" => "%%%--page_number--%%%"
	,	 "2" => "%%%--onegirl_repeats--%%%"
	,	 "3" => "%%%--op_default_display--%%%"
	);
	$repl_aft = Array
	(	 "1" => $page_number		# "%%%--page_number--%%%"
	,	 "2" => $onegirl_repeats		# "%%%--onegirl_repeats--%%%"
	,	 "3" => $op_default_display		# "%%%--op_default_display--%%%"
	);
	
	$onepage_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 8 ] );
	
	
	$op_default_display = "none";
}


$repl_bfr = Array
(	"1" => "%%%--onepage_repeats--%%%"
,	"2" => "%%%--gr_default_display--%%%"
,	"3" => "%%%--page_cast_cnt_st--%%%"
,	"4" => "%%%--page_cast_cnt_ed--%%%"
,	"5" => "%%%--page_cast_cnt_all--%%%"
,	"6" => "%%%--gr_pager_part--%%%"
,	"7" => "%%%--gr_pager_sub--%%%"
,	"94" => "%%%--rsv_notes--%%%"
#,	"" => "%%%----%%%"
);
$repl_aft = Array
(	"1" => $onepage_repeats		# "%%%--onepage_repeats--%%%"
,	"2" => $gr_default_display		# "%%%--gr_default_display--%%%"
,	"3" => $page_cast_cnt_st		# "%%%--page_cast_cnt_st--%%%"
,	"4" => $page_cast_cnt_ed		# "%%%--page_cast_cnt_ed--%%%"
,	"5" => $all_girl_cnt		# "%%%--page_cast_cnt_all--%%%"
,	"6" => $gr_pager_part		# "%%%--gr_pager_part--%%%"
,	"7" => $gr_pager_sub		# "%%%--gr_pager_sub--%%%"
,	"94" => $rsv_notes		# "%%%--rsv_notes--%%%"
);
$girl_route_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 2 ] );


// ------------------------------------------------

$mainpart_repl_bfr = Array
(	 "1" => "%%%--sr_default_display--%%%"
,	 "2" => "%%%--sr_btn_class--%%%"
,	 "3" => "%%%--date_route_part--%%%"
,	 "4" => "%%%--gr_default_display--%%%"
,	 "5" => "%%%--gr_btn_class--%%%"
,	 "6" => "%%%--girl_route_part--%%%"
,	 "7" => "%%%--girl_page_count--%%%"
,	"94" => "%%%--rsv_notes--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $dr_default_display
,	 "2" => $dr_btn_class
,	 "3" => $date_route_part		# "%%%--date_route_part--%%%"
,	 "4" => $gr_default_display
,	 "5" => $gr_btn_class
,	 "6" => $girl_route_part		# "%%%--girl_route_part--%%%"
,	 "7" => ( $q + 1 )		# "%%%--girl_page_count--%%%"
,	"94" => $rsv_notes		# "%%%--rsv_notes--%%%"
);


######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
include( "/drd/_temp/1/__templete_main.php" );
?>