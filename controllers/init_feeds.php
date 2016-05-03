<?php
 include '../includes/feeder.php';
 require_once '../includes/config.php';
if (isset($_GET['numberOfFeeds'])) {
	$limit = $_GET['numberOfFeeds'];	
	if ($limit=='all') {
		$sql="SELECT * FROM `feeds` ORDER BY `feed_id` DESC ";
	}else {
		$sql="SELECT * FROM `feeds` ORDER BY `feed_id` DESC Limit $limit";
	}

	 $results = mysql_query($sql);
	 $numrows=mysql_num_rows($results);
	 for ($i=1; $i<= $numrows; $i++) { 
	 	$row = mysql_fetch_array($results);
	 	$feed = $row['feed'];
	 	$time = $row['time'];
	 	$time = str_replace('.000000', '', $time);
	 	$time = trim($time);

	 	echo "<blockquote id=\"feed\">$feed<cite>$time</cite></blockquote>";
	 }
}else{
	 $sql="SELECT * FROM `feeds` ORDER BY `feed_id` DESC Limit 2";
	 $results = mysql_query($sql);
	 $numrows=mysql_num_rows($results);
	 for ($i=1; $i<= $numrows; $i++) { 
	 	$row = mysql_fetch_array($results);
	 	$feed = $row['feed'];
	 	$time = $row['time'];
	 	$time = str_replace('.000000', '', $time);
	 	$time = trim($time);

	 	echo "<blockquote id=\"$i\">$feed<cite>$time</cite></blockquote>";
	 }
}

mysql_close($connect);
?>