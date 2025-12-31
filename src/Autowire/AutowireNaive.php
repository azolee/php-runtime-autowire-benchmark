<?php
namespace Bench\Autowire;

use ReflectionClass;
use ReflectionNamedType;
use RuntimeException;

final class AutowireNaive
{
    /**
     * @param class-string $class
     * @param array<string,mixed> $overrides
     * @param null|callable(string):object $resolver
     */
    public static function new(string $class, array $overrides = [], ?callable $resolver = null): object
    {
        $rc = new ReflectionClass($class);

        if (!$rc->isInstantiable()) {
            if ($resolver) {
                $obj = $resolver($class);
                if (!is_object($obj)) {
                    throw new RuntimeException("Resolver did not return object for {$class}");
                }
                return $obj;
            }
            throw new RuntimeException("Type {$class} is not instantiable");
        }

        $ctor = $rc->getConstructor();
        if ($ctor === null) {
            return $rc->newInstance();
        }

        $args = [];
        foreach ($ctor->getParameters() as $p) {
            $name = $p->getName();

            if (array_key_exists($name, $overrides)) {
                $args[] = $overrides[$name];
                continue;
            }

            $t = $p->getType();
            if ($t instanceof ReflectionNamedType && !$t->isBuiltin()) {
                $dep = $t->getName();
                $depRc = new ReflectionClass($dep);

                if ($depRc->isInstantiable()) {
                    $args[] = self::new($dep, $overrides, $resolver);
                    continue;
                }

                if ($resolver) {
                    $obj = $resolver($dep);
                    if (!is_object($obj)) {
                        throw new RuntimeException("Resolver did not return object for {$dep}");
                    }
                    $args[] = $obj;
                    continue;
                }

                throw new RuntimeException("Type {$dep} is not instantiable; provide resolver");
            }

            if ($p->isDefaultValueAvailable()) {
                $args[] = $p->getDefaultValue();
                continue;
            }

            if ($t && $t->allowsNull()) {
                $args[] = null;
                continue;
            }

            throw new RuntimeException("Cannot resolve \${$name} for {$class}::__construct()");
        }

        return $rc->newInstanceArgs($args);
    }
}
