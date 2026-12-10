<?php
class Auth
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function login($login, $password)
    {
        // Ищем по колонке login
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user) {
            // Проверяем пароль. 
            // Поддерживаем современный хеш (password_verify) и старый md5
            $isValid = false;
            if (password_verify($password, $user['password_hash'])) {
                $isValid = true;
            } elseif (md5($password) === $user['password_hash']) {
                $isValid = true;
            }

            if ($isValid) {
                // Очищаем старую сессию
                $_SESSION = array();

                // Устанавливаем новые данные (используем login вместо username)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['login'];
                $_SESSION['login_time'] = time();

                // Обновляем время последнего входа (если колонка есть)
                try {
                    $upd = $this->pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    $upd->execute([$user['id']]);
                } catch (Exception $e) {
                }

                return true;
            }
        }
        return false;
    }

    public function check()
    {
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }

    public function logout()
    {
        // Очищаем все данные сессии
        $_SESSION = array();

        // Удаляем куки сессии
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Уничтожаем сессию
        session_destroy();

        return true;
    }

    public function getUser()
    {
        if ($this->check()) {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
        }
        return null;
    }
}
?>