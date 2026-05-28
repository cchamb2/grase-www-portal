<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/internal/api/generate/password' => [[['_route' => 'grase_api_generate_password', '_controller' => 'App\\Controller\\ApiController::apiGeneratePassword'], null, null, null, false, false, null]],
        '/login' => [[['_route' => '_grase_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/login_check' => [[['_route' => '_grase_security_check', '_controller' => 'App\\Controller\\SecurityController::loginCheck'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => '_grase_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/settings/network' => [[['_route' => 'grase_settings_network', '_controller' => 'App\\Controller\\SettingController::networkSettingsAction'], null, null, null, false, false, null]],
        '/settings/advanced' => [[['_route' => 'grase_settings_advanced', '_controller' => 'App\\Controller\\SettingController::advancedSettingsAction'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'grase_radmin_homepage', '_controller' => 'App\\Controller\\DefaultController::indexAction'], null, null, null, false, false, null]],
        '/user/new' => [[['_route' => 'grase_user_new', '_controller' => 'App\\Controller\\UserController::createUserAction'], null, null, null, false, false, null]],
        '/groups' => [[['_route' => 'grase_groups', '_controller' => 'App\\Controller\\GroupController::displayGroupsAction'], null, null, null, true, false, null]],
        '/leases' => [[['_route' => 'grase_dhcp_leases', '_controller' => 'App\\Controller\\DefaultController::dhcpLeasesAction'], null, null, null, false, false, null]],
        '/audit' => [[['_route' => 'grase_auditlog', '_controller' => 'App\\Controller\\DefaultController::auditLogDisplayAction'], null, null, null, false, false, null]],
        '/session' => [[['_route' => 'grase_session', '_controller' => 'App\\Controller\\DefaultController::monitorSessionAction'], null, null, null, false, false, null]],
        '/session/logoutmac' => [[['_route' => 'grase_session_logoutmac', '_controller' => 'App\\Controller\\DefaultController::logoutChilliSessionAction'], null, null, null, false, false, null]],
        '/search' => [[['_route' => 'grase_global_search', '_controller' => 'App\\Controller\\DefaultController::searchAction'], null, null, null, false, false, null]],
        '/uam' => [[['_route' => 'grase_uam_login', '_controller' => 'App\\Controller\\UamController::uamAction'], null, null, null, false, false, null]],
        '/uam/toslogin' => [[['_route' => 'grase_uam_toslogin', '_controller' => 'App\\Controller\\UamController::tosLoginAction'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/settings/advanced/([^/]++)/edit(*:234)'
                .'|/js/routing(?:\\.(js|json))?(*:269)'
                .'|/user(?'
                    .'|s(?:/([^/]++))?(*:300)'
                    .'|/([^/]++)/(?'
                        .'|edit(*:325)'
                        .'|delete(*:339)'
                    .')'
                .')'
                .'|/group/([^/]++)/edit(*:369)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        234 => [[['_route' => 'grase_settings_advanced_edit', '_controller' => 'App\\Controller\\SettingController::editAdvancedSettingAction'], ['setting'], null, null, false, false, null]],
        269 => [[['_route' => 'fos_js_routing_js', '_controller' => 'fos_js_routing.controller::indexAction', '_format' => 'js'], ['_format'], ['GET' => 0], null, false, true, null]],
        300 => [[['_route' => 'grase_users', '_controller' => 'App\\Controller\\UserController::displayUsersAction', 'group' => null], ['group'], null, null, false, true, null]],
        325 => [[['_route' => 'grase_user_edit', '_controller' => 'App\\Controller\\UserController::editUserAction'], ['id'], null, null, false, false, null]],
        339 => [[['_route' => 'grase_user_delete', '_controller' => 'App\\Controller\\UserController::deleteUserAction'], ['user'], ['POST' => 0], null, false, false, null]],
        369 => [
            [['_route' => 'grase_group_edit', '_controller' => 'App\\Controller\\GroupController::editGroupAction'], ['id'], null, null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
