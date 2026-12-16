<?php
$cmptd = $pdhtml[ $htmlFreePageCode ];
$ContentsMainPart = $pdhtml[ $htmlFreePageCode ][ 0 ];

if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}


$shift_ct = 17;
if ( isset( $shop_data[ 'time_d' ] )  &&  is_numeric( $shop_data[ 'time_d' ] )  &&  $shop_data[ 'time_d' ] != 0 )
{	$shift_ct = $shop_data[ 'time_d' ];
} else if ( isset( $shift_change_time )  &&  is_numeric( $shift_change_time )  &&  $shift_change_time != 0 )
{	$shift_ct = $shift_change_time;
}

# –{“ú”»’è`‚PTŠÔ•ª‚Ì“ú•tget
$this_week = $webData->getScheDateArray();
if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
{	
#	var_dump( $this_week );
}

# o‹Îƒf[ƒ^—p
$webData->getGirlBasicOrder();

## o‹Î
#$webData->getScheGirlList();
if ( isset( $_REQUEST[ 'w' ] )  &&  in_array( $_REQUEST[ 'w' ] , Array( "1" , "2" ) ) )
{	$wd = $_REQUEST[ 'w' ];
} else
{	$wd = "0";
}
$webData->getScheGirlList( SubStr( $this_week[ $wd ][ 0 ] , 0 , 10 ) );

# castÚ×ƒf[ƒ^Žæ“¾
$webData->getGirlDataList();


$webData->addFullFromIdLi( $webData->sche_on );
$webData->girlFullDataConvert();
$webData->getGirlPlayInfo( $webData->sche_on );

$webData->getShopOriginalSelect();

$gphoto = Array();
$fr = "/drd/".$shop_data[ 'doc_root' ]."/www";

if ( Count( $webData->sche_on ) > 0 )
{	$nowdate = Date( "Ymd" );
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id in (".implode( "," , $webData->sche_on ).")";
	$where .= "  AND  limit_date_st <= ".$nowdate;
	$where .= "  AND  limit_date_ed >= ".$nowdate;
	
	$limit_girl = Array();
	$rtn = $mysql->select( "*" , "PanelPhotoLimited" , $where , " ORDER BY priority DESC" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$limit_girl[] = $data[ 'girl_id' ];
		
		$tmp_photo = Array();
		$tmp_def = "";
		for ( $i = 1;  $i <= 9;  $i++ )
		{	if ( $data[ 'photo'.$i ] != "" )
			{	$fd = "/photo/".$webData->girl_data[ $data[ 'girl_id' ] ][ 'photo_key' ]."/";
				$fn = "p".$data[ 'priority' ]."_".$data[ 'photo'.$i ].".jpg";
				if ( file_exists( $fr.$fd.$fn ) )
				{	$tmp_photo[] = $dual_domain_dir.$fd.$fn;
				}
			}
		}
		$gphoto[ $data[ 'girl_id' ] ] = $tmp_photo;
	}
	
	$basic_girl = Array();
	foreach ( $webData->sche_on as $onegid )
	{	if ( !in_array( $onegid , $limit_girl ) )
		{	$basic_girl[] = $onegid;
		}
	}
	
	if ( Count( $basic_girl ) > 0 )
	{
		
		
		$where = "EFFECTIVE_FLAG = 1";
		$where .= "  AND  girl_id in (".implode( "," , $basic_girl ).")";
		#$where .= "  AND  girl_id in (".implode( "," , $webData->sche_on ).")";
		
		$rtn = $mysql->select( "*" , "PanelGirlPhoto" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$tmp_photo = Array();
			$tmp_def = "";
			for ( $i = 1;  $i <= 9;  $i++ )
			{	if ( $data[ 'photo'.$i ] != "" )
				{	$fd = "/photo/".$webData->girl_data[ $data[ 'girl_id' ] ][ 'photo_key' ]."/";
					$fn = "p_".$data[ 'photo'.$i ].".jpg";
					if ( file_exists( $fr.$fd.$fn ) )
					{	$tmp_photo[] = $dual_domain_dir.$fd.$fn;
					}
				}
			}
			$gphoto[ $data[ 'girl_id' ] ] = $tmp_photo;
		}
	}
}

# Vl
$webData->getNewfaceList( $shop_data[ 'newface' ] );

# ƒ‰ƒ“ƒLƒ“ƒOƒf[ƒ^
$webData->getFreeRankingTop();
foreach ( $webData->free_rank as $oneranking )
{	$j = 1;
	for ( $i = 1;  $i <= 5;  $i++ )
	{	if ( (int)$oneranking[ 'ranking_'.$i ] > 0 )
		{	$ranking_girl[ $oneranking[ 'ranking_'.$i ] ] = $j;
			$j++;
		}
	}
}

$shopPlayInfo = $webData->shopPlayInfoGet();

$timenum = Array( "early_shift" => "3" , "late_shift" => "5" );

if ( $wd != "0"  ||  (int)Date( "His" ) < 163000 )
{	$timelist = Array( "3" , "5" );
} else
{	$timelist = Array( "5" , "3" );
}
#echo "<!-- \n";
#var_dump( $timelist );
#echo "\n -->\n";

# ƒOƒ‹[ƒv“X•Ü
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}



$where = "shop_id = ".$shop_id;
#$where .= "  AND  shift = ".$timenum[ $_REQUEST[ 't' ] ];
#$where .= "  AND  setting_date = '".Date( "Y-m-d" )."'";
$where .= "  AND  setting_date = '".$this_week[ $wd ][ 0 ]."'";

$rtn = $mysql->select( "*" , "PanelGirlOrderSet" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$nowShowSet[ $data[ 'shift' ] ] = $data;
#	echo "<!-- ".$data[ 'show_order' ]." -->\n";
}

$allid[ 'e' ] = Array();
$allid[ 'l' ] = Array();
$idli[ 'e' ] = Array();
$idli[ 'l' ] = Array();
foreach ( $webData->sche_on as $oneid )
{	
	$scdat = $webData->schedule[ $oneid ];
	
	#if ( (int)$scdat[ 'st_h' ] == 77  ||  (int)$scdat[ 'st_h' ] < 16  ||  ((int)$scdat[ 'st_h' ] == 16  &&  (int)$scdat[ 'st_m' ] == 0) )
	if ( (int)$scdat[ 'st_h' ] == 77  ||  (int)$scdat[ 'st_h' ] < $shift_ct )
	{	if ( !isset( $nowShowSet[ 3 ][ 'show_order' ] ) )
		{	$idli[ 'e' ][] = $oneid;
		}
		$allid[ 'e' ][] = $oneid;
	}
	
	#if ( $scdat[ 'ed_h' ] >= 17  ||  $scdat[ 'ed_h' ] == 88  ||  $scdat[ 'ed_h' ] == 0 )
	if ( $scdat[ 'ed_h' ] > $shift_ct  ||  $scdat[ 'ed_h' ] == 88  ||  $scdat[ 'ed_h' ] == 0  ||  ( $shop_data[ 'time_c' ] <= $shop_data[ 'time_o' ]  &&  $scdat[ 'ed_h' ] < $shop_data[ 'time_o' ] ) )
	{	if ( !isset( $nowShowSet[ 5 ][ 'show_order' ] ) )
		{	$idli[ 'l' ][] = $oneid;
		}
		$allid[ 'l' ][] = $oneid;
	}
	
}

if ( !isset( $nowShowSet[ 3 ][ 'show_order' ] ) )
{	$nowShowSet[ 3 ][ 'show_order' ] = implode( ',' , $idli[ 'e' ] );
}
if ( !isset( $nowShowSet[ 5 ][ 'show_order' ] ) )
{	$nowShowSet[ 5 ][ 'show_order' ] = implode( ',' , $idli[ 'l' ] );
}


if ( isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "early_shift" )
{	$tmpShowSet = explode( "," , $nowShowSet[ 3 ][ 'show_order' ] );
	$time_code = "3";
	$pt = "e";
} else if ( isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "late_shift" )
{	$tmpShowSet = explode( "," , $nowShowSet[ 5 ][ 'show_order' ] );
	$time_code = "5";
	$pt = "l";
} else
{	
	$time_code = "4";
	$pt = "";
	
	if ( isset( $nowShowSet[ 4 ] ) )
	{	$tmpShowSet = explode( "," , $nowShowSet[ 4 ][ 'show_order' ] );
		
	} else
	{	$tmpShowSet = Array();
		foreach ( $timelist as $onekey )
		{	
			#echo "<!-- ".$onekey." -->\n";
			if ( isset( $nowShowSet[ $onekey ][ 'show_order' ] ) )
			{	foreach ( explode( "," , $nowShowSet[ $onekey ][ 'show_order' ] ) as $oneid )
				{	if ( $oneid != ""  &&  !in_array( $oneid , $tmpShowSet ) )
					{	$tmpShowSet[] = $oneid;
					}
				}
			}
			
		}
		
		foreach ( $allid as $tc => $tl )
		{	foreach ( $tl as $oneid )
			{	if ( !in_array( $oneid , $tmpShowSet ) )
				{	$tmpShowSet[] = $oneid;
				}
			}
		}
		
		
	}
}
#echo "<!-- \n";
#var_dump( $tmpShowSet );
#echo "\n -->\n";


/*
foreach ( $webData->sche_on as $oneid )
{	if ( $oneid != ""  &&  !in_array( $oneid , $tmpShowSet ) )
	{	$tmpShowSet[] = $oneid;
	}
}
*/


#if ( isset( $nowShowSet ) )
if ( Count( $tmpShowSet ) > 0 )
{	#$show_girl_order = explode( "," , $nowShowSet[ 'show_order' ] );
	$show_girl_order = $tmpShowSet;
} else
{	#$show_girl_order = $scheListList[ $_REQUEST[ 't' ] ];
	$show_girl_order = $webData->sche_on;
}


$gmov = Array();
if ( Count( $webData->sche_on ) > 0 )
{
	$where = "oflg = 1";
		$where .= "  AND  mmode = 1";
		$where .= "  AND  shop_id = ".$shop_id;
		$where .= "  AND  girl_id in (".implode( "," , $webData->sche_on ).")";
	$rtn = $mysql->select( "*" , "GirlDataMovie" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$gmov[ $data[ 'girl_id' ] ][ $data[ 'mnum' ] ] = $data;
	}
}


$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  shop_id = ".$shop_id;
#$where .= "  AND  girl_id in (".implode( "," , $show_girl_order ).")";
$where .= "  AND  instantly_flag = 1";
$where .= "  AND  setting_date = '".Date( 'Y-m-d' )."'";
$instantly_on = Array();
$rtn = $mysql->select( "*" , "GirlInstantlyFlag" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$instantly_on[ $data[ 'girl_id' ] ] = $data[ 'setting_time' ];
}


######################################### 
# ®Œ`

$gc = 0;
$girl_box_repeats = "";
$dupl_check = Array();
#foreach ( $webData->sche_on as $oneid )
foreach ( $show_girl_order as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] )  &&  $webData->girl_data[ $oneid ][ 'name' ] != ''  &&  !in_array( $webData->girl_data[ $oneid ][ 'photo_key' ] , $dupl_check ) )
#{	if ( isset( $webData->girl_data[ $oneid ] )  &&  !in_array( $oneid , $dupl_check ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		$dupl_check[] = $webData->girl_data[ $oneid ][ 'photo_key' ];
#		$dupl_check[] = $oneid;
		$gc++;
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		}
		
		if ( (int)$gbdat[ 'age' ] > 17 )
		{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
			$girldat_ks_age = $gbdat[ 'age' ]."Î";
			$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."Î)";
		} else
		{	$girldat_mk_age = "";
			$girldat_ks_age = "";
			$girldat_mk_ks_age = "";
		}
		
		if ( mb_strlen( $gbdat[ 'comment' ] ) > 260 )
		{	$tmp_comment = mb_SubStr( $gbdat[ 'comment' ] , 0 , 260 )." c";
		} else
		{	$tmp_comment = $gbdat[ 'comment' ];
		}
		if ( mb_strlen( $gbdat[ 'message' ] ) > 260 )
		{	$tmp_message = mb_SubStr( $gbdat[ 'message' ] , 0 , 260 )." c";
		} else
		{	$tmp_message = $gbdat[ 'message' ];
		}
		
#	if ( isset( $gbdat[ 'comment_deco' ] )  &&  $gbdat[ 'comment_deco' ] != "" )
#	{	$tmp_comment = $gbdat[ 'comment_deco' ];
#	} else
#	{	$tmp_comment = $gbdat[ 'comment' ];
#	}
#	if ( isset( $gbdat[ 'message_deco' ] )  &&  $gbdat[ 'message_deco' ] != "" )
#	{	$tmp_message = $gbdat[ 'message_deco' ];
#	} else
#	{	$tmp_message = $gbdat[ 'message' ];
#	}
		
		$panel_copy_layer = "";
		$dual_copy_layer = "";
		$catch_copy_dual = "";
		if ( Trim( $gbdat[ 'panel_catch_copy' ] ) != "" )
		{	$catch_copy_dual = $gbdat[ 'panel_catch_copy' ];
			if ( isset( $cmptd[ 14 ] ) )
			{	$panel_copy_layer = Str_Replace( "%%%--layered_catch_copy--%%%" , $gbdat[ 'panel_catch_copy' ] , $cmptd[ 14 ] );
			}
		} else if ( Trim( $gbdat[ 'catch_copy' ] ) != "" )
		{	$catch_copy_dual = $gbdat[ 'catch_copy' ];
		}
		if ( isset( $cmptd[ 14 ] ) )
		{	$dual_copy_layer = Str_Replace( "%%%--layered_catch_copy--%%%" , $catch_copy_dual , $cmptd[ 14 ] );
		}
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		if ( isset( $gphoto[ $oneid ] )  &&  Count( $gphoto[ $oneid ] ) > 0  )
		{	$girldat_top_photo_path = $gphoto[ $oneid ][ 0 ];
		} else
		{	$girldat_top_photo_path = $dual_domain_dir."/com/temp".$shop_data[ 'temp_9' ]."/img/nophoto.jpg";
		}
		
		if ( $gbdat[ 'smoking' ] == "1" )
		{	$minus_tbc = "on";
		} else
		{	$minus_tbc = "off";
		}
		if ( $gbdat[ 'tatoo' ] == "1" )
		{	$minus_tto = "on";
		} else
		{	$minus_tto = "off";
		}
		
		$scdat = $webData->schedule[ $oneid ];
		$sctime = "";
		if ( $scdat[ 'st_h' ] == 77 )
		{	$sctime .= "“ú‚Ìo";
		} else
		{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		$sctime .= "`";
		if ( $scdat[ 'ed_h' ] == 88 )
		{	$sctime .= "LAST";
		} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
		{	$sctime .= "23:59";
		} else if ( $scdat[ 'ed_h' ] == "0" )
		{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		
		$other_shop_id = 0;
		if ( isset( $scdat[ 'other_shop' ] ) )
		{	$other_shop_id = $scdat[ 'other_shop' ];
		}
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  isset( $group_shop_list[ $other_shop_id ] )  &&  isset( $cmptd[ 22 ] ) )
		{	$temp_repl_bfr = Array
			(	"0" => "%%%--other_shop_id--%%%" #, "ŠY“–“X•ÜID"
			,	"1" => "%%%--other_shop_name--%%%" #, "ŠY“–“X•Ü–¼"
			#,	"2" => "%%%--other_shop_schedule--%%%" #, "ŠY“–“X•Üo‹Îƒy[ƒWURL"
			);
			$temp_repl_aft = Array
			(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "ŠY“–“X•ÜID"
			,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "ŠY“–“X•Ü–¼"
			#,	"2" => "http://".$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html"	# "%%%--other_shop_schedule--%%%" #, "ŠY“–“X•Üo‹Îƒy[ƒWURL"
			);
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 22 ] );
		}
		
		$photo_main_visual_repeats = "";
		$girl_photo_repeats = "";
		if ( isset( $gphoto[ $oneid ] )  &&  Count( $gphoto[ $oneid ] ) > 0 )
		{	$j = 0;
			foreach ( $gphoto[ $oneid ] as $key => $val )
			{	$j++;
				
				$temp_repl_bfr = Array
				(	 "0" => "%%%--target_photo_url--%%%"
				,	 "1" => "%%%--target_num--%%%"
				,	 "2" => "%%%--girldat_prof_key--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $val		# "%%%--target_photo_url--%%%"
				,	 "1" => $j		# "%%%--target_num--%%%"
				,	 "2" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
				);
				$girl_photo_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
				
				if ( isset( $cmptd[ 28 ] ) )
				{	
					$temp_repl_bfr = Array
					(	 "0" => "%%%--target_photo_url--%%%"
					,	 "1" => "%%%--target_num--%%%"
					,	 "2" => "%%%--girldat_prof_key--%%%"
					,	 "3" => "%%%--girldat_prof_url--%%%"
					,	 "4" => "%%%--girldat_name--%%%"
					);
					$temp_repl_aft = Array
					(	 "0" => $val		# "%%%--target_photo_url--%%%"
					,	 "1" => $j		# "%%%--target_num--%%%"
					,	 "2" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
					,	 "3" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
					,	 "4" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
					);
					$photo_main_visual_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 28 ] );
				}
				
				# ‹K’è–‡”“ž’B‚Åbreak
				if ( $j == $shop_data[ 'photo_cnt' ] )
				{		break 1;
				}
			}
		} else
		{	
				$temp_repl_bfr = Array
				(	 "0" => "%%%--target_photo_url--%%%"
				,	 "1" => "%%%--target_num--%%%"
				,	 "2" => "%%%--girldat_prof_key--%%%"
				,	 "3" => "%%%--girldat_prof_url--%%%"
				,	 "4" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg"		# "%%%--target_photo_url--%%%"
				,	 "1" => $j		# "%%%--target_num--%%%"
				,	 "2" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
				,	 "3" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				,	 "4" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				if ( isset( $cmptd[ 28 ] ) )
				{	$photo_main_visual_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 28 ] );
				}
				
			
		}
		
		
		$girl_enquete_list_part = "";
/*
		if ( isset( $panelListSurveyList ) )
		{	
			foreach ( $panelListSurveyList as $on => $surv_id )
			{	if ( isset( $gcdat[ 'survey_q' ][ $surv_id ] ) )
				{	
					if ( isset( $gcdat[ 'survey_i' ][ $surv_id ] ) )
					{	$ans = $gcdat[ 'survey_i' ][ $surv_id ];
					} else
					{	$ans = "";
					}
					$temp_repl_bfr = Array
					(	 "0" => "%%%--girldat_enquete_name--%%%"
					,	 "1" => "%%%--girldat_enquete_answer--%%%"
					);
					$temp_repl_aft = Array
					(	 "0" => $gcdat[ 'survey_q' ][ $surv_id ]		# "%%%--girl_enquete_question--%%%"
					,	 "1" => $ans		# "%%%--girl_enquete_answer--%%%"
					);
					$girl_enquete_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
					
					
				}
			}
		} else
		{	
*/
		$gelpcnt = 0;
		if ( isset( $gcdat[ 'survey_i' ] )  )
		{	foreach ( $gcdat[ 'survey_i' ] as $surv_id => $ans )
			{	$gelpcnt++;
				
				$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_enquete_name--%%%"
				,	 "1" => "%%%--girldat_enquete_answer--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gcdat[ 'survey_q' ][ $surv_id ]		# "%%%--girl_enquete_question--%%%"
				,	 "1" => $ans		# "%%%--girl_enquete_answer--%%%"
				);
				$girl_enquete_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
				
				if ( $gelpcnt == 4  &&  $shop_id == 20 )
				{		break 1;
				}
			}
		}
#		}
	
		# girl_type_icon_list
		$girl_type_icon_list = "";
		$icon_cnt = 0;
		if ( isset( $gbdat[ 'icon' ] ) )
		{	foreach ( $gbdat[ 'icon' ] as $oneiid )
			{	if ( !isset( $webData->icon_name[ $oneiid ] ) )
				{	$tmp_ic_name = "";
				} else
				{	$tmp_ic_name = $webData->icon_name[ $oneiid ];
				}
				
				$girl_type_icon_list .= Trim( Str_Replace
					(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
					#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
					,	Array( $oneiid , $tmp_ic_name )
					,	$cmptd[ 4 ]
					) );
				
				$icon_cnt++;
#				if ( $icon_cnt == 6 )
#				{	break 1;
#				}
			}
		}
		
		$girl_if_param_tatoo = "";
		if ( $gbdat[ 'tatoo' ] == "1" )
		{	$paramvalue = "on";
			$paramname = "ƒ^ƒgƒD[—L‚è";
		} else
		{	$paramvalue = "off";
			$paramname = "ƒ^ƒgƒD[–³‚µ";
		}
		$repl_bfr = Array
		(	"1" => "%%%--tatoo_param_value--%%%"
		,	"2" => "%%%--tatoo_param_name--%%%"
		);
		$repl_aft = Array
		(	"1" => $paramvalue		# "%%%--tatoo_param_value--%%%"
		,	"2" => $paramname		# "%%%--tatoo_param_name--%%%"
		);
		$girl_if_param_tatoo = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
		
		$girl_if_param_smoking = "";
		if ( $gbdat[ 'smoking' ] == "1" )
		{	$paramvalue = "on";
			$paramname = "‹i‰Œ‚·‚é";
			$p2021_v = "onb";
			$p2021_n = "‹i‰ŒiŽ†Šªj";
		} else if ( $gbdat[ 'smoking' ] == "3" )
		{	$paramvalue = "on";
			$paramname = "‹i‰Œ‚·‚é";
			$p2021_v = "onh";
			$p2021_n = "‹i‰Œi“dŽqj";
		} else
		{	$paramvalue = "off";
			$paramname = "”ñ‹i‰Œ";
			$p2021_v = "off";
			$p2021_n = "”ñ‹i‰Œ";
		}
		$repl_bfr = Array
		(	"1" => "%%%--smoking_param_value--%%%"
		,	"2" => "%%%--smoking_param_name--%%%"
		,	"3" => "%%%--smoking_p2021_value--%%%"
		,	"4" => "%%%--smoking_p2021_name--%%%"
		);
		$repl_aft = Array
		(	"1" => $paramvalue		# "%%%--smoking_param_value--%%%"
		,	"2" => $paramname		# "%%%--smoking_param_name--%%%"
		,	"3" => $p2021_v			# "%%%--smoking_p2021_value--%%%"
		,	"4" => $p2021_n			# "%%%--smoking_p2021_name--%%%"
		);
		$girl_if_param_smoking = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 6 ] );
		
		
		if ( !isset( $cmptd[ 7 ] ) )
		{	$cmptd[ 7 ] = "";
		}
		$girl_if_blog_link = "";
		if ( $gbdat[ 'blog_link' ] == "1" )
		{	#$girl_if_blog_link = Str_Replace( "%%%--girl_if_blog_link--%%%" , $girl_if_blog_link );
			$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_blog_pc--%%%"
			,	 "1" => "%%%--girldat_blog_mb--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
			,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
			);
			$girl_if_blog_link = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
			
		}
		
		# Šî–{ƒvƒŒƒC
		if ( !isset( $cmptd[ 8 ] ) )
		{	$cmptd[ 8 ] = "";
		}
		if ( !isset( $shopPlayInfo[ 0 ] ) )
		{	$shopPlayInfo[ 0 ] = Array();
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
			$play_icon_fn = "bp".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch;
			
			$tmp_icn_bfr = Array
			(	 "0" => "%%%--playinfo_images--%%%"
			,	 "1" => "%%%--playinfo_name--%%%"
			);
			$tmp_icn_aft = Array
			(	 "0" => $play_icon_fn		# "%%%--playinfo_images--%%%"
			,	 "1" => $onep[ 'play_name' ]		# "%%%--playinfo_name--%%%"
			);
			$girl_basic_play_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
			
		}
		
		# optionƒvƒŒƒC
		if ( !isset( $cmptd[ 9 ] ) )
		{	$cmptd[ 9 ] = "";
		}
		if ( !isset( $shopPlayInfo[ 1 ] ) )
		{	$shopPlayInfo[ 1 ] = Array();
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
			$play_icon_fn = "po".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch;
			
			$tmp_icn_bfr = Array
			(	 "0" => "%%%--playinfo_images--%%%"
			,	 "1" => "%%%--playinfo_name--%%%"
			);
			$tmp_icn_aft = Array
			(	 "0" => $play_icon_fn		# "%%%--playinfo_images--%%%"
			,	 "1" => $onep[ 'play_name' ]		# "%%%--playinfo_name--%%%"
			);
			$girl_paid_option_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 9 ] );
			
		}
		
		# voice
		$voice_list_part = "";
		if ( isset( $cmptd[ 10 ] ) )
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
					
					$voice_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
				}
			}
			
		}
		
		$voice_stop_btn = "";
		if ( isset( $cmptd[ 11 ] ) )
		{	
			if ( $voice_list_part != "" )
			{	
				$voice_stop_btn = $cmptd[ 11 ];
			}
		}
		
		
		# movie
		$if_panel_movie_exists = "";
		$movie_thum_all_repeats = "";
		$movie_thum_one_low_num = "";
		$movie_thum_one[ '1' ] = "";
		$movie_thum_one[ '2' ] = "";
		$movie_thum_one[ '3' ] = "";
		if ( isset( $gmov[ $oneid ] )  &&  Count( $gmov[ $oneid ] ) > 0 )
		{	
			$movie_all_repeats = "";
			$movie_low_num = "";
			$movie_one[ '1' ] = "";
			$movie_one[ '2' ] = "";
			$movie_one[ '3' ] = "";
			
			#foreach ( $gmov[ $oneid ] )
			for ( $i = 1;  $i <= 3;  $i++ )
			{	$temp_html_code = "";
				$temp_thum_code = "";
				if ( isset( $gmov[ $oneid ][ $i ] ) )
				{	$onem = $gmov[ $oneid ][ $i ];
					
					$mf_base = "m".$onem[ 'mmode' ].$onem[ 'mnum' ]."_".$onem[ 'fkey' ];
					$tmp_fn = "/photo/".$gbdat[ 'photo_key' ]."/".$mf_base;
					
					if ( $onem[ 'mtype' ] == "1" )
					{	# webm/mp4
						$fp_w = $fr.$tmp_fn.".webm";
						$fp_m = $fr.$tmp_fn.".mp4";
						
						#echo "<!--\n".$fp_w."\n".$fp_m."\n-->\n";
						
						if ( file_exists( $fp_w )  &&  file_exists( $fp_m ) )
						{	
							$temp_repl_bfr = Array
							(	"1" => "%%%--girldat_name--%%%"
							,	"2" => "%%%--movie_url_webm--%%%"
							,	"3" => "%%%--movie_url_mp4--%%%"
							,	"4" => "%%%--movie_num--%%%"
							,	"5" => "%%%--girldat_prof_url--%%%"
							,	"6" => "%%%--girldat_prof_key--%%%"
							);
							$temp_repl_aft = Array
							(	"1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
							,	"2" => $dual_domain_dir.$tmp_fn.".webm"		# "%%%--movie_url_webm--%%%"
							,	"3" => $dual_domain_dir.$tmp_fn.".mp4"		# "%%%--movie_url_mp4--%%%"
							,	"4" => $i		# "%%%--movie_num--%%%"
							,	"5" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
							,	"6" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
							);
							
							$temp_html_code = "";
							if ( isset( $cmptd[ 26 ] ) )
							{	$temp_html_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 26 ] );
							}
							$temp_thum_code = "";
							if ( isset( $cmptd[ 30 ] ) )
							{	$temp_thum_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 30 ] );
							}
							
						}
						
					} else if ( $onem[ 'mtype' ] == "3" )
					{	# webp
						$fp_w = $fr.$tmp_fn.".webp";
						$fp_m = $fr.$tmp_fn.".".$onem[ 'poster' ];
						
						if ( file_exists( $fp_w )  &&  file_exists( $fp_m ) )
						{	
							$temp_repl_bfr = Array
							(	"1" => "%%%--girldat_name--%%%"
							,	"2" => "%%%--movie_url_webp--%%%"
							,	"3" => "%%%--movie_url_img--%%%"
							,	"4" => "%%%--movie_num--%%%"
							,	"5" => "%%%--girldat_prof_url--%%%"
							,	"6" => "%%%--girldat_prof_key--%%%"
							);
							$temp_repl_aft = Array
							(	"1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
							,	"2" => $dual_domain_dir.$tmp_fn.".webp"		# "%%%--movie_url_webp--%%%"
							,	"3" => $dual_domain_dir.$tmp_fn.".".$onem[ 'poster' ]		# "%%%--movie_url_img--%%%"
							,	"4" => $i		# "%%%--movie_num--%%%"
							,	"5" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
							,	"6" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
							);
							$temp_html_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 27 ] );
							$temp_thum_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 31 ] );
						}
						
					}
					
					
					$temp_thum_html = "";
					if ( $temp_html_code != "" )
					{	
						$fp_t = $fr.$tmp_fn."_thum.".$onem[ 'thum' ];
						#if ( file_exists( $fp_t ) )
						#{	#$target_thumbnail_url = ;
							
						if ( isset( $cmptd[ 29 ] ) )
						{	
							$temp_repl_bfr = Array
							(	 "1" => "%%%--target_thumbnail_url--%%%"
							,	 "2" => "%%%--target_thumbnail_num--%%%"
							,	 "3" => "%%%--target_thumbnail_movie--%%%"
							,	"20" => "%%%--girldat_name--%%%"
							,	"21" => "%%%--girldat_age--%%%"
							,	"22" => "%%%--girldat_prof_key--%%%"
							,	"41" => "%%%--girldat_mk_age--%%%"
							,	"42" => "%%%--girldat_ks_age--%%%"
							,	"43" => "%%%--girldat_mk_ks_age--%%%"
							);
							$temp_repl_aft = Array
							(	 "1" => $dual_domain_dir.$tmp_fn."_thum.".$onem[ 'thum' ]		# "%%%--target_thumbnail_url--%%%"
							,	 "2" => $i		# "%%%--target_thumbnail_num--%%%"
							,	 "3" => $temp_thum_code		# "%%%--target_thumbnail_movie--%%%"
							,	"20" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
							,	"21" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
							,	"22" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
							,	"41" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
							,	"42" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
							,	"43" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
							);
							$temp_thum_html = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 29 ] );
						}
					}
					
					$movie_all_repeats .= $temp_html_code;
					if ( $movie_low_num == "" )
					{	$movie_low_num = $temp_html_code;
					}
					$movie_one[ $i ] = $temp_html_code;
					
					$movie_thum_all_repeats .= $temp_thum_html;
					if ( $movie_thum_one_low_num == "" )
					{	$movie_thum_one_low_num = $temp_thum_html;
					}
					$movie_thum_one[ $i ] = $temp_thum_html;
				}
			}
			
			$temp_repl_bfr = Array
			(	 "1" => "%%%--movie_all_repeats--%%%"
			,	 "2" => "%%%--movie_one_low_num--%%%"
			,	"11" => "%%%--movie_one_1--%%%"
			,	"12" => "%%%--movie_one_2--%%%"
			,	"13" => "%%%--movie_one_3--%%%"
			,	"20" => "%%%--girldat_name--%%%"
			,	"21" => "%%%--girldat_age--%%%"
			,	"41" => "%%%--girldat_mk_age--%%%"
			,	"42" => "%%%--girldat_ks_age--%%%"
			,	"43" => "%%%--girldat_mk_ks_age--%%%"
			);
			$temp_repl_aft = Array
			(	 "1" => $movie_all_repeats
			,	 "2" => $movie_low_num
			,	"11" => $movie_one[ '1' ]
			,	"12" => $movie_one[ '2' ]
			,	"13" => $movie_one[ '3' ]
			,	"20" => $gbdat[ 'name' ]
			,	"21" => $gbdat[ 'age' ]
			,	"41" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
			,	"42" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
			,	"43" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
			);
			if ( isset( $cmptd[ 25 ] ) )
			{	$if_panel_movie_exists = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
			}
			
		}
		
		
		
		# gauge
		$gauge_list_repeats = "";
		if ( isset( $cmptd[ 15 ] )  &&  isset( $cmptd[ 16 ] )  &&  $cmptd[ 15 ] != ""  &&  $cmptd[ 16 ] != "" )
		{	
			$j = 0;
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( $gbdat[ 'gauge_n'.$i ] != 0 )
				{	$j++;
					$gauge_value_repeats = "";
					for ( $k = 1;  $k <= $gbdat[ 'gauge_v'.$i ];  $k++ )
					{	$gauge_value_repeats .= Str_Replace( "%%%--gauge_number--%%%" , $j , $cmptd[ 16 ] );
					}
					
					$gparam_name = "";
					if ( isset( $gcdat[ 'gauge_n'.$i ] ) )
					{	$gparam_name = $gcdat[ 'gauge_n'.$i ];
					}
					
					$repl_bfr_ary = Array
					(	"0" => "%%%--gauge_number--%%%"
					,	"1" => "%%%--gauge_param_name--%%%"
					,	"2" => "%%%--gauge_value_repeats--%%%"
					);
					$repl_aft_ary = Array
					(	"0" => $j		# "%%%--gauge_number--%%%"
					,	"1" => $gparam_name		# "%%%--gauge_param_name--%%%"
					,	"2" => $gauge_value_repeats		# "%%%--gauge_value_repeats--%%%"
					);
					$gauge_list_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 15 ] );
					
					if ( $j == 3 )
					{		break 1;
					}
				}
			}
			
		}
		
		
		# newface
		$girl_if_newface = "";
		if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface )  &&  isset( $cmptd[ 17 ] ) )
		{	$girl_if_newface = Str_Replace
				(	Array( "%%%--girldat_join_date_short--%%%" )
				,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
				,	$cmptd[ 17 ]
				);
		} else
		{	$girl_if_newface = "";
		}
		
		
		# instantly_icon
		$girl_instantly_icon = "";
		$onClick_switch_function = " onClick=\"instantly_switch('".$gbdat[ 'photo_key' ]."');\"";
		if ( isset( $instantly_on[ $gbdat[ 'girl_id' ] ] ) )
		{	$div_on = "block";
			$div_off = "none";
		} else
		{	$div_on = "none";
			$div_off = "block";
		}
		$girl_instantly_icon .= "<div id=\"".$gbdat[ 'photo_key' ]."_on\" style=\"display:".$div_on.";\">";
		if ( isset( $cmptd[ 18 ] )  &&  Trim( $cmptd[ 18 ] ) != "" )
		{	$girl_instantly_icon .= Str_Replace( "%%%--onClick_switch_function--%%%" , $onClick_switch_function , $cmptd[ 18 ] );
		}
		$girl_instantly_icon .= "</div>";
		$girl_instantly_icon .= "<div id=\"".$gbdat[ 'photo_key' ]."_off\" style=\"display:".$div_off.";\">";
		if ( isset( $cmptd[ 19 ] )  &&  Trim( $cmptd[ 19 ] ) != "" )
		{	$girl_instantly_icon .= Str_Replace( "%%%--onClick_switch_function--%%%" , $onClick_switch_function , $cmptd[ 19 ] );
		}
		$girl_instantly_icon .= "</div>";
		
		
		
		if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != ""  &&  isset( $cmptd[ 23 ] ) )
		{	$customer_comment = Str_Replace( "%%%--customer_comment--%%%" , $gbdat[ 'customer_comment' ] , $cmptd[ 23 ] );
		} else
		{	$customer_comment = "";
		}
		
		if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != ""  &&  isset( $cmptd[ 24 ] ) )
		{	$customer_add = Str_Replace( "%%%--customer_add--%%%" , $gbdat[ 'customer_add' ] , $cmptd[ 24 ] );
		} else
		{	$customer_add = "";
		}
		
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_tmp_repeats = $webData->replaceShopOriginalSelect( $cmptd[ 1 ] , $oneid );
		} else
		{	$girl_tmp_repeats = $cmptd[ 1 ];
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
		,	"10" => "%%%--girldat_blood_type--%%%"
		,	"20" => "%%%--girldat_next_sche_code--%%%"
		,	"21" => "%%%--girldat_next_sche_value--%%%"
		,	"22" => "%%%--girl_type_icon_list--%%%"
		,	"23" => "%%%--girldat_catch_copy--%%%"
		,	"24" => "%%%--girl_if_param_tatoo--%%%"
		,	"25" => "%%%--girl_if_param_smoking--%%%"
		,	"26" => "%%%--girldat_message--%%%"
		,	"27" => "%%%--girldat_comment--%%%"
		,	"28" => "%%%--girl_enquete_repeats--%%%"
		,	"29" => "%%%--girl_photo_repeats--%%%"
		,	"30" => "%%%--girldat_top_photo_path--%%%"
		,	"31" => "%%%--girldat_prof_key--%%%"
		,	"32" => "%%%--girldat_panel_comment--%%%"
		,	"33" => "%%%--girl_if_blog_link--%%%"
		,	"34" => "%%%--girl_playinfo_basic_list--%%%"
		,	"35" => "%%%--girl_playinfo_option_list--%%%"
		,	"36" => "%%%--voice_list_part--%%%"
		,	"37" => "%%%--voice_stop_btn--%%%"
		,	"39" => "%%%--gauge_list_repeats--%%%"
		,	"40" => "%%%--girldat_panel_catch_copy--%%%"
		,	"41" => "%%%--girldat_dual_catch_copy--%%%"
		,	"42" => "%%%--panel_copy_layer--%%%"
		,	"43" => "%%%--dual_copy_layer--%%%"
		,	"46" => "%%%--girl_if_newface--%%%"
		,	"48" => "%%%--customer_comment--%%%"
		,	"49" => "%%%--if_customer_add--%%%"
		,	"50" => "%%%--girl_instantly_icon--%%%"
		,	"58" => "%%%--if_other_shop_sche--%%%"
		,	"60" => "%%%--if_panel_movie_exists--%%%"
		,	"61" => "%%%--movie_thum_all_repeats--%%%"
		,	"62" => "%%%--movie_thum_one_low_num--%%%"
		,	"63" => "%%%--movie_thum_one_1--%%%"
		,	"64" => "%%%--movie_thum_one_2--%%%"
		,	"65" => "%%%--movie_thum_one_3--%%%"
		,	"70" => "%%%--photo_main_visual_repeats--%%%"
		,	"81" => "%%%--girldat_mk_age--%%%"
		,	"82" => "%%%--girldat_ks_age--%%%"
		,	"83" => "%%%--girldat_mk_ks_age--%%%"
#		,	"" => ""
		);
		$temp_repl_aft = Array
		(	 "0" => "profile.html?w=".$wd."&t=".$pt."&girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
		,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "3" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date_full--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"	."<!-- ".$oneid." -->"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'btype' ]		# "%%%--girldat_blood_type--%%%"
		,	"20" => ""		# $nextsche_code		# "%%%--girldat_next_sche_code--%%%"
		,	"21" => $sctime		# $scdate.$sctime		# "%%%--girldat_next_sche_value--%%%"
		,	"22" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"23" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"24" => $girl_if_param_tatoo		# "%%%--girl_if_param_tatoo--%%%"
		,	"25" => $girl_if_param_smoking		# "%%%--girl_if_param_smoking--%%%"
		,	"26" => $tmp_message		# "%%%--girldat_message--%%%"
		,	"27" => $tmp_comment		# "%%%--girldat_comment--%%%"
		,	"28" => $girl_enquete_list_part		# "%%%--girl_enquete_list_part--%%%"
		,	"29" => $girl_photo_repeats		# "%%%--girl_photo_repeats--%%%"
		,	"30" => $girldat_top_photo_path		# "%%%--girldat_top_photo_path--%%%"
		,	"31" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
		,	"32" => $gbdat[ 'panel_comment' ]		# "%%%--girldat_panel_comment--%%%"
		,	"33" => $girl_if_blog_link		# "%%%--girl_if_blog_link--%%%"
		,	"34" => $girl_basic_play_icon		# "%%%--girl_playinfo_basic_list--%%%"
		,	"35" => $girl_paid_option_icon		# "%%%--girl_playinfo_option_list--%%%"
		,	"36" => $voice_list_part		# "%%%--voice_list_part--%%%"
		,	"37" => $voice_stop_btn		# "%%%--voice_stop_btn--%%%"
		,	"39" => $gauge_list_repeats		# "%%%--gauge_list_repeats--%%%"
		,	"40" => $gbdat[ 'panel_catch_copy' ]		# "%%%--girldat_panel_catch_copy--%%%"
		,	"41" => $catch_copy_dual		# "%%%--girldat_dual_catch_copy--%%%"
		,	"42" => $panel_copy_layer		# "%%%--panel_copy_layer--%%%"
		,	"43" => $dual_copy_layer		# "%%%--dual_copy_layer--%%%"
		,	"46" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
		,	"48" => $customer_comment		# "%%%--customer_comment--%%%"
		,	"49" => $customer_add		# "%%%--if_customer_add--%%%"
		,	"50" => $girl_instantly_icon		# "%%%--girl_instantly_icon--%%%"
		,	"58" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"60" => $if_panel_movie_exists
		,	"61" => $movie_thum_all_repeats		# "%%%--movie_thum_all_repeats--%%%"
		,	"62" => $movie_thum_one_low_num		# "%%%--movie_thum_one_low_num--%%%"
		,	"63" => $movie_thum_one[ 1 ]		# "%%%--movie_thum_one_1--%%%"
		,	"64" => $movie_thum_one[ 2 ]		# "%%%--movie_thum_one_2--%%%"
		,	"65" => $movie_thum_one[ 3 ]		# "%%%--movie_thum_one_3--%%%"
		,	"70" => $photo_main_visual_repeats		# "%%%--photo_main_visual_repeats--%%%"
		,	"81" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
		,	"82" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
		,	"83" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
		);
		$girl_tmp_repeats = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_tmp_repeats );
		
		$girl_box_repeats .= $girl_tmp_repeats;
		
		unset( $gbdat );
		unset( $gcdat );
	} else
	{	#	continue;
	}
}

$other_schedule_link = "";
if ( isset( $cmptd[ 12 ] ) )
{	for ( $i = 0;  $i < 3;  $i++ )
	{	
		$active_id = "";
		if ( isset( $cmptd[ 13 ] )  &&  $wd == $i )
		{	$active_id = $cmptd[ 13 ];
		}
		
		$temp_repl_bfr = Array
		(	"0" => "%%%--active_id--%%%"
		,	"1" => "%%%--target_date_y--%%%"
		,	"2" => "%%%--target_date_m--%%%"
		,	"3" => "%%%--target_date_d--%%%"
		,	"4" => "%%%--target_date_w--%%%"
		,	"5" => "%%%--target_day_m--%%%"
		,	"6" => "%%%--target_day_d--%%%"
		,	"7" => "%%%--target_day_w--%%%"
		,	"8" => "%%%--target_w_code--%%%"
		);
		$temp_repl_aft = Array
		(	"0" => $active_id	# "%%%--active_id--%%%"
		,	"1" => SubStr( $this_week[ $i ][ 0 ] , 0 , 4 )	# "%%%--target_date_y--%%%"
		,	"2" => SubStr( $this_week[ $i ][ 0 ] , 5 , 2 )	# "%%%--target_date_m--%%%"
		,	"3" => SubStr( $this_week[ $i ][ 0 ] , 8 , 2 )	# "%%%--target_date_d--%%%"
		,	"4" => $weekday_arr[ $this_week[ $i ][ 1 ] ]	# "%%%--target_date_w--%%%"
		,	"5" => (int)SubStr( $this_week[ $i ][ 0 ] , 5 , 2 )	# "%%%--target_day_m--%%%"
		,	"6" => (int)SubStr( $this_week[ $i ][ 0 ] , 8 , 2 )	# "%%%--target_day_d--%%%"
		,	"7" => $this_week[ $i ][ 1 ]	# "%%%--target_day_w--%%%"
		,	"8" => $i		# "%%%--target_w_code--%%%"
		);
		$other_schedule_link .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
		
	}
	
	
}


$head_close = "\n";
$head_close .= "<script type=\"text/javascript\">\n";
$head_close .= "var id_list = Array('".implode( "','" , $dupl_check )."');\n";
$head_close .= "</script>\n";

$head_close .= "<script type=\"text/javascript\" src=\"./_js_reflection.php?s=".$shop_id."\"></script>\n";
#$head_close .= "<script type=\"text/javascript\" src=\"./_js_reflection.php?l=".base64_encode( implode( "','" , $dupl_check ) )."\"></script>\n";
$head_close .= "\n</head>";


$reflection_form = "";

if ( $wd == "0"  &&  isset( $cmptd[ 20 ] ) )
{	
	$form_action = " action=\"\" method=\"POST\" id=\"status_reflection\" OnSubmit=\"reflection_submit();\" ";
	
	$form_close = "\n";
	$form_close .= "<input type=\"hidden\" id=\"order\" name=\"order\" value=\"".implode( "," , $dupl_check )."\">\n";
	$form_close .= "<input type=\"hidden\" id=\"shop_id\" name=\"shop_id\"  value=\"".$shop_id."\">\n";
	$form_close .= "<input type=\"hidden\" id=\"time_code\"  name=\"time_code\"  value=\"".$time_code."\">\n";
	#if ( $time_code == "4" )
	#{	
	#	$form_close .= "<input type=\"hidden\" id=\"allid_e\"  name=\"allid_e\"  value=\"".implode( "," , $allid[ 'e' ] )."\">\n";
	#	$form_close .= "<input type=\"hidden\" id=\"allid_l\"  name=\"allid_l\"  value=\"".implode( "," , $allid[ 'l' ] )."\">\n";
	#}
	$form_close .= "<input type=\"hidden\" id=\"instantly_on\"  name=\"instantly_on\"  value=\"\">\n";
	$form_close .= "<input type=\"hidden\" id=\"instantly_off\" name=\"instantly_off\" value=\"\">\n";
	$form_close .= "\n</form>\n";
	
/*
*/
	
	$temp_repl_bfr = Array
	(	"0" => "%%%--form_action--%%%"
	,	"1" => "</form>"
	);
	$temp_repl_aft = Array
	(	"0" => $form_action		# "%%%--form_action--%%%"
	,	"1" => $form_close		# "%%%--form_close--%%%"
	);
	#$reflection_form = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 20 ] );
	$reflection_form_tmp = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 20 ] );
	
	$reflection_form = "<div id=\"reflection_form_on\" style=\"display:block;\">".$reflection_form_tmp."\n</div>";
	
	$reflection_form .= "\n<div id=\"reflection_form_no\" style=\"display:none;\">".$cmptd[ 21 ]."\n</div>";
	
	
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--girl_box_repeats--%%%"
,	 "1" => "%%%--schedule_date_y--%%%"
,	 "2" => "%%%--schedule_date_m--%%%"
,	 "3" => "%%%--schedule_date_d--%%%"
,	 "4" => "%%%--schedule_date_w--%%%"
,	 "5" => "%%%--schedule_day_m--%%%"
,	 "6" => "%%%--schedule_day_d--%%%"
,	 "7" => "%%%--schedule_day_w--%%%"
,	 "8" => "%%%--other_schedule_link--%%%"
,	 "9" => "%%%--cast_page_id_list--%%%"
,	"10" => "%%%--reflection_form--%%%"
,	"99" => "</head>"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $girl_box_repeats
,	 "1" => SubStr( $this_week[ $wd ][ 0 ] , 0 , 4 )	# "%%%--schedule_date_y--%%%"
,	 "2" => SubStr( $this_week[ $wd ][ 0 ] , 5 , 2 )	# "%%%--schedule_date_m--%%%"
,	 "3" => SubStr( $this_week[ $wd ][ 0 ] , 8 , 2 )	# "%%%--schedule_date_d--%%%"
,	 "4" => $weekday_arr[ $this_week[ $wd ][ 1 ] ]	# "%%%--schedule_date_w--%%%"
,	 "5" => (int)SubStr( $this_week[ $wd ][ 0 ] , 5 , 2 )	# "%%%--schedule_date_m--%%%"
,	 "6" => (int)SubStr( $this_week[ $wd ][ 0 ] , 8 , 2 )	# "%%%--schedule_date_d--%%%"
,	 "7" => $this_week[ $wd ][ 1 ]	# "%%%--schedule_date_w--%%%"
,	 "8" => $other_schedule_link	# "%%%--other_schedule_link--%%%"
,	 "9" => implode( "," , $dupl_check )
,	"10" => $reflection_form		# "%%%--reflection_form--%%%"
,	"99" => $head_close		# "</head>"
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
######################################### 
header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
?>
