<?php

namespace App\Exceptions;

use DomainException;

class TooManyEntriesException extends DomainException
{
    public function __construct(int $max)
    {
        parent::__construct("Puoi compilare al massimo {$max} pronostici per torneo.");
    }
}
