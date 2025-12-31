<?php

namespace Bench\Cases;

final class NullLogger implements LoggerInterface
{
    public function log(string $m): void {}
}