<?php

namespace Ivy\Template\Domain\Exception;

use RuntimeException;
use Throwable;

class TemplateException extends RuntimeException
{
    public function __construct(
        string $message,
        public ?string $template = null,
        ?Throwable $previous = null
    ) {
        if ($template !== null) {
            $message = "{$template} {$message}";
        }

        parent::__construct($message, 0, $previous);
    }
}
