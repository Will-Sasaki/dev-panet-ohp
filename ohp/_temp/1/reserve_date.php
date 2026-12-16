<?php
######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
include( "/drd/_temp/1/__templete_app.php" );
######################################### 
include_once( "/drd/_temp/1/reserve__common.php" );
#include_once( "/drd/_temp/".$shop_data[ 'temp_num' ]."/reserve__common.php" );

$chk_res = "";
for ( $i = $stda;  $i <= $edda;  $i++ )
{	$tmpdate = Date( "Y-m-d" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) + $i ) , Date( "Y" ) ) );
	$date_check = Str_Replace( "-" , "" , SubStr( $tmpdate , 5 , 5 ) );
	if ( isset( $_REQUEST[ 'date' ] )  &&  $_REQUEST[ 'date' ] == $date_check )
	{	$chk_res = "ok";
		$target_wday = $this_week[ $i ][ 1 ];
		$target_date = Str_Replace( "-" , "" , $this_week[ $i ][ 0 ] );
		
		$selected_date_y = SubStr( $target_date , 0 , 4 );
		$selected_date_m = (int)SubStr( $target_date , 4 , 2 );
		$selected_date_d = (int)SubStr( $target_date , 6 , 2 );
		$selected_date_w = $weekday_arr[ $target_wday ];
	}
}

if ( $chk_res != "ok" )
{	# 日付NG
	header( "Location: ".$dual_domain_dir."/reserve/" );
		exit;
}


if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
{	#echo $target_date;

}

if ( $shop_id == 19 )
#if ( $shop_data[ 'time_c' ] < $shop_data[ 'time_o' ] )
{	$shop_data[ 'time_c' ] = 24;
}

$selected_wd_class = make_weekday_class( $holidays , $selected_date_y , $selected_date_m , $selected_date_d , $selected_date_w );

$open_time = $shop_data[ 'time_o' ] * 100;
if ( !isset( $_REQUEST[ 'time' ] ) )
{	$_REQUEST[ 'time' ] = $open_time;
}
$selected_time_h = (int)( $_REQUEST[ 'time' ] / 100 );
$selected_time_i = SubStr( $_REQUEST[ 'time' ] , -2 );


$buf_time = "530";
$chk_res = "";
$time_next = Array();
$time_list = Array();
$time_div = Array( "00" , "30" );
for( $t = $shop_data[ 'time_o' ]; $t < $shop_data[ 'time_c' ];  $t++ )
{	foreach ( $time_div as $onediv )
	{	$cht = $t.$onediv;
		if ( $_REQUEST[ 'time' ] == $cht )
		{	$chk_res = "ok";
		}
		if ( $chk_res == "ok" )
		{	$time_list[ Str_pad( $cht , 2 , "0" , STR_PAD_LEFT ) ] = $t.":".$onediv;
		}
		$time_next[ $buf_time ] = $cht;
		$buf_time = $cht;
	}
}
if ( $chk_res != "ok" )
{	# 時間NG
	header( "Location: ".$dual_domain_dir."/reserve/" );
		exit;
}




$tmp_stt = $_REQUEST[ 'time' ] - 100;
if ( $tmp_stt < $open_time )
{	$tmp_stt = $open_time;
}
if ( $tmp_stt < 1000 )
{	$tmp_sts = Str_pad( $tmp_stt , 4 , "0" , STR_PAD_LEFT );
} else
{	$tmp_sts = $tmp_stt;
}


# 有効キャスト
$webData->getGirlBasicOrder();
$allstar = $webData->getAllGirlOrder();

$add_gid = Array();

$tmp_fixed_g = Array();		# キャストごと用
$tmp_fixed_t = Array();		# 割り込み用
# 固定シフトを確認
$clm = "*";
$where = $where_b."  AND  weekday = ".$target_wday;
$ext = " ORDER BY st_h ASC , st_m ASC , ed_h ASC , ed_m ASC";
$rtn = $mysql->select( $clm , "ScheduleFixed" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
	
	if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
	{	
		$data[ 'ed_h' ] = 0;
		$data[ 'ed_d' ] = 0;
		
	}
	$tmp_fixed_g[ $data[ 'girl_id' ] ] = $data;
	$tmp_fixed_t[ $timecode ][ $data[ 'girl_id' ] ] = $data;
	if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
	{	$add_gid[] = $data[ 'girl_id' ];
	}
}


$sche_data_g = Array();
$sche_data_t = Array();
$ng_list = Array();
# 出勤登録を検索
$clm = "*";
$where = $where_b;
$where .= "  AND  sche_date = ".$target_date;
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
$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
	
	if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
	{	
		$data[ 'ed_h' ] = 0;
		$data[ 'ed_d' ] = 0;
		
	}
	if ( $data[ 'off_flag' ] == "1" )
	{	$ng_list[ $data[ 'girl_id' ] ] = "yes";
	} else
	{	$sche_data_g[ $data[ 'girl_id' ] ] = $data;
		$sche_data_t[ $timecode ][ $data[ 'girl_id' ] ] = $data;
		if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
		{	$add_gid[] = $data[ 'girl_id' ];
		}
	}
}

#echo "<!-- ";
#var_dump( $tmp_fixed_g );
#echo " -->\n";

$webData->addGirlListSimple( $add_gid );

# cast詳細データ取得
$webData->getGirlDataList();



$where_f = "  AND  ff not in (0,5)";

#$where_d = "  AND  sche_date = ".Str_Replace( "-" , "" , $_REQUEST[ 'tdate' ] );
$where_d = "  AND  sche_date = ".$target_date;

$where = $where_b.$where_f.$where_d;
#$ext = " ORDER BY ";
$rsfdat = Array();
$rtn = $mysql->select( "*" , "ReserveShopFilled" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rsfdat[ $data[ 'sche_time' ] ] = $data;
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

$sche = Array();
$main_order = Array();
$oatoga_naiyo = Array();
$oatoga_hyuigo = Array();
foreach ( $allstar as $oneid )
{	
	if ( !isset( $ng_list[ $oneid ] ) )
	{	if ( isset( $tmp_fixed_g[ $oneid ] ) )
		{	$sche[ $oneid ] = $tmp_fixed_g[ $oneid ];
		} else if ( isset( $sche_data_g[ $oneid ] )  &&  $sche_data_g[ $oneid ][ 'time_undecided' ] != "1" )
		{	$sche[ $oneid ] = $sche_data_g[ $oneid ];
		}
		
		if ( isset( $sche[ $oneid ] ) )
		{	$chst = $sche[ $oneid ][ 'st_h' ].Str_pad( $sche[ $oneid ][ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			$chet = $sche[ $oneid ][ 'ed_h' ].Str_pad( $sche[ $oneid ][ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
#			echo "<!-- ";
#			echo $chst."/".$_REQUEST[ 'time' ]."/".$chet;
#			echo " -->\n";
			if ( $chst <= $_REQUEST[ 'time' ]  &&  ( (int)$chet == 0  ||  $chet > $_REQUEST[ 'time' ] ) )
			{	$main_order[] = $oneid;
			} else if ( $chet == 0  ||  $chet > $_REQUEST[ 'time' ] )
			{	$oatoga_hyuigo[] = $oneid;
			} else
			{	$oatoga_naiyo[] = $oneid;
			}
		}
		
	}
	
}

$where = $where_b.$where_f.$where_d.$where_g;
#$ext = " ORDER BY ";
$rgfdat = Array();
$rtn = $mysql->select( "*" , "ReserveGirlFilled" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rgfdat[ $data[ 'girl_id' ] ][ $data[ 'sche_time' ] ] = $data;
	
		
/*		
	if ( isset( $count_limit_force )  &&  $onetime_slot_limit != "0" )
	{
		if ( isset( $sche[ $data[ 'girl_id' ] ] ) )
		{	$tmpsc = $sche[ $data[ 'girl_id' ] ];
			$tmpst = (int)( $tmpsc[ 'st_h' ].Str_pad( $tmpsc[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			$tmped = (int)( $tmpsc[ 'ed_h' ].Str_pad( $tmpsc[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			if ( $tmped == 0 )
			{	$tmped = 2400;
			}
			
			if ( $data[ 'ff' ] == "1"  &&  $data[ 'sche_time' ] >= $tmpst  &&  $data[ 'sche_time' ] < $tmped )
			{	if ( $count_limit_force == "yes"  ||  $data[ 'ft' ] == 113  ||  $data[ 'rcl_id' ] != "" )
				{	if ( !isset( $rsv_cnt[ $data[ 'sche_time' ] ] ) )
					{	$rsv_cnt[ $data[ 'sche_time' ] ] = 0;
					}
					$rsv_cnt[ $data[ 'sche_time' ] ]++;
				}
			}
		}
		
	}
	
*/
}

if ( isset( $count_limit_force )  &&  $onetime_slot_limit != "0" )
{	
	$get_idli = Array();
	#$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  open_flag = 1";
	#$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where );
	#while ( $data = mysqli_fetch_assoc( $rtn ) )
	#{	$get_idli[] = $data[ 'girl_id' ];
	#}
	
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
	
	#$clm = "sche_date,sche_time,Count(*) as cnt";
	$clm = "*";
	$where = "shop_id = ".$shop_id."  AND  ff = 1";
		$where .= $where_d;
		if ( isset( $count_limit_force )  &&  $count_limit_force == "no" )
		{	$where .= "  AND (ft = 113  OR rcl_id != '')";
		}
	#$ext = " GROUP BY sche_date,sche_time ORDER BY sche_date ASC,sche_time ASC";
	
	#$rtn = $mysql->select( $clm , "ReserveGirlFilled" , $where , $ext );
	$rtn = $mysql->select( $clm , "ReserveGirlFilled" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	#$tmpc = $data[ 'cnt' ];
		if ( isset( $sche_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] ) )
		{	$t_sche = $sche_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ];
			$chst = (int)( $t_sche[ 'st_h' ].Str_pad( $t_sche[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			$chet = (int)( $t_sche[ 'ed_h' ].Str_pad( $t_sche[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			if ( $data[ 'sche_time' ] >= $chst  &&  ( $data[ 'sche_time' ] < $chet  ||  $chet == 0 ) )
			{	if ( !isset( $rsv_cnt[ $data[ 'sche_time' ] ] ) )
				{	$rsv_cnt[ $data[ 'sche_time' ] ] = 0;
				}
				$rsv_cnt[ $data[ 'sche_time' ] ]++;
			}
		}
	}
	
	foreach ( $rsv_cnt as $stime => $scnt )
	{	if ( $scnt >= $onetime_slot_limit )
		{	$rsv_chk[ $stime ] = 1;
		}
	}
	
}
/*
if ( isset( $count_limit_force )  &&  $onetime_slot_limit != "0" )
{	foreach ( $rsv_cnt as $stime => $scnt )
	{	if ( $scnt >= $onetime_slot_limit )
		{	$rsv_chk[ $stime ] = 1;
		}
	}
	
}
*/




#$ro_make = Array( $main_order );
$ro_make = Array( $main_order , $oatoga_hyuigo );
#$ro_make = Array( $main_order , $oatoga_hyuigo , $oatoga_naiyo );
$real_order = Array();
foreach ( $ro_make as $onelist )
{	foreach ( $onelist as $oneid )
	{	$real_order[] = $oneid;
	}
}

$webData->getShopOriginalSelect();


##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];

// ------------------------------------------------

# pager
$gr_pager_part = "";
$gr_pager_sub = "";
$q = 1;
$perpage = 15;
$all_girl_cnt = Count( $real_order );
if ( $all_girl_cnt > $perpage )
{	#if ( isset( $_REQUEST[ 'page' ] )  &&  is_numeric( $_REQUEST[ 'page' ] )  &&  $_REQUEST[ 'page' ] > 1 )
	#{	$offset = ( $perpage * ( $_REQUEST[ 'page' ] - 1 ) );
	#} else
	#{
		$offset = 0;
	#}
	
	#if ( $offset > $all_girl_cnt )
	#{	$offset = 0;
	#}
	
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
		#if ( $p == 0 )
		#{	$pager_main .= "\t<li id=\"to_page_1\" class=\"tp_btn_no\">".$pn."</li>\n";
		#	
		#} else
		#{
			$pager_main .= "\t<li id=\"to_page_".$pn."\" class=\"tp_btn_on\">".$pn."</li>\n";
			$pager_sub .= "\t<li id=\"to_page_".$pn."s\" class=\"tp_btn_on\">".$pn."</li>\n";
			
		#}
		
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
	$gr_pager_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );
	
	$repl_aft = Array
	(	"1" => $pager_sub		# "%%%--pager_main--%%%"
	);
	$gr_pager_sub = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );
	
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
			
			$scdat = $sche[ $oneid ];
			$chkst = (int)( $scdat[ 'st_h' ].Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			$chked = (int)( $scdat[ 'ed_h' ].Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			
			$sche_time_repeats = "";
			
			
			foreach ( $time_list as $cht => $val )
			{	
				
				
				$sche_ok = "";
				if ( !isset( $scdat[ 'time_undecided' ] )  ||  $scdat[ 'time_undecided' ] != "1" )
				{	if ( $scdat[ 'st_h' ] == 77  ||  $chkst <= (int)$cht )
					{	if ( $scdat[ 'ed_h' ] == 0  ||  $chked > (int)$cht )
						{	# 出勤該当
							
							$timeok = "ok";
							$time_passed = "ok";
							if  (	!isset( $rsfdat[ (int)$cht ] )
								 && !isset( $rsv_chk[ (int)$cht ] )
								 && !isset( $rgfdat[ $oneid ][ (int)$cht ] )
								)
							{	$sche_ok = "ok";
								$date_dir = Str_Replace( "-" , "" , SubStr( $target_date , 4 , 4 ) );
								
								$tstatus = "open";
								$tvalue = "〇";
								$link_href = "id=\"reserve-ok_".$date_dir."_".$cht."_".$onedat[ 'photo_key' ]."\"";
								$link_class = "reserve-ok";
							} else if	(	(	!isset( $rsv_chk[ (int)$cht ] )
											 && (	( isset( $rsfdat[ (int)$cht ][ 'ff' ] )  &&  $rsfdat[ (int)$cht ][ 'ff' ] == "3" )
												 || ( isset( $rgfdat[ $oneid ][ (int)$cht ][ 'ff' ] )  &&  $rgfdat[ $oneid ][ (int)$cht ][ 'ff' ] == "3" )
												)
											)
											 || 
											(	isset( $rsv_chk[ (int)$cht ] )
											 && $stop_slot_display == "TEL"
											 && ( !isset( $rsfdat[ $oneid ][ (int)$cht ] )  ||  $rsfdat[ (int)$cht ][ 'ff' ] == "3" )
											 && ( !isset( $rgfdat[ $oneid ][ (int)$cht ] )  ||  $rgfdat[ $oneid ][ (int)$cht ][ 'ff' ] == "3" )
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
				
				if ( $sche_ok == "" )
				{	$tstatus = "today_past";
					$tvalue = "-";
					$link_href = "";
					$link_class = "link-none";
					#	break 1;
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
				(	"1" => "%%%--target_time--%%%"
				,	"2" => "%%%--time_status--%%%"
				,	"3" => "%%%--time_value--%%%"
				,	"4" => "%%%--link_href--%%%"
				,	"5" => "%%%--link_class--%%%"
				#,	"" => "%%%----%%%"
				);
				$repl_aft = Array
				(	"1" => $val		# "%%%--target_time--%%%"
				,	"2" => $tstatus		# "%%%--time_status--%%%"
				,	"3" => $tvalue		# "%%%--time_value--%%%"
				,	"4" => $link_href		# "%%%--link_href--%%%"
				,	"5" => $link_class		# "%%%--link_class--%%%"
				);
				$sche_time_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 4 ] );
				
				
				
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
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 3 ] , $oneid );
			} else
			{	$girl_part_temp1 = $cmptd[ 3 ];
			}
			
			$repl_bfr = Array
			(	 "0" => "%%%--girldat_photo_key--%%%"	# 予約に進む用URL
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
			,	"40" => "%%%--sche_time_repeats--%%%"
			,	"51" => "%%%--girldat_mk_age--%%%"
			,	"52" => "%%%--girldat_ks_age--%%%"
			,	"53" => "%%%--girldat_mk_ks_age--%%%"
			);
			$repl_aft = Array
			(	 "0" => $onedat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
			,	"40" => $sche_time_repeats		# "%%%--sche_time_repeats--%%%"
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
	
	$onepage_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 2 ] );
	
	
	$op_default_display = "none";
}


$no_schedule_error = "";
$free_reserve_link = "";
if ( Count( $real_order ) == 0 )
{	$page_cast_cnt_st = 0;
	$no_schedule_error = $cmptd[ 6 ];
	
} else
{	$sche_time_repeats = "";
	foreach ( $time_list as $cht => $val )
	{	if  ( !isset( $rsfdat[ (int)$cht ] )  &&  !isset( $rsv_chk[ (int)$cht ] ) )
		{	$date_dir = Str_Replace( "-" , "" , SubStr( $target_date , 4 , 4 ) );
			$tstatus = "open";
			$tvalue = "〇";
			$link_href = "id=\"reserve-ok_".$date_dir."_".$cht."_free-reserve\"";
			$link_class = "reserve-ok";
		} else if 	(	$rsfdat[ (int)$cht ][ 'ff' ] == "3"
					 || ( isset( $rsv_chk[ (int)$cht ] )  &&  $stop_slot_display == "TEL" ) 
					)
		{	$tstatus = "tel";
			$tvalue = "TEL";
			$link_href = "";
			$link_class = "link-none";
		} else
		{	$tstatus = "close";
			$tvalue = "×";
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
		(	"1" => "%%%--target_time--%%%"
		,	"2" => "%%%--time_status--%%%"
		,	"3" => "%%%--time_value--%%%"
		,	"4" => "%%%--link_href--%%%"
		,	"5" => "%%%--link_class--%%%"
		#,	"" => "%%%----%%%"
		);
		$repl_aft = Array
		(	"1" => $val		# "%%%--target_time--%%%"
		,	"2" => $tstatus		# "%%%--time_status--%%%"
		,	"3" => $tvalue		# "%%%--time_value--%%%"
		,	"4" => $link_href		# "%%%--link_href--%%%"
		,	"5" => $link_class		# "%%%--link_class--%%%"
		);
		$sche_time_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 4 ] );
	}
	$repl_bfr = Array
	(	 "1" => "%%%--sche_time_repeats--%%%"
	);
	$repl_aft = Array
	(	 "1" => $sche_time_repeats		# "%%%--sche_time_repeats--%%%"
	);
	$free_reserve_link = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
}

// ------------------------------------------------


$mainpart_repl_bfr = Array
(	 "1" => "%%%--onepage_repeats--%%%"
,	 "2" => "%%%--page_cast_cnt_st--%%%"
,	 "3" => "%%%--page_cast_cnt_ed--%%%"
,	 "4" => "%%%--page_cast_cnt_all--%%%"
,	 "5" => "%%%--gr_pager_part--%%%"
,	 "6" => "%%%--gr_pager_sub--%%%"
,	 "7" => "%%%--girl_page_count--%%%"
,	"10" => "%%%--free_reserve_link--%%%"
,	"21" => "%%%--selected_date_m--%%%"
,	"22" => "%%%--selected_date_d--%%%"
,	"23" => "%%%--selected_date_w--%%%"
,	"24" => "%%%--selected_time_h--%%%"
,	"25" => "%%%--selected_time_i--%%%"
,	"26" => "%%%--selected_wd_class--%%%"
,	"30" => "%%%--no_schedule_error--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $onepage_repeats		# "%%%--onepage_repeats--%%%"
,	 "2" => $page_cast_cnt_st		# "%%%--page_cast_cnt_st--%%%"
,	 "3" => $page_cast_cnt_ed		# "%%%--page_cast_cnt_ed--%%%"
,	 "4" => $all_girl_cnt		# "%%%--page_cast_cnt_all--%%%"
,	 "5" => $gr_pager_part		# "%%%--gr_pager_part--%%%"
,	 "6" => $gr_pager_sub		# "%%%--gr_pager_sub--%%%"
,	 "7" => ( $q + 1 )		# "%%%--girl_page_count--%%%"
,	"10" => $free_reserve_link		# "%%%--free_reserve--%%%"
,	"21" => $selected_date_m
,	"22" => $selected_date_d
,	"23" => $selected_date_w
,	"24" => $selected_time_h
,	"25" => $selected_time_i
,	"26" => $selected_wd_class
,	"30" => $no_schedule_error		# "%%%--no_schedule_error--%%%"
);

######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
include( "/drd/_temp/1/__templete_main.php" );
?>