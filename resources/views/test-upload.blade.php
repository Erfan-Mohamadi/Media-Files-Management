{{--
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .info-box {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #2196F3;
        }
        .error-box {
            background: #ffebee;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #f44336;
        }
        .success-box {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #4CAF50;
        }
        .file-info {
            margin: 10px 0;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        input[type="file"] {
            margin: 10px 0;
            padding: 10px;
            width: 100%;
        }
        button {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table td, table th {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #f5f5f5;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🔍 File Upload Test</h2>

    <div class="info-box">
        <strong>Current PHP Settings:</strong><br>
        <table>
            <tr>
                <th>Setting</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>upload_max_filesize</td>
                <td><strong>{{ ini_get('upload_max_filesize') }}</strong></td>
            </tr>
            <tr>
                <td>post_max_size</td>
                <td><strong>{{ ini_get('post_max_size') }}</strong></td>
            </tr>
            <tr>
                <td>max_execution_time</td>
                <td><strong>{{ ini_get('max_execution_time') }} seconds</strong></td>
            </tr>
            <tr>
                <td>max_input_time</td>
                <td><strong>{{ ini_get('max_input_time') }} seconds</strong></td>
            </tr>
            <tr>
                <td>memory_limit</td>
                <td><strong>{{ ini_get('memory_limit') }}</strong></td>
            </tr>
        </table>
    </div>

    @if (isset($results))
        <div class="success-box">
            <h3>📊 Upload Results:</h3>

            <p><strong>Total POST size:</strong> {{ number_format($results['post_size'] / 1024 / 1024, 2) }} MB</p>

            @if (isset($results['files']))
                <p><strong>Files received:</strong> {{ count($results['files']) }}</p>

                @foreach ($results['files'] as $index => $file)
                    @php
                        $errorMessages = [
                            0 => '✅ Success!',
                            1 => '❌ File size exceeds upload_max_filesize',
                            2 => '❌ File size exceeds MAX_FILE_SIZE in form',
                            3 => '❌ File was only partially uploaded',
                            4 => '❌ No file was uploaded',
                            6 => '❌ Missing temporary folder',
                            7 => '❌ Failed to write file to disk',
                            8 => '❌ A PHP extension stopped the upload',
                        ];
                    @endphp

                    <div class="file-info" style="border-left: 3px solid {{ $file['error'] === 0 ? '#4CAF50' : '#f44336' }}">
                        <strong>File {{ $index + 1 }}:</strong> {{ $file['name'] }}<br>
                        <strong>Size:</strong> {{ number_format($file['size'] / 1024 / 1024, 2) }} MB<br>
                        <strong>Type:</strong> {{ $file['mime'] }}<br>
                        <strong>Valid:</strong> {{ $file['is_valid'] ? 'Yes ✅' : 'No ❌' }}<br>
                        <strong>Error Code:</strong> {{ $file['error'] }} - {{ $errorMessages[$file['error']] ?? 'Unknown error' }}
                    </div>
                @endforeach
            @else
                <div class="error-box">
                    <strong>❌ No files received!</strong><br>
                    <p>Possible reasons:</p>
                    <ul>
                        <li>POST size exceeded post_max_size</li>
                        <li>File upload was blocked by server</li>
                        <li>Form encoding is incorrect</li>
                        <li>Files array is empty</li>
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ url('/test-upload') }}" enctype="multipart/form-data">
        @csrf
        <h3>Select Files to Test:</h3>
        <input type="file" name="test_files[]" multiple accept="image/*,video/*" required>
        <p style="color: #666; font-size: 14px;">
            💡 <strong>Tip:</strong> Try uploading 1-2 small files first (1-5MB each), then try larger files.
        </p>
        <button type="submit">Upload & Test</button>
    </form>

    <div style="margin-top: 30px; padding: 15px; background: #fff3cd; border-radius: 5px; border-left: 4px solid #ff9800;">
        <strong>⚠️ Security Warning:</strong> Remove this route and blade file after testing!
    </div>

    <div style="margin-top: 20px; padding: 15px; background: #e8f5e9; border-radius: 5px; border-left: 4px solid #4CAF50;">
        <strong>💡 What to Check if Upload Fails:</strong><br>
        <ol style="margin: 10px 0;">
            <li>Run: <code>php artisan storage:link</code></li>
            <li>Run: <code>chmod -R 775 storage</code></li>
            <li>Restart web server: <code>sudo systemctl restart apache2</code></li>
            <li>Check Laravel logs: <code>storage/logs/laravel.log</code></li>
            <li>Make sure <code>storage/app/public/media</code> exists</li>
        </ol>
    </div>

    <div style="margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 5px;">
        <strong>📁 Storage Path:</strong><br>
        <code>{{ storage_path('app/public') }}</code><br><br>
        <strong>Public URL:</strong><br>
        <code>{{ asset('storage') }}</code>
    </div>
</div>
</body>
</html>
--}}
