<?php

include( "/drd/_com/data_federation.php" );
include( "/drd/_com/db_ai_id_clm.php" );


class mysql{
	var $connection;
	var $data_federation;
	var $db_ai_id_clm;
	var $sv_code;

	function __construct($db_addr,$db_user,$db_pass,$use_db)
	{	global $data_federation;
		global $db_ai_id_clm;
			
			$this->data_federation = $data_federation;
			$this->db_ai_id_clm = $db_ai_id_clm;
			$this->sv_code = "610";
			
			$this->connect($db_addr,$db_user,$db_pass,$use_db);
	}

	function destructor(){
			$this->disconnect();
	}

	function connect($db_addr,$db_user,$db_pass,$use_db){
			$this->connection = mysqli_connect($db_addr,$db_user,$db_pass);
			
			if ( !$this->connection )
			{	
				$subject = "busy サイトエラー On ".$_SERVER[ 'SERVER_NAME' ];
				
				$message = "mysqlエラーがありました。\n\n";
				$message .= $_SERVER[ 'SERVER_NAME' ].$_SERVER[ 'PHP_SELF' ]."\n";
				$message .= "?".$_SERVER[ 'QUERY_STRING' ]."\n\n";
				$message .= " referer=".$_SERVER[ 'HTTP_REFERER' ]."\n\n";
				$message .= " ua=".$_SERVER[ 'HTTP_USER_AGENT' ]."\n\n";
				$message .= " ip=".$_SERVER[ 'REMOTE_ADDR' ]."\n\n";
				$message .= " host=".gethostbyaddr( $_SERVER[ 'REMOTE_ADDR' ] )."\n\n";
				
				$from_addr = "webmaster@ts".$this->sv_code.".sares-server.net";
				$from_name = "[".$this->sv_code."] busy mysql";
				
				$headers  = "MIME-Version: 1.0 \n" ;
				$headers .= "From: " .
						"".mb_encode_mimeheader (mb_convert_encoding($from_name,"ISO-2022-JP","AUTO")) ."" .
						"<".$from_addr."> \n";
				$headers .= "Reply-To: " .
						"".mb_encode_mimeheader (mb_convert_encoding($from_name,"ISO-2022-JP","AUTO")) ."" .
						"<".$from_addr."> \n";
				$headers .= "Content-Type: text/plain;charset=ISO-2022-JP \n";
				
				$body = mb_convert_encoding($message, "ISO-2022-JP","AUTO");
				
				$sendmail_params  = "-f ".$from_addr;
				
				mb_language("ja");
				$subject = mb_convert_encoding($subject, "ISO-2022-JP","AUTO");
				$subject = mb_encode_mimeheader($subject);
				
				#$result = mail("sqlerror@sas-aki.jp", $subject, $body, $headers, $sendmail_params);
#				echo "\n<hr />".$sql."<hr />\n";
#				mb_send_mail("sasaki@studio-ares.jp",$subject,$message);
				#mb_send_mail("sqlerror@sas-aki.jp",$subject,$message);
				
				die( "ただいま、サイトが混雑しております。<br />少しだけ時間を空けて再度アクセスしてください。<br />" );
			}
			
			mysqli_select_db( $this->connection ,  $use_db );
	}

	function disconnect(){
			mysqli_close($this->connection);
	}

	function select($clm,$tbl,$where="",$ext=""){
			$sql = "SELECT ".$clm." FROM ".$tbl;
			if($where != ""){
				$sql .= " WHERE ".$where;
			}
			if($ext != ""){
				$sql .= " ".$ext;
			}
//print_r($sql."<br>");
		return $this->query($sql);
	}

	function insert($tbl,$set,$ext=""){
			foreach($set as $key => $val){
				$clm[] = $key;
				$value[] = $val;
			}
			$sql = "INSERT INTO ".$tbl;
			$sql .= " (".implode(',',$clm).")";
			$sql .= " VALUES (".implode(',',$value).")";
			if($ext != ""){
				$sql .= " ".$ext;
			}
//print_r($sql."<br>");
			$rtn = $this->query($sql);
			
			##################################
			# slaveへ流す
			if ( isset( $this->db_ai_id_clm[ $tbl ] ) )
			{	
				$id_clm = $this->db_ai_id_clm[ $tbl ];
				$id_val = mysqli_insert_id( $this->connection );
				$sql = "INSERT INTO ".$tbl;
				$sql .= " (".$id_clm.",".implode(',',$clm).")";
				$sql .= " VALUES (".$id_val.",".implode(',',$value).")";
				if($ext != "")
				{	$sql .= " ".$ext;
				}
			}
			
			#echo $sql;
			#echo "<br /><br />";
			#exit;
			
				# sql文完成
			#流す $sql
			foreach ( $this->data_federation[ 'slave' ] as $one )
			{	
				$url = "https://".$one[ 'domain' ]."/db_federation_utf.php";
				
				#$url .= "?qs=".base64_encode( $sql );
				#file_get_contents( $url );
				
				$postfields = Array
				(	"qs" => base64_encode( $sql )
				);
				$data = http_build_query( $postfields , "" , "&" );
				
				$options = array
				(	// HTTPコンテキストオプションをセット
					'http' => array
					(	'method'  => 'POST'
					,	'header'  => 'Content-Type: application/x-www-form-urlencoded'
					,	'content' => $data
					)
				);
				$context = stream_context_create( $options );
				$contents = file_get_contents( $url , false , $context );
				
				$subject = "db_fed ".$_SERVER[ 'SERVER_NAME' ];
				$message = $url."\n\n";
				$message .= $contents."\n\n";
				$message .= $postfields[ 'qs' ]."\n\n";
			#	mb_send_mail("sqlerror@sas-aki.jp",$subject,$message);

				
				
				#$command = "/usr/bin/curl -s '".$url."' >/dev/null";
			#	$ch = curl_init();
			#	curl_setopt( $ch , CURLOPT_URL , $url );
			#	$postfields = Array
			#	(	"qs" => base64_encode( $sql )
			#	);
			#	
			#	curl_setopt( $ch , CURLOPT_POST , 1 );
			#	curl_setopt( $ch , CURLOPT_POSTFIELDS , $postfields );
			#	curl_exec( $ch );
			#	
			#	unset( $ch );
				
				#echo $command;
				#exit;
				
				#exec( $command );
				
			}
			##################################
			
			
		return $rtn;
	}

	function update($tbl,$set,$where,$ext=""){
			foreach($set as $key => $val){
				$upd_set[] = $key." = ".$val;
			}
			$sql = "UPDATE ".$tbl;
			$sql .= " SET ".implode(' , ',$upd_set);
			$sql .= " WHERE ".$where;
			if($ext != ""){
				$sql .= " ".$ext;
			}
			$rtn = $this->query($sql);
//print_r($sql);
			#流す $sql
			foreach ( $this->data_federation[ 'slave' ] as $one )
			{	
				$url = "http://".$one[ 'domain' ]."/db_federation_utf.php";
				#$url .= "?qs=".base64_encode( $sql );
				
				#$command = "/usr/bin/curl -s '".$url."' >/dev/null";
				$ch = curl_init();
				curl_setopt( $ch , CURLOPT_URL , $url );
				$postfields = Array
				(	"qs" => base64_encode( $sql )
				);
				
				curl_setopt( $ch , CURLOPT_POST , 1 );
				curl_setopt( $ch , CURLOPT_POSTFIELDS , $postfields );
				curl_exec( $ch );
				
				unset( $ch );
				
				#echo $command;
				#exit;
				
				#exec( $command );
				
			}
			##################################
		return $rtn;
	}

	function delete($tbl,$where,$ext=""){
			$sql = "DELETE FROM ".$tbl;
			$sql .= " WHERE ".$where;
			if($ext != ""){
				$sql .= " ".$ext;
			}
			$rtn = $this->query($sql);
//print_r($sql);
			#流す $sql
			foreach ( $this->data_federation[ 'slave' ] as $one )
			{	
				$url = "http://".$one[ 'domain' ]."/db_federation_utf.php";
				#$url .= "?qs=".base64_encode( $sql );
				
				#$command = "/usr/bin/curl -s '".$url."' >/dev/null";
				$ch = curl_init();
				curl_setopt( $ch , CURLOPT_URL , $url );
				$postfields = Array
				(	"qs" => base64_encode( $sql )
				);
				
				curl_setopt( $ch , CURLOPT_POST , 1 );
				curl_setopt( $ch , CURLOPT_POSTFIELDS , $postfields );
				curl_exec( $ch );
				
				unset( $ch );
				
				#echo $command;
				#exit;
				
				#exec( $command );
				
			}
			##################################
		return $rtn;
	}

	function query($sql){
			$rtn = mysqli_query( $this->connection , $sql );
			$this->errorCheck( $sql );
		return $rtn;
	}

	function errorCheck($sql){
			if ( $error = mysqli_error( $this->connection ) )
			{
				#echo $sql."<hr />\n";
				#exit($error);
				if ( preg_match( "/Too many connections/" , $error ) )
				{	$subject = "busy サイトエラー On ".$_SERVER[ 'SERVER_NAME' ];
				} else
				{	$subject = "sql サイトエラー On ".$_SERVER[ 'SERVER_NAME' ];
				}
				$message = "mysqlエラーがありました。\n\n";
				$message .= $_SERVER[ 'SERVER_NAME' ].$_SERVER[ 'PHP_SELF' ]."\n";
				$message .= "?".$_SERVER[ 'QUERY_STRING' ]."\n\n";
				$message .= $error."\n\n";
				$message .= $sql."\n\n";
				$message .= " referer=".$_SERVER[ 'HTTP_REFERER' ]."\n\n";
				$message .= " ua=".$_SERVER[ 'HTTP_USER_AGENT' ]."\n\n";
				$message .= " ip=".$_SERVER[ 'REMOTE_ADDR' ]."\n\n";
				$message .= " host=".gethostbyaddr( $_SERVER[ 'REMOTE_ADDR' ] )."\n\n";
				
				$from_addr = "webmaster@ts".$this->sv_code.".sares-server.net";
				$from_name = "[".$this->sv_code."] mysql_error";
				
				$headers  = "MIME-Version: 1.0 \n" ;
				$headers .= "From: " .
						"".mb_encode_mimeheader (mb_convert_encoding($from_name,"ISO-2022-JP","AUTO")) ."" .
						"<".$from_addr."> \n";
				$headers .= "Reply-To: " .
						"".mb_encode_mimeheader (mb_convert_encoding($from_name,"ISO-2022-JP","AUTO")) ."" .
						"<".$from_addr."> \n";
				$headers .= "Content-Type: text/plain;charset=ISO-2022-JP \n";
				
				$body = mb_convert_encoding($message, "ISO-2022-JP","AUTO");
				
				$sendmail_params  = "-f ".$from_addr;
				
				mb_language("ja");
				$subject = mb_convert_encoding($subject, "ISO-2022-JP","AUTO");
				$subject = mb_encode_mimeheader($subject);
				
				$result = mail("sqlerror@sas-aki.jp", $subject, $body, $headers, $sendmail_params);
				
#				echo "\n<hr />".$sql."<hr />\n";
#				mb_send_mail("sasaki@studio-ares.jp",$subject,$message);
			#	mb_send_mail("sqlerror@sas-aki.jp",$subject,$message);
				
				if ( preg_match( "/Too many connection/" , $error ) )
				{	echo "ただいま、サイトが混雑しております。<br />";
					echo "少しだけ時間を空けて再度アクセスしてください。<br />";
					
				} else if ( preg_match( "/Deadlock found/" , $error ) )
				{	echo "ただいま、サイトが混雑しております。<br />";
					echo "少しだけ時間を空けて再度アクセスしてください。<br />";
					
				} else
				{	echo "Error.";
					echo "<a href='/'>index</a>";
				}
				exit;
			}
	}

	function simpleFetchAssoc ( $rtn )
	{		$result = Array();
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$result[] = $data;
			}
				return $result;
	}

	function makeINSERTsql( $tbl , $set , $ext = "" )
	{		foreach ( $set as $key => $val )
			{	$clm[] = $key;
				$value[] = $val;
			}
			$sql = "INSERT INTO ".$tbl;
			$sql .= " (".implode( "," , $clm ).")";
			$sql .= " VALUES (".implode( "," , $value ).")";
			if ( $ext != "" )
			{	$sql .= " ".$ext;
			}
			
		return $sql;
	}


	function makeUPDATEsql( $tbl , $set , $where , $ext = "" )
	{		foreach ( $set as $key => $val )
			{	$upd_set[] = $key." = ".$val;
			}
			$sql = "UPDATE ".$tbl;
			$sql .= " SET ".implode( " , " , $upd_set );
			$sql .= " WHERE ".$where;
			if ( $ext != "" )
			{	$sql .= " ".$ext;
			}
			
		return $sql;
	}

}

?>
