<?php
/*
$mobileViewOKIP = Array
(	"110.50.110.249"
,	"110.50.110.253"
);
*/
$mobileViewOKIP = Array();
$mobileredirect = "";
$redirectmove = "";

$mobile_dir_m = Array( 2,6,7,20,3,4,5,23,24,25,26,27,28,29 );
#$sphone_top_php = Array( 2,3,4,5,6,7,8,9,10,12,13,14,15,16,17,18,19,20,23,24,25,26,27,28,29,30 );
#$url_all_html = Array( 19,20,3,4,2,6,7,8,9,15 );
#$url_all_html = Array( 2,3,4,5,6,7,8,9,10,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30 );

$responsive_design = Array();

	$responsive_design[] = "10";

	$responsive_design[] = "19";
	$responsive_design[] = "28";

	$responsive_design[] = "5";
	$responsive_design[] = "22";
	$responsive_design[] = "17";
	$responsive_design[] = "18";

	$responsive_design[] = "9";
	$responsive_design[] = "16";

	$responsive_design[] = "32";
	$responsive_design[] = "34";

	$responsive_design[] = "1";
	$responsive_design[] = "21";

$nowtime = (int)Date( "YmdHi" );
#if ( $shop_id == 9  &&  $nowtime >= 202312010000 )
#{
#}


$req_dom = explode( "." , $_SERVER[ 'SERVER_NAME' ] );

if ( 	$req_dom[ 0 ] != "p"
	&&  $req_dom[ 0 ] != "p-tokyo"
	&&  $req_dom[ 0 ] != "p-fukuoka"
	&&  $req_dom[ 0 ] != "p-fukuoka-mat"
	&&  $req_dom[ 0 ] != "p-happiness"
	&&  $req_dom[ 0 ] != "p-dream"
	&&  $req_dom[ 0 ] != "p-yoshiwara"
	&&  $req_dom[ 0 ] != "p-sapporo"
	&&  $req_dom[ 0 ] != "p-round2"
	&&  $req_dom[ 0 ] != "p-kumamoto"
	&&  $req_dom[ 0 ] != "p-mito"
	&&  $req_dom[ 0 ] != "kasukabe-annex"
	&&  $req_dom[ 0 ] != "tsite2"
	&&  SubStr( $req_dom[ 0 ] , 0 , 3 ) != "ft1"
	&&  SubStr( $req_dom[ 0 ] , 0 , 3 ) != "ft2"
	&&  SubStr( $req_dom[ 0 ] , 0 , 3 ) != "ft4"
	&&  SubStr( $req_dom[ 0 ] , 0 , 3 ) != "ft5"
	&&  SubStr( $req_dom[ 0 ] , 0 , 4 ) != "hdtu"
	&&  SubStr( $req_dom[ 0 ] , 0 , 4 ) != "v01t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v602t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v603t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v604t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v611t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v612t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v613t"
	&&  SubStr( $req_dom[ 0 ] , 0 , 5 ) != "v614t"
	&&  !isset( $autoLocationDisableFlag )
)
{	# p.はそのままでおｋ
	
	if ( !isset( $_SERVER[ 'HTTP_USER_AGENT' ] ) )
	{	$_SERVER[ 'HTTP_USER_AGENT' ] = "";
	}
	$ua = $_SERVER[ 'HTTP_USER_AGENT' ];
	// ドコモ
	if (preg_match('/^DoCoMo/', $ua)) {
		$mobileredirect = "mobile";
	// au
	} elseif (preg_match('/^KDDI-|^UP\.Browser/',$ua)) {
		$mobileredirect = "mobile";
	// SoftBank
	} elseif (preg_match('#^J-(PHONE|EMULATOR)/|^(Vodafone/|MOT(EMULATOR)?-[CV]|SoftBank/|[VS]emulator/)#', $ua)) {
		$mobileredirect = "mobile";
	// Willcom
	} elseif (preg_match('/(DDIPOCKET|WILLCOM);/', $ua)) {
		$mobileredirect = "mobile";
	// e-mobile
	} elseif (preg_match('#^(emobile|Huawei|IAC)/#', $ua)) {
		$mobileredirect = "mobile";
	// スマートフォン
	} elseif (preg_match('#\b(iP(hone|od);|Android )|dream|blackberry9500|blackberry9530|blackberry9520|blackberry9550|blackberry9800|CUPCAKE|webOS|incognito|webmate#', $ua)) {
		$mobileredirect = "sphone";
	// モバイル端末
	} elseif (preg_match('#(^Nokia\w+|^BlackBerry[0-9a-z]+/|^SAMSUNG\b|Opera Mini|Opera Mobi|PalmOS\b|Windows CE\b)#', $ua)) {
		$mobileredirect = "mobile";
	} elseif ( in_array( $_SERVER[ 'REMOTE_ADDR' ] , $mobileViewOKIP ) ) {
		$mobileredirect = "mobile";
	// PC	
	} else {
		$mobileredirect = "";
	}
	
	
	switch ( $sdir_arr[ 4 ] )
	{	
		case "common":
		case "campaign":
		case "pr":
			# pr内で処理。
				break 1;
		
		case "i":
		case "m":
			$redirectfromdev = "mb";
			if ( $mobileredirect == "sphone"  &&  !in_array( $shop_id , $responsive_design ) )
			{	# sp版に飛ばす
				$redirectmove = "sp";
			} else if ( $mobileredirect == "sphone"  &&  in_array( $shop_id , $responsive_design ) )
			{	# pc版に飛ばす レスポンシブ
				$redirectmove = "pc";
		#	} else if ( $mobileredirect == "" )
			} else
			{	# pc版に飛ばす
				$redirectmove = "pc";
			}
					break 1;
		
		case "sp":
			$redirectfromdev = "sp";
			if ( $mobileredirect == "mobile" )
			{	# mb版に飛ばす
				$redirectmove = "";
			} else if ( $mobileredirect == ""  ||  in_array( $shop_id , $responsive_design ) )
			{	# pc版に飛ばす
				$redirectmove = "pc";
			}
					break 1;
		
		default:
			$redirectfromdev = "pc";
			if ( $mobileredirect == "mobile" )
			{	# mb版に飛ばす
				$redirectmove = "";
			} else if ( $mobileredirect == "sphone"  &&  !in_array( $shop_id , $responsive_design ) )
			{	# sp版に飛ばす
				$redirectmove = "sp";
			}
					break 1;
		
	}
	
	
	if ( $redirectmove != "" )
	{	
		$bnsfn = basename( $_SERVER[ 'SCRIPT_FILENAME' ] );
		
		
		$qs_arr = Array();
		if ( isset( $_REQUEST ) )
		{	foreach ( $_REQUEST as $key => $val )
			{	if ( is_array( $val ) )
				{	foreach ( $val as $key2 => $val2 )
					{	$qs_arr[] = $key."[".$key2."]=".$val2;
					}
				} else
				{	$qs_arr[] = $key."=".$val;
				}
				
			}
			$qs_str = implode( "&" , $qs_arr );
		}
		
		if ( isset( $_REQUEST[ 'adv' ] ) )
		{	$adv = "adv=".$_REQUEST[ 'adv' ];
			$qs_str .= "&".$adv;
		} else
		{	$adv = $qs_str;
		}
		
		
		
		if ( $sdir_arr[ 4 ] == "index.php"  ||  $sdir_arr[ 4 ] == "" )
		{	# pc表紙
			$scriptfn = "/";
		} else if ( $bnsfn == "index.php"
					  &&  (  $sdir_arr[ 4 ] == "m"  ||  $sdir_arr[ 4 ] == "i"  ||  $sdir_arr[ 4 ] == "sp"  )
					  &&  (  $sdir_arr[ 5 ] == ""   ||  $sdir_arr[ 5 ] == "index.php"  ||  $sdir_arr[ 5 ] == "index.html" )
				  )
		{	$scriptfn = "/";
		} else if ( $bnsfn == "profile.php" )
		{	$scriptfn = "profile.php";
#		} else if ( $bnsfn == "index.php" )
#		{	#$scriptfn = $sdir_arr[ (Count($sdir_arr) - 2) ];
#			$scriptfn = $sdir_arr[ (Count($sdir_arr) - 2) ]."/".$sdir_arr[ (Count($sdir_arr) - 1) ];
		} else
		{	$scriptfn = "";
			for ( $ii = 4;  $ii < Count($sdir_arr);  $ii++ )
			{	$scriptfn .= $sdir_arr[ $ii ]."/";
				
			}
			$scriptfn = SubStr( $scriptfn , 0 , -1 );
			
			#$scriptfn = $bnsfn;
		}
		
		
		
		switch ( $scriptfn )
		{	case "profile.php":
				$redirectfn = $scriptfn."?".$qs_str;
				
					break 1;
			
			case "/":
				$redirectfn = "?".$qs_str;
				
					break 1;
			
			default:
				#$scriptfn = preg_replace( "/^i\//" , "" , $script_fn );
				#$scriptfn = preg_replace( "/^m\//" , "" , $script_fn );
				#$scriptfn = preg_replace( "/^sp\//" , "" , $script_fn );
				if ( $redirectfromdev == "mb" )
				{	$scriptfn = SubStr( $scriptfn , 2 );
				} else if ( $redirectfromdev == "sp" )
				{	$scriptfn = SubStr( $scriptfn , 3 );
				}
				
				$where = "shop_id = ".$shop_id;
				$where .= "  AND  ".$redirectfromdev."_path = '".$scriptfn."'";
				$where .= "  AND  EFFECTIVE_FLAG = 1";
				
				
				if ( $_SERVER[ 'REMOTE_ADDR' ] == "119.104.130.102" )
				{	
				#	echo $where;
				#	exit;
				}
				$ext = " ORDER BY page_name ASC  LIMIT 1";
				
				$rtn = $mysql->select( "*" , "ShopRedirectToPath" , $where , $ext );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	$autoRedirectToPath[ $redirectfromdev ][ "pc" ] = $data[ 'pc_path' ];
					$autoRedirectToPath[ $redirectfromdev ][ "mb" ] = $data[ 'mb_path' ];
					$autoRedirectToPath[ $redirectfromdev ][ "sp" ] = $data[ 'sp_path' ];
					if ( $_SERVER[ 'REMOTE_ADDR' ] == "119.104.130.102" )
					{	
			#			echo $autoRedirectToPath[ $redirectfromdev ][ "pc" ];
			#			exit;
					}
					
				}
				
				if ( isset( $autoRedirectToPath[ $redirectfromdev ][ $redirectmove ] ) )
				{	
					
					$redirectfn = $autoRedirectToPath[ $redirectfromdev ][ $redirectmove ]."?".$adv;
					
				} else
				{	#if ( $redirectmove == "sp"  &&  !in_array( $shop_id , $sphone_top_php )  &&  !in_array( $shop_id , $url_all_html ) )
					#{	$redirectfn = "top_smart.php?".$adv;
					#} else if ( in_array( $shop_id , $url_all_html ) )
					#{
						$redirectfn = "top.html?".$adv;
					#} else
					#{	$redirectfn = "top.php?".$adv;
					#}
				}
					break 1;
		}
		
		$redirecturl = "";
		switch ( $redirectmove )
		{	case "sp":
				$redirecturl = "/sp/".$redirectfn;
					break 1;
			
			case "mb":
				if ( in_array( $shop_id , $mobile_dir_m ) )
				{	$redirecturl = "/m/".$redirectfn;
				} else
				{	$redirecturl = "/i/".$redirectfn;
				}
					break 1;
			
			case "pc":
				$redirecturl = "/".$redirectfn;
					break 1;
			
		}
		
		if ( $redirecturl != ""  &&  isset( $uachk_proxy_pass ) )
		{	
			$redirecturl = $uachk_proxy_pass.$redirecturl;
		}
		
		
		if ( $redirecturl != "" )
		{	
			#if ( in_array( $shop_id , $url_all_html ) )
			#{
				$redirecturl = Str_Replace( ".php" , ".html" , $redirecturl );
			#}
			header( "Location: ".$redirecturl );
				exit;
		}
		
	}
}


?>