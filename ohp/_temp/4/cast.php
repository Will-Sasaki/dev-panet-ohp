<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

	function get_holidays_this_month( $sty,$stm,$std , $edy,$edm,$edd )
	{	global $mysql;
		
		$holidays = Array();
		
		$where = "";
		$where .= "hdate >= '".$sty."-".$stm."-".$std."'";
		$where .= "  AND  ";
		$where .= "hdate <= '".$edy."-".$edm."-".$edd."'";
		
		$rtn = $mysql->select( "*" , "HolidayData" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$holidays[ $data[ 'hdate' ] ] = $data[ 'hname' ];
			
		}
		
			return $holidays;
	}


$cmptd = $pdhtml[ $htmlFreePageCode ];

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );

$this_week = $webData->getScheDateArray();

# 出勤データ用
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
$webData->getNewfaceList( $shop_data[ 'newface' ] , "list_only" );

#$webData->getGirlDataList( "all" );
$allstar = $webData->getAllGirlOrder();
$chkstar = $allstar;

#$webData->getScheGirlList();
#$webData->getNextFullScheduleAll( $this_week );

#$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
#$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

#$webData->girlMovieLinkMake( $webData->girl_list );

#$webData->getShopOriginalSelect();

# トピックスデータ
/*
$webData->getShortTopics( "day" , 7 , Array(2,5,7) );
$update_cast = Array();
foreach ( $webData->topics_data as $onedat )
{	if ( $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
	{	if ( !in_array( $onedat[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $onedat[ 'girl_id' ];
		}
	}
}
*/
$update_cast = Array();
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  open_flag = 1";
	$where .= "  AND  EFFECTIVE_FLAG = 1";
	$where .= "  AND  topics_time < ".Date( "YmdHis" );
	$where .= "  AND  topics_date >= ".Date( "Ymd" , mktime(0,0,0, (int)Date('m') , ((int)Date('d')-7) , (int)Date('Y') ) );
	$where .= "  AND  topics_type in (2,5,7)";
#if ( (int)Date( 'i' ) < 21 )
#{	
	$rtn = $mysql->select( "girl_id" , "GroupShortTopics" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( !in_array( $data[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $data[ 'girl_id' ];
		}
	}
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

$search_form_part = "";
#if ( isset( $cmptd[ 7 ] ) )
#{	
$add_gid = Array();
$show_idli = Array();


	$reading_head_opt = Array
	(	Array( ""               , "----" )
	,	Array( "あ,い,う,え,お" , "ア行" )
	,	Array( "か,き,く,け,こ" , "カ行" )
	,	Array( "さ,し,す,せ,そ" , "サ行" )
	,	Array( "た,ち,つ,て,と" , "タ行" )
	,	Array( "な,に,ぬ,ね,の" , "ナ行" )
	,	Array( "は,ひ,ふ,へ,ほ" , "ハ行" )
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
	if ( isset( $cmptd[ 8 ] ) )
	{	foreach ( explode( "\n" , $cmptd[ 8 ] ) as $oneval )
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
	if ( isset( $cmptd[ 9 ] ) )
	{	foreach ( explode( "\n" , $cmptd[ 9 ] ) as $oneval )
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
	if ( isset( $cmptd[ 10 ] ) )
	{	foreach ( explode( "\n" , $cmptd[ 10 ] ) as $oneval )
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
		$search_shift_checkbox .= " id=\"search_shift_".$tmp_key."\"".$checked." />";
		$search_shift_checkbox .= "<label for=\"search_shift_".$tmp_key."\"><span>".$tmp_val."</span></label>\n";
	}
	
	
	$search_exp_checkbox = "";
	$checked = "";
	if ( isset( $_REQUEST[ 'search' ][ 'exp' ] )  &&  $_REQUEST[ 'search' ][ 'exp' ] == "1" )
	{	$checked = " checked";
	}
	$search_exp_checkbox .= "<input type=\"checkbox\" name=\"search[exp]\" value=\"1\"";
	$search_exp_checkbox .= " id=\"search_exp\"".$checked." />";
	$search_exp_checkbox .= "<label for=\"search_exp\"><span>業界未経験</span></label>\n";
	
	
	$search_newface_checkbox = "";
	$checked = "";
	if ( isset( $_REQUEST[ 'search' ][ 'newface' ] )  &&  $_REQUEST[ 'search' ][ 'newface' ] == "1" )
	{	$checked = " checked";
	}
	$search_newface_checkbox .= "<input type=\"checkbox\" name=\"search[newface]\" value=\"1\"";
	$search_newface_checkbox .= " id=\"search_newface\"".$checked." />";
	$search_newface_checkbox .= "<label for=\"search_newface\"><span>新人</span></label>\n";
	
	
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
	
	
	$if_search_no_hit = "";
	if ( $searched_flg == 1  &&  Count( $retrieval_result ) == 0 )
	{	
		
		$if_search_no_hit = $cmptd[ 11 ];
		
		$allstar = Array();
	}
	
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--search_reading_order_option--%%%"
	,	"1" => "%%%--search_age_order_option--%%%"
	,	"2" => "%%%--search_tall_order_option--%%%"
	,	"3" => "%%%--search_cup_order_option--%%%"
	,	"4" => "%%%--search_shift_checkbox--%%%"
	,	"5" => "%%%--search_exp_checkbox--%%%"
	,	"6" => "%%%--search_newface_checkbox--%%%"
	,	"7" => "%%%--if_search_no_hit--%%%"
	,	"8" => "%%%--searched_cast_name--%%%"
	,	"9" => "%%%--search_type_group_option--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $search_reading_order_option		# "%%%--search_reading_order_option--%%%"
	,	"1" => $search_age_order_option		# "%%%--search_age_order_option--%%%"
	,	"2" => $search_tall_order_option		# "%%%--search_tall_order_option--%%%"
	,	"3" => $search_cup_order_option		# "%%%--search_cup_order_option--%%%"
	,	"4" => $search_shift_checkbox		# "%%%--search_shift_checkbox--%%%"
	,	"5" => $search_exp_checkbox		# "%%%--search_exp_checkbox--%%%"
	,	"6" => $search_newface_checkbox		# "%%%--search_newface_checkbox--%%%"
	,	"7" => $if_search_no_hit		# "%%%--if_search_no_hit--%%%"
	,	"8" => $searched_cast_name		# "%%%--searched_cast_name--%%%"
	,	"9" => $search_type_group_option		# "%%%--search_type_group_option--%%%"
	);
	$search_form_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 7 ] );
	
	$full_all_cast = Count( $chkstar );
	
	if ( $full_all_cast > 60  &&  $allstar == $chkstar  &&  isset( $cmptd[ 22 ] )  &&  isset( $cmptd[ 23 ] ) )
	{	
		$pager_setting = explode( "\n" , $cmptd[ 22 ] );
		
		if ( is_numeric( Trim( $pager_setting[ 0 ] ) )  &&  $pager_setting[ 0 ] <= 60 )
		{	$perpage = Trim( $pager_setting[ 0 ] );
		} else if ( !isset( $perpage ) )
		{	$perpage = 30;
		}
		
		$all_cast_count = Count( $allstar );
		$page_cnt = (int)( $all_cast_count / $perpage );
		if ( ( $all_cast_count % $perpage ) != 0 )
		{	$page_cnt++;
		}
		
		#if ( isset( $_REQUEST[ 'page' ] )  &&  (int)$_REQUEST[ 'page' ] > $page_cnt )
		#{	$offset = 0;
		#	$start_id = ( Count( $allstar ) - 1 );
		#} else 
		if ( isset( $_REQUEST[ 'page' ] )  &&  (int)$_REQUEST[ 'page' ] > 0  &&  (int)$_REQUEST[ 'page' ] <= $page_cnt )
		{	$offset = $_REQUEST[ 'page' ] - 1;
			$start_id = ( $perpage*$offset );
		} else
		{	$offset = 0;
			$start_id = 0;
		}
		
		$current_page_num = $offset + 1;
		$page_st_cnt = $start_id + 1;
		$page_ed_cnt = $start_id;
		
		for ( $i = $start_id;  $i < ( $start_id + $perpage );  $i++ )
		{	if ( isset( $allstar[ $i ] ) )
			{	$show_idli[] = $allstar[ $i ];
				if ( !in_array( $allstar[ $i ] , $add_gid ) )
				{	$add_gid[] = $allstar[ $i ];
				}
				$page_ed_cnt++;
			}
		}
		
		$webData->addGirlListSimple( $add_gid );
		
	} else
	{	#$webData->getGirlDataList( "choice" , $allstar );
		$webData->addGirlListSimple( $allstar );
		$show_idli = $allstar;
		
	}
	
	
	$webData->getGirlDataList();
	
	$webData->addFullFromIdLi( $webData->girl_list );
	
	$webData->getScheGirlList();
	#if ( $searched_flg == 1 )
	#{
		$webData->getNextFullScheduleAll( $this_week );
	#}
	
	##webData->addFullFromAllId();
	#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
	$webData->girlFullDataConvert( Array( "TypeIconV2" ) );
	
	$webData->girlMovieLinkMake( $webData->girl_list );
	
	$webData->getShopOriginalSelect();
	
	
	if ( Count( $show_idli ) <= 60 )
	{	
		### 出勤情報
		$max_plus = 15;
		
		# 対象日作成と祝日
		$tmp_y = (int)SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 );
		$tmp_m = (int)SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 );
		$minday = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
		$maxdate = Date( "Ymd" , mktime( 0,0,0, $tmp_m , ($minday+$max_plus) , $tmp_y ) );
		
		$holidays = get_holidays_this_month
		(	SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 )
		,	SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 )
		,	SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 )
		,	SubStr( $maxdate , 0 , 4 )
		,	SubStr( $maxdate , 4 , 2 )
		,	SubStr( $maxdate , 6 , 2 )
		);
		
		$date_array = Array();
		$date_wd = Array();
		$wd_array = Array();
		for ( $i = 1;  $i <= $max_plus;  $i++ )
		{	$tmp_d = $minday + $i;
			$tmp_date = Date( "Y-m-d_w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) );
		#	$tmp_date = Array( Date( "Y-m-d_w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) , Date( "w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) );
			list( $tmp_day , $tmpwd ) = explode( "_" , $tmp_date );
			$date_array[] = $tmp_day;
			$date_wd[ $tmp_day ] = $tmpwd;
			if ( $i <= 7 )
			{	$wd_array[] = $tmpwd;
			}
		}
		
		
		# 対象キャスト
		$ns_glist = Array();
		foreach ( $show_idli as $oneid )
		{	if ( !in_array( $oneid , $webData->sche_on ) )
			{	$ns_glist[] = $oneid;
			}
		}
		
		# 丁寧に出勤情報取得
		$next_sche = Array();
		if ( Count( $ns_glist ) > 0 )
		{	
			# 固定シフトを確認
			$tmp_fixed = Array();
			$where = "EFFECTIVE_FLAG = 1  AND  girl_id in (".implode( "," , $ns_glist ).")";
			$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( $data[ 'weekday' ] != "9" )
				{	$tmp_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
				}
			}
			
			# 個別登録を確認
			$tmp_regist = Array();
			$where = "EFFECTIVE_FLAG = 1";
			$where .= "  AND  girl_id in (".implode( "," , $ns_glist ).")";
			$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
			$where .= "  AND  sche_date <= ".$maxdate;
			$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$tmp_regist[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
			}
			
			# 評価
			foreach ( $ns_glist as $oneid )
			{	if ( isset( $tmp_regist[ $oneid ] )  ||  isset( $tmp_fixed[ $oneid ] ) )
				{	foreach ( $date_array as $oneday )
					{	$tmp_wd = $date_wd[ $oneday ];
						if ( isset( $tmp_regist[ $oneid ][ $oneday ] )  &&  $tmp_regist[ $oneid ][ $oneday ][ 'off_flag' ] != "1" )
						{	$next_sche[ $oneid ] = $tmp_regist[ $oneid ][ $oneday ];
						} else if ( isset( $tmp_fixed[ $oneid ][ $tmp_wd ] )  &&  !isset( $tmp_regist[ $oneid ][ $oneday ] ) )
						{	$next_sche[ $oneid ] = $tmp_fixed[ $oneid ][ $tmp_wd ];
							$next_sche[ $oneid ][ 'time_undecided' ] = 0;
							$next_sche[ $oneid ][ 'sche_date' ] = $oneday;
							$next_sche[ $oneid ][ 'other_shop' ] = "";
						}
						
						if ( isset( $next_sche[ $oneid ] ) )
						{		break 1;
						}
					}
				}
			}
			
		}
		foreach ( $show_idli as $oneid )
		{	if ( !isset( $next_sche[ $oneid ] ) )
			{	
				$where = "EFFECTIVE_FLAG = 1";
					$where .= "  AND  girl_id = ".$oneid;
					$where .= "  AND  off_flag != 1";
					$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
				$ext = " ORDER BY sche_date ASC  LIMIT 1";
				$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , $ext );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	$next_sche[ $oneid ] = $data;
					#$webData->girl_data[ $oneid ][ 'next_sche' ] = $data;
					
					$tmp_n1 = Array();
					$tmp_n1[ 0 ] = $data[ 'st_h' ];
					$tmp_n1[ 1 ] = $data[ 'st_m' ];
					$tmp_n1[ 2 ] = $data[ 'ed_h' ];
					$tmp_n1[ 3 ] = $data[ 'ed_m' ];
					if ( $data[ 'other_shop' ] != ""  &&  $data[ 'other_shop' ] != 0 )
					{	$tmp_n1[ 4 ] = $data[ 'other_shop' ];
					}
					$tmp_next = Array();
					$tmp_next[ 0 ] = $data[ 'sche_date' ];
					$tmp_next[ 1 ] = $tmp_n1;
					$webData->girl_data[ $oneid ][ 'next_sche' ] = $tmp_next;
					
					if ( !isset( $date_wd[ $data[ 'sche_date' ] ] ) )
					{	$date_wd[ $data[ 'sche_date' ] ] = Date( "w" , mktime( 0,0,0, SubStr( $data[ 'sche_date' ] , 5 , 2 ) , SubStr( $data[ 'sche_date' ] , 8 , 2 ) , SubStr( $data[ 'sche_date' ] , 0 , 4 ) ) );
					}
					
				}
				
			}
			
		}
	}
	
#}

$mysql->destructor();
unset( $mysql );

$one_cast_repeats = "";
$todate = (int)Date( "Ymd" );
#foreach ( $allstar as $oneid )
foreach ( $show_idli as $oneid )
{
if ( isset( $webData->girl_data[ $oneid ] ) )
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
	} else
	{	
		if ( isset( $gbdat[ 'next_sche' ] ) )
		{	#$scdate = "";
			#$scdate = "<small>".Str_Replace( "-" , "/" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."出勤&nbsp;";
			
			$scdate = "<small>";
			$scdate .= (int)SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 2 );
			$scdate .= "/";
			$scdate .= (int)SubStr( $gbdat[ 'next_sche' ][ 0 ] , 8 , 2 );
			$scdate .= "出勤&nbsp;</small>";
			#$scdate = "次回 ".Str_Replace( "-" , "月" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."日&nbsp;";
		} else
		{	$scdate = "";
			#$sctime = "";
			$sctime = "<small>出勤予定:要電話確認</small>";
			#$sctime = "要電話確認";
			
		}
		
		if ( isset( $cmptd[ 17 ] ) )
		{	
			$temp_repl_bfr = Array
			(	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"1" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 17 ] );
			
		}
		
	}
	$if_today_sche = "";
	if ( $scdate != "" )
	{	
		if ( in_array( $oneid , $webData->sche_on ) )
		{	$scdat = $webData->schedule[ $oneid ];
			$tt[ 0 ] = $scdat[ 'st_h' ];
			$tt[ 1 ] = $scdat[ 'st_m' ];
			$tt[ 2 ] = $scdat[ 'ed_h' ];
			$tt[ 3 ] = $scdat[ 'ed_m' ];
			$tt[ 4 ] = 0;
			if ( isset( $scdat[ 'other_shop' ] ) )
			{	$tt[ 4 ] = $scdat[ 'other_shop' ];
			}
			
			if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
			{	$sctime = "未定";
				
			} else
			{	$sctime = "";
				$sctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
				$sctime .= "～";
				if ( $tt[ 2 ] == "88" )
				{	$sctime .= "LAST&nbsp;";
				} else if ( (int)$tt[ 2 ] == "0" )
				{	$sctime .= "24:00";
				} else
				{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
				}
			}
			
			if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] ) || isset( $shop_ns[ $tt[ 4 ] ] )) )
			{	$other_shop_id = $tt[ 4 ];
				$girldat_today_sche_code = "2";
				
				if ( isset( $cmptd[ 16 ] ) )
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
					{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'sp_url' ]."/schedule.html";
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
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 16 ] );
					
				}
			} else
			{	$girldat_today_sche_code = "1";
				
				if ( isset( $cmptd[ 15 ] ) )
				{	
					$temp_repl_bfr = Array
					(	"0" => "%%%--today_sche_time--%%%"
					,	"1" => "%%%--girldat_prof_url--%%%"
					);
					$temp_repl_aft = Array
					(	"0" => $sctime		# "%%%--today_sche_time--%%%"
					,	"1" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
					);
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
					
				}
				
			}
			
		} else
		{	$tt = $gbdat[ 'next_sche' ][ 1 ];
		}
		$sctime = "";
		if ( $tt[ 0 ] == "77" )
		{	$sctime .= "日の出";
		} else
		{	$sctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
			#echo "<!-- ".$tt[ 0 ]." -->";
		}
		$sctime .= "～";
		if ( $tt[ 2 ] == "88" )
		{	$sctime .= "LAST&nbsp;";
		} else if ( (int)$tt[ 2 ] == "0" )
		{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
		}
		
		if ( !in_array( $oneid , $webData->sche_on )  &&  isset( $gbdat[ 'next_sche' ] ) )
		{	$sctime .= "</small>";
		}
		#$sctime = $tt[ 0 ].":".$tt[ 1 ]."～".$tt[ 2 ].":".$tt[ 3 ];
		if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] ) || isset( $shop_ns[ $tt[ 4 ] ] )) )
		{	$other_shop_id = $tt[ 4 ];
		}
		
	}
	$if_other_shop_sche = "";
	if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 14 ] ) )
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
		{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'sp_url' ]."/schedule.html";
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
		$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 14 ] );
	}

	$if_today_sche = Str_Replace
	(	Array("%%%--girldat_next_sche_value--%%%" , "%%%--if_other_shop_sche--%%%" , "%%%--girldat_next_sche_date--%%%" , "%%%--girldat_next_sche_time--%%%")
	,	Array($scdate.$sctime , $if_other_shop_sche , $scdate , $sctime)
	,	$cmptd[ 2 ]
	);
	
	if ( isset( $gbdat[ 'comment_deco' ] )  &&  $gbdat[ 'comment_deco' ] != "" )
	{	$tmp_comment = $gbdat[ 'comment_deco' ];
	} else
	{	$tmp_comment = $gbdat[ 'comment' ];
	}
	
	if ( isset( $gbdat[ 'message_deco' ] )  &&  $gbdat[ 'message_deco' ] != "" )
	{	$tmp_message = $gbdat[ 'message_deco' ];
	} else
	{	$tmp_message = $gbdat[ 'message' ];
	}
	
	$if_no_smoking_icon = "";
	if ( $gbdat[ 'smoking' ] == 2 )
	{	$if_no_smoking_icon = $cmptd[ 3 ];
	}
	
	$if_no_tatoo_icon = "";
	if ( $gbdat[ 'tatoo' ] == 2 )
	{	$if_no_tatoo_icon = $cmptd[ 4 ];
	}
	
	
	$if_photo_blog_icon = "";
	if ( $gbdat[ 'blog_link' ] == 1 )
	{	$if_photo_blog_icon = $cmptd[ 5 ];
	}
	
	$if_movie_link_icon = "";
	if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
	{	
		$temp_repl_bfr = Array
		(	"0" => "%%%--movie_page_url--%%%"
		,	"1" => "%%%--movie_title--%%%"
		);
		$temp_repl_aft = Array
		(	"0" => $gcdat[ 'movie_link' ]		# "%%%--movie_page_url--%%%"
		,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
		);
		
		$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 6 ] );
		
	}
	
	
	$girl_discount_text = "";
	if ( isset( $cmptd[ 13 ] ) )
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
			$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 13 ] );
			
		}
	}
	
	
	# 性病検査日
	$if_hygiene_date = "";
	if ( isset( $cmptd[ 20 ] )  &&  Trim( $cmptd[ 20 ] ) != "" )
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
				$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 20 ] );
			}
			
		}
	}
	
	# ゲージ
	$girldat_gauge_repeats = "";
	if ( isset( $cmptd[ 21 ] )  &&  Trim( $cmptd[ 21 ] ) != "" )
	{	
				$repl_bfr_ary = Array
				(	"1" => "%%%--gauge_name--%%%"
				,	"2" => "%%%--gauge_point--%%%"
				,	"3" => "%%%--gauge_pt_10x--%%%"
				);
		for ( $i = 2;  $i <= 5;  $i++ )
		{	if ( $gbdat[ 'gauge_n'.$i ] != ""  &&  $gbdat[ 'gauge_n'.$i ] != "0" )
			{	
				$repl_aft_ary = Array
				(	"1" => $gbdat[ 'gauge_n'.$i ]		# "%%%--gauge_name--%%%"
				,	"2" => $gbdat[ 'gauge_v'.$i ]		# "%%%--gauge_point--%%%"
				,	"3" => 10*$gbdat[ 'gauge_v'.$i ]		# "%%%--gauge_pt_10x--%%%"
				);
				$girldat_gauge_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 21 ] );
			}
		}
		
	}
	
	
	$girl_type_icon_list = "";
	if ( isset( $cmptd[ 12 ] ) )
	{	# girl_type_icon_list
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
				
				$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 12 ] );
				
				if ( $ic == $shop_data[ 'g_type_cnt' ] )
				{		break 1;
				}
			}
		}
		/*
		foreach ( $gbdat[ 'icon' ] as $oneiid )
		{	$icon_fn = "com/temp".$shop_data[ 'temp_3' ]."/img/type_icon/sicon_".$oneiid.".png";
			$girl_type_icon_list .= Trim( Str_Replace
				(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
				#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
				,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
				,	$cmptd[ 12 ]
				) );
		}
		*/
	}
	
	$girl_if_newface = "";
	if ( isset( $cmptd[ 18 ] ) )
	{	if ( in_array( $oneid , $webData->newface ) )
		{	$girl_if_newface = Str_Replace
				(	Array( "%%%--girldat_join_date_short--%%%" )
				,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
				,	$cmptd[ 18 ]
				);
		}
	}
	
	$update_icon = "";
	if ( $cmptd[ 19 ] )
	{	if ( in_array( $oneid , $update_cast ) )
		{	$update_icon = $cmptd[ 19 ];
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
	,	"11" => "%%%--if_today_sche--%%%"
	,	"12" => "%%%--girldat_catch_copy--%%%"
	,	"13" => "%%%--girldat_comment--%%%"
	,	"14" => "%%%--girldat_message--%%%"
	,	"15" => "%%%--if_no_smoking_icon--%%%"
	,	"16" => "%%%--if_no_tatoo_icon--%%%"
	,	"17" => "%%%--if_photo_blog_icon--%%%"
	,	"18" => "%%%--if_movie_link_icon--%%%"
	,	"19" => "%%%--girl_type_icon_list--%%%"
	,	"21" => "%%%--girldat_today_sche_code--%%%"
	,	"22" => "%%%--girldat_today_sche_value--%%%"
	,	"31" => "%%%--girl_update_icon--%%%"
	,	"41" => "%%%--girl_if_newface--%%%"
	,	"45" => "%%%--girl_discount_text--%%%"
	,	"47" => "%%%--if_hygiene_date--%%%"
	,	"48" => "%%%--girldat_gauge_repeats--%%%"
	,	"51" => "%%%--girldat_photo_1--%%%"
	,	"61" => "%%%--girldat_mk_age--%%%"
	,	"62" => "%%%--girldat_ks_age--%%%"
	,	"63" => "%%%--girldat_mk_ks_age--%%%"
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
	,	"11" => $if_today_sche		# "%%%--girldat_next_sche_value--%%%"
	,	"12" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	,	"13" => $tmp_comment		# "%%%--girldat_comment--%%%"
	,	"14" => $tmp_message		# "%%%--girldat_message--%%%"
	,	"15" => $if_no_smoking_icon		# "%%%--if_no_smoking_icon--%%%"
	,	"16" => $if_no_tatoo_icon		# "%%%--if_no_tatoo_icon--%%%"
	,	"17" => $if_photo_blog_icon		# "%%%--if_photo_blog_icon--%%%"
	,	"18" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
	,	"19" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
	,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
	,	"41" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"45" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
	,	"47" => $if_hygiene_date		# "%%%--if_hygiene_date--%%%"
	,	"48" => $girldat_gauge_repeats		# "%%%--girldat_gauge_repeats--%%%"
	,	"51" => $label_photo		# "%%%--girldat_photo_1--%%%"
	,	"61" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
	,	"62" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
	,	"63" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
	);
	
	#$ContentsMainPart .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	#$one_cast_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	$girl_part_temp1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_part_temp1 );
	$one_cast_repeats .= $girl_part_temp1;
}
}

$pager_part = "";

if ( isset( $pager_setting ) )
{	
	if ( !isset( $url_page )  ||  $url_page == "" )
	{
		$url_page = "cast";
		#$pfhtml[ $htmlFreePageCode ][ '1' ] = "<meta name=\"robots\" content=\"noindex,nofollow\">\n".$pfhtml[ $htmlFreePageCode ][ '1' ];
		#$pfhtml[ '_temp' ][ 11 ] = "<meta name=\"robots\" content=\"noindex,nofollow\">\n".$pfhtml[ '_temp' ][ 11 ];
	}
	
	$simple_pager = "";
	$custome_pager = "";
		$pager_repl_bfr = Array
		(	"1" => "%%%--target_number--%%%"
		,	"2" => "%%%--target_url--%%%"
		);
	
	if ( isset( $_REQUEST[ 'bco' ] )  &&  in_array( $_REQUEST[ 'bco' ] , Array( "ac" , "dc" ) ) )
	{	#$add_param = "?bco=".$_REQUEST[ 'bco' ];
		$url_page = $url_page."_bco".$_REQUEST[ 'bco' ];
	}
	
	$cpager_prev = $pager_setting[ 6 ];
	if ( isset( $_REQUEST[ 'page' ] )  &&  $_REQUEST[ 'page' ] > 1 )
	{	
		if ( $_REQUEST[ 'page' ] == 2 )
		{	#$simple_pager .= "<a href=\"".$url_page.".html\" style=\"margin-right:2px;\">";
			$target_url = $url_page.".html";
			$target_num = 1;
		} else if ( ( $_REQUEST[ 'page' ] - 1 ) > $page_cnt )
		{	#$simple_pager .= "<a href=\"".$url_page."_".$page_cnt.".html\" style=\"margin-right:2px;\">";
			$target_url = $url_page."_".$page_cnt.".html";
			$target_num = $page_cnt;
			
		} else
		{	$target_page = ( $_REQUEST[ 'page' ] - 1 );
			#$simple_pager .= "<a href=\"".$url_page."_".$target_page.".html\" style=\"margin-right:2px;\">";
			$target_url = $url_page."_".$target_page.".html";
			$target_num = $target_page;
			
		}
		
		$simple_pager .= "<a href=\"".$dual_domain_dir."/".$target_url."\">前の女の子へ</a>";
		
		$pager_repl_aft = Array
		(	"1" => $target_num		# "%%%--target_number--%%%"
		,	"2" => $target_url		# "%%%--target_url--%%%"
		);
		$cpager_prev = Str_Replace( $pager_repl_bfr , $pager_repl_aft , $pager_setting[ 4 ] );
		
	}
	
	$link_simple = Array();
	$link_custome = Array();
	for ( $i = 1;  $i <= $page_cnt;  $i++ )
	{	
		if ( ( isset( $_REQUEST[ 'page' ] )  &&  $_REQUEST[ 'page' ] == $i )  ||  ( $i == 1  &&  !isset( $_REQUEST[ 'page' ] ) ) )
		{	$tmp_simple = "<span style=\"margin:0px 1px;\">".$i."</span>";
			
			$current_page_num = $i;
			
			$pager_repl_aft = Array
			(	"1" => $i		# "%%%--target_number--%%%"
			,	"2" => ""		# "%%%--target_url--%%%"
			);
			$tmp_custome = Str_Replace( $pager_repl_bfr , $pager_repl_aft , $pager_setting[ 2 ] );
			
		} else
		{	
			if ( $i == 1 )
			{	$target_url = $dual_domain_dir."/".$url_page.".html";
			} else
			{	$target_url = $dual_domain_dir."/".$url_page."_".$i.".html";
			}
			
			$tmp_simple = "<a href=\"".$target_url."\">".$i."</a>";
			
			$pager_repl_aft = Array
			(	"1" => $i		# "%%%--target_number--%%%"
			,	"2" => $target_url		# "%%%--target_url--%%%"
			);
			$tmp_custome = Str_Replace( $pager_repl_bfr , $pager_repl_aft , $pager_setting[ 1 ] );
		}
		$link_simple[] = $tmp_simple;
		$link_custome[] = $tmp_custome;
	}
	$simple_pager .= implode( "|" , $link_simple );
	$custome_pager = implode( $pager_setting[ 3 ] , $link_custome );
	
	$cpager_next = $pager_setting[ 7 ];
	if ( isset( $_REQUEST[ 'page' ] )  &&  $_REQUEST[ 'page' ] >= $page_cnt )
	{	
	} else if ( $page_cnt != 1 )
	{	
		if ( !isset( $_REQUEST[ 'page' ] )  ||  $_REQUEST[ 'page' ] <= 1 )
		{	$target_num = 2;
			$target_url = $dual_domain_dir."/".$url_page."_2.html";
		} else
		{	$target_num = $_REQUEST[ 'page' ] + 1;
			$target_url = $dual_domain_dir."/".$url_page."_".$target_num.".html";
		}
		
		$simple_pager .= "<a href=\"".$target_url."\" style=\"margin-left:2px;\">次の女の子へ</a>";
		
		$pager_repl_aft = Array
		(	"1" => $target_num		# "%%%--target_number--%%%"
		,	"2" => $target_url		# "%%%--target_url--%%%"
		);
		$cpager_next = Str_Replace( $pager_repl_bfr , $pager_repl_aft , $pager_setting[ 5 ] );
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--simple_pager--%%%"	 # 固定デザインのページャーに置換
	,	 "1" => "%%%--custome_pager--%%%"	 # sec.22の2～8行目の設定を使ったカスタムpagerに置換
	,	 "2" => "%%%--to_prev_link--%%%"	 # 前のページがある場合sec.22の5行目に、無い場合sec.22の7行目に置換される。
	,	 "3" => "%%%--to_next_link--%%%"	 # 次のページがある場合sec.22の6行目に、無い場合sec.22の8行目に置換される。
	,	 "4" => "%%%--all_cast_count--%%%"	 # 全公開中キャスト人数
	,	 "5" => "%%%--current_page_num--%%%" # 表示中のページ数
	,	 "6" => "%%%--page_st_cnt--%%%"		 # このページの表示開始人目
	,	 "7" => "%%%--page_ed_cnt--%%%"		 # このページの表示最終人目
	,	 "8" => "%%%--all_page_count--%%%"	 # 全ページ数
	);
	$temp_repl_aft = Array
	(	 "0" => $simple_pager		# "%%%--simple_pager--%%%"
	,	 "1" => $custome_pager		# "%%%--custome_pager--%%%"
	,	 "2" => $cpager_prev		# "%%%--to_prev_link--%%%"
	,	 "3" => $cpager_next		# "%%%--to_next_link--%%%"
	,	 "4" => $full_all_cast		# "%%%--all_cast_count--%%%"
	,	 "5" => $current_page_num	# "%%%--current_page_num--%%%"
	,	 "6" => $page_st_cnt		# "%%%--page_st_cnt--%%%"
	,	 "7" => $page_ed_cnt		# "%%%--page_ed_cnt--%%%"
	,	 "8" => $page_cnt			# "%%%--all_page_count--%%%"
	);
	$pager_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
	
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--one_cast_repeats--%%%"
,	 "1" => "%%%--search_form_part--%%%"
,	 "2" => "%%%--pager_part--%%%"
,	 "3" => "%%%--all_cast_count--%%%"
,	 "4" => "%%%--view_cast_count--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $one_cast_repeats
,	 "1" => $search_form_part
,	 "2" => $pager_part
,	 "3" => $full_all_cast
,	 "4" => Count( $show_idli )
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>