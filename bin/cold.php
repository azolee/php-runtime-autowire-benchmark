<?php
require __DIR__ . '/../vendor/autoload.php';

use Bench\Autowire\AutowireNaive;
use Bench\Autowire\AutowireCached;
use Bench\Cases\LoggerInterface;
use Bench\Cases\ComplexGraph\{S1, S2, R1, R2, C1, C2, C3};
use Bench\Cases\SimpleGraph;
use Bench\Cases\SimpleGraph\{A, B};
use Bench\Cases\ZeroArgs;
use Bench\Cases\WithDefaults;
use Bench\Cases\UsesLogger;
use Bench\Cases\NullLogger;
use Bench\Cases\ComplexGraph;

$case = getenv('CASE') ?: 'zero';
$mode = getenv('MODE') ?: 'direct'; // direct | naive | cached

$resolver = fn(string $id) => match ($id) {
    LoggerInterface::class => new NullLogger(),
    default => throw new RuntimeException("No binding for {$id}"),
};

$makeDirect = function () use ($case, $resolver) {
    return match ($case) {
        'zero' => new ZeroArgs(),
        'simple' => new SimpleGraph(new A(new B())),
        'defaults' => new WithDefaults(),
        'resolver' => new UsesLogger($resolver(LoggerInterface::class)),
        'complex' => new ComplexGraph(new S2(new S1(new R1(new C3(new C2(new C1()))), new R2(new C2(new C1()))), new C1()),),
        default => throw new RuntimeException("Unknown CASE={$case}"),
    };
};

$makeAutowire = function (string $root) use ($mode, $resolver) {
    return match ($mode) {
        'naive' => AutowireNaive::new($root, [], $resolver),
        'cached' => AutowireCached::new($root, [], $resolver),
        default => throw new RuntimeException("Unknown MODE={$mode}"),
    };
};

$rootClass = match ($case) {
    'zero' => ZeroArgs::class,
    'simple' => SimpleGraph::class,
    'defaults' => WithDefaults::class,
    'resolver' => UsesLogger::class,
    'complex' => ComplexGraph::class,
    default => throw new RuntimeException("Unknown CASE={$case}"),
};

$obj = match ($mode) {
    'direct' => $makeDirect(),
    'naive', 'cached' => $makeAutowire($rootClass),
    default => throw new RuntimeException("Unknown MODE={$mode}"),
};

if (!is_object($obj)) {
    throw new RuntimeException("Not an object");
}
