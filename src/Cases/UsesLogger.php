<?php
namespace Bench\Cases;


final class UsesLogger
{
    public function __construct(public LoggerInterface $logger) {}
}
