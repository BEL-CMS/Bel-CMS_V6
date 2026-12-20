<?php
#######################################################
# $Security = new \BelCMS\Core\Security();
# // Chiffrement
# $email = $Security->encrypt('contact@example.com');
# // Déchiffrement
# $email = $Security->decrypt($email);
# // Mot de passe
# $hash = $Security->passwordHash('MonMotDePasse');
# if ($Security->passwordVerify('MonMotDePasse', $hash)) {
# echo 'Mot de passe correct';
# }
# // Cookie
# $Security->setCookie(
# 'belcms_user',
# ['id' => 15, 'username' => 'Stive'],
# 86400
# );
// Lecture
# $user = $Security->getCookie('belcms_user');
#######################################################
#######################################################
/**                                                   #
 * Bel-CMS [Content management system]                #
 * @version 6.0.0 [PHP8.5]                            #
 * @link https://bel-cms.dev                          #
 * @license MIT license                               #
 * @author as Stive - stive@determe.be                #
*/                                                    #
#######################################################
declare(strict_types=1);                              #
#######################################################
namespace BelCMS\Core;                                #
#######################################################
use BelCMS\Core\BDD;                                  #
use \RuntimeException;                                #
#######################################################
class Security
{
    private string $cipher = 'aes-256-gcm';
    private string $dataKey;

    public function __construct(?string $installationKey = null)
    {
        $installationKey ??= isset($_SESSION['CONFIG']['API_KEY']) ? $_SESSION['CONFIG']['API_KEY'] : '';
        if (!is_string($installationKey) || strlen($installationKey) !== 32) {
            throw new RuntimeException(
                'La clé unique de BelCMS doit contenir exactement 32 caractères.'
            );
        }

        $this->dataKey = hash(
            'sha256',
            $installationKey,
            true
        );
    }

    public function encrypt(string $text): string
    {
        $nonce = random_bytes(12);
        $tag = '';

        $encrypted = openssl_encrypt(
            $text,
            $this->cipher,
            $this->dataKey,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag
        );

        if ($encrypted === false) {
            throw new RuntimeException(
                'Erreur pendant le chiffrement.'
            );
        }

        return base64_encode(
            $nonce . $tag . $encrypted
        );
    }

    public function decrypt(string $text): string|false
    {
        $data = base64_decode($text, true);

        if ($data === false || strlen($data) < 28) {
            return false;
        }

        $nonce = substr($data, 0, 12);
        $tag = substr($data, 12, 16);
        $encrypted = substr($data, 28);

        return openssl_decrypt(
            $encrypted,
            $this->cipher,
            $this->dataKey,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag
        );
    }

    public function passwordHash(string $password): string
    {
        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        if ($hash === false) {
            throw new RuntimeException(
                'Erreur de hashage du mot de passe.'
            );
        }

        return $hash;
    }

    public function passwordVerify(
        string $password,
        string $hash
    ): bool {
        return password_verify($password, $hash);
    }

    public function passwordNeedsRehash(string $hash): bool
    {
        return password_needs_rehash(
            $hash,
            PASSWORD_DEFAULT
        );
    }

    public function setCookie(
        string $name,
        mixed $value,
        int $expires = 3600,
        bool $secure = true
    ): bool {
        $expiration = time() + $expires;

        $payload = json_encode([
            'value' => $value,
            'expires' => $expiration
        ]);

        if ($payload === false) {
            return false;
        }

        return setcookie(
            $name,
            $this->encrypt($payload),
            [
                'expires' => $expiration,
                'path' => '/',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );
    }

    public function getCookie(string $name): mixed
    {
        if (!isset($_COOKIE[$name])) {
            return null;
        }

        $decrypted = $this->decrypt($_COOKIE[$name]);

        if ($decrypted === false) {
            return null;
        }

        $data = json_decode($decrypted, true);

        if (
            !is_array($data) ||
            !isset($data['expires']) ||
            !array_key_exists('value', $data) ||
            !is_int($data['expires']) ||
            $data['expires'] < time()
        ) {
            return null;
        }

        return $data['value'];
    }

    public function deleteCookie(
        string $name,
        bool $secure = true
    ): bool {
        unset($_COOKIE[$name]);

        return setcookie($name, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
}

