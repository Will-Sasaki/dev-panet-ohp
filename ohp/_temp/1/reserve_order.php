<?php
######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
include( "/drd/_temp/1/__templete_app.php" );
######################################### 
include_once( "/drd/_temp/1/reserve__common.php" );
#include_once( "/drd/_temp/".$shop_data[ 'temp_num' ]."/reserve__common.php" );

#$api_url = "http://xyb601.sares-server.net/jsontest/reservations.php";
#$api_url = "https://nabimane.jp/ohp-api/v1/reservations";
#$api_url = "https://dev.nabimane.com/ohp-api/v1/reservations";
$api_url = "https://nabimane.com/ohp-api/v1/reservations";

$chk_res = "";
if ( isset( $_REQUEST[ 'rs_date' ] ) )
{	$_REQUEST[ 'rs_date' ] = Str_Pad( $_REQUEST[ 'rs_date' ] , 4 , "0" , STR_PAD_LEFT );
	for ( $i = $stda;  $i <= $edda;  $i++ )
	{	$tmpdate = Date( "Y-m-d" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) + $i ) , Date( "Y" ) ) );
		$date_check = Str_Replace( "-" , "" , SubStr( $tmpdate , 5 , 5 ) );
		if ( isset( $_REQUEST[ 'rs_date' ] )  &&  $_REQUEST[ 'rs_date' ] == $date_check )
		{	$chk_res = "ok";
			$target_wday = $this_week[ $i ][ 1 ];
			$target_date = Str_Replace( "-" , "" , $this_week[ $i ][ 0 ] );
			
			$selected_day_after = $i;
			$selected_date_y = SubStr( $target_date , 0 , 4 );
			$selected_date_m = (int)SubStr( $target_date , 4 , 2 );
			$selected_date_d = (int)SubStr( $target_date , 6 , 2 );
			$selected_date_w = $weekday_arr[ $target_wday ];
		}
	}
}

##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];
$error_message = "";

if ( $chk_res != "ok" )
{	$error_message = "日付の選択に誤りがあります。";
	$return_page_url = $dual_domain_dir."/reserve/";
} else
{	
	# 今日
	list( $today_date_y , $today_date_m , $today_date_d , $today_plain_w ) = explode( "-" , Date( "Y-m-d-w" ) );
	$today_date_w = $weekday_arr[ $today_plain_w ];
	# 明日
	list( $tomorrow_date_y , $tomorrow_date_m , $tomorrow_date_d , $tomorrow_plain_w ) = explode( "-" , Date( "Y-m-d-w" , strtotime( "tomorrow" ) ) );
	$tomorrow_date_w = $weekday_arr[ $tomorrow_plain_w ];
	
	# 祝日判定
	$holidays = get_holidays_this_month
	(	$today_date_y
	,	$today_date_m
	,	$today_date_d
	,	SubStr( $this_week[ $edda ][ 0 ] , 0 , 4 )
	,	SubStr( $this_week[ $edda ][ 0 ] , 5 , 2 )
	,	SubStr( $this_week[ $edda ][ 0 ] , 8 , 2 )
	);
	$today_date_c = make_weekday_class( $holidays , $today_date_y , $today_date_m , $today_date_d , $today_plain_w );
	$tomorrow_date_c = make_weekday_class( $holidays , $tomorrow_date_y , $tomorrow_date_m , $tomorrow_date_d , $tomorrow_plain_w );
	$selected_wd_class = make_weekday_class( $holidays , $selected_date_y , $selected_date_m , $selected_date_d , $target_wday );
	
	
	$open_time = $shop_data[ 'time_o' ] * 100;
	if ( !isset( $_REQUEST[ 'rs_time' ] ) )
	{	$_REQUEST[ 'rs_time' ] = $open_time;
	} else if ( !is_numeric( $_REQUEST[ 'rs_time' ] ) )
	{	
		echo "unjusted access error rst";
			exit;
		
	}
	
	$selected_time_h = (int)( (int)$_REQUEST[ 'rs_time' ] / 100 );
	$selected_time_i = SubStr( $_REQUEST[ 'rs_time' ] , -2 );
	
	if ( $shop_id == 19 )
	{	$shop_data[ 'time_c' ] = 24;
		
	}
	
	$chk_res = "";
	$time_list = Array();
	$time_div = Array( "00" , "30" );
	for( $t = $shop_data[ 'time_o' ]; $t < $shop_data[ 'time_c' ];  $t++ )
	{	foreach ( $time_div as $onediv )
		{	$cht = $t.$onediv;
			if ( $_REQUEST[ 'rs_time' ] == $cht )
			{	$chk_res = "ok";
			}
			if ( $chk_res == "ok" )
			{	$time_list[ Str_pad( $cht , 4 , "0" , STR_PAD_LEFT ) ] = $t.":".$onediv;
			}
		}
	}
	if ( $chk_res != "ok" )
	{	$error_message = "時間の選択に誤りがあります。";
		$return_page_url = $dual_domain_dir."/reserve/";
	} else
	{	
		
		if ( !isset( $_REQUEST[ 'girl_id' ] )  ||  $_REQUEST[ 'girl_id' ] == ""  ||  preg_match( "/'/" , $_REQUEST[ 'girl_id' ] ) )
		{	$error_message = "女の子の選択がありません。";
			$return_page_url = $dual_domain_dir."/reserve/";
		} else
		{	
			
			$where_f = "  AND  ff != 0  AND  ff != 5";
			
			$where_d = "  AND  sche_date = ".$target_date;
			
			$where_t = "  AND  sche_time >= ".(int)$_REQUEST[ 'rs_time' ];
			
			
			if ( isset( $r_setting[ 12 ] )  &&  Trim( $r_setting[ 12 ] ) != "" )
			{	$timechk = "";
				$time_cl = Array();
				foreach ( explode( "\n" , $r_setting[ 12 ] ) as $one )
				{	if ( Trim( $one ) != "" )
					{	$tmp_one = explode( "%%%" , Trim( $one ) );
						
						if ( !isset( $time_cl[ $tmp_one[ 0 ] ] ) )
						{	$time_cl[ $tmp_one[ 0 ] ] = Array();
							if ( $timechk == ""  &&  $tmp_one[ 0 ] >= $_REQUEST[ 'rs_time' ] )
							{	$timechk = $tmp_one[ 0 ];
							}
						}
						$time_cl[ $tmp_one[ 0 ] ][] = $tmp_one[ 1 ]."%%%".$tmp_one[ 2 ]."%%%".$tmp_one[ 3 ]."%%%".$tmp_one[ 4 ];
						
					}
				}
				$c_setting = implode( "\n" , $time_cl[ $timechk ] );
			} else
			{	$c_setting = $r_setting[ 2 ];
			}
			
			if ( isset( $_REQUEST[ 'girl_id' ] )  &&  $_REQUEST[ 'girl_id' ] != "free-reserve"  &&  Strlen( $_REQUEST[ 'girl_id' ] ) < 10 )
			{	
				$ng_item = Array();
				$clm = "item_type,item_key";
				$tbl = "ReserveNGItem";
				$where = "EFFECTIVE_FLAG = 1";
					$where .= "  AND  photo_key = '".$_REQUEST[ 'girl_id' ]."'";
				$rtn = $mysql->select( $clm , $tbl , $where );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	$ng_item[ $data[ 'item_type' ] ][ $data[ 'item_key' ] ] = "1";
				}
				
			}
			
			
			$course_list = Array();
			$min_course = 5;
			$max_course = 1;
			$a_num = 0;
			foreach ( explode( "\n" , $c_setting ) as $one )
			{	if ( Trim( $one ) != "" )
				{	$tmp_one = explode( "%%%" , Trim( $one ) );
					$a_num++;
					
					if ( !isset( $ng_item[ 2 ][ $tmp_one[ 0 ] ] ) )
					{	$tmp_setting[] = Trim( $one );
						if ( isset( $tmp_one[ 3 ] ) )
						{	$tmp_ref = $tmp_one[ 3 ];
						} else
						{	$tmp_ref = "";
						}
						$course_list[ $a_num ] = Array
						(	"num" => $a_num
						,	"minutes" => $tmp_one[ 0 ]
						,	"frame" => $tmp_one[ 1 ]
						,	"price" => $tmp_one[ 2 ]
						,	"ref" => $tmp_ref
						);
						if ( $tmp_one[ 1 ] < $min_course )
						{	$min_course = $tmp_one[ 1 ];
						}
						if ( $tmp_one[ 1 ] > $max_course )
						{	$max_course = $tmp_one[ 1 ];
						}
					}
				}
			}
			
			$where = $where_b.$where_f.$where_d.$where_t;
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
			
			if ( isset( $count_limit_force )  &&  $onetime_slot_limit != "0" )
			{	
				$get_idli = Array();
				
				$sche_fixed = Array();
				$where = "EFFECTIVE_FLAG = 1  AND  girl_id in (SELECT girl_id FROM GirlDataBasic WHERE shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  open_flag = 1 )";
					$where .= "  AND  weekday = ".$target_wday;
				$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	$sche_fixed[ $data[ 'girl_id' ] ] = $data;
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
					{	$sche_ng[ $data[ 'girl_id' ] ] = $data;
					} else
					{	$sche_reg[ $data[ 'girl_id' ] ] = $data;
					}
					
					if ( !in_array( $data[ 'girl_id' ] , $get_idli ) )
					{	$get_idli[] = $data[ 'girl_id' ];
					}
				}
				
				$sche_list = Array();
				foreach ( $get_idli as $oneid )
				{	
					if ( isset( $sche_ng[ $oneid ] ) )
					{	
					} else if ( isset( $sche_reg[ $oneid ] ) )
					{	$sche_list[ $oneid ] = $sche_reg[ $oneid ];
					} else if ( isset( $sche_fixed[ $oneid ] ) )
					{	$sche_list[ $oneid ] = $sche_fixed[ $oneid ];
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
					if ( isset( $sche_list[ $data[ 'girl_id' ] ] ) )
					{	$sche = $sche_list[ $data[ 'girl_id' ] ];
						$chst = (int)( $sche[ 'st_h' ].Str_pad( $sche[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
						$chet = (int)( $sche[ 'ed_h' ].Str_pad( $sche[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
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
			
			
			if ( $_REQUEST[ 'girl_id' ] == "free-reserve" )
			{	# 店舗の空きと時間の天秤
				$ok_frame_cnt = 0;
				foreach ( $time_list as $cht => $val )
				{	if ( isset( $rsfdat[ (int)$cht ] )  ||  isset( $rsv_chk[ (int)$cht ] ) )
					{		break 1;
					} else
					{	$ok_frame_cnt++;
					}
					
					if ( $ok_frame_cnt == $max_course )
					{		break 1;
					}
				}
				
				if ( $ok_frame_cnt < $min_course )
				{	$error_message = "店舗の空き時間枠が足りません";
					$return_page_url = $dual_domain_dir."/reserve/";
				} else
				{	# ok
					$ctc = 0;
					$sche_data_repeats = "";
					foreach ( $time_list as $cht => $val )
					{	$ctc++;
						
						if ( isset( $rsv_chk[ (int)$cht ] )  &&  $stop_slot_display == "TEL" )
						{	$tvalue = "TEL";
						} else if ( !isset( $rsv_chk[ (int)$cht ] )  &&  isset( $rsfdat[ (int)$cht ] )  &&  $rsfdat[ (int)$cht ][ 'ff' ] == "3" )
						{	$tvalue = "TEL";
						} else if ( isset( $rsfdat[ (int)$cht ] )  ||  isset( $rsv_chk[ (int)$cht ] ) )
						{	$tvalue = "×";
						} else
						{	$tvalue = "〇";
						}
						
						$repl_bfr = Array
						(	"1" => "%%%--target_time--%%%"
						,	"2" => "%%%--time_value--%%%"
						);
						$repl_aft = Array
						(	"1" => $val		# "%%%--target_time--%%%"
						,	"2" => $tvalue		# "%%%--time_value--%%%"
						);
						$sche_data_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
						
						if ( $ctc == $max_course )
						{		break 1;
						}
						
					}
					$cast_data_part_base = $cmptd[ 3 ];
					$nominate_select = "";
				}
			} else
			{	
				
				if ( Strlen( $_REQUEST[ 'girl_id' ] ) > 10 )
				{	
					echo "unjusted access error gid";
						exit;
					
					
				} else
				{	
					# 表示用データにコンバートするcast
					$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl_id' ] ) );
					# cast詳細データ取得
					$webData->getGirlDataList();
					
					$webData->getShopOriginalSelect();
					
					$prof_ok = "";
					foreach ( $webData->girl_data as $oneid => $onedat )
					{	if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl_id' ]  &&  $onedat[ 'shop_id' ] == $shop_id )
						{	$prof_ok = 1;
							$gid = $onedat[ 'girl_id' ];
								break 1;
						} else if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl_id' ]  &&  $onedat[ 'shop_id' ] != $shop_id )
						{		break 1;
						}
					}
					
					
					if ( $prof_ok == "" )
					{	$error_message = "女の子の選択に誤りがあります。";
						$return_page_url = $dual_domain_dir."/reserve/cast/";
					} else
					{	$gbdat = $webData->girl_data[ $gid ];
						
						$where_g = "  AND  girl_id = ".$gid;
						
						$where = $where_b.$where_g;
							$where .= "  AND  weekday = ".$target_wday;
						$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
						while ( $data = mysqli_fetch_assoc( $rtn ) )
						{	
							if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
							{	$data[ 'ed_h' ] = 0;
								$data[ 'ed_m' ] = 0;
							}
							$scheFixed = $data;
						}
						
						$where = $where_b.$where_g.$where_d;
						$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
						while ( $data = mysqli_fetch_assoc( $rtn ) )
						{	
							if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
							{	$data[ 'ed_h' ] = 0;
								$data[ 'ed_m' ] = 0;
							}
							$scheRegist = $data;
						}
						
						if ( isset( $scheRegist )  &&  $scheRegist[ 'off_flag' ] == "1" )
						{	$error = "off_flag";
						} else if ( isset( $scheRegist )  &&  !isset( $double_cast_rsv_ok[ $shop_id ] )  &&  ( $scheRegist[ 'other_shop' ] != 0  &&  $scheRegist[ 'other_shop' ] != "" ) )
						{	$error = "other_shop(".$scheRegist[ 'other_shop' ].")";
						} else if ( isset( $scheRegist ) )
						{	$sche = $scheRegist;
						} else if ( isset( $scheFixed ) )
						{	$sche = $scheFixed;
						} else
						{	$error = "no_exist";
						}
						
						if ( !isset( $sche ) )
						{	$error_message = "選択した女の子の出勤がありません。<!-- ".$error." -->";
							$return_page_url = $dual_domain_dir."/reserve/cast/".$_REQUEST[ 'girl_id' ]."/";
						} else
						{
							$stt = (int)( $sche[ 'st_h' ].Str_pad( $sche[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
							$edt = (int)( $sche[ 'ed_h' ].Str_pad( $sche[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
							
							if ( (int)$_REQUEST[ 'rs_time' ] < $stt  ||  ( $edt != 0  &&  (int)$_REQUEST[ 'rs_time' ] >= $edt ) )
							{	$error_message = "選択した女の子の出勤時間と合いません。";
								$return_page_url = $dual_domain_dir."/reserve/cast/".$_REQUEST[ 'girl_id' ]."/";
							} else
							{	
								$where = $where_b.$where_f.$where_g.$where_d.$where_t;
								$rgfdat = Array();
								$rtn = $mysql->select( "*" , "ReserveGirlFilled" , $where );
								while ( $data = mysqli_fetch_assoc( $rtn ) )
								{	$rgfdat[ $data[ 'sche_time' ] ] = $data;
								}
								
								$ok_frame_cnt = 0;
								foreach ( $time_list as $cht => $val )
								{	
									if ( $edt != 0  &&  (int)$cht >= $edt )
									{		break 1;
									} else if ( isset( $rsv_chk[ (int)$cht ] ) )
									{		break 1;
									} else if ( isset( $rsfdat[ (int)$cht ] ) )
									{		break 1;
									} else if ( isset( $rgfdat[ (int)$cht ] ) )
									{		break 1;
									} else
									{	$ok_frame_cnt++;
									}
									
									if ( $ok_frame_cnt == $max_course )
									{		break 1;
									}
								}
								
								if ( $ok_frame_cnt < $min_course )
								{	$error_message = "空き時間枠が足りません";
									$return_page_url = $dual_domain_dir."/reserve/cast/".$_REQUEST[ 'girl_id' ]."/";
								} else
								{	# ok
									$ctc = 0;
									$sche_data_repeats = "";
									foreach ( $time_list as $cht => $val )
									{	$ctc++;
										
										if ( isset( $rsv_chk[ (int)$cht ] )  &&  $stop_slot_display == "TEL" )
										{	$tvalue = "TEL";
										} else if ( ( $edt != 0  &&  (int)$cht >= $edt ) )
										{	$tvalue = "－";
										} else if	(	!isset( $rsv_chk[ (int)$cht ] )
														 &&  
														(	( isset( $rsfdat[ (int)$cht ] )  &&  $rsfdat[ (int)$cht ][ 'ff' ] == "3" )
														  ||  ( isset( $rgfdat[ (int)$cht ] ) && $rgfdat[ (int)$cht ][ 'ff' ] == "3" )
														)
													)
										{	$tvalue = "TEL";
										} else if ( isset( $rsfdat[ (int)$cht ] )  ||  isset( $rgfdat[ (int)$cht ] )  ||  isset( $rsv_chk[ (int)$cht ] ) )
										{	$tvalue = "×";
										} else
										{	$tvalue = "〇";
										}
										
										$repl_bfr = Array
										(	"1" => "%%%--target_time--%%%"
										,	"2" => "%%%--time_value--%%%"
										);
										$repl_aft = Array
										(	"1" => $val		# "%%%--target_time--%%%"
										,	"2" => $tvalue		# "%%%--time_value--%%%"
										);
										$sche_data_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
										
										if ( $ctc == $max_course )
										{		break 1;
										}
										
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
									{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 4 ] , $oneid );
									} else
									{	$girl_part_temp1 = $cmptd[ 4 ];
									}
									
									$cast_data_part_base = "";
									$repl_bfr = Array
									(	"11" => "%%%--girldat_photo_key--%%%"		# 
									,	"12" => "%%%--girldat_name--%%%"		# 名前への置換
									,	"13" => "%%%--girldat_age--%%%"			# 年齢への置換
									,	"14" => "%%%--girldat_photo_s--%%%"		# ミニ写真URLへの置換
									,	"15" => "%%%--girldat_photo_l--%%%"		# 一覧用写真URLへの置換
									,	"21" => "%%%--girldat_size_tall--%%%"	# 身長への置換
									,	"22" => "%%%--girldat_size_bust--%%%"	# バストサイズへの置換
									,	"23" => "%%%--girldat_size_cup--%%%"	# バストカップへの置換
									,	"24" => "%%%--girldat_size_waist--%%%"	# ウェストサイズへの置換
									,	"25" => "%%%--girldat_size_hip--%%%"	# ヒップサイズへの置換
									,	"30" => "%%%--sche_data_repeats--%%%"
									,	"51" => "%%%--girldat_mk_age--%%%"
									,	"52" => "%%%--girldat_ks_age--%%%"
									,	"53" => "%%%--girldat_mk_ks_age--%%%"
									);
									$repl_aft = Array
									(	"11" => $gbdat[ 'photo_key' ]		# "%%%--girldat_photo_key--%%%"
									,	"12" => $gbdat[ 'name' ] 		# "%%%--girldat_name--%%%"
									,	"13" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
									,	"14" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
									,	"15" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
									,	"21" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
									,	"22" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
									,	"23" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
									,	"24" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
									,	"25" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
									,	"30" => $sche_data_repeats		# "%%%--sche_data_repeats--%%%"
									,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
									,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
									,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
									);
									$cast_data_part_base = Str_Replace( $repl_bfr , $repl_aft , $girl_part_temp1 );
									
									$a_num = 0;
									$nominate_list = Array();
									$nominate_select = "";
									$nominate_repeats = "";
									foreach ( explode( "\n" , $r_setting[ 1 ] ) as $one )
									{	if ( Trim( $one ) != "" )
										{	$tmp_one = explode( "%%%" , Trim( $one ) );
											$a_num++;
											
											$checked = "";
											if ( isset( $_REQUEST[ 'nominate_type' ] )  &&  $_REQUEST[ 'nominate_type' ] == $a_num )
											{	$checked = " checked";
											} else if ( !isset( $_REQUEST[ 'nominate_type' ] )  &&  $a_num == 1 )
											{	$checked = " checked";
											}
											
											if ( isset( $tmp_one[ 2 ] ) )
											{	$tmp_ref = $tmp_one[ 2 ];
											} else
											{	$tmp_ref = "";
											}
											
											$nominate_list[ $a_num ] = Array
											(	"num" => $a_num
											,	"title" => $tmp_one[ 0 ]
											,	"price" => $tmp_one[ 1 ]
											,	"ref" => $tmp_ref
											);
											
											$repl_bfr = Array
											(	"1" => "%%%--nominate_num--%%%"
											,	"2" => "%%%--nominate_title--%%%"
											,	"3" => "%%%--nominate_price--%%%"
											,	"4" => "%%%--nominate_ref--%%%"
											,	"5" => "%%%--nominate_default--%%%"
											);
											$repl_aft = Array
											(	"1" => $a_num		# "%%%--nominate_num--%%%"
											,	"2" => $tmp_one[ 0 ]		# "%%%--nominate_title--%%%"
											,	"3" => number_format( $tmp_one[ 1 ] )		# "%%%--nominate_price--%%%"
											,	"4" => $tmp_ref		# "%%%--nominate_ref--%%%"
											,	"5" => $checked		# "%%%--nominate_default--%%%"
											);
											
											$nominate_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 7 ] );
											
											
										}
									}
									
									$repl_bfr = Array
									(	"1" => "%%%--nominate_repeats--%%%"
									);
									$repl_aft = Array
									(	"1" => $nominate_repeats		# "%%%--nominate_repeats--%%%"
									);
									
									$nominate_select = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 6 ] );
									
								}
								
							}
							
						}
					}
				}
			}
		}
	}
}


$sec_error = "";

if ( $shop_id != 21  &&  $shop_id != 11 )
{
#	$sec_error = "ただいま一時的にネット予約を停止しております。";
}

if ( $error_message == ""  &&  $sec_error == "" )
{
#if ( $error_message == "" )
#{
	$rsv_notes = "";
	if ( isset( $r_setting[ 14 ] ) )
	{	$rsv_notes = $r_setting[ 14 ];
	}
	
	##### orderの要件OK
	$error_list = Array();
	
	######################################################################################
	# セキュリティ
	session_start();
	if ( isset( $_REQUEST[ 'i' ] )  &&  $_REQUEST[ 'i' ] != ""  &&  is_numeric( $_REQUEST[ 'i' ] ) )
	{	
		if ( !isset( $_COOKIE[ 's'.$shop_id ] )  &&  !isset( $_COOKIE[ 'r'.$shop_id ] ) )
		{	$sec_error = "この予約フォームは、COOKIEを利用しております。COOKIEを有効に(許可)してから再度このページにアクセスしてください。";
		} else
		{	
			$where = " rtl_id = '".$_REQUEST[ 'i' ]."'";
			
			$rtn = $mysql->select( "*" , "ReserveTransitionLog" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$log_data = $data;
			}
			
			if ( !isset( $log_data )  ||  $log_data[ 'last_proc' ] == "execute" )
			{	$sec_error = "不正なパラメータ、もしくは2重送信です。(h)<br>";
				$sec_error .= "いたずら防止の観点から、連続しての処理を禁止しております。<br>";
				$sec_error .= "少し時間をあけてから再度ご来訪、または店舗に電話で予約してください。";
				$error_list[] = $sec_error;
			}
		}
	}
	
	if ( !isset( $log_data )  &&  Count( $error_list ) == 0 )
	{	
		$hash_str = "";
		$hash_str .= ryo62n::encode( $shop_id );
		$hash_str .= session_id();
		
		if ( isset( $_COOKIE[ 's'.$shop_id ] ) )
		{	
			$where = " user_hash = '".$_COOKIE[ 's'.$shop_id ]."'  AND  last_proc = 'input'";
			$rtn = $mysql->select( "*" , "ReserveTransitionLog" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$log_data = $data;
				
				$_REQUEST[ 'h' ] = $data[ 'user_hash' ];
				$_REQUEST[ 'i' ] = $data[ 'rtl_id' ];
				
			}
			
			
		}
		
		if ( !isset( $log_data ) )
		{	$ua = $_SERVER[ 'HTTP_USER_AGENT' ];
			$_REQUEST[ 'h' ] = $hash_str;
			setcookie( "r".$shop_id , $hash_str , time()+(60*60*24) , "/" );
			
			$set = Array();
			$set[ 'shop_id' ] = $shop_id;
			$set[ 'start_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'user_hash' ] = "'".$hash_str."'";
			$set[ 'ac_ua' ] = "'".$ua."'";
			$set[ 'ac_ip' ] = "'".$_SERVER[ 'REMOTE_ADDR' ]."'";
			$set[ 'last_proc' ] = "'input'";
			$set[ 'last_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'EFFECTIVE_FLAG' ] = "1";
			$set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
			
			$postmode = "insert";
			
			include( "/drd/_temp/_logic/df_reserve_form.php" );
			
			if ( isset( $ins_id )  &&  $ins_id != "" )
			{	
				$_REQUEST[ 'i' ] = $ins_id;
				
				$_REQUEST[ 'r_proc' ] = "select";
			} else
			{	
				$sec_error = "ネット予約を開始することができませんでした。<br>";
				$sec_error .= "少し時間をあけてから再度行っていただくか、または店舗に電話で予約してください。";
				
				
			}
		}
		
	}
	
	if ( Count( $error_list ) != 0 )
	{	$_REQUEST[ 'r_proc' ] = "select";
	}
	######################################################################################
}

if ( $error_message == ""  &&  $sec_error != "" )
{	$error_message = $sec_error;
	$return_page_url = $dual_domain_dir."/reserve/";
}

					// PHPの設定
					date_default_timezone_set('Asia/Tokyo');
					mb_language("ja");
					mb_internal_encoding("Shift-JIS");
					
					// PHPMailerの使用宣言
					use PHPMailer\PHPMailer\PHPMailer;
					use PHPMailer\PHPMailer\SMTP;
					use PHPMailer\PHPMailer\Exception;


if ( $error_message != "" )
{	
	$repl_bfr = Array
	(	"1" => "%%%--error_message--%%%"
	,	"2" => "%%%--return_page_url--%%%"
	);
	$repl_aft = Array
	(	"1" => $error_message		# "%%%--error_message--%%%"
	,	"2" => $return_page_url		# "%%%--return_page_url--%%%"
	);
	$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );
	
} else
{	
	$a_num = 0;
	$course_list = Array();
	$course_select = "";
	$course_repeats = "";
	$checked_chk = "";
	if ( isset( $r_setting[ 12 ] )  &&  Trim( $r_setting[ 12 ] ) != "" )
	{	$timechk = "";
		$time_cl = Array();
		foreach ( explode( "\n" , $r_setting[ 12 ] ) as $one )
		{	if ( Trim( $one ) != "" )
			{	$tmp_one = explode( "%%%" , Trim( $one ) );
				
				if ( !isset( $time_cl[ $tmp_one[ 0 ] ] ) )
				{	$time_cl[ $tmp_one[ 0 ] ] = Array();
					if ( $timechk == ""  &&  $tmp_one[ 0 ] >= $_REQUEST[ 'rs_time' ] )
					{	$timechk = $tmp_one[ 0 ];
					}
				}
				$time_cl[ $tmp_one[ 0 ] ][] = $tmp_one[ 1 ]."%%%".$tmp_one[ 2 ]."%%%".$tmp_one[ 3 ]."%%%".$tmp_one[ 4 ];
				
			}
		}
		$c_setting = implode( "\n" , $time_cl[ $timechk ] );
	} else
	{	$c_setting = $r_setting[ 2 ];
	}
	
	$tmp_setting = Array();
	foreach ( explode( "\n" , $c_setting ) as $one )
	{	if ( Trim( $one ) != "" )
		{	$tmp_one = explode( "%%%" , Trim( $one ) );
			{	$tmp_setting[] = Trim( $one );
			}
		}
	}
	$c_setting = implode( "\n" , $tmp_setting );
	
	foreach ( explode( "\n" , $c_setting ) as $one )
	{	if ( Trim( $one ) != "" )
		{	$tmp_one = explode( "%%%" , Trim( $one ) );
			$a_num++;
			
			if ( !isset( $ng_item[ 2 ][ $tmp_one[ 0 ] ] ) )
			{	
				$course_disabled = "";
				$disabled_memo = "";
				if ( (int)$tmp_one[ 1 ] > $ok_frame_cnt )
				{	$course_disabled = " disabled";
					$disabled_memo = "(空き時間枠が足りません)";
				}
				
				$checked = "";
				if ( isset( $_REQUEST[ 'course_select' ] )  &&  $_REQUEST[ 'course_select' ] == $a_num )
				{	$checked = " checked";
				} else if ( !isset( $_REQUEST[ 'course_select' ] )  &&  $checked_chk == ""  &&  $course_disabled == "" )
				{	$checked = " checked";
					$checked_chk = "passed";
				}
				
				if ( isset( $tmp_one[ 3 ] ) )
				{	$tmp_ref = $tmp_one[ 3 ];
				} else
				{	$tmp_ref = "";
				}
				
				$course_list[ $a_num ] = Array
				(	"num" => $a_num
				,	"minutes" => $tmp_one[ 0 ]
				,	"frame" => $tmp_one[ 1 ]
				,	"price" => $tmp_one[ 2 ]
				,	"ref" => $tmp_ref
				);
				
				$repl_bfr = Array
				(	"1" => "%%%--course_num--%%%"
				,	"2" => "%%%--course_minutes--%%%"
				,	"3" => "%%%--course_price--%%%"
				,	"4" => "%%%--course_ref--%%%"
				,	"5" => "%%%--course_default--%%%"
				,	"6" => "%%%--course_disabled--%%%"
				,	"7" => "%%%--disabled_memo--%%%"
				);
				$repl_aft = Array
				(	"1" => $a_num		# "%%%--course_num--%%%"
				,	"2" => $tmp_one[ 0 ]		# "%%%--course_title--%%%"
				,	"3" => number_format( $tmp_one[ 2 ] )		# "%%%--course_price--%%%"
				,	"4" => $tmp_ref		# "%%%--course_ref--%%%"
				,	"5" => $checked		# "%%%--course_default--%%%"
				,	"6" => $course_disabled		# "%%%--course_disabled--%%%"
				,	"7" => $disabled_memo		# "%%%--disabled_memo--%%%"
				);
				
				$course_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 9 ] );
				
			}
			
		}
	}
	
	$repl_bfr = Array
	(	"1" => "%%%--course_repeats--%%%"
	);
	$repl_aft = Array
	(	"1" => $course_repeats		# "%%%--course_repeats--%%%"
	);
	$course_select = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 8 ] );
	
	
	$a_num = 0;
	$option_select = "";
	$option_repeats = "";
	if ( isset( $r_setting[ 3 ] )  &&  $r_setting[ 3 ] != "" )
	{	foreach ( explode( "\n" , $r_setting[ 3 ] ) as $one )
		{	if ( Trim( $one ) != "" )
			{	$tmp_one = explode( "%%%" , Trim( $one ) );
				
				$a_num++;
				if ( !isset( $ng_item[ 3 ][ Trim( $tmp_one[ 3 ] ) ] ) )
				{	
					
					$checked = "";
					if ( isset( $_REQUEST[ 'option_select' ] )  &&  in_array( $a_num , $_REQUEST[ 'option_select' ] ) )
					{	$checked = " checked";
					}
					
					if ( isset( $tmp_one[ 2 ] ) )
					{	$tmp_ref = $tmp_one[ 2 ];
					} else
					{	$tmp_ref = "";
					}
					
					$option_list[ $a_num ] = Array
					(	"num" => $a_num
					,	"name" => $tmp_one[ 0 ]
					,	"price" => $tmp_one[ 1 ]
					,	"ref" => $tmp_ref
					);
					
					$repl_bfr = Array
					(	"1" => "%%%--option_num--%%%"
					,	"2" => "%%%--option_name--%%%"
					,	"3" => "%%%--option_price--%%%"
					,	"4" => "%%%--option_ref--%%%"
					,	"5" => "%%%--option_default--%%%"
					);
					$repl_aft = Array
					(	"1" => $a_num		# "%%%--option_num--%%%"
					,	"2" => $tmp_one[ 0 ]		# "%%%--option_title--%%%"
					,	"3" => number_format( $tmp_one[ 1 ] )		# "%%%--option_price--%%%"
					,	"4" => $tmp_ref		# "%%%--option_ref--%%%"
					,	"5" => $checked		# "%%%--option_default--%%%"
					);
					
					$option_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 11 ] );
					
				}
				
			}
		}
		
		if ( $option_repeats == "" )
		{	$option_repeats = "　選択できるオプションがありません。";
		}
		
		$repl_bfr = Array
		(	"1" => "%%%--option_repeats--%%%"
		);
		$repl_aft = Array
		(	"1" => $option_repeats		# "%%%--course_repeats--%%%"
		);
		$option_select = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 10 ] );
	}
	
	# "1" => "%%%--cast_data_part_base--%%%"
	# "1" => $cast_data_part_base		# "%%%--cast_data_part_base--%%%"
	$repl_bfr = Array
	(	"11" => "%%%--selected_date_m--%%%" # 選択された日時「月」
	,	"12" => "%%%--selected_date_d--%%%" # 選択された日時「日」
	,	"13" => "%%%--selected_date_w--%%%" # 選択された日時「曜日」
	,	"14" => "%%%--selected_wd_class--%%%" # 選択された曜日によってのcss用の置換<br>(weekday/saturday/holiday)
	,	"15" => "%%%--selected_time_h--%%%" # 選択された日時「時」
	,	"16" => "%%%--selected_time_i--%%%" # 選択された日時「分」
	);
	$repl_aft = Array
	(	"11" => $selected_date_m	# "%%%--selected_date_m--%%%"
	,	"12" => $selected_date_d	# "%%%--selected_date_d--%%%"
	,	"13" => $selected_date_w	# "%%%--selected_date_w--%%%"
	,	"14" => $selected_wd_class	# "%%%--selected_wd_class--%%%"
	,	"15" => $selected_time_h	# "%%%--selected_time_h--%%%"
	,	"16" => $selected_time_i	# "%%%--selected_time_i--%%%"
	);
	$cast_data_part = Str_Replace( $repl_bfr , $repl_aft , $cast_data_part_base );
	
	$system_hidden_tags = "";
		$system_hidden_tags .= "<input type=\"hidden\" name=\"h\" value=\"".$_REQUEST[ 'h' ]."\">\n";
		$system_hidden_tags .= "<input type=\"hidden\" name=\"i\" value=\"".$_REQUEST[ 'i' ]."\">\n";
		$system_hidden_tags .= "<input type=\"hidden\" name=\"rs_date\" value=\"".$_REQUEST[ 'rs_date' ]."\">\n";
		$system_hidden_tags .= "<input type=\"hidden\" name=\"rs_time\" value=\"".$_REQUEST[ 'rs_time' ]."\">\n";
		$system_hidden_tags .= "<input type=\"hidden\" name=\"girl_id\" value=\"".$_REQUEST[ 'girl_id' ]."\">\n";
	
	
	$field_list[ 'input' ] = Array
	(	"reserve_name"  => "r_name_default"
	,	"contact_phone" => "c_phone_default"
	,	"contact_mail" => "c_mail_default"
	,	"membership_number" => "m_number_default"
	,	"membership_subscription" => "m_subscription_default"
	,	"phone_time" => "phone_time_default"
	,	"phone_request" => "phone_request_default"
	);
	$for_input_delivery = "";
	foreach ( $field_list[ 'input' ] as $key => $repl )
	{	if ( isset( $_REQUEST[ $key ] ) )
		{	$for_input_delivery .= "<input type=\"hidden\" name=\"".$key."\" value=\"".$_REQUEST[ $key ]."\">\n";
		}
	}
	
	$proc = "select";
	if ( isset( $_REQUEST[ 'r_proc' ] )  &&  in_array( $_REQUEST[ 'r_proc' ] , Array( "input" , "confirm" , "execute" ) ) )
	{	
		foreach ( $field_list[ 'input' ] as $clm => $str )
		{	
			if ( isset( $_REQUEST[ $clm ] ) )
			{	if ( $clm == "phone_time"  ||  $clm == "phone_request" )
				{	$_REQUEST[ $clm ] = Str_Replace( "&#12316;" , "～" , $_REQUEST[ $clm ] );
				}
				$input_default[ $str ] = $_REQUEST[ $clm ];
			} else
			{	$input_default[ $str ] = "";
			}
		}
		
		$sel_total_price = 0;
		
		# 指名
			#$nominate_list[ $a_num ] = Array
			#(	"num" => $a_num
			#,	"title" => $one[ 0 ]
			#,	"price" => $one[ 1 ]
			#,	"ref" => $tmp_ref
			#);
		if ( $_REQUEST[ 'girl_id' ] != "free-reserve" )
		{	if ( !isset( $_REQUEST[ 'nominate_type' ] )  ||  !isset( $nominate_list[ $_REQUEST[ 'nominate_type' ] ] ) )
			{	$error_list[] = "指名料の選択に誤りがあります。";
			} else
			{	$sel_total_price += $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'price' ];
			}
		}
		
		# コース
			#$course_list[ $a_num ] = Array
			#(	"num" => $a_num
			#,	"minutes" => $one[ 0 ]
			#,	"frame" => $one[ 1 ]
			#,	"price" => $one[ 2 ]
			#,	"ref" => $tmp_ref
			#);
		if ( !isset( $_REQUEST[ 'course_select' ] )  ||  !isset( $course_list[ $_REQUEST[ 'course_select' ] ] ) )
		{	$error_list[] = "料金コースの選択に誤りがあります。";
		} else
		{	$sel_total_price += $course_list[ $_REQUEST[ 'course_select' ] ][ 'price' ];
		}
		
		$if_option_selected = "";
		$one_option_repeats = "";
		if ( isset( $_REQUEST[ 'option_select' ] ) )
		{	$optn = 0;
			foreach ( $_REQUEST[ 'option_select' ] as $onenum )
			{	if ( isset( $option_list[ $onenum ] ) )
				{	$sel_total_price += $option_list[ $onenum ][ 'price' ];
					$optn++;
					if ( $optn == 1 )
					{	$stylea = "a";
						$styleb = "";
					} else
					{	$stylea = "";
						$styleb = "b";
					}
					$repl_bfr = Array
					(	 "1" => "%%%--sel_option_num--%%%"
					,	 "2" => "%%%--sel_option_name--%%%"
					,	 "3" => "%%%--sel_option_price--%%%"
					,	"11" => "%%%--opt_style_a--%%%"
					,	"12" => "%%%--opt_style_b--%%%"
					);
					$repl_aft = Array
					(	 "1" => $option_list[ $onenum ][ 'num' ]	# "%%%--sel_option_num--%%%"
					,	 "2" => $option_list[ $onenum ][ 'name' ]	# "%%%--sel_option_name--%%%"
					,	 "3" => number_format( $option_list[ $onenum ][ 'price' ] )	# "%%%--sel_option_price--%%%"
					,	"11" => $stylea		# "%%%--opt_style_a--%%%"
					,	"12" => $styleb		# "%%%--opt_style_b--%%%"
					);
					$one_option_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 16 ] );
				} else
				{	$option_error = "オプションの選択に誤りがあります。";
				}
			}
			
			if ( isset( $option_error )  &&  $option_error != "" )
			{	$error_list[] = $option_error;
			} else
			{	$repl_bfr = Array
				(	 "1" => "%%%--one_option_repeats--%%%"
				,	 "2" => "%%%--sel_option_cnt--%%%"
				,	 "3" => "%%%--sel_option_cnt_plus--%%%"
				);
				$repl_aft = Array
				(	 "1" => $one_option_repeats		# "%%%--one_option_repeats--%%%"
				,	 "2" => Count( $_REQUEST[ 'option_select' ] )		# "%%%--sel_option_cnt--%%%"
				,	 "3" => Count( $_REQUEST[ 'option_select' ] )+1		# "%%%--sel_option_cnt_plus--%%%"
				);
				$if_option_selected = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 15 ] );
			}
		}
		
		if ( Count( $error_list ) == 0 )
		{	$proc = "input";
			if ( in_array( $_REQUEST[ 'r_proc' ] , Array( "confirm" , "execute" ) ) )
			{	
				mb_language("Ja");
				mb_internal_encoding( "Shift_JIS" );
				mb_regex_encoding( "Shift_JIS" );
				if ( !isset( $_REQUEST[ 'reserve_name' ] )  ||  Trim( $_REQUEST[ 'reserve_name' ] ) == "" )
				{	$error_list[] = "お名前の入力がありません。";
				} else
				{	$_REQUEST[ 'reserve_name' ] = Str_Replace( "　" , " " , Trim( $_REQUEST[ 'reserve_name' ] ) );
					$_REQUEST[ 'reserve_name' ] = mb_convert_kana( $_REQUEST[ 'reserve_name' ] , "KVC" );
					$chk_reserve_name = Str_Replace( " " , "" , $_REQUEST[ 'reserve_name' ] );
					if ( !preg_match( "/^(\x83[\x40-\x96]|\x81[\x52\x53\x5b])+$/" , $chk_reserve_name ) )
					{	$error_list[] = "お名前はカタカナで入力してください。";
					}
				}
				
				if ( !isset( $_REQUEST[ 'contact_phone' ] )  ||  Trim( $_REQUEST[ 'contact_phone' ] ) == "" )
				{	$error_list[] = "お電話番号の入力がありません。";
				} else
				{	$_REQUEST[ 'contact_phone' ] = Str_Replace( "-" , "" , $_REQUEST[ 'contact_phone' ] );
					if ( !preg_match( "/^0[789]0[0-9]{8}$/" , $_REQUEST[ 'contact_phone' ] ) )
					{	$error_list[] = "携帯番号を正しく入力してください。。";
					}
				}
				
				if ( !isset( $_REQUEST[ 'contact_mail' ] )  ||  Trim( $_REQUEST[ 'contact_mail' ] ) == "" )
				{	$error_list[] = "メールアドレスの入力がありません。";
				} else
				{	if ( !preg_match( "/^[a-zA-Z0-9_.+-]+@([a-zA-Z0-9][a-zA-Z0-9-]*[a-zA-Z0-9]*\.)+[a-zA-Z]{2,}$/" , $_REQUEST[ 'contact_mail' ] ) )
					{	$error_list[] = "メールアドレスを正しく入力してください。。";
					}
				}
				
				#if ( $selected_day_after == 5 )
				if ( isset( $_REQUEST[ 'membership_number' ] )  &&  strlen( $_REQUEST[ 'membership_number' ] ) >= 12 )
				{	$error_list[] = "会員番号の入力が長すぎます。";
				} else if ( in_array( $selected_day_after , $m_n_indispensable ) )
				{	if ( !isset( $_REQUEST[ 'membership_number' ] )  ||  Trim( $_REQUEST[ 'membership_number' ] ) == "" )
					{	$error_list[] = $selected_day_after."日後の予約には会員番号が必須となります。";
					}
				}
				
				if ( in_array( $selected_day_after , $h_c_indispensable ) )
				{	if ( !isset( $_REQUEST[ 'membership_subscription' ] )  ||  Trim( $_REQUEST[ 'membership_subscription' ] ) == "" )
					{	$error_list[] = $selected_day_after."日後の予約にはハピスク予約コードが必須となります。";
					} else if ( $_REQUEST[ 'membership_subscription' ] != $hapisc_rsv_code )
					{	$error_list[] = "ハピスク予約コードに誤りがあります。";
					}
					
				}
				
				if ( Count( $error_list ) > 0 )
				{	$proc = "input";
				} else
				{	$proc = $_REQUEST[ 'r_proc' ];
				}
			}
			
			$prev_hidden_tags = "";
			$next_hidden_tags = "";
			if ( Count( $error_list ) == 0  &&  $proc == "execute" )
			{	if ( !isset( $_REQUEST[ 'consent_check' ] )  ||  $_REQUEST[ 'consent_check' ] == "" )
				{	$error_list[] = "ご承諾のチェックがされておりません。<br>規約をご確認の上、承諾チェックをいただかないと、WEB予約のご利用ができません。";
					$proc = "confirm";
					
				}
			}
			
			if ( Count( $error_list ) == 0  &&  $proc == "execute" )
			{	
				$db_make = Array();
				
				$if_girl_nominated = "";
				if ( $_REQUEST[ 'girl_id' ] == "free-reserve" )
				{	$db_make[ 'girl_id' ] = 0;
					$db_make[ 'rnt' ] = "フリー予約";
					$mail_nominate_title = "フリー予約";
					$ohp_key = null;
				} else
				{	$db_make[ 'girl_id' ] = $gid;
					$db_make[ 'rnt' ] = $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'title' ];
					$db_make[ 'rnt' ] .= "(".number_format( $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'price' ] )."円)";
					
					$mail_nominate_title = $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'title' ];
					$ohp_key = $gbdat[ 'photo_key' ];
					
					$rgf_pset = Array();
					$rgf_pset[ 'shop_id' ] = $shop_id;
					$rgf_pset[ 'girl_id' ] = $gid;
					$rgf_pset[ 'sche_date' ] = $target_date;
					$rgf_pset[ 'ff' ] = "1";
					$rgf_pset[ 'ft' ] = "0";
					$rgf_pset[ 'EFFECTIVE_FLAG' ] = "1";
					$rgf_pset[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
					
					if ( $shop_data[ 'temp_num' ] == "1" )
					{	$gdat_prof_url = "https://".$shop_data[ 'pc_url' ]."/profile/".$gbdat[ 'photo_key' ]."/";
					} else
					{	$gdat_prof_url = "https://".$shop_data[ 'pc_url' ]."/profile.html?girl=".$gbdat[ 'photo_key' ];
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
					{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $r_setting[ 9 ] , $oneid );
					} else
					{	$girl_part_temp1 = $r_setting[ 9 ];
					}
					
					$repl_bfr = Array
					(	 "1" => "%%%--girldat_name--%%%"		# "該当キャストの<br>名前への置換" )
					,	 "2" => "%%%--girldat_age--%%%"		# "該当キャストの<br>年齢への置換" )
					,	 "3" => "%%%--girldat_size_tall--%%%"		# "該当キャストの<br>身長への置換" )
					,	 "4" => "%%%--girldat_size_bust--%%%"		# "該当キャストの<br>バストサイズへの置換" )
					,	 "5" => "%%%--girldat_size_cup--%%%"		# "該当キャストの<br>バストカップへの置換" )
					,	 "6" => "%%%--girldat_size_waist--%%%"		# "該当キャストの<br>ウェストサイズへの置換" )
					,	 "7" => "%%%--girldat_size_hip--%%%"		# "該当キャストの<br>ヒップサイズへの置換" )
					,	"10" => "%%%--girldat_prof_url--%%%"
					,	"51" => "%%%--girldat_mk_age--%%%"
					,	"52" => "%%%--girldat_ks_age--%%%"
					,	"53" => "%%%--girldat_mk_ks_age--%%%"
					);
					$repl_aft = Array
					(	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
					,	 "2" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
					,	 "3" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
					,	 "4" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
					,	 "5" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
					,	 "6" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
					,	 "7" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
					,	"10" => $gdat_prof_url		# "%%%--girldat_prof_url--%%%"
					,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
					,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
					,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
					);
					$if_girl_nominated = Str_Replace( $repl_bfr , $repl_aft , $girl_part_temp1 );
				}
				
				$rgf_add = Array();
				$db_make[ 'ste' ] = "0";
				$frm_cnt = 0;
				foreach ( $time_list as $cht => $val )
				{	
					if ( $frm_cnt < $course_list[ $_REQUEST[ 'course_select' ] ][ 'frame' ] )
					{	$rgf_add[] = $cht;
					} else
					{	$db_make[ 'ste' ] = $cht;
							break 1;
					}
					$frm_cnt++;
				}
				
				$db_make[ 'rop' ] = "";
				$if_option_selected = "";
				if ( isset( $_REQUEST[ 'option_select' ] ) )
				{	$one_option_repeats = "";
					foreach ( $_REQUEST[ 'option_select' ] as $onenum )
					{	$db_make[ 'rop' ] .= $option_list[ $onenum ][ 'name' ];
						$db_make[ 'rop' ] .= "(".number_format( $option_list[ $onenum ][ 'price' ] ).")\n";
						
						$repl_bfr = Array
						(	"1" => "%%%--sel_option_name--%%%"
						,	"2" => "%%%--sel_option_price--%%%"
						);
						$repl_aft = Array
						(	"1" => $option_list[ $onenum ][ 'name' ]		# "%%%--sel_option_name--%%%"
						,	"2" => number_format( $option_list[ $onenum ][ 'price' ] )		# "%%%--sel_option_price--%%%"
						);
						$one_option_repeats .= Str_Replace( $repl_bfr , $repl_aft , $r_setting[ 8 ] );
					}
					$if_option_selected = Str_Replace( "%%%--one_option_repeats--%%%" , $one_option_repeats , $r_setting[ 7 ] );
				}
				
				#####
				
				
				if ( !isset( $_REQUEST[ 'membership_number' ] ) )
				{	$_REQUEST[ 'membership_number' ] = "";
				}
				if ( !isset( $_REQUEST[ 'membership_subscription' ] ) )
				{	$_REQUEST[ 'membership_subscription' ] = "";
				}
				if ( !isset( $_REQUEST[ 'phone_time' ] ) )
				{	$_REQUEST[ 'phone_time' ] = "";
				}
				if ( !isset( $_REQUEST[ 'phone_request' ] ) )
				{	$_REQUEST[ 'phone_request' ] = "";
				}
				
				
				$set = Array();
				$set[ 'shop_id' ] = $shop_id;
				$set[ 'girl_id' ] = $db_make[ 'girl_id' ];
				$set[ 'sche_date' ] = $target_date;
				$set[ 'sts' ] = (int)$_REQUEST[ 'rs_time' ];
				$set[ 'ste' ] = $db_make[ 'ste' ];
				$set[ 'rct' ] = $course_list[ $_REQUEST[ 'course_select' ] ][ 'minutes' ];
				$set[ 'rtf' ] = $course_list[ $_REQUEST[ 'course_select' ] ][ 'frame' ];
				$set[ 'rnt' ] = TmpTextProcess( $db_make[ 'rnt' ] );
				$set[ 'rop' ] = TmpTextProcess( $db_make[ 'rop' ] );
				$set[ 'rpr' ] = $sel_total_price;
				$set[ 'crn' ] = TmpTextProcess( $_REQUEST[ 'reserve_name' ] );
				$set[ 'ccp' ] = TmpTextProcess( $_REQUEST[ 'contact_phone' ] );
				$set[ 'ccm' ] = TmpTextProcess( $_REQUEST[ 'contact_mail' ] );
				$set[ 'cmn' ] = TmpTextProcess( $_REQUEST[ 'membership_number' ] );
				$set[ 'cms' ] = TmpTextProcess( $_REQUEST[ 'membership_subscription' ] );
				$set[ 'cpt' ] = TmpTextProcess( $_REQUEST[ 'phone_time' ] );
				$set[ 'cpr' ] = TmpTextProcess( $_REQUEST[ 'phone_request' ] );
				$set[ 'dua' ] = TmpTextProcess( $_SERVER[ 'HTTP_USER_AGENT' ] );
				$set[ 'dip' ] = TmpTextProcess( $_SERVER[ 'REMOTE_ADDR' ] );
				$set[ 'adm_no' ] = "0";
				$set[ 'adm_time' ] = "CURRENT_TIMESTAMP";
				$set[ 'EFFECTIVE_FLAG' ] = "3";
				$set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
				
				
				$rtl_set = Array();
				$rtl_set[ 'last_proc' ] = "'execute'";
				$rtl_set[ 'last_time' ] = "CURRENT_TIMESTAMP";
				$rtl_set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
				
				$rtl_where = "rtl_id = ".$log_data[ 'rtl_id' ];
				
				$ins_id = "";
				include( "/drd/_temp/_logic/df_reserve_exec.php" );
				
				
				$deb_l_dir = "/drd/t97/www/_deb_log/".Date( "Ym" );
				if ( !file_exists( $deb_l_dir ) )
				{	mkdir( $deb_l_dir );
					chmod( $deb_l_dir , 0777 );
				}
				$deblogfn = Date( "dHis" )."_".$shop_id;
				$deb_log = $deb_l_dir."/".$deblogfn.".txt";
				### 一度予約登録を完了させる
				#########################
				### なびマネにお伺いを立てる
				# 一度入れた予約データの予約番号を送る
				# 
				# OKだったらそのまま
				# 
				# NGだったら、NG時間を更新
				# 予約情報をキャンセル
				# 
				if ( $ins_id != ""  &&  $db_make[ 'girl_id' ] != 0  &&  $shop_data[ 'nabimane_key' ] != ""  &&  $shop_data[ 'nabimane_sec' ] != "" )
				{	
					
					##### なびマネに予約データを送信して正常完了できるかチェック
					### OKならなびマネにデータ連携完了
					if ( $db_make[ 'ste' ] == "0" )
					{	$db_make[ 'ste' ] = "2400";
					}
					
					$json_ary = Array
					(	"OHPkey" => $ohp_key		# "xm8zm7dp"
					,	"ReserveNumber" => (int)$ins_id		# 
					,	"ScheduleDate" => $target_date		# 20251104
					,	"ScheduleStart" => Str_pad( $_REQUEST[ 'rs_time' ] , 4 , "0" , STR_PAD_LEFT )		# "0930"
					,	"ScheduleEnd" => $db_make[ 'ste' ]		# "1100"
					,	"CourseTime" => (int)$course_list[ $_REQUEST[ 'course_select' ] ][ 'minutes' ]
				#	,	"CoursePrice" => (int)$sel_total_price
					,	"CoursePrice" => (int)$course_list[ $_REQUEST[ 'course_select' ] ][ 'price' ]
				#	,	"OptionSelect" => mb_convert_encoding( $db_make[ 'rop' ] , "UTF-8" , "SJIS" )
					,	"OptionSelect" => mb_convert_encoding( SubStr( Str_Replace( "\n" , "/" , $db_make[ 'rop' ] ) , 0 , -1 ) , "UTF-8" , "SJIS" )
							# mb_convert_encoding( "コスチューム選択　3,000円 → 今だけ(1,000)／小物オプション(500)" , "UTF-8" , "SJIS" )
					,	"NominateType" => mb_convert_encoding( $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'title' ] , "UTF-8" , "SJIS" )
							# mb_convert_encoding( "本指名" , "UTF-8" , "SJIS" )
					,	"NominatePrice" => (int)$nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'price' ]
					,	"CustomerName" => mb_convert_encoding( $_REQUEST[ 'reserve_name' ] , "UTF-8" , "SJIS" )
					,	"CustomerMail" => $_REQUEST[ 'contact_mail' ]
					,	"CustomerTel" => $_REQUEST[ 'contact_phone' ]
					,	"CustomerMembership" => $_REQUEST[ 'membership_number' ]
					,	"PhoneTime" => mb_convert_encoding( $_REQUEST[ 'phone_time' ] , "UTF-8" , "SJIS" )
					,	"PhoneRequest" => mb_convert_encoding( $_REQUEST[ 'phone_request' ]  , "UTF-8" , "SJIS" )
					);
					
					
					$api_url .= "?api_key=".$shop_data[ 'nabimane_key' ]."&api_secret=".$shop_data[ 'nabimane_sec' ];
					
					$json_data = json_encode( $json_ary );
					
					
					$dl_str = $json_data."\n\n--------------------\n\n";
					$dl_str .= $api_url."\n\n--------------------\n\n";
					
					$dlfp = fopen( $deb_log , "w+" );
					fwrite( $dlfp , $dl_str );
					fclose( $dlfp );
					chmod( $deb_log , 0777 );
					
					$ch = curl_init();
					curl_setopt( $ch , CURLOPT_URL , $api_url );
					curl_setopt( $ch , CURLOPT_POST , true );
					curl_setopt( $ch , CURLOPT_POSTFIELDS , $json_data );
					curl_setopt( $ch , CURLOPT_RETURNTRANSFER , true );
					curl_setopt( $ch , CURLOPT_SSL_VERIFYPEER , false );
					curl_setopt( $ch , CURLOPT_SSL_VERIFYHOST , false );
					curl_setopt( $ch , CURLOPT_HTTPHEADER , array( "Content-Type: application/json" , 'Content-Length: '.strlen( $json_data ) ) );
					$response = curl_exec( $ch );
					unset( $ch );
					
					$result = json_decode( $response , true );
					
					$dl_str = $json_data."\n\n--------------------\n\n";
					$dl_str .= $api_url."\n\n--------------------\n\n";
					$dl_str .= $response."\n\n--------------------\n\n";
					foreach ( $result as $jdk => $jdv )
					{	if ( is_array( $jdv ) )
						{	$dl_str .= $jdk."\n";
							foreach ( $jdv as $jdak => $jdav )
							{	if ( is_array( $jdav ) )
								{	$dl_str .= " ".$jdak.": [Array]\n";
								} else
								{	$dl_str .= " ".$jdak.": ".$jdav."\n";
								}
							}
							$dl_str .= "\n";
						} else
						{	$dl_str .= $jdk."\n".$jdv."\n\n";
						}
					}
					
					#$deb_log = "/drd/t97/www/_deb_log/".Date( "YmdHis" )."_".$shop_id.".txt";
					$deb_log = $deb_l_dir."/".$deblogfn.".txt";
					$dlfp = fopen( $deb_log , "w+" );
					fwrite( $dlfp , $dl_str );
					fclose( $dlfp );
				#	chmod( $deb_log , 0777 );
					
					if ( isset( $result[ 'reason' ] ) )
					{	$result[ 'reason' ] = mb_convert_encoding( $result[ 'reason' ] , "SJIS" , "UTF-8" );
					}
					
					if 	(	!isset( $result[ 'judge' ] )
						 || ( $result[ 'judge' ] == "error"  &&  ( isset( $result[ 'reason' ] )  ||  $result[ 'reason' ] != "inbound_disabled" ) )
							 # 「reasonの無いエラー」と「nabimane側が同期停止中エラー」の場合スルー
						 || $result[ 'judge' ] != "ok"
						)
					{	$proc = "select";
						
						$dfset = "";
						$dfsql = "";
						
						if ( isset( $result[ 'time' ] )  &&  is_array( $result[ 'time' ] ) )
						{	
							$error_list[] = "指定された時間枠が埋まってしまいました。";
							
							if ( isset( $result[ 'reason' ] )  &&  $result[ 'reason' ] == "tel" )
							{	$rgf_ins_ff = 3;
								
							} else
							{	$rgf_ins_ff = 1;
								
							}
							
							# "ReserveGirlFilled"
							$ins_set = Array();
							$ins_set[ 'shop_id' ] = $shop_id;
							$ins_set[ 'girl_id' ] = $db_make[ 'girl_id' ];
							$ins_set[ 'sche_date' ] = $target_date;
							$ins_set[ 'ff' ] = $rgf_ins_ff;
							$ins_set[ 'ft' ] = 113;
							$ins_set[ 'reg_time' ] = "CURRENT_TIMESTAMP";
							$ins_set[ 'EFFECTIVE_FLAG' ] = "1";
							$ins_set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
							
							foreach ( $result[ 'time' ] as $onetime )
							{	
								if ( is_numeric( $onetime ) )
								{	$ins_set[ 'sche_time' ] = $onetime;
									
									#$sql = $mysql->makeINSERTsql( "ReserveGirlFilled" , $ins_set );
									
									$dfsql .= "%%%--start_insert--%%%\n";
									$dfsql .= "tbl%%__%%"."ReserveGirlFilled"."\n";
									$dfsql .= "set%%__%%".json_encode( $ins_set )."\n";
									$dfsql .= "%%%--end_insert--%%%\n";
									
								}
								
								
							}
							
						} else if ( isset( $result[ 'reason' ] )  &&  $result[ 'reason' ] == "キャストが見つかりません。" )
						{	
							$error_list[] = "正常に予約を行えませんでした。";
							$error_list[] = "【一部システム障害発生しております】";
							$error_list[] = "いつもご利用ありがとうございます。<br>ご指名頂きました女の子のスケジュール情報にて<br>システムに障害が発生し予約をお取りすることができませんでした。";
							$error_list[] = "大変お手数でございますが、店舗に直接ご連絡頂き、ご予約をお願いいたします。";
							
						} else
						{	
							$error_list[] = "正常に予約を行えませんでした。";
							
						}
						
						
						# "ReserveGirlFilled"
						# 予約に伴うfillを無効化
						$rgf_set = Array();
						$rgf_set[ 'ff' ] = "0";
						$rgf_set[ 'adm_no' ] = "113";
						$rgf_set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
						$rgf_where = "rcl_id = ".$ins_id;
						#$sql = $mysql->makeUPDATEsql( "ReserveGirlFilled" , $rgf_set , $rgf_where );
						#$dfsql .= $sql."\n";
						$dfsql .= "%%%--start_update--%%%\n";
						$dfsql .= "tbl%%__%%"."ReserveGirlFilled"."\n";
						$dfsql .= "where%%__%%".$rgf_where."\n";
						$dfsql .= "set%%__%%".json_encode( $rgf_set )."\n";
						$dfsql .= "%%%--end_update--%%%\n";
						
						
						# "ReserveCustomerLog"
						# 予約情報の破棄
						# $ins_id
						$rcl_set = Array();
						$rcl_set[ 'cf' ] = "8";
						$rcl_set[ 'adm_no' ] = "113";
						$rcl_set[ 'EFFECTIVE_FLAG' ] = "8";
						$rcl_where = "rcl_id = ".$ins_id;
						#$sql = $mysql->makeUPDATEsql( "ReserveCustomerLog" , $rcl_set , $rcl_where );
						#$dfsql .= $sql."\n";
						$dfsql .= "%%%--start_update--%%%\n";
						$dfsql .= "tbl%%__%%"."ReserveCustomerLog"."\n";
						$dfsql .= "where%%__%%".$rcl_where."\n";
						$dfsql .= "set%%__%%".json_encode( $rcl_set )."\n";
						$dfsql .= "%%%--end_update--%%%\n";
						
						
						# "ReserveTransitionLog"
						# 遷移ログの巻き戻し
						$rtl_set = Array();
						$rtl_set[ 'rcl_id' ] = "NULL";
						$rtl_set[ 'last_proc' ] = "'input'";
						$rtl_where = "rtl_id = ".$log_data[ 'rtl_id' ];
						#$sql = $mysql->makeUPDATEsql( "ReserveTransitionLog" , $rtl_set , $rtl_where );
						#$dfsql .= $sql."\n";
						$dfsql .= "%%%--start_update--%%%\n";
						$dfsql .= "tbl%%__%%"."ReserveTransitionLog"."\n";
						$dfsql .= "where%%__%%".$rtl_where."\n";
						$dfsql .= "set%%__%%".json_encode( $rtl_set )."\n";
						$dfsql .= "%%%--end_update--%%%\n";
						
						
						$url = "http://ts610.sares-server.net/rsv_chkcancel.php?s=".$sv_code;
						$dfpost = Array( "df_text" => $dfsql );
						
						$ch = curl_init();
						curl_setopt( $ch , CURLOPT_URL , $url );
						curl_setopt( $ch , CURLOPT_POST , 1 );
						curl_setopt( $ch , CURLOPT_RETURNTRANSFER , TRUE );
						curl_setopt( $ch , CURLOPT_POSTFIELDS , $dfpost );
						$result = curl_exec( $ch );
						
						unset( $ch );
						
						
						$return_page_url = "/reserve/cast/";
						if ( $db_make[ 'girl_id' ] != 0 )
						{	$return_page_url .= $_REQUEST[ 'girl_id' ]."/";
						}
						$repl_bfr = Array
						(	"1" => "%%%--error_message--%%%"
						,	"2" => "%%%--return_page_url--%%%"
						);
						$repl_aft = Array
						(	"1" => "<p style=\"margin:16px 0;\">".implode( "</p><p style=\"margin:16px 0;\">" , $error_list )."</p>"		# "%%%--error_message--%%%"
						#(	"1" => $error_message		# "%%%--error_message--%%%"
						,	"2" => $return_page_url		# "%%%--return_page_url--%%%"
						);
						$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );
						
						
						
					} else
					{	
						
						
						$url = "http://ts610.sares-server.net/rsv_chkok.php?s=".$sv_code;
						$dfpost = Array( "ins_id" => $ins_id );
						
						$ch = curl_init();
						curl_setopt( $ch , CURLOPT_URL , $url );
						curl_setopt( $ch , CURLOPT_POST , 1 );
						curl_setopt( $ch , CURLOPT_RETURNTRANSFER , TRUE );
						curl_setopt( $ch , CURLOPT_POSTFIELDS , $dfpost );
						$result = curl_exec( $ch );
						
						unset( $ch );
						
						$dl_str .= "\n\n--------------------\n\n";
						$dl_str .= $url."\n";
						$dl_str .= $ins_id."\n";
						$dl_str .= $result."\n\n--------------------\n\n";
						
						$deb_log = $deb_l_dir."/".$deblogfn.".txt";
						$dlfp = fopen( $deb_log , "w+" );
						fwrite( $dlfp , $dl_str );
						fclose( $dlfp );
						
					}
				} else if ( $ins_id != "" )
				{	
					
					$url = "http://ts610.sares-server.net/rsv_chkok.php?s=".$sv_code;
					$dfpost = Array( "ins_id" => $ins_id );
					
					$ch = curl_init();
					curl_setopt( $ch , CURLOPT_URL , $url );
					curl_setopt( $ch , CURLOPT_POST , 1 );
					curl_setopt( $ch , CURLOPT_RETURNTRANSFER , TRUE );
					curl_setopt( $ch , CURLOPT_POSTFIELDS , $dfpost );
					$result = curl_exec( $ch );
					
					unset( $ch );
					
					if ( $db_make[ 'girl_id' ] != 0 )
					{	$dl_str = "no nabimane data\n\n--------------------\n\n";
					} else
					{	$dl_str = "フリー指名\n\n--------------------\n\n";
					}
					$dl_str .= "\n\n--------------------\n\n";
					$dl_str .= $url."\n";
					$dl_str .= $ins_id."\n";
					$dl_str .= $result."\n\n--------------------\n\n";
					
					$deb_log = $deb_l_dir."/".$deblogfn.".txt";
					$dlfp = fopen( $deb_log , "w+" );
					fwrite( $dlfp , $dl_str );
					fclose( $dlfp );
					chmod( $deb_log , 0777 );
					
				} else
				{	
					$error_list[] = "ネット予約に失敗しました。";
					$error_list[] = "再度ご予約を行っていただくか、店舗へ直接ご予約をお願い致します。";
					
					$return_page_url = "/reserve/cast/";
					if ( $db_make[ 'girl_id' ] != 0 )
					{	$return_page_url .= $_REQUEST[ 'girl_id' ]."/";
					}
					$repl_bfr = Array
					(	"1" => "%%%--error_message--%%%"
					,	"2" => "%%%--return_page_url--%%%"
					);
					$repl_aft = Array
					(	"1" => "<p style=\"margin:16px 0;\">".implode( "</p><p style=\"margin:16px 0;\">" , $error_list )."</p>"		# "%%%--error_message--%%%"
					#(	"1" => $error_message		# "%%%--error_message--%%%"
					,	"2" => $return_page_url		# "%%%--return_page_url--%%%"
					);
					$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 1 ] );
					
				}
				
				# 
				# 
				# 
				#########################
			}
			
			if ( Count( $error_list ) == 0  &&  $proc == "execute" )
			{	$proc = "execute";
				$mail_sub_ary = explode( "\n" , $r_setting[ 5 ] );
				
				if ( $input_default[ 'phone_time_default' ] == "" )
				{	$input_default[ 'phone_time_default' ] = "何時でもよい";
				}
				
				$sel_nominate_price = "";
				if ( $if_girl_nominated != "" )
				{	$sel_nominate_price = number_format( $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'price' ] );
				}
				
				$repl_bfr = Array
				(	 "1" => "%%%--if_girl_nominated--%%%"		# "女の子指名をした場合、キャスト情報枠(sec.9)への置換" )
				,	 "2" => "%%%--selected_date_m--%%%"		# "選択された日時「月」" )
				,	 "3" => "%%%--selected_date_d--%%%"		# "選択された日時「日」" )
				,	 "4" => "%%%--selected_date_w--%%%"		# "選択された日時「曜日」" )
				,	 "5" => "%%%--selected_time_h--%%%"		# "選択された日時「時」" )
				,	 "6" => "%%%--selected_time_i--%%%"		# "選択された日時「分」" )
				,	"11" => "%%%--sel_nominate_title--%%%"		# "選択された指名料金名に置換。<br>フリーの場合、「フリー予約」に置換" )
				,	"12" => "%%%--sel_nominate_price--%%%"		# "選択された指名料金額に置換。<br>フリーの場合、「0」に置換" )
				,	"13" => "%%%--sel_course_minutes--%%%"		# "選択された時間コースの時間に置換。" )
				,	"14" => "%%%--sel_course_price--%%%"		# "選択された時間コースの料金に置換。" )
				,	"15" => "%%%--if_option_selected--%%%"		# "オプション選択がある場合、<br>(sec.7)に置換。<br>無い場合、カラに置換" )
				,	"16" => "%%%--sel_total_price--%%%"		# "選択された内容での料金総額に置換。" )
				,	"20" => "%%%--input_reserve_name--%%%"		# "入力されたお名前" )
				,	"21" => "%%%--input_contact_phone--%%%"		# "入力された電話番号" )
				,	"22" => "%%%--input_contact_mail--%%%"		# "入力されたメアド" )
				,	"23" => "%%%--input_membership_number--%%%"		# "入力された店舗会員番号" )
				,	"24" => "%%%--input_membership_subscription--%%%"		# "入力されたサブスク会員番号" )
				,	"25" => "%%%--input_phone_time--%%%"		# "選択されたご連絡希望時間" )
				,	"26" => "%%%--input_phone_request--%%%"		# "入力されたご連絡希望時間" )
				);
				$repl_aft = Array
				(	 "1" => $if_girl_nominated		# "%%%--if_girl_nominated--%%%"
				,	 "2" => $selected_date_m	# "%%%--selected_date_m--%%%"
				,	 "3" => $selected_date_d	# "%%%--selected_date_d--%%%"
				,	 "4" => $selected_date_w	# "%%%--selected_date_w--%%%"
				,	 "5" => $selected_time_h	# "%%%--selected_time_h--%%%"
				,	 "6" => $selected_time_i	# "%%%--selected_time_i--%%%"
				,	"11" => $mail_nominate_title		# "%%%--sel_nominate_title--%%%"
				,	"12" => $sel_nominate_price		# "%%%--sel_nominate_price--%%%"
				,	"13" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'minutes' ]		# "%%%--sel_course_minutes--%%%"
				,	"14" => number_format( $course_list[ $_REQUEST[ 'course_select' ] ][ 'price' ] )		# "%%%--sel_course_price--%%%"
				,	"15" => $if_option_selected		# "%%%--if_option_selected--%%%"
				,	"16" => number_format( $sel_total_price )		# "%%%--sel_total_price--%%%"
				,	"20" => $input_default[ 'r_name_default' ]		# "%%%--input_reserve_name--%%%"
				,	"21" => $input_default[ 'c_phone_default' ]		# "%%%--input_contact_phone--%%%"
				,	"22" => $input_default[ 'c_mail_default' ]		# "%%%--input_contact_mail--%%%"
				,	"23" => $input_default[ 'm_number_default' ]		# "%%%--input_membership_number--%%%"
				,	"24" => $input_default[ 'm_subscription_default' ]		# "%%%--input_membership_subscription--%%%"
				,	"25" => $input_default[ 'phone_time_default' ]		# "%%%--input_phone_time--%%%"
				,	"26" => $input_default[ 'phone_request_default' ]		# "%%%--input_phone_request--%%%"
				);
				$mail_body = Str_Replace( $repl_bfr , $repl_aft , $r_setting[ 6 ] );
				
				
				$shop_mail_body = "OHPネット予約が入りました。(".Date( "m/d H:i" ).")\n";
				$shop_mail_body .= "以下のメールをお客様に送信しております。\n";
				$shop_mail_body .= "＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋＋\n\n";
				$shop_mail_body .= $mail_body;
				
				
				include( "/drd/_temp/1/reserve__mail_setting.php" );
				
				
				########################
				# お客様にメール
				########################
				
				if ( isset( $reserve_mail_shop_special[ $shop_id ] )  ||  isset( $reserve_mail_setting[ $shop_data[ 'group_id' ] ] ) )
				{	
					if ( isset( $reserve_mail_shop_special[ $shop_id ] ) )
					{	$mset = $reserve_mail_shop_special[ $shop_id ];
					} else
					{	$mset = $reserve_mail_setting[ $shop_data[ 'group_id' ] ];
					}
					
					
					// 自身の環境に合わせてPHPMailer読み込みパスを修正
					define( "PMDIR" , "/drd/fwsadmin/phpmailer" );
					require_once( PMDIR . "/src/Exception.php" );
					require_once( PMDIR . "/src/PHPMailer.php" );
					require_once( PMDIR . "/src/SMTP.php" );
					
					// PHPMailerの使用
					$mailer = new PHPMailer(true);		//Passing `true` enables exceptions
					
					$from_addr = $mset[ 'from_addr' ];
					
					try
					{	// Server settings
						$mailer->CharSet = 'Shift-JIS';
						$mailer->SMTPDebug = 0;				 // Enable verbose debug output
						$mailer->isSMTP();							// Set mailer to use SMTP
						$mailer->Host = $mset[ 'host' ];		// Specify main and backup SMTP servers
						$mailer->SMTPAuth = true;			 // Enable SMTP authentication
						$mailer->Username = $mset[ 'user' ];	// SMTP username
						$mailer->Password = $mset[ 'pass' ];// SMTP password
						$mailer->Port = 587;						// TCP port to connect to (ssl:465)
						
						//Recipients
						$mailer->setFrom( $mset[ 'from_addr' ] , mb_encode_mimeheader( $mset[ 'from_name' ] ) );
						$mailer->addAddress( $input_default[ 'c_mail_default' ] );	// Name is optional
						
						//Content
						$mailer->isHTML(false);
						$mailer->Subject = mb_encode_mimeheader( Trim( $mail_sub_ary[ 0 ] ) );
						$mailer->Body = $mail_body;
						
						$mailer->send();
						$result_msg = "メール送信処理が行われました。";
					} catch ( Exception $e )
					{	$result_msg = "<span style=\"color:#FF0000;\">メール送信処理が正しく行われませんでした。</span>";
						$error_code = $mailer->ErrorInfo;
					}
					
					$mailer->__destruct();
					unset( $mailer );
					
					
					
					########################
					### 店舗にメール
					########################
					
					$mailer = new PHPMailer(true);		//Passing `true` enables exceptions
					try
					{	// Server settings
						$mailer->CharSet = 'Shift-JIS';
						$mailer->SMTPDebug = 0;				 // Enable verbose debug output
						$mailer->isSMTP();							// Set mailer to use SMTP
						$mailer->Host = $mset[ 'host' ];		// Specify main and backup SMTP servers
						$mailer->SMTPAuth = true;			 // Enable SMTP authentication
						$mailer->Username = $mset[ 'user' ];	// SMTP username
						$mailer->Password = $mset[ 'pass' ];// SMTP password
						$mailer->Port = 587;						// TCP port to connect to (ssl:465)
						
						//Recipients
						$mailer->setFrom( $mset[ 'from_addr' ] , mb_encode_mimeheader( $mset[ 'from_name' ] ) );
						foreach ( explode( "\n" , $r_setting[ 0 ] ) as $oneaddr )
						{	if ( Trim( $oneaddr ) != "" )
							{	$mailer->addAddress( $oneaddr );	// Name is optional
							}
						}
						
						//Content
						$mailer->isHTML(false);
						$mailer->Subject = mb_encode_mimeheader( Trim( $mail_sub_ary[ 1 ] ) );
						$mailer->Body = $shop_mail_body;
						
						$mailer->send();
					} catch ( Exception $e )
					{	$error_code = $mailer->ErrorInfo;
					}
					
					$mailer->__destruct();
					unset( $mailer );
					
					
					########################
					### デバッグメール
					########################
					
					$mailer = new PHPMailer(true);		//Passing `true` enables exceptions
					try
					{	// Server settings
						$mailer->CharSet = 'Shift-JIS';
						$mailer->SMTPDebug = 0;				 // Enable verbose debug output
						$mailer->isSMTP();							// Set mailer to use SMTP
						$mailer->Host = $mset[ 'host' ];		// Specify main and backup SMTP servers
						$mailer->SMTPAuth = true;			 // Enable SMTP authentication
						$mailer->Username = $mset[ 'user' ];	// SMTP username
						$mailer->Password = $mset[ 'pass' ];// SMTP password
						$mailer->Port = 587;						// TCP port to connect to (ssl:465)
						
						//Recipients
						$mailer->setFrom( $mset[ 'from_addr' ] , mb_encode_mimeheader( $mset[ 'from_name' ] ) );
						$mailer->addAddress( "rzcw5yz3@fwsadmin.work" );	// Name is optional
						
						//Content
						$mailer->isHTML(false);
						$mailer->Subject = mb_encode_mimeheader( Trim( $mail_sub_ary[ 1 ] ) );
						$mailer->Body = $shop_mail_body;
						
						$mailer->send();
					} catch ( Exception $e )
					{	
					}
					
					$mailer->__destruct();
					unset( $mailer );
					
					
				}
				
			} else if ( $proc == "confirm" )
			{	$proc = "confirm";
				
				$prev_hidden_tags .= "<input type=\"hidden\" name=\"r_proc\" value=\"input\">\n";
				$next_hidden_tags .= "<input type=\"hidden\" name=\"r_proc\" value=\"execute\">\n";
				if ( isset( $_REQUEST[ 'nominate_type' ] ) )
				{	$system_hidden_tags .= "<input type=\"hidden\" name=\"nominate_type\" value=\"".$_REQUEST[ 'nominate_type' ]."\">\n";
				}
				$system_hidden_tags .= "<input type=\"hidden\" name=\"course_select\" value=\"".$_REQUEST[ 'course_select' ]."\">\n";
				
				if ( isset( $_REQUEST[ 'option_select' ] ) )
				{	foreach ( $_REQUEST[ 'option_select' ] as $one )
					{	$system_hidden_tags .= "<input type=\"hidden\" name=\"option_select[]\" value=\"".$one."\">\n";
					}
				}
				
				foreach ( $field_list[ 'input' ] as $clm => $str )
				{	if ( isset( $_REQUEST[ $clm ] ) )
					{	$system_hidden_tags .= "<input type=\"hidden\" name=\"".$clm."\" value=\"".$_REQUEST[ $clm ]."\">\n";
					}
				}
				
				
			} else if ( $proc != "select" )
			{	$proc = "input";
				
				$indispensable_mn = "";
				$indispensable_ms = "";
				
				
				if ( in_array( $selected_day_after , $m_n_indispensable ) )
				{	$indispensable_mn = "<span class=\"indispensable\">※必須</span>";
				}
				
				$subscription_input_field = "";
				if ( in_array( $selected_day_after , $h_c_indispensable ) )
				{	$indispensable_ms = "<span class=\"indispensable\">※必須</span>";
					
					$subscription_input_field = Str_Replace
						(	Array( "%%%--m_subscription_default--%%%"         , "%%%--indispensable_ms--%%%" )
						,	Array( $input_default[ 'm_subscription_default' ] , $indispensable_ms )
						,	$cmptd[ 20 ]
						);
					
				}
				
				$prev_hidden_tags .= $for_input_delivery;
				$prev_hidden_tags .= "<input type=\"hidden\" name=\"r_proc\" value=\"select\">\n";
				$next_hidden_tags .= "<input type=\"hidden\" name=\"r_proc\" value=\"confirm\">\n";
				if ( isset( $_REQUEST[ 'nominate_type' ] ) )
				{	$system_hidden_tags .= "<input type=\"hidden\" name=\"nominate_type\" value=\"".$_REQUEST[ 'nominate_type' ]."\">\n";
				}
				$system_hidden_tags .= "<input type=\"hidden\" name=\"course_select\" value=\"".$_REQUEST[ 'course_select' ]."\">\n";
				
				if ( isset( $_REQUEST[ 'option_select' ] ) )
				{	foreach ( $_REQUEST[ 'option_select' ] as $one )
					{	$system_hidden_tags .= "<input type=\"hidden\" name=\"option_select[]\" value=\"".$one."\">\n";
					}
				}
			}
		} else
		{	
			$proc = "select";
		}
	}
	
	
	
	if ( !isset( $page_main_body ) )
	{
		$error_retry_part = "";
		if ( isset( $error_list )  &&  Count( $error_list ) > 0 )
		{	$error_msg_repeats = "";
			foreach ( $error_list as $one )
			{	$error_msg_repeats .= Str_Replace( "%%%--error_message--%%%" , $one , $cmptd[ 13 ] );
			}
			$error_retry_part = Str_Replace( "%%%--error_msg_repeats--%%%" , $error_msg_repeats , $cmptd[ 12 ] );
			
			
		}
		
		if ( $proc == "select" )
		{	
			$system_hidden_tags .= "<input type=\"hidden\" name=\"r_proc\" value=\"input\">\n";
			
			if ( $_REQUEST[ 'girl_id' ] == "free-reserve" )
			{	$return_page_url = $dual_domain_dir."/reserve/";
			} else
			{	$return_page_url = $dual_domain_dir."/reserve/cast/".$_REQUEST[ 'girl_id' ]."/";
			}
			
			$system_hidden_tags .= $for_input_delivery;
			
			
			$repl_bfr = Array
			(	 "1" => "%%%--cast_data_part--%%%"
			,	 "2" => "%%%--nominate_select--%%%"
			,	 "3" => "%%%--course_select--%%%"
			,	 "4" => "%%%--option_select--%%%"
			,	 "5" => "%%%--system_hidden_tags--%%%"
			,	 "6" => "%%%--error_retry_part--%%%"
			,	 "7" => "%%%--return_page_url--%%%"
			,	"10" => "%%%--sche_data_repeats--%%%"
			,	"41" => "%%%--selected_date_m--%%%" # 選択された日時「月」
			,	"42" => "%%%--selected_date_d--%%%" # 選択された日時「日」
			,	"43" => "%%%--selected_date_w--%%%" # 選択された日時「曜日」
			,	"44" => "%%%--selected_wd_class--%%%" # 選択された曜日によってのcss用の置換<br>(weekday/saturday/holiday)
			,	"45" => "%%%--selected_time_h--%%%" # 選択された日時「時」
			,	"46" => "%%%--selected_time_i--%%%" # 選択された日時「分」
			);
			$repl_aft = Array
			(	 "1" => $cast_data_part		# "%%%--cast_data_part--%%%"
			,	 "2" => $nominate_select		# "%%%--nominate_select--%%%"
			,	 "3" => $course_select		# "%%%--course_select--%%%"
			,	 "4" => $option_select		# "%%%--option_select--%%%"
			,	 "5" => $system_hidden_tags		# "%%%--system_hidden_tags--%%%"
			,	 "6" => $error_retry_part		# "%%%--error_retry_part--%%%"
			,	 "7" => $return_page_url		# "%%%--return_page_url--%%%"
			,	"10" => $sche_data_repeats		# "%%%--sche_data_repeats--%%%"
			,	"41" => $selected_date_m	# "%%%--selected_date_m--%%%"
			,	"42" => $selected_date_d	# "%%%--selected_date_d--%%%"
			,	"43" => $selected_date_w	# "%%%--selected_date_w--%%%"
			,	"44" => $selected_wd_class	# "%%%--selected_wd_class--%%%"
			,	"45" => $selected_time_h	# "%%%--selected_time_h--%%%"
			,	"46" => $selected_time_i	# "%%%--selected_time_i--%%%"
			);
			$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 2 ] );
			
			
			
		} else
		{
			$sel_nominate_price = "";
			$sel_nominate_num = "0";
			if ( $_REQUEST[ 'girl_id' ] == "free-reserve" )
			{	$prt_nominate_title = "フリー予約";
			} else
			{	$prt_nominate_title = $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'title' ];
				$sel_nominate_price = number_format( $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'price' ] );
				$sel_nominate_num = $nominate_list[ $_REQUEST[ 'nominate_type' ] ][ 'num' ];
			}
			
			
			if ( $proc == "input" )
			{	
				$phone_time_radio = "";
				if ( isset( $r_setting[ 10 ] ) )
				{	
					$phone_time_branch = explode( "\n" , $r_setting[ 10 ] );
					
					$pt_default = "何時でもよい";
					foreach ( $phone_time_branch as $oneb )
					{	$oneb = Trim( $oneb );
						if ( isset( $_REQUEST[ 'phone_time' ] )  &&  $oneb != ""  &&  $oneb == $_REQUEST[ 'phone_time' ] )
						{	$pt_default = $_REQUEST[ 'phone_time' ];
						}
					}
					
					$ptrn = 0;
						$repl_bfr = Array
						(	"1" => "%%%--default_checked--%%%"
						,	"2" => "%%%--phone_time_value--%%%"
						,	"3" => "%%%--phone_time_order--%%%"
						#,	"" => ""
						);
					foreach ( $phone_time_branch as $oneb )
					{	$oneb = Trim( $oneb );
						if ( $oneb != "" )
						{	$ptrn++;
							$repl_aft = Array();
							if ( $oneb == $pt_default )
							{	# "%%%--default_checked--%%%"
								$repl_aft[ "1" ] = " checked";
							} else
							{	$repl_aft[ "1" ] = "";
							}
							$repl_aft[ "2" ] = $oneb;
							$repl_aft[ "3" ] = $ptrn;
							
							$phone_time_radio .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 19 ] );
						}
					}
					
				}
				
				$repl_bfr = Array
				(	 "1" => "%%%--cast_data_part--%%%"
				,	 "2" => "%%%--sel_nominate_num--%%%"
				,	 "3" => "%%%--sel_nominate_title--%%%"
				,	 "4" => "%%%--sel_nominate_price--%%%"
				,	 "5" => "%%%--sel_course_num--%%%"
				,	 "6" => "%%%--sel_course_minutes--%%%"
				,	 "7" => "%%%--sel_course_price--%%%"
				,	"10" => "%%%--if_option_selected--%%%"
				,	"15" => "%%%--sel_total_price--%%%"
				,	"20" => "%%%--system_hidden_tags--%%%"
				,	"21" => "%%%--prev_hidden_tags--%%%"
				,	"22" => "%%%--next_hidden_tags--%%%"
				,	"25" => "%%%--indispensable_mn--%%%"
				,	"26" => "%%%--indispensable_ms--%%%"
				,	"30" => "%%%--error_retry_part--%%%"
				,	"31" => "%%%--r_name_default--%%%"
				,	"32" => "%%%--c_phone_default--%%%"
				,	"33" => "%%%--c_mail_default--%%%"
				,	"34" => "%%%--m_number_default--%%%"
				,	"35" => "%%%--subscription_input_field--%%%"
				,	"36" => "%%%--phone_time_default--%%%"
				,	"38" => "%%%--phone_time_radio--%%%"
				,	"39" => "%%%--phone_request_default--%%%"
				,	"41" => "%%%--selected_date_m--%%%" # 選択された日時「月」
				,	"42" => "%%%--selected_date_d--%%%" # 選択された日時「日」
				,	"43" => "%%%--selected_date_w--%%%" # 選択された日時「曜日」
				,	"44" => "%%%--selected_wd_class--%%%" # 選択された曜日によってのcss用の置換<br>(weekday/saturday/holiday)
				,	"45" => "%%%--selected_time_h--%%%" # 選択された日時「時」
				,	"46" => "%%%--selected_time_i--%%%" # 選択された日時「分」
				);
				$repl_aft = Array
				(	 "1" => $cast_data_part		# "%%%--cast_data_part--%%%"
				,	 "2" => $sel_nominate_num		# "%%%--sel_nominate_num--%%%"
				,	 "3" => $prt_nominate_title		# "%%%--sel_nominate_title--%%%"
				,	 "4" => $sel_nominate_price		# "%%%--sel_nominate_price--%%%"
				,	 "5" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'num' ]		# "%%%--sel_course_num--%%%"
				,	 "6" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'minutes' ]		# "%%%--sel_course_minutes--%%%"
				,	 "7" => number_format( $course_list[ $_REQUEST[ 'course_select' ] ][ 'price' ] )		# "%%%--sel_course_price--%%%"
				,	"10" => $if_option_selected		# "%%%--if_option_selected--%%%"
				,	"15" => number_format( $sel_total_price )		# "%%%--sel_total_price--%%%"
				,	"20" => $system_hidden_tags		# "%%%--system_hidden_tags--%%%"
				,	"21" => $prev_hidden_tags		# "%%%--prev_hidden_tags--%%%"
				,	"22" => $next_hidden_tags		# "%%%--next_hidden_tags--%%%"
				,	"25" => $indispensable_mn		# "%%%--indispensable_mn--%%%"
				,	"26" => $indispensable_ms		# "%%%--indispensable_ms--%%%"
				,	"30" => $error_retry_part		# "%%%--error_retry_part--%%%"
				,	"31" => $input_default[ 'r_name_default' ]
				,	"32" => $input_default[ 'c_phone_default' ]
				,	"33" => $input_default[ 'c_mail_default' ]
				,	"34" => $input_default[ 'm_number_default' ]
				,	"35" => $subscription_input_field
				,	"36" => $input_default[ 'phone_time_default' ]
				,	"38" => $phone_time_radio		# "%%%--phone_time_radio--%%%"
				,	"39" => $input_default[ 'phone_request_default' ]		# "%%%--phone_request_default--%%%"
				,	"41" => $selected_date_m	# "%%%--selected_date_m--%%%"
				,	"42" => $selected_date_d	# "%%%--selected_date_d--%%%"
				,	"43" => $selected_date_w	# "%%%--selected_date_w--%%%"
				,	"44" => $selected_wd_class	# "%%%--selected_wd_class--%%%"
				,	"45" => $selected_time_h	# "%%%--selected_time_h--%%%"
				,	"46" => $selected_time_i	# "%%%--selected_time_i--%%%"
				);
				$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 14 ] );
			} else if ( $proc == "confirm" )
			{	
				if ( $input_default[ 'm_number_default' ] == "" )
				{	$input_default[ 'm_number_default' ] = "<span style=\"font-size:10px;\">(入力されておりません)</span>";
				}
				if ( $input_default[ 'phone_time_default' ] == "" )
				{	$input_default[ 'phone_time_default' ] = "何時でもよい";
				}
				
				$subscription_display_field = "";
				if ( in_array( $selected_day_after , $h_c_indispensable ) )
				{	$subscription_display_field = Str_Replace( "%%%--input_subscription_code--%%%" , $input_default[ 'm_subscription_default' ] , $cmptd[ 21 ] );
				}
				
				$repl_bfr = Array
				(	 "1" => "%%%--cast_data_part--%%%"
				,	 "2" => "%%%--sel_nominate_num--%%%"
				,	 "3" => "%%%--sel_nominate_title--%%%"
				,	 "4" => "%%%--sel_nominate_price--%%%"
				,	 "5" => "%%%--sel_course_num--%%%"
				,	 "6" => "%%%--sel_course_minutes--%%%"
				,	 "7" => "%%%--sel_course_price--%%%"
				,	"10" => "%%%--if_option_selected--%%%"
				,	"15" => "%%%--sel_total_price--%%%"
				,	"20" => "%%%--system_hidden_tags--%%%"
				,	"21" => "%%%--prev_hidden_tags--%%%"
				,	"22" => "%%%--next_hidden_tags--%%%"
				,	"30" => "%%%--error_retry_part--%%%"
				,	"31" => "%%%--input_reserve_name--%%%"
				,	"32" => "%%%--input_contact_phone--%%%"
				,	"33" => "%%%--input_contact_mail--%%%"
				,	"34" => "%%%--input_membership_number--%%%"
				,	"35" => "%%%--subscription_display_field--%%%"
				,	"36" => "%%%--input_phone_time--%%%"
				,	"37" => "%%%--input_phone_request--%%%"
				,	"40" => "%%%--rsv_notes--%%%"
				,	"41" => "%%%--selected_date_m--%%%" # 選択された日時「月」
				,	"42" => "%%%--selected_date_d--%%%" # 選択された日時「日」
				,	"43" => "%%%--selected_date_w--%%%" # 選択された日時「曜日」
				,	"44" => "%%%--selected_wd_class--%%%" # 選択された曜日によってのcss用の置換<br>(weekday/saturday/holiday)
				,	"45" => "%%%--selected_time_h--%%%" # 選択された日時「時」
				,	"46" => "%%%--selected_time_i--%%%" # 選択された日時「分」
				);
				$repl_aft = Array
				(	 "1" => $cast_data_part		# "%%%--cast_data_part--%%%"
				,	 "2" => $sel_nominate_num		# "%%%--sel_nominate_num--%%%"
				,	 "3" => $prt_nominate_title		# "%%%--sel_nominate_title--%%%"
				,	 "4" => $sel_nominate_price		# "%%%--sel_nominate_price--%%%"
				,	 "5" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'num' ]		# "%%%--sel_course_num--%%%"
				,	 "6" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'minutes' ]		# "%%%--sel_course_minutes--%%%"
				,	 "7" => number_format( $course_list[ $_REQUEST[ 'course_select' ] ][ 'price' ] )		# "%%%--sel_course_price--%%%"
				,	"10" => $if_option_selected		# "%%%--if_option_selected--%%%"
				,	"15" => number_format( $sel_total_price )		# "%%%--sel_total_price--%%%"
				,	"20" => $system_hidden_tags		# "%%%--system_hidden_tags--%%%"
				,	"21" => $prev_hidden_tags		# "%%%--prev_hidden_tags--%%%"
				,	"22" => $next_hidden_tags		# "%%%--next_hidden_tags--%%%"
				,	"30" => $error_retry_part		# "%%%--error_retry_part--%%%"
				,	"31" => $_REQUEST[ 'reserve_name' ]
				,	"32" => $input_default[ 'c_phone_default' ]
				,	"33" => $input_default[ 'c_mail_default' ]
				,	"34" => $input_default[ 'm_number_default' ]
				,	"35" => $subscription_display_field
				,	"36" => $input_default[ 'phone_time_default' ]
				,	"37" => $input_default[ 'phone_request_default' ]
				,	"40" => $rsv_notes		# "%%%--rsv_notes--%%%"
				,	"41" => $selected_date_m	# "%%%--selected_date_m--%%%"
				,	"42" => $selected_date_d	# "%%%--selected_date_d--%%%"
				,	"43" => $selected_date_w	# "%%%--selected_date_w--%%%"
				,	"44" => $selected_wd_class	# "%%%--selected_wd_class--%%%"
				,	"45" => $selected_time_h	# "%%%--selected_time_h--%%%"
				,	"46" => $selected_time_i	# "%%%--selected_time_i--%%%"
				);
				$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 17 ] );
			} else if ( $proc == "execute" )
			{	
				if ( $input_default[ 'm_number_default' ] == "" )
				{	$input_default[ 'm_number_default' ] = "<span style=\"font-size:10px;\">(入力されておりません)</span>";
				}
				
				$subscription_display_field = "";
				if ( in_array( $selected_day_after , $h_c_indispensable ) )
				{	$subscription_display_field = Str_Replace( "%%%--input_subscription_code--%%%" , $input_default[ 'm_subscription_default' ] , $cmptd[ 21 ] );
				}
				
				
				$repl_bfr = Array
				(	 "1" => "%%%--cast_data_part--%%%"
				,	 "2" => "%%%--sel_nominate_num--%%%"
				,	 "3" => "%%%--sel_nominate_title--%%%"
				,	 "4" => "%%%--sel_nominate_price--%%%"
				,	 "5" => "%%%--sel_course_num--%%%"
				,	 "6" => "%%%--sel_course_minutes--%%%"
				,	 "7" => "%%%--sel_course_price--%%%"
				,	"10" => "%%%--if_option_selected--%%%"
				,	"15" => "%%%--sel_total_price--%%%"
				,	"30" => "%%%--error_retry_part--%%%"
				,	"31" => "%%%--input_reserve_name--%%%"
				,	"32" => "%%%--input_contact_phone--%%%"
				,	"33" => "%%%--input_contact_mail--%%%"
				,	"34" => "%%%--input_membership_number--%%%"
				,	"35" => "%%%--subscription_display_field--%%%"
				,	"36" => "%%%--input_phone_time--%%%"
				,	"37" => "%%%--input_phone_request--%%%"
				,	"41" => "%%%--selected_date_m--%%%" # 選択された日時「月」
				,	"42" => "%%%--selected_date_d--%%%" # 選択された日時「日」
				,	"43" => "%%%--selected_date_w--%%%" # 選択された日時「曜日」
				,	"44" => "%%%--selected_wd_class--%%%" # 選択された曜日によってのcss用の置換<br>(weekday/saturday/holiday)
				,	"45" => "%%%--selected_time_h--%%%" # 選択された日時「時」
				,	"46" => "%%%--selected_time_i--%%%" # 選択された日時「分」
				);
				$repl_aft = Array
				(	 "1" => $cast_data_part		# "%%%--cast_data_part--%%%"
				,	 "2" => $sel_nominate_num		# "%%%--sel_nominate_num--%%%"
				,	 "3" => $prt_nominate_title		# "%%%--sel_nominate_title--%%%"
				,	 "4" => $sel_nominate_price		# "%%%--sel_nominate_price--%%%"
				,	 "5" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'num' ]		# "%%%--sel_course_num--%%%"
				,	 "6" => $course_list[ $_REQUEST[ 'course_select' ] ][ 'minutes' ]		# "%%%--sel_course_minutes--%%%"
				,	 "7" => number_format( $course_list[ $_REQUEST[ 'course_select' ] ][ 'price' ] )		# "%%%--sel_course_price--%%%"
				,	"10" => $if_option_selected		# "%%%--if_option_selected--%%%"
				,	"15" => number_format( $sel_total_price )		# "%%%--sel_total_price--%%%"
				,	"30" => $error_retry_part		# "%%%--error_retry_part--%%%"
				,	"31" => $_REQUEST[ 'reserve_name' ]
				,	"32" => $input_default[ 'c_phone_default' ]
				,	"33" => $input_default[ 'c_mail_default' ]
				,	"34" => $input_default[ 'm_number_default' ]
				,	"35" => $subscription_display_field
				,	"36" => $input_default[ 'phone_time_default' ]
				,	"37" => $input_default[ 'phone_request_default' ]
				,	"41" => $selected_date_m	# "%%%--selected_date_m--%%%"
				,	"42" => $selected_date_d	# "%%%--selected_date_d--%%%"
				,	"43" => $selected_date_w	# "%%%--selected_date_w--%%%"
				,	"44" => $selected_wd_class	# "%%%--selected_wd_class--%%%"
				,	"45" => $selected_time_h	# "%%%--selected_time_h--%%%"
				,	"46" => $selected_time_i	# "%%%--selected_time_i--%%%"
				);
				$page_main_body = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 18 ] );
				
				
				
			}
		}
	}
}


// ------------------------------------------------

$mainpart_repl_bfr = Array
(	 "1" => "%%%--page_main_body--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $page_main_body
);


######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
include( "/drd/_temp/1/__templete_main.php" );
?>