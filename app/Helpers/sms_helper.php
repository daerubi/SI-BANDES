<?php
// app/Helpers/sms_helper.php

/**
 * Send OTP via Free SMS Gateway (Simulated or Public API)
 */
function sendSMSOTP($target, $otp, $pdo)
{
    // Normalize target number
    if (strpos($target, '08') === 0) {
        $target = '62' . substr($target, 1);
    }

    $message = "SI-BANDES: Kode OTP Anda adalah $otp. Rahasiakan kode ini.";

    // 1. Get Configuration for SMS
    try {
        $stmt = $pdo->prepare('SELECT config_value FROM ' . DB_PREFIX . "system_config WHERE config_key = 'sms_api_key'");
        $stmt->execute();
        $apiKey = $stmt->fetchColumn();
    } catch (Exception $e) {
        $apiKey = '';
    }

    // 2. Implementation for Free SMS (Example using a placeholder for free service)
    // In this case, we'll log it for 'gratis' mode if no API key is provided,
    // or use a service like Mediusms/Zenziva if configured.

    if (empty($apiKey)) {
        // Log to database for user to see in verify page if 'gratis' and no API
        error_log("FREE SMS OTP for $target: $otp");
        return ['status' => true, 'message' => 'OTP dikirim via Jalur Gratis (Simulasi).'];
    }

    // Example implementation for a common ID SMS Gateway (Zenziva/Fonnte SMS)
    $curl = curl_init();
    // This is just a placeholder implementation
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.zenziva.net/smasapi/sendSMS',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'userkey' => $apiKey,
            'passkey' => 'YOUR_PASSKEY',  // Should be in config too
            'to' => $target,
            'message' => $message,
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
