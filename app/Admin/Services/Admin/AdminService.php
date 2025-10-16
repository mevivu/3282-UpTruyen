<?php

namespace App\Admin\Services\Admin;

use App\Admin\Services\Admin\AdminServiceInterface;
use App\Admin\Repositories\Admin\AdminRepositoryInterface;
use App\Admin\Traits\Roles;
use App\Admin\Traits\Setup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class AdminService implements AdminServiceInterface
{
    use Roles, Setup;
    protected $data;

    protected $repository;

    protected $instance;

    public function __construct(
        AdminRepositoryInterface $repository,
    ) {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {

        $this->data = $request->validated();

        $this->data['password'] = bcrypt($this->data['password']);

        $instance = $this->repository->create($this->data);
        $instance->syncRoles($request->roles);

        return $instance;
    }

    public function update(Request $request)
    {
        $this->data = $request->safe()->except(['old_password']);

        if (isset($this->data['password']) && $this->data['password']) {
            $this->data['password'] = bcrypt($this->data['password']);
        } else {
            unset($this->data['password']);
        }

        $this->repository->syncAdminRoles($this->data['id'], $request->roles);

        if (auth('admin')->check()) {
            $this->data['updated_by'] = auth('admin')->id();
        }

        $admin = $this->repository->update($this->data['id'], $this->data);

        return $admin;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }

    public function updateTokenPassword(Request $request)
    {

        $admin  = $this->repository->getQueryBuilder()->where('email', $request->input('email'))->first();
        $this->data['token_get_password'] = $this->generateTokenGetPassword();
        $this->repository->updateObject($admin, $this->data);
        return $this;
    }

    public function generateRouteGetPassword($routeName)
    {
        $this->instance['url'] = URL::temporarySignedRoute(
            $routeName,
            now()->addMinutes(30),
            [
                'token' => $this->data['token_get_password'],
            ]
        );
        return $this;
    }

    public function getInstance()
    {
        return $this->instance;
    }
}
