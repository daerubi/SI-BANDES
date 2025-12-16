<?php
// web/helpers/whatsapp_helper.php

class WhatsAppHelper {
    
    // Configuration for generic API (Example using Fonnte, Twilio, or similar)
    // Replace with actual API Endpoint and Token
    private static $api_url = "https://api.fonnte.com/send"; 
    private static $api_token = "zqn3pND6wgbbDQh8j8Kf"; // User needs to configure this

    /**
     * Send generic message
     */
    public static function sendMessage($target, $message) {
        // Validation
        if (empty($target) || empty($message)) return false;

        // Ensure International Format (Indonesian)
        $target = self::formatNumber($target);

        // API Call Simulation / Implementation
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => self::$api_url,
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
          ),
          CURLOPT_HTTPHEADER => array(
            'Authorization: ' . self::$api_token
          ),
        ));

        // Uncomment below to actually send if token is present
        // $response = curl_exec($curl);
        // curl_close($curl);
        
        // FOR DEMO: Always return true and log it
        error_log("WA_SEND to $target: $message");
        return true; 
    }

    /**
     * Send OTP Code
     */
    public static function sendOTP($target, $otp) {
        $message = "Kode OTP Anda adalah: *$otp*\n\nJangan berikan kode ini kepada siapapun.";
        return self::sendMessage($target, $message);
    }

    /**
     * Format Number to 62xxx
     */
    private static function formatNumber($number) {
        $number = preg_replace('/[^0-9]/', '', $number);
        if (strpos($number, '0') === 0) {
            $number = '62' . substr($number, 1);
        }
        return $number;
    }
}
?>
