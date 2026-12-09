<?php
  require_once __DIR__ . '/config/database.php';
  $page_title = 'Главная';
  $active = 'home';
  $top = get_doctors();
  include 'includes/header.php';
$errors = [];
  $name = $email = '';
  $consent = $subscribed = false;
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'newsletter') {
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $consent = ($_POST['consent'] ?? '') === '1';
    if (!preg_match('/^.{1,80}$/usD', $name) || !preg_match('/\p{L}/u', $name) || preg_match('/[[:cntrl:]]/u', $name)) {
      $errors['name'] = 'Введите имя длиной до 80 символов, содержащее хотя бы одну букву.';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = 'Введите адрес электронной почты, например anna@example.ru.';
    }
    if (!$consent) $errors['consent'] = 'Для подписки подтвердите согласие.';
    if (!$errors) {
      try {
        $path = getenv('NEWSLETTER_DB_PATH');
        if (!$path) throw new RuntimeException('Newsletter storage is unconfigured');
        $db = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $db->exec('CREATE TABLE IF NOT EXISTS newsletter_subscribers (
          email TEXT PRIMARY KEY COLLATE NOCASE, name TEXT NOT NULL, consent_at TEXT NOT NULL
        )');
        $insert = $db->prepare('INSERT INTO newsletter_subscribers (email, name, consent_at)
          VALUES (?, ?, CURRENT_TIMESTAMP) ON CONFLICT(email) DO NOTHING');
        $insert->execute([$email, $name]);
        $subscribed = true;
        $name = $email = '';
        $consent = false;
      } catch (RuntimeException $exception) {
        $errors['storage'] = 'Не удалось сохранить подписку. Попробуйте позже.';
      }
    }
  }
?>
<main>
  <section class="hero">
    <div class="container">
      <div>
        <h1>Медицинский центр, где о вас заботятся круглосуточно</h1>
        <p>Записывайтесь к врачам, узнавайте о палатах стационара и отслеживайте статус заявок в личном кабинете — без
          звонков и очередей.</p>
        <div class="acts">
          <a href="doctors.php" class="btn btn-primary">Записаться к врачу</a>
          <a href="stationary.php" class="btn btn-outline">Стационар</a>
        </div>
      </div>
      <img src="assets/images/hero.webp" width="800" height="600" fetchpriority="high"
        alt="Холл медицинского центра МедЛайф">
    </div>
  </section>

  <section class="section white">
    <div class="container">
      <h2 class="sec-title">Всё для вашего здоровья в одном месте</h2>
      <div class="grid4">
        <div class="feat">
          <h3>Онлайн-запись к врачу</h3>
          <p>Выберите специалиста по стажу и специализации и отправьте заявку за минуту.</p>
        </div>
        <div class="feat">
          <h3>Стационар</h3>
          <p>Категории палат, их стоимость и количество свободных мест — всегда актуально.</p>
        </div>
        <div class="feat">
          <h3>Личный кабинет</h3>
          <p>История записей и госпитализаций со статусами рассмотрения в одном месте.</p>
        </div>
        <div class="feat">
          <h3>Работаем 24/7</h3>
          <p>Приёмное отделение принимает пациентов круглосуточно и без выходных.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2 class="sec-title">Наши врачи</h2>
      <p class="sec-sub">Опытные специалисты, готовые помочь вам</p>

      <div class="slider-wrapper">
        <button class="slider-btn prev" id="docSliderPrev" aria-label="Назад">&#10094;</button>
        <div class="doctors-slider" id="doctorsSlider">
          <?php foreach ($top as $d):
            include 'includes/doctor_card.php';
          endforeach; ?>
        </div>
        <button class="slider-btn next" id="docSliderNext" aria-label="Вперёд">&#10095;</button>
      </div>

      <div class="center mt"><a href="doctors.php" class="btn btn-outline">Все врачи</a></div>
    </div>
  </section>

  <section class="section white" id="newsletter" aria-labelledby="newsletter-title">
    <div class="container">
      <h2 class="sec-title" id="newsletter-title">Письма от МедЛайф</h2>
      <p class="sec-sub">Присылаем новости центра и памятки о том, как подготовиться к приёму и обследованиям.</p>
      <?php if ($subscribed): ?><p role="status">Спасибо! Ваш адрес в списке рассылки.</p><?php endif; ?>
      <form class="newsletter-form" method="post" action="#newsletter">
        <input type="hidden" name="form" value="newsletter">
        <label>Имя
          <input name="name" autocomplete="given-name" required maxlength="80"
            value="<?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </label>
        <?php if (isset($errors['name'])): ?><small role="alert"><?= $errors['name'] ?></small><?php endif; ?>
        <label>E-mail
          <input type="email" name="email" autocomplete="email" required maxlength="254"
            value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </label>
        <?php if (isset($errors['email'])): ?><small role="alert"><?= $errors['email'] ?></small><?php endif; ?>
        <label class="newsletter-consent"><input type="checkbox" name="consent" value="1" required <?= $consent ? 'checked' : '' ?>>
          Соглашаюсь на обработку моего имени и адреса электронной почты для получения рассылки МедЛайф.</label>
        <?php if (isset($errors['consent'])): ?><small role="alert"><?= $errors['consent'] ?></small><?php endif; ?>
        <?php if (isset($errors['storage'])): ?><p role="alert"><?= $errors['storage'] ?></p><?php endif; ?>
        <button type="submit" class="btn btn-primary">Подписаться</button>
      </form>
    </div>
  </section>

  <section class="cta">
    <div class="container">
      <div>
        <h2>Нужна консультация?</h2>
        <p>Позвоните нам круглосуточно: <a href="tel:+74951234568" style="color: #fff; text-decoration: underline;">+7
            (495) 123-45-68</a></p>
      </div>
      <a href="doctors.php" class="btn btn-white">Записаться онлайн</a>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
