document.querySelector('#sendForm').addEventListener('submit', async function(event) {
    event.preventDefault();
    
    // Собираем данные формы
    const formData = new FormData(event.target);
    
    // Преобразуем в JSON для отправки на сервер
    const dataToSend = {
        firstName: formData.get('name'),
        phone: formData.get('phone')  
    };


    

    try {
        // Отправляем данные на сервер через POST
        const response = await fetch('api/send-to-ytimes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dataToSend) // Данные в формате JSON
        });
        

        // Ответ от бэкенда
        const result = await response.json();
        if (result.success) {
            // alert('Гость успешно зарегистрирован!');
            
                document.getElementById('container').style.display = 'none';
                document.getElementById('private').style.display = 'none';
                document.getElementById('header').style.display = 'none';
                document.getElementById('successMessage').style.display = 'block';
           
        } else {
            alert('Ошибка: ' + result.error);
        }
        
    } catch (error) {
        console.error('Ошибка при отправке:', error);
        alert('Не удалось выполнить запрос. Проверьте соединение.');
    }


});