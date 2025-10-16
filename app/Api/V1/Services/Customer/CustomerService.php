<?php

namespace App\Api\V1\Services\Customer;

use App\Admin\Services\File\FileService;
use App\Api\V1\Services\Customer\CustomerServiceInterface;
use App\Api\V1\Repositories\Customer\CustomerRepositoryInterface;
use Illuminate\Http\Request;
use App\Admin\Traits\Setup;
use App\Enums\Role\Role;
use App\Mail\Authentication;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Mail;

class CustomerService implements CustomerServiceInterface
{
    use Setup;

    protected $data;

    protected $repository;
    protected $customerAddressRepository;
    protected $notificationService;
    protected $instance;
    protected $fileService;


    public function __construct(
        CustomerRepositoryInterface $repository,
        FileService $fileService,
        NotificationService $notificationService
    ) {
        $this->repository = $repository;
        $this->fileService = $fileService;
        $this->notificationService = $notificationService;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $this->data['password'] = bcrypt($this->data['password']);
        $this->data['token_active_account'] = random_int(100000, 999999);
        $this->data['token_expiration'] = Carbon::now()->addMinutes(30);
        $this->data['is_email_verified'] = 0;
        $this->data['code'] = $this->createCodeUser();

        $customer = $this->repository->create($this->data);

        $this->notificationService->sendNotificationAdmin(
            'Khách hàng mới',
            'Có khách hàng mới vừa được tạo hãy tiến hành phân bổ. Mã khách hàng: ' . $customer->id,
            getAdminByRole(['businessManager']),
            route('admin.customer.edit', $customer->id)
        );

        Mail::to($this->data['customer_email'])->send(new Authentication($customer));

        $this->repository->assignRoles($customer, [Role::Customer]);


        return $customer;
    }

    public function update(Request $request)
    {

        $this->data = $request->validated();

        $imageFields = [
            'customer_avatar' => 'customer_avatar',
        ];


        foreach ($imageFields as $base64Field => $targetField) {
            if (isset($this->data[$base64Field])) {
                $this->data[$targetField] = $this->fileService->uploadBase64File('images', $this->data[$base64Field], null);
            }
        }

        $customer = $this->repository->update(auth('customer')->id(), $this->data);
        return $customer;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }

    public function updateTokenPassword(Request $request)
    {

        $customer  = $this->repository->findByKey('username', $request->input('username'));
        $this->data['token_get_password'] = $this->generateTokenGetPassword();
        $this->instance['customer'] = $this->repository->updateObject($customer, $this->data);
        return $this;
    }

    public function generateRouteGetPassword($routeName)
    {
        $this->instance['url'] = URL::temporarySignedRoute(
            $routeName,
            now()->addMinutes(5),
            [
                'token' => $this->data['token_get_password'],
                'code' => $this->instance['customer']->code
            ]
        );
        return $this;
    }

    public function getInstance()
    {
        return $this->instance;
    }
}
