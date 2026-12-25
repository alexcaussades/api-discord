<?php

namespace App\Services;

use RuntimeException;

class CryptageService
{
    private const PREFIX = 'xchacha20:v1:';

    private string $key;

    public function __construct()
    {
        $encodedKey = config('security.data_key');
        $key = is_string($encodedKey)
            ? base64_decode($encodedKey, true)
            : false;

        if ($key === false || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
            throw new RuntimeException('Clé de cryptage invalide.');
        }

        $this->key = $key;
    }

    public function crypter(string $texte): string
    {
        $nonce = random_bytes(
            SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES
        );

        $chiffre = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
            $texte,
            null,
            $nonce,
            $this->key
        );

        return self::PREFIX . base64_encode($nonce . $chiffre);
    }

    public function decrypter(string $donnee): string
    {
        if (!str_starts_with($donnee, self::PREFIX)) {
            throw new RuntimeException('Format de cryptage invalide.');
        }

        $contenu = base64_decode(
            substr($donnee, strlen(self::PREFIX)),
            true
        );

        if (
            $contenu === false ||
            strlen($contenu) < SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES
            + SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_ABYTES
        ) {
            throw new RuntimeException('Données chiffrées invalides.');
        }

        $nonce = substr(
            $contenu,
            0,
            SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES
        );

        $chiffre = substr(
            $contenu,
            SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES
        );

        $texte = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
            $chiffre,
            null,
            $nonce,
            $this->key
        );

        if ($texte === false) {
            throw new RuntimeException('Décryptage impossible : données altérées ou mauvaise clé.');
        }

        return $texte;
    }
}
