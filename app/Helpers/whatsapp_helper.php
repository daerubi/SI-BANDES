<?php
// Basic helper for backwards compatibility
function sendWhatsappOTP($target, $otp, $pdo)
{
    $message = "Halo, Kode OTP Anda adalah: *$otp*.\n\nJangan berikan kode ini kepada siapapun.\n\n- SI-BANDES (Admin Desa)";
    return WhatsAppHelper::send($target, $message);
}

class WhatsAppHelper
{
    public static function send($target, $message)
    {
        global $pdo;

        // Normalize target number
        $target = preg_replace('/[^0-9]/', '', $target);
        if (strpos($target, '08') === 0) {
            $target = '62' . substr($target, 1);
        }

        // Get Configuration from system_config
        try {
            $stmt = $pdo->prepare('SELECT config_key, config_value FROM ' . DB_PREFIX . "system_config WHERE config_key IN ('whatsapp_api_token', 'otp_provider', 'nusagateway_token', 'nusagateway_device', 'pabbly_webhook_url', 'zenziva_userkey', 'zenziva_passkey')");
            $stmt->execute();
            $configs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

            $provider = $configs['otp_provider'] ?? 'fonnte';
            $token = $configs['whatsapp_api_token'] ?? '';
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Config Error: ' . $e->getMessage()];
        }

        // Simulation Mode check (if no token provided for Fonnte)
        if (empty($token) && $provider === 'fonnte') {
            error_log("WA SIMULATION to $target: $message");
            return ['status' => true, 'message' => 'Simulasi Berhasil'];
        }

        switch ($provider) {
            case 'fonnte':
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => 'https://api.fonnte.com/send',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POSTFIELDS => ['target' => $target, 'message' => $message],
                    CURLOPT_HTTPHEADER => ["Authorization: $token"],
                ]);
                $response = curl_exec($curl);
                curl_close($curl);
                $res = json_decode($response, true);
                return (isset($res['status']) && $res['status']) ? ['status' => true] : ['status' => false, 'message' => $res['reason'] ?? 'Fonnte Error'];

            case 'zenziva':
                $userkey = $configs['zenziva_userkey'] ?? '';
                $passkey = $configs['zenziva_passkey'] ?? '';
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => 'https://console.zenziva.net/waapi/api/sendMessage/',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POSTFIELDS => ['userkey' => $userkey, 'passkey' => $passkey, 'to' => $target, 'message' => $message],
                ]);
                $response = curl_exec($curl);
                curl_close($curl);
                $res = json_decode($response, true);
                return (isset($res['status']) && ($res['status'] == 1 || $res['status'] == 'success')) ? ['status' => true] : ['status' => false, 'message' => $res['text'] ?? 'Zenziva Error'];

            case 'nusagateway':
                $n_token = $configs['nusagateway_token'] ?? '';
                $n_device = $configs['nusagateway_device'] ?? '';
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => 'https://nusagateway.com/api/send-message.php',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POSTFIELDS => ['token' => $n_token, 'device' => $n_device, 'number' => $target, 'message' => $message],
                ]);
                $response = curl_exec($curl);
                curl_close($curl);
                $res = json_decode($response, true);
                return (isset($res['status']) && $res['status'] == 'success') ? ['status' => true] : ['status' => false, 'message' => $res['message'] ?? 'Nusagateway Error'];

            case 'pabbly':
                $webhook = $configs['pabbly_webhook_url'] ?? '';
                if (empty($webhook))
                    return ['status' => false, 'message' => 'Pabbly Webhook Error'];
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => $webhook,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode(['number' => $target, 'message' => $message]),
                    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                ]);
                curl_exec($curl);
                curl_close($curl);
                return ['status' => true];

            default:
                return ['status' => false, 'message' => 'Provider Unknown'];
        }
    }

    // Keep original method name for backward compatibility in some views
    public static function sendMessage($target, $message)
    {
        $res = self::send($target, $message);
        return $res['status'] ?? false;
    }
}
