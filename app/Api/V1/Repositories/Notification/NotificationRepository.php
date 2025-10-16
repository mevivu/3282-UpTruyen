<?php

namespace App\Api\V1\Repositories\Notification;

use App\Admin\Repositories\Notification\NotificationRepository as AdminNotificationRepository;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationRepository extends AdminNotificationRepository implements NotificationRepositoryInterface
{
    protected $model;

    public function __construct(Notification $note)
    {
        $this->model = $note;
    }

    public function get()
    {
        return $this->model->get();
    }

    public function detail($id)
    {
        return $this->model->detail($id);
    }

    public function delete($id)
    {
        return $this->model->destroy($id);
    }

    public function getNotifications()
    {
        $page = request('page', 1);
        $limit = request('limit', 10);

        return $this->model->paginate($limit, ['*'], 'page', $page);
    }
}
