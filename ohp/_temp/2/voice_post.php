<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
$cmptd = $pdhtml[ $htmlFreePageCode ];

# 出勤データ用
$this_week = $webData->getScheDateArray();

$prof_ok = "";
if ( isset( $_REQUEST[ 'girl' ] )  &&  preg_match( "/^[a-z0-9]{8}$/" , $_REQUEST[ 'girl' ] ) )
#if ( isset( $_REQUEST[ 'girl' ] ) )
{	
	# 表示用データにコンバートするcast
	$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl' ] ) );
	
	$webData->getGirlDataList();
	
	foreach ( $webData->girl_data as $oneid => $onedat )
	{	if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] == $shop_id )
		{	$prof_ok = 1;
				break 1;
		} else if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] != $shop_id )
		{		break 1;
		}
	}
}

if ( $prof_ok == "" )
{	header( "Location: voice.php" );
		exit;
}

# 表示用コンバート処理
$webData->girlFullDataConvert();

# 一人用データなので。
if ( Count( $webData->girl_fli ) == 1 )
{	$girl_id = $webData->girl_fli[ 0 ];
	
	# この人の出勤情報
	$weekSche = $webData->getWeekScheduleOne( $girl_id , $this_week );
	
}

# プレイ情報
$webData->getGirlPlayInfo( Array( $girl_id ) );

# クチコミ
$webData->getGirlImpression( $girl_id , 0 , 0  );


$gbdat = $webData->girl_data[ $girl_id ];
if ( isset( $webData->girl_full[ $girl_id ] ) )
{	$gcdat = $webData->girl_full[ $girl_id ];
}


$_REQUEST[ 'select_girl' ] = "";
$gimp = ryo36n::decode( $_REQUEST[ 'girl' ] );
$_REQUEST[ 'select_girl' ] = $_REQUEST[ 'girl' ];



$all_cnt = $webData->getGICount( $gimp );
#$webData->getGirlImpression( $gimp , $limitPerOnePage , $offset  );

$webData->addFullFromAllId();
$webData->girlFullDataConvert( Array( "TypeIcon" ) );


/*
$all_page = (int)($all_cnt / $limitPerOnePage);
if ( ($all_cnt % $limitPerOnePage) != 0 )
{	$all_page++;
}

if ( $all_cnt > ($offset + $limitPerOnePage) )
{	$next_page = $_REQUEST[ 'page_cnt' ] + 1;
}

if ( $_REQUEST[ 'page_cnt' ] != 0 )
{	$prev_page = $_REQUEST[ 'page_cnt' ] - 1;
}




$cast_list_options = "";
$cast_list_options .= '	<option value="all">全ての女の子</option>
';
foreach ( $allstar as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		$cast_list_options .= '	<option value="'.$gbdat[ 'photo_key' ].'">'.$gbdat[ 'name' ].'</option>
';
	}
}
*/



if ( isset( $_REQUEST[ 'entry_mode' ] ) )
{	if ( $_REQUEST[ 'entry_mode' ] == "exec"   )
	{	
		# ses_keyのチェック
		$where = "shop_id = ".$shop_id."  AND  ses_key = '".$_REQUEST[ 'ses_key' ]."'";
		
		$rtn = $mysql->select( "Count(*) as cnt" , "GirlImpression" , $where );
		$data = mysqli_fetch_assoc( $rtn );
		if ( $data[ 'cnt' ] == 0  &&  !isset( $_COOKIE[ 'v'.Str_Replace( "." , "" , $domain ).'' ] ) )
		{	
			
			# setcookie
			setcookie( 'v'.Str_Replace( "." , "" , $domain ) , Date('His') , Time()+(60*5) );
			
			$set = Array();
			$set[ 'shop_id' ] = $shop_id;
			$set[ 'girl_id' ] = ryo36n::decode( $_REQUEST[ 'girl' ] );
			$set[ 'girl_name' ] = TmpTextProcess( $gbdat[ 'name' ] );
			$set[ 'guest_name' ] = TmpTextProcess( $_REQUEST[ 'kuchikomi_user' ] );
			$set[ 'guest_id' ] = "''";
			$set[ 'guest_tel' ] = "''";
			$set[ 'guest_ip' ] = "'".$_SERVER[ 'REMOTE_ADDR' ]."'";
			$set[ 'guest_ua' ] = "'".$_SERVER[ 'HTTP_USER_AGENT' ]."'";
			$set[ 'ses_key' ] = "'".$_REQUEST[ 'ses_key' ]."'";
			$set[ 'impre_title' ] = TmpTextProcess( $_REQUEST[ 'kuchikomi_title' ] );
			$set[ 'impre_content' ] = TmpTextProcess( $_REQUEST[ 'kuchikomi_body' ] );
			$set[ 'impre_point' ] = $_REQUEST[ 'kuchikomi_rank' ];
			$set[ 'shop_comment' ] = "''";
			$set[ 'process_flag' ] = "1";
			$set[ 'contribution_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'last_process_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'EFFECTIVE_FLAG' ] = "1";
			$set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
			
			#$mysql->insert( "GirlImpression" , $set );
			include( "/drd/_temp/_logic/df_voice_post.php" );
		} else
		{	
			$_REQUEST[ 'entry_mode' ] = "double";
			if ( $data[ 'cnt' ] != 0 )
			{	# 二重投稿
				$errmsg = "二重投稿";
			} else
			{	# 時間制限
				$errmsg = "前回投稿からの即投稿";
			}
			
		}
		
	} else
	{
		
		$rev_error = Array();
		if ( Trim( $_REQUEST[ 'kuchikomi_user' ] ) == "" )
		{	$rev_error[] = "お名前の入力は必須です。";
		}
		if ( Trim( $_REQUEST[ 'kuchikomi_title' ] ) == "" )
		{	$rev_error[] = "タイトルを入力してください。。";
		}
		if ( Trim( $_REQUEST[ 'kuchikomi_body' ] ) == "" )
		{	$rev_error[] = "本文を入力してください。。";
		}
		
		if ( Count( $rev_error ) == 0 )
		{	unset( $rev_error );
		} else
		{	unset( $_REQUEST[ 'entry_mode' ] );
		}
	}
} else
{	
	
}


if ( !isset( $_REQUEST[ 'entry_mode' ] )  ||  !isset( $_REQUEST[ 'ses_key' ] ) )
{	# keyの発行
	$tmp_key = "";
	$ses_key = "";
	
	while ( $ses_key == "" )
	{	
		$tmp_key = "1".ryo62n::encode( Date( "Ymd" ) ).ryo62n::encode( "1".Date( "His" ) );
		
		$rtn = $mysql->select( "Count(*) as cnt" , "GirlImpression" , "shop_id = ".$shop_id."  AND  ses_key = '".$tmp_key."'" );
		$data = mysqli_fetch_assoc( $rtn );
		
		if ( $data[ 'cnt' ] == 0 )
		{	$ses_key = $tmp_key;
				break 1;
		}
		
	}
	
	$_REQUEST[ 'entry_mode' ] = "";
} else
{	$ses_key = $_REQUEST[ 'ses_key' ];
	
}

# ### icon /
	$girl_if_non_smoking = "";
	if ( $gbdat[ 'smoking' ] == "2"  &&  isset( $cmptd[ 7 ] ) )
	{	
		$girl_if_non_smoking = $cmptd[ 7 ];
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
			
			if ( isset( $cmptd[ 6 ] ) )
			{	$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 6 ] );
			}
			
			if ( $ic == $shop_data[ 'g_type_cnt' ] )
			{		break 1;
			}
		}
	}
# ### / icon


$form_error_message = "";

switch ( $_REQUEST[ 'entry_mode' ] )
{	
	case "double":
		$main_part = Str_Replace( "%%%--error_proc--%%%" , $errmsg , $cmptd[ 4 ] );
			break 1;
	
	
	case "wait":
		$main_part = $cmptd[ 5 ];
			break 1;
	
	
	case "exec":
		
		
		### 一括置換データ
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_prof_url--%%%"
		,	 "1" => "%%%--girldat_mini_photo--%%%"
		,	 "2" => "%%%--girldat_list_photo--%%%"
		,	 "3" => "%%%--girldat_name--%%%"
		,	 "4" => "%%%--girldat_age--%%%"
		,	 "5" => "%%%--girldat_size_tall--%%%"
		,	 "6" => "%%%--girldat_size_bust--%%%"
		,	 "7" => "%%%--girldat_size_cup--%%%"
		,	 "8" => "%%%--girldat_size_waist--%%%"
		,	 "9" => "%%%--girldat_size_hip--%%%"
		,	"10" => "%%%--girldat_catch_copy--%%%"
#		,	"10" => "%%%--girl_type_icon_list--%%%"
#		,	"11" => "%%%--girldat_next_sche_date--%%%"
#		,	"12" => "%%%--girldat_next_sche_time--%%%"
		,	"13" => "%%%--return_action_url--%%%"
		,	"14" => "%%%--form_action_url--%%%"
		,	"15" => "%%%--guest_name--%%%"
		,	"17" => "%%%--impre_title--%%%"
		,	"19" => "%%%--impre_point--%%%"
		,	"21" => "%%%--impre_content--%%%"
		,	"23" => "%%%--form_error_message--%%%"
#		,	"24" => "%%%--form_end_tags--%%%"
#		,	"25" => "%%%--back_end_tags--%%%"
		,	"32" => "%%%--girl_type_icon_list--%%%"
		,	"33" => "%%%--girl_if_non_smoking--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $gbdat[ 'photo_s' ]		# "%%%--girldat_mini_photo--%%%"
		,	 "2" => $gbdat[ 'photo_l' ]		# "%%%--girldat_list_photo--%%%"
		,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
#		,	"10" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
#		,	"11" => $scdate		# "%%%--girldat_next_sche_date--%%%"
#		,	"12" => $sctime		# "%%%--girldat_next_sche_time--%%%"
		,	"13" => "voice.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--return_action_url--%%%"
		,	"14" => "voice_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--form_action_url--%%%"
		,	"15" => $_REQUEST[ 'kuchikomi_user' ]		# "%%%--guest_name_st--%%%"
		,	"17" => $_REQUEST[ 'kuchikomi_title' ]		# "%%%--impre_title_st--%%%"
		,	"19" => $_REQUEST[ 'kuchikomi_rank' ]		# "%%%--impre_point_st--%%%"
		,	"21" => $_REQUEST[ 'kuchikomi_body' ]		# "%%%--impre_content_st--%%%"
		,	"23" => $form_error_message		# "%%%--form_error_message--%%%"
#		,	"24" => $form_end_tags		# "%%%--form_end_tags--%%%"
#		,	"25" => $back_end_tags		# "%%%--back_end_tags--%%%"
		,	"32" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"33" => $girl_if_non_smoking		# "%%%--girl_if_non_smoking--%%%"
		);
		
		$main_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
		
			break 1;
	
	case "conf":
		
		$form_end_tags = "\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"entry_mode\" value=\"exec\">\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_user\" value=\"".$_REQUEST[ 'kuchikomi_user' ]."\">\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_title\" value=\"".$_REQUEST[ 'kuchikomi_title' ]."\">\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_rank\" value=\"".$_REQUEST[ 'kuchikomi_rank' ]."\">\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_body\" value=\"".$_REQUEST[ 'kuchikomi_body' ]."\">\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"ses_key\" value=\"".$ses_key."\">\n";
		$form_end_tags .= "</form>";
		
		
		$back_end_tags = "\n";
		$back_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_user\" value=\"".$_REQUEST[ 'kuchikomi_user' ]."\">\n";
		$back_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_title\" value=\"".$_REQUEST[ 'kuchikomi_title' ]."\">\n";
		$back_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_rank\" value=\"".$_REQUEST[ 'kuchikomi_rank' ]."\">\n";
		$back_end_tags .= "<input type=\"hidden\" name=\"kuchikomi_body\" value=\"".$_REQUEST[ 'kuchikomi_body' ]."\">\n";
		$back_end_tags .= "<input type=\"hidden\" name=\"ses_key\" value=\"".$ses_key."\">\n";
		$back_end_tags .= "</form>";
		
		
		### 一括置換データ
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_prof_url--%%%"
		,	 "1" => "%%%--girldat_mini_photo--%%%"
		,	 "2" => "%%%--girldat_list_photo--%%%"
		,	 "3" => "%%%--girldat_name--%%%"
		,	 "4" => "%%%--girldat_age--%%%"
		,	 "5" => "%%%--girldat_size_tall--%%%"
		,	 "6" => "%%%--girldat_size_bust--%%%"
		,	 "7" => "%%%--girldat_size_cup--%%%"
		,	 "8" => "%%%--girldat_size_waist--%%%"
		,	 "9" => "%%%--girldat_size_hip--%%%"
		,	"10" => "%%%--girldat_catch_copy--%%%"
#		,	"10" => "%%%--girl_type_icon_list--%%%"
#		,	"11" => "%%%--girldat_next_sche_date--%%%"
#		,	"12" => "%%%--girldat_next_sche_time--%%%"
		,	"13" => "%%%--return_action_url--%%%"
		,	"14" => "%%%--form_action_url--%%%"
		,	"15" => "%%%--guest_name--%%%"
		,	"17" => "%%%--impre_title--%%%"
		,	"19" => "%%%--impre_point--%%%"
		,	"21" => "%%%--impre_content--%%%"
		,	"23" => "%%%--form_error_message--%%%"
		,	"24" => "%%%--form_end_tags--%%%"
		,	"25" => "%%%--back_end_tags--%%%"
		,	"32" => "%%%--girl_type_icon_list--%%%"
		,	"33" => "%%%--girl_if_non_smoking--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $gbdat[ 'photo_s' ]		# "%%%--girldat_mini_photo--%%%"
		,	 "2" => $gbdat[ 'photo_l' ]		# "%%%--girldat_list_photo--%%%"
		,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
#		,	"10" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
#		,	"11" => $scdate		# "%%%--girldat_next_sche_date--%%%"
#		,	"12" => $sctime		# "%%%--girldat_next_sche_time--%%%"
		,	"13" => "voice.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--return_action_url--%%%"
		,	"14" => "voice_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--form_action_url--%%%"
		,	"15" => $_REQUEST[ 'kuchikomi_user' ]		# "%%%--guest_name_st--%%%"
		,	"17" => $_REQUEST[ 'kuchikomi_title' ]		# "%%%--impre_title_st--%%%"
		,	"19" => $_REQUEST[ 'kuchikomi_rank' ]		# "%%%--impre_point_st--%%%"
		,	"21" => $_REQUEST[ 'kuchikomi_body' ]		# "%%%--impre_content_st--%%%"
		,	"23" => $form_error_message		# "%%%--form_error_message--%%%"
		,	"24" => $form_end_tags		# "%%%--form_end_tags--%%%"
		,	"25" => $back_end_tags		# "%%%--back_end_tags--%%%"
		,	"32" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"33" => $girl_if_non_smoking		# "%%%--girl_if_non_smoking--%%%"
		);
		
		$main_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
		
			break 1;
	
	default:
		
		if ( !isset( $_REQUEST[ 'kuchikomi_user' ] ) )
		{	$_REQUEST[ 'kuchikomi_user' ] = "";
		}
		$guest_name_st = "<input type=\"text\" name=\"kuchikomi_user\" value=\"".$_REQUEST[ 'kuchikomi_user' ]."\"";
		$guest_name_ed = " />";
		
		if ( !isset( $_REQUEST[ 'kuchikomi_title' ] ) )
		{	$_REQUEST[ 'kuchikomi_title' ] = "";
		}
		$impre_title_st = "<input type=\"text\" name=\"kuchikomi_title\" value=\"".$_REQUEST[ 'kuchikomi_title' ]."\"";
		$impre_title_ed = " />";
		
		if ( !isset( $_REQUEST[ 'kuchikomi_rank' ] ) )
		{	$_REQUEST[ 'kuchikomi_rank' ] = 5;
		}
		$impre_point_st = "<select name=\"kuchikomi_rank\"";
		$impre_point_ed = ">\n";
		for ( $i = 5;  $i > 0; $i-- )
		{	$impre_point_ed .= "\t<option value=\"".$i."\"";
			if ( $i == $_REQUEST[ 'kuchikomi_rank' ] )
			{	$impre_point_ed .= " selected";
			}
			$impre_point_ed .= ">";
			for ( $j = 0;  $j < $i;  $j++ )
			{	$impre_point_ed .= "★";
			}
			$impre_point_ed .= "</option>\n";
		}
		$impre_point_ed .= "</select>";
		
		if ( !isset( $_REQUEST[ 'kuchikomi_body' ] ) )
		{	$_REQUEST[ 'kuchikomi_body' ] = "";
		}
		$impre_content_st = "<textarea name=\"kuchikomi_body\"";
		$impre_content_ed = ">".$_REQUEST[ 'kuchikomi_body' ]."</textarea>\n";
		
		if ( isset( $rev_error )  &&  Count( $rev_error ) > 0 )
		{	$form_error_message = implode( "<br />\n" , $rev_error );
		} else
		{	$form_error_message = "";
		}
		
		$form_end_tags = "\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"entry_mode\" value=\"conf\">\n";
		$form_end_tags .= "<input type=\"hidden\" name=\"ses_key\" value=\"".$ses_key."\">\n";
		$form_end_tags .= "</form>";
		
		
		### 一括置換データ
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_prof_url--%%%"
		,	 "1" => "%%%--girldat_mini_photo--%%%"
		,	 "2" => "%%%--girldat_list_photo--%%%"
		,	 "3" => "%%%--girldat_name--%%%"
		,	 "4" => "%%%--girldat_age--%%%"
		,	 "5" => "%%%--girldat_size_tall--%%%"
		,	 "6" => "%%%--girldat_size_bust--%%%"
		,	 "7" => "%%%--girldat_size_cup--%%%"
		,	 "8" => "%%%--girldat_size_waist--%%%"
		,	 "9" => "%%%--girldat_size_hip--%%%"
		,	"10" => "%%%--girldat_catch_copy--%%%"
#		,	"10" => "%%%--girl_type_icon_list--%%%"
#		,	"11" => "%%%--girldat_next_sche_date--%%%"
#		,	"12" => "%%%--girldat_next_sche_time--%%%"
		,	"13" => "%%%--return_action_url--%%%"
		,	"14" => "%%%--form_action_url--%%%"
		,	"15" => "%%%--guest_name_st--%%%"
		,	"16" => "%%%--guest_name_ed--%%%"
		,	"17" => "%%%--impre_title_st--%%%"
		,	"18" => "%%%--impre_title_ed--%%%"
		,	"19" => "%%%--impre_point_st--%%%"
		,	"20" => "%%%--impre_point_ed--%%%"
		,	"21" => "%%%--impre_content_st--%%%"
		,	"22" => "%%%--impre_content_ed--%%%"
		,	"23" => "%%%--form_error_message--%%%"
		,	"24" => "%%%--form_end_tags--%%%"
		,	"32" => "%%%--girl_type_icon_list--%%%"
		,	"33" => "%%%--girl_if_non_smoking--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $gbdat[ 'photo_s' ]		# "%%%--girldat_mini_photo--%%%"
		,	 "2" => $gbdat[ 'photo_l' ]		# "%%%--girldat_list_photo--%%%"
		,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
#		,	"10" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
#		,	"11" => $scdate		# "%%%--girldat_next_sche_date--%%%"
#		,	"12" => $sctime		# "%%%--girldat_next_sche_time--%%%"
		,	"13" => "voice.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--return_action_url--%%%"
		,	"14" => "voice_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--form_action_url--%%%"
		,	"15" => $guest_name_st		# "%%%--guest_name_st--%%%"
		,	"16" => $guest_name_ed		# "%%%--guest_name_ed--%%%"
		,	"17" => $impre_title_st		# "%%%--impre_title_st--%%%"
		,	"18" => $impre_title_ed		# "%%%--impre_title_ed--%%%"
		,	"19" => $impre_point_st		# "%%%--impre_point_st--%%%"
		,	"20" => $impre_point_ed		# "%%%--impre_point_ed--%%%"
		,	"21" => $impre_content_st		# "%%%--impre_content_st--%%%"
		,	"22" => $impre_content_ed		# "%%%--impre_content_ed--%%%"
		,	"23" => $form_error_message		# "%%%--form_error_message--%%%"
		,	"24" => $form_end_tags		# "%%%--form_end_tags--%%%"
		,	"32" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"33" => $girl_if_non_smoking		# "%%%--girl_if_non_smoking--%%%"
		);
		
		$main_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
		
		
		
		
			break 1;
	
}





$mainpart_repl_bfr = Array
(	"0" => "%%%--main_part--%%%"
#,	"1" => "%%%--voice_list_repeats--%%%"
#,	"2" => "%%%--pager_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	"0" => $main_part		# "%%%--main_part--%%%"
#,	"1" => $voice_list_repeats		# "%%%--voice_list_repeats--%%%"
#,	"2" => $pager_part		# "%%%--pager_part--%%%"
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/_dtf/templete.php" );
?>