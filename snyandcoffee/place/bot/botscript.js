document.getElementById('sendForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Остановка отправки формы

    // Применяем класс размытия
    container.classList.add('blur');

    const name = document.getElementById('name').value;
    const phone = document.getElementById('phone').value;

    const formData = new FormData();
    formData.append('name', name);
    formData.append('phone', phone);

    fetch('bot/botsend.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    // .then(data => {
    //     if (data === 'success') {
    //         document.getElementById('container').classList.add('blurred');
    //         document.getElementById('successMessage').style.display = 'block';
    //     }
    // })
    // .catch(error => console.error('Ошибка:', error));

    // document.getElementById('closeMessage').addEventListener('click', function() {
    //     const successMessage = document.getElementById('successMessage');
    //     successMessage.style.display = 'none';
    //     const container = document.getElementById('container');
    
    //     // Убираем размытие
    //     container.classList.remove('blur');
    //     document.getElementById('contactForm').reset(); // Сброс формы при закрытии сообщения
    // });
});


