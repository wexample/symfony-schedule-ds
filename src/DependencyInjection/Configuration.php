<?php

namespace Wexample\SymfonyScheduleDs\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Wexample\SymfonyHelpers\Helper\RoleHelper;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('wexample_symfony_schedule_ds');

        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('access_role')
                    ->defaultValue(RoleHelper::ROLE_ADMIN)
                    ->info('Role required to see the recurring tasks and their runs.')
                ->end()
            ->end();

        return $treeBuilder;
    }
}
