<?php
require url_config . 'framework/model/Contact/ContactModel.php';

class ContactController
{
    public function create($data)
    {
        $model = new ContactModel();
        $r = $model->create($data);
        return $r->status ? getResponseStatusMessages(201, $r->message, $r->respData ?? null) : getResponseStatusMessages(400, $r->message ?? 'Error');
    }

    public function list($data)
    {
        $model = new ContactModel();
        $r = $model->list();
        return $r->status ? getResponseStatusMessages(200, 'Success', $r->respData) : getResponseStatusMessages(500, $r->message ?? 'Error');
    }

    public function getById($data)
    {
        $id = $data->id ?? null;
        if (!$id) return getResponseStatusMessages(400, 'Contact id required');
        $model = new ContactModel();
        $r = $model->getById($id);
        return $r->status ? getResponseStatusMessages(200, 'Success', $r->respData) : getResponseStatusMessages(404, $r->message ?? 'Not found');
    }

    public function update($data)
    {
        $model = new ContactModel();
        $r = $model->update($data);
        return $r->status ? getResponseStatusMessages(200, $r->message) : getResponseStatusMessages(400, $r->message ?? 'Error');
    }

    public function delete($data)
    {
        $id = $data->id ?? null;
        if (!$id) return getResponseStatusMessages(400, 'Contact id required');
        $model = new ContactModel();
        $r = $model->delete($id);
        return $r->status ? getResponseStatusMessages(200, $r->message) : getResponseStatusMessages(400, $r->message ?? 'Error');
    }
}
