<?php

namespace App\Admin\Traits;

use App\Admin\Support\Breadcrumb\Breadcrumb;
use Closure;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait AdminResponse
{
    use UseLog;

    public function renderView(string $view, Breadcrumb $breadcrumbs, array $data = [])
    {
        return view($view, array_merge($data, ['breadcrumbs' => $breadcrumbs]));
    }

    public function handleStoreResponseWithCustomParam(
        $parentId,
        string $paramName,
        Request $request,
        Closure $storeFunction,
        string $indexRoute,
    ): RedirectResponse {
        DB::beginTransaction();

        try {
            $response = $storeFunction($request);

            if ($response) {
                DB::commit();
                return to_route($indexRoute, [$paramName => $parentId])->with('success', __('success'));
            }

            DB::rollback();
            return back()->with('error', __('notifyError'))->withInput();
        } catch (Exception $e) {
            DB::rollback();
            $this->logError("Error during store or update operation", $e);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function handleUpdateResponseWithCustomParam(
        $parentId,
        string $paramName,
        Request $request,
        Closure $updateFunction,
        string $indexRoute,
    ): RedirectResponse {
        DB::beginTransaction();

        try {
            $response = $updateFunction($request);

            if ($response) {
                DB::commit();
                return to_route($indexRoute, [$paramName => $parentId])->with('success', __('success'));
            }

            DB::rollback();
            return back()->with('error', __('fail'))->withInput();
        } catch (Exception $e) {
            DB::rollback();
            $this->logError("Error during update operation", $e);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }



    public function handleDeleteResponseWithCustomParam(
        $id,
        $parentId,
        string $paramName,
        Closure $deleteFunction,
        string $indexRoute,
    ): RedirectResponse {
        DB::beginTransaction();

        try {
            $response = $deleteFunction($id);

            if ($response) {
                DB::commit();
                return to_route($indexRoute, [$paramName => $parentId])->with('success', __('success'));
            }

            DB::rollback();
            return back()->with('error', __('fail'));
        } catch (Exception $e) {
            DB::rollback();
            $this->logError("Error during delete operation", $e);
            return back()->with('error', __('fail'));
        }
    }


    public function handleStoreResponse(Request $request, Closure $storeFunction, ?string $editRoute = null): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $response = $storeFunction($request);

            if ($response) {
                DB::commit();
                return $editRoute ? to_route($editRoute, ['id' => $response->id])->with('success', __('success')) : back()->with('success', __('success'));
            }

            DB::rollback();
            return back()->with('error', __('notifyError'))->withInput();
        } catch (Exception $e) {
            DB::rollback();
            $this->logError("Error during store or update operation", $e);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Generate a response for updating a resource with transaction handling.
     *
     * @param Request $request The current request instance.
     * @param Closure $updateFunction The closure function that performs the update operation.
     * @return RedirectResponse
     */
    public function handleUpdateResponse(Request $request, Closure $updateFunction): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $response = $updateFunction($request);

            if ($response) {
                DB::commit();
                return back()->with('success', __('success'));
            }

            DB::rollback();
            return back()->with('error', __('fail'))->withInput();
        } catch (Exception $e) {
            throw $e;
            DB::rollback();
            $this->logError("Error during update operation", $e);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Generate a response for deleting a resource with transaction handling.
     *
     * @param mixed $id The id of the resource to delete.
     * @param Closure $deleteFunction The closure function that performs the delete operation.
     * @return RedirectResponse
     */
    public function handleDeleteResponse($id, Closure $deleteFunction, ?string $indexRoute = null, $route_2_id = null): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $response = $deleteFunction($id);

            if ($response) {
                DB::commit();
                if($route_2_id != null) return $indexRoute ? redirect($indexRoute)->with('success', __('success')) : back()->with('success', __('success'));
                return $indexRoute ? to_route($indexRoute)->with('success', __('success')) : back()->with('success', __('success'));
            }

            DB::rollback();
            return back()->with('error', __('fail'));
        } catch (Exception $e) {
            DB::rollback();
            $this->logError("Error during delete operation", $e);
            return back()->with('error', $e->getMessage());
        }
    }
}
