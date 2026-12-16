<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

# ランキングデータ
$webData->getFreeRankingAll();

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();

# 出勤
$webData->getScheGirlList();


# cast詳細データ取得
$webData->getGirlDataList();

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto","TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

$webData->getShopOriginalSelect();

# トピックスデータ
$webData->getShortTopics( "day" , 7 , Array(2,5,7) );
$update_cast = Array();
foreach ( $webData->topics_data as $onedat )
{	if ( isset( $onedat[ 'girl_id' ] )  &&  $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
	{	if ( !in_array( $onedat[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $onedat[ 'girl_id' ];
		}
	}
}


$order_simple = Array();
$order_loop = Array();
foreach ( $webData->free_rank as $onedat )
{	if ( $onedat[ 'order_number' ] != 1 )
	{	if ( !isset( $st_on ) )
		{	$st_on = $onedat[ 'order_number' ];
		} else
		{	$order_loop[ $buf_on ][ 'next' ] = $onedat[ 'order_number' ];
			$order_loop[ $onedat[ 'order_number' ] ][ 'prev' ] = $buf_on;
		}
		$order_simple[] = $onedat[ 'order_number' ];
		$buf_on = $onedat[ 'order_number' ];
	}
}
$order_loop[ $buf_on ][ 'next' ] = $st_on;
$order_loop[ $st_on ][ 'prev' ] = $buf_on;


$cmptd = $pdhtml[ $htmlFreePageCode ];


$ranking_list_repeats = "";
$ranking_repeats_part = "";
foreach ( $webData->free_rank as $onedat )
{	if ( $onedat[ 'order_number' ] == 1 )
	{	$onedat[ 'ranking_name' ] = "";
		
	} else
	{	
		$girl_repeats_part = "";
		$j = 0;
		for ( $i = 1;  $i <= 10;  $i++ )
		{	if ( (int)$onedat[ 'ranking_'.$i ] > 0  &&  isset( $webData->girl_data[ $onedat[ 'ranking_'.$i ] ] ) )
			{	$gbdat = $webData->girl_data[ $onedat[ 'ranking_'.$i ] ];
				$j++;
				$oneid = $gbdat[ 'girl_id' ];
				if ( isset( $webData->girl_full[ $onedat[ 'ranking_'.$i ] ] ) )
				{	$gcdat = $webData->girl_full[ $onedat[ 'ranking_'.$i ] ];
				}
				
				# girl_type_icon_list
				$girl_type_icon_list = "";
				if ( isset( $cmptd[ 3 ] ) )
				{	# girl_type_icon_list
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
							
							$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 3 ] );
							
							if ( $ic == $shop_data[ 'g_type_cnt' ] )
							{		break 1;
							}
						}
					}
				}
				
				$update_icon = "";
				if ( $cmptd[ 4 ] )
				{	if ( in_array( $oneid , $update_cast ) )
					{	$update_icon = $cmptd[ 4 ];
					}
				}
				
				if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
				{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
					
				} else
				{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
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
				{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 2 ] , $oneid );
				} else
				{	$girl_part_temp1 = $cmptd[ 2 ];
				}
				
				$onegirl_repl_bfr = Array
				(	 "0" => "%%%--girldat_prof_url--%%%"
				,	 "1" => "%%%--girldat_photo_l--%%%"
				,	 "2" => "%%%--girldat_name--%%%"
				,	 "3" => "%%%--ranking_number--%%%"
				,	 "4" => "%%%--girldat_age--%%%"
				,	 "5" => "%%%--girldat_size_tall--%%%"
				,	 "6" => "%%%--girldat_size_bust--%%%"
				,	 "7" => "%%%--girldat_size_cup--%%%"
				,	 "8" => "%%%--girldat_size_waist--%%%"
				,	 "9" => "%%%--girldat_size_hip--%%%"
				,	"20" => "%%%--girldat_catch_copy--%%%"
				,	"21" => "%%%--girl_type_icon_list--%%%"
				,	"31" => "%%%--girl_update_icon--%%%"
				,	"32" => "%%%--girldat_photo_s--%%%"
				,	"33" => "%%%--girldat_photo_f--%%%"
				,	"34" => "%%%--girldat_photo_1--%%%"
				,	"51" => "%%%--girldat_mk_age--%%%"
				,	"52" => "%%%--girldat_ks_age--%%%"
				,	"53" => "%%%--girldat_mk_ks_age--%%%"
				#,	"10" => ""
				);
				$onegirl_repl_aft = Array
				(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
				,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	 "3" => $j		# "%%%--ranking_number--%%%"
				,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
				,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
				,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
				,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
				,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
				,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
				,	"20" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
				,	"21" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
				,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
				,	"32" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
				,	"33" => $gbdat[ 'photo_f' ]		# "%%%--girldat_photo_f--%%%"
				,	"34" => $label_photo		# "%%%--girldat_photo_1--%%%"
				,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
				,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
				,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
				);
				
				#$girl_repeats_part .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 2 ] );
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $girl_part_temp1 );
				
				$girl_repeats_part .= $girl_part_temp1;
			}
		}
		
		
		$ranking_repl_bfr = Array
		(	 "0" => "%%%--girl_repeats_part--%%%"
		,	 "1" => "%%%--ranking_name--%%%"
		,	"11" => "%%%--ranking_prev_on--%%%"
		,	"12" => "%%%--ranking_current--%%%"
		,	"13" => "%%%--ranking_next_on--%%%"
		#,	 "2" => ""
		);
		$ranking_repl_aft = Array
		(	 "0" => $girl_repeats_part		# "%%%--girl_repeats_part--%%%"
		,	 "1" => $onedat[ 'ranking_name' ]		# "%%%--ranking_name--%%%"
		,	"11" => $order_loop[ $onedat[ 'order_number' ] ][ 'prev' ]		# "%%%--ranking_prev_on--%%%"
		,	"12" => $onedat[ 'order_number' ]		# "%%%--ranking_current--%%%"
		,	"13" => $order_loop[ $onedat[ 'order_number' ] ][ 'next' ]		# "%%%--ranking_next_on--%%%"
		);
		
		$ranking_repeats_part .= Str_Replace( $ranking_repl_bfr , $ranking_repl_aft , $cmptd[ 1 ] );
		
		
		$ranking_repl_bfr = Array
		(	 "0" => "%%%--ranking_name--%%%"
		,	 "1" => "%%%--ranking_name_short--%%%"
		,	 "2" => "%%%--ranking_on--%%%"
		#,	 "2" => ""
		);
		$ranking_repl_aft = Array
		(	 "0" => $onedat[ 'ranking_name' ]		# "%%%--ranking_name--%%%"
		,	 "1" => Str_Replace( "ランキング" , "" , $onedat[ 'ranking_name' ] )		# "%%%--ranking_name_short--%%%"
		,	 "2" => $onedat[ 'order_number' ]		# "%%%--ranking_current--%%%"
		);
		if ( isset( $cmptd[ 5 ] ) )
		{	$ranking_list_repeats .= Str_Replace( $ranking_repl_bfr , $ranking_repl_aft , $cmptd[ 5 ] );
		}
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--ranking_repeats_part--%%%"
,	 "1" => "%%%--ranking_list_repeats--%%%"
,	 "3" => "%%%--minimum_onid--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $ranking_repeats_part
,	 "1" => $ranking_list_repeats
,	 "3" => $st_on		# "%%%--minimum_onid--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>