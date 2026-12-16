<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

$cmptd = $pdhtml[ $htmlFreePageCode ];

# ランキングデータ
$webData->getFreeRankingAll( "list_only" );
if ( isset( $_REQUEST[ 'ranking' ] )  &&  isset( $webData->free_rank[ $_REQUEST[ 'ranking' ] ] ) )
{	$use_rank = $_REQUEST[ 'ranking' ];
} else if ( isset( $commonShowRanking )  &&  isset( $webData->free_rank[ $commonShowRanking ] ) )
{	$use_rank = $commonShowRanking;
} else
{	foreach ( $webData->free_rank as $k => $v )
	{	$use_rank = $k;
			break 1;
	}
}

$add_girls = Array();
if ( isset( $use_rank ) )
{	$onedat = $webData->free_rank[ $use_rank ];
	for ( $i = 1;  $i <= 5;  $i++ )
	{	if ( (int)$onedat[ 'ranking_'.$i ] > 0  &&  !in_array( $onedat[ 'ranking_'.$i ] , $add_girls ) )
		{	$add_girls[] = $onedat[ 'ranking_'.$i ];
		}
	}
}

if ( Count( $add_girls ) > 0 )
{	$webData->addGirlListSimple( $add_girls );
}

# cast詳細データ取得
$webData->getGirlDataList();

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();

# 出勤
$webData->getScheGirlList();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] , "list_only" );

# 次回出勤
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto","TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIcon" ) );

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


$ranking_select_option = "";
foreach ( $webData->free_rank as $on => $onedat )
{	if ( $on == 1 )
	{	$onedat[ 'ranking_name' ] = "本指名ランキング★";
	} else
	{	
		if ( !isset( $use_rank )  ||  $use_rank == ""  ||  !isset( $webData->free_rank[ $use_rank ] ) )
		{	$use_rank = $on;
		}
		
		$if_ranking_selected = "";
		if ( $on == $use_rank )
		{	$if_ranking_selected = " selected";
		}
		
		$temp_repl_bfr = Array
		(	"0" => "%%%--ranking_option_name--%%%"
		,	"1" => "%%%--ranking_option_value--%%%"
		,	"2" => "%%%--if_ranking_selected--%%%"
		#,	"" => ""
		);
		$temp_repl_aft = Array
		(	"0" => $onedat[ 'ranking_name' ]		# "%%%--ranking_option_name--%%%"
		,	"1" => $on		# "%%%--ranking_option_value--%%%"
		,	"2" => $if_ranking_selected		# "%%%--if_ranking_selected--%%%"
		);
		
		$ranking_select_option .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );;
		
	}
}


$ranking_girl_repeats = "";
if ( isset( $use_rank ) )
{	
	$k = 0;
	$onedat = $webData->free_rank[ $use_rank ];
	for ( $i = 1;  $i <= 5;  $i++ )
	{	if ( (int)$onedat[ 'ranking_'.$i ] > 0  &&  isset( $webData->girl_data[ $onedat[ 'ranking_'.$i ] ] )  &&  $webData->girl_data[ $onedat[ 'ranking_'.$i ] ][ 'photo_key' ] != "" )
		{	$gbdat = $webData->girl_data[ $onedat[ 'ranking_'.$i ] ];
			$oneid = $onedat[ 'ranking_'.$i ];
			$k++;
			
			if ( !isset( $gbdat[ 'icon' ] ) )
			{	$gbdat[ 'icon' ] = Array();
			}
			
			# girl_type_icon_list
			$girl_type_icon_list = "";
			$ic = 0;
			#foreach ( $webData->icon_name as $oneic => $iname )
			#{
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
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
					
					if ( $ic == $shop_data[ 'g_type_cnt' ] )
					{		break 1;
					}
				}
			}
			
			$nextsche_code = "2";
			if ( in_array( $oneid , $webData->sche_on ) )
			{	$scdate = "本日出勤&nbsp;";
				$nextsche_code = "1";
			} else if ( isset( $gbdat[ 'next_sche' ] ) )
			{	$scdate = "";
				$scdate = "<small>".Str_Replace( "-" , "/" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."出勤&nbsp;";
				#$scdate = "次回 ".Str_Replace( "-" , "月" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."日&nbsp;";
			} else
			{	$scdate = "";
				#$sctime = "";
				$sctime = "<small>出勤予定:要電話確認</small>";
				#$sctime = "要電話確認";
			}
			
			$if_today_sche = "";
			if ( $scdate != "" )
			{	
				if ( in_array( $oneid , $webData->sche_on ) )
				{	
					$sctime = "";
					$scdat = $webData->schedule[ $oneid ];
					if ( $scdat[ 'st_h' ] == "77" )
					{	$sctime .= "日の出";
					} else
					{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
					$sctime .= "～";
					if ( $scdat[ 'ed_h' ] == "88" )
					{	$sctime .= "LAST&nbsp;";
					} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
					{	$sctime .= "23:59";
					} else if ( $scdat[ 'ed_h' ] == "0" )
					{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					} else
					{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
					
					
				} else
				{	
					$tt = $gbdat[ 'next_sche' ][ 1 ];
					$sctime = "";
					if ( $tt[ 0 ] == "77" )
					{	$sctime .= "日の出";
					} else
					{	$sctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
					}
					$sctime .= "～";
					if ( $tt[ 2 ] == "88" )
					{	$sctime .= "LAST&nbsp;";
					} else if ( $tt[ 2 ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
					{	$sctime .= "23:59";
					} else if ( $tt[ 2 ] == "0" )
					{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
					} else
					{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
					}
				}
				
				#$sctime = $tt[ 0 ].":".$tt[ 1 ]."～".$tt[ 2 ].":".$tt[ 3 ];
				
			}
			$if_today_sche = Str_Replace( "%%%--girldat_next_sche_value--%%%", $scdate.$sctime , $cmptd[ 3 ] );
			
			$if_no_smoking_icon = "";
			if ( $gbdat[ 'smoking' ] == 2  &&  isset( $cmptd[ 4 ] ) )
			{	$if_no_smoking_icon = $cmptd[ 4 ];
			}
			
			$if_no_tatoo_icon = "";
			if ( $gbdat[ 'tatoo' ] == 2  &&  isset( $cmptd[ 5 ] ) )
			{	$if_no_tatoo_icon = $cmptd[ 5 ];
			}
			
			
			$if_photo_blog_icon = "";
			if ( $gbdat[ 'blog_link' ] == 1  &&  isset( $cmptd[ 6 ] ) )
			{	$if_photo_blog_icon = $cmptd[ 6 ];
			}
			
			$if_movie_link_icon = "";
			if ( $gbdat[ 'movie_open' ] == 1  &&  isset( $cmptd[ 7 ] ) )
			{	$if_movie_link_icon = $cmptd[ 7 ];
			}
			
			$girl_if_newface = "";
			if ( isset( $cmptd[ 9 ] ) )
			{	if ( in_array( $oneid , $webData->newface ) )
				{	$girl_if_newface = Str_Replace
						(	Array( "%%%--girldat_join_date_short--%%%" )
						,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
						,	$cmptd[ 9 ]
						);
				}
			}
			
			$update_icon = "";
			if ( isset( $cmptd[ 10 ] ) )
			{	if ( in_array( $oneid , $update_cast ) )
				{	$update_icon = $cmptd[ 10 ];
				}
			}
			
			$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_prof_url--%%%"
			,	 "1" => "%%%--girldat_photo_l--%%%"
			,	 "2" => "%%%--girldat_name--%%%"
			,	 "3" => "%%%--girldat_join_date_full--%%%"
			,	 "4" => "%%%--girldat_age--%%%"
			,	 "5" => "%%%--girldat_size_tall--%%%"
			,	 "6" => "%%%--girldat_size_bust--%%%"
			,	 "7" => "%%%--girldat_size_cup--%%%"
			,	 "8" => "%%%--girldat_size_waist--%%%"
			,	 "9" => "%%%--girldat_size_hip--%%%"
			,	"10" => "%%%--girldat_catch_copy--%%%"
			,	"11" => "%%%--ranking_number--%%%"
			,	"12" => "%%%--girl_type_icon_list--%%%"
			,	"13" => "%%%--if_today_sche--%%%"
			,	"14" => "%%%--if_no_smoking_icon--%%%"
			,	"15" => "%%%--if_no_tatoo_icon--%%%"
			,	"16" => "%%%--if_photo_blog_icon--%%%"
			,	"17" => "%%%--if_movie_link_icon--%%%"
			,	"31" => "%%%--girl_update_icon--%%%"
			,	"41" => "%%%--girl_if_newface--%%%"
	#		,	"" => ""
			);
			$temp_repl_aft = Array
			(	 "0" => $dual_domain_dir."/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
			,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			,	 "3" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date_full--%%%"
			,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
			,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
			,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
			,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
			,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
			,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
			,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
			,	"11" => $k		# "%%%--ranking_number--%%%"
			,	"12" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
			,	"13" => $if_today_sche		# "%%%--if_today_sche--%%%"
			,	"14" => $if_no_smoking_icon		# "%%%--if_no_smoking_icon--%%%"
			,	"15" => $if_no_tatoo_icon		# "%%%--if_no_tatoo_icon--%%%"
			,	"16" => $if_photo_blog_icon		# "%%%--if_photo_blog_icon--%%%"
			,	"17" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
			,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
			,	"41" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
			);
			
			#$ranking_girl_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
			$girl_part_temp1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			}
			$ranking_girl_repeats .= $girl_part_temp1;
		}
	}
}

if ( isset( $use_rank ) )
{	$use_rank_name = $webData->free_rank[ $use_rank ][ 'ranking_name' ];
} else
{	$use_rank_name = "";
}

$mainpart_repl_bfr = Array
(	 "0" => "%%%--ranking_select_option--%%%"
,	 "1" => "%%%--ranking_girl_repeats--%%%"
,	 "2" => "%%%--show_ranking_name--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $ranking_select_option
,	 "1" => $ranking_girl_repeats		# "%%%--ranking_girl_repeats--%%%"
,	 "2" => $use_rank_name	# "%%%--show_ranking_name--%%%"
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_3' ]."/sp/_dtf/templete.php" );
?>