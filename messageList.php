<!-- Message Board Project -->
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Message Board</title>
	<link rel="stylesheet" href="liststyles.css"/>
</head>
<body>
	<h1>Message Board</h1>
	<?php		
		if(isset($_GET["action"])){
			if(file_exists("messages.txt") === true && filesize("messages.txt") != 0){
				$messageArray = file("messages.txt");

				// switch statement to determine which feature was clicked on
				switch($_GET["action"]) {
					case "Delete First":
						array_shift($messageArray);
						break;
					case "Delete Last":
						array_pop($messageArray);
						break;
					case "Delete Message":
						if(isset($_GET["message"])){
							array_splice($messageArray, $_GET["message"], 1);
						}

						break;
					case "Sort Ascending":
						sort($messageArray);
						break;
					case "Sort Descending":
						rsort($messageArray);
						break;
						
				} // end of SWITCH statement	

				// this for when ALL messages have been deleted
				if(count($messageArray) > 0) {
					$newMessages = implode($messageArray);
					$messageStore = fopen("messages.txt", "w");
					if($messageStore === false) {
						echo "<p style='color: red;'>There was an ERROR updating the message file!</p>";
					} else {
						fwrite($messageStore, $newMessages);
						fclose($messageStore);
					}
				} else {
					// we are here when $messageArray is EMPTY
					unlink("messages.txt");
				} // end of IF/ELSE statement	

			} // end of file checking IF statement
		} // end of initial IF statement	

		if(!file_exists("messages.txt") || filesize("messages.txt") === 0){
			echo "<p>There are currently no messages posted.</p>";
		} else {
			$messageArray = file("messages.txt");
			echo "<table style='background-color: lightgray;' border='1' width='100%'>\n";
			$count = count($messageArray);
			for($i = 0; $i < $count; ++$i) {
				$CurrMsg = explode("~", $messageArray[$i]);
				echo "<tr>\n";
				echo "<th width='5%'>", ($i + 1), "</th>\n";
				echo "<td width='85%'><span style='font-weight: bold'>Subject:</span> ", htmlentities($CurrMsg[1]), "<br/>\n";
				echo "<span style='font-weight: bold'>Name:</span> ", htmlentities($CurrMsg[0]), "<br/>\n";
				echo "<span style='font-weight: bold; text-decoration: underline;'>Message:</span> ", htmlentities($CurrMsg[2]), "</td>\n";
				echo "<td width='10%,' style='text-align=center'><a href='messageList.php?action=Delete%20Message&essage=$i'>Delete This Message</a></td>\n";
				echo "</tr>\n";
			} // end of FOR loop
			echo "</table>\n";
		} // end of IF/ELSE
	?>
	<p><a href="messageBoard.php">Post New Message</a></p>
	<p><a href="messageList.php?action=Delete%20First">Delete First Message</a></p>
	<p><a href="messageList.php?action=Delete%20Last">Delete Last Message</a></p>
	<p><a href="messageList.php?action=Sort%20Ascending">Sort Names A-Z</a></p>
	<p><a href="messageList.php?action=Sort%20Descending">Sort Names Z-A</a></p>
</body>
</html>


