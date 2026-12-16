<?php

/*
主に、女の子がからむ情報の取得や生計を行うﾔｰﾂ
*/

class groupDataGet
{	var $shop_id;
	
	var $girl_list;
	var $girl_data;
	var $girl_fli;
	var $girl_full;
	
	var $girl_order;
	
	var $rtn_data;
	var $rtn_html;
	
	var $event_data;
	
	var $newface;
	
	var $free_rank;
	
	var $impre;
	
	var $icon_name;
	
	var $ranking;
	
	var $schedule;
	var $sche_on;
	

	function __construct( $shop_id )
	{
		$this->shop_id = $shop_id;
		
		$this->girl_list = Array();
		$this->girl_data = Array();
		$this->girl_fli = Array();
		$this->girl_full = Array();
		
		$this->girl_order = Array();
		
		$this->rtn_data = Array();
		$this->rtn_html = Array();
		
		$this->event_data = Array();
		
		$this->newface = Array();
		
		$this->ranking = Array();
		
		$this->free_rank = Array();
		
		$this->impre = Array();
		
		$this->icon_name = Array();
		
		$this->schedule = Array();
		$this->sche_on = Array();
		
	}

	function getGidFromPhotoKey( $photo_key )
	{	global $mysql;
		
		$rtn = $mysql->select( "girl_id" , "girl_data_basic" , "photo_key = ".$photo_key );
		$data = mysqli_fetch_assoc( $rtn );
		$gid = $data[ 'girl_id' ];
		
			return $gid;
	}


	function getGirlBasicOrder( $mode = "standard" )
	{	global $mysql;
		
		$tmp_order = Array();
		if ( $mode == "standard" )
		{	$rtn = $mysql->select( "*" , "GirlShowOrder" , "shop_id = ".$this->shop_id );
			$data = mysqli_fetch_assoc( $rtn );
			#$this->girl_order = explode( "," , $data[ 'gs_order' ] );
			$tmp_order = explode( "," , $data[ 'gs_order' ] );
			$ext = " ORDER BY join_date ASC";
		} else
		{	if ( $mode == "cup" )
			{	$ext = " ORDER BY bcup DESC";
			} else if ( $mode == "age" )
			{	$ext = " ORDER BY age ASC";
			#} else if (  )
			#{	
			}
		}
		
		$ok_list = Array();
		$where = "shop_id = ".$this->shop_id."  AND  open_flag = 1";
		#$where .= "  AND  LAST_UPDATE_TIME >= '".SubStr( $data[ 'LAST_UPDATE_TIME' ] , 0 , 10 )."'";
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_order ) )
			{	#$this->girl_order[] = $data[ 'girl_id' ];
				$ok_list[] = $data[ 'girl_id' ];
			}
		}
		
		
		
		
		foreach ( $tmp_order as $oneid )
		{	if ( in_array( $oneid , $ok_list ) )
			{	$this->girl_order[] = $oneid;
			}
		}
		
		foreach ( $ok_list as $oneid )
		{	if ( !in_array( $oneid , $this->girl_order ) )
			{	$this->girl_order[] = $oneid;
			}
		}
		
		
		
		
	}


	function getGirlDataList( $mode = "choice" , $choice = Array() )
	{	global $mysql;
		
		$girl_info = Array();
		
		$where = "open_flag = 1";
		if ( $mode == "all" )
		{	$where .= "  AND  shop_id = ".$this->shop_id;
		} else if ( Count( $choice ) > 0 )
		{	$where .= "  AND  girl_id in (".implode( "," , $choice ).")";
		} else
		{	$where .= "  AND  girl_id in (".implode( "," , $this->girl_list ).")";
		}
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		if ( $mode == "all"  ||  Count( $this->girl_list ) > 0  ||  Count( $choice ) > 0 )
		{	$rtn = $mysql->select( "*" , "GirlDataBasic" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$this->girl_data[ $data[ 'girl_id' ] ] = $data;
				if ( $mode == "all"  ||  Count( $choice ) > 0 )
				{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
					{	$this->girl_list[] = $data[ 'girl_id' ];
					}
				}
			}
		}
			return $this->girl_data;
	}


	### 似たタイプを探す
	# 土浦ガールズｺﾚｸｼｮﾝで作成
	function searchNearGirlFromGirlID( $gid , $mode = "add" )
	{	global $mysql;
		
		$near_list = Array();
		$g_list = Array();
		
		if ( isset( $this->girl_data[ $gid ][ 'icon' ] )  &&  Count( $this->girl_data[ $gid ][ 'icon' ] ) > 0 )
		{	
			
#			$where = "shop_id = ".$this->shop_id;
#			$where .= "  AND  icode in (".implode( "," , $this->girl_data[ $gid ][ 'icon' ] ).")";
			
			$where = "GirlDataBasic.girl_id = GirlTypeIcon.girl_id";
			$where .= "  AND  GirlTypeIcon.icode in (".implode( "," , $this->girl_data[ $gid ][ 'icon' ] ).")";
			$where .= "  AND  GirlTypeIcon.ivalue = 1";
			$where .= "  AND  GirlDataBasic.open_flag = 1";
			$where .= "  AND  GirlDataBasic.shop_id = ".$this->shop_id;
			
			#echo $where."<hr />\n";
			
			$rtn = $mysql->select( "distinct(GirlTypeIcon.girl_id) as gid" , "GirlTypeIcon,GirlDataBasic" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( $data[ 'gid' ] != $gid )
				{	$near_list[] = $data[ 'gid' ];
				}
			}
			
		}
		
			return $near_list;
		
	}

	### 在籍一覧用
	# 東京の恋愛白書用で作成。
	function getGirlDataListSearch( $w_ary = Array() , $ext = "" )
	{	global $mysql;
		
		#$where = implode( "  AND  " , $w_ary );
		#$where .= "  AND  shop_id = ".$this->shop_id;
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  open_flag = 1";
		if ( Count( $w_ary ) > 0 )
		{	$where .= " AND ".implode( "  AND  " , $w_ary );
		}
		#echo $where."\n<hr />\n";
		$tmp_lary = Array();
		
		$rtn = $mysql->select( "*" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->girl_data[ $data[ 'girl_id' ] ] = $data;
	#			echo $data[ 'girl_id' ]."/".$data[ 'name' ]."/".$data[ 'bcup' ]."<br />\n";
			$tmp_lary[] = $data[ 'girl_id' ];
			if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
		}
		
	#		var_dump( $tmp_lary );
	#		echo "\n<hr />\n";
		
		if ( Count( $tmp_lary ) > 0 )
		{	if ( Count( $this->girl_order ) == 0 )
			{	$this->getGirlBasicOrder();
			}
			
			$tmp_order = Array();
			
			foreach ( $this->girl_order as $oneid )
			{	if ( in_array( $oneid , $tmp_lary ) )
				{	$tmp_order[] = $oneid;
				}
				
			}
			
	#		var_dump( $tmp_order );
	#		echo "\n<hr />\n";
				return $tmp_order;
		} else
		{		return Array();
			
		}
		
		
	}


	### 在籍一覧用
	# 土浦のハッピーマット用で作成。
	function getGirlDataListSort( $w_ary = Array() , $ext = "" )
	{	global $mysql;
		
		#$where = implode( "  AND  " , $w_ary );
		#$where .= "  AND  shop_id = ".$this->shop_id;
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  open_flag = 1";
		if ( Count( $w_ary ) > 0 )
		{	$where .= " AND ".implode( "  AND  " , $w_ary );
		}
		#echo $where."\n<hr />\n";
		$tmp_lary = Array();
		
		$rtn = $mysql->select( "*" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->girl_data[ $data[ 'girl_id' ] ] = $data;
	#			echo $data[ 'girl_id' ]."/".$data[ 'name' ]."/".$data[ 'bcup' ]."<br />\n";
			$tmp_lary[] = $data[ 'girl_id' ];
			if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
		}
		
	#		var_dump( $tmp_lary );
	#		echo "\n<hr />\n";
		
		if ( Count( $tmp_lary ) > 0 )
		{	
/*			if ( Count( $this->girl_order ) == 0 )
			{	$this->getGirlBasicOrder();
			}
			
			$tmp_order = Array();
			
			foreach ( $this->girl_order as $oneid )
			{	if ( in_array( $oneid , $tmp_lary ) )
				{	$tmp_order[] = $oneid;
				}
				
			}
			
	#		var_dump( $tmp_order );
*	#		echo "\n<hr />\n";
				return $tmp_order;
*/			
				return $tmp_lary;
		} else
		{		return Array();
			
		}
		
		
	}

	function getRealTimeNews( $limit )
	{	global $mysql;
		
		$news = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  news_uptime < ".Date( "YmdHis" );
		
		$ext = " ORDER BY news_uptime DESC LIMIT ".$limit;
		
		$rtn = $mysql->select( "*" , "ShopRealTimeNews" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->rtn_data[] = $data;
			
			for ( $i = 1;  $i < 10;  $i++ )
			{	if ( $data[ 'girl'.$i ] > 0  &&  !in_array( $data[ 'girl'.$i ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl'.$i ];
				}
			}
		}
		
		
	}


	# 新人期間内のリストを取り出して、listにない分は入れ込む
	function getNewfaceList( $puNewface )
	{	global $mysql;
		
		$newface = Array();
		
		$joindate = Date( "Y-m-d" , mkTime( 0,0,0, (int)Date('m') , ((int)Date('d') - $puNewface) , Date('Y') ) );
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  join_date >= '".$joindate."'";
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  open_flag = 1";
		
		$ext = " ORDER BY join_date DESC";
		
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
			$this->newface[] = $data[ 'girl_id' ];
		}
		
	}


	# ランキング情報を手に入れる
	# get_list  1:指名ランキング  2:ﾋﾟｯｸｱｯﾌﾟｶﾞｰﾙ
	function getRankingGirlList( $get_list = Array() )
	{	global $mysql;
		
		$where = "shop_id = ".$this->shop_id;
		if ( Count( $get_list ) > 0 )
		{	$where .= "  AND  order_number in (".implode( "," , $get_list ).")";
		}
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		
		$rtn = $mysql->select( "*" , "ShopFreeRanking" , $where , " ORDER BY order_number ASC" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->ranking[ $data[ 'order_number' ] ] = $data;
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( $data[ 'ranking_'.$i ] > 0  &&  !in_array( $data[ 'ranking_'.$i ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'ranking_'.$i ];
				}
			}
		}
		
		
	}

	# 必ず、getRealTimeNews→getGirlDataList→で実行する。
	function rtnConvertForPrint( $dev = "pc" )
	{	global $mysql;
		global $shop_data;
		global $photo_url_base;
		
		$rtn_list = Array();
		
		foreach ( $this->rtn_data as $key => $onedat )
		{	$body = $onedat[ 'news_content' ];
			$title = $onedat[ 'news_title' ];
			for ( $i = 1;  $i <= 9;  $i++ )
			{	if ( $onedat[ 'girl'.$i ] != 0  &&  isset( $this->girl_data[ $onedat[ 'girl'.$i ] ] ) )
				{	#$girl_data[ $data[ 'girl_id' ] ] = ;
					$data = $this->girl_data[ $onedat[ 'girl'.$i ] ];
					
					$tsdr = "/drd/".$shop_data[ 'doc_root' ]."/www/photo/";
					#$turl = "http://".$shop_all[ $shop_id ][ 'shop_domain' ]."/";
					#$turl = "./";
					$turl = $photo_url_base;
					
					if ( $dev == "pc" )
					{	$tpfp = $data[ 'photo_key' ]."/".$data[ 'photo_key' ]."_l.jpg";
						$img_width = "175";
					} else
					{	$tpfp = $data[ 'photo_key' ]."/".$data[ 'photo_key' ]."_s.jpg";
						$img_width = "100";
					}
					
					if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
					{	#print($tsdr.$tpfp);
						
					}
					
					
					if ( file_exists( $tsdr.$tpfp ) )
					{	$img_url = $turl.$tpfp;
					} else
					{	$img_url = "./images/nophoto_l.jpg";
					}
					
					if ( $dev != "pc" )
					{	$img_url = ".".$img_url;
					
						if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						{	#print($tsdr.$tpfp);
							
						}
					
					}
					
					
					
					$link_tag = "<a href=\"profile.php?girl=".$data[ 'photo_key' ]."\" target=\"_blank\">";
					$img_tag = "<img src=\"".$img_url."\" border=\"0\" width=\"".$img_width."\" />";
					
					
					if ( $i == 1 )
					{	$head_img = "(".$data[ 'name' ].")<br />".$link_tag.$img_tag."</a>";
						$this->rtn_data[ $key ][ 'head_img' ] = $img_url;
					}
					
					$body = Str_Replace( "%%--g_".$i."_pp--%%" , $link_tag.$img_tag."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_pn--%%" , $link_tag.$data[ 'name' ]."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_pa--%%" , $data[ 'age' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bt--%%" , $data[ 'tall' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bb--%%" , $data[ 'bust' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bc--%%" , $GLOBALS[ 'bustCup_list' ][ $data[ 'bcup' ] ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bw--%%" , $data[ 'waist' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bh--%%" , $data[ 'hip' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_cc--%%" , $data[ 'catch_copy' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_sc--%%" , $data[ 'comment' ] , $body );
					
					$title = Str_Replace( "%%--g_".$i."_pn--%%" , $data[ 'name' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_pa--%%" , $data[ 'age' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bt--%%" , $data[ 'tall' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bb--%%" , $data[ 'bust' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bc--%%" , $GLOBALS[ 'bustCup_list' ][ $data[ 'bcup' ] ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bw--%%" , $data[ 'waist' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bh--%%" , $data[ 'hip' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_cc--%%" , $data[ 'catch_copy' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_sc--%%" , $data[ 'comment' ] , $title );
					
					
					
					
				}
			}
			$this->rtn_data[ $key ][ 'html' ] = $body;
			$this->rtn_data[ $key ][ 'news_title' ] = $title;
			
		}
		
		
		
	}

	
	static function getScheDateArray()
	{	global $shop_data;
		
		$weekarr = Array();
		
		if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
		{	$offset = 0;
		} else if ( (int)Date('H') >= $shop_data[ 'time_c' ] )
		{	$offset = 0;
		} else
		{	$offset = -1;
		}
		
		for ( $i = $offset;  $i < ($offset + 7);  $i++ )
		{	$tmpdate = Date( "Y-m-d_w" , mktime( 0,0,0, (int)Date("m") , ((int)Date('d') +$i) , Date('Y') ) );
			$weekarr[] = explode( "_" , $tmpdate );
		}
		
		/*
		$holidays_url = sprintf(
				'http://www.google.com/calendar/feeds/%s/public/full-noattendees?start-min=%s&start-max=%s&max-results=%d&alt=json' ,
				'outid3el0qkcrsuf89fltf7a4qbacgt9@import.calendar.google.com' , // 'japanese@holiday.calendar.google.com' ,
				'2012-01-01' ,  // 取得開始日
				'2012-12-31' ,  // 取得終了日
				50			  // 最大取得数
				);
		if ( $results = file_get_contents($holidays_url) ) {
				$results = json_decode($results, true);
				$holidays = array();
				foreach ($results['feed']['entry'] as $val ) {
						$date  = $val['gd$when'][0]['startTime'];
						$title = $val['title']['$t'];
						$holidays[$date] = $title;
				}
				ksort($holidays);
		}		
		*/
		
			return $weekarr;
	}


	function getScheGirlList( $date = "today" )
	{	global $mysql;
		global $shop_data;
		
		if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
		{	$today = Date( "Y-m-d" );
		} else if ( (int)Date('H') >= $shop_data[ 'time_c' ] )
		{	$today = Date( "Y-m-d" );
		} else
		{	$today = Date( "Y-m-d" , mktime( 0,0,0, (int)Date("m") , ((int)Date('d') -1) , Date('Y') ) );
		}
		
		if ( $date == "today" )
		{	
			#if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
			#{	$date = Date( "Y-m-d" );
			#} else if ( (int)Date('H') >= $shop_data[ 'time_c' ] )
			#{	$date = Date( "Y-m-d" );
			#} else
			#{	$date = Date( "Y-m-d" , mktime( 0,0,0, (int)Date("m") , ((int)Date('d') -1) , Date('Y') ) );
			#}
			$date = $today;
		}
		
		$wd = Date( "w" , mktime( 0,0,0, SubStr($date,5,2) , SubStr($date,8,2) , SubStr($date,0,4) ) );
		
		$reg_list = Array();
		$sche_list = Array();
		$gid_li = Array();
		$sche_data = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date = '".$date."'"."  AND  EFFECTIVE_FLAG = 1";
		$ext = " ORDER BY st_h ASC , st_m ASC";
		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( $data[ 'off_flag' ] == 1 )
			{	$reg_list[ $data[ 'girl_id' ] ] = "no";
			} else
			{	$reg_list[ $data[ 'girl_id' ] ] = "yes";
				if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl_id' ];
				}
				$sche_list[ Str_pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) ][] = $data[ 'girl_id' ];
				$gid_li[] = $data[ 'girl_id' ];
				$sche_data[ $data[ 'girl_id' ] ] = $data;
			}
		}
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  weekday = ".$wd;
		$where .= "  AND  EFFECTIVE_FLAG = 1"."  AND  EFFECTIVE_FLAG = 1";
		$ext = " ORDER BY st_h ASC , st_m ASC";
		$rtn = $mysql->select( "*" , "ScheduleFixed" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( !isset( $reg_list[ $data[ 'girl_id' ] ] ) )
			{	$sche_list[ Str_pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) ][] = $data[ 'girl_id' ];
				$gid_li[] = $data[ 'girl_id' ];
				$sche_data[ $data[ 'girl_id' ] ] = $data;
				if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl_id' ];
				}
			}
		}
		
		$this->schedule = $sche_data;
		
		if ( Count( $this->girl_order ) == 0 )
		{	$this->getGirlBasicOrder();
		}
					#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
					#{	echo $shop_data[ 'time_o' ]."<br />\n";
					#}
		
				
		# $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249"
		if ( $date == $today )
		{	
			
			$nowh = (int)Date( 'H' );
			$nowm = (int)Date( 'i' );
			
			# 今が営業中かどうか
			# 日の出営業は7時から計算
			if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
			{	# 店舗型
				$close = "24";
				if ( $shop_data[ 'time_o' ] == 77 )
				{	if ( $nowh >= 7 )
					{	$servicein = "in";
					} else
					{	$servicein = "no";
					}
				} else
				{	if ( $nowh >= $shop_data[ 'time_o' ] )
					{	$servicein = "in";
					} else
					{	$servicein = "no";
					}
				}
			} else
			{	# デリ
				$close = $shop_data[ 'time_c' ];
				if ( $shop_data[ 'time_o' ] == $shop_data[ 'time_c' ] )
				{	# 24時間営業
					$servicein = "in";
				} else
				{	if ( $nowh > $shop_data[ 'time_c' ]  &&  $nowh < $shop_data[ 'time_o' ] )
					{	# 現在時刻が　閉店時間より大きい　開店時間より小さい
						$servicein = "no";
					} else
					{	$servicein = "in";
					}
				}
			}
			
		} else
		{	$servicein = "no";
		}
		
		if ( $servicein == "no" )
		{
			$st_time_list = Array();
			$st_time_list[] = "7700";
			if ( $shop_data[ 'time_o' ] == 77 )
			{	$start = 1;
				$st_time_list[] = "0000";
				$st_time_list[] = "0030";
			} else
			{	$start = $shop_data[ 'time_o' ];
			}
			
						if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						{	#echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
					#	var_dump( $start );
					#	echo "<hr />\n";
						}
			
			
			for ( $i = $start;  $i < 24;  $i++ )
			{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
				$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
						#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						#{	echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
						#}
			}
			if ( $shop_data[ 'time_c' ] <= $shop_data[ 'time_o' ]  &&  $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] != 24  &&  $shop_data[ 'time_o' ] != 77 )
			{	for ( $i = 0;  $i < $shop_data[ 'time_c' ];  $i++ )
				{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
					$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
						#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						#{	echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
						#}
				}
				
			}
			
			
			$gid_odr = Array();
			foreach ( $st_time_list as $key )
			{	
				#echo $key."<br />\n";
				if ( isset( $sche_list[ $key ] ) )
				{	
					$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
				#		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
				#		{	#echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
				#		var_dump( $sche_list[ $key ] );
				#		}
					foreach ( $this->girl_order as $one_id )
					{	if ( in_array( $one_id , $sche_list[ $key ] ) )
						{	$gid_odr[] = $one_id;
							if ( !in_array( $one_id , $this->girl_list ) )
							{	$this->girl_list[] = $one_id;
							}
							#echo "/".$key."/".$one_id."<br />\n";
						}
					}
				}
			}
		} else
		{	
			# 1今出勤中 → 2これから出勤 → 3出勤終了
			$tmp_slist[1] = Array();
			$tmp_slist[2] = Array();
			$tmp_slist[3] = Array();
			
			if ( $nowh > $shop_data[ 'time_o' ] )
			{	# 昼間～夕方夜
				foreach ( $this->girl_order as $oneid )
				{	if ( isset( $this->schedule[ $oneid ] ) )
					{	# 本日出勤
						$tsh = $this->schedule[ $oneid ][ 'st_h' ];
						$tsm = $this->schedule[ $oneid ][ 'st_m' ];
						$teh = $this->schedule[ $oneid ][ 'ed_h' ];
						$tem = $this->schedule[ $oneid ][ 'ed_m' ];
						
						if (	(  $tsh == 77  ||  $tsh < $nowh  ||  ($tsh==$nowh && $tsm < $nowm)  ) 
								# 日の出出勤 現在時刻より前の勤務開始 現在時＝勤務開始時&&現在分より前の分から
							 &&  $shop_data[ 'time_o' ] >= $tsh
								# 開店時間よりも、出勤開始時間が後
							)
						{	### 既に出勤！
							if ( $teh == 88  ||  $teh > $nowh  ||  ($teh==$nowh && $tem>$nowm) )
							{	# LASTまで勤務 現在時より後まで勤務 現在時＝勤務終了時&&現在分より後に退勤
								### Now!!!
								$tmp_slist[ 1 ][] = $oneid;
							} else  if (	($shop_data[ 'time_c' ] != 0 && $shop_data[ 'time_c' ] <= $shop_data[ 'time_o' ])
										# デリ(0時closeじゃなくて、閉店時間が開店時間より小さい)で、
										 &&  $teh < $shop_data[ 'time_c' ]
										# 退勤時間が0閉店時間より小さい(午前中退勤)
										)
							{	### Now!!!
								$tmp_slist[ 1 ][] = $oneid;
							} else
							{	### 退勤後
								$tmp_slist[ 3 ][] = $oneid;
							}
						} else
						{	### 出勤前
							$tmp_slist[ 2 ][] = $oneid;
						}
					}
				}
				
			}
			
			if ( $nowh <= $shop_data[ 'time_o' ] )
			{	# 今、深夜帯
				# デリ以外はここの分岐に来ないので日の出は考えない
				foreach ( $this->girl_order as $oneid )
				{	if ( isset( $this->schedule[ $oneid ] ) )
					{	# 本日出勤
						$tsh = $this->schedule[ $oneid ][ 'st_h' ];
						$tsm = $this->schedule[ $oneid ][ 'st_m' ];
						$teh = $this->schedule[ $oneid ][ 'ed_h' ];
						$tem = $this->schedule[ $oneid ][ 'ed_m' ];
						
						if ( $teh > $shop_data[ 'time_c' ]  &&  $teh != 88 )
						{	# 退勤時間が、close時間より後→てっぺん前に退勤済み
							$tmp_slist[ 3 ][] = $oneid;
						} else
						{	# 退勤時間が午前
							if ( $tsh > $shop_data[ 'time_o' ] )
							{	# 開店時間より大きい時間に出勤開始なので、てっぺん前に既に出勤
								if ( $teh > $nowh  ||  ( $teh == $nowh  &&  $tem > $nowm ) )
								{	# 退勤時間が今より後なので、Now!!
									$tmp_slist[ 1 ][] = $oneid;
								} else
								{	# 退勤済み
									$tmp_slist[ 3 ][] = $oneid;
								}
							} else if ( $tsh < $nowh  ||  ( $tsh == $nowh  &&  $tsm < $nowm ) )
							{				# 0時以降で既に出勤
								# 今より前に出勤してるので、出勤済み
								if ( $teh > $nowh  ||  ( $teh == $nowh  &&  $tem > $nowm ) )
								{	# 退勤時間が今より後なので、Now!!
									$tmp_slist[ 1 ][] = $oneid;
								} else
								{	# 退勤済み
									$tmp_slist[ 3 ][] = $oneid;
								}
							} else
							{				# 0時以降からの出勤で、まだ出勤前
								$tmp_slist[ 2 ][] = $oneid;
							}
						}
					}
				}
			}
			
			$gid_odr = Array();
			
			for ( $i = 1;  $i <= 3;  $i++ )
			{	foreach ( $tmp_slist[ $i ] as $oneid )
				{	$gid_odr[] = $oneid;
				}
			}
			
			
		}
		
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		{	#var_dump($this->schedule);
			
		}
		$this->sche_on = $gid_odr;
		
		
	}

	function getNextScheduleAll( $this_week )
	{	global $mysql;
		
		$next_ok = Array();
		
		$tmp_fixed = Array();
		
		# 固定シフトを確認
		$rtn = $mysql->select( "girl_id , weekday" , "ScheduleFixed" , "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( $data[ 'weekday' ] != "9" )
			{	$tmp_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = "yes";
			}
		}
		
		# 次の出勤登録日を検索(休日登録は除く)
		$clm = "min(sche_date) as sday , girl_id";
		#$where = "girl_id in (".implode( "," , $this->girl_list ).")";
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date > '".$this_week[ 0 ][ 0 ]."'";
		$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , "GROUP BY girl_id" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$next_ok[] = $data[ 'girl_id' ];
			$next_data[ $data[ 'girl_id' ] ][ $data[ 'sday' ] ] = "yes";
		}
		
		# 出勤NG日を検索。
		$ng_list = Array();
		$clm = "sche_date , girl_id";
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date > '".$this_week[ 0 ][ 0 ]."'";
		$where .= "  AND  off_flag = 1"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$ng_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = "yes";
			
		}
		
		# 一人一人確認
		foreach ( $this->girl_list as $oneid )
		{	$breakers = "";
			foreach ( $this_week as $oneday )
			{	if ( isset( $next_data[ $oneid ][ $oneday[ 0 ] ] ) )
				{	$this->girl_data[ $oneid ][ 'next_sche' ] = $oneday;
					$breakers = "1";
				} else if ( isset( $tmp_fixed[ $oneid ][ $oneday[ 1 ] ] )  &&  !isset( $ng_list[ $oneid ][ $oneday[ 0 ] ] ) )
				{	$this->girl_data[ $oneid ][ 'next_sche' ] = $oneday;
					$breakers = "1";
				}
				
				if ( $breakers == "1" )
				{		break 1;
				}
			}
			
		}
		
	}

	function choiceLiveScheOn( $cnt , $today = "" )
	{	global $shop_data;
		
		$now = explode( "_" , Date( "H_i" ) );
		
		$top_list = Array();
		
		foreach ( $this->sche_on as $gid )
		{	$focus = $this->schedule[ $gid ];
			
			if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
			{	# 単純に考える
				#if ( $focus[ 'st_h' ] == 77  ||  $focus[ 'st_h' ] <= $now[ 0 ]  ||  $now[ 0 ] < 9 )
				#{	# 日の出から出勤 or 今より前から出勤
					if ( $focus[ 'ed_h' ] == 88  ||  $focus[ 'ed_h' ] == 0  ||  (int)$focus[ 'ed_h' ] >= $now[ 0 ] )
					{	# LASTまで出勤 or 今より後まで出勤
						$top_list[] = $gid;
						
						if ( Count( $top_list ) == $cnt )
						{		break 1;
						}
					}
				#}
			}
		}
		
			return $top_list;
		
		
	}


	function getAllGirlOrder()
	{	
		$oncast = Array();
		$nocast = Array();
		
		foreach ( $this->girl_order as $one_id )
		{	if ( isset( $this->sche_on[ $one_id ] ) )
			{	$oncast[] = $one_id;
			} else
			{	$nocast[] = $one_id;
			}
		}
		
		$rtn_ary = Array();
		foreach ( $nocast as $oneid )
		{	$oncast[] = $oneid;
		}
		
		#	return Array_merge( $oncast , $nocast );
			return $oncast;
		
		
	}

		# fullデータ必要なキャスト
	function addFullFromPhotokey( $pk_list = Array() )
	{	global $mysql;
		
		if ( Count( $pk_list ) > 0 )
		{	$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , "photo_key in ('".implode( "','" , $pk_list )."')" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_fli ) )
				{	$this->girl_fli[] = $data[ 'girl_id' ];
				}
				
				if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl_id' ];
				}
			}
		}
		
	}

	function addFullFromAllId()
	{	
		#$this->girl_fli = $this->girl_list;
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		{	#var_dump($this->girl_list);
		}
		foreach ( $this->girl_list as $oneid )
		{	$this->girl_fli[] = $oneid;
			
		}
		
	}

	function addFullFromIdLi( $idli )
	{	
		#$this->girl_fli = $this->girl_list;
		foreach ( $idli as $oneid )
		{	if ( $oneid != "" )
			{	$this->girl_fli[] = $oneid;
			}
		}
		
	}

	function girlFullDataConvert( $convert_list = Array() )
	{	global $mysql;
		global $shop_data;
		
		$get_list = Array();
		
		foreach ( $this->girl_fli as $oneid )
		{	if ( isset( $this->girl_data[ $oneid ] ) )
			{	$gdat = $this->girl_data[ $oneid ];
				
				# GirlTypeGroup
				if ( Count( $convert_list ) == 0  ||  in_array( "g_type_n" , $convert_list )  )
				{	for ( $i = 1;  $i <= 4;  $i++ )
					{	
						if ( isset( $gdat[ 'g_type'.$i ] ) )
						{	if ( (int)$gdat[ 'g_type'.$i ] != 0  &&  ( !isset( $get_list[ 'TypeGroup' ] )  || !in_array( $gdat[ 'g_type'.$i ] , $get_list[ 'TypeGroup' ] ) ) )
							{	$get_list[ 'TypeGroup' ][] = $gdat[ 'g_type'.$i ];
							}
							#echo "{ ".$oneid." }<br />";
							
							
						}
					}
				}
				
				# GirlGaugeName
				if ( Count( $convert_list ) == 0  ||  in_array( "GaugeName" , $convert_list )  )
				{	for ( $i = 1;  $i <= 5;  $i++ )
					{
						if ( isset( $gdat[ 'gauge_n'.$i ] ) )
						{	if ( (int)$gdat[ 'gauge_n'.$i ] != 0  &&  ( !isset( $get_list[ 'GaugeName' ] )  || !in_array( $gdat[ 'gauge_n'.$i ] , $get_list[ 'GaugeName' ] ) ) )
							{	$get_list[ 'GaugeName' ][] = $gdat[ 'gauge_n'.$i ];
							}
						}
					}
				}
				
				# GirlCharaGroup
				if ( Count( $convert_list ) == 0  ||  in_array( "CharaGroup" , $convert_list )  )
				{	if ( isset( $gdat[ 'chara_type' ] ) )
					{	if ( (int)$gdat[ 'chara_type' ] != 0  &&  ( !isset( $get_list[ 'CharaGroup' ] )  || !in_array( $gdat[ 'chara_type' ] , $get_list[ 'CharaGroup' ] ) ) )
						{	$get_list[ 'CharaGroup' ][] = $gdat[ 'chara_type' ];
						}
					}
				}
				
				# GirlDataPhoto
				if ( Count( $convert_list ) == 0  ||  in_array( "DataPhoto" , $convert_list )  )
				{	$get_list[ 'DataPhoto' ][] = $gdat[ 'girl_id' ];
				}
				
				# GirlSurveyAnswer
				if ( Count( $convert_list ) == 0  ||  in_array( "SurveyAnswer" , $convert_list )  )
				{	$get_list[ 'SurveyAnser' ][] = $gdat[ 'girl_id' ];
					
				}
				
				
				# GirlTypeIcon
				if ( Count( $convert_list ) == 0  ||  in_array( "TypeIcon" , $convert_list )  )
				{	if ( isset( $gdat[ 'girl_id' ] ) )
					{	$get_list[ 'TypeIcon' ][] = $gdat[ 'girl_id' ];
					}
				}
				
				
				
			}
			
		}
		
		if ( isset( $get_list[ 'TypeGroup' ] ) )
		{	$this->getTypeGroup( $get_list[ 'TypeGroup' ] );
		}
		
		if ( isset( $get_list[ 'GaugeName' ] ) )
		{	$this->getGaugeName( $get_list[ 'GaugeName' ] );
		}
		
		if ( isset( $get_list[ 'CharaGroup' ] ) )
		{	$this->getCharaGroup( $get_list[ 'CharaGroup' ] );
		}
		
		if ( isset( $get_list[ 'DataPhoto' ] ) )
		{	$this->getDataPhoto( $get_list[ 'DataPhoto' ] );
		}
		
		if ( isset( $get_list[ 'SurveyAnser' ] ) )
		{	$this->getSurveyAnser( $get_list[ 'SurveyAnser' ] );
		}
		
		if ( isset( $get_list[ 'TypeIcon' ] ) )
		{	$this->getTypeIcon( $get_list[ 'TypeIcon' ] );
		}
		
	}


	function getTypeIcon( $glist )
	{	global $mysql;
		
		$icode = Array();
		$iname = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  girl_id in (".implode( "," , $glist ).")";
		$where .= "  AND  ivalue = 1";
		$where .= "";
		
		
		$rtn = $mysql->select( "*" , "GirlTypeIcon" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( !isset($this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ])  ||  !in_array( $data[ 'icode' ] , $this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] ) )
			{	# 2週してもいいように
				$this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ][] = $data[ 'icode' ];
				
				if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
				{	#echo "<hr />\n";
					#var_dump( $this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] );
				}
			
			}
			if ( !in_array( $data[ 'icode' ] , $icode ) )
			{	$icode[] = $data[ 'icode' ];
			}
		}
		
		if ( Count( $icode ) > 0 )
		{	$rtn = $mysql->select( "*" , "ShopIconName" , "icode in (".implode( "," , $icode ).")" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( !in_array( $data[ 'iname' ] , $this->icon_name ) )
				{	#$iname[ $data[ 'icode' ] ] = $data[ 'iname' ];
					$this->icon_name[] = $data[ 'iname' ];
				}
			}
		}
		
		#$this->icon_name = $iname;
		
	}



	function getSurveyAnser( $glist )
	{	global $mysql;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$s_title = Array();
			$s_order = Array();
			$clm = "survey_id,survey_title,order_number";
			$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
			$rtn = $mysql->select( "*" , "GirlSurveyTitle" , $where , " ORDER BY order_number ASC" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$s_title[ $data[ 'survey_id' ] ] = $data[ 'order_number' ];
				$s_order[ $data[ 'survey_id' ] ] = $data[ 'survey_title' ];
			}
			
			if ( Count( $s_title ) > 0 )
			{	
				$clm = "girl_id,survey_id,survey_answer";
				$where = "girl_id in (".implode( "," , $glist ).")";
				$rtn = $mysql->select( $clm , "GirlSurveyAnswer" , $where );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	
					$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_i' ][ $data[ 'survey_id' ] ] = $data[ 'survey_answer' ];
					if ( isset( $s_title[ $data[ 'survey_id' ] ] ) )
					{	$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_o' ][ $s_title[ $data[ 'survey_id' ] ] ] = $data[ 'survey_answer' ];
						$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_q' ][ $data[ 'survey_id' ] ] = $s_order[ $data[ 'survey_id' ] ];
					}
				}
				
			}
		}
		
	}

	function getDataPhoto( $glist )
	{	global $mysql;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$rtn = $mysql->select( "*" , "GirlDataPhoto" , "girl_id in (".implode( "," , $glist ).")" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$tmp_ary = Array();
				for ( $i = 1;  $i <= 8;  $i++ )
				{	if ( $data[ 'photo'.$i ] != "" )
					{	$tmp_ary[] = $data[ 'photo'.$i ];
					}
				}
				
				if ( Count( $tmp_ary ) > 0 )
				{	$this->girl_full[ $data[ 'girl_id' ] ][ 'photo' ] = $tmp_ary;
				}
				
				unset( $tmp_ary );
			}
			
		}
		
	}


	function getCharaGroup( $glist )
	{	global $mysql;
		global $shop_data;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$where = "group_id = ".$shop_data[ 'group_id' ]."  AND  order_number in (".implode( "," , $glist ).")";
			$rtn = $mysql->select( "order_number,chara_name" , "GirlCharaGroup" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$clist[ $data[ 'order_number' ] ] = $data[ 'chara_name' ];
			}
			
			foreach ( $this->girl_fli as $oneid )
			{	if ( (int)$this->girl_data[ $oneid ][ 'chara_type' ] != 0  &&  isset( $clist[ $this->girl_data[ $oneid ][ 'chara_type' ] ] ) )
				{	$this->girl_full[ $oneid ][ 'chara_type' ] = $clist[ $this->girl_data[ $oneid ][ 'chara_type' ] ];
				} else
				{	$this->girl_full[ $oneid ][ 'chara_type' ] = "";
				}
			}
			
		}
		
	}

	function getGaugeName( $glist )
	{	global $mysql;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$where = "shop_id = ".$this->shop_id."  AND  order_number in (".implode( "," , $glist ).")";
			$rtn = $mysql->select( "order_number,gauge_name" , "GirlGaugeName" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$clist[ $data[ 'order_number' ] ] = $data[ 'gauge_name' ];
			}
			
			foreach ( $this->girl_fli as $oneid )
			{	for ( $i = 1;  $i <= 5;  $i++ )
				{	if ( (int)$this->girl_data[ $oneid ][ 'gauge_n'.$i ] != 0  &&  isset( $clist[ $this->girl_data[ $oneid ][ 'gauge_n'.$i ] ] ) )
					{	$this->girl_full[ $oneid ][ 'gauge_n'.$i ] = $clist[ $this->girl_data[ $oneid ][ 'gauge_n'.$i ] ];
					} else
					{	$this->girl_full[ $oneid ][ 'gauge_n'.$i ] = "";
					}
				}
			}
			
		}
		
	}

	function getTypeGroup( $glist )
	{	global $mysql;
		global $shop_data;
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$where = "group_id = ".$shop_data[ 'group_id' ]."  AND  order_number in (".implode( "," , $glist ).")";
			$rtn = $mysql->select( "order_number,gtype_name" , "GirlTypeGroup" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$clist[ $data[ 'order_number' ] ] = $data[ 'gtype_name' ];
			}
			
			foreach ( $this->girl_fli as $oneid )
			{	for ( $i = 1;  $i <= 4;  $i++ )
				{	if ( (int)$this->girl_data[ $oneid ][ 'g_type'.$i ] != 0  &&  isset( $clist[ $this->girl_data[ $oneid ][ 'g_type'.$i ] ] ) )
					{	$this->girl_full[ $oneid ][ 'g_type'.$i ] = $clist[ $this->girl_data[ $oneid ][ 'g_type'.$i ] ];
					} else
					{	$this->girl_full[ $oneid ][ 'g_type'.$i ] = "";
					}
				}
			}
			
		}
		
	}

	function getGirlPlayInfo( $gidli = Array() )
	{	global $mysql;
		
		
		if ( Count( $gidli ) > 0 )
		{	$gpi = Array();
			
			$rtn = $mysql->select( "*" , "ShopPlayInfo" , "shop_id = ".$this->shop_id );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$gpi[ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] = $data;
			}
			
			$clm = "girl_id,play_code,course_id,option_flag,order_number,EFFECTIVE_FLAG";
			$where = "girl_id in (".implode( "," , $gidli ).")  AND  EFFECTIVE_FLAG = 1";
			$rtn = $mysql->select( $clm , "GirlPlayInfo" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	
				$this->girl_data[ $data[ 'girl_id' ] ][ 'gpi' ][ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] = $data[ 'EFFECTIVE_FLAG' ];
				$this->girl_data[ $data[ 'girl_id' ] ][ 'gpn' ][ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] = $gpi[ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ];
				
			}
			
		}
		
	}

	# profileページ用
	function getWeekScheduleOne( $gid , $week )
	{	global $mysql;
		
		$fixed = Array();
		$rtn = $mysql->select( "*" , "ScheduleFixed" , "girl_id = ".$gid."  AND  EFFECTIVE_FLAG = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	foreach ( $week as $oneday )
			{	if ( $oneday[ 1 ] == $data[ 'weekday' ] )
				{	$fixed[ $oneday[ 0 ] ] = $data;
						break 1;
				}
			}
		}
		
		$where = "girl_id = ".$gid."  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  sche_date >= '".$week[ 0 ][ 0 ]."'";
		$where .= "  AND  sche_date <= '".$week[ 6 ][ 0 ]."'";
		
		$regist = Array();
		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$regist[ $data[ 'sche_date' ] ] = $data;
		}
		
		$result = Array();
		foreach ( $week as $oneday )
		{	if ( isset( $regist[ $oneday[ 0 ] ] ) )
			{	if ( $regist[ $oneday[ 0 ] ][ 'off_flag' ] != "1" )
				{	$result[ $oneday[ 0 ] ] = $regist[ $oneday[ 0 ] ];
				}
			} else if ( isset( $fixed[ $oneday[ 0 ] ] ) )
			{	$result[ $oneday[ 0 ] ] = $fixed[ $oneday[ 0 ] ];
			}
		}
		
		return $result;
		
	}

	function getTelopInfo( $dev )
	{	global $mysql;
		
		$telop = "";
		$rtn = $mysql->select( "*" , "ShopTelop" , "shop_id = ".$this->shop_id."  AND  ".$dev."_flag = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$telop = $data[ 'telop_text' ];
		}
		
			return $telop;
	}

	function getEventInfo( $cnt = 1 , $order = "order_number ASC" )
	{	global $mysql;
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  event_st <= '".Date( "Y-m-d" )."'";
		$where .= "  AND  event_ed >= '".Date( "Y-m-d" )."'";
		
		$ext = " ORDER BY ".$order;
		if ( $cnt != 0 )
		{	$ext .= " LIMIT ".$cnt;
		}
		
		$event_info = Array();
		
		$rtn = $mysql->select( "*" , "EventInfo" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$data[ 'event_content' ] = nl2br( $data[ 'event_content' ] );
			$event_info[] = $data;
			
		}
		
		$this->event_data = $event_info;
		
	}

	function getFreeRankingAll()
	{	global $mysql;
		
		$sf_rank = Array();
		
		$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  order_number != 2";
		$ext = " ORDER BY order_number ASC";
		$rtn = $mysql->select( "*" , "ShopFreeRanking" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$sf_rank[ $data[ 'order_number' ] ] = $data;
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( (int)$data[ 'ranking_'.$i ] > 0 )
				{	if ( !in_array( $data[ 'ranking_'.$i ] , $this->girl_list ) )
					{	$this->girl_list[] = $data[ 'ranking_'.$i ];
					}
				}
			}
		}
		
		$this->free_rank = $sf_rank;
		
		
	}


	# Allとの併用禁止。
	function getFreeRankingTop()
	{	global $mysql;
		
		$sf_rank = Array();
		$topOrder = "";
		
		$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  order_number > 2";
		$ext = " ORDER BY order_number ASC  LIMIT 1";
		$rtn = $mysql->select( "*" , "ShopFreeRanking" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$sf_rank[ $data[ 'order_number' ] ] = $data;
			$topOrder = $data[ 'order_number' ];
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( (int)$data[ 'ranking_'.$i ] > 0 )
				{	if ( !in_array( $data[ 'ranking_'.$i ] , $this->girl_list ) )
					{	$this->girl_list[] = $data[ 'ranking_'.$i ];
					}
				}
			}
		}
		
		$this->free_rank = $sf_rank;
		
			return $topOrder;
		
	}

	function getGirlImpression( $gid = "all" , $limit = 5 , $offset = 0  )
	{	global $mysql;
		
		$where = "GirlImpression.girl_id = GirlDataBasic.girl_id";
		$where .= "  AND  GirlDataBasic.open_flag = 1";
		$where .= "  AND  GirlImpression.shop_id = ".$this->shop_id;
		$where .= "  AND  GirlImpression.process_flag = 2";
		if ( $gid != "all" )
		{	$where .= "  AND  GirlImpression.girl_id = ".$gid;
		}
		
		$ext = " ORDER BY contribution_time DESC ";
		if ( $limit != 0 )
		{	$ext .= " LIMIT ";
			if ( $offset != 0 )
			{	$ext .= $offset.",";
			}
			$ext .= $limit;
		}
		
		$clm_ary = Array();
		$clm_ary[] = "GirlImpression.girl_id as girl_id";
		$clm_ary[] = "GirlImpression.guest_name as guest_name";
		$clm_ary[] = "GirlImpression.impre_title as impre_title";
		$clm_ary[] = "GirlImpression.impre_content as impre_content";
		$clm_ary[] = "GirlImpression.impre_point as impre_point";
		$clm_ary[] = "GirlImpression.contribution_time as ctime";
		
		$rtn = $mysql->select( implode( "," , $clm_ary ) , "GirlImpression,GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->impre[] = $data;
		}
		
		
	}


	function getGICount( $gid = "all" )
	{	global $mysql;
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  process_flag = 2";
		if ( $gid != "all" )
		{	$where .= "  AND  girl_id = ".$gid;
		}
		
		$rtn = $mysql->select( "Count(*) as cnt" , "GirlImpression" , $where );
		$data = mysqli_fetch_assoc( $rtn );
		$row = $data[ 'cnt' ];
		
			return $row;
	}



	function getPanetBlogBanner( $url )
	{	
		$bloglink = Array();
		error_reporting( E_ERROR );
		$csv = file( $url );
		
		# 整形
		foreach ( $csv as $oneline )
		{	$ary = explode( "," , $oneline );
			$tmp_ary = Array();
			foreach ( $ary as $key => $onedat )
			{	$onedat = SubStr( $onedat , 1 , -1 );
				$onedat = mb_convert_encoding( $onedat , "SJIS" , "UTF-8, eucjp-win, SJIS" );
				
				$tmp_ary[ $key ] = $onedat;
			}
			
			$bloglink[] = $tmp_ary;
		}
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		{	#var_dump( $bloglink );
			#echo "<hr />";
		}
		error_reporting( E_ALL );
			return $bloglink;
	}

	function getPNGirl( $girl_id )
	{	
		$prev_girl = "";
		$next_girl = "";
		$next_chk = "";
		foreach ( $this->girl_order as $oneid )
		{	
			if ( $oneid == $girl_id )
			{	$next_chk = "yes";
			} else if ( $next_chk == "" )
			{	$prev_girl = $oneid;
			} else if ( $next_chk == "yes" )
			{	$next_girl = $oneid;
				if ( !isset( $this->girl_data[ $next_girl] ) )
				{	$this->getGirlDataList( "choice" , Array( $next_girl ) );
				}
				unset( $next_chk );
					break 1;
			}
		}
		
		if ( $prev_girl != ""  &&  !isset( $this->girl_data[ $prev_girl] ) )
		{	$this->getGirlDataList( "choice" , Array( $prev_girl ) );
		}
			return Array( $prev_girl , $next_girl );
		
		
	}

}



?>