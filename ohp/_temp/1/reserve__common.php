<?php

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

	function make_weekday_class( $holidays , $datey , $datem , $dated , $datew )
	{	
		if ( isset( $holidays[ $datey."-".$datem."-".$dated ] ) )
		{	$weekday_class = "holiday";
		} else if ( $datew == "0" )
		{	$weekday_class = "holiday";
		} else if ( $datew == "6" )
		{	$weekday_class = "saturday";
		} else
		{	$weekday_class = "weekday";
		}
		
			return $weekday_class;
	}
	

/*
if ( in_Array( $shop_id , Array( 2,6,7,11,25 ) ) )
{	$stda = 3;
	$accept_notes = Array
	(	0 => "受付外"
	,	1 => "受付外"
	,	2 => "受付外"
	,	3 => "受付中"
	,	4 => "受付中"
	,	5 => "会員限定"
	);
	
	$accept_color = Array
	(	0 => ""
	,	1 => ""
	,	2 => ""
	,	3 => "full_ok"
	,	4 => "full_ok"
	,	5 => "member"
	);
}
*/
$anote_sbsc = "サブスク限定";
$sbsc_accept = "subscription";

$double_cast_rsv_ok = Array
(	"26" => Array( 29 )
);

$where_b = "EFFECTIVE_FLAG = 1";
$where_b .= "  AND  shop_id = ".$shop_id;

# setting
$r_setting = Array();
$where_pf = "  AND  sys_page = 'reserve_setting'";
if ( isset( $renewalMakeDesignProc )  &&  is_numeric( $renewalMakeDesignProc ) )
{	$where_pf .= "  AND  temp_num = ".$renewalMakeDesignProc;
} else
{	$where_pf .= "  AND  temp_num = ".$shop_data[ 'temp_num' ];
}
$where = $where_b.$where_pf;
$rtn = $mysql->select( "*" , "PageFreeHtml" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$r_setting[ $data[ 'place_num' ] ] = $data[ 'html_code' ];
}


$stda = 2;
$accept_notes = Array
(	0 => "受付外"
,	1 => "受付外"
,	2 => "受付中"
,	3 => "受付中"
,	4 => "受付中"
,	5 => "会員限定"
);
$accept_color = Array
(	0 => ""
,	1 => ""
,	2 => "full_ok"
,	3 => "full_ok"
,	4 => "full_ok"
,	5 => "member"
);

# {$stda}日後～7日後
$edda = 5;
$m_n_indispensable = Array( 5 );
$h_c_indispensable = Array( 6,7 );
if ( isset( $r_setting[ 4 ] )  &&  $r_setting[ 4 ] != "" )
{	$day_set = explode( "\n" , $r_setting[ 4 ] );
	
	if ( is_numeric( Trim( $day_set[ 0 ] ) ) )
	{	$edda = Trim( $day_set[ 0 ] );
	}
	
	if ( isset( $day_set[ 1 ] )  &&  Trim( $day_set[ 1 ] ) != "" )
	{	$m_n_indispensable = explode( "," , Trim( $day_set[ 1 ] ) );
	}
	
	if ( isset( $day_set[ 2 ] )  &&  Trim( $day_set[ 2 ] ) != "" )
	{	$h_c_indispensable = explode( "," , Trim( $day_set[ 2 ] ) );
	}
	
	if ( isset( $day_set[ 3 ] )  &&  Trim( $day_set[ 3 ] ) == "3" )
	{	$stda = 3;
		$accept_notes = Array
		(	0 => "受付外"
		,	1 => "受付外"
		,	2 => "受付外"
		,	3 => "受付中"
		,	4 => "受付中"
		,	5 => "会員限定"
		);
		
		$accept_color = Array
		(	0 => ""
		,	1 => ""
		,	2 => ""
		,	3 => "full_ok"
		,	4 => "full_ok"
		,	5 => "member"
		);
	} else if ( isset( $day_set[ 3 ] )  &&  Trim( $day_set[ 3 ] ) == "1" )
	{	$stda = 1;
		
		
	}
	
	
}
$this_week = Array();
for ( $i = $stda;  $i <= $edda;  $i++ )
{	$tmpdate = Date( "Y-m-d_w" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) + $i ) , Date( "Y" ) ) );
	$this_week[ $i ] = explode( "_" , $tmpdate );
}

# 今日
list( $today_date_y , $today_date_m , $today_date_d , $today_plain_w ) = explode( "-" , Date( "Y-m-d-w" ) );
$today_date_w = $weekday_arr[ $today_plain_w ];
# 明日
list( $tomorrow_date_y , $tomorrow_date_m , $tomorrow_date_d , $tomorrow_plain_w ) = explode( "-" , Date( "Y-m-d-w" , strtotime( "tomorrow" ) ) );
$tomorrow_date_w = $weekday_arr[ $tomorrow_plain_w ];
# 2日後 day after tomorrow
list( $day_at_date_y , $day_at_date_m , $day_at_date_d , $day_at_plain_w ) = explode( "-" , Date( "Y-m-d-w" , strtotime( "+2 day" ) ) );
$day_at_date_w = $weekday_arr[ $day_at_plain_w ];

# 祝日判定
$holidays = get_holidays_this_month
(	$today_date_y
,	$today_date_m
,	$today_date_d
,	SubStr( $this_week[ $edda ][ 0 ] , 0 , 4 )
,	SubStr( $this_week[ $edda ][ 0 ] , 5 , 2 )
,	SubStr( $this_week[ $edda ][ 0 ] , 8 , 2 )
);
$today_date_c = make_weekday_class( $holidays , $today_date_y , $today_date_m , $today_date_d , $today_plain_w );
$tomorrow_date_c = make_weekday_class( $holidays , $tomorrow_date_y , $tomorrow_date_m , $tomorrow_date_d , $tomorrow_plain_w );
$day_at_date_c = make_weekday_class( $holidays , $day_at_date_y , $day_at_date_m , $day_at_date_d , $day_at_plain_w );

# ハピスク予約コード
$hapisc_rsv_code = "C10fsit-sT61YTc";
if ( isset( $r_setting[ 11 ] )  &&  $r_setting[ 11 ] != "" )
{	$hs_r_c_p = explode( "\n" , $r_setting[ 11 ] );
	if ( Trim( $hs_r_c_p[ 0 ] ) != "" )
	{	$hapisc_rsv_code = Trim( $hs_r_c_p[ 0 ] );
	}
}
?>