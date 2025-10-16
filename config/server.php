<?php

return [
    /*
    |--------------------------------------------------------------------------
    | The Server which will store the Image When Uploading
    | Server sẽ đảm nhiệm chức năng lưu trữ Hình ảnh khi Upload một Hình ảnh trong Source
    |--------------------------------------------------------------------------
    |
    | The domain of the Server which has the API to Store the File When Uploading
    | Nhập Link của Server sẽ lưu trữ File, Hình ảnh khi Upload ( Trong Server có chứa API Lưu trữ )
    | API lưu trữ sẽ nhận Request là Base64 của Image và lưu vào Server
    |
    */
    'serverImageUploadMain' => 'https://cdn.datgi.com/upload.php',

    /*
    |--------------------------------------------------------------------------
    | The Server which will store the Image When Uploading
    | Server sẽ đảm nhiệm chức năng lưu trữ nhiều Hình ảnh khi Upload một Hình ảnh trong Source
    |--------------------------------------------------------------------------
    |
    | The domain of the Server which has the API to Store the File When Uploading
    | Nhập Link của Server sẽ lưu trữ File, Hình ảnh khi Upload ( Trong Server có chứa API Lưu trữ )
    | API lưu trữ sẽ nhận Request là một mảng các Files Images
    |
    */
    'serverImagesUploadMain' => 'https://cdn.datgi.com/upload-images.php',

    /*
    |--------------------------------------------------------------------------
    | The Server which will store the Files When Uploading
    | Server sẽ đảm nhiệm chức năng lưu trữ nhiều File khi Upload một File trong Source
    |--------------------------------------------------------------------------
    |
    | The domain of the Server which has the API to Store the File When Uploading
    | Nhập Link của Server sẽ lưu trữ File, Hình ảnh khi Upload ( Trong Server có chứa API Lưu trữ )
    | API lưu trữ sẽ nhận Request là một mảng các Files
    |
    */
    'serverFilesUploadMain' => 'https://cdn.datgi.com/files/upload.php',

    /*
    |--------------------------------------------------------------------------
    | Server sẽ đảm nhiệm chức năng gửi Email trong hệ thống
    |--------------------------------------------------------------------------
    |
    | Server chịu trách nhiệm gửi Email
    |
    */
    'serverSendMailMain' => 'https://mailhub.mevivu.com/sendmail/index.php',

    /*
    |--------------------------------------------------------------------------
    | Server sẽ đảm nhiệm chức năng Push Notification trong hệ thống
    |--------------------------------------------------------------------------
    |
    | Server chịu trách nhiệm Push Notification
    |
    */
    'serverPushNotification' => 'https://noti.datgi.com/send.php',
];