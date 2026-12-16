<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 


$this_week = $webData->getScheDateArray();

# 出勤データ用
$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

$webData->getGirlDataList();
#$allstar = $webData->getAllGirlOrder();
$allstar = $webData->newface;

$webData->getScheGirlList();
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIcon" ) );

$webData->girlMovieLinkMake( $webData->girl_list );


$webData->getShopOriginalSelect();

# 新人並び替え
$nf_order = Array();
$clm = "gs_order";
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1";
$ext = " ORDER BY gsno_id DESC LIMIT 1";
$rtn = $mysql->select( $clm , "GirlShowNewfaceOrder" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$nf_order = explode( "," , $data[ 'gs_order' ] );
}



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

# グループ店舗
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


##########
# デザインメイン部分作成

$cmptd = $pdhtml[ $htmlFreePageCode ];

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );


$all_girl_data_part = "";
#foreach ( $allstar as $oneid )
$newstar = Array();
foreach ( $webData->newface as $oneid )
{	if ( !in_array( $oneid , $nf_order ) )
	{	$newstar[] = $oneid;
	}
}
foreach ( $nf_order as $oneid )
{	$newstar[] = $oneid;
}

foreach ( $newstar as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] )  &&  in_array( $oneid , $webData->newface ) )
	{	
		$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		}
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		$other_shop_id = "";
		$nextsche_code = "2";
		$girldat_today_sche_code = "3";
		$girldat_today_sche_value = "";
		if ( in_array( $oneid , $webData->sche_on ) )
		{	$scdate = "本日出勤&nbsp;";
			$nextsche_code = "1";
			
			$tt = $webData->schedule[ $oneid ];
			$sctime = "";
			if ( $tt[ 'st_h' ] == "77" )
			{	$sctime .= "日の出";
			} else
			{	$sctime .= Str_pad( $tt[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "～";
			if ( $tt[ 'ed_h' ] == "88" )
			{	$sctime .= "LAST&nbsp;";
			} else if ( $tt[ 'ed_h' ] == "0" )
			{	$sctime .= "24:".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $tt[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			
			if ( isset( $tt[ 'other_shop' ] )  &&  $tt[ 'other_shop' ] != ""  &&  (isset( $group_shop_list[ $tt[ 'other_shop' ] ] ) || isset( $shop_ns[ $tt[ 'other_shop' ] ] )) )
			{	$other_shop_id = $tt[ 'other_shop' ];
				$girldat_today_sche_code = "2";
				if ( isset( $cmptd[ 8 ] ) )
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
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
					
				}
			} else
			{	$girldat_today_sche_code = "1";
				if ( isset( $cmptd[ 7 ] ) )
				{	
					$temp_repl_bfr = Array
					(	"0" => "%%%--today_sche_time--%%%"
					,	"1" => "%%%--girldat_prof_url--%%%"
					);
					$temp_repl_aft = Array
					(	"0" => $sctime		# "%%%--today_sche_time--%%%"
					,	"1" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
					);
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
					
				}
				
				
			}
			
		} else
		{	
			if ( isset( $gbdat[ 'next_sche' ] ) )
			{	$scdate = "次回 ".Str_Replace( "-" , "月" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."日&nbsp;";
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
				} else if ( $tt[ 2 ] == "0" )
				{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
				}
				
				if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] ) || isset( $shop_ns[ $tt[ 4 ] ] )) )
				{	$other_shop_id = $tt[ 4 ];
				}
				
			} else
			{	$scdate = "";
				$sctime = "要電話確認";
			}
			
			if ( isset( $cmptd[ 9 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
				
			}
			
		}
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 6 ] ) )
		{	$temp_repl_bfr = Array
			(	"0" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
			,	"1" => "%%%--other_shop_name--%%%" #, "該当店舗名"
			,	"2" => "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
			,	"6" => "%%%--other_shop_short_name--%%%"
			,	"7" => "%%%--other_shop_very_short--%%%"
			,	"8" => "%%%--tag_start_a_sche--%%%"
			,	"9" => "%%%--tag_end_a--%%%"
			);
			if ( isset( $group_shop_list[ $other_shop_id ] ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"2" => $other_shop_sche_url	# "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
				,	"6" => $group_shop_list[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $group_shop_list[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
				,	"9" => "</a>"	# "%%%--tag_end_a--%%%"
				);
			} else
			{	
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"1" => $shop_ns[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"2" => ""	# "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
				,	"6" => $shop_ns[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $shop_ns[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
				,	"9" => ""	# "%%%--tag_end_a--%%%"
				);
			}
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 6 ] );
		}
		
		
		$girl_if_blog_exists = "";
		if ( $gbdat[ 'blog_link' ] == "1" )
		{	
			$girl_if_blog_exists = $cmptd[ 4 ];
		}
		
		$if_movie_link_icon = "";
		if ( isset( $cmptd[ 10 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_link' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
			
		}
		
		$update_icon = "";
		if ( $cmptd[ 11 ] )
		{	if ( in_array( $oneid , $update_cast ) )
			{	$update_icon = $cmptd[ 11 ];
			}
		}
		
		if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
		{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			
		} else
		{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
		}
		
		# 性病検査日
		$if_hygiene_date = "";
		if ( isset( $cmptd[ 12 ] )  &&  Trim( $cmptd[ 12 ] ) != "" )
		{	if ( $gbdat[ 'hygiene_date' ] != "" )
			{	$chkday = (int)Str_Replace( "-" , "" , $gbdat[ 'hygiene_date' ] );
				
				if ( $chkday >= $day30bfr )
				{	
					$repl_bfr_ary = Array
					(	"1" => "%%%--hygiene_date--%%%"
					);
					$repl_aft_ary = Array
					(	"1" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'hygiene_date' ] , 5 , 5 ) )		# "%%%--hygiene_date--%%%"
					);
					$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 12 ] );
				}
				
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
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 1 ] , $oneid );
			
		} else
		{	$girl_part_temp1 = $cmptd[ 1 ];
		}
		### 一括置換データ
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
		,	"10" => "%%%--girldat_next_sche_code--%%%"
		,	"11" => "%%%--girldat_next_sche_value--%%%"
		,	"12" => "%%%--girldat_catch_copy--%%%"
		,	"13" => "%%%--girldat_shop_comment--%%%"
		,	"14" => "%%%--girldat_girl_message--%%%"
		,	"15" => "%%%--girl_if_blog_exists--%%%"
		,	"18" => "%%%--if_other_shop_sche--%%%"
		,	"21" => "%%%--girldat_today_sche_code--%%%"
		,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"28" => "%%%--if_movie_link_icon--%%%"
		,	"31" => "%%%--girl_update_icon--%%%"
		,	"32" => "%%%--girldat_photo_s--%%%"
		,	"33" => "%%%--girldat_photo_f--%%%"
		,	"34" => "%%%--girldat_photo_1--%%%"
		,	"40" => "%%%--girldat_join_date--%%%"
		,	"41" => "%%%--girldat_next_sche_date--%%%"
		,	"42" => "%%%--girldat_next_sche_time--%%%"
		,	"47" => "%%%--if_hygiene_date--%%%"
		,	"51" => "%%%--girldat_mk_age--%%%"
		,	"52" => "%%%--girldat_ks_age--%%%"
		,	"53" => "%%%--girldat_mk_ks_age--%%%"
	#	,	"" => ""
		);
		$temp_repl_aft = Array
		(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
		,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "3" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date_full--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $nextsche_code		# "%%%--girldat_next_sche_code--%%%"
		,	"11" => "<span class=\"schedule_text_a\">".$scdate."</span>"."<span class=\"schedule_text_b\">".$sctime."</span>"		# "%%%--girldat_next_sche_value--%%%"
		,	"12" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"13" => $gbdat[ 'comment' ]		# "%%%--girldat_shop_comment--%%%"
		,	"14" => $gbdat[ 'message' ]		# "%%%--girldat_girl_message--%%%"
		,	"15" => $girl_if_blog_exists		# "%%%--girl_if_blog_exists--%%%"
		,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"28" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
		,	"32" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
		,	"33" => $gbdat[ 'photo_f' ]		# "%%%--girldat_photo_f--%%%"
		,	"34" => $label_photo		# "%%%--girldat_photo_1--%%%"
		,	"40" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) )		# "%%%--girldat_join_date--%%%"
		,	"41" => $scdate		# "%%%--girldat_next_sche_date--%%%"
		,	"42" => $sctime		# "%%%--girldat_next_sche_time--%%%"
		,	"47" => $if_hygiene_date
		,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
		,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
		,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
		);
		
		#$ContentsMainPart .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		$girl_part_temp1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_part_temp1 );
		
		
		# girl_if_newface
		if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface ) )
		{	$girl_if_newface = Str_Replace
				(	Array( "%%%--girldat_join_date_short--%%%" )
				,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
				,	$cmptd[ 2 ]
				);
		} else
		{	$girl_if_newface = "";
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
				
				$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 3 ] );
				
				if ( $ic == $shop_data[ 'g_type_cnt' ] )
				{		break 1;
				}
			}
		}
		/*
		foreach ( $gbdat[ 'icon' ] as $oneiid )
		{	$girl_type_icon_list .= Trim( Str_Replace
				(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
				,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
				,	$cmptd[ 3 ]
				)
			);
		}
		*/
		
		# girl_discount_text
		$girl_discount_text = "";
		if ( isset( $cmptd[ 5 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 5 ] );
			}
		}
		
		
		### 条件別/動的テンプレートの置換
		$dtemp_repl_bfr = Array
		(	 "0" => "%%%--girl_if_newface--%%%"
		,	 "1" => "%%%--girl_type_icon_list--%%%"
		,	 "2" => "%%%--girl_discount_text--%%%"
		);
		$dtemp_repl_aft = Array
		(	 "0" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
		,	 "1" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	 "2" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		);
		
		$all_girl_data_part .= Str_Replace( $dtemp_repl_bfr , $dtemp_repl_aft , $girl_part_temp1 );
		
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--all_girl_data_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $all_girl_data_part
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>