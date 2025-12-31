<?php
namespace Bench\Autowire;

use ReflectionClass;
use ReflectionNamedType;
use RuntimeException;

final class AutowireCached
{
    /** @var array<class-string, array<int, array{name:string, kind:string, dep?:class-string, hasDefault:bool, default:mixed, nullable:bool}>> */
    private static array $planCache = [];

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
                if (!is_object($obj)) throw new RuntimeException("Resolver did not return object for {$class}");
                return $obj;
            }
            throw new RuntimeException("Type {$class} is not instantiable");
        }

        $plan = self::$planCache[$class] ??= self::buildPlan($rc);

        if ($plan === []) {
            return $rc->newInstance();
        }

        $args = [];
        foreach ($plan as $item) {
            $name = $item['name'];

            if (array_key_exists($name, $overrides)) {
                $args[] = $overrides[$name];
                continue;
            }

            if ($item['kind'] === 'class') {
                $dep = $item['dep'];
                $depRc = new ReflectionClass($dep);

                if ($depRc->isInstantiable()) {
                    $args[] = self::new($dep, $overrides, $resolver);
                    continue;
                }

                if ($resolver) {
                    $obj = $resolver($dep);
                    if (!is_object($obj)) throw new RuntimeException("Resolver did not return object for {$dep}");
                    $args[] = $obj;
                    continue;
                }

                throw new RuntimeException("Type {$dep} is not instantiable; provide resolver");
            }

            if ($item['hasDefault']) {
                $args[] = $item['default'];
                continue;
            }

            if ($item['nullable']) {
                $args[] = null;
                continue;
            }

            throw new RuntimeException("Cannot resolve \${$name} for {$class}::__construct()");
        }

        return $rc->newInstanceArgs($args);
    }

    /** @return array<int, array{name:string, kind:string, dep?:class-string, hasDefault:bool, default:mixed, nullable:bool}> */
    private static function buildPlan(ReflectionClass $rc): array
    {
        $ctor = $rc->getConstructor();
        if ($ctor === null) return [];

        $plan = [];
        foreach ($ctor->getParameters() as $p) {
            $t = $p->getType();
            $kind = 'other';
            $dep = null;

            if ($t instanceof ReflectionNamedType && !$t->isBuiltin()) {
                $kind = 'class';
                $dep = $t->getName();
            }

            $hasDefault = $p->isDefaultValueAvailable();
            $default = $hasDefault ? $p->getDefaultValue() : null;

            $plan[] = [
                'name' => $p->getName(),
                'kind' => $kind,
                'dep' => $dep,
                'hasDefault' => $hasDefault,
                'default' => $default,
                'nullable' => $t ? $t->allowsNull() : false,
            ];
        }

        return $plan;
    }
}
