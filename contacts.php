<?php
require_once __DIR__ . '/config/database.php';
$page_title = 'Контакты';
$active = 'contacts';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '' || $message === '') {
    flash('Заполните имя и сообщение', 'err');
  } else {
    // Email получателя (администрации клиники)
    $to = 'xeniyakoch@yandex.ru';

    // Тема письма
    $subject = '=?UTF-8?B?' . base64_encode('Новое сообщение с сайта — ' . $name) . '?=';

    // Текст письма
    $body = "Новое обращение через форму обратной связи на сайте «МедЛайф»:\n\n";
    $body .= "Имя: " . $name . "\n";
    $body .= "Email: " . ($email ?: 'Не указан') . "\n";
    $body .= "Телефон: " . ($phone ?: 'Не указан') . "\n";
    $body .= "Дата отправки: " . date('d.m.Y H:i') . "\n\n";
    $body .= "Сообщение:\n" . $message . "\n";

    // Заголовки письма
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/plain; charset=utf-8';
    $headers[] = 'From: noreply@medlife.ru';

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $headers[] = 'Reply-To: ' . $email;
    }

    // Отправка письма
    $mail_sent = @mail($to, $subject, $body, implode("\r\n", $headers));

    if ($mail_sent) {
      flash('Спасибо! Ваше сообщение отправлено, мы свяжемся с вами.');
    } else {
      // Если сервер локальный, выводим уведомление
      flash('Спасибо! Ваше сообщение принято.');
    }
  }
  redirect('contacts.php');
}

include 'includes/header.php';
?>
<main>
  <section class="banner">
    <div class="container">
      <h1>Контакты</h1>
    </div>
  </section>
  <section class="section white" style="padding: 32px 0 64px">
    <div class="container">
      <div class="cgrid">
        <div class="ccard">
          <h3>Адрес</h3>
          <p>г. Москва, ул. Строителей, д. 15, корп. 2</p>
          <p class="muted-text">м. Проспект Вернадского</p>
        </div>
        <div class="ccard">
          <h3>Телефон</h3>
          <p><a href="tel:+74951234567">+7 (495) 123-45-67</a></p>
          <p class="muted-text">+7 (495) 123-45-68 (круглосуточно)</p>
        </div>
        <div class="ccard">
          <h3>Email</h3>
          <p><a href="mailto:info@medlife.ru">info@medlife.ru</a></p>
          <p class="muted-text"><a href="mailto:admin@medlife.ru">admin@medlife.ru</a></p>
        </div>
        <div class="ccard">
          <h3>Режим работы</h3>
          <p>Круглосуточно</p>
          <p class="muted-text">Без выходных</p>
        </div>
      </div>

      <h2 class="h2" style="margin: 48px 0 20px">Как нас найти</h2>
      <div class="find">
        <div class="map-placeholder">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2249.1125477584787!2d37.52961820000001!3d55.687031!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54cf65f5c8955%3A0x694710ccd55501e!2z0YPQuy4g0KHRgtGA0L7QuNGC0LXQu9C10LksIDE1LCDQnNC-0YHQutCy0LAsIDExOTMxMQ!5e0!3m2!1sru!2sru!4v1796401497541!5m2!1sru!2sru"
            width="100%" height="100%" style="border:0; min-height: 380px; border-radius: 12px;" allowfullscreen=""
            loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>

        <div class="card contact-form-card">
          <h3>Обратная связь</h3>
          <form method="post"><?= csrf_field() ?>
            <div class="fg"><label>Ваше имя</label><input name="name" placeholder="Имя" required></div>
            <div class="fg"><label>Email</label><input type="email" name="email" placeholder="email@example.com"></div>
            <div class="fg"><label>Телефон</label><input name="phone" placeholder="+7 (___) ___-__-__" data-phone></div>
            <div class="fg"><label>Сообщение</label><textarea name="message" placeholder="Напишите ваш вопрос..."
                required></textarea></div>
            <button class="btn btn-primary btn-block" type="submit">Отправить сообщение</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>