<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::test');
$routes->get('/welcome', 'Home::index');

service('auth')->routes($routes);

$routes->group('auth', ['namespace' => 'App\Controllers'], static function ($routes) {
    $routes->get('csrf', 'CsrfController::token');
    //$routes->options('csrf', 'CsrfController::token');

    $routes->post("login", "AuthController::login");
    //$routes->options("login", "AuthController::login");

    $routes->post("refresh", "AuthController::refresh");
    //$routes->options("refresh", "AuthController::refresh");

    $routes->post("logout", "AuthController::logout");
    //$routes->options("logout", "AuthController::logout");

    $routes->get("me", "AuthController::me", ['filter' => 'jwt-auth']);
    //$routes->options("me", "AuthController::me", ['filter' => 'jwt-auth']);

    $routes->get("user/disable/(:num)", "AuthController::disableUser/$1");
    //$routes->options("user/disable/(:num)", "AuthController::disableUser/$1");
    $routes->get("user/enable/(:num)", "AuthController::enableUser/$1");
    //$routes->options("user/enable/(:num)", "AuthController::enableUser/$1");

    $routes->post("user/setPassword", "AuthController::setPassword");
    //$routes->options("user/setPassword", "AuthController::setPassword");

    $routes->post("user/add", "AuthController::addUser");
    //$routes->options("user/add", "AuthController::addUser");

    $routes->get("user/list", "AuthController::listUsers", ['filter' => 'jwt-auth']);
    $routes->post("user/changeName", "AuthController::changeName", ['filter' => 'jwt-auth']);
    $routes->post("user/changeEmail", "AuthController::changeEmail", ['filter' => 'jwt-auth']);
    $routes->post("user/delete", "AuthController::deleteUser", ['filter' => 'jwt-auth']);
    $routes->post("user/addGroup", "AuthController::addGroup", ['filter' => 'jwt-auth']);
    $routes->post("user/removeGroup", "AuthController::removeGroup", ['filter' => 'jwt-auth']);
});

$routes->group('api', ['namespace' => 'App\Controllers'], ['filter' => 'jwt-auth'], static function ($routes) {
    $routes->get('getEntries', "Eintraege::getEntries");
    //$routes->options("getEntries", "Eintraege::getEntries");

    $routes->get('getAll', 'Eintraege::getAll');
    //$routes->options('getAll', 'Eintraege::getAll');

    $routes->get('getAllSingle/(:num)', "Eintraege::getAllSingle/$1");
    //$routes->options('getAllSingle/(:num)', "Eintraege::getAllSingle/$1");

    $routes->get('getOptionsMarketingkanal', 'Eintraege::getOptionsMarketingkanal');
    //$routes->options('getOptionsMarketingkanal', 'Eintraege::getOptionsMarketingkanal');

    $routes->get('getOptionsAuftrag', 'Eintraege::getOptionsAuftrag');
    //$routes->options('getOptionsAuftrag', 'Eintraege::getOptionsAuftrag');

    $routes->get('getOptionsAngebotsstatus', 'Eintraege::getOptionsAngebotsstatus');
    //$routes->options('getOptionsAngebotsstatus', 'Eintraege::getOptionsAngebotsstatus');

    $routes->get('getOptions', 'Eintraege::getOptions');
    //$routes->options('getOptions', 'Eintraege::getOptions');

    $routes->get("getById/(:num)", "Eintraege::getById/$1");
    //$routes->options("getById/(:num)", "Eintraege::getById/$1");

    $routes->get("getByIdDetailed/(:num)", "Eintraege::getByIdDetailed/$1");
    //$routes->options("getByIdDetailed/(:num)", "Eintraege::getByIdDetailed/$1");

    $routes->get("getColById/(:num)/(:alpha)", "Eintraege::getColById/$1/$2");
    //$routes->options("getColById/(:num)/(:alpha)", "Eintraege::getColById/$1/$2");

    $routes->get("getTotalNumberOfEntries", "Eintraege::getTotalNumberOfEntries");
    //$routes->options("getTotalNumberOfEntries", "Eintraege::getTotalNumberOfEntries");

    $routes->get("getDateRange", "Eintraege::getDateRange");
    //$routes->options("getDateRange", "Eintraege::getDateRange");

    $routes->get("vertriebspartner/getEntries", "Vertriebspartner::getEntries");
    //$routes->options("vertriebspartner/getEntries", "Vertriebspartner::getEntries");

    $routes->get("vertriebspartner/getEntriesDPD", "Vertriebspartner::getEntriesDPD");
    //$routes->options("vertriebspartner/getEntriesDPD", "Vertriebspartner::getEntriesDPD");

    $routes->get('vertriebspartner/getAll', 'Vertriebspartner::getAll');
    //$routes->options('vertriebspartner/getAll', 'Vertriebspartner::getAll');

    $routes->get('vertriebspartner/getAllSingle/(:num)', "Vertriebspartner::getAllSingle/$1");
    //$routes->options('vertriebspartner/getAllSingle/(:num)', "Vertriebspartner::getAllSingle/$1");

    $routes->get('getOptionsVermittler', 'Vertriebspartner::getOptionsVermittler');
    //$routes->options('getOptionsVermittler', 'Vertriebspartner::getOptionsVermittler');

    $routes->get("vertriebspartner/getTotalNumberOfEntries", "Vertriebspartner::getTotalNumberOfEntries");
    //$routes->options("vertriebspartner/getTotalNumberOfEntries", "Vertriebspartner::getTotalNumberOfEntries");

    $routes->get("vertriebspartner/getMaxKundennr", "Vertriebspartner::getMaxKundennr");
    //$routes->options("vertriebspartner/getMaxKundennr", "Vertriebspartner::getMaxKundennr");

    $routes->get("vertriebspartner/getById/(:num)", "Vertriebspartner::getById/$1");
    //$routes->options("vertriebspartner/getById/(:num)", "Vertriebspartner::getById/$1");

    $routes->get("getSales1", "Eintraege::getSales1");
    //$routes->options("getSales1", "Eintraege::getSales1");
    $routes->get("getSales2", "Eintraege::getSales2");
    //$routes->options("getSales2", "Eintraege::getSales2");

    $routes->get("getSalesByADMitarbeiter1/(:num)", "Eintraege::getSalesByADMitarbeiter1/$1");
    //$routes->options("getSalesByADMitarbeiter1/(:num)", "Eintraege::getSalesByADMitarbeiter1/$1");
    $routes->get("getSalesByADMitarbeiter2/(:num)", "Eintraege::getSalesByADMitarbeiter2/$1");
    //$routes->options("getSalesByADMitarbeiter2/(:num)", "Eintraege::getSalesByADMitarbeiter2/$1");

    $routes->get("getSales12", "Eintraege::getSales12");
    //$routes->options("getSales12", "Eintraege::getSales12");
    $routes->get("getSales345978910111214", "Eintraege::getSales345978910111214");
    //$routes->options("getSales345978910111214", "Eintraege::getSales345978910111214");
    $routes->get("getSales13", "Eintraege::getSales13");
    //$routes->options("getSales13", "Eintraege::getSales13");
    $routes->get("getSales15", "Eintraege::getSales15");
    //$routes->options("getSales15", "Eintraege::getSales15");
    $routes->get("getSales161718", "Eintraege::getSales161718");
    //$routes->options("getSales161718", "Eintraege::getSales161718");
    $routes->get("getSales19", "Eintraege::getSales19");
    //$routes->options("getSales19", "Eintraege::getSales19");
    $routes->get("getSales20", "Eintraege::getSales20");
    //$routes->options("getSales20", "Eintraege::getSales20");

});

$routes->group('api', ['namespace' => 'App\Controllers'], ['filter' => 'jwt-auth'], static function ($routes) {
    $routes->post("getUserInfo", "Login::getUserInfo");
    //$routes->options("getUserInfo", "Login::getUserInfo");

    $routes->post("getBySearchTerm", "Eintraege::getBySearchTerm");
    //$routes->options("getBySearchTerm", "Eintraege::getBySearchTerm");

    $routes->post("edit/(:num)", "Eintraege::editEntry/$1");
    //$routes->options("edit/(:num)", "Eintraege::editEntry/$1");

    $routes->post("add", "Eintraege::addEntry");
    //$routes->options("add", "Eintraege::addEntry");

    $routes->post("sendCustomerInfo", "Eintraege::sendCustomerInfo");
    //$routes->options("sendCustomerInfo", "Eintraege::sendCustomerInfo");

    $routes->post("delete", "Eintraege::deleteEntry");
    //$routes->options("delete", "Eintraege::deleteEntry");

    $routes->post("vertriebspartner/getBySearchTerm", "Vertriebspartner::getBySearchTerm");
    //$routes->options("vertriebspartner/getBySearchTerm", "Vertriebspartner::getBySearchTerm");

    $routes->post("vertriebspartner/edit/(:num)", "Vertriebspartner::editEntry/$1");
    //$routes->options("vertriebspartner/edit/(:num)", "Vertriebspartner::editEntry/$1");

    $routes->post("vertriebspartner/add", "Vertriebspartner::addEntry");
    //$routes->options("vertriebspartner/add", "Vertriebspartner::addEntry");

    $routes->post("vertriebspartner/delete", "Vertriebspartner::deleteEntry");
    //$routes->options("vertriebspartner/delete", "Vertriebspartner::deleteEntry");
});

$routes->group('api', ['namespace' => 'App\Controllers'], ['filter' => 'authFilterViaApiKey'], static function ($routes) {
    $routes->post("postFromContactForm", "Eintraege::addEntry");
    /*$routes->options("postFromContactForm", "Eintraege::addEntry");*/
});

