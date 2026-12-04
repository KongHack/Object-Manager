<?php
namespace GCWorld\ObjectManager\Tests;

use GCWorld\ObjectManager\ObjectManager;
use PHPUnit\Framework\TestCase;

class ObjectManagerTest extends TestCase
{
    public function testEvictionPreservesModelIds(): void
    {
        $class = EvictionModel::class;
        $manager = new class extends ObjectManager {
            public function __construct()
            {
                $this->object_types[EvictionModel::class] = 'CLASS_PRIMARY';
            }
        };

        $oldest = $manager->getObject($class, 101);
        $second = $manager->getObject($class, 202);
        $third = $manager->getObject($class, 303);

        $manager->garbageCollect($class, 2);

        self::assertSame(1, $manager->getObject($class, 1)->id);
        self::assertSame($second, $manager->getObject($class, 202));
        self::assertSame($third, $manager->getObject($class, 303));
        self::assertNotSame($oldest, $manager->getObject($class, 101));
    }
}

class EvictionModel
{
    public function __construct(public int $id)
    {
    }
}
