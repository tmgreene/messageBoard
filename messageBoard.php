<!-- Message Board Project -->
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Message Board</title>
	<link rel="stylesheet" href="styles.css" />
</head>
<body>
	<h1>Post a Message</h1>
	<?php  
		// check to see if the page was loaded based on submitting the form
		if(isset($_POST["submit"])) {
			$name = stripslashes($_POST["name"]);
			$subject = stripslashes($_POST["subject"]);
			$message = stripslashes($_POST["message"]);

			// Replace any '~' characters with a dash character
			$name = str_replace("~", "-", $name);
			$subject = str_replace("~", "-", $subject);
			$message = str_replace("~", "-", $message);

			// merge the data in the 3 variables to one string
			$messageRecord = "$name~$subject~$message\n";

			// variable that is our script's reference to the file where messages get stored
			$messageFile = fopen("messages.txt", "a");

			if($messageFile === false) {
				echo "<p style='color: red;'>There was an ERROR in saving your message!</p>";
			} else {
				fwrite($messageFile, $messageRecord);
				fclose($messageFile);
				echo "<p style='color: green;'>Your message has been saved!</p>";
			} // end of nested IF/ELSE

		} // end of form submit IF statement
	?>
	<form action="messageBoard.php" method="post">
		<label for="uname" style="font-weight: bold;">Name:</label>
		<input type="text" name="name" id="uname">
		<label for="subj" style="font-weight: bold;">Subject:</label>
		<input type="text" name="subject" id="subj">
		<br/>
		<br/>
		<textarea name="message" rows="6" cols="80" style="resize: none;"></textarea>
		<br/>
		<br/>
		<button type="reset" name="reset">Reset Form</button>
		<button type="submit" name="submit">Post Message</button>
	</form>
	<br/>
	<a href="messageList.php">View Messages</a>
</body>
</html>