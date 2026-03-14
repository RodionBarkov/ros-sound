<?php
// Настройки API
$apiUrl = "https://api.ytimes.ru/ex/client/createClientAndAddPoints"; // Укажите правильный URL
$apiToken = '463ce9f1-976f-42b0-a856-e5af3958201d-1745424549437'; // Вставьте ваш API ключ

if (
    !isset($_SERVER['REQUEST_METHOD']) 
    || $_SERVER['REQUEST_METHOD'] !== 'POST' 
    || !isset($_SERVER['CONTENT_TYPE']) 
    || strpos($_SERVER['CONTENT_TYPE'], 'application/json') === false
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request type']);
    exit;
}

// Получаем входящие данные
$input = json_decode(file_get_contents('php://input'), true);

// echo $input

// Проверяем, что все поля заполнены
if (!isset($input['firstName'], $input['phone'])) {
    http_response_code(422); // Unprocessable entity
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

$inputPhone = $input['phone']; // Получаем телефон из входящих данных
$name = $input['firstName']; // Получаем имя из входящих данных

error_log($inputPhone);

$cleaned_phone1 = str_replace(' ', '', $inputPhone);
$cleaned_phone2 = str_replace('(', '', $cleaned_phone1);
$cleaned_phone3 = str_replace(')', '', $cleaned_phone2);
$cleaned_phone4 = str_replace('+7', '', $cleaned_phone3);
$cleaned_phone5 = str_replace('-', '', $cleaned_phone4);


error_log($cleaned_phone5);
error_log($name);

// Подготовка данных для API YTimes
$guestData = [
    'name' => $name, // Имя
    'phone' => $cleaned_phone5,
    'orderPromoFreeCountChange' => '1'
];

error_log(json_encode($guestData));


// Настройка cURL для API запроса
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: $apiToken",
        'Accept: application/json;charset=UTF-8',
        'Content-Type: application/json;charset=UTF-8'
    ],
    CURLOPT_POSTFIELDS => json_encode($guestData),
    CURLOPT_RETURNTRANSFER => true,
]);

// Выполнение запроса
$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error = curl_error($curl);
curl_close($curl);

// Проверка ответа от API
if ($httpCode === 201 || $httpCode === 200) {
    echo json_encode(['success' => true, 'message' => 'Guest successfully created']);
} else {
    echo json_encode([
        'success' => false,
        'error' => $error ?: 'Failed to create guest in YTimes',
        'apiResponse' => json_decode($response, true),
    ]);
}