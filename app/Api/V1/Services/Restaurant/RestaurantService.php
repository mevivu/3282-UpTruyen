<?php

namespace App\Api\V1\Services\Restaurant;

use App\Admin\Repositories\RestaurantOpeningHour\RestaurantOpeningHourRepositoryInterface;
use App\Api\V1\Services\Restaurant\RestaurantServiceInterface;
use  App\Api\V1\Repositories\Restaurant\RestaurantRepositoryInterface;
use App\Enums\Restaurant\DayOfWeek;
use Illuminate\Http\Request;

class RestaurantService implements RestaurantServiceInterface
{
    protected $data;

    protected $repository;
    protected $restaurantOpeningHourRepository;

    public function __construct(
        RestaurantRepositoryInterface $repository,
        RestaurantOpeningHourRepositoryInterface $restaurantOpeningHourRepository,
    ) {
        $this->repository = $repository;
        $this->restaurantOpeningHourRepository = $restaurantOpeningHourRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $this->data['lng'] = $this->data['address_longitude'];
        $this->data['lat'] = $this->data['address_latitude'];
        $instance = $this->repository->create($this->data);
        $instance->types()->attach($this->data['restaurant_type_id']);
        $instance->admins()->attach(auth()->id());
        $businesses = auth('restaurant')->user()->admin_restaurant_businesses;
        foreach ($businesses as $business) {
            $business->restaurants()->attach($instance->id);
        }

        $this->handleOpeningTime($instance);

        return $instance;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();

        $this->data['lng'] = $this->data['address_longitude'];
        $this->data['lat'] = $this->data['address_latitude'];
        $instance = $this->repository->update($this->data['id'], $this->data);

        // Đồng bộ loại nhà hàng
        $instance->types()->sync($this->data['restaurant_type_id']);

        $this->handleOpeningTime($instance);

        return $instance;
    }


    public function delete($id)
    {
        return $this->repository->delete($id);
    }

    private function handleOpeningTime($instance)
    {
        foreach (DayOfWeek::asSelectArray() as $dayKey => $value) {
            if (isset($this->data[$dayKey])) {
                $openingHours = $this->data[$dayKey]['opening_hours'];
                $closedHours = $this->data[$dayKey]['closed_hours'];

                $period = 1;
                foreach ($openingHours as $index => $openingHour) {
                    $closedHour = $closedHours[$index];
                    $this->restaurantOpeningHourRepository->create([
                        'restaurant_id' => $instance->id,
                        'period' => $period,
                        'day_of_week' => $dayKey,
                        'opening_hours' => $openingHour,
                        'closed_hours' => $closedHour
                    ]);
                    $period++;
                }
            }
        }
    }
}
