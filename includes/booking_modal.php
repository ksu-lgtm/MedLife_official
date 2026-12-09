<?php
// Окно «Запись к врачу» с интерактивным выбором даты и подгрузкой свободных слотов времени.
$bp = current_patient();
$bu = current_user();
$bname = $bp ? patient_name($bp) : '';
$bphone = $bp ? decrypt_field($bp['phone_enc']) : '';
?>
<style>
.slots-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
  margin-top: 6px;
}
.slot-btn {
  padding: 9px 6px;
  border: 1.5px solid var(--line);
  border-radius: 8px;
  background: #fff;
  color: var(--text);
  font: 600 14px 'Inter', sans-serif;
  cursor: pointer;
  transition: .15s;
  text-align: center;
}
.slot-btn:hover {
  border-color: var(--blue);
  background: #eef4ff;
}
.slot-btn.active {
  background: var(--blue);
  border-color: var(--blue);
  color: #fff;
}
.slots-hint {
  color: var(--muted);
  font-size: 13.5px;
  padding: 10px 12px;
  background: var(--bg);
  border-radius: 8px;
  border: 1px dashed var(--line);
}
</style>
<div class="modal" id="bookModal" aria-hidden="true">
  <div class="modal-box">
    <button class="x" type="button" data-close>&times;</button>
    <h2>Запись к врачу</h2>
    <form method="post" action="book.php" id="bookForm">
      <?= csrf_field() ?>
      <input type="hidden" name="doctor_id" id="bookDoctorId">
      <input type="hidden" name="time" id="bookTime" required>
      <div class="fg"><label>Врач</label><input type="text" id="bookDoctorName" readonly style="background:var(--bg)"></div>
      <div class="fg"><label>Ваше ФИО</label><input type="text" name="full_name" placeholder="Иванов Иван Иванович" required value="<?= h($bname) ?>"></div>
      <div class="fg"><label>Телефон</label><input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required value="<?= h($bphone) ?>" data-phone></div>
      <div class="fg"><label>Email</label><input type="email" name="email" placeholder="name@example.com" required value="<?= h($bu['email'] ?? '') ?>"></div>
      <div class="fg">
        <label>Дата приёма</label>
        <input type="date" name="date" id="bookDate" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
      </div>
      <div class="fg">
        <label>Свободное время приёма</label>
        <div id="bookSlotsContainer">
          <div class="slots-hint">Выберите дату в календаре выше, чтобы увидеть доступное время</div>
        </div>
      </div>
      <div class="fg"><label>Жалобы</label><textarea name="complaints" placeholder="Кратко опишите жалобы" maxlength="1000"></textarea></div>
      <button class="btn btn-primary btn-block" type="submit" id="bookSubmitBtn">Отправить заявку</button>
      <?php if (!$bu): ?><p class="demo" style="margin-top:14px">Для отправки заявки потребуется войти или зарегистрироваться — запись появится в личном кабинете.</p><?php endif; ?>
    </form>
  </div>
</div>

<script>
(function() {
  var dateInput = document.getElementById('bookDate');
  var timeInput = document.getElementById('bookTime');
  var docInput = document.getElementById('bookDoctorId');
  var slotsBox = document.getElementById('bookSlotsContainer');
  var form = document.getElementById('bookForm');
  var submitBtn = document.getElementById('bookSubmitBtn');

  function loadAvailableSlots() {
    var docId = docInput.value;
    var dateVal = dateInput.value;
    timeInput.value = '';

    if (!docId || !dateVal) {
      slotsBox.innerHTML = '<div class="slots-hint">Выберите дату в календаре выше, чтобы увидеть доступное время</div>';
      return;
    }

    slotsBox.innerHTML = '<div class="slots-hint">Загрузка свободных окон...</div>';

    fetch('get_available_slots.php?doctor_id=' + encodeURIComponent(docId) + '&date=' + encodeURIComponent(dateVal) + '&_t=' + Date.now())
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (data.success && data.slots && data.slots.length > 0) {
          var html = '<div class="slots-grid">';
          data.slots.forEach(function(slot) {
            html += '<button type="button" class="slot-btn" data-slot="' + slot + '">' + slot + '</button>';
          });
          html += '</div>';
          slotsBox.innerHTML = html;
          submitBtn.disabled = false;

          var btns = slotsBox.querySelectorAll('.slot-btn');
          btns.forEach(function(btn) {
            btn.addEventListener('click', function() {
              btns.forEach(function(b) { b.classList.remove('active'); });
              btn.classList.add('active');
              timeInput.value = btn.getAttribute('data-slot');
            });
          });
          // Автоматически выбираем первый доступный слот для удобства
          btns[0].click();
        } else {
          slotsBox.innerHTML = '<div class="slots-hint" style="color:#842029;background:#f8d7da;border-color:#f1c2c6">На выбранную дату все записи к этому врачу уже заняты. Пожалуйста, выберите другой день.</div>';
          submitBtn.disabled = true;
        }
      })
      .catch(function() {
        slotsBox.innerHTML = '<div class="slots-hint" style="color:#842029">Не удалось загрузить расписание. Проверьте наличие файла get_available_slots.php.</div>';
      });
  }

  if (dateInput) {
    dateInput.addEventListener('change', loadAvailableSlots);
  }

  // При открытии модального окна для конкретного врача сбрасываем или перезагружаем слоты
  document.querySelectorAll('[data-open="bookModal"]').forEach(function(btn) {
    btn.addEventListener('click', function() {
      setTimeout(function() {
        if (dateInput.value) {
          loadAvailableSlots();
        } else {
          timeInput.value = '';
          slotsBox.innerHTML = '<div class="slots-hint">Выберите дату в календаре выше, чтобы увидеть доступное время</div>';
          submitBtn.disabled = false;
        }
      }, 30);
    });
  });

  if (form) {
    form.addEventListener('submit', function(e) {
      if (!timeInput.value) {
        e.preventDefault();
        alert('Пожалуйста, выберите дату и свободное время приёма.');
      }
    });
  }
})();
</script>
