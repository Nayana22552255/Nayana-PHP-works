
<?php

class Registration extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Check whether username already exists
    public function usernameExists($username)
    {
        $sql = "SELECT id FROM users WHERE username = :username";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':username' => $username
        ]);

        return $stmt->fetch() !== false;
    }

    // Register Teacher
    public function registerTeacher($data)
    {
        try {
            $this->db->beginTransaction();

            // Insert teacher login account
            $sql = "INSERT INTO users (username, password, role)
                    VALUES (:username, :password, 'teacher')
                    RETURNING id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':username' => $data['username'],
                ':password' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                )
            ]);

            $userId = $stmt->fetchColumn();

            // Insert teacher profile
            $sql = "INSERT INTO teachers
                    (user_id, name, phone, email)
                    VALUES
                    (:user_id, :name, :phone, :email)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':user_id' => $userId,
                ':name' => $data['name'],
                ':phone' => $data['phone'],
                ':email' => $data['email']
            ]);

            $this->db->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Register Student
    public function registerStudent($data)
    {
        try {
            $this->db->beginTransaction();

            // Insert student login account
            $sql = "INSERT INTO users (username, password, role)
                    VALUES (:username, :password, 'student')
                    RETURNING id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':username' => $data['username'],
                ':password' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                )

            ]);

            $userId = $stmt->fetchColumn();

            // Insert student profile
            $sql = "INSERT INTO students
                    (user_id, name, admission_no, email,gender, phone, address)
                    VALUES
                    (:user_id, :name, :admission_no, :email ,:gender, :phone, :address)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':user_id' => $userId,
                ':name'=>$data['name'],
                ':admission_no' => $data['admission_no'],
                ':email'=>$data['email'],
                ':gender' => $data['gender'],
                ':phone' => $data['phone'],
                ':address' => $data['address']
            ]);

            $this->db->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
