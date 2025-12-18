<?php
class Auth {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function login($username, $password) {
        $password = md5($password);

        $query = "SELECT * FROM users WHERE username=? AND password=?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            session_start();
            $_SESSION['username'] = $user['username'];
            $_SESSION['level'] = $user['level'];

            if ($user['level'] == 0) {
                header("Location: halamanA.php");
            } else {
                header("Location: halamanB.php");
            }
        } else {
            echo "Login gagal!";
        }
    }
}
