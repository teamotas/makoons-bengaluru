<?php
include_once('db.php');
ob_start();

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Initialize variables to hold form data
$name = $email = $phone = $city = $state = $land = $message = '';

// Process the form when it is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $land = $_POST['land'];
    $message = trim($_POST['message']);

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($city) || empty($state) || empty($land) || empty($message)) {
        // Redirect back to index.html with an error message
        header("Location: index.html");
        exit;
    } else {
        // Prepare SQL statement
        $sql = "INSERT INTO contact (name, email, phone, city, state, land, message) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        // Execute the statement
        if ($stmt->execute([$name, $email, $phone, $city, $state, $land, $message])) {


            require_once "Mail.php";
			$from = 'The Asian School <theasianschool@gmail.com>';   
			$to = "theasianschool@gmail.com,adword@webiantdigital.in"; //recipient mail id  
			// $cc = "adword@webiantdigital.in"; //recipient mail id*/
			$subject='Enquiry from ('.$name.')';
			$body='<p>Enquiry details</p>'.
					'<table>'.
					'<tr><td>Name:</td><td>'.$name.'</td></tr>'.
					'<tr><td>Phone:</td><td>'.$phone.'</td></tr>'.
					'<tr><td>Email:</td><td>'.$email.'</td></tr>'.
                    '<tr><td>City:</td><td>'.$city.'</td></tr>'.
                    '<tr><td>State:</td><td>'.$state.'</td></tr>'.
                    '<tr><td>Land Available:</td><td>'.$land.'</td></tr>'.
					'<tr><td>Message:</td><td>'.$message.'</td></tr>'.
					'</table>'.
					'<p>Thanks</p>';
			$host = "ssl://sharedlinux-new.cloudhostdns.net"; //where the mail id exists
			$port = "465";
			$username = "mail@webiantdigitalindia.in"; //your mail id
			$password = "Veno84_03"; //password of this mail id
			$debug = "true";

			$headers = array ('MIME-Version'=>'1.0','Content-type'=>'text/html', 'charset'=>'iso-8859-1','From' =>$from,'To' => $to,'Subject' => $subject);
			// Set content-type header for sending HTML email

			$smtp = Mail::factory('smtp',
			array ('host' => $host,
			'port' => $port,
			'auth' => true,
			'username' => $username,
			'password' => $password));

			$mail = $smtp->send($to, $headers, $body);

			$from2 = 'The Asian School <theasianschool@gmail.com>'; //your mail id 
			$to2 = $email; //recipient mail id
			$subject2='Thank you';
			$body2='<p>Thanks for Enquiry. Our Representative will get in touch with you shortly</p>';
			$host = "ssl://sharedlinux-new.cloudhostdns.net"; //where the mail id exists
			$port = "465";
			$username = "mail@webiantdigitalindia.in"; //your mail id
			$password = "Veno84_03"; //password of this mail id
			$debug = "true";
			$headers2 = array ('MIME-Version'=>'1.0','Content-type'=>'text/html', 'charset'=>'iso-8859-1','From' => $from2,'To' => $to2,'Subject' => $subject2);

			// Set content-type header for sending HTML email
			$smtp = Mail::factory('smtp',
			array ('host' => $host,
			'port' => $port,
			'auth' => true,
			'username' => $username,
			'password' => $password));
			$mail = $smtp->send($to2, $headers2, $body2); 

			sendmessage($name, $email, $phone, $city, $state, $land, $message);
            

            // Redirect to thankyou.html on success
            header("Location: thankyou.html");
            exit;
        } else {
            // Redirect back to index.html on failure
            header("Location: index.html");
            exit;
        }
    }
}

function sendmessage($name, $email, $phone, $city, $state, $land, $message){

	$message="New Enquiry Submitted:Name:".$name.",Email:".$email.",Phone:".$phone.",City:".$city.",State:". $state.",Land Availability:". $land." Message:".$message." From The Asian School";
	$message=strip_tags($message);
	$message=str_replace("&","and",str_replace(" ","%20",$message));
	$message=preg_replace( "/\r|\n/", "", $message);
	
	$url="http://www.smsjust.com/sms/user/urlsms.php?username=webiantdigital&pass=Varun@1234&senderid=MAKOON&dest_mobileno=8840321202&message=".$message."&response=Y";

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	
	curl_setopt($ch, CURLOPT_HEADER, 1);
	
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	$response=curl_exec($ch);
	$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
	$responsebody = substr($response, $header_size);
	if(curl_errno($ch))
	{
		echo 'Curl error: ' . curl_error($ch); 
	}
	curl_close($ch);
}
?>
