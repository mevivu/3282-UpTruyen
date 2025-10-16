<?php

namespace App\Admin\DataTables\Customer;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Traits\GetConfig;

class CustomerDataTable extends BaseDataTable
{

    protected $nameTable = 'customerTable';


    protected array $actions = ['reset', 'reload'];

    public function __construct(
        CustomerRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'customer_fullname' => 'admin.customer.datatable.customer_fullname',
            'customer_avatar' => 'admin.customer.datatable.customer_avatar',
            'action' => 'admin.customer.datatable.action',
            'admin' => 'admin.customer.datatable.admin',
            'customer_category' => 'admin.customer.datatable.customer_category',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0, 2, 3, 4, 5, 6];


        $this->columnSearchSelect = [];
    }

    public function query()
    {
        // Lấy query mặc định từ repository
        $query = $this->repository->getByQueryBuilder([], ['admin', 'customer_category']);

        if (isEmployee()) {
            $query->where('admin_id', auth('admin')->id());
        }

        return $query;
    }



    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.customer', []);
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'customer_avatar' => $this->view['customer_avatar'],
            'customer_fullname' => $this->view['customer_fullname'],
            'admin' => $this->view['admin'],
            'customer_category' => $this->view['customer_category'],
        ];
    }


    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'action' => $this->view['action'],
        ];
    }


    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['id', 'customer_fullname', 'customer_avatar', 'action', 'admin', 'customer_category'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'customer_fullname' => function ($query, $keyword) {
                $query->whereRaw("CONCAT(customer_firstname, ' ', customer_lastname) LIKE ?", ["%{$keyword}%"]);
            },
            'admin' => function ($query, $keyword) {
                $query->whereHas('admin', function ($subQuery) use ($keyword) {
                    $subQuery->where('firstname', 'like', '%' . $keyword . '%')
                        ->orWhere('lastname', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%');
                });
            },
            'customer_category' => function ($query, $keyword) {
                $query->whereHas('customer_category', function ($subQuery) use ($keyword) {
                    $subQuery->where('name', 'like', '%' . $keyword . '%');
                });
            },
        ];
    }
}
