<input class="mb-3 form-control" type="file" {{ isset($required) ? 'required' : '' }} id="{{ $name }}"
    name="{{ $name }}[]" multiple />
<div id="imagePreview">
    @php
        // Decode JSON to array
        $images = isset($value) ? json_decode($value, true) : [];
    @endphp

    {{-- Check if images array exists and is not empty --}}
    @if (!empty($images) && is_array($images))
        @foreach ($images as $index => $url)
            <div class="preview-item">
                <img src="{{ asset($url) }}" alt="Image" class="imageThumb" />
                <span class="remove-btn" data-index="{{ $index }}">×</span>
            </div>
        @endforeach
    @endif
</div>

<style>
    .preview-item {
        display: inline-block;
        position: relative;
        margin: 10px 10px 0 0;
    }

    .imageThumb {
        max-height: 75px;
        border: 2px solid #ccc;
        padding: 1px;
    }

    .remove-btn {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #444;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        text-align: center;
        line-height: 18px;
        cursor: pointer;
        font-weight: bold;
    }

    .remove-btn:hover {
        background: #f00;
    }
</style>

<script>
    // Store the selected files in an array
    let selectedFiles = [];

    // Initialize with existing images if any
    document.addEventListener('DOMContentLoaded', function() {
        // Handle any existing images from server-side
        const existingImages = @json($images ?? []);

        // If there are existing images, we should track their URLs
        // (These will be handled differently during form submission)
        if (existingImages && existingImages.length > 0) {
            // Track existing images with a flag to identify them
            existingImages.forEach(url => {
                // We store URL strings for existing images
                selectedFiles.push({
                    isExisting: true,
                    url: url
                });
            });

            // Set up event listeners for remove buttons on existing images
            setupRemoveButtons();
        }
    });

    // Add event listener to the file input
    document.getElementById('{{ $name }}').addEventListener('change', function(event) {
        // Get newly selected files
        const newFiles = Array.from(event.target.files);

        // Add new files to our tracking array
        newFiles.forEach(file => {
            selectedFiles.push({
                isExisting: false,
                file: file
            });
        });

        // Clear the file input value to allow selecting the same file again if needed
        this.value = '';

        // Update the preview
        refreshImagePreviews();
    });

    function refreshImagePreviews() {
        // Clear existing previews
        const previewContainer = document.getElementById('imagePreview');
        previewContainer.innerHTML = '';

        // Recreate all previews based on current selectedFiles
        selectedFiles.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'preview-item';

            const img = document.createElement('img');
            img.className = 'imageThumb';

            if (item.isExisting) {
                img.src = item.url;
            } else {
                // Create preview for new files
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                };
                reader.readAsDataURL(item.file);
            }

            const span = document.createElement('span');
            span.innerHTML = "×";
            span.className = 'remove-btn';

            // Store the index in a data attribute
            span.dataset.index = index;

            span.onclick = function() {
                removeImage(parseInt(this.dataset.index));
            };

            div.appendChild(img);
            div.appendChild(span);
            previewContainer.appendChild(div);
        });

        // Update the actual form input (for new files only)
        updateInputFiles();
    }

    function setupRemoveButtons() {
        // Set up event listeners for existing remove buttons
        document.querySelectorAll('.remove-btn').forEach(button => {
            button.addEventListener('click', function() {
                const index = parseInt(this.dataset.index);
                removeImage(index);
            });
        });
    }

    function removeImage(index) {
        if (index >= 0 && index < selectedFiles.length) {
            // Remove the file from our array
            selectedFiles.splice(index, 1);

            // Refresh all previews to update the UI and indices
            refreshImagePreviews();
        }
    }

    function updateInputFiles() {
        const input = document.getElementById('{{ $name }}');

        // Create a new DataTransfer object
        const dataTransfer = new DataTransfer();

        // Add only the actual File objects from our array
        selectedFiles.forEach(item => {
            if (!item.isExisting && item.file) {
                dataTransfer.items.add(item.file);
            }
        });

        // Set the files property
        input.files = dataTransfer.files;

        // For form submission, you may need to add hidden inputs for existing images
        // that should be kept, or handle this server-side

        // Add hidden inputs for tracking existing images
        const existingImages = selectedFiles.filter(item => item.isExisting).map(item => item.url);

        // If you need to pass existing images during form submission
        // You can add a hidden input like this:
        let hiddenInput = document.getElementById('{{ $name }}_existing');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.id = '{{ $name }}_existing';
            hiddenInput.name = '{{ $name }}_existing';
            input.parentNode.appendChild(hiddenInput);
        }
        hiddenInput.value = JSON.stringify(existingImages);

        // Debug information
        console.log('Current files in selectedFiles array:', selectedFiles.length);
        console.log('Current files in input element:', input.files.length);
    }
</script>
