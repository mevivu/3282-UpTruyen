<?php

namespace App\Services;

use Illuminate\Http\Request;
use Google_Client;
use Google\Service\Gmail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class EmailService
{
    public $googleClient;
    private $gmailService;

    public function __construct()
    {
        $this->googleClient = new Google_Client();
        $this->googleClient->setAuthConfig(storage_path('app/google-credentials.json'));
        $this->googleClient->addScope(Gmail::GMAIL_READONLY);
        $this->googleClient->setAccessType('offline');

        $this->gmailService = new Gmail($this->googleClient);
    }

    public function getInbox(Request $request)
    {
        $page = (int) $request->input('page', 1);
        // Force Gmail-like pagination of 50 per page
        $limit = 50;

        // Cache key for better performance
        $cacheKey = "gmail_inbox_page_{$page}_limit_{$limit}";

        return Cache::remember($cacheKey, 300, function () use ($page, $limit) {
            try {
                $user = 'me'; // Current authenticated user

                // Gmail API doesn't support offset-based pagination
                // We need to use pageToken for proper pagination
                // We'll store tokens per page in session to allow back/forward navigation
                $tokensSessionKey = "gmail_page_tokens_{$limit}";
                $pageTokens = Session::get($tokensSessionKey, []);

                // Reset tokens when at page 1 to keep navigation consistent
                if ($page === 1) {
                    $pageTokens = [1 => null];
                    Session::put($tokensSessionKey, $pageTokens);
                }

                $pageToken = $pageTokens[$page] ?? null;

                // Get message list with maxResults (Gmail API controls the actual limit)
                $listParams = [
                    'maxResults' => $limit,
                    'q' => 'in:inbox',
                ];

                // Add pageToken if we have one (for pagination beyond first page)
                if (!empty($pageToken)) {
                    $listParams['pageToken'] = $pageToken;
                }

                $messagesList = $this->gmailService->users_messages->listUsersMessages($user, $listParams);

                $emails = [];
                $messages = $messagesList->getMessages();

                if ($messages) {
                    foreach ($messages as $message) {
                        // Lightweight request: metadata only
                        $messageDetail = $this->gmailService->users_messages->get($user, $message->getId(), [
                            'format' => 'metadata',
                            'metadataHeaders' => ['From', 'Subject', 'Date']
                        ]);

                        $headers = $messageDetail->getPayload()->getHeaders();
                        $from = $this->getHeaderValue($headers, 'From');
                        $subject = $this->getHeaderValue($headers, 'Subject');
                        $date = $this->getHeaderValue($headers, 'Date');

                        $emails[] = [
                            'id' => $message->getId(),
                            'from' => $from,
                            'subject' => $subject,
                            'date' => $date ? date('d-m-Y H:i:s', strtotime($date)) : null,
                            'snippet' => $messageDetail->getSnippet(),
                        ];
                    }
                }

                // Gmail API provides approximate total count
                $totalMessages = $messagesList->getResultSizeEstimate() ?? count($emails);
                $nextPageToken = $messagesList->getNextPageToken();

                // Store next page token for forward navigation
                if (!empty($nextPageToken)) {
                    $pageTokens[$page + 1] = $nextPageToken;
                    Session::put($tokensSessionKey, $pageTokens);
                }

                return [
                    'emails' => $emails,
                    'pagination' => [
                        'current_page' => $page,
                        'per_page' => $limit,
                        'total' => $totalMessages,
                        'has_next_page' => !empty($nextPageToken),
                        'has_prev_page' => $page > 1,
                        'next_page_token' => $nextPageToken,
                        'requested_limit' => $limit
                    ]
                ];
            } catch (\Exception $e) {
                return [
                    'error' => 'Failed to fetch emails: ' . $e->getMessage(),
                    'emails' => [],
                    'pagination' => [
                        'current_page' => $page,
                        'per_page' => 0,
                        'total' => 0,
                        'has_next_page' => false,
                        'next_page_token' => null,
                        'requested_limit' => $limit
                    ]
                ];
            }
        });
    }

    public function getEmailDetail(string $id): array
    {
        try {
            $user = 'me';
            $messageDetail = $this->gmailService->users_messages->get($user, $id, [
                'format' => 'full'
            ]);

            $headers = $messageDetail->getPayload()->getHeaders();
            $from = $this->getHeaderValue($headers, 'From');
            $subject = $this->getHeaderValue($headers, 'Subject');
            $date = $this->getHeaderValue($headers, 'Date');
            $body = $this->getMessageBody($messageDetail->getPayload());

            return [
                'id' => $id,
                'from' => $from,
                'subject' => $subject,
                'date' => $date ? date('d-m-Y H:i:s', strtotime($date)) : null,
                'body' => $body,
                'snippet' => $messageDetail->getSnippet(),
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'Failed to fetch email: ' . $e->getMessage(),
            ];
        }
    }

    private function getHeaderValue($headers, $name)
    {
        foreach ($headers as $header) {
            if ($header->getName() === $name) {
                return $header->getValue();
            }
        }
        return null;
    }

    private function getMessageBody($payload)
    {
        // Hàm đệ quy để tìm nội dung HTML hoặc plain text
        $findContent = function ($part) use (&$findContent) {
            if ($part->getParts()) {
                // Duyệt qua các phần con
                foreach ($part->getParts() as $subPart) {
                    if ($subPart->getMimeType() === 'text/html') {
                        $data = $subPart->getBody()->getData();
                        return base64url_decode($data);
                    }
                }
                foreach ($part->getParts() as $subPart) {
                    if ($subPart->getMimeType() === 'text/plain') {
                        $data = $subPart->getBody()->getData();
                        // Chuyển plain text thành HTML
                        $plainText = base64url_decode($data);
                        return '<div>' . nl2br(htmlspecialchars($plainText)) . '</div>';
                    }
                }
                // Đệ quy nếu có các phần lồng nhau
                foreach ($part->getParts() as $subPart) {
                    if ($subPart->getParts()) {
                        $result = $findContent($subPart);
                        if ($result) {
                            return $result;
                        }
                    }
                }
            }
            return '';
        };

        $body = '';

        // Kiểm tra nếu email có nhiều phần (multipart)
        if ($payload->getParts()) {
            $body = $findContent($payload);
        } else {
            // Nếu email chỉ có một phần
            if ($payload->getBody()->getData()) {
                $data = $payload->getBody()->getData();
                $body = base64url_decode($data);
                // Nếu không phải HTML, bọc nội dung trong thẻ HTML
                if ($payload->getMimeType() !== 'text/html') {
                    $body = '<div>' . nl2br(htmlspecialchars($body)) . '</div>';
                }
            }
        }

        // Nếu không có nội dung, trả về HTML mặc định
        return $body ?: '<div>No content available</div>';
    }
}

// Helper function for base64 URL decoding
if (!function_exists('base64url_decode')) {
    function base64url_decode($data)
    {
        return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));
    }
}
