<?php
namespace Bench\Cases;

final class WithDefaults
{
    public function __construct(
        public int $ttl = 3600,
        public string $name = 'default'
    ) {}
}
