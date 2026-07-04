<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'userListController/index';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['usersList'] = 'userListController/index';
$route['userCreate'] = 'userListController/create';
$route['userDataStore'] = 'userListController/store';
$route['userDataEdit/(:num)'] = 'userListController/edit/$1';
$route['userDataUpdate'] = 'userListController/update';
$route['userDataDestroy/(:num)'] = 'userListController/destroy/$1';
$route['migrate'] = 'Migrate/index';

