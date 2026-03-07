<?php
require url_config . 'includes/db/db_connect.php';

if (!class_exists('QuoteModel')) {
class QuoteModel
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
        $phone = isset($data->phone) ? $this->con->quote($data->phone) : 'NULL';
        $type = isset($data->type) ? $this->con->quote($data->type) : 'NULL';
        $timeline = isset($data->timeline) ? $this->con->quote($data->timeline) : 'NULL';
        $budget = isset($data->budget) ? $this->con->quote($data->budget) : 'NULL';
        $message = isset($data->message) ? $this->con->quote($data->message) : 'NULL';
        $sql = "INSERT INTO quotes (name, email, phone, type, timeline, budget, message, is_active) VALUES ($name, $email, $phone, $type, $timeline, $budget, $message, 1)";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute()) {
            $this->res->status = true;
            $this->res->message = 'Quote created';
            $this->res->respData = (object) ['id' => (int) $this->con->lastInsertId()];
        } else {
            $this->res->status = false;
            $this->res->message = 'Failed to create quote';
        }
        return $this->res;
    }

    /** Count of active quotes (is_active = 1). */
    public function getCount()
    {
        $sql = "SELECT COUNT(*) AS cnt FROM quotes WHERE is_active = 1";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute()) {
            $row = $stmt->fetch(PDO::FETCH_OBJ);
            return (int) ($row->cnt ?? 0);
        }
        return 0;
    }

    public function list()
    {
        $sql = "SELECT id, name, email, phone, type, timeline, budget, message, is_active, created_at, updated_at FROM quotes WHERE is_active = 1 ORDER BY created_at DESC";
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
        $sql = "SELECT id, name, email, phone, type, timeline, budget, message, is_active, created_at, updated_at FROM quotes WHERE id = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        if ($row) {
            $this->res->status = true;
            $this->res->respData = $row;
        } else {
            $this->res->status = false;
            $this->res->message = 'Quote not found';
        }
        return $this->res;
    }

    public function update($data)
    {
        if (!isset($data->id)) {
            $this->res->status = false;
            $this->res->message = 'Quote id is required';
            return $this->res;
        }
        $id = (int) $data->id;
        $name = isset($data->name) ? $this->con->quote($data->name) : null;
        $email = isset($data->email) ? $this->con->quote($data->email) : null;
        $phone = isset($data->phone) ? $this->con->quote($data->phone) : null;
        $type = isset($data->type) ? $this->con->quote($data->type) : null;
        $timeline = isset($data->timeline) ? $this->con->quote($data->timeline) : null;
        $budget = isset($data->budget) ? $this->con->quote($data->budget) : null;
        $message = isset($data->message) ? $this->con->quote($data->message) : null;
        $is_active = isset($data->is_active) ? (int) $data->is_active : null;
        $updates = [];
        if ($name !== null) $updates[] = "name = $name";
        if ($email !== null) $updates[] = "email = $email";
        if ($phone !== null) $updates[] = "phone = $phone";
        if ($type !== null) $updates[] = "type = $type";
        if ($timeline !== null) $updates[] = "timeline = $timeline";
        if ($budget !== null) $updates[] = "budget = $budget";
        if ($message !== null) $updates[] = "message = $message";
        if ($is_active !== null) $updates[] = "is_active = $is_active";
        if (empty($updates)) {
            $this->res->status = false;
            $this->res->message = 'No fields to update';
            return $this->res;
        }
        $sql = "UPDATE quotes SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = $id";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute() && $stmt->rowCount() >= 0) {
            $this->res->status = true;
            $this->res->message = 'Quote updated';
        } else {
            $this->res->status = false;
            $this->res->message = 'Failed to update quote';
        }
        return $this->res;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $sql = "UPDATE quotes SET is_active = 0, updated_at = NOW() WHERE id = ?";
        $stmt = $this->con->prepare($sql);
        if ($stmt->execute([$id])) {
            $this->res->status = true;
            $this->res->message = 'Quote deleted';
        } else {
            $this->res->status = false;
            $this->res->message = 'Failed to delete quote';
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
