<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Routes untuk lapor diri
$route['lapor-diri'] = 'welcome/lapor_diri';

// Routes untuk Wilayah API
$route['api/wilayah/get-by-kode'] = 'wilayah/get_by_kode_kecamatan';
$route['api/wilayah/get_by_kode_kecamatan'] = 'wilayah/get_by_kode_kecamatan';
$route['api/wilayah/search'] = 'wilayah/search_kecamatan';
$route['api/wilayah/search_kecamatan'] = 'wilayah/search_kecamatan';
$route['api/wilayah/all-kecamatan'] = 'wilayah/get_all_kecamatan';

// Routes untuk testing API
$route['api/wilayah/test'] = 'wilayah_test/test';
$route['api/wilayah/simple'] = 'wilayah_test/get_simple';

$route['tugas_mengajar'] = 'tugas_mengajar/index';
$route['tugas_mengajar/tambah'] = 'tugas_mengajar/tambah';
$route['tugas_mengajar/simpan'] = 'tugas_mengajar/simpan';

// Routes untuk Setting Tahun Ajar & Batch
$route['admin/setting/tahun-batch'] = 'admin/SettingTahunBatch/index';
$route['admin/setting/tahun/add'] = 'admin/SettingTahunBatch/tahun_add';
$route['admin/setting/tahun/create'] = 'admin/SettingTahunBatch/tahun_create';
$route['admin/setting/tahun/edit/(:num)'] = 'admin/SettingTahunBatch/tahun_edit/$1';
$route['admin/setting/tahun/update/(:num)'] = 'admin/SettingTahunBatch/tahun_update/$1';
$route['admin/setting/tahun/delete/(:num)'] = 'admin/SettingTahunBatch/tahun_delete/$1';
$route['admin/setting/tahun/set-active/(:num)'] = 'admin/SettingTahunBatch/tahun_set_active/$1';
$route['admin/setting/batch'] = 'admin/SettingTahunBatch/batch_list';
$route['admin/setting/batch/add'] = 'admin/SettingTahunBatch/batch_add';
$route['admin/setting/batch/create'] = 'admin/SettingTahunBatch/batch_create';
$route['admin/setting/batch/edit/(:num)'] = 'admin/SettingTahunBatch/batch_edit/$1';
$route['admin/setting/batch/update/(:num)'] = 'admin/SettingTahunBatch/batch_update/$1';
$route['admin/setting/batch/delete/(:num)'] = 'admin/SettingTahunBatch/batch_delete/$1';
$route['admin/setting/batch/set-active/(:num)'] = 'admin/SettingTahunBatch/batch_set_active/$1';

// Routes untuk Wilayah
$route['admin/wilayah'] = 'admin/Wilayah/index';
$route['admin/wilayah/add'] = 'admin/Wilayah/add';
$route['admin/wilayah/store'] = 'admin/Wilayah/store';
$route['admin/wilayah/create'] = 'admin/Wilayah/create';
$route['admin/wilayah/edit/(:num)'] = 'admin/Wilayah/edit/$1';
$route['admin/wilayah/update/(:num)'] = 'admin/Wilayah/update/$1';
$route['admin/wilayah/update_ajax'] = 'admin/Wilayah/update_ajax';
$route['admin/wilayah/delete'] = 'admin/Wilayah/delete';
$route['admin/wilayah/get_by_id/(:num)'] = 'admin/Wilayah/get_by_id/$1';
$route['admin/wilayah/import'] = 'admin/Wilayah/import';
$route['admin/wilayah/download_template'] = 'admin/Wilayah/download_template';
$route['admin/wilayah/import_process'] = 'admin/Wilayah/import_process';

// Routes untuk Prodi
$route['admin/prodi'] = 'admin/Prodi/index';
$route['admin/prodi/add'] = 'admin/Prodi/add';
$route['admin/prodi/store'] = 'admin/Prodi/store';
$route['admin/prodi/create'] = 'admin/Prodi/create';
$route['admin/prodi/edit/(:num)'] = 'admin/Prodi/edit/$1';
$route['admin/prodi/update/(:num)'] = 'admin/Prodi/update/$1';
$route['admin/prodi/update_ajax'] = 'admin/Prodi/update_ajax';
$route['admin/prodi/delete'] = 'admin/Prodi/delete';
$route['admin/prodi/get_by_id/(:num)'] = 'admin/Prodi/get_by_id/$1';
$route['admin/prodi/import'] = 'admin/Prodi/import';
$route['admin/prodi/download_template'] = 'admin/Prodi/download_template';
$route['admin/prodi/import_process'] = 'admin/Prodi/import_process';

// Routes untuk API Prodi (untuk frontend)
$route['api/prodi/get_by_id/(:num)'] = 'prodi/get_prodi_by_id/$1';
$route['api/prodi/search'] = 'prodi/search_prodi';
$route['api/prodi/get_all'] = 'prodi/get_all_prodi';

// Test routes (only for development/testing)
$route['test_tahun_batch'] = 'Test_tahun_batch/index';
$route['test_tahun_batch/verify'] = 'Test_tahun_batch/verify_data';
$route['test_wilayah'] = 'Test_Wilayah/index';
$route['test_wilayah/create_table'] = 'Test_Wilayah/create_table';
$route['test_wilayah/ajax'] = 'Test_Wilayah/test_ajax';
$route['test_prodi'] = 'Test_Prodi/index';
$route['test_prodi/create_table'] = 'Test_Prodi/create_table';
$route['test_prodi/test_model'] = 'Test_Prodi/test_model';
$route['test_prodi/test_ajax'] = 'Test_Prodi/test_ajax';

// Migration routes (only for admin)
$route['migrate_tahun_batch'] = 'Migrate_tahun_batch/index';
$route['migrate_tahun_batch/install'] = 'Migrate_tahun_batch/install';
$route['migrate_tahun_batch/rollback'] = 'Migrate_tahun_batch/rollback';
$route['migrate_tahun_batch/add_columns'] = 'Migrate_tahun_batch/add_columns';
