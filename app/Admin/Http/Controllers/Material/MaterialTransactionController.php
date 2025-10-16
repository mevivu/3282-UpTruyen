<?php

namespace App\Admin\Http\Controllers\Material;

use App\Admin\DataTables\MaterialTransaction\MaterialExportTransactionDataTable;
use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Material\MaterialTransactionRequest;
use App\Admin\Repositories\Material\MaterialRepositoryInterface;
use App\Admin\Repositories\Supplier\SupplierRepositoryInterface;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Repositories\MaterialTransaction\MaterialTransactionRepositoryInterface;
use App\Admin\Services\MaterialTransaction\MaterialTransactionServiceInterface;
use App\Admin\DataTables\MaterialTransaction\MaterialImportTransactionDataTable;
use App\Enums\DefaultStatus;
use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Enums\Material\MaterialTransactionType;
use App\Enums\Payment\PaymentStatus;
use DB;
use Illuminate\Http\Request;

class MaterialTransactionController extends Controller
{
    protected $supplierRepository;
    protected $customerRepository;
    protected $materialRepository;

    public function __construct(
        MaterialTransactionRepositoryInterface $repository,
        MaterialTransactionServiceInterface $service,
        SupplierRepositoryInterface $supplierRepository,
        CustomerRepositoryInterface $customerRepository,
        MaterialRepositoryInterface $materialRepository,
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
        $this->supplierRepository = $supplierRepository;
        $this->customerRepository = $customerRepository;
        $this->materialRepository = $materialRepository;
    }

    public function getView()
    {
        return [
            'index' => 'admin.material_transaction.index',
            'create' => 'admin.material_transaction.create',
            'edit' => 'admin.material_transaction.edit',
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.material_transaction.index',
            'index_export' => 'admin.material_transaction.export',
            'create' => 'admin.material_transaction.create',
            'edit' => 'admin.material_transaction.edit',
            'delete' => 'admin.material_transaction.delete',
            'materials.search' => 'admin.material_transaction.materials.search',
        ];
    }

    public function index(MaterialImportTransactionDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('material_transaction_list')),
        ]);
    }

    public function export(MaterialExportTransactionDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('material_transaction_list')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('material_transaction_list'), route($this->route['index']))->add(__('add')),
            [
                'suppliers' => $this->supplierRepository->getAll(),
                'types' => MaterialTransactionType::asSelectArray()
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('material_transaction_list'), $instance->type === MaterialTransactionType::Export->value ? route($this->route['index_export']) : route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'statuses' => DefaultStatus::asSelectArray(),
                'payment_status' => PaymentStatus::asSelectArray(),
                'payment_methods' => MaintenanceOrderPaymentMethod::asSelectArray(),
            ]
        );
    }

    public function store(MaterialTransactionRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(MaterialTransactionRequest $request)
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request);
        });
    }

    public function delete($id)
    {
        return $this->handleDeleteResponse($id, function ($id) {
            return $this->service->delete($id);
        }, $this->route['index']);
    }

    public function searchRenderMaterial(Request $request)
    {
        $materials = $this->materialRepository->searchAllLimit($request->input('key') ?? '');
        return view('admin.material_transaction.partials.list-search-result-material', [
            'materials' => $materials,
        ]);
    }

    public function addMaterial(Request $request)
    {
        $material = $this->materialRepository->findOrFail($request->input('material_id'));
        $response = view('admin.material_transaction.partials.add-item', compact('material'))->render();
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => $response
        ], 200);
    }

    public function calculateTotalBeforeSave(Request $request)
    {
        $total = 0;
        $materialTransactionDetail = $request->input('material_transaction_detail', []);

        if (isset($materialTransactionDetail['quantity']) && isset($materialTransactionDetail['unit_price'])) {
            $quantities = $materialTransactionDetail['quantity'];
            $unitPrices = $materialTransactionDetail['unit_price'];

            for ($i = 0; $i < count($quantities); $i++) {
                $quantity = (int) $quantities[$i];
                $unitPrice = (float) $unitPrices[$i];
                $total += $quantity * $unitPrice;
            }
        }
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => view('admin.material_transaction.partials.total', [
                'total' => $total,
            ])->render()
        ], 200);
    }

    public function deleteItemMaterial($id)
    {
        if ($id && DB::table('material_transaction_details')->where('id', $id)->delete()) {
            return response()->json([
                'status' => 200,
                'msg' => __('success')
            ], 200);
        }
        return response()->json([
            'status' => 400,
            'msg' => __('notifyFail')
        ], 400);
    }
}
