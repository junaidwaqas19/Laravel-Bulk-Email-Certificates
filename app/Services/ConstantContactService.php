<?php
// app/Services/ConstantContactService.php

namespace App\Services;

use GuzzleHttp\Client;

class ConstantContactService
{
    protected $apiKey;
    protected $accessToken;
    protected $apiBaseUri = 'https://api.cc.email/v3';

    public function __construct()
    {
        $this->apiKey = config('app.CONSTANT_CONTACT_API_KEY');
        $this->accessToken = config('app.CONSTANT_CONTACT_ACCESS_TOKEN');
    }

    public function sendEmailWithAttachment($emailData)
    {
        $client = new Client([
            'base_uri' => $this->apiBaseUri,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json',
            ],
        ]);

        $recipientEmail = $emailData['recipientEmail'];
        $subject = $emailData['subject'];
        $content = $emailData['content'];
        $pdfAttachment = $emailData['pdfAttachment'];

        // Construct the email payload
        $payload = [
            'from' => 'your_email@example.com',
            'subject' => $subject,
            'content' => $content,
            'attachments' => [
                [
                    'file_name' => 'certificate.pdf',
                    'file_content' => $pdfAttachment,
                ],
            ],
            'personalizations' => [
                [
                    'to' => [
                        [
                            'email' => $recipientEmail,
                        ],
                    ],
                ],
            ],
        ];

        // Send the email using the Constant Contact API
        $response = $client->post('/email/bulk', [
            'json' => $payload,
        ]);

        // Handle the API response as needed
        // ...
    }
}
