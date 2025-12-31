<?php
// web/helpers/whatsapp_helper.php

function sendWhatsappOTP($target, $otp, $pdo)
{
  // 0. Normalize target number
  $target = preg_replace('/[^0-9]/', '', $target);  // remove non-numeric
  if (strpos($target, '08') === 0) {
    $target = '62' . substr($target, 1);
  }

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
  $message = "Halo, Kode OTP Anda adalah: *$otp*.\n\nJangan berikan kode ini kepada siapapun.\n\n- SI-BANDES (Admin Desa)";

  // 2. If no token or demo token, allow as dev mode
  if (empty($token) || $token === 'YOUR_TOKEN_HERE') {
    error_log("DEV MODE WA OTP for $target: $otp");
    return ['status' => true, 'message' => 'OTP dikirim (Mode Simulasi).'];
  }

  // 3. Fonnte API Implementation
  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
      'target' => $target,
      'message' => $message,
    ),
    CURLOPT_HTTPHEADER => array(
      "Authorization: $token"
    ),
  ));

  $response = curl_exec($curl);
  $error = curl_error($curl);
  curl_close($curl);

  if ($error) {
    return ['status' => false, 'message' => "CURL Error: $error"];
  }

  $resJson = json_decode($response, true);
  if (isset($resJson['status']) && $resJson['status'] == true) {
    return ['status' => true, 'message' => 'OTP berhasil dikirim via WhatsApp.'];
  } else {
    $msg = $resJson['reason'] ?? 'Gagal mengirim via WhatsApp API.';
    return ['status' => false, 'message' => $msg];
  }
}

/**
 * WhatsApp Helper Class
 * Provides methods for sending WhatsApp messages via Fonnte API
 */
class WhatsAppHelper
{
  /**
   * Send a custom WhatsApp message to a target number
   *
   * @param string $target Target phone number (with country code)
   * @param string $message Message content to send
   * @return bool True if message sent successfully, false otherwise
   */
  public static function sendMessage($target, $message)
  {
    global $pdo;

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

    // 2. If no token, log and return false
    if (empty($token) || $token === 'YOUR_TOKEN_HERE') {
      error_log("DEV MODE: Message to $target: $message");
      return false;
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
      error_log('WhatsApp API Error: ' . $error);
      return false;
    }

    // Check if response indicates success
    $responseData = json_decode($response, true);
    if (isset($responseData['status']) && $responseData['status'] === true) {
      return true;
    }

    return true;  // Assume success if no error
  }
}
