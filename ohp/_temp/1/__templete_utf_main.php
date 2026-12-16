<?php
/*
__templete_main


 */
### 
if ( isset( $pdhtml[ '_temp' ] ) )
{	$cmptt = $pdhtml[ '_temp' ];
}

# 311 女の子バナー
$banner_recommend_part = "";
if ( Count( $image_all ) > 0  &&  isset( $cmptt[ 0 ] ) )
{	if ( Count( $webData->girl_list ) > 0  &&  Count( $webData->girl_data ) == 0 )
	{	$webData->getGirlDataList();
	}
	
	foreach ( $image_all as $onedat )
	{	if ( $onedat[ 'girl_id' ] == ""  ||  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
		{	$link_url = "";
			if ( $onedat[ 'bri_type' ] == "1"  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
			{	$onegirl = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				$link_url = "/profile/".$onegirl[ 'photo_key' ]."/";
			} else if ( $onedat[ 'bri_type' ] == "2"  &&  $onedat[ 'bri_link' ] != "" )
			{	$link_url = $onedat[ 'bri_link' ];
			}
			
			$timequery = Str_Replace( Array("-",":"," ") , Array("","","") , $onedat[ 'LAST_UPDATE_TIME' ] );
			
			$onedat[ 'bri_alt' ] = mb_convert_encoding( $onedat[ 'bri_alt' ] , "UTF-8" , "SJIS" );
			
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
			,	"5" => "%%%--img_url_l--%%%"
			,	"6" => "%%%--img_url_s--%%%"
			#,	"7" => "%%%----%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $atag_st		# "%%%--atag_st--%%%"
			,	"2" => $atag_ed		# "%%%--atag_ed--%%%"
			,	"3" => "/images/bn/recommend/".$onedat[ 'bri_key' ]."_l.".$onedat[ 'bri_ext_l' ]."?".$timequery		# "%%%--img_url--%%%"
			,	"4" => $onedat[ 'bri_alt' ]		# "%%%--img_alt--%%%"
			,	"5" => "/images/bn/recommend/".$onedat[ 'bri_key' ]."_l.".$onedat[ 'bri_ext_l' ]."?".$timequery		# "%%%--img_url--%%%"
			,	"6" => "/images/bn/recommend/".$onedat[ 'bri_key' ]."_s.".$onedat[ 'bri_ext_s' ]."?".$timequery		# "%%%--img_url--%%%"
			);
			$banner_recommend_part .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , mb_convert_encoding( $cmptt[ 0 ] , "UTF-8" , "SJIS" ) );
			
		}
	}
	
}


# 321 sidepict
$sidepict_part = "";
$debug_txt = "";
if ( in_array( $shop_id , $sidepict_shop )  &&  isset( $spc_data )  &&  $spc_data[ 'spc_list' ] != ""  &&  isset( $cmptt[ 1 ] )  &&  isset( $cmptt[ 2 ] ) )
{	if ( Count( $webData->girl_list ) > 0  &&  Count( $webData->girl_data ) == 0 )
	{	$webData->getGirlDataList();
	}
	$sidepict_repeats = "";
	foreach ( explode( "," , $spc_data[ 'spc_list' ] ) as $spfid )
	{	if ( isset( $spf_data[ $spfid ] ) )
		{	$onespf = $spf_data[ $spfid ];
			if ( isset( $webData->girl_data[ $spf_data[ $spfid ][ 'girl_id' ] ] ) )
			{	$spfn = "/images/sidepict".$spf_data[ $spfid ][ 'spf_file' ];
				$debug_txt .= "/drd/".$shop_data[ 'doc_root' ]."/www".$spfn."\n";
				if ( file_exists( "/drd/".$shop_data[ 'doc_root' ]."/www".$spfn ) )
				{	$gbdat = $webData->girl_data[ $spf_data[ $spfid ][ 'girl_id' ] ];
					
					$repl_bfr_ary = Array
					(	 "1" => "%%%--sidepict_file_url--%%%"
					,	 "2" => "%%%--sidepict_file_comment--%%%"
					,	 "3" => "%%%--sidepict_file_datetime--%%%"
					,	 "4" => "%%%--sidepict_file_date--%%%"
					,	 "5" => "%%%--sidepict_file_time--%%%"
					,	"10" => "%%%--girldat_prof_url--%%%"
					,	"11" => "%%%--girldat_name--%%%"
					,	"12" => "%%%--girldat_age--%%%"
					,	"13" => "%%%--girldat_size_tall--%%%"
					,	"14" => "%%%--girldat_size_bust--%%%"
					,	"15" => "%%%--girldat_size_cup--%%%"
					,	"16" => "%%%--girldat_size_waist--%%%"
					,	"17" => "%%%--girldat_size_hip--%%%"
					,	"20" => "%%%--girldat_blog_url--%%%"
					);
					$repl_aft_ary = Array
					(	 "1" => $spfn		# "%%%--sidepict_file_url--%%%"
					,	 "2" => mb_convert_encoding( $onespf[ 'spf_comment' ] , "UTF-8" , "SJIS" )		# "%%%--sidepict_file_comment--%%%"
					,	 "3" => SubStr( Str_Replace( "-" , "/" , $onespf[ 'reg_time' ] ) , 5 , 11 )		# "%%%--sidepict_file_datetime--%%%"
					,	 "4" => SubStr( Str_Replace( "-" , "/" , $onespf[ 'reg_time' ] ) , 5 , 5 )		# "%%%--sidepict_file_date--%%%"
					,	 "5" => SubStr( $onespf[ 'reg_time' ] , 11 , 5 )		# "%%%--sidepict_file_time--%%%"
					,	"10" => "/profile/".$gbdat[ 'photo_key' ]."/"		# "%%%--girldat_prof_url--%%%"
					,	"11" => mb_convert_encoding( $gbdat[ 'name' ] , "UTF-8" , "SJIS" )		# "%%%--girldat_name--%%%"
					,	"12" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
					,	"13" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
					,	"14" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
					,	"15" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
					,	"16" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
					,	"17" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
					,	"20" => "/photodiary/".$gbdat[ 'photo_key' ]."/"		# "%%%--girldat_blog_url--%%%"
					);
					$sidepict_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , mb_convert_encoding( $cmptt[ 2 ] , "UTF-8" , "SJIS" ) );
				}
			}
		}
	}
	
	if ( $sidepict_repeats != "" )
	{	
		$repl_bfr_ary = Array
		(	 "1" => "%%%--sidepict_subtitle--%%%"
		,	 "2" => "%%%--sidepict_repeats--%%%"
		);
		$repl_aft_ary = Array
		(	 "1" => mb_convert_encoding( $spc_data[ 'spc_subtitle' ] , "UTF-8" , "SJIS" )		# "%%%--sidepict_subtitle--%%%"
		,	 "2" => $sidepict_repeats		# "%%%--sidepict_repeats--%%%"
		);
		$sidepict_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , mb_convert_encoding( $cmptt[ 1 ] , "UTF-8" , "SJIS" ) );
		#$sidepict_part .= "<!-- ".$debug_txt." -->\n";
	}
	
}






######################################### 
if ( isset( $timer_html )  &&  Count( $timer_html ) > 0 )
{	
	foreach ( $timer_html as $key => $val )
	{	$j = 100 + $key;
		$mainpart_repl_bfr[ $j ] = "%%%--timer_html_".$key."--%%%";
		$mainpart_repl_aft[ $j ] = mb_convert_encoding( $val , "UTF-8" , "SJIS" );
	}
}

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , mb_convert_encoding( $cmptd[ 0 ] , "UTF-8" , "SJIS" ) );

$temppart_repl_bfr = Array();
$temppart_repl_aft = Array();
foreach ( $pfhtml[ '_temp' ] as $key => $val )
{	$j = $key;
	$temppart_repl_bfr[ $j ] = "%%%--templete_".$key."--%%%";
	$temppart_repl_aft[ $j ] = mb_convert_encoding( $val , "UTF-8" , "SJIS" );
}
#if ( $banner_recommend_part != "" )
#{	
	$temppart_repl_bfr[ 311 ] = "%%%--banner_recommend--%%%";
	$temppart_repl_aft[ 311 ] = $banner_recommend_part;
	$temppart_repl_bfr[ 321 ] = "%%%--sidepict_part--%%%";
	$temppart_repl_aft[ 321 ] = $sidepict_part;
#}
if ( Count( $temppart_repl_bfr ) > 0 )
{	for ( $i = 0;  $i <= 1;  $i++ )
	{	$ContentsMainPart = Str_Replace( $temppart_repl_bfr , $temppart_repl_aft , $ContentsMainPart );
	}
}

if ( $htmlFreePageCode == "profile" )
{	if ( Count( $webData->sorg ) > 0 )
	{	$ContentsMainPart = $webData->replaceShopOriginalSelect( $ContentsMainPart , $girl_id );
	}
}

if ( isset( $testDomainMode )  &&  $testDomainMode == true )
{	
	$head_close_replace = "<meta name=\"robots\" content=\"noindex,nofollow\">\n</head>";
	$ContentsMainPart = Str_Replace( "</head>" , $head_close_replace , $ContentsMainPart );
	
}
######################################### 
mb_http_output( "UTF-8" );
header( "Content-Type: text/html; charset=UTF-8" );
echo $ContentsMainPart;
?>