<?php

namespace App\Extensions;

use Illuminate\Contracts\Hashing\Hasher;

class MD5Hasher implements Hasher
{
    public function make($value, array $options = [])
    {
        return $value; // No hashing
    }

    public function check($value, $hashedValue, array $options = [])
    {
        return $value === $hashedValue;
    }

    public function needsRehash($hashedValue, array $options = [])
    {
        return false;
    }

    public function info($hashedValue)
    {
        return ['algo' => 'plain', 'algoName' => 'plain'];
    }
}
