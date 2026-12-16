<?php
######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
include( "/drd/_temp/1/__templete_app.php" );
######################################### 
include_once( "/drd/_temp/1/reserve__common.php" );
#include_once( "/drd/_temp/".$shop_data[ 'temp_num' ]."/reserve__common.php" );

$open_gid_list = Array();
$posted = "";
if ( isset( $_POST[ 'search_cast' ] )  &&  Trim( $_POST[ 'search_cast' ] ) != "" )
{	
	$posted = $_POST[ 'search_cast' ];
	
	$gid_aft = Array();
	$where = $where_b."  AND  open_flag = 1  AND  ";
	$where .= "( name like '%".$_POST[ 'search_cast' ]."%'  OR  reading like '%".$_POST[ 'search_cast' ]."%' )";
	$ext = " ORDER BY reading ASC";
	
	$clm = "girl_id,name,reading";
	$rtn = $mysql->select( $clm , "GirlDataBasic" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( str_starts_with( $data[ 'name' ] , $posted )  ||  str_starts_with( $data[ 'name' ] , preg_quote( $posted ) ) )
		{	$open_gid_list[] = $data[ 'girl_id' ];
		} else
		{	$gid_aft[] = $data[ 'girl_id' ];
		}
	}
	
	foreach ( $gid_aft as $oneid )
	{	$open_gid_list[] = $oneid;
	}
	
}

$add_gid = Array();
$tmp_fixed_g = Array();		# キャストごと用
$sche_data_g = Array();
$ng_list = Array();

if ( Count( $open_gid_list ) > 0 )
{	
	$where = "girl_id in (".implode( "," , $open_gid_list ).")";
	$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		if ( $data[ 'ed_h' ] < $shop_data[ 'time_o' ] )
		{	$data[ 'ed_h' ] = 0;
			$data[ 'ed_d' ] = 0;
		}
		$tmp_fixed_g[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
		if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
		{	$add_gid[] = $data[ 'girl_id' ];
		}
	}
	
	$where .= "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ $stda ][ 0 ] );
	$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $edda ][ 0 ] );
	if ( isset( $double_cast_rsv_ok[ $shop_id ] ) )
	{	
	} else
	{	$where .= "  AND  ( other_shop is NULL  OR  other_shop = 0 )";
	}
	$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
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
		{	$sche_data_g[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
			if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
			{	$add_gid[] = $data[ 'girl_id' ];
			}
		}
	}
	
	
	$where_f = "  AND  ff not in (0,5)";
	$where_d = "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ $stda ][ 0 ] );
	$where_d .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ $edda ][ 0 ] );
	$where = $where_b.$where_f.$where_d;
	$rsfdat = Array();
	$rtn = $mysql->select( "*" , "ReserveShopFilled" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$rsfdat[ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] = $data;
	}
	
	
	$rgfdat = Array();
	
	if ( Count( $add_gid ) > 0 )
	{	$where_g = "girl_id in (".implode( "," , $add_gid ).")";
		$where = $where_g.$where_f.$where_d;
		$rtn = $mysql->select( "*" , "ReserveGirlFilled" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$rgfdat[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ][ $data[ 'sche_time' ] ] = $data;
		}
	}
	
}


$webData->addGirlListSimple( $open_gid_list );


# cast詳細データ取得
$webData->getGirlDataList();

$webData->getShopOriginalSelect();



##########
# デザインメイン部分作成


$cmptd = $pdhtml[ $htmlFreePageCode ];

$main_area_part = "";

if ( Count( $open_gid_list ) > 0 )
{	$onegirl_repeats = "";
	
	foreach ( $open_gid_list as $oneid )
	{	if ( isset( $webData->girl_data[ $oneid ] ) )
		{	$onedat = $webData->girl_data[ $oneid ];
			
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
					$sche_time_ed = $tmp_sc[ 'ed_h' ].":".Str_pad( $tmp_sc[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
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
				$sche_detail_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 4 ] );
				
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
			
		}
	}
	
	$repl_bfr = Array
	(	"1" => "%%%--onegirl_repeats--%%%"
	,	"2" => "%%%--input_cast_name--%%%"
	);
	$repl_aft = Array
	(	"1" => $onegirl_repeats		# "%%%--onegirl_repeats--%%%"
	,	"2" => $posted		# "%%%--input_cast_name--%%%"
	);
	$main_area_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 2 ] );
	
} else
{	
	$main_area_part = $cmptd[ 1 ];
	
}

// ------------------------------------------------

$mainpart_repl_bfr = Array
(	"1" => "%%%--main_area_part--%%%"
,	"2" => "%%%--input_cast_name--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	"1" => $main_area_part		# "%%%--main_area_part--%%%"
,	"2" => $posted		# "%%%--input_cast_name--%%%"
);


######################################### 
#include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
include( "/drd/_temp/1/__templete_main.php" );
?>