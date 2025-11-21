<?php
namespace App\Services;
use GuzzleHttp\Client;

class WhatsappService {
    public function send($phone, $message){
        $token = config('services.wa.token');
        $phoneId = config('services.wa.phone_id');
        if(!$token || !$phoneId) return false;
        $client = new Client();
        $payload = [
            'messaging_product'=>'whatsapp',
            'to'=>$phone,
            'type'=>'text',
            'text'=>['body'=>$message]
        ];
        $res = $client->post("https://graph.facebook.com/v16.0/{$phoneId}/messages", [
            'headers'=>['Authorization'=>'Bearer '.$token],
            'json'=>$payload
        ]);
        return $res->getStatusCode() == 200;
    }
}
