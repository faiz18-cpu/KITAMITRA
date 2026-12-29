<?php

namespace App\Services;

use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Factory;

class FirebaseAuthService
{
    public function auth(): FirebaseAuth
    {
        return app(Factory::class)->createAuth();
    }

    public function registerUser(string $email, string $password, string $name): string
    {
        $user = $this->auth()->createUser([
            'email' => $email,
            'password' => $password,
            'displayName' => $name,
            'emailVerified' => false,
        ]);

        return $user->uid;
    }

    public function deleteUser(string $uid): void
    {
        $this->auth()->deleteUser($uid);
    }

    public function login(string $email, string $password): string
    {
        $result = $this->auth()->signInWithEmailAndPassword($email, $password);

        return $this->auth()->getUserByEmail($email)->uid;
    }
}
