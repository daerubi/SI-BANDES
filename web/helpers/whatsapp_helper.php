<?php
// web/helpers/whatsapp_helper.php

function sendWhatsappOTP($target, $otp, $pdo)
{
  // 1. Get Configuration
  try {
    $stmt = $pdo->prepare('SELECT config_value FROM ' . DB_PREFIX . "system_config WHERE config_key = 'whatsapp_api_token'");
    $stmt->execute();
    $dbToken = $stmt->fetchColumn();

    // Use DB token if exists, otherwise use the provided hardcoded token
    $token = !empty($dbToken) ? $dbToken : 'zqn3pND6wgbbDQh8j8Kf';
  } catch (Exception $e) {
    $token = 'zqn3pND6wgbbDQh8j8Kf';
  }

  // Default message
  $message = "Halo, Kode OTP Anda adalah: *$otp*.\n\nJangan berikan kode ini kepada siapapun.\n\n- SI-BANDES";

  // 2. If no token, log validation and return false (but true for dev environment to proceed)
  if (empty($token) || $token === 'YOUR_TOKEN_HERE') {
    // Fallback for development: Log the OTP so user can see it
    error_log("DEV MODE OTP for $target: $otp");
    return ['status' => false, 'message' => 'Token WA belum dikonfigurasi. Cek Log Server untuk OTP (Dev Mode).'];
  }

  // 3. Fonnte API Implementation
  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
      'target' => $target,
      'message' => $message,
      'countryCode' => '62',
    ),
    CURLOPT_HTTPHEADER => array(
      "Authorization: $token"
    ),
  ));

  $response = curl_exec($curl);
  $error = curl_error($curl);
  curl_close($curl);

  if ($error) {
    return ['status' => false, 'message' => $error];
  }

  return ['status' => true, 'response' => $response];
}
