<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpst = "https://";
	} else
	{	$httpst = "http://";
	}

include( IPATH_INI."matching_config.ini" );


$cmptd = $pdhtml[ $htmlFreePageCode ];


$this_week = $webData->getScheDateArray();

$webData->getGirlBasicOrder();

# 新人全員
#$webData->getNewfaceList( $shop_data[ 'newface' ] );

$webData->getGirlDataList( "all" );
$allstar = $webData->getAllGirlOrder();

#$webData->getScheGirlList();
#$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIcon" ) );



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



$one_question = "";
$tmp_checked = Array();
$tmp_error = Array();
$answer_param = Array();
foreach ( $mq as $qnum => $onedat )
{	$def = Array();
	$answer_param[ $qnum ] = "";
	if ( $onedat[ 'select_mode' ] == "1" )
	{	$input_type = "radio";
		$input_name = "ans".$qnum;
		if ( isset( $_REQUEST[ 'ans'.$qnum ] ) )
		{	$def = Array( $_REQUEST[ 'ans'.$qnum ] );
		}
		
	} else if ( $onedat[ 'select_mode' ] == 2 )
	{	$input_type = "checkbox";
		$input_name = "ans".$qnum."[]";
		if ( isset( $_REQUEST[ 'ans'.$qnum ] ) )
		{	$def = $_REQUEST[ 'ans'.$qnum ];
		}
		
	}
	
	if ( $onedat[ 'list_type' ] == "1" )
	{	$answer_list = $onedat[ 'answer_list' ];
		
	} else if ( $onedat[ 'list_type' ] == "2" )
	{	# option
		$answer_list = Array();
		# play_idリスト化
		$pid_li = Array();
		foreach ( $onedat[ 'answer_list' ] as $answer_key => $onepid )
		{	$pid_li[] = $onepid;
		}
		# play_name取得＆play_id紐づけ
		$play_info = Array();
		$play_id_reverce = Array();
		$playName = Array();
		$clm = "play_id,play_name,play_code,order_number";
		$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG in (1,5)";
		$where .= "  AND  play_id in (".implode( "," , $pid_li ).")";
		$rtn = $mysql->select( $clm , "ShopPlayInfo" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$playName[ $data[ 'play_id' ] ] = $data[ 'play_name' ];
			$play_info[ $data[ 'play_id' ] ] = $data;
			$play_id_reverce[ $data[ 'play_code' ]."_".$data[ 'order_number' ] ] = $data[ 'play_id' ];
		}
		# listに突っ込む
		foreach ( $onedat[ 'answer_list' ] as $answer_key => $onepid )
		{	if ( isset( $playName[ $onepid ] ) )
			{	$answer_list[ $answer_key ] = $playName[ $onepid ];
			}
		}
		
	}
	
	$answer_repeats = "";
	if ( $onedat[ 'select_mode' ] == "1"  &&  $onedat[ 'blank_answer' ] == "1" )
	{	if ( Count( $def ) == 0  ||  $def[ 0 ] == "0" )
		{	$checked = " checked";
			$answer_param[ $qnum ] .= "0";
		} else
		{	$checked = "";
		}
		$input_tag = "<input type=\"".$input_type."\" name=\"".$input_name."\" value=\"0\"".$checked.">";
		$answer_name = "気にしない";
		$repl_bfr_ary = Array
		(	"0" => "%%%--input_tag--%%%"
		,	"1" => "%%%--answer_name--%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $input_tag		# "%%%--input_tag--%%%"
		,	"1" => $answer_name		# "%%%--answer_name--%%%"
		);
		$answer_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 3 ] );
	}
	$tmp_answer = Array();
	foreach ( $answer_list as $answer_key => $answer_name )
	{	if ( in_array( $answer_key , $def ) )
		{	$checked = " checked";
			$tmp_answer[] = $answer_name;
			
			if ( $onedat[ 'select_mode' ] == 2 )
			{	$answer_param[ $qnum ] .= "1";
			} else
			{	$answer_param[ $qnum ] = $answer_key;
			}
		} else
		{	$checked = "";
			if ( $onedat[ 'select_mode' ] == 2 )
			{	$answer_param[ $qnum ] .= "0";
			}
		}
		$input_tag = "<input type=\"".$input_type."\" name=\"".$input_name."\" value=\"".$answer_key."\"".$checked.">";
		
		$repl_bfr_ary = Array
		(	"0" => "%%%--input_tag--%%%"
		,	"1" => "%%%--answer_name--%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $input_tag		# "%%%--input_tag--%%%"
		,	"1" => $answer_name		# "%%%--answer_name--%%%"
		);
		$answer_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 3 ] );
	}
	
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--answer_repeats--%%%"
	,	"1" => "%%%--question_name--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $answer_repeats		# "%%%--answer_repeats--%%%"
	,	"1" => $onedat[ 'name' ]		# "%%%--question_name--%%%"
	);
	$one_question .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
	
	if ( isset( $_REQUEST[ 'matching_search' ] ) )
	{	if ( Count( $tmp_answer ) > 0 )
		{	$tmp_checked[] = Array( $onedat[ 'name' ] , $tmp_answer );
		} else if ( $onedat[ 'select_mode' ] == "1"  &&  $onedat[ 'blank_answer' ] == "1" )
		{	$tmp_checked[] = Array( $onedat[ 'name' ] , Array( "気にしない" ) );
		}
		
		if ( $onedat[ 'blank_answer' ] == "2"  &&  Count( $tmp_answer ) == "0" )
		{	$tmp_error[] = $onedat[ 'name' ]."の選択がされておりません。";
		}
		
	}
	
}
$repl_bfr_ary = Array
(	"0" => "%%%--one_question--%%%"
#,	"1" => "%%%----%%%"
#,	"2" => "%%%----%%%"
);
$repl_aft_ary = Array
(	"0" => $one_question		# "%%%--one_question--%%%"
#,	"1" => $		# "%%%----%%%"
#,	"2" => $		# "%%%----%%%"
);
$question_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 1 ] );


$if_error_exists = "";
$checked_list = "";
$result_cast_part = "";
if ( isset( $_REQUEST[ 'matching_search' ] ) )
{	if ( Count( $tmp_error ) > 0 )
	{	
		$error_msg_repeats = "";
		foreach ( $tmp_error as $one_error_msg )
		{	$repl_bfr_ary = Array
			(	"0" => "%%%--one_error_msg--%%%"
			);
			$repl_aft_ary = Array
			(	"0" => $one_error_msg		# "%%%--one_error_msg--%%%"
			);
			$error_msg_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 5 ] );
		}
		$repl_bfr_ary = Array
		(	"0" => "%%%--error_msg_repeats--%%%"
		#,	"1" => "%%%----%%%"
		#,	"2" => "%%%----%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $error_msg_repeats		# "%%%--error_msg_repeats--%%%"
		#,	"1" => $		# "%%%----%%%"
		#,	"2" => $		# "%%%----%%%"
		);
		$if_error_exists = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 4 ] );
		
	} else
	{	$answer_list_repeats = "";
		foreach ( $tmp_checked as $oneq )
		{	
			$repl_bfr_ary = Array
			(	"0" => "%%%--question_name--%%%"
			,	"1" => "%%%--answer_list--%%%"
			#,	"2" => "%%%----%%%"
			);
			$repl_aft_ary = Array
			(	"0" => $oneq[ 0 ]		# "%%%--error_msg_repeats--%%%"
			,	"1" => implode( "/" , $oneq[ 1 ] )		# "%%%--answer_list--%%%"
			#,	"2" => $		# "%%%----%%%"
			);
			$answer_list_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 7 ] );
			
		}
		
		$repl_bfr_ary = Array
		(	"0" => "%%%--answer_list_repeats--%%%"
		#,	"1" => "%%%----%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $answer_list_repeats		# "%%%--answer_list_repeats--%%%"
		#,	"1" => $		# "%%%----%%%"
		);
		$checked_list = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 6 ] );
		
		
		# matching_param
		$matching_param = Array();
		$clm = "GirlMatchingAnswer.girl_id as girl_id,";
		$clm .= "GirlMatchingAnswer.answer_1 as answer_1,GirlMatchingAnswer.answer_2 as answer_2,GirlMatchingAnswer.answer_3 as answer_3,";
		$clm .= "GirlMatchingAnswer.answer_4 as answer_4,GirlMatchingAnswer.answer_5 as answer_5,GirlMatchingAnswer.answer_6 as answer_6,";
		$clm .= "GirlMatchingAnswer.answer_7 as answer_7,GirlMatchingAnswer.answer_8 as answer_8,GirlMatchingAnswer.answer_9 as answer_9,";
		$clm .= "GirlMatchingAnswer.q_number as q_number";
		$tbl = "GirlMatchingAnswer,GirlDataBasic";
		$where = "GirlDataBasic.girl_id = GirlMatchingAnswer.girl_id  AND  GirlDataBasic.open_flag = 1  AND  GirlMatchingAnswer.EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , $tbl , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$matching_param[ $data[ 'girl_id' ] ][ $data[ 'q_number' ] ] = $data;
		}
		
		# girl_option_data
		if ( isset( $play_info ) )
		{	$girl_play_info = Array();
			
			$where = "GirlPlayInfo.girl_id = GirlDataBasic.girl_id";
			$where .= "  AND  GirlPlayInfo.EFFECTIVE_FLAG = 1";
			$where .= "  AND  GirlDataBasic.open_flag = 1";
			$where .= "  AND  GirlPlayInfo.option_flag = 1";
			$where .= "  AND  (";
			$i = 0;
			foreach ( $play_info as $onepid => $oneplay )
			{	if ( $i != 0 )
				{	$where .= " OR ";
				}
				$where .= "(GirlPlayInfo.play_code = ".$oneplay[ 'play_code' ]."  AND  GirlPlayInfo.order_number = ".$oneplay[ 'order_number' ].")";
				$i++;
			}
			$where .= ")";
			
			$clm = "GirlPlayInfo.girl_id as girl_id";
			$clm .= ",GirlPlayInfo.play_code as play_code";
			$clm .= ",GirlPlayInfo.order_number as order_number";
			
			$rtn = $mysql->select( $clm , "GirlPlayInfo,GirlDataBasic" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$girl_play_info[ $data[ 'girl_id' ] ][ $play_id_reverce[ $data[ 'play_code' ]."_".$data[ 'order_number' ] ] ] = $data[ 'girl_id' ];
			}
#			$play_id_reverce[ $data[ 'play_code' ]."_".$data[ 'order_number' ] ] = $data[ 'play_id' ];
			
			
		}
		
		include( IPATH_INI."match6.php" );
		
		$matching_check = Array();
		foreach ( $allstar as $oneid )
		{	if ( isset( $matching_param[ $oneid ] )  &&  $webData->girl_data[ $oneid ] )
			{	$matching_point = 0;
				foreach ( $mq as $qnum => $onedat )
				{	$tmp_check_key = "j";
					if ( $onedat[ 'select_mode' ] == "1" )
					{	if ( $_REQUEST[ 'ans'.$qnum ] == "0"  ||  $_REQUEST[ 'ans'.$qnum ] == $matching_param[ $oneid ][ $qnum ][ 'answer_1' ] )
						{	$matching_point += $onedat[ 'slope' ];
					#		echo "<!-- ".$matching_point." -->\n";
						}
					} else if ( $onedat[ 'select_mode' ] == "2" )
					{	foreach ( $onedat[ 'answer_list' ] as $anskey => $ans_val )
						{	if ( $onedat[ 'list_type' ] == "1" )
							{	$tmp_check_key .= $matching_param[ $oneid ][ $qnum ][ 'answer_'.$anskey ];
							} else if ( $onedat[ 'list_type' ] == "2" )
							{	# option
								if ( isset( $girl_play_info[ $oneid ][ $ans_val ] ) )
								{	$tmp_check_key .= "1";
								} else
								{	$tmp_check_key .= "0";
								}
							}
						}
						
						
						if ( Count( $onedat[ 'answer_list' ] ) == 4 )
						{	$tmp_check_key .= "00";
							$answer_param[ $qnum ] .= "00";
						} else if ( Count( $onedat[ 'answer_list' ] ) == 5 )
						{	$tmp_check_key .= "0";
							$answer_param[ $qnum ] .= "0";
						}
						
						$tmp_point = (int)( ( $onedat[ 'slope' ] * $match_list[ "i".$answer_param[ $qnum ] ][ $tmp_check_key ] ) / 100 );
						$matching_point += $tmp_point;
						
					#	echo "\n<!-- i".$answer_param[ $qnum ]."/".$tmp_check_key." -->\n";
					#	echo "<!-- ".$matching_point." -->\n";
					}
					
					
				}
				
				
				$matching_check[ (100 - $matching_point) ][] = $oneid;
				
			}
		}
		
		ksort( $matching_check );
		
		$cast_list = Array();
		foreach ( $matching_check as $point => $onelist )
		{	foreach ( $onelist as $oneid )
			{	$cast_list[] = Array( $oneid , (100 - $point) );
				if ( Count( $cast_list ) == 3 )
				{	
						break 2;
				}
			}
			
		}
		
		$one_girl_repeats = "";
		foreach ( $cast_list as $onecast )
		{	$gbdat = $webData->girl_data[ $onecast[ 0 ] ];
			$point = $onecast[ 1 ];
			
			if ( !isset( $gbdat[ 'icon' ] ) )
			{	$gbdat[ 'icon' ] = Array();
			}
			
			$girl_type_icon_list = "";
			if ( isset( $cmptd[ 10 ] ) )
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
						
						$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 10 ] );
						
						if ( $ic == $shop_data[ 'g_type_cnt' ] )
						{		break 1;
						}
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
			,	"12" => "%%%--girldat_catch_copy--%%%"
			,	"19" => "%%%--girl_type_icon_list--%%%"
			,	"89" => "%%%--girl_matching_point--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
			,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			,	 "3" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date_full--%%%"
			,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
			,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
			,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
			,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
			,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
			,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
			,	"12" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
			,	"19" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
			,	"89" => $point		# "%%%--girl_matching_point--%%%"
			);
			$one_girl_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
			
			
		}
		
		$temp_repl_bfr = Array
		(	 "0" => "%%%--one_girl_repeats--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $one_girl_repeats		# "%%%--one_girl_repeats--%%%"
		);
		$result_cast_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
		
	}
}


/*
 1:question_part
 2:one_question
 3:answer_repeats
 4:if_error_exists
 5:error_msg_repeats
 6:checked_list
 7:answer_list_repeats
 8:result_cast_part
 9:one_girl_repeats
10:girl_type_icon_list
*/


$mainpart_repl_bfr = Array
(	 "0" => "%%%--question_part--%%%"
,	 "1" => "%%%--if_error_exists--%%%"
,	 "2" => "%%%--checked_list--%%%"
,	 "3" => "%%%--result_cast_part--%%%"
#,	 "" => "%%%----%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $question_part
,	 "1" => $if_error_exists
,	 "2" => $checked_list
,	 "3" => $result_cast_part
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


######################################### 
include( "/drd/_temp/2/".$html_dtf_templete."_dtf/templete.php" );
?>