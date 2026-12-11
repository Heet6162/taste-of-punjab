<?php
/**
 * password_compat.php
 * -----------------------------------------------------------------
 * WAMP Server 2.4 ships PHP 5.4.x, and PHP only added the native
 * password_hash() / password_verify() / password_needs_rehash()
 * functions in PHP 5.5.0. That mismatch is exactly what causes:
 *
 *   Fatal error: Call to undefined function password_hash()
 *
 * This file adds those three functions ONLY if they don't already
 * exist, so:
 *   - On WAMP 2.4 / PHP 5.4 -> the functions below are used.
 *   - On PHP 5.5+ / newer WAMP or XAMPP -> PHP's native, faster
 *     functions are used instead and this file does nothing.
 *
 * It is a trimmed version of the widely-used "password_compat"
 * library (ircmaxell/password_compat) and produces the exact same
 * $2y$ bcrypt hash format, so hashes created on one PHP version
 * remain valid if you later upgrade PHP.
 *
 * Usage: just require/include this file once, before any call to
 * password_hash()/password_verify(). It is already wired into
 * config/db.php, so every page that includes db.php gets it for
 * free — no other change needed anywhere else in the project.
 * -----------------------------------------------------------------
 */

if (!defined('PASSWORD_BCRYPT')) {
    define('PASSWORD_BCRYPT', 1);
}
if (!defined('PASSWORD_DEFAULT')) {
    define('PASSWORD_DEFAULT', PASSWORD_BCRYPT);
}

if (!function_exists('password_hash')) {

    function password_hash($password, $algo, array $options = array()) {

        if (!function_exists('crypt')) {
            trigger_error("Crypt must be loaded for password_hash to function", E_USER_WARNING);
            return null;
        }

        if (!is_string($password)) {
            trigger_error("password_hash(): Password must be a string", E_USER_WARNING);
            return null;
        }

        if (!is_int($algo)) {
            trigger_error("password_hash() expects parameter 2 to be long", E_USER_WARNING);
            return null;
        }

        $cost = 10;
        if (isset($options['cost'])) {
            $cost = (int) $options['cost'];
            if ($cost < 4 || $cost > 31) {
                trigger_error(sprintf("password_hash(): Invalid bcrypt cost parameter specified: %d", $cost), E_USER_WARNING);
                return null;
            }
        }

        // Build a cryptographically random salt (bcrypt needs 22 base64-ish chars)
        if (isset($options['salt'])) {
            $salt = $options['salt'];
        } else {
            $buffer = '';
            $rawLength = 16;

            if (function_exists('random_bytes')) {
                $buffer = random_bytes($rawLength);
            } elseif (function_exists('mcrypt_create_iv')) {
                $buffer = mcrypt_create_iv($rawLength, MCRYPT_DEV_URANDOM);
            } elseif (function_exists('openssl_random_pseudo_bytes')) {
                $buffer = openssl_random_pseudo_bytes($rawLength);
            } else {
                for ($i = 0; $i < $rawLength; $i++) {
                    $buffer .= chr(mt_rand(0, 255));
                }
            }

            $salt = _pc_base64_encode($buffer);
        }

        $hashFormat = sprintf("$2y$%02d$", $cost);
        $hash = $hashFormat . $salt;

        $ret = crypt($password, $hash);

        if (!is_string($ret) || strlen($ret) <= 13) {
            return false;
        }

        return $ret;
    }

    function password_verify($password, $hash) {
        if (!function_exists('crypt')) {
            trigger_error("Crypt must be loaded for password_verify to function", E_USER_WARNING);
            return false;
        }

        $ret = crypt($password, $hash);
        if (!is_string($ret) || strlen($ret) != strlen($hash) || strlen($ret) <= 13) {
            return false;
        }

        $status = 0;
        for ($i = 0; $i < strlen($ret); $i++) {
            $status |= (ord($ret[$i]) ^ ord($hash[$i]));
        }

        return $status === 0;
    }

    function password_needs_rehash($hash, $algo, array $options = array()) {
        $cost = isset($options['cost']) ? (int) $options['cost'] : 10;
        $info = password_get_info($hash);

        if ($info['algo'] !== $algo) {
            return true;
        }
        if (!isset($info['options']['cost']) || $info['options']['cost'] !== $cost) {
            return true;
        }
        return false;
    }

    function password_get_info($hash) {
        if (strpos($hash, '$2y$') === 0) {
            $costPart = substr($hash, 4, 2);
            return array(
                'algo'     => PASSWORD_BCRYPT,
                'algoName' => 'bcrypt',
                'options'  => array('cost' => (int) $costPart),
            );
        }
        return array('algo' => 0, 'algoName' => 'unknown', 'options' => array());
    }

    function _pc_base64_encode($input) {
        $itoa64 = './ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $output = '';
        $len = strlen($input);
        $i = 0;
        do {
            $c1 = ord($input[$i++]);
            $output .= $itoa64[$c1 >> 2];
            $c1 = ($c1 & 0x03) << 4;
            if ($i >= $len) {
                $output .= $itoa64[$c1];
                break;
            }
            $c2 = ord($input[$i++]);
            $c1 |= $c2 >> 4;
            $output .= $itoa64[$c1];
            $c1 = ($c2 & 0x0f) << 2;
            if ($i >= $len) {
                $output .= $itoa64[$c1];
                break;
            }
            $c2 = ord($input[$i++]);
            $c1 |= $c2 >> 6;
            $output .= $itoa64[$c1];
            $output .= $itoa64[$c2 & 0x3f];
        } while ($i < $len);

        // Trim to the 22 chars bcrypt actually needs
        return substr($output, 0, 22);
    }
}
