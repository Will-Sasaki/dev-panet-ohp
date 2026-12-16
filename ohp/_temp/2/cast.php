<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
# デザインテンプレート
#$ContentsMainPart_temp = $pfhtml[ $htmlFreePageCode ][ '2' ];
#include( "/drd/_temp/2/_temp/".$htmlFreePageCode.".php" );

	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpst = "https://";
	} else
	{	$httpst = "http://";
	}


# 出勤データ用
$this_week = $webData->getScheDateArray();

if ( isset( $_REQUEST[ 'bco' ] )  &&  ( $_REQUEST[ 'bco' ] == "ac"  ||  $_REQUEST[ 'bco' ] == "dc" ) )
{	
	if ( $_REQUEST[ 'bco' ] == "dc" )
	{	$webData->getGirlBasicOrder( "cup" );
	} else
	{	$webData->getGirlBasicOrder( "cup_asc" );
	}
} else
{	$webData->getGirlBasicOrder();
}

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

$webData->getGirlDataList( "all" );
$allstar = $webData->getAllGirlOrder();


$webData->getScheGirlList();
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );
#$webData->girlFullDataConvert( Array( "TypeIcon" ) );

$webData->girlMovieLinkMake( $webData->girl_list );


$webData->getShopOriginalSelect();

# トピックスデータ
#$webData->getShortTopics( "day" , 7 , Array(2,5,7) );

$update_cast = Array();
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  EFFECTIVE_FLAG = 1";
	$where .= "  AND  open_flag = 1";
	$where .= "  AND  topics_type in (2,5,7)";
	$where .= "  AND  topics_time < ".Date( "YmdHis" );
	$where .= "  AND  topics_date >= ".Date( "Ymd" , mktime(0,0,0, (int)Date('m') , ((int)Date('d')-7) , (int)Date('Y') ) );
	$where .= "  AND  girl_id is not NULL";
	$where .= "  AND  girl_id != 0";
	
	$rtn = $mysql->select( "*" , "GroupShortTopics" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( !in_array( $data[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $data[ 'girl_id' ];
		}
	}

#foreach ( $webData->topics_data as $onedat )
#foreach ( $chk_topics as $onedat )
#{	if ( $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
#	{	if ( !in_array( $onedat[ 'girl_id' ] , $update_cast ) )
#		{	$update_cast[] = $onedat[ 'girl_id' ];
#		}
#	}
#}


# グループ店舗
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}

/*
$shop_ns = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopNoOHP" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$shop_ns[ $data[ 'shop_ns' ] ] = $data;
}
*/


# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );


##########
# デザインメイン部分作成

$cmptd = $pdhtml[ $htmlFreePageCode ];

$search_form_part = "";
if ( isset( $cmptd[ 5 ] )  &&  Trim( $cmptd[ 5 ] ) != "" )
{	
	$search_today_shop_list = Array();
	$search_today_shop_checkbox = "";
	if ( isset( $cmptd[ 19 ] )  &&  Trim( $cmptd[ 19 ] ) != ""  &&  isset( $cmptd[ 20 ] ) )
	{	
		$tmp_setting = explode( "\n" , $cmptd[ 19 ] );
		#echo "<!-- \n";
		#var_dump( $tmp_setting );
		#echo "\n -->\n";
		
		foreach ( $tmp_setting as $onedat )
		{	
			$setting = explode( "," , Trim( $onedat ) );
		#	echo "<!-- \n";
		#	var_dump( $setting );
		#	echo "\n -->\n";
			if ( $setting[ 0 ] == "+"
					# group内に制限
				  &&  ( isset( $group_shop_list[ $setting[ 2 ] ] )  ||  isset( $shop_ns[ $setting[ 2 ] ] ) )
				)
			{	
				$checked = "";
				if ( isset( $_REQUEST[ 'search' ][ 'today' ] )  &&  in_array( $setting[ 2 ] , $_REQUEST[ 'search' ][ 'today' ] ) )
				{	$checked = " checked";
					$search_today_shop_list[] = $setting[ 2 ];
			#	} else if ( !isset( $_REQUEST[ 'search' ][ 'today' ] ) )
			#	{	$checked = " checked";
			#		$search_today_shop_list[] = $setting[ 2 ];
				}
				
				$tmp_checkbox = "<label><input type=\"checkbox\" name=\"search[today][]\" value=\"".$setting[ 2 ]."\"".$checked.">".$setting[ 1 ]."</label>";
				$search_today_shop_checkbox .= Str_Replace( "%%%--one_shop_option--%%%" , $tmp_checkbox , $cmptd[ 20 ] );
				
			#	$search_today_shop_checkbox .= "\t\t<dd><label>";
			#	$search_today_shop_checkbox .= "<input type=\"checkbox\" name=\"search[today][]\" value=\"".$setting[ 2 ]."\"".$checked.">";
			#	$search_today_shop_checkbox .= $setting[ 1 ];
			#	$search_today_shop_checkbox .="</label></dd>\n";
				
			}
			
		}
		
		
	}
	
	$reading_head_opt = Array
	(	Array( ""               , "----" )
	,	Array( "あ,い,う,え,お" , "ア行" )
	,	Array( "か,き,く,け,こ" , "カ行" )
#	,	Array( "さ,し,す,せ,そ" , "サ行" )
	,	Array( "さ,し,す,せ,そ,ざ,じ,ず,ぜ,ぞ" , "サ行" )
#	,	Array( "た,ち,つ,て,と" , "タ行" )
	,	Array( "た,ち,つ,て,と,だ,ぢ,づ,で,ど" , "タ行" )
	,	Array( "な,に,ぬ,ね,の" , "ナ行" )
#	,	Array( "は,ひ,ふ,へ,ほ" , "ハ行" )
	,	Array( "は,ひ,ふ,へ,ほ,ば,び,ぶ,べ,ぼ,ぱ,ぴ,ぷ,ぺ,ぽ" , "ハ行" )
	,	Array( "ま,み,む,め,も" , "マ行" )
	,	Array( "や,ゆ,よ"       , "ヤ行" )
	,	Array( "ら,り,る,れ,ろ" , "ラ行" )
	,	Array( "わ,を,ん"       , "ワ行" )
	);
	$search_reading_order_option = "";
	foreach ( $reading_head_opt as $oneval )
	{	$selected = "";
		if ( isset( $_REQUEST[ 'search' ][ 'reading' ] )  &&  $_REQUEST[ 'search' ][ 'reading' ] == $oneval[ 0 ] )
		{	$selected = " selected";
		}
		$search_reading_order_option .= "<option value=\"".$oneval[ 0 ]."\"".$selected.">".$oneval[ 1 ]."</option>\n";
		
	}
	
	
	$search_age_order_option = "<option value=\"\">----</option>\n";
	if ( isset( $cmptd[ 6 ] ) )
	{	foreach ( explode( "\n" , $cmptd[ 6 ] ) as $oneval )
		{	if ( Trim( $oneval ) != "" )
			{	list( $tmp_key , $tmp_val ) = explode( "," , Trim( $oneval ) );
				$selected = "";
				if ( isset( $_REQUEST[ 'search' ][ 'age' ] )  &&  $_REQUEST[ 'search' ][ 'age' ] == $tmp_key )
				{	$selected = " selected";
				}
				$search_age_order_option .= "<option value=\"".$tmp_key."\"".$selected.">".$tmp_val."</option>\n";
			}
		}
	}
	
	
	$search_tall_order_option = "<option value=\"\">----</option>\n";
	if ( isset( $cmptd[ 7 ] ) )
	{	foreach ( explode( "\n" , $cmptd[ 7 ] ) as $oneval )
		{	if ( Trim( $oneval ) != "" )
			{	list( $tmp_key , $tmp_val ) = explode( "," , Trim( $oneval ) );
				$selected = "";
				if ( isset( $_REQUEST[ 'search' ][ 'tall' ] )  &&  $_REQUEST[ 'search' ][ 'tall' ] == $tmp_key )
				{	$selected = " selected";
				}
				$search_tall_order_option .= "<option value=\"".$tmp_key."\"".$selected.">".$tmp_val."</option>\n";
			}
		}
	}
	
	
	$search_cup_order_option = "<option value=\"\">----</option>\n";
	if ( isset( $cmptd[ 8 ] ) )
	{	foreach ( explode( "\n" , $cmptd[ 8 ] ) as $oneval )
		{	if ( Trim( $oneval ) != "" )
			{	list( $tmp_key , $tmp_val ) = explode( "," , Trim( $oneval ) );
				$selected = "";
				if ( isset( $_REQUEST[ 'search' ][ 'cup' ] )  &&  $_REQUEST[ 'search' ][ 'cup' ] == $tmp_key )
				{	$selected = " selected";
				}
				$search_cup_order_option .= "<option value=\"".$tmp_key."\"".$selected.">".$tmp_val."</option>\n";
			}
		}
	}
	
	
	$search_shift_checkbox = "";
	$shift_name_list = Array
	(	"3" => "早番"
	,	"7" => "遅番"
	);
	foreach ( $shift_name_list as $tmp_key => $tmp_val )
	{	$checked = "";
		if ( isset( $_REQUEST[ 'search' ][ 'shift' ] )  &&  is_array( $_REQUEST[ 'search' ][ 'shift' ] )  &&  in_array( $tmp_key , $_REQUEST[ 'search' ][ 'shift' ] ) )
		{	$checked = " checked";
		}
		$search_shift_checkbox .= "<input type=\"checkbox\" name=\"search[shift][]\" value=\"".$tmp_key."\"";
		$search_shift_checkbox .= " id=\"search_shift_".$tmp_key."\"".$checked.">";
		$search_shift_checkbox .= "<label for=\"search_shift_".$tmp_key."\"><span>".$tmp_val."</span></label>\n";
	}
	
	
	$search_exp_checkbox = "";
	$checked = "";
	if ( isset( $_REQUEST[ 'search' ][ 'exp' ] )  &&  $_REQUEST[ 'search' ][ 'exp' ] == "1" )
	{	$checked = " checked";
	}
	$search_exp_checkbox .= "<input type=\"checkbox\" name=\"search[exp]\" value=\"1\"";
	$search_exp_checkbox .= " id=\"search_exp\"".$checked.">";
	$search_exp_checkbox .= "<label for=\"search_exp\"><span>業界未経験</span></label>\n";
	
	
	$search_newface_checkbox = "";
	$checked = "";
	if ( isset( $_REQUEST[ 'search' ][ 'newface' ] )  &&  $_REQUEST[ 'search' ][ 'newface' ] == "1" )
	{	$checked = " checked";
	}
	$search_newface_checkbox .= "<input type=\"checkbox\" name=\"search[newface]\" value=\"1\"";
	$search_newface_checkbox .= " id=\"search_newface\"".$checked.">";
	$search_newface_checkbox .= "<label for=\"search_newface\"><span>新人</span></label>\n";
	
	
	$search_smoking_checkbox = "";
	$checked = "";
	if ( isset( $_REQUEST[ 'search' ][ 'smoking' ] )  &&  $_REQUEST[ 'search' ][ 'smoking' ] == "1" )
	{	$checked = " checked";
	}
	$search_smoking_checkbox .= "<input type=\"checkbox\" name=\"search[smoking]\" value=\"1\"";
	$search_smoking_checkbox .= " id=\"search_smoking\"".$checked.">";
	$search_smoking_checkbox .= "<label for=\"search_smoking\"><span>非喫煙</span></label>\n";
	
	
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  shop_id = ".$shop_id;
	$retrieval_type_group = "";
	$rtn = $mysql->select( "*" , "ShopRetrievalTypeGroup" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$retrieval_type_group = $data[ 'option_list' ];
	}
	
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  group_id = ".$group_id;
	$type_group = Array();
	$tg_on_li = Array();
	$rtn = $mysql->select( "*" , "GirlTypeGroup" , $where , " ORDER BY order_number ASC" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$type_group[ $data[ 'order_number' ] ] = $data[ 'gtype_name' ];
		$tg_on_li[] = $data[ 'order_number' ];
	}
	
	if ( $retrieval_type_group == "" )
	{	$setting_list = $tg_on_li;
	} else
	{	$setting_list = explode( "," , $retrieval_type_group );
	}
	
	$search_type_group_option = "\t<select name=\"type_group\" id=\"ret_type_group\">";
	$search_type_group_option .= "\t\t<option value=\"\">----</option>\n";
	foreach ( $type_group as $on => $tn )
	{	if ( in_array( $on , $setting_list ) )
		{	if ( isset( $_REQUEST[ 'type_group' ] )  &&  $_REQUEST[ 'type_group' ] == $on )
			{	$selected = " selected";
			} else
			{	$selected = "";
			}
			$search_type_group_option .= "\t\t<option value=\"".$on."\"".$selected.">".$tn."</option>\n";
		}
	}
	$search_type_group_option .= "\t</select>\n";
	
	
	$searched_cast_name = "";
	if ( isset( $_REQUEST[ 'castname' ] )  &&  Trim( $_REQUEST[ 'castname' ] ) != "" )
	{	$searched_cast_name = $_REQUEST[ 'castname' ];
		$searched_flg = 1;
		$retrieval_result = $webData->searchCastFromName();
	} else if ( isset( $_REQUEST[ 'type_group' ] )  &&  is_numeric( $_REQUEST[ 'type_group' ] ) )
	{	
		$where = "EFFECTIVE_FLAG = 1";
		$where .= "  AND  open_flag = 1";
		$where .= "  AND  shop_id = ".$shop_id;
		
		$where .= "  AND  (";
		$where .= "  g_type1 = ".$_REQUEST[ 'type_group' ]."  OR";
		$where .= "  g_type2 = ".$_REQUEST[ 'type_group' ]."  OR";
		$where .= "  g_type3 = ".$_REQUEST[ 'type_group' ]."  OR";
		$where .= "  g_type4 = ".$_REQUEST[ 'type_group' ]." )";
		
		$searched_flg = 1;
		$retrieval_result = Array();
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where , " ORDER BY reading ASC");
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$retrieval_result[] = $data[ 'girl_id' ];
			
		}
		
		
		
	} else
	{	list( $searched_flg , $retrieval_result ) = $webData->searchCastIdList( $allstar );
	}
	
	if ( Count( $retrieval_result ) > 0 )
	{	
		$allstar = $retrieval_result;
	}
	
	
	if ( isset( $_REQUEST[ 'search' ][ 'today' ] )  &&  Count( $_REQUEST[ 'search' ][ 'today' ] ) > 0 )
	{	$tmp_star = Array();
		foreach ( $allstar as $oneid )
		{	if ( in_array( $oneid , $webData->sche_on ) )
			{	$tt = $webData->schedule[ $oneid ];
				
				if ( isset( $tt[ 'other_shop' ] )
					  &&  in_array( $tt[ 'other_shop' ] , $search_today_shop_list )
					  &&  in_array( $tt[ 'other_shop' ] , $_REQUEST[ 'search' ][ 'today' ] )
					)
				{	
					$tmp_star[] = $oneid;
				}
				
			}
		}
		
		$allstar = $tmp_star;
		
	}
	
	
	$if_search_no_hit = "";
	if ( $searched_flg == 1  &&  Count( $retrieval_result ) == 0 )
	{	
		
		$if_search_no_hit = $cmptd[ 9 ];
		
		$allstar = Array();
	}
	
	
	$repl_bfr_ary = Array
	(	 "0" => "%%%--search_reading_order_option--%%%"
	,	 "1" => "%%%--search_age_order_option--%%%"
	,	 "2" => "%%%--search_tall_order_option--%%%"
	,	 "3" => "%%%--search_cup_order_option--%%%"
	,	 "4" => "%%%--search_shift_checkbox--%%%"
	,	 "5" => "%%%--search_exp_checkbox--%%%"
	,	 "6" => "%%%--search_newface_checkbox--%%%"
	,	 "7" => "%%%--if_search_no_hit--%%%"
	,	 "8" => "%%%--searched_cast_name--%%%"
	,	 "9" => "%%%--search_type_group_option--%%%"
	,	"10" => "%%%--search_smoking_checkbox--%%%"
	,	"11" => "%%%--search_today_shop_checkbox--%%%"
	);
	$repl_aft_ary = Array
	(	 "0" => $search_reading_order_option		# "%%%--search_reading_order_option--%%%"
	,	 "1" => $search_age_order_option		# "%%%--search_age_order_option--%%%"
	,	 "2" => $search_tall_order_option		# "%%%--search_tall_order_option--%%%"
	,	 "3" => $search_cup_order_option		# "%%%--search_cup_order_option--%%%"
	,	 "4" => $search_shift_checkbox		# "%%%--search_shift_checkbox--%%%"
	,	 "5" => $search_exp_checkbox		# "%%%--search_exp_checkbox--%%%"
	,	 "6" => $search_newface_checkbox		# "%%%--search_newface_checkbox--%%%"
	,	 "7" => $if_search_no_hit		# "%%%--if_search_no_hit--%%%"
	,	 "8" => $searched_cast_name		# "%%%--searched_cast_name--%%%"
	,	 "9" => $search_type_group_option		# "%%%--search_type_group_option--%%%"
	,	"10" => $search_smoking_checkbox		# "%%%--search_smoking_checkbox--%%%"
	,	"11" => $search_today_shop_checkbox		# "%%%--search_today_shop_checkbox--%%%"
	);
	$search_form_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 5 ] );
	
	
}


$all_girl_data_part = "";
$todate = (int)Date( "Ymd" );
foreach ( $allstar as $oneid )
{
	if ( isset( $webData->girl_data[ $oneid ] ) )
	{
		$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		} else
		{	$gcdat = Array();
		}
		#$photo_path = $gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_key' ]."_l.jpg";
		#$photo_full = $photo_fp_base.$photo_path;
		#if ( file_exists( $photo_full ) )
		#{	$tmp_photo = $photo_url_base.$photo_path;
		#} else
		#{	$tmp_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_l.jpg";
		#}
		$tmp_photo = $gbdat[ 'photo_l' ];
		
		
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
			if ( isset( $tt[ 'time_undecided' ] )  &&  $tt[ 'time_undecided' ] == "1" )
			{	$sctime = "未定";
				
			} else
			{	$sctime = "";
				if ( $tt[ 'st_h' ] == "77" )
				{	$sctime .= "日の出";
				} else
				{	$sctime .= Str_pad( $tt[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				$sctime .= "～";
				if ( $tt[ 'ed_h' ] == "88" )
				{	$sctime .= "LAST&nbsp;";
				} else if ( $tt[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$sctime .= "23:59";
				} else if ( $tt[ 'ed_h' ] == "0" )
				{	$sctime .= "24:".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$sctime .= Str_pad( $tt[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
			}
			
			if ( isset( $tt[ 'other_shop' ] )
				  &&  $tt[ 'other_shop' ] != ""
				  &&  ( isset( $group_shop_list[ $tt[ 'other_shop' ] ] )  ||  isset( $shop_ns[ $tt[ 'other_shop' ] ] ) )
				)
			{	$other_shop_id = $tt[ 'other_shop' ];
				$girldat_today_sche_code = "2";
				if ( isset( $cmptd[ 13 ] ) )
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
						if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
						{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
						} else
						{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
						}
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
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 13 ] );
					
				}
				
			} else
			{	$girldat_today_sche_code = "1";
				if ( isset( $cmptd[ 12 ] ) )
				{	
					$temp_repl_bfr = Array
					(	"0" => "%%%--today_sche_time--%%%"
					,	"1" => "%%%--girldat_prof_url--%%%"
					);
					$temp_repl_aft = Array
					(	"0" => $sctime		# "%%%--today_sche_time--%%%"
					,	"1" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
					);
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
					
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
				} else if ( $tt[ 2 ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$sctime .= "23:59";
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
				#if ( $shop_id == 26  &&  $todate < 20211030 )
				#{	$sctime = "出勤予定:近日公開！";
				#}
				
			}
			
			if ( isset( $cmptd[ 14 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 14 ] );
				
			}
			
		}
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 11 ] ) )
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
				if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
				} else
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				}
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
			
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 11 ] );
		}
		
		
		$girl_if_blog_exists = "";
		if ( $gbdat[ 'blog_link' ] == "1" )
		{	
			$girl_if_blog_exists = $cmptd[ 4 ];
		}
		
		
		$girl_discount_text = "";
		if ( isset( $cmptd[ 10 ] ) )
		{	
			if ( $gbdat[ 'discount_flag' ] == "1" )
			{	
				$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
				
			}
		}
		
		
		$if_movie_link_icon = "";
		#if ( isset( $cmptd[ 15 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		if ( isset( $cmptd[ 15 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
			
		}
		
		$update_icon = "";
		if ( isset( $cmptd[ 16 ] ) )
		{	if ( in_array( $oneid , $update_cast ) )
			{	$update_icon = $cmptd[ 16 ];
			}
		}
		
		$main_photo = Array();
		for ( $fst = 1;  $fst <= 4;  $fst++ )
		{	$main_photo[ $fst ] = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
		}
		
		if ( Count( $gbdat[ 'photo_ary' ] ) == 1 )
		{	$main_photo[ 1 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			$main_photo[ 2 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
		} else
		{	$fst = 0;
			foreach ( $gbdat[ 'photo_ary' ] as $onefn )
			{	$fst++;
				$main_photo[ $fst ] = "/photo/".$gbdat[ 'photo_key' ]."/".$onefn.".jpg";;
			}
		}
		
		$girldat_today_sche_layer = "";
		if ( isset( $cmptd[ 17 ] )  &&  in_array( $oneid , $webData->sche_on ) )
		{	
			$girldat_today_sche_layer = $cmptd[ 17 ];
			
		}
		
		$girl_if_non_smoking = "";
		if ( isset( $cmptd[ 18 ] )  &&  $gbdat[ 'smoking' ] == "2" )
		{	
			
			$girl_if_non_smoking = $cmptd[ 18 ];
			
		}
		
		
		# 性病検査日
		$if_hygiene_date = "";
		if ( isset( $cmptd[ 21 ] )  &&  Trim( $cmptd[ 21 ] ) != "" )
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
					$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 21 ] );
				}
				
			}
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
		,	"16" => "%%%--girl_discount_text--%%%"
		,	"18" => "%%%--if_other_shop_sche--%%%"
		,	"21" => "%%%--girldat_today_sche_code--%%%"
		,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"28" => "%%%--if_movie_link_icon--%%%"
		,	"31" => "%%%--girl_update_icon--%%%"
		,	"32" => "%%%--girldat_today_sche_layer--%%%"
		,	"33" => "%%%--girl_if_non_smoking--%%%"
		,	"40" => "%%%--if_hygiene_date--%%%"
	#	,	"" => ""
		,	"51" => "%%%--girldat_photo_1--%%%"
		,	"52" => "%%%--girldat_photo_2--%%%"
		,	"53" => "%%%--girldat_photo_3--%%%"
		,	"54" => "%%%--girldat_photo_4--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $tmp_photo		# "%%%--girldat_photo_l--%%%"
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
		,	"16" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"28" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
		,	"32" => $girldat_today_sche_layer		# "%%%--girldat_today_sche_layer--%%%"
		,	"33" => $girl_if_non_smoking		# "%%%--girl_if_non_smoking--%%%"
		,	"40" => $if_hygiene_date

		,	"51" => $main_photo[ 1 ]		# "%%%--girldat_photo_1--%%%"
		,	"52" => $main_photo[ 2 ]		# "%%%--girldat_photo_2--%%%"
		,	"53" => $main_photo[ 3 ]		# "%%%--girldat_photo_3--%%%"
		,	"54" => $main_photo[ 4 ]		# "%%%--girldat_photo_4--%%%"
		);
		
		#$ContentsMainPart .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		$girl_part_temp1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		
		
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
		{	$icon_fn = "com/temp".$shop_data[ 'temp_num' ]."/img/type_icon/sicon_".$oneiid.".png";
			#if ( file_exists( $icon_fn ) )
			#{
				$girl_type_icon_list .= Trim( Str_Replace
					(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
					#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
					,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
					,	$cmptd[ 3 ]
					) );
			#}
		}
		*/
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			
		}
		### 条件別/動的テンプレートの置換
		$dtemp_repl_bfr = Array
		(	 "0" => "%%%--girl_if_newface--%%%"
		,	 "1" => "%%%--girl_type_icon_list--%%%"
		);
		$dtemp_repl_aft = Array
		(	 "0" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
		,	 "1" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		);
		
		$all_girl_data_part .= Str_Replace( $dtemp_repl_bfr , $dtemp_repl_aft , $girl_part_temp1 );
		
		
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--all_girl_data_part--%%%"
,	 "1" => "%%%--search_form_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $all_girl_data_part
,	 "1" => $search_form_part
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


######################################### 
#	if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
#	{	
#		include( "/drd/_temp/2/_dtf/templete_dev.php" );
#	} else
#	{
include( "/drd/_temp/2/_dtf/templete.php" );
#	}
?>
