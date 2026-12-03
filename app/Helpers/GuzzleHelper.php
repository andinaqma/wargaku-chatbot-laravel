<?php

namespace App\Helpers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class GuzzleHelper
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('services.api.base_uri'), // Atur base URI jika diperlukan
            'timeout'  => 10.0,  // Timeout 10 detik
        ]);
    }

    /**
     * Mengirimkan permintaan GET menggunakan Guzzle
     *
     * @param string $uri
     * @param array $query
     * @param array $headers
     * @return mixed
     */
    public function get($uri, $query = [], $headers = [])
    {
        try {
            $response = $this->client->request('GET', $uri, [
                'query'   => $query,
                'headers' => $headers
            ]);

            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Mengirimkan permintaan POST menggunakan Guzzle
     *
     * @param string $uri
     * @param array $data
     * @return mixed
     */
    public function post($uri, $data = [])
    {
        try {
            $response = $this->client->request('POST', $uri, [
                'form_params' => $data
            ]);

            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Menangani pengecualian yang ditimbulkan oleh Guzzle
     *
     * @param RequestException $e
     * @return array
     */
    private function handleException(RequestException $e)
    {
        return [
            'status' => false,
            'message' => $e->getMessage(),
            'response' => $e->hasResponse() ? json_decode($e->getResponse()->getBody(), true) : null,
        ];
    }
}
