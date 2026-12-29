<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use GuzzleHttp\Client;
use Illuminate\Support\Carbon;
use RuntimeException;

class FirestoreService
{
    private Client $http;
    private string $projectId;
    private string $databaseId;
    private string $credentialsPath;
    private array|string|null $credentialsValue;

    public function __construct()
    {
        $this->projectId = (string) config('services.firebase.project_id');
        $this->databaseId = (string) config('services.firebase.firestore_database', '(default)');
        $credentials = (string) config('services.firebase.credentials');
        $credentialsJson = env('FIREBASE_CREDENTIALS_JSON');
        $this->credentialsPath = str_starts_with($credentials, '/')
            || preg_match('/^[A-Za-z]:[\\\\\\/]/', $credentials) === 1
                ? $credentials
                : base_path($credentials);
        $this->credentialsValue = $credentialsJson
            ? json_decode($credentialsJson, true)
            : $this->credentialsPath;
        $this->http = new Client(['timeout' => 30]);

        if (!$this->projectId || (
            is_string($this->credentialsValue) && !is_file($this->credentialsValue)
        ) || (
            is_array($this->credentialsValue) && !isset($this->credentialsValue['private_key'])
        )) {
            throw new RuntimeException('Konfigurasi atau credential Firebase Firestore tidak tersedia.');
        }
    }

    public function put(string $collection, string $documentId, array $data): void
    {
        $url = $this->documentUrl($collection, $documentId);

        $this->http->patch($url, [
            'headers' => [
                'Authorization' => 'Bearer '.$this->accessToken(),
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'fields' => $this->convertFields($this->sanitize($data)),
            ],
        ]);
    }

    public function delete(string $collection, string $documentId): void
    {
        $this->http->delete($this->documentUrl($collection, $documentId), [
            'headers' => [
                'Authorization' => 'Bearer '.$this->accessToken(),
            ],
        ]);
    }

    public function testConnection(): void
    {
        $collection = '_kitamitra_connection_test';
        $documentId = 'connection';
        $this->put($collection, $documentId, [
            'connected' => true,
            'tested_at' => now()->toIso8601String(),
        ]);
        $this->delete($collection, $documentId);
    }

    private function documentUrl(string $collection, string $documentId): string
    {
        $collection = rawurlencode($collection);
        $documentId = rawurlencode($documentId);

        return "https://firestore.googleapis.com/v1/projects/{$this->projectId}"
            ."/databases/{$this->databaseId}/documents/{$collection}/{$documentId}";
    }

    private function accessToken(): string
    {
        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/datastore',
            $this->credentialsValue
        );
        $token = $credentials->fetchAuthToken();

        if (!isset($token['access_token'])) {
            throw new RuntimeException('Gagal mendapatkan access token Google Firebase.');
        }

        return $token['access_token'];
    }

    private function sanitize(array $data): array
    {
        unset($data['password'], $data['remember_token']);

        return $data;
    }

    private function convertFields(array $data): array
    {
        $fields = [];

        foreach ($data as $key => $value) {
            $fields[(string) $key] = $this->convertValue($value);
        }

        return $fields;
    }

    private function convertValue(mixed $value): array
    {
        if ($value === null) {
            return ['nullValue' => null];
        }

        if (is_bool($value)) {
            return ['booleanValue' => $value];
        }

        if (is_int($value)) {
            return ['integerValue' => (string) $value];
        }

        if (is_float($value)) {
            return ['doubleValue' => $value];
        }

        if ($value instanceof Carbon) {
            return ['timestampValue' => $value->toISOString()];
        }

        if ($value instanceof \DateTimeInterface) {
            return ['timestampValue' => \Illuminate\Support\Carbon::instance($value)->toISOString()];
        }

        if (is_array($value)) {
            $arrayValues = [];
            foreach ($value as $item) {
                $arrayValues[] = $this->convertValue($item);
            }

            return ['arrayValue' => ['values' => $arrayValues]];
        }

        return ['stringValue' => (string) $value];
    }
}
