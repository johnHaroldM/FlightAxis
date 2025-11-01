<?php
return [
    'expense_media' => [
        'max_file_size' => 10240, // 10MB in KB
        'allowed_extensions' => ['jpeg', 'jpg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt'],
        'allowed_mime_types' => [
            'image/jpeg',
            'image/jpg', 
            'image/png',
            'image/gif',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/plain',
        ],
        'storage_path' => 'expense-media',
        'max_files_per_expense' => 10,
    ]
];