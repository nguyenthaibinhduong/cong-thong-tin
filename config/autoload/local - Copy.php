<?php

/**
 * Local Configuration Override
 *
 * This configuration override file is for overriding environment-specific and
 * security-sensitive configuration information. Copy this file without the
 * .dist extension at the end and populate values as needed.
 *
 * NOTE: This file is ignored from Git by default with the .gitignore included
 * in laminas-mvc-skeleton. This is a good practice, as it prevents sensitive
 * credentials from accidentally being committed into version control.
 */

$env = getenv('APPLICATION_ENV') ?: 'development';
return [
    'view_manager' => [
        'base_path' => '/themes/' . THEME_VERSION, // Must be here, do not move it down.
        /**
         * 
         *  we can use this settings for all other modules, it running now ?
         *  You can override the default layout in your module
         *  - Override the default layout in your module
         *  - Override the layout per/action
         *  - Override the layout per/controller: Overriding at the controller level, Overriding at the module level
         * @see http://www.masterzendframework.com/views/change-layout-controllers-actions-zend-framework-2/
         * @see http://stackoverflow.com/questions/12747622/override-view-strategy-for-specific-action
         */
        // The TemplateMapResolver allows you to directly map template names
        // to specific templates. The following map would provide locations
        // for a home page template ("application/index/index"), as well as for
        // the layout ("layout/layout"), error pages ("error/index"), and
        // 404 page ("error/404"), resolving them to view scripts.
        'doctype' => 'HTML5',
        'template_map' => [
            'layout/sitemap' => PATH_TEMPLATE . '/layout/sitemap.phtml',
            'layout/layout' => PATH_TEMPLATE . '/layout.phtml',
            // 'layout/header' => PATH_TEMPLATE . '/_partials/header.phtml', // optional - no need to define, just create an alias to quick loading from layout like $this->partial('layout/footer', []);
            // 'layout/footer' => PATH_TEMPLATE . '/_partials/footer.phtml', // optional - no need to define, just create an alias to quick loading from layout like $this->partial('layout/footer', []);
            // 'layout/navigation-top' => PATH_TEMPLATE . '/_partials/navigation-top.phtml', // optional - no need to define, just create an alias to quick loading from layout like $this->partial('layout/footer', []);
            // ... 
            'error/404' => PATH_TEMPLATE . '/error/404.phtml',
            'error/403' => PATH_TEMPLATE . '/error/403.phtml',
            'error/503' => PATH_TEMPLATE . '/error/503.phtml',  
            'error/503debug' => PATH_TEMPLATE . '/error/503debug.phtml',  
            'error/index' => PATH_TEMPLATE . '/error/index.phtml',
//            'admin/job/index' => PATH_TEMPLATE . '/layout.phtml',
        ],
        // The TemplatePathStack takes an array of directories. Directories
        // are then searched in LIFO order (it's a stack) for the requested
        // view script. This is a nice solution for rapid application
        // development, but potentially introduces performance expense in
        // production due to the number of static calls necessary.
        // The following adds an entry pointing to the view directory
        // of the current module. Make sure your keys differ between modules
        // to ensure that they are not overwritten -- or simply omit the key!
        // 
        // 'template_path_stack' => [], do not define this key, it will overwrite them same defined values from module.config.php
        'template_path_stack' => [
            'partials' => PATH_TEMPLATE . '/_partials',
        ],
        // By default, the MVC registers an "exception strategy", which is
        // triggered when a requested action raises an exception; it creates
        // a custom view model that wraps the exception, and selects a
        // template. We'll set it to "error/index".
        //
        // Additionally, we'll tell it that we want to display an exception
        // stack trace; you'll likely want to disable this by default.
        'display_exceptions' => ($env !== 'production'), // ($env !== 'production'),
        'exception_template' => 'error/index',
        //
        // Another strategy the MVC registers by default is a "route not
        // found" strategy. Basically, this gets triggered if (a) no route
        // matches the current request, (b) the controller specified in the
        // route match cannot be found in the service locator, (c) the controller
        // specified in the route match does not implement the DispatchableInterface
        // interface, or (d) if a response from a controller sets the
        // response status to 404.
        //
        // The default template used in such situations is "error", just
        // like the exception strategy. Here, we tell it to use the "error/404"
        // template (which we mapped via the TemplateMapResolver, above).
        //
        // You can opt in to inject the reason for a 404 situation; see the
        // various `Application::ERROR_*`_ constants for a list of values.
        // Additionally, a number of 404 situations derive from exceptions
        // raised during routing or dispatching. You can opt-in to display
        // these.
        'display_not_found_reason' => ($env !== 'production'), //($env !== 'production'),
        'not_found_template' => 'error/404',
    ],
];
