<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Support\Factory;

use Danilovl\HashidsBundle\Interfaces\HashidsServiceInterface;
use Danilovl\HashidsBundle\Service\HashidsService;

class HashidsServiceFactory
{
    public const string SALT = 'ahi3fk7';

    public const int MIN_HASH_LENGTH = 10;

    public const string ALPHABET = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';

    public static function getHashidsService(): HashidsServiceInterface
    {
        return new HashidsService(
            salt: self::SALT,
            minHashLength: self::MIN_HASH_LENGTH,
            alphabet: self::ALPHABET
        );
    }

    /**
     * Without salt and minimal length plain numeric strings are valid hashes: '41' decodes to [37].
     */
    public static function getUnsaltedHashidsService(): HashidsServiceInterface
    {
        return new HashidsService;
    }
}
