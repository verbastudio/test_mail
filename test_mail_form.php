<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Контактна форма</title>
  <style>
      body {
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
          background-color: #f4f7f6;
          margin: 0;
          padding: 20px;
          display: flex;
          justify-content: center;
          align-items: center;
          min-height: 100vh;
      }
      .form-container {
          background-color: #ffffff;
          padding: 30px 40px;
          border-radius: 12px;
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
          width: 100%;
          max-width: 500px;
      }
      h2 {
          color: #333;
          text-align: center;
          margin-bottom: 25px;
      }
      .form-group {
          margin-bottom: 20px;
      }
      .form-group label {
          display: block;
          margin-bottom: 8px;
          color: #555;
          font-weight: 600;
      }
      .form-group input,
      .form-group textarea {
          width: 100%;
          padding: 12px;
          border: 1px solid #ccc;
          border-radius: 8px;
          box-sizing: border-box;
          transition: border-color 0.3s, box-shadow 0.3s;
      }
      .form-group input:focus,
      .form-group textarea:focus {
          outline: none;
          border-color: #007bff;
          box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
      }
      .form-group textarea {
          resize: vertical;
          min-height: 120px;
      }
      .submit-btn {
          width: 100%;
          padding: 15px;
          background-color: #007bff;
          color: white;
          border: none;
          border-radius: 8px;
          cursor: pointer;
          font-size: 16px;
          font-weight: 600;
          transition: background-color 0.3s;
      }
      .submit-btn:hover {
          background-color: #0056b3;
      }
      .error-message, .success-message {
          text-align: center;
          padding: 15px;
          margin-bottom: 20px;
          border-radius: 8px;
          font-weight: 500;
      }
      .error-message {
          color: #721c24;
          background-color: #f8d7da;
          border: 1px solid #f5c6cb;
      }
      .success-message {
          color: #155724;
          background-color: #d4edda;
          border: 1px solid #c3e6cb;
      }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Зв'яжіться з нами</h2>
    
    <?php
    // Підключаємо класи PHPMailer
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;
    
    // Переконайтеся, що шлях до файлів правильний
    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';
    
    $name = $email = $message = "";
    $error_message = "";
    $success_message = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars(trim($_POST['name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $message = htmlspecialchars(trim($_POST['message']));
        
        if (empty($email)) {
            $error_message = "Поле Email є обов'язковим для заповнення.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Неправильний формат Email адреси.";
        } else {
            // Створюємо екземпляр PHPMailer
            $mail = new PHPMailer(true);
            
            try {
                // --- НАЛАШТУВАННЯ СЕРВЕРА ---
                // $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Увімкніть для детальної діагностики
                $mail->isSMTP();
                $mail->Host       = '';      // ВАШ SMTP СЕРВЕР (перевірте в cPanel)
                $mail->SMTPAuth   = true;
                $mail->Username   = '';  // ВАША ПОШТА НА ХОСТИНГУ
                $mail->Password   = '';       // ВАШ ПАРОЛЬ
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;    // Або ENCRYPTION_STARTTLS
                $mail->Port       = 465;                            // Порт 465 для SSL, 587 для TLS
                $mail->CharSet    = 'UTF-8';
                
                // --- ВІДПРАВНИК ТА ОТРИМУВАЧ ---
                $mail->setFrom('', 'Тестове завдання для розробника'); // Від кого лист
                $mail->addAddress('');     // Кому відправити лист
                $mail->addReplyTo($email, $name); // Дуже важливо: відповідь піде на email відвідувача
                
                // --- ФОРМУВАННЯ ЛИСТА ---
                $subject = "6weeks - Форма заповнена";
                $body = "Дані з форми:\n\n";
                $body .= "Ім'я: " . ($name ? $name : "Не вказано") . "\n";
                $body .= "Email: " . $email . "\n";
                $body .= "Повідомлення: " . ($message ? $message : "Не вказано") . "\n";
                
                $mail->isHTML(false); // Надсилаємо як звичайний текст
                $mail->Subject = $subject;
                $mail->Body    = $body;
                
                // Відправляємо лист
                $mail->send();
                $success_message = 'Дякуємо! Ваше повідомлення було успішно відправлено.';
                $name = $email = $message = ""; // Очищуємо поля форми
                
            } catch (Exception $e) {
                // У випадку помилки, показуємо детальне повідомлення
                // Для відвідувача можна зробити простіше: "Виникла помилка..."
                $error_message = "Повідомлення не було надіслано. Помилка: {$mail->ErrorInfo}";
            }
        }
    }
    ?>
    
    <?php if ($error_message): ?>
      <div class="error-message"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <?php if ($success_message): ?>
      <div class="success-message"><?php echo $success_message; ?></div>
    <?php endif; ?>

  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
    <div class="form-group">
      <label for="name">Ім’я (необов’язково)</label>
      <input type="text" id="name" name="name" value="<?php echo $name; ?>">
    </div>
    <div class="form-group">
      <label for="email">Email (обов’язково)</label>
      <input type="text" id="email" name="email" value="<?php echo $email; ?>" required>
    </div>
    <div class="form-group">
      <label for="message">Текстове поле (необов’язково)</label>
      <textarea id="message" name="message"><?php echo $message; ?></textarea>
    </div>
    <button type="submit" class="submit-btn">Відправити</button>
  </form>
</div>

</body>
</html>
