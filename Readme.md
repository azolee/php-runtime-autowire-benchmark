# PHP Runtime Autowiring Benchmarks

This repository contains the benchmark code and results used in the article:

**“PHP Runtime Autowiring - Why Userland Is the Right Place”**

The goal of this project is to evaluate the runtime cost of constructor-based autowiring in PHP and to understand whether there is a meaningful case for an engine-level optimization.

---

## What This Repository Is About

This is **not** a DI container and not a proposal for one.

The benchmarks focus on a narrow question:

> How expensive is runtime constructor autowiring compared to direct instantiation, and how close can userland implementations get to the practical performance ceiling?

To answer this, the repository measures:

- direct object instantiation (baseline)
- naive reflection-based autowiring
- optimized userland autowiring with request-scope constructor metadata caching

---

## Execution Models Tested

Two execution models are benchmarked, as they represent common PHP usage patterns.

### Cold start

- a fresh PHP process is started
- a single autowiring operation is performed
- the process exits

This models classic request-based PHP deployments, where process startup dominates execution time.

### Warm process

- a single PHP process stays alive
- objects are autowired repeatedly in a tight loop
- classes are already loaded

This models long-running PHP processes such as workers, ReactPHP, RoadRunner, or FrankenPHP.

---

## Tools Used

- **Hyperfine** - for cold-start benchmarks
- **PHPBench** - for warm-process microbenchmarks

Both tools were chosen to make the measurements explicit, reproducible, and easy to compare.

---

## Benchmark Scenarios

The benchmarks cover several realistic constructor patterns:

- zero-argument constructors
- simple concrete dependencies
- default constructor arguments
- resolver-based dependencies (interfaces)
- deeper, multi-level dependency graphs

Each scenario compares autowiring against direct instantiation, so the overhead is always visible.

---

## Results

### Cold start results

Cold-start results are recorded in:

- [`hyperfine-result.md`](./hyperfine-result.md)

In short, cold-start benchmarks show **no meaningful difference** between direct instantiation and reflection-based autowiring.  
Process startup cost dominates, and reflection overhead is effectively lost in the noise.

---

### Warm process results

Warm-process benchmarks are recorded in:

- [`phpbench-result.md`](./phpbench-result.md)

In these benchmarks, runtime autowiring shows a **consistent ~3–4x overhead** compared to direct instantiation, even when constructor metadata is cached at request scope.

This indicates that the remaining cost is largely **model-level** (graph traversal, recursive instantiation, constructor calls), rather than an implementation detail that could easily be removed.

---

## How to Run the Benchmarks

### Requirements

- PHP 8.2 or newer
- Composer
- Hyperfine
- OPcache enabled for CLI (`opcache.enable_cli=1`)

### Install dependencies

```bash
composer install
