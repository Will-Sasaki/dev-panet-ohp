<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
$ok_ip_arr = Array
(	"110.50.110.249"
,	"203.143.96.51"
#,	""
);

if ( !in_array( $_SERVER[ 'REMOTE_ADDR' ] , $ok_ip_arr )  &&  ( !isset( $pfhtml[ $htmlFreePageCode ][ '2' ] )  ||  $pfhtml[ $htmlFreePageCode ][ '2' ] == ""  ||  $htmlFreePageCode == "top") )
{	#header( "Location: /");
	
}


$newface_chk = "";
$ranking_chk = "";

#if ( !isset( $webData->newface )  ||  Count( $webData->newface ) == 0 )
#{	$newface_chk = "no";
#	$newface_id_list = Array();
#} else
#{	$newface_id_list = $webData->newface;
#}

if ( !isset( $webData->free_rank )  ||  Count( $webData->free_rank ) == 0 )
{	$ranking_chk = "no";
} else
{	#$disp_rank = $webData->free_rank;
	foreach ( $webData->free_rank as $k => $v )
	{	$disp_rank[ $k ] = $v;
			break 1;
	}
}


$add_girls = Array();


$image_all = Array();
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  bri_open = 1";
$ext = " ORDER BY bri_order ASC";
$rtn = $mysql->select( "*" , "BannerRecommendImage" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$image_all[] = $data;
	if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $add_girls )  &&  !isset( $webData->girl_data[ $data[ 'girl_id' ] ] ) )
	{	$add_girls[] = $data[ 'girl_id' ];
	}
}


$cgp_list = Array();
if ( isset( $cmptd[ 4 ] )  &&  Trim( $cmptd[ 4 ] ) != ""  &&  isset( $cmptd[ 5 ] )  &&  Trim( $cmptd[ 5 ] ) != "" )
{	
	# コスチューム写メ
	$clm = "CostumeGirlPhoto.*,CostumeData.*,GirlDataBasic.name,GirlDataBasic.age,GirlDataBasic.photo_key";
	$tbl = "CostumeGirlPhoto ";
	$tbl .= " LEFT JOIN CostumeData ON CostumeGirlPhoto.cos_id = CostumeData.cos_id";
	$tbl .= " LEFT JOIN GirlDataBasic ON CostumeGirlPhoto.girl_id = GirlDataBasic.girl_id";
	$where = "CostumeGirlPhoto.EFFECTIVE_FLAG = 1  AND  CostumeGirlPhoto.shop_id = ".$shop_id;
	$where .= "  AND  CostumeGirlPhoto.cgp_open = 1";
	$where .= "  AND  CostumeData.cos_open = 1";
	$where .= "  AND  GirlDataBasic.open_flag = 1";
	$ext = " ORDER BY CostumeGirlPhoto.cgp_regist_time DESC  LIMIT 10";
	$rtn = $mysql->select( $clm , $tbl , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$cgp_list[] = $data;
	#	if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $add_girls )  &&  !isset( $webData->girl_data[ $data[ 'girl_id' ] ] ) )
	#	{	$add_girls[] = $data[ 'girl_id' ];
	#	}
	}
}


if ( $newface_chk == "no"  ||  $ranking_chk == "no"  ||  Count( $add_girls ) > 0 )
{	
	$sideMenu = new webDataGet( $shop_id );
	
	if ( $newface_chk == "no" )
	{	# 新人全員
		$sideMenu->getNewfaceList( $shop_data[ 'newface' ] , "list_only" );
		$newface_id_list = $sideMenu->newface;
	}
	
	if ( $ranking_chk == "no" )
	{	# ランキングデータ
		$sideMenu->getFreeRankingTop( "list_only" );
		foreach ( $sideMenu->free_rank as $onedat )
		{	$k = 0;
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( $onedat[ 'ranking_'.$i ] != ""  &&  !isset( $webData->girl_data[ $onedat[ 'ranking_'.$i ] ] ) )
				{	$add_girls[] = $onedat[ 'ranking_'.$i ];
				}
			}
		}
		$disp_rank = $sideMenu->free_rank;
		
	}
	
	if ( Count( $add_girls ) > 0 )
	{	
		$sideMenu->addGirlListSimple( $add_girls );
		
		# cast詳細データ取得
		$sideMenu->getGirlDataList();

		$sideMenu->addFullFromAllId();
		#$webData->girlFullDataConvert( Array( "DataPhoto","TypeIcon" ) );
		$sideMenu->girlFullDataConvert( Array( "TypeIcon" ) );
		
	}
	
	if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
	{
	#	echo "<!-- \n";
	#	var_dump( $sideMenu->girl_list );
	#	echo "\n -->\n";
	}
	
}



#include( "/drd/_temp/2/_temp/_sidebar.php" );
#$cmptd = explode( "*+**+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*+*" , $ContentsMainPart_temp );
$cmptd = $pdhtml[ '_temp' ];


$banner_recommend_part = "";
if ( isset( $cmptd[ 6 ] ) )
{	foreach ( $image_all as $onedat )
	{	if ( $onedat[ 'girl_id' ] == ""  ||  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] )  ||  isset( $sideMenu->girl_data[ $onedat[ 'girl_id' ] ] ) )
		{	$link_url = "";
			if ( $onedat[ 'bri_type' ] == "1"  &&  $onedat[ 'girl_id' ] != "" )
			{	if ( isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
				{	$onegirl = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				} else
				{	$onegirl = $sideMenu->girl_data[ $onedat[ 'girl_id' ] ];
				}
				$link_url = "/profile.html?girl=".$onegirl[ 'photo_key' ];
				#$link_url = "https://".$shop_data[ 'pc_url' ]."/profile.html?girl=".$onegirl[ 'photo_key' ];
			} else if ( $onedat[ 'bri_type' ] == "2"  &&  $onedat[ 'bri_link' ] != "" )
			{	$link_url = $onedat[ 'bri_link' ];
			}
			
			$timequery = Str_Replace( Array("-",":"," ") , Array("","","") , $onedat[ 'LAST_UPDATE_TIME' ] );
			
			$atag_st = "";
			$atag_ed = "";
			if ( $link_url != "" )
			{	$atag_target = "";
				if ( $onedat[ 'bri_target' ] == "2" )
				{	$atag_target = " target=\"_blank\" rel=\"nofollow noopener\" title=\"".$onedat[ 'bri_alt' ]."\"";
				}
				$atag_st = "<a href=\"".$link_url."\" class=\"pr_bn\"".$atag_target.">";
				$atag_ed = "</a>";
			}
			
			$repl_bfr_ary = Array
			(	"1" => "%%%--atag_st--%%%"
			,	"2" => "%%%--atag_ed--%%%"
			,	"3" => "%%%--img_url--%%%"
			,	"4" => "%%%--img_alt--%%%"
			#,	"5" => "%%%----%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $atag_st		# "%%%--atag_st--%%%"
			,	"2" => $atag_ed		# "%%%--atag_ed--%%%"
			,	"3" => "/images/bn/recommend/".$onedat[ 'bri_key' ]."_l.".$onedat[ 'bri_ext_l' ]."?".$timequery		# "%%%--img_url--%%%"
			,	"4" => $onedat[ 'bri_alt' ]		# "%%%--img_alt--%%%"
			);
			$banner_recommend_part .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 6 ] );
			
		}
	}
}

$girl_repeats_part = "";
#foreach ( $sideMenu->free_rank as $onedat )
foreach ( $disp_rank as $onedat )
{	$k = 0;
	for ( $i = 1;  $i <= 5;  $i++ )
	{	if ( isset( $webData->girl_data[ $onedat[ 'ranking_'.$i ] ] )  ||  isset( $sideMenu->girl_data[ $onedat[ 'ranking_'.$i ] ] ) )
		{	$k++;
			$oneid = $onedat[ 'ranking_'.$i ];
			$chk_gbdat = "";
			
			if ( isset( $webData->girl_data[ $oneid ] ) )
			{	$gbdat = $webData->girl_data[ $oneid ];
				if ( isset( $webData->girl_full[ $oneid ] ) )
				{	$gcdat = $webData->girl_full[ $oneid ];
				}
			} else if ( isset( $sideMenu->girl_data[ $oneid ] ) )
			{	$gbdat = $sideMenu->girl_data[ $oneid ];
				if ( isset( $sideMenu->girl_full[ $oneid ] ) )
				{	$gcdat = $sideMenu->girl_full[ $oneid ];
				}
			} else
			{	$chk_gbdat = "no";
			}
			
			if ( $chk_gbdat == ""  &&  isset( $gbdat[ 'photo_key' ] ) )
			{
				$girl_type_icon_list = "";
				if ( isset( $gbdat[ 'icon' ] ) )
				{	foreach ( $gbdat[ 'icon' ] as $oneiid )
					{	$icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/type_icon/sicon_".$oneiid.".png";
						if ( file_exists( $icon_fn ) )
						{	if ( isset( $webData->icon_name[ $oneiid ] ) )
							{	$tmp_typename = $webData->icon_name[ $oneiid ];
							} else
							{	$tmp_typename = "";
							}
								$girl_type_icon_list .= Trim( Str_Replace
								(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
								#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
								#	,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
								,	Array( $oneiid , $tmp_typename )
								,	$cmptd[ 3 ]
								) );
						}
					}
				}
				
				$onegirl_repl_bfr = Array
				(	 "0" => "%%%--girldat_prof_url--%%%"
				,	 "1" => "%%%--girldat_photo_s--%%%"
				,	 "2" => "%%%--girldat_name--%%%"
				,	 "3" => "%%%--ranking_number--%%%"
				,	 "4" => "%%%--girldat_age--%%%"
				,	 "5" => "%%%--girldat_size_tall--%%%"
				,	 "6" => "%%%--girldat_size_bust--%%%"
				,	 "7" => "%%%--girldat_size_cup--%%%"
				,	 "8" => "%%%--girldat_size_waist--%%%"
				,	 "9" => "%%%--girldat_size_hip--%%%"
				,	"10" => "%%%--girldat_catch_copy--%%%"
				,	"11" => "%%%--girl_type_icon_list--%%%"
				,	"12" => "%%%--girldat_message--%%%"
				,	"13" => "%%%--girldat_comment--%%%"
				,	"14" => "%%%--girldat_photo_l--%%%"
				);
				$onegirl_repl_aft = Array
				(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				,	 "1" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
				,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	 "3" => $k		# "%%%--ranking_number--%%%"
				,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
				,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
				,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
				,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
				,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
				,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
				,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
				,	"11" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
				,	"12" => $gbdat[ 'message' ]		# "%%%--girldat_message--%%%"
				,	"13" => $gbdat[ 'comment' ]		# "%%%--girldat_comment--%%%"
				,	"14" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
				);
				
				$girl_repeats_part .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 2 ] );
			}
		#	if ( $k == 3 )
			if ( $k == 5 )
			{		break 1;
			}
			
		}
	}
}
$mainpart_repl_bfr = Array
(	 "0" => "%%%--girl_repeats_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $girl_repeats_part
);

$SideRankingPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 1 ] );



# コスチューム着用写メ
$if_costume_photo_part = "";
if ( Count( $cgp_list ) > 0  &&  isset( $cmptd[ 4 ] )  &&  isset( $cmptd[ 5 ] ) )
{	$costume_girl_photo_list = "";
	
	foreach ( $cgp_list as $onedat )
	{	
		$photo_path = "/photo/".$onedat[ 'photo_key' ]."/".$onedat[ 'cgp_fn' ].".jpg";
		$path_base = "/drd/".$shop_data[ 'doc_root' ]."/www";
		if ( file_exists( $path_base.$photo_path ) )
		{	#$cgp_cnt++;
			
			$cgp_photo = $dual_domain_dir.$photo_path;
			
			$cgp_rt_m = (int)Substr( $onedat[ 'cgp_regist_time' ] , 5 , 2 );
			$cgp_rt_d = (int)Substr( $onedat[ 'cgp_regist_time' ] , 8 , 2 );
			$cgp_regist_date = $cgp_rt_m."/".$cgp_rt_d;
			
			
			$repl_bfr_ary = Array
			(	"0" => "%%%--cgp_photo--%%%"
			,	"1" => "%%%--cgp_regist_date--%%%"
			,	"2" => "%%%--cgp_comment--%%%"
			,	"3" => "%%%--costume_name--%%%"
			,	"4" => "%%%--costume_detail_url--%%%"
			,	"5" => "%%%--cgp_cast_name--%%%"
			,	"6" => "%%%--cgp_cast_age--%%%"
			,	"7" => "%%%--cgp_cast_prof_url--%%%"
			);
			$repl_aft_ary = Array
			(	"0" => $cgp_photo		# "%%%--cgp_photo--%%%"
			,	"1" => $cgp_regist_date		# "%%%--cgp_regist_date--%%%"
			,	"2" => $onedat[ 'cgp_comment' ]		# "%%%--cgp_comment--%%%"
			,	"3" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
			,	"4" => $dual_domain_dir."/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
			,	"5" => $onedat[ 'name' ]		# "%%%--cgp_cast_name--%%%"
			,	"6" => $onedat[ 'age' ]		# "%%%--cgp_cast_age--%%%"
			,	"7" => $dual_domain_dir."/profile.html?girl=".$onedat[ 'photo_key' ]		# "%%%--cgp_cast_prof_url--%%%"
			);
			$costume_girl_photo_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 5 ] );
			
		}
		
	}
	
	$if_costume_photo_part = Str_Replace( "%%%--costume_girl_photo_list--%%%" , $costume_girl_photo_list , $cmptd[ 4 ] );
	
}

$gtag_temp_inc = Array( 11,23 );


header("Content-Type:text/html;charset=shift_jis");
# design part
######################################### 
	echo $html_base_temp[ 'html_start' ];
if ( isset( $pfhtml[ '_temp' ][  '1' ] ) )
{	echo $pfhtml[ '_temp' ][ '1' ];
}
if ( isset( $testDomainMode )  &&  $testDomainMode == true )
{	echo "<meta name=\"robots\" content=\"noindex,nofollow\">\n";
}
	echo $html_base_temp[ 'head_meta' ];

if ( isset( $pfhtml[ $htmlFreePageCode ][ '1' ] ) )
{	echo $pfhtml[ $htmlFreePageCode ][ '1' ];
}
if ( !in_array( $shop_id , $gtag_temp_inc ) )
{
	include( "/drd/_com/google_analytics_pc.inc" );
}
	echo $html_base_temp[ 'head_common_end' ];

if ( isset( $pfhtml[ '_temp' ][  '2' ] ) )
{	echo $pfhtml[ '_temp' ][  '2' ];	# header
}
if ( isset( $ContentsBeforeMain ) )
{	echo $ContentsBeforeMain;
}

if ( isset( $pfhtml[ '_temp' ][  '3' ] ) )
{	echo $pfhtml[ '_temp' ][  '3' ];	# #main start
}
if ( isset( $ContentsMainPart ) )
{	echo $ContentsMainPart;
}

if ( isset( $pfhtml[ '_temp' ][  '4' ] ) )
{	echo $pfhtml[ '_temp' ][  '4' ];	# #main end
}
if ( isset( $pfhtml[ '_temp' ][  '5' ] ) )
{	echo $pfhtml[ '_temp' ][  '5' ];	# #sidebar start
}
	echo $banner_recommend_part;

if ( isset( $ContentsSideAdditional ) )
{	echo $ContentsSideAdditional;
}

if ( isset( $pfhtml[ '_temp' ][  '6' ] ) )
{	echo $pfhtml[ '_temp' ][  '6' ];	# movie
}
if ( isset( $pfhtml[ '_temp' ][  '7' ] ) )
{	echo $pfhtml[ '_temp' ][  '7' ];	# diary
}
	echo $SideRankingPart;

	echo $if_costume_photo_part;

if ( isset( $pfhtml[ '_temp' ][  '8' ] ) )
{	echo $pfhtml[ '_temp' ][  '8' ];	# mailmag
}
if ( isset( $pfhtml[ '_temp' ][  '9' ] ) )
{	echo $pfhtml[ '_temp' ][  '9' ];	# mobile
}
if ( isset( $pfhtml[ '_temp' ][ '10' ] ) )
{	echo $pfhtml[ '_temp' ][ '10' ];	# access
}
if ( isset( $pfhtml[ '_temp' ][ '11' ] ) )
{	echo $pfhtml[ '_temp' ][ '11' ];	# bn
}
if ( isset( $pfhtml[ '_temp' ][ '12' ] ) )
{	echo $pfhtml[ '_temp' ][ '12' ];	# #sidebar end
}

if ( isset( $ContentsAfterMain ) )
{	echo $ContentsAfterMain;
}

if ( isset( $pfhtml[ '_temp' ][ '13' ] ) )
{	echo $pfhtml[ '_temp' ][ '13' ];	# footer
}

	echo $html_base_temp[ 'html_end' ];
	# 全店舗共通エンド
include_once( "/drd/_com/webend.php" );
?>