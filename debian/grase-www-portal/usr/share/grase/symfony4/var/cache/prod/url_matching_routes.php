<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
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
                .'|/settings/advanced/([^/]++)/edit(*:39)'
                .'|/js/routing(?:\\.(js|json))?(*:73)'
                .'|/user(?'
                    .'|s(?:/([^/]++))?(*:103)'
                    .'|/([^/]++)/(?'
                        .'|edit(*:128)'
                        .'|delete(*:142)'
                    .')'
                .')'
                .'|/group/([^/]++)/edit(*:172)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        39 => [[['_route' => 'grase_settings_advanced_edit', '_controller' => 'App\\Controller\\SettingController::editAdvancedSettingAction'], ['setting'], null, null, false, false, null]],
        73 => [[['_route' => 'fos_js_routing_js', '_controller' => 'fos_js_routing.controller::indexAction', '_format' => 'js'], ['_format'], ['GET' => 0], null, false, true, null]],
        103 => [[['_route' => 'grase_users', '_controller' => 'App\\Controller\\UserController::displayUsersAction', 'group' => null], ['group'], null, null, false, true, null]],
        128 => [[['_route' => 'grase_user_edit', '_controller' => 'App\\Controller\\UserController::editUserAction'], ['id'], null, null, false, false, null]],
        142 => [[['_route' => 'grase_user_delete', '_controller' => 'App\\Controller\\UserController::deleteUserAction'], ['user'], ['POST' => 0], null, false, false, null]],
        172 => [
            [['_route' => 'grase_group_edit', '_controller' => 'App\\Controller\\GroupController::editGroupAction'], ['id'], null, null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
