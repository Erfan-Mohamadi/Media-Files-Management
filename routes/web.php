<?php

//
// use Illuminate\Support\Facades\Route;
// // Add this to your routes/web.php file
//
// Route::get('/test-upload', function () {
//    return view('test-upload');
// });
//
// Route::post('/test-upload', function (\Illuminate\Http\Request $request) {
//    $results = [];
//
//    $results['post_size'] = strlen(file_get_contents('php://input'));
//    $results['php_settings'] = [
//        'upload_max_filesize' => ini_get('upload_max_filesize'),
//        'post_max_size' => ini_get('post_max_size'),
//        'max_execution_time' => ini_get('max_execution_time'),
//        'max_input_time' => ini_get('max_input_time'),
//        'memory_limit' => ini_get('memory_limit'),
//    ];
//
//    if ($request->hasFile('test_files')) {
//        $files = $request->file('test_files');
//        $results['files'] = [];
//
//        foreach ($files as $key => $file) {
//            $results['files'][] = [
//                'name' => $file->getClientOriginalName(),
//                'size' => $file->getSize(),
//                'mime' => $file->getMimeType(),
//                'error' => $file->getError(),
//                'is_valid' => $file->isValid(),
//            ];
//        }
//    } else {
//        $results['error'] = 'No files received';
//    }
//
//    return view('test-upload', ['results' => $results]);
// });
