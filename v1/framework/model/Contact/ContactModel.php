<?php
require url_config . 'includes/db/db_connect.php';

if (!class_exists('ContactModel')) {
class ContactModel
{
    private $con;
    private $db;
    private $res;

    function __construct()
    {
        $this->db = new DB_CONNECT();
        $this->con = $this->db->connect();
        $this->res = (object) [];
    }

    public function create($data)
    {
        if (!isset($data->name, $data->email)) {
            $this->res->status = false;
            $this->res->message = 'Name and email are required';
            return $this->res;
        }
        $name = $this->con->quote($data->name);
        $email = $this->con->quote($data->email);
        $subject = isset($data->subject) ? $this->con->quote($data->subject) : 'NULL';
        $message = isset($data->message) ? $this->con->quote($data->message) : 'NULL';
        $sql = "INSERT INTO contacts (name, email, subject, message, is_active) VALUES ($name, $email, $subject, $message, 1)";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute()) {
            $this->res->status = true;
            $this->res->message = 'Contact created';
            $this->res->respData = (object) ['id' => (int) $this->con->lastInsertId()];
        } else {
            $this->res->status = false;
            $this->res->message = 'Failed to create contact';
        }
        return $this->res;
    }

    /** Count of active contacts (is_active = 1). */
    public function getCount()
    {
        $sql = "SELECT COUNT(*) AS cnt FROM contacts WHERE is_active = 1";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute()) {
            $row = $stmt->fetch(PDO::FETCH_OBJ);
            return (int) ($row->cnt ?? 0);
        }
        return 0;
    }

    public function list()
    {
        $sql = "SELECT id, name, email, subject, message, is_active, created_at, updated_at FROM contacts WHERE is_active = 1 ORDER BY created_at DESC";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute()) {
            $this->res->status = true;
            $this->res->respData = $stmt->fetchAll(PDO::FETCH_OBJ);
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }

    public function getById($id)
    {
        $id = (int) $id;
        $sql = "SELECT id, name, email, subject, message, is_active, created_at, updated_at FROM contacts WHERE id = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        if ($row) {
            $this->res->status = true;
            $this->res->respData = $row;
        } else {
            $this->res->status = false;
            $this->res->message = 'Contact not found';
        }
        return $this->res;
    }

    public function update($data)
    {
        if (!isset($data->id)) {
            $this->res->status = false;
            $this->res->message = 'Contact id is required';
            return $this->res;
        }
        $id = (int) $data->id;
        $name = isset($data->name) ? $this->con->quote($data->name) : null;
        $email = isset($data->email) ? $this->con->quote($data->email) : null;
        $subject = isset($data->subject) ? $this->con->quote($data->subject) : null;
        $message = isset($data->message) ? $this->con->quote($data->message) : null;
        $is_active = isset($data->is_active) ? (int) $data->is_active : null;
        $updates = [];
        if ($name !== null) $updates[] = "name = $name";
        if ($email !== null) $updates[] = "email = $email";
        if ($subject !== null) $updates[] = "subject = $subject";
        if ($message !== null) $updates[] = "message = $message";
        if ($is_active !== null) $updates[] = "is_active = $is_active";
        if (empty($updates)) {
            $this->res->status = false;
            $this->res->message = 'No fields to update';
            return $this->res;
        }
        $sql = "UPDATE contacts SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = $id";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute() && $stmt->rowCount() >= 0) {
            $this->res->status = true;
            $this->res->message = 'Contact updated';
        } else {
            $this->res->status = false;
            $this->res->message = 'Failed to update contact';
        }
        return $this->res;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $sql = "UPDATE contacts SET is_active = 0, updated_at = NOW() WHERE id = ?";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute([$id])) {
            $this->res->status = true;
            $this->res->message = 'Contact deleted';
        } else {
            $this->res->status = false;
            $this->res->message = 'Failed to delete contact';
        }
        return $this->res;
    }

    function __destruct()
    {
        $this->con = null;
        $this->db->close();
    }
}
}
