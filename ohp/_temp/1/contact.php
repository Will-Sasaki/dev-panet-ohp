<?php
/*
 * ▽メールフォーム
 * 
 * 
 * 
 */

if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

error_reporting( E_ALL );

$now_time = Date( "YmdHi" );

$_REQUEST[ 'shop' ] = $shop_id;
$_POST[ 'shop' ] = $shop_id;

$group_id = $shop_data[ 'group_id' ];

if ( !isset( $_REQUEST[ 'ar' ] ) )
{	$_REQUEST[ 'ar' ] = "";
}
if ( !isset( $_REQUEST[ 's' ] ) )
{	$_REQUEST[ 's' ] = "";
}


// PHPの設定
date_default_timezone_set('Asia/Tokyo');
mb_language("ja");
mb_internal_encoding("Shift-JIS");

// PHPMailerの使用宣言
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


if ( isset( $pdhtml ) )
{	session_start();
	
	$cmptd = $pdhtml[ $htmlFreePageCode ];
	
	$error = Array();
	#if ( isset( $_REQUEST[ 'h' ] ) )
	if ( isset( $_REQUEST[ 'i' ] ) )
	{	
		if ( !isset( $_COOKIE[ 'h'.$_REQUEST[ 'shop' ] ] )  &&  !isset( $_COOKIE[ 'i'.$_REQUEST[ 'shop' ] ] ) )
		{	$error[ 'a' ] = "このメールフォームは、COOKIEを利用しております。COOKIEを有効に(許可)してから再度このページにアクセスしてください。";
			$_POST[ 'proc' ] = "input";
			
			header("Content-Type:text/html;charset=shift_jis");
			echo $error[ 'a' ];
				exit;
		} else
		{	
			#$where = " user_hash = '".$_REQUEST[ 'h' ]."'  AND  last_proc != 'execute'";
			$where = " mfl_id = '".$_REQUEST[ 'i' ]."'  AND  last_proc != 'execute'";
			
			$rtn = $mysql->select( "*" , "MailFormLog" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$log_data = $data;
			}
			
			if ( !isset( $log_data ) )
			{	header("Content-Type:text/html;charset=shift_jis");
				echo "不正なパラメータ、もしくは2重送信です。(h)<br>";
				echo "いたずら防止の観点から、連続しての投稿を禁止しております。<br>時間をあけてから再度ご来訪ください。";
					exit;
			}
		}
		
		
	}
	
	$ua = $_SERVER[ 'HTTP_USER_AGENT' ];
	// ドコモ
	if (preg_match('/^DoCoMo/', $ua)) {
		$mobileredirect = "mobile";
	// au
	} else if (preg_match('/^KDDI-|^UP\.Browser/',$ua)) {
		$mobileredirect = "mobile";
	// SoftBank
	} else if (preg_match('#^J-(PHONE|EMULATOR)/|^(Vodafone/|MOT(EMULATOR)?-[CV]|SoftBank/|[VS]emulator/)#', $ua)) {
		$mobileredirect = "mobile";
	// Willcom
	} else if (preg_match('/(DDIPOCKET|WILLCOM);/', $ua)) {
		$mobileredirect = "mobile";
	// e-mobile
	} else if (preg_match('#^(emobile|Huawei|IAC)/#', $ua)) {
		$mobileredirect = "mobile";
	// スマートフォン
	} else if (preg_match('#\b(iP(hone|od);|Android )|dream|blackberry9500|blackberry9530|blackberry9520|blackberry9550|blackberry9800|CUPCAKE|webOS|incognito|webmate#', $ua)) {
		$mobileredirect = "sphone";
	// モバイル端末
	} elseif (preg_match('#(^Nokia\w+|^BlackBerry[0-9a-z]+/|^SAMSUNG\b|Opera Mini|Opera Mobi|PalmOS\b|Windows CE\b)#', $ua)) {
		$mobileredirect = "mobile";
	// PC	
	} else {
		$mobileredirect = "";
	}
	
	if ( $mobileredirect == "" )
	{	$user_dev = "1";
	} else
	{	$user_dev = "3";
	}
	$dev_list = Array
	(	"1" => "pc"
	,	"3" => "sp"
	);
	
	if ( !isset( $log_data )  &&  Count( $error ) == 0 )
	{	
		
		$hash_str = "";
		$hash_str .= ryo62n::encode( $_REQUEST[ 'shop' ] );
		$hash_str .= session_id();
		
		if ( isset( $_COOKIE[ 'i'.$_REQUEST[ 'shop' ] ] ) )
		{	header("Content-Type:text/html;charset=shift_jis");
			echo "いたずら防止の観点から、連続しての投稿を禁止しております。<br>時間をあけてから再度ご来訪ください。";
				exit;
		} else if ( isset( $_COOKIE[ 'h'.$_REQUEST[ 'shop' ] ] ) )
		{	
			$where = " user_hash = '".$_COOKIE[ 'h'.$_REQUEST[ 'shop' ] ]."'  AND  last_proc = 'input'";
			$rtn = $mysql->select( "*" , "MailFormLog" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$log_data = $data;
				
				$_REQUEST[ 'h' ] = $data[ 'user_hash' ];
				$_REQUEST[ 'i' ] = $data[ 'mfl_id' ];
				
			}
			
		}
		
		if ( !isset( $log_data ) )
		{	
			$_REQUEST[ 'h' ] = $hash_str;
			setcookie( "h".$_REQUEST[ 'shop' ] , $hash_str , time()+(60*60*24) , "/" );
			
			$set = Array();
			$set[ 'group_id' ] = $group_id;
			$set[ 'shop_id' ] = $_REQUEST[ 'shop' ];
			$set[ 'start_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'form_url' ] = "'".$_SERVER[ 'HTTP_HOST' ]."/contact/'";
			$set[ 'user_hash' ] = "'".$hash_str."'";
			$set[ 'user_input' ] = "''";
			$set[ 'ac_ua' ] = "'".$ua."'";
			$set[ 'ac_ip' ] = "'".$_SERVER[ 'REMOTE_ADDR' ]."'";
			$set[ 'ac_device' ] = $user_dev;
			$set[ 'last_proc' ] = "'input'";
			$set[ 'last_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'EFFECTIVE_FLAG' ] = "1";
			$set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
			
			$postmode = "insert";
			
			include( "/drd/_temp/_logic/df_mail_form.php" );
			
			$_REQUEST[ 'i' ] = $ins_id;
			
		}
		
		
	}
	
	
	
	if ( isset( $cmptd[ 0 ] ) )
	{	
		if ( !isset( $_POST[ 'proc' ] ) )
		{	$_POST[ 'proc' ] = "input";
		}
		
		$target[ $_POST[ 'shop' ] ] = Trim( $cmptd[ 0 ] );
		
		if ( $_POST[ 'proc' ] == "execute" )
		{	
			
			$str = "mail form からメールが送信されました。\n\n";
			
			$param = explode( "\n" , $cmptd[ 1 ] );
			foreach ( $param as $key => $one )
			{	
				if ( Trim( $one ) != "" )
				{	
					$item = explode( "::" , Trim( $one ) );
					
					$str .= "▼".$item[ 0 ]."\n";
					$str .= Str_Replace( "&quot;" , "\"" , Trim( $_REQUEST[ 'mail' ][ $item[ 2 ] ] ) )."\n\n";
					
				}
				
			}
			
			$subject = $shop_data[ 'short_name' ]."目安箱";
			
			$str .= "▼デバイス\n".$dev_list[ $user_dev ]."\n\n";
			if ( isset( $shop_data[ 'shop_name' ] ) )
			{	$str .= "▼店舗\n".$shop_data[ 'shop_name' ]."\n".$shop_data[ 'shop_domain' ]."\n";
			} else
			{	$str .= "▼店舗\n".Str_Replace( "www." , "" , $_SERVER[ 'HTTP_HOST' ] )."\n";
				#$str .= "▼店舗\n".$subject."\n".Str_Replace( "www." , "" , $_SERVER[ 'HTTP_HOST' ] )."\n";
			}
			
			if ( isset( $_REQUEST[ 'ar' ] )  &&  $_REQUEST[ 'ar' ] != ""  &&  is_numeric( $_REQUEST[ 'ar' ] ) )
			{	$where = "EFFECTIVE_FLAG = 1";
				$where .= "  AND  group_id = ".$log_data[ 'group_id' ];
				$where .= "  AND  sub_group = ".$_REQUEST[ 'ar' ];
				
				$rtn = $mysql->select( "*" , "ShopSubGroup" , $where );
				while ( $data  =mysqli_fetch_assoc( $rtn ) )
				{	$sub_name = $data[ 'sub_name' ];
				}
				
				if ( $sub_name != "" )
				{	$str .= "\n▼エリア\n".$sub_name."\n(ar:".$_REQUEST[ 'ar' ].")\n\n";
				}
			}
			
			
			$send_domain = Str_Replace( "www." , "" , $_SERVER[ 'HTTP_HOST' ] );
			
			include( "/drd/_temp/_com/contact__mail_setting.php" );
			if ( isset( $contact_mail_setting[ $send_domain ] ) )
			{	$mset = $contact_mail_setting[ $send_domain ];
				
				$send_list = explode( "," , $target[ $_POST[ 'shop' ] ] );
				
				$to_address = explode( "\n" , $target[ $_POST[ 'shop' ] ] );
				
				// 自身の環境に合わせてPHPMailer読み込みパスを修正
				define( "PMDIR" , "/drd/fwsadmin/phpmailer" );
				require_once( PMDIR . "/src/Exception.php" );
				require_once( PMDIR . "/src/PHPMailer.php" );
				require_once( PMDIR . "/src/SMTP.php" );
				
				// PHPMailerの使用
				$mailer = new PHPMailer(true);		//Passing `true` enables exceptions
				
				
				try
				{	// Server settings
					$mailer->CharSet = 'Shift-JIS';
					$mailer->SMTPDebug = 0;				 // Enable verbose debug output
					$mailer->isSMTP();							// Set mailer to use SMTP
					$mailer->Host = $mset[ 'host' ];		// Specify main and backup SMTP servers
					$mailer->SMTPAuth = true;			 // Enable SMTP authentication
					$mailer->Username = $mset[ 'user' ];	// SMTP username
					$mailer->Password = $mset[ 'pass' ];// SMTP password
					$mailer->Port = 587;						// TCP port to connect to (ssl:465)
					
					//Recipients
					$mailer->setFrom( $mset[ 'from_addr' ] , mb_encode_mimeheader( $mset[ 'from_name' ] ) );
					$mailer->AddReplyTo( $_REQUEST[ 'mail' ][ 'mailaddress' ] );
					if ( $_REQUEST[ 'mail' ][ 'mailaddress' ] == "neko9@off-beat.info" )
					{	
						$mailer->addAddress( "neko9@off-beat.info" );	// Name is optional
					} else
					{	
						foreach ( $to_address as $one_address )
						{	$mailer->addAddress( $one_address );	// Name is optional
						}
					}
					
					
					//Content
					$mailer->isHTML(false);
					$mailer->Subject = mb_encode_mimeheader( $subject );
					$mailer->Body = $str;
					
					$mailer->send();
					$result_msg = "メール送信処理が行われました。";
				} catch ( Exception $e )
				{	$result_msg = "<span style=\"color:#FF0000;\">メール送信処理が正しく行われませんでした。</span>";
					$error_code = $mailer->ErrorInfo;
				}
				
				$mailer->__destruct();
				unset( $mailer );
				
				
				
				
			} else
			{	
				
				mb_language("ja");
				
				$from_addr = "info@".Str_Replace( "www." , "" , $_SERVER[ 'HTTP_HOST' ] )."";
				
				$headers  = "MIME-Version: 1.0 \n" ;
				$headers .= "From: " .
						"<".$from_addr."> \n";
				$headers .= "Reply-To: " .
						"<".$from_addr."> \n";
				$headers .= "Content-Type: text/plain;charset=ISO-2022-JP \n";
				
				$body = mb_convert_encoding($str, "ISO-2022-JP","AUTO");
				
				$sendmail_params  = "-f ".$from_addr;
				
				$subject = mb_convert_encoding($subject, "ISO-2022-JP","AUTO");
				$subject = mb_encode_mimeheader($subject);
				
				if ( $_REQUEST[ 'mail' ][ 'mailaddress' ] == "neko9@off-beat.info" )
				{	# debug
					$mailsend = mail( "neko9@off-beat.info", $subject, $body, $headers, $sendmail_params);
				} else
				{
					$send_list = explode( "\n" , $target[ $_POST[ 'shop' ] ] );
					foreach ( $send_list as $oneaddr )
					{	
						$mailsend = mail( $oneaddr, $subject, $body, $headers, $sendmail_params);
					}
				}	
			}
			
			
			
			$postwhere = "mfl_id = ".$log_data[ 'mfl_id' ];
			
			$set = Array();
			$set[ 'user_input' ] = "'".base64_encode( $str )."'";
			$set[ 'last_proc' ] = "'execute'";
			$set[ 'last_time' ] = "CURRENT_TIMESTAMP";
			$set[ 'LAST_UPDATE_TIME' ] = "CURRENT_TIMESTAMP";
			
			$postmode = "update";
			
			include( "/drd/_temp/_logic/df_mail_form.php" );
			
			
			setcookie( "i".$_REQUEST[ 'shop' ] , ryo62n::encode( $_REQUEST[ 'i' ] ) , time()+(60*2) , "/" );
			setcookie( "h".$_REQUEST[ 'shop' ] , $_REQUEST[ 'h' ] , time()-10 , "/" );
			
			
			$date_ym = Date( "Y/m" );
			$log_dir = "/drd/_temp/group/mf_log";
			foreach ( explode( "/" , $date_ym ) as $odir )
			{	$log_dir .= "/".$odir;
				if ( !file_exists( $log_dir ) )
				{	mkdir( $log_dir );
					chmod( $log_dir , 0777 );
				}
			}
			
			$chars = "abcdefghijklmnopqrstuvwxyz";
			$hks = "";
			for ( $i = 0;  $i < 3;  $i++ )
			{	$tgt = rand( 0 , 25 );
				$hks .= SubStr( $chars , $tgt , 1 );
			}
			$log_fn = $log_dir."/".$shop_id."_".Date( "dHis" )."_".$log_data[ 'mfl_id' ]."_".$hks.".dat";
			
			$log_tmp1 = "";
			$log_tmp2 = "";
			$log_str = $result_msg."\n";
			$log_str .= "-------------------------------------------\n";
			$log_str .= "SERVER_NAME: ".$_SERVER[ 'SERVER_NAME' ]."\n";
			$log_str .= "REQUEST_URI: ".$_SERVER[ 'REQUEST_URI' ]."\n";
			$log_str .= "SCRIPT_FILENAME: ".$_SERVER[ 'SCRIPT_FILENAME' ]."\n";
			$log_str .= "REMOTE_ADDR: ".$_SERVER[ 'REMOTE_ADDR' ]."\n";
			$log_str .= "HTTP_REFERER: ".$_SERVER[ 'HTTP_REFERER' ]."\n";
			$log_str .= "SERVER_PROTOCOL: ".$_SERVER[ 'SERVER_PROTOCOL' ]."\n";
			$log_str .= "REQUEST_METHOD: ".$_SERVER[ 'REQUEST_METHOD' ]."\n";
			$log_str .= "REMOTE_PORT: ".$_SERVER[ 'REMOTE_PORT' ]."\n";
			
			$log_str .= "-------------------------------------------\n";
			$log_str .= "   log_data\n";
				foreach ( $log_data as $k1 => $v1 )
				{	
			$log_str .= $k1.": ".$v1."\n";
				}
			$log_str .= "-------------------------------------------\n";
			$log_str .= "   REQUEST\n";
				foreach ( $_REQUEST as $k1 => $v1 )
				{	if ( $k1 == "mail" )
					{	foreach ( $v1 as $k2 => $v2 )
						{	if ( $k2 == "freeword" )
							{	$log_tmp2 .= $k1."[".$k2."]: ".$v2."\n";
							} else
							{	$log_tmp1 .= $k1."[".$k2."]: ".$v2."\n";
							}
						}
					} else
					{
			$log_str .= $k1.": ".$v1."\n";
					}
				}
			$log_str .= $log_tmp1;
			$log_str .= $log_tmp2;
			
			$fp = fopen( $log_fn , "w+" );
			fwrite( $fp , $log_str );
			fclose( $fp );
			
			
			$prt_html = $cmptd[ 6 ];
			
		} else if ( $_POST[ 'proc' ] == "confirm" )
		{	
			$input_item_repeats = "";
			
			if ( isset( $_REQUEST[ 'check_consent' ] ) )
			{	
				if ( !isset( $_REQUEST[ 'consent_privacy' ] )  ||  $_REQUEST[ 'consent_privacy' ] != "agree" )
				{	$error[ 'consent_privacy' ] = "プライバシーポリシーに同意がされておりません。";
				}
				
				if ( !isset( $_REQUEST[ 'consent_content' ] )  ||  $_REQUEST[ 'consent_content' ] != "agree" )
				{	$error[ 'consent_content' ] = "予約や出勤に関する問い合わせではないことに同意がされておりません。";
				}
				
			}
					
			$param = explode( "\n" , $cmptd[ 1 ] );
			foreach ( $param as $key => $one )
			{	
				if ( $one != "" )
				{	
					$item = explode( "::" , $one );
					
					if ( $item[ 1 ] == "1" )
					{	$item_req = $cmptd[ 7 ];
						
						if ( !isset( $_REQUEST[ 'mail' ][ $item[ 2 ] ] )  ||  Trim( $_REQUEST[ 'mail' ][ $item[ 2 ] ] ) == "" )
						{	
							$error[ $key ] = $item[ 0 ]."の入力は必須となっております。";
						}
						
					} else
					{	$item_req = "";
					}
					
					if ( !isset( $error[ $key ] )  &&  isset( $item[ 5 ] ) )
					{	# 追加チェック
						switch ( Trim( $item[ 5 ] ) )
						{	# メールアドレス
							case "address":
								$addr_ary = explode( "@" , Trim( $_REQUEST[ 'mail' ][ $item[ 2 ] ] ) );
								$mxhosts = array();
								
								if ( Count( $addr_ary ) <= 1 )
								{	$error[ $key ] = "入力されたメールアドレスは、「@」がありません。";
								} else if ( Count( $addr_ary ) > 2 )
								{	$error[ $key ] = "入力されたメールアドレスは、「@」が二つ以上あります。";
								} else if ( preg_match( "/^[0-9a-z_!#\$%\&'\*\+\/\=\?\^\|\-\{\}\.]+$/" , $addr_ary[ 0 ] ) == FALSE )
								{	$error[ $key ] = "入力されたメールアドレスに誤りがあります。";
								} else if ( preg_match( "/^[0-9a-z!#\$%\&'\*\+\/\=\?\^\|\-\{\}\.]+$/" , $addr_ary[ 1 ] ) == FALSE )
								{	$error[ $key ] = "入力されたメールアドレスに誤りがあります。(ドメイン)";
							#	} else if (  )
							#	{	
							#		
								} else if ( getmxrr( $addr_ary[ 1 ] , $mxhosts ) == FALSE )
								{	
									$error[ $key ] = "入力されたメールアドレスは、ドメインが存在しない、またはメール送受信ができない可能性があります（MXレコードがありません）";
									
								}
								
									break 1;
							
							
						}
						
					}
					
					
					if ( Count( $error ) == 0 )
					{	$item_input = Str_Replace( "\n" , "<br>" , Strip_tags( $_REQUEST[ 'mail' ][ $item[ 2 ] ] ) );
						
						$repl_bfr = Array
						(	"0" => "%%%--item_name--%%%"
						,	"1" => "%%%--item_req--%%%"
						,	"2" => "%%%--item_input--%%%"
						#,	"3" => ""
						);
						$repl_aft = Array
						(	"0" => $item[ 0 ]		# "%%%--item_name--%%%"
						,	"1" => $item_req		# "%%%--item_req--%%%"
						,	"2" => $item_input		# "%%%--item_input--%%%"
						#,	"3" => 		# "%%%--aaaa--%%%"
						);
						$input_item_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
					}
					
					unset( $item );
				}
				
			}
			
			if ( Count( $error ) > 0 )
			{	$_POST[ 'proc' ] = "input";
				#var_dump( $error );
			} else
			{	
				$return_form_start = "form action=\"./\" method=\"POST\" ";
				$exec_form_start = "form action=\"./\" method=\"POST\" ";
				
				$form_end_tags = "\n";
				$form_end_tags .= "<input type=\"hidden\" name=\"shop\" value=\"".$_POST[ 'shop' ]."\">\n";
				$form_end_tags .= "<input type=\"hidden\" name=\"ar\" value=\"".$_REQUEST[ 'ar' ]."\">\n";
				$form_end_tags .= "<input type=\"hidden\" name=\"s\" value=\"".$_REQUEST[ 's' ]."\">\n";
				$form_end_tags .= "<input type=\"hidden\" name=\"h\" value=\"".$_REQUEST[ 'h' ]."\">\n";
				$form_end_tags .= "<input type=\"hidden\" name=\"i\" value=\"".$_REQUEST[ 'i' ]."\">\n";
				foreach ( $_REQUEST[ 'mail' ] as $key => $val )
				{	$form_end_tags .= "<input type=\"hidden\" name=\"mail[".$key."]\" value=\"".Str_Replace( "\"" , "&quot;" , $val )."\">\n";
					
				}
				$form_end_tags .= "</form>\n";
				
				$return_form_end_tags = "\n<input type=\"hidden\" name=\"proc\" value=\"input\">\n".$form_end_tags;
				$exec_form_end_tags = "\n<input type=\"hidden\" name=\"proc\" value=\"execute\">\n".$form_end_tags;
				
				
				
				$repl_bfr = Array
				(	"0" => "%%%--input_item_repeats--%%%"
				,	"1" => "%%%--return_form_start--%%%"
				,	"2" => "%%%--return_form_end_tags--%%%"
				,	"3" => "%%%--exec_form_start--%%%"
				,	"4" => "%%%--exec_form_end_tags--%%%"
				);
				$repl_aft = Array
				(	"0" => $input_item_repeats		# "%%%--input_item_repeats--%%%"
				,	"1" => $return_form_start		# "%%%--return_form_start--%%%"
				,	"2" => $return_form_end_tags		# "%%%--return_form_end_tags--%%%"
				,	"3" => $exec_form_start		# "%%%--exec_form_start--%%%"
				,	"4" => $exec_form_end_tags		# "%%%--exec_form_end_tags--%%%"
				);
				$prt_html = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 4 ] );
				
			}
			
		}
		
		if ( $_POST[ 'proc' ] == "input" )
		{	$form_item_repeats = "";
			$param = explode( "\n" , $cmptd[ 1 ] );
			foreach ( $param as $one )
			{	
				if ( $one != "" )
				{
					$item = explode( "::" , $one );
					
					if ( $item[ 1 ] == "1" )
					{	$item_req = $cmptd[ 7 ];
					} else
					{	$item_req = "";
					}
					
					$item_input = "";
					if ( $item[ 3 ] == "textarea" )
					{	$item_input .= "<textarea name=\"mail[".$item[ 2 ]."]\" ".$item[ 4 ].">";
						if ( isset( $_REQUEST[ 'mail' ][ $item[ 2 ] ] ) )
						{	$item_input .= Strip_tags( $_REQUEST[ 'mail' ][ $item[ 2 ] ] );
						}
						$item_input .= "</textarea>";
						
					} else
					{	
						if ( isset( $_REQUEST[ 'mail' ][ $item[ 2 ] ] ) )
						{	$item_value = Strip_tags( $_REQUEST[ 'mail' ][ $item[ 2 ] ] );
						} else
						{	$item_value = "";
						}
						$item_input .= "<input type=\"text\" name=\"mail[".$item[ 2 ]."]\" value=\"".Str_Replace( "\"" , "&quot;" , $item_value )."\" ".$item[ 4 ]." />";
						
						
					}
					
					
					$repl_bfr = Array
					(	"0" => "%%%--item_name--%%%"
					,	"1" => "%%%--item_req--%%%"
					,	"2" => "%%%--item_input--%%%"
					#,	"3" => ""
					);
					$repl_aft = Array
					(	"0" => $item[ 0 ]		# "%%%--item_name--%%%"
					,	"1" => $item_req		# "%%%--item_req--%%%"
					,	"2" => $item_input		# "%%%--item_input--%%%"
					#,	"3" => 		# "%%%--aaaa--%%%"
					);
					$form_item_repeats .= Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 3 ] );
					
				}
				
			}
			
			$form_start = "form action=\"./\" method=\"POST\" ";
			
			$form_end_tags = "\n";
			$form_end_tags .= "<input type=\"hidden\" name=\"shop\" value=\"".$_POST[ 'shop' ]."\">\n";
			$form_end_tags .= "<input type=\"hidden\" name=\"ar\" value=\"".$_REQUEST[ 'ar' ]."\">\n";
			$form_end_tags .= "<input type=\"hidden\" name=\"s\" value=\"".$_REQUEST[ 's' ]."\">\n";
			$form_end_tags .= "<input type=\"hidden\" name=\"h\" value=\"".$_REQUEST[ 'h' ]."\">\n";
			$form_end_tags .= "<input type=\"hidden\" name=\"i\" value=\"".$_REQUEST[ 'i' ]."\">\n";
			$form_end_tags .= "<input type=\"hidden\" name=\"proc\" value=\"confirm\">\n";
			#$form_end_tags .= "<input type=\"hidden\" name=\"\" value=\"\">\n";
			$form_end_tags .= "</form>\n";
			
			if ( Count( $error ) > 0 )
			{	$error_item_repeats = "";
				foreach ( $error as $error_item_one )
				{	
					$error_item_repeats .= Str_Replace( "%%%--error_item_one--%%%" , $error_item_one , $cmptd[ 9 ] );
				}
				
				$if_error_exists = Str_Replace( "%%%--error_item_repeats--%%%" , $error_item_repeats , $cmptd[ 8 ] );
			} else
			{	$if_error_exists = "";
			}
			
			$repl_bfr = Array
			(	"0" => "%%%--form_start--%%%"
			,	"1" => "%%%--form_item_repeats--%%%"
			,	"2" => "%%%--form_end_tags--%%%"
			,	"3" => "%%%--if_error_exists--%%%"
			);
			$repl_aft = Array
			(	"0" => $form_start		# "%%%--form_start--%%%"
			,	"1" => $form_item_repeats		# "%%%--form_item_repeats--%%%"
			,	"2" => $form_end_tags		# "%%%--form_end_tags--%%%"
			,	"3" => $if_error_exists		# "%%%--if_error_exists--%%%"
			);
			$prt_html = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 2 ] );
			
			
		}
		
		
		
	} else
	{	
		$prt_html = "不正なURLです。";
	}
	
	header("Content-Type:text/html;charset=shift_jis");
	echo $prt_html;
} else
{	
	echo "page doesn't exist";
}


?>