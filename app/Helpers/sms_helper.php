<?php
// app/Helpers/sms_helper.php

function sendSMSOTP($target, $otp, $pdo)
{
    // Normalize target number
    $target = preg_replace('/[^0-9]/', '', $target);

    try {
        $stmt = $pdo->prepare('SELECT config_key, config_value FROM ' . DB_PREFIX . "system_config WHERE config_key IN ('sms_api_key', 'zenziva_userkey', 'zenziva_passkey')");
        $stmt->execute();
        $configs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $userkey = $configs['zenziva_userkey'] ?? '';
        $passkey = $configs['zenziva_passkey'] ?? '';
    } catch (Exception $e) {
        $userkey = $passkey = '';
    }

    $message = "Kode OTP SI-BANDES Anda: $otp. Jangan berikan kode ini kepada siapapun.";

    if (empty($userkey)) {
        error_log("SIMULATION SMS OTP for $target: $otp");
        return ['status' => true, 'message' => 'Simulasi SMS Terkirim'];
    }

    // Zenziva SMS API
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://console.zenziva.net/reguler/api/sendsms/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array(
            'userkey' => $userkey,
            'passkey' => $passkey,
            'to' => $target,
            'message' => $message
        ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);

    $res = json_decode($response, true);
    if (isset($res['status']) && ($res['status'] == 1 || $res['status'] == 'success')) {
        return ['status' => true, 'message' => 'SMS Berhasil dikirim'];
    }

    return ['status' => false, 'message' => $res['text'] ?? 'Gagal kirim SMS'];
}
