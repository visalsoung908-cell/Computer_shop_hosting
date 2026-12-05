<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PayWayService
{
    protected string $baseUrl;
    protected string $merchantId;
    protected string $apiKey;
    protected string $currency;
    protected string $callbackUrl;

    public function __construct()
    {
        $this->baseUrl = config(
            'services.payway.base_url',
            'https://checkout-sandbox.payway.com.kh'
        );

        $this->merchantId = config(
            'services.payway.merchant_id'
        );

        $this->apiKey = config(
            'services.payway.api_key'
        );

        $this->currency = config(
            'services.payway.currency',
            'USD'
        );

        $this->callbackUrl = config(
            'services.payway.callback_url'
        );
    }

    /**
     * Generate ABA PayWay KHQR
     */
    public function generateQr(array $data): array
    {
        /*
        |--------------------------------------------------------------------------
        | Basic fields
        |--------------------------------------------------------------------------
        */

        $data['req_time'] = $data['req_time']
            ?? now()->format('YmdHis');

        $data['merchant_id'] = $this->merchantId;

        $data['currency'] = $data['currency']
            ?? $this->currency;

        $data['purchase_type'] = $data['purchase_type']
            ?? 'purchase';

        $data['payment_option'] = $data['payment_option']
            ?? 'abapay_khqr';

        $data['qr_image_template'] = $data['qr_image_template']
            ?? 'template3_color';


        /*
        |--------------------------------------------------------------------------
        | Callback URL
        |--------------------------------------------------------------------------
        */

        $callbackUrl = !empty($data['callback_url'])
            ? $data['callback_url']
            : $this->callbackUrl;

        if (empty($callbackUrl)) {
            throw new \Exception(
                'PAYWAY_CALLBACK_URL is not configured.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PayWay requires callback_url to be Base64 encoded
        |--------------------------------------------------------------------------
        */

        $data['callback_url'] = base64_encode(
            $callbackUrl
        );


        /*
        |--------------------------------------------------------------------------
        | Items
        |--------------------------------------------------------------------------
        */

        if (
            isset($data['items']) &&
            is_array($data['items'])
        ) {
            $itemsJson = json_encode(
                $data['items'],
                JSON_UNESCAPED_UNICODE
            );

            if ($itemsJson === false) {
                throw new \Exception(
                    'Unable to encode PayWay items.'
                );
            }

            $data['items'] = base64_encode(
                $itemsJson
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Return deeplink
        |--------------------------------------------------------------------------
        */

        if (
            isset($data['return_deeplink']) &&
            $data['return_deeplink'] !== null &&
            $data['return_deeplink'] !== ''
        ) {
            $data['return_deeplink'] = base64_encode(
                $data['return_deeplink']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Custom fields
        |--------------------------------------------------------------------------
        */

        if (
            isset($data['custom_fields']) &&
            is_array($data['custom_fields'])
        ) {
            $customFieldsJson = json_encode(
                $data['custom_fields'],
                JSON_UNESCAPED_UNICODE
            );

            if ($customFieldsJson === false) {
                throw new \Exception(
                    'Unable to encode PayWay custom_fields.'
                );
            }

            $data['custom_fields'] = base64_encode(
                $customFieldsJson
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Return params
        |--------------------------------------------------------------------------
        */

        if (
            isset($data['return_params']) &&
            is_array($data['return_params'])
        ) {
            $returnParamsJson = json_encode(
                $data['return_params'],
                JSON_UNESCAPED_UNICODE
            );

            if ($returnParamsJson === false) {
                throw new \Exception(
                    'Unable to encode PayWay return_params.'
                );
            }

            $data['return_params'] = base64_encode(
                $returnParamsJson
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Remove old hash
        |--------------------------------------------------------------------------
        */

        unset($data['hash']);


        /*
        |--------------------------------------------------------------------------
        | Generate Hash
        |--------------------------------------------------------------------------
        */

        $data['hash'] = $this->generateQrHash(
            $data
        );


        /*
        |--------------------------------------------------------------------------
        | PayWay Generate QR URL
        |--------------------------------------------------------------------------
        */

        $url = rtrim(
            $this->baseUrl,
            '/'
        ) . '/api/payment-gateway/v1/payments/generate-qr';


        /*
        |--------------------------------------------------------------------------
        | Send Request
        |--------------------------------------------------------------------------
        */
        $response = Http::connectTimeout(30)
            ->timeout(60)
            ->acceptJson()
            ->asJson()
            ->withOptions([
                'force_ip_resolve' => 'v4',
            ])
            ->post($url, $data);
        /*
        |--------------------------------------------------------------------------
        | HTTP Error
        |--------------------------------------------------------------------------
        */

        if (!$response->successful()) {
            throw new \Exception(
                'PayWay HTTP ' .
                    $response->status() .
                    ': ' .
                    $response->body()
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Decode Response
        |--------------------------------------------------------------------------
        */

        $result = $response->json();

        if (!is_array($result)) {
            throw new \Exception(
                'Invalid PayWay response: ' .
                    $response->body()
            );
        }


        /*
        |--------------------------------------------------------------------------
        | PayWay API Error
        |--------------------------------------------------------------------------
        */

        if (
            isset($result['status']['code']) &&
            (string)$result['status']['code'] !== '0'
        ) {
            $message =
                $result['status']['message']
                ?? 'PayWay QR generation failed.';

            throw new \Exception(
                'PayWay Error: ' . $message
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Return success response
        |--------------------------------------------------------------------------
        */

        return $result;
    }
    /**
     * Generate QR API Hash
     *
     * IMPORTANT:
     * Hash order must follow PayWay QR API order.
     */
    protected function generateQrHash(array $data): string
    {
        $beforeHash =
            ($data['req_time'] ?? '') .
            ($data['merchant_id'] ?? '') .
            ($data['tran_id'] ?? '') .
            ($data['amount'] ?? '') .
            ($data['items'] ?? '') .
            ($data['first_name'] ?? '') .
            ($data['last_name'] ?? '') .
            ($data['email'] ?? '') .
            ($data['phone'] ?? '') .
            ($data['purchase_type'] ?? '') .
            ($data['payment_option'] ?? '') .
            ($data['callback_url'] ?? '') .
            ($data['return_deeplink'] ?? '') .
            ($data['currency'] ?? '') .
            ($data['custom_fields'] ?? '') .
            ($data['return_params'] ?? '') .
            ($data['payout'] ?? '') .
            ($data['lifetime'] ?? '') .
            ($data['qr_image_template'] ?? '');

        return base64_encode(
            hash_hmac(
                'sha512',
                $beforeHash,
                $this->apiKey,
                true
            )
        );
    }


    /**
     * Check Transaction
     *
     * Used as fallback when callback has not arrived yet.
     */
    public function checkTransaction(
        string $tranId
    ): array {

        /*
        |--------------------------------------------------------------------------
        | Request time
        |--------------------------------------------------------------------------
        */

        $reqTime = now()->format('YmdHis');

        /*
        |--------------------------------------------------------------------------
        | Data
        |--------------------------------------------------------------------------
        */

        $data = [
            'req_time' => $reqTime,
            'merchant_id' => $this->merchantId,
            'tran_id' => $tranId,
        ];


        /*
        |--------------------------------------------------------------------------
        | Hash
        |--------------------------------------------------------------------------
        */

        $beforeHash =
            $data['req_time'] .
            $data['merchant_id'] .
            $data['tran_id'];

        $data['hash'] = base64_encode(
            hash_hmac(
                'sha512',
                $beforeHash,
                $this->apiKey,
                true
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Check Transaction 2 Endpoint
        |--------------------------------------------------------------------------
        */

        $url = rtrim(
            $this->baseUrl,
            '/'
        ) . '/api/payment-gateway/v1/payments/check-transaction-2';


        /*
        |--------------------------------------------------------------------------
        | Send Request
        |--------------------------------------------------------------------------
        */

        $response = Http::timeout(30)
            ->acceptJson()
            ->asJson()
            ->post(
                $url,
                $data
            );


        /*
        |--------------------------------------------------------------------------
        | HTTP Error
        |--------------------------------------------------------------------------
        */

        if (!$response->successful()) {
            throw new \Exception(
                'PayWay HTTP ' .
                    $response->status() .
                    ': ' .
                    $response->body()
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Decode
        |--------------------------------------------------------------------------
        */

        $result = $response->json();

        if (!is_array($result)) {
            throw new \Exception(
                'Invalid PayWay response: ' .
                    $response->body()
            );
        }


        return $result;
    }
}
