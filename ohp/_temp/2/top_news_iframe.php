<?php
# デザインテンプレート
	# テンプレート取得
	$clm = "sys_page,place_num,html_code,page_type";
	
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  sys_page = 'top'";
	$where .= "  AND  place_num = 1";
	$where .= "  AND  page_type = 5";
	$where .= "  AND  device = 1";
	$where .= "  AND  temp_num = ".$shop_data[ 'temp_num' ];
	
	$rtn = $mysql->select( $clm , "PageFreeHtml" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$pdhtml[ $data[ 'sys_page' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
	}

	$clm = "sys_page,place_num,html_code,page_type";
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  sys_page in ('_temp','top')";
	$where .= "  AND  page_type != 5";
	$where .= "  AND  device = 1";
	$where .= "  AND  temp_num = ".$shop_data[ 'temp_num' ];
	
	$rtn = $mysql->select( $clm , "PageFreeHtml" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$pfhtml[ $data[ 'sys_page' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
	}


# 速報データ
$webData->getRealTimeNews( 1 );


# cast詳細データ取得
$webData->getGirlDataList();

# 速報のデータのhtml化
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	$rtNews = $webData->rtn_data[ 0 ];
}


##################################################
# 写真データ s/l のみ
##################################################
$photo_sl = Array();
$nowdate = Date( "Ymd" );
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  shop_id = ".$shop_id;
$where .= "  AND  limit_date_st <= ".$nowdate;
$where .= "  AND  limit_date_ed >= ".$nowdate;
$rtn = $mysql->select( "*" , "GirlPhotoLimited" , $where , " ORDER BY priority DESC" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$fn_s = "b".$data[ 'priority' ]."_".$data[ 'photos' ].".jpg";
	$fn_l = "b".$data[ 'priority' ]."_".$data[ 'photol' ].".jpg";
	$photo_sl[ $data[ 'girl_id' ] ] = Array( "s" => $fn_s , "l" => $fn_l );
}

$dirb = "/drd/".$shop_data[ 'doc_root' ]."/www";
$nophoto = Array
(	"n" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg"
,	"s" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg"
,	"l" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_l.jpg"
);
$pldat = Array();

foreach ( $webData->girl_data as $oneid => $onedat )
{	
	$pdir = "/photo/".$onedat[ 'photo_key' ]."/";
	if ( isset( $photo_sl[ $oneid ] ) )
	{	
		if ( file_exists( $dirb.$pdir.$photo_sl[ $oneid ][ 's' ] ) )
		{	$pldat[ $oneid ][ 's' ] = $dual_domain_dir.$pdir.$photo_sl[ $oneid ][ 's' ];
		} else
		{	$pldat[ $oneid ][ 's' ] = $nophoto[ 's' ];
		}
		
		if ( file_exists( $dirb.$pdir.$photo_sl[ $oneid ][ 'l' ] ) )
		{	$pldat[ $oneid ][ 'l' ] = $dual_domain_dir.$pdir.$photo_sl[ $oneid ][ 'l' ];
		} else
		{	$pldat[ $oneid ][ 'l' ] = $nophoto[ 'l' ];
		}
		
	} else
	{	
		$tmp_s = $pdir.$onedat[ 'photo_key' ]."_s.jpg";
		if ( file_exists( $dirb.$tmp_s ) )
		{	$pldat[ $oneid ][ 's' ] = $dual_domain_dir.$tmp_s;
		} else
		{	$pldat[ $oneid ][ 's' ] = $nophoto[ 's' ];
		}
		$tmp_l = $pdir.$onedat[ 'photo_key' ]."_l.jpg";
		
		if ( file_exists( $dirb.$tmp_l ) )
		{	$pldat[ $oneid ][ 'l' ] = $dual_domain_dir.$tmp_l;
		} else
		{	$pldat[ $oneid ][ 'l' ] = $nophoto[ 'l' ];
		}
		
	}
	
}
##################################################


##########
# デザインメイン部分作成


#$cmptd = $pdhtml[ $htmlFreePageCode ];
$cmptd = $pdhtml[ "top" ];


$news_part = "";
if ( isset( $rtNews ) )
{	if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ] )   )
	{	# 一人目がいたら
		$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
		
		#$photo_path = $gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_key' ]."_l.jpg";
		#$photo_full = $photo_fp_base.$photo_path;
		#if ( file_exists( $photo_full ) )
		#{	$tmp_photo = $photo_url_base.$photo_path;
		#} else
		#{	$tmp_photo = "/com/temp2/img/nophoto_l.jpg";
		#}
		$tmp_photo = $pldat[ $rtNews[ 'girl1' ] ][ 'l' ];
		
		$girldat_prof_photo_link .= "<a href=\"/profile.html?girl=".$gbdat[ 'photo_key' ]."\" target=\"_blank\" rel=\"noopener\">";
		$girldat_prof_photo_link .= "<img src=\"".$tmp_photo."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
		$girldat_prof_photo_link .= "</a>";
	} else
	{	$girldat_prof_photo_link = "<img src=\"/com/temp2/img/nophoto_l.jpg\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
	}
	
	$gid_list = Array();
	$gp_repl_bfr = Array();
	$gp_repl_aft = Array();
	
	for ( $i = 1;  $i <= 9;  $i++ )
	{	$rtk = "girl".$i;
		if ( isset( $rtNews[ $rtk ] ) )
		{	$rtg = $rtNews[ $rtk ];
			if ( $rtg != ""  &&  $rtg != 0  &&  isset( $webData->girl_data[ $rtg ] ) )
			{	if ( !in_array( $rtg , $gid_list ) )
				{	$gid_list[] = $rtg;
					
					$onedat = $webData->girl_data[ $rtg ];
					
					$tmp_fp = $pldat[ $rtg ][ 'l' ];
					$make_fp = $dual_domain_dir."/photo/".$onedat[ 'photo_key' ]."/".$onedat[ 'photo_key' ]."_l.jpg";
					if ( ($tmp_fp != $nophoto[ 'l' ])  &&  ($tmp_fp != $make_fp) )
					{	$gp_repl_bfr[] = $make_fp;
						$gp_repl_aft[] = $tmp_fp;
					}
					
				}
			}
		}
	}
	if ( Count( $gp_repl_bfr ) > 0 )
	{	$rtNews[ 'html' ] = Str_Replace( $gp_repl_bfr , $gp_repl_aft , $rtNews[ 'html' ] );
	}
	
	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$rtNews[ 'html' ] = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $rtNews[ 'html' ] );
		
		#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
		#{	var_dump( $shop_data[ 'pc_url' ] );
		#}
		
	} else
	{	
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => "%%%--news_title--%%%"
	,	 "2" => "%%%--news_uptime--%%%"
	,	 "3" => "%%%--news_contents--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $girldat_prof_photo_link		# "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => $rtNews[ 'news_title' ]		# "%%%--news_title--%%%"
	,	 "2" => Str_Replace( "-" , "/" , SubStr( $rtNews[ 'news_uptime' ] , 0 , 16 ) )		# "%%%--news_uptime--%%%"
	,	 "3" => $rtNews[ 'html' ]		# "%%%--news_contents--%%%"
	);
	
	$news_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	
}



$ContentsMainPart = $pfhtml[ $htmlFreePageCode ][ '3' ].Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );

$ContentsBeforeMain = $pfhtml[ $htmlFreePageCode ][ '2' ];

header("Content-Type:text/html;charset=shift_jis");
# design part
######################################### 
	echo $html_base_temp[ 'html_start' ];
#	echo $pfhtml[ '_temp' ][ '1' ];
#	echo Str_Replace( 'name="robots" content="index,follow"' , 'name="robots" content="noindex,nofollow"' , $html_base_temp[ 'head_meta' ] );
?>
	<meta name="robots" content="noindex,nofollow" />
	<style>img {height:auto !important;}</style>
<?php
#	echo $pfhtml[ $htmlFreePageCode ][ '1' ];
#	include( "/drd/_com/google_analytics_pc.inc" );
	echo $html_base_temp[ 'head_common_end' ];

#	echo $news_part;
	echo $rtNews[ 'html' ];

	echo $html_base_temp[ 'html_end' ];
	# 全店舗共通エンド
include_once( "/drd/_com/webend.php" );

######################################### 
#include( "/drd/_temp/2/_dtf/templete.php" );
?>
