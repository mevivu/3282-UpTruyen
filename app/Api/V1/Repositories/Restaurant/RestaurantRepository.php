<?php

namespace App\Api\V1\Repositories\Restaurant;

use App\Admin\Repositories\EloquentRepository;
use App\Api\V1\Repositories\Restaurant\RestaurantRepositoryInterface;
use App\Models\Restaurant;
use App\Models\RestaurantType;

class RestaurantRepository extends EloquentRepository implements RestaurantRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Restaurant::class;
    }

    public function getRestaurantTypes()
    {
        return RestaurantType::all();
    }

    public function paginate(array $filters)
    {
        $page = isset($filters['page']) ? max(0, $filters['page'] - 1) : 0;
        $limit = isset($filters['limit']) ? max(1, $filters['limit']) : 10;

        $query = $this->model->offset($page * $limit)->limit($limit);

        if (isset($filters['type']) && !is_null($filters['type'])) {
            $type = $filters['type'];
            $query->whereHas('types', function ($q) use ($type) {
                $q->where('restaurant_types.id', $type);
            });
        }

        // Lấy trên app của doanh nghiệp
        if (isset($filters['business']) && !is_null($filters['business'])) {
            $business = $filters['business'];
            $query->whereHas('business_restaurant', function ($q) use ($business) {
                $q->where('business_id', $business)->where('is_approved', 1);
            });
        }

        if (isset($filters['status']) && !is_null($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['name']) && !is_null($filters['name'])) {
            $query->where('name', 'LIKE', '%' . $filters['name'] . '%');
        }

        if (isset($filters['description']) && !is_null($filters['description'])) {
            $query->where('description', 'LIKE', '%' . $filters['description'] . '%');
        }

        // Lấy trên app tổng
        if (!isset($filters['business'])) {
            $query->where('is_approved', 1);
        }

        $this->instance = $query->get();

        return $this->instance;
    }

    public function recommendedNearby(array $filters)
    {
        $limit = isset($filters['limit']) ? max(1, $filters['limit']) : 10;

        $query = $this->model->query();

        // Lấy trên app của doanh nghiệp
        if (isset($filters['business']) && !is_null($filters['business'])) {
            $business = $filters['business'];
            $query->whereHas('business_restaurant', function ($q) use ($business) {
                $q->where('business_id', $business)->where('is_approved', 1);
            });
        }

        // Lấy trên app tổng
        if (!isset($filters['business'])) {
            $query->where('is_approved', 1);
        }

        // Nếu có lat và lng, sắp xếp theo khoảng cách
        if (!empty($filters['lat']) && !empty($filters['lng'])) {
            $lat = $filters['lat'];
            $lng = $filters['lng'];

            // Công thức Haversine tính khoảng cách theo km
            $query->selectRaw("*, (
            6371 * acos(
                cos(radians(?)) * cos(radians(lat)) *
                cos(radians(lng) - radians(?)) +
                sin(radians(?)) * sin(radians(lat))
            )
        ) AS distance", [$lat, $lng, $lat])
                ->orderBy('distance');
        }

        $this->instance = $query->limit($limit)->get();

        return $this->instance;
    }
}
