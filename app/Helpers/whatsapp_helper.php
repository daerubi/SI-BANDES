<?php
// app/Helpers/whatsapp_helper.php
// Multi-Vendor WhatsApp OTP Helper

function sendWhatsappOTP($target, $otp, $pdo)
{
  // Normalize target number
  $target = preg_replace('/[^0-9]/', '', $target);
  if (strpos($target, '08') === 0) {
    $target = '62' . substr($target, 1);
  }

  // Get Configuration
  try {
    $stmt = $pdo->prepare('SELECT config_key, config_value FROM ' . DB_PREFIX . "system_config WHERE config_key IN ('whatsapp_api_token', 'otp_provider', 'nusagateway_token', 'nusagateway_device', 'pabbly_webhook_url', 'zenziva_userkey', 'zenziva_passkey')");
    $stmt->execute();
    $configs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    $provider = $configs['otp_provider'] ?? 'fonnte';
    $token = $configs['whatsapp_api_token'] ?? '';
  } catch (Exception $e) {
    $provider = 'fonnte';
    $token = '';
  }

  $message = "Halo, Kode OTP Anda adalah: *$otp*.\n\nJangan berikan kode ini kepada siapapun.\n\n- SI-BANDES (Admin Desa)";

  // Simulation Mode
  if (empty($token) && $provider === 'fonnte') {
    error_log("SIMULATION WA OTP for $target: $otp");
    return ['status' => true, 'message' => 'OTP dikirim (Mode Simulasi).'];
  }

  if ($provider === 'fonnte') {
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.fonnte.com/send',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POSTFIELDS => array('target' => $target, 'message' => $message),
      CURLOPT_HTTPHEADER => array("Authorization: $token"),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    $res = json_decode($response, true);
    return (isset($res['status']) && $res['status']) ? ['status' => true, 'message' => 'OK'] : ['status' => false, 'message' => $res['reason'] ?? 'Error Fonnte'];
  } else if ($provider === 'zenziva') {
    $userkey = $configs['zenziva_userkey'] ?? '';
    $passkey = $configs['zenziva_passkey'] ?? '';
    $url = 'https://console.zenziva.net/waapi/api/sendMessage/';
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POSTFIELDS => array('userkey' => $userkey, 'passkey' => $passkey, 'to' => $target, 'message' => $message),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    $res = json_decode($response, true);
    return (isset($res['status']) && ($res['status'] == 1 || $res['status'] == 'success')) ? ['status' => true, 'message' => 'OK'] : ['status' => false, 'message' => $res['text'] ?? 'Error Zenziva'];
  } else if ($provider === 'nusagateway') {
    $n_token = $configs['nusagateway_token'] ?? '';
    $n_device = $configs['nusagateway_device'] ?? '';
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://nusagateway.com/api/send-message.php',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POSTFIELDS => array('token' => $n_token, 'device' => $n_device, 'number' => $target, 'message' => $message),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    $res = json_decode($response, true);
    return (isset($res['status']) && $res['status'] == 'success') ? ['status' => true, 'message' => 'OK'] : ['status' => false, 'message' => $res['message'] ?? 'Error Nusagateway'];
  } else if ($provider === 'pabbly') {
    $webhook = $configs['pabbly_webhook_url'] ?? '';
    if (empty($webhook))
      return ['status' => false, 'message' => 'Webhook URL Pabbly kosong'];
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => $webhook,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => json_encode(array('number' => $target, 'otp' => $otp, 'message' => $message)),
      CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    return ['status' => true, 'message' => 'Dikirim ke Pabbly'];
  }

  return ['status' => false, 'message' => 'Provider tidak dikenal'];
}

class WhatsAppHelper
{
  public static function sendMessage($target, $message)
  {
    global $pdo;
    // Basic Fonnte support for general messages
    $stmt = $pdo->prepare('SELECT config_value FROM ' . DB_PREFIX . "system_config WHERE config_key = 'whatsapp_api_token'");
    $stmt->execute();
    $token = $stmt->fetchColumn();
    if (!$token)
      return false;

    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.fonnte.com/send',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POSTFIELDS => array('target' => $target, 'message' => $message),
      CURLOPT_HTTPHEADER => array("Authorization: $token"),
    ));
    $res = curl_exec($curl);
    curl_close($curl);
    return true;
  }
}
