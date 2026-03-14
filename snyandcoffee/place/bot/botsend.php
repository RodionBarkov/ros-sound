<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);

    // Ваш токен бота и ID чата(замените на корректные значения)
    $token = '7567059311:AAGN2Lclbsx4OX0uBqjSH2LmCTZKMMSRUaw';
    $chat_id = '-1002508997426';

    // Форматируем сообщение
    $message = "🟠 <b>НОВЫЙ ГОСТЬ</b> \n \n".
               "<b>Имя: </b>".$name."\n".
               "<b>Телефон: </b>" .$phone;

    // URL для отправки сообщения 
    $url = "https://api.telegram.org/bot$token/sendMessage";

    // Параметры для отправки
    $data = [
        'chat_id' => $chat_id,
        'text' => $message,
        'parse_mode' => 'HTML' // Устанавливаем режим разбора для HTML
    ];

    // Инициализация cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Отправка запроса
    $response = curl_exec($ch);
    curl_close($ch);

    // Проверка ответа
    if ($response) {
        echo "success";
    } else {
        echo "error";
    }

}
?>
