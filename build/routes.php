		Route::group(['prefix' => 'leaflet_client_list'], function () {
	        Route::get('listing', 'Admin\LeafletClientListController@listing')->name('admin.leaflet_client_list.listing');
	        Route::get('detail/{id?}', 'Admin\LeafletClientListController@detail')->name('admin.leaflet_client_list.detail');
	        Route::get('arrangement/{parent_id?}', 'Admin\LeafletClientListController@arrangement')->name('admin.leaflet_client_list.arrangement');
	        Route::post('save', 'Admin\LeafletClientListController@save')->name('admin.leaflet_client_list.save');
	        Route::post('delete', 'Admin\LeafletClientListController@delete')->name('admin.leaflet_client_list.delete');
	        Route::post('save_arrangement', 'Admin\LeafletClientListController@save_arrangement')->name('admin.leaflet_client_list.save_arrangement');
            Route::post('bulk_action', 'Admin\LeafletClientListController@bulkAction')->name('admin.leaflet_client_list.bulk_action');
	    });

