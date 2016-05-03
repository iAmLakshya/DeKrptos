<?php
require_once'functions.php';
	/**
	** 1. ////////////////
	** 2. First Successful Refer
	** 3. 
	* 4. aquaricy 100%
	** 5. First Person to Solve levels
	** 6. 1k Tries
	--** 7. First challange Won
	** 8. Got Rank 1 on leaderboard first time
	** 9. /////////////// 
	--** 10. first challenge
	** 11. first 100 logins
	**/

function badges($userid/*,$levelid*/){
	$data=fetchData('users','*','`userid` = '.$userid);
	$badges=fetchData('rewarded_badge','*','`userId` = '.$userid);
	$hisher='her';
	if ($data['gender']=='male') {
		$hisher='his';
	}

	if ( $data['notl']>=100 ) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=11');
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '11', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			 $feed=$data['name'] ." Just got a new badge for `First 100 Logins`";
			feeder($userid,6,$feed);
		}
	}

	if ( $data['numberOfChallenges']>=1) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=10');
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '10', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			 $feed=$data['name'] ." Just got a new badge `First challenge` for having $hisher first challenge";
			feeder($userid,6,$feed);
		}
		
	}

	if ( $data['hits']>=1000) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=6');
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '6', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			 $feed=$data['name'] ." Just got a new badge `1K Tries` for having $hisher first 1000 Tries on DeKrptos";
			feeder($userid,6,$feed);
		}
		
	}

	if ( $data['nocWon']>=1) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=7');
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '7', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			$feed=$data['name'] ." Just got a new badge `First challenge Won` for winning $hisher first challenge on DeKrptos";
			feeder($userid,6,$feed);
		}
		
	}

	if ( $data['nur1']>=1) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=8');
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '8', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			 $feed=$data['name'] ." Just got a new badge `First Time Rank 1` for having  first rank on DeKrptos";
			feeder($userid,6,$feed);
		}
		
	}

	if ( $data['refers']>=1) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=2');
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '2', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			 $feed=$data['name'] ." Just got a new badge `First Successful Refer` for having refering user (s) to DeKrptos";
			feeder($userid,6,$feed);
		}
		
	}

	if ( ($data['lvlid']%5)==0) {
		$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=5'.$data['lvlid']);
		if ($check=='0') {
			$sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '5".$data['lvlid']."', CURRENT_TIMESTAMP);";
			$query=mysql_query($sql);
			 $feed=$data['name'] ." Just got a new badge `Solving 5 Strek` for solving level ".$data['lvlid']." on DeKrptos";
			feeder($userid,6,$feed);
		}
		
	}


}


?>