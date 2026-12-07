<?php
if(isset($_POST['sendMails']))
{
 $name = $_POST['name'];
 $email = $_POST['email'];
 $subject = $_POST['subject'];
 $message = $_POST['message'];

	
	sendMail($message,$name,$message,$email);
}


function strip_crlf($string)
{
    return str_replace("\r\n", "", $string);
}

function sendMail($subjectx,$namex,$messagex,$emailx)
{
//recipient
$to = 'info@samuraiagro.com';

//sender
$from = 'info@samuraiagro.com';
$fromName = "samuraiagro.com";

$cc='';
$bcc='';


//email subject
$subject = 'Contact Form '.$subjectx; 

//attachment file path
$file = "";

//email body content
$htmlContent = $emailx."<br>".$messagex;

//header for sender info
$headers = "From: $fromName"." <".$from.">";

// Cc email

if($cc!='')
$headers .= "\nCc: ".$cc;

// Bcc email
if($bcc!='')
$headers .= "\nBcc: ".$bcc;


//boundary 
$semi_rand = md5(time()); 
$mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 

//headers for attachment 
$headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\""; 

//multipart boundary 
$message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
"Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n"; 

//preparing attachment
if(!empty($file) > 0){
    if(is_file($file)){
        $message .= "--{$mime_boundary}\n";
        $fp =    @fopen($file,"rb");
        $data =  @fread($fp,filesize($file));

        @fclose($fp);
        $data = chunk_split(base64_encode($data));
        $message .= "Content-Type: application/octet-stream; name=\"".basename($file)."\"\n" . 
        "Content-Description: ".basename($file)."\n" .
        "Content-Disposition: attachment;\n" . " filename=\"".basename($file)."\"; size=".filesize($file).";\n" . 
        "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
    }
}


$message .= "--{$mime_boundary}--";
$returnpath = "-f" . $from;

//send email
$mail = @mail($to, $subject, $message, $headers, $returnpath); 

//email sending status
echo $mail?"1":"0";
}

?>
