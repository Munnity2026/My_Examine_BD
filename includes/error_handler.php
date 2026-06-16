<?php
class ErrorHandler {
    private $errors = [];
    private $success = [];

    public function addError($field, $message) {
        $this->errors[$field] = $message;
    }

    public function addSuccess($message) {
        $this->success[] = $message;
    }

    public function hasErrors() {
        return !empty($this->errors);
    }

    public function getError($field) {
        return isset($this->errors[$field]) ? $this->errors[$field] : '';
    }

    public function validateEmail($email) {
        if (empty($email)) {
            $this->addError('email', "Email не может быть пустым");
            return false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addError('email', "Email имеет неверный формат");
            return false;
        }
        return true;
    }

    public function validatePassword($password) {
        if (empty($password)) {
            $this->addError('password', 'Пароль не может быть пустым');
            return false;
        } elseif (strlen($password) < 4) {
            $this->addError('password', 'Пароль должен быть не менее 4 символов');
            return false;
        }
        return true;
    }

    public function validateString($value, $fieldName, $min = 3) {
        $value = trim($value);
        if (empty($value)) {
            $this->addError($fieldName, "$fieldName не может быть пустым");
            return false;
        }
        if (strlen($value) < $min) {
            $this->addError($fieldName, "$fieldName должен быть не менее $min символов");
            return false;
        }
        return true;
    }

    public function validateCaptcha($userAnswer, $correctAnswer) {
        if (!isset($userAnswer) || (int)$userAnswer !== (int)$correctAnswer) {
            $this->addError('captcha', 'Неверно решён пример. Попробуйте ещё раз.');
            return false;
        }
        return true;
    }

    public function sanitize($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public function displayErrors() {
        if ($this->hasErrors()) {
            echo '<div class="message message-error">';
            echo '<ul style="margin: 0; padding-left: 20px; color: #d9534f;">';
            foreach ($this->errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul></div>';
        }
    }

    public function displaySuccess() {
        if (!empty($this->success)) {
            echo '<div class="message message-success" style="color: #16a34a; background: #dcfce7; padding: 10px; margin: 10px 0; border-radius: 5px;">';
            foreach ($this->success as $msg) { echo $msg; }
            echo '</div>';
        }
    }
}

class DatabaseExceptionHandler {
    private $errorHandler;
    public function __construct($handler) {
        $this->errorHandler = $handler;
    }

    public function safeQuery($mysqli, $sql, $params = []) {
        try {
            $stmt = $mysqli->prepare($sql);
            if (!$stmt) throw new Exception($mysqli->error);
            
            if (!empty($params)) {
                $types = '';
                foreach ($params as $p) {
                    $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
                }
                $stmt->bind_param($types, ...$params);
            }
            
            if (!$stmt->execute()) throw new Exception($stmt->error);
            return ['success' => true, 'stmt' => $stmt];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Ошибка базы данных: ' . $e->getMessage()];
        }
    }

    public function safeInsert($mysqli, $table, $data) {
        try {
            $fields = array_keys($data);
            $placeholders = str_repeat('?,', count($fields) - 1) . '?';
            $sql = "INSERT INTO $table (" . implode(',', $fields) . ") VALUES ($placeholders)";
            
            $stmt = $mysqli->prepare($sql);
            if (!$stmt) throw new Exception($mysqli->error);
            
            $types = '';
            $values = [];
            foreach ($data as $val) {
                $types .= is_int($val) ? 'i' : (is_float($val) ? 'd' : 's');
                $values[] = $val;
            }
            $stmt->bind_param($types, ...$values);
            
            if (!$stmt->execute()) throw new Exception($stmt->error);
            return ['success' => true, 'id' => $mysqli->insert_id];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Ошибка при сохранении: ' . $e->getMessage()];
        }
    }
}

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE])) {
        if (!headers_sent()) {
            http_response_code(500);
            echo '<div style="padding: 20px; background: #f2dede; border: 1px solid #ebccd1; text-align: center;">';
            echo '<h2>Произошла критическая ошибка</h2><p>Приносим извинения, мы уже работаем над её устранением.</p>';
            echo '</div>';
        }
    }
});
?>