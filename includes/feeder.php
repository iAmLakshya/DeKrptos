<?php
	/*FEED TYPES:
		1.LEVEL CROSS     1
		2.ACCOUNT ACTIVATED AND JOINED  1
		3.GOT DISQUALIFIED              1
		4.GOT REFERED                	1
		5.REINSTATED                    TO DO!!
		6.COUSTOM*/


	function feeder ($userid,$feedtyp,$coustomFeed)
	{  	
		$sql="SELECT * FROM `users` WHERE `userid` = $userid";
		$query=mysql_query($sql) or die(mysql_error()	);
		$row=mysql_fetch_assoc($query);
		$name=$row['name'];
		$name=ucwords($name);
		$level=$row['lvlid'];
		$state=$row['state'];
		$dq=$row['dq'];
		$ref=$row['ref'];
		$gender=$row['gender'];
		if ($gender=='male') {
			$hisHer="his";
			$himHer="him";
			$heShe="he";
		}else{
			$hisHer="her";
			$himHer="her";
			$heShe="she";
		}

		switch ($feedtyp) {
			case '1':
				$feed="$name Just beated the level $level !! ";
				break;
			case '2':
				if ($state=="pending") {
					$feed="$name just joined our awesome DeKrptos community! Lets welcome $himHer ";
				}else
					$feed="$name Just got $hisHer  account activated and working lets say $himHer All The Best for the exciting levels $heShe have to play! ";
				break;
			case '3':
				$feed="$name got disqualifid for invalid activity and we expect you to play fare.";
				break;
			case '4':
				$query="SELECT `name` FROM `users` WHERE `userid` = $ref";
				$row=mysql_fetch_assoc(mysql_query($query));
				$refer=$row['name'];
				$feed="$name just got refered by $refer by rewarding $refer 50 xps!! ";
				break;
			case '5':
				$feed="$name just got $hisHer account reinstated and we are very sorry $name for any discomfort you have faced";
				break;
			case '6':
				$feed=$coustomFeed;
				break;
			default:
				$feed="Feeds overloaded !! : Error> Feed120x5 You can ignore this error but if you continue to see this the please report this error on reporting station for DeKrptos at <a href=\"$siteurl/reporing-station\">$siteurl/reporing-station</a> ";
				break;
		}

		$sql="INSERT INTO `dekrptos`.`feeds` (`feed_id`, `userid`, `feed`, `time`) VALUES (NULL, '$userid', '$feed', CURRENT_TIMESTAMP);";
		$query=mysql_query($sql);
	}
?>