
  <div class="pre-continer">
    <div class="container" id="container">
        <div class="headerstyle">
          <h2>ОСТАВЬТЕ ЗАЯВКУ</h2>
          <h4>И МЫ ПЕРЕЗВОНИМ</h4>
        </div>
        <div class="formstyle">
          <form id="contactForm">
              <!-- <label for="name">Имя:</label> -->
              <input type="text" id="name" name="name" placeholder="Имя" required>

              <!-- <label for="phone">Телефон:</label> -->
              <input type="tel" id="phone" name="phone" data-tel-input placeholder="Телефон" required>

              <button type="submit">Отправить</button>
          </form>
        </div>
    </div>
    <div class="success-message" id="successMessage" style="display: none;">
            <h3>Заявка отправлена</h3><br/>
            <p>Мы перезвоним с номера<br/>+7 (999) 848-12-60</p><br/>
            <button id="closeMessage">Закрыть</button>
    </div>
  </div>
