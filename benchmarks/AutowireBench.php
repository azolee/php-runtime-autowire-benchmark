<?php
namespace Benchmarks;

use Bench\Autowire\AutowireNaive;
use Bench\Autowire\AutowireCached;
use Bench\Cases\LoggerInterface;
use Bench\Cases\ZeroArgs;
use Bench\Cases\SimpleGraph;
use Bench\Cases\SimpleGraph\{A, B};
use Bench\Cases\WithDefaults;
use Bench\Cases\UsesLogger;
use Bench\Cases\NullLogger;
use Bench\Cases\ComplexGraph;
use Bench\Cases\ComplexGraph\{C1, C2, C3, R1, R2, S1, S2};
use Closure;
use PhpBench\Benchmark\Metadata\Annotations\Iterations;
use PhpBench\Benchmark\Metadata\Annotations\Revs;

class AutowireBench
{
    private Closure $resolver;
    public mixed $sink;

    public function __construct()
    {
        $this->resolver = fn(string $id) => match ($id) {
            LoggerInterface::class => new NullLogger(),
            default => throw new \RuntimeException("No binding for {$id}"),
        };
    }

    /**
     * @Revs(1000)
     * @Iterations(10)
     */
    public function benchDirectZero(): void
    {
        $this->sink = new ZeroArgs();
    }

    /**
     * @Revs(1000)
     * @Iterations(10)
     */
    public function benchNaiveZero(): void
    {
        $this->sink = AutowireNaive::new(ZeroArgs::class);
    }

    /**
     * @Revs(1000)
     * @Iterations(10)
     */
    public function benchCachedZero(): void
    {
        $this->sink = AutowireCached::new(ZeroArgs::class);
    }

    /**
     * @Revs(500)
     * @Iterations(10)
     */
    public function benchDirectSimple(): void
    {
        $this->sink = new SimpleGraph(new A(new B()));
    }

    /**
     * @Revs(500)
     * @Iterations(10)
     */
    public function benchNaiveSimple(): void
    {
        $this->sink = AutowireNaive::new(SimpleGraph::class);
    }

    /**
     * @Revs(500)
     * @Iterations(10)
     */
    public function benchCachedSimple(): void
    {
        $this->sink = AutowireCached::new(SimpleGraph::class);
    }

    /**
     * @Revs(500)
     * @Iterations(10)
     */
    public function benchDirectDefaults(): void
    {
        $this->sink = new WithDefaults();
    }

    /**
     * @Revs(500)
     * @Iterations(10)
     */
    public function benchCachedDefaults(): void
    {
        $this->sink = AutowireCached::new(WithDefaults::class);
    }

    /**
     * @Revs(200)
     * @Iterations(10)
     */
    public function benchDirectResolver(): void
    {
        $this->sink = new UsesLogger(($this->resolver)(LoggerInterface::class));
    }

    /**
     * @Revs(200)
     * @Iterations(10)
     */
    public function benchCachedResolver(): void
    {
        $this->sink = AutowireCached::new(UsesLogger::class, [], $this->resolver);
    }

    /**
     * @Revs(100)
     * @Iterations(10)
     */
    public function benchDirectComplex(): void
    {
        $this->sink = new ComplexGraph(new S2(new S1(new R1(new C3(new C2(new C1()))), new R2(new C2(new C1()))), new C1()));
    }

    /**
     * @Revs(100)
     * @Iterations(10)
     */
    public function benchCachedComplex(): void
    {
        $this->sink = AutowireCached::new(ComplexGraph::class, [], $this->resolver);
    }
}