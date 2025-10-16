<div class="modal modal-blur fade" id="modalAddMaterial" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Thêm vật tư') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <x-input id="inputSearchMaterial" name="search_material" :placeholder="__('Nhập từ khóa vật tư...')" />
                <div id="showSearchResultMaterial" class="list-group list-group-flush mt-2 overflow-auto"
                    style="max-height: 25rem">
                </div>
            </div>
            <div class="modal-footer text-end">
                <button type="button" class="btn" data-bs-dismiss="modal">{{ __('Đóng') }}</button>
            </div>
        </div>
    </div>
</div>
