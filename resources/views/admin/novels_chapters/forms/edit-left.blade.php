<div class="col-12 col-md-9">
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-article"></i> {{ __('Tiêu đề') }}:</label>
                <x-input name="title" :value="$novel->title" :required="true" placeholder="{{ __('Tiêu đề') }}" />
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i>
                    {{ __('Nội dung bài viết') }}:</label>
                <textarea name="content" class="ckeditor visually-hidden">{{ $novel->content }}</textarea>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i>
                    {{ __('Mô tả ngắn (Meta description)') }}:</label>
                <x-textarea name="excerpt">{{ $novel->excerpt }}</x-textarea>
            </div>
        </div>
    </div>
</div>

@if (!auth('admin')->user()->hasRole('partner'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let isAdminSwitch = document.querySelector("#is_admin_switch");
            let businessWrapper = document.querySelector("#business_select_wrapper");

            let isPromotionSwitch = document.querySelector("#is_promotion_switch");
            let categoriesWrapper = document.querySelector("#categories_wrapper");
            let adminCategoriesWrapper = document.querySelector("#admin_categories_wrapper");

            function toggleBusinessSelect() {
                if (isAdminSwitch.checked) {
                    businessWrapper.style.display = "none";
                } else {
                    businessWrapper.style.display = "block";
                }
            }

            function toggleCategoryCheckbox() {
                if (isPromotionSwitch.checked) {
                    categoriesWrapper.style.display = "none";
                    adminCategoriesWrapper.style.display = "none";
                } else {
                    categoriesWrapper.style.display = "block";
                    adminCategoriesWrapper.style.display = "block";
                }
            }

            // Gọi hàm khi trang load để xử lý trạng thái ban đầu
            toggleBusinessSelect();
            toggleCategoryCheckbox();

            // Lắng nghe sự kiện thay đổi của switch
            isAdminSwitch.addEventListener("change", toggleBusinessSelect);
            isPromotionSwitch.addEventListener("change", toggleCategoryCheckbox);
        });
    </script>
@else
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let isPromotionSwitch = document.querySelector("#is_promotion_switch");
            let categoriesWrapper = document.querySelector("#categories_wrapper");

            function toggleCategoryCheckbox() {
                if (isPromotionSwitch.checked) {
                    categoriesWrapper.style.display = "none";
                } else {
                    categoriesWrapper.style.display = "block";
                }
            }

            // Gọi hàm khi trang load để xử lý trạng thái ban đầu
            toggleCategoryCheckbox();

            // Lắng nghe sự kiện thay đổi của switch
            isPromotionSwitch.addEventListener("change", toggleCategoryCheckbox);
        });
    </script>
@endif
