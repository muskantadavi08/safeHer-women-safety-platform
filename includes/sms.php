<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

class SMSService {

    /**
     * Send SMS via Fast2SMS (India) or Twilio
     */
    public static function send(string $phone, string $message, int $alertId = null, int $userId = 0): bool {
        if (!SMS_ENABLED) return false;

        $phone   = self::normalizePhone($phone);
        $success = USE_FAST2SMS
            ? self::sendFast2SMS($phone, $message)
            : self::sendTwilio($phone, $message);

        // Log regardless of success
        self::logSMS($alertId, $userId, $phone, $message, $success ? 'sent' : 'failed');
        return $success;
    }

    /**
     * Send SOS alert to ALL emergency contacts of a user
     */
    public static function sendSOSToContacts(int $userId, int $alertId, float $lat, float $lng, string $addressText): void {
        $pdo      = db();
        $contacts = $pdo->prepare('SELECT contact_name, phone FROM emergency_contacts WHERE user_id = ?');
        $contacts->execute([$userId]);
        $rows     = $contacts->fetchAll();

        $user = $pdo->prepare('SELECT full_name FROM users WHERE id = ?');
        $user->execute([$userId]);
        $userData = $user->fetch();
        $name     = $userData['full_name'] ?? 'Someone';

        $mapLink  = "https://maps.google.com/?q={$lat},{$lng}";
        $msg      = "🚨 SOS ALERT from {$name}!\n"
                  . "Location: {$addressText}\n"
                  . "Map: {$mapLink}\n"
                  . "Sent via SafeHer. Please call immediately.";

        foreach ($rows as $contact) {
            self::send($contact['phone'], $msg, $alertId, $userId);
        }
    }

    // ---- Fast2SMS (India DLT) --------------------------------
    private static function sendFast2SMS(string $phone, string $message): bool {
        $url  = 'https://www.fast2sms.com/dev/bulkV2';
        $body = json_encode([
            'route'   => 'q',
            'message' => $message,
            'numbers' => $phone,
        ]);
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'authorization: ' . FAST2SMS_API_KEY,
                'Content-Type: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        $err      = curl_error($ch);
        curl_close($ch);
        if ($err) { error_log('Fast2SMS cURL error: ' . $err); return false; }
        $data = json_decode($response, true);
        return isset($data['return']) && $data['return'] === true;
    }

    // ---- Twilio ----------------------------------------------
    private static function sendTwilio(string $phone, string $message): bool {
        $url  = 'https://api.twilio.com/2010-04-01/Accounts/' . TWILIO_ACCOUNT_SID . '/Messages.json';
        $data = http_build_query([
            'From' => TWILIO_FROM_NUMBER,
            'To'   => '+91' . $phone,
            'Body' => $message,
        ]);
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN,
        ]);
        $response = curl_exec($ch);
        $err      = curl_error($ch);
        curl_close($ch);
        if ($err) { error_log('Twilio cURL error: ' . $err); return false; }
        $res = json_decode($response, true);
        return isset($res['sid']);
    }

    private static function logSMS(?int $alertId, int $userId, string $phone, string $msg, string $status): void {
        try {
            db()->prepare('INSERT INTO sms_logs (alert_id, user_id, recipient_phone, message_body, status) VALUES (?,?,?,?,?)')
               ->execute([$alertId, $userId, $phone, $msg, $status]);
        } catch (Exception $e) {
            error_log('SMS log error: ' . $e->getMessage());
        }
    }

    private static function normalizePhone(string $phone): string {
        return preg_replace('/\D/', '', $phone);
    }
}
