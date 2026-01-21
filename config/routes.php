<?php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {

        // Página principal
        $builder->connect('/', [
            'controller' => 'Pages',
            'action' => 'display',
            'home'
        ]);

        // Rutas del controlador Pages
        $builder->connect('/pages/*', 'Pages::display');

        // Rutas automáticas para todos los controladores
        $builder->fallbacks();
    });
};
