<input class="mb-3 form-control" type="file" {{ isset($required) ? 'required' : '' }} id="{{ $name }}"
    name="{{ $name }}[]" accept="video/*" multiple />
<div id="videoPreview">
    @php
        // Decode JSON to array
        $videos = isset($value) ? json_decode($value, true) : [];
    @endphp

    {{-- Check if videos array exists and is not empty --}}
    @if (!empty($videos) && is_array($videos))
        @foreach ($videos as $index => $url)
            <div class="preview-item">
                <video class="videoThumb" controls>
                    <source src="{{ asset($url) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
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

    .videoThumb {
        max-height: 150px;
        max-width: 250px;
        border: 2px solid #ccc;
        background-color: #000;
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
    let selectedVideos = [];

    // Initialize with existing videos if any
    document.addEventListener('DOMContentLoaded', function() {
        // Handle any existing videos from server-side
        const existingVideos = @json($videos ?? []);

        // If there are existing videos, we should track their URLs
        if (existingVideos && existingVideos.length > 0) {
            // Track existing videos with a flag to identify them
            existingVideos.forEach(url => {
                selectedVideos.push({
                    isExisting: true,
                    url: url
                });
            });

            // Set up event listeners for remove buttons on existing videos
            setupRemoveButtons();
        }
    });

    // Add event listener to the file input
    document.getElementById('{{ $name }}').addEventListener('change', function(event) {
        // Get newly selected files
        const newVideos = Array.from(event.target.files);

        // Filter only video files
        const videoFiles = newVideos.filter(file => file.type.startsWith('video/'));

        // Add new videos to our tracking array
        videoFiles.forEach(file => {
            selectedVideos.push({
                isExisting: false,
                file: file
            });
        });

        // Clear the file input value to allow selecting the same file again if needed
        this.value = '';

        // Update the preview
        refreshVideoPreviews();
    });

    function refreshVideoPreviews() {
        // Clear existing previews
        const previewContainer = document.getElementById('videoPreview');
        previewContainer.innerHTML = '';

        // Recreate all previews based on current selectedVideos
        selectedVideos.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'preview-item';

            const video = document.createElement('video');
            video.className = 'videoThumb';
            video.controls = true;

            if (item.isExisting) {
                const source = document.createElement('source');
                source.src = item.url;
                source.type = 'video/mp4';
                video.appendChild(source);
            } else {
                // Create preview for new files
                video.src = URL.createObjectURL(item.file);
            }

            const span = document.createElement('span');
            span.innerHTML = "×";
            span.className = 'remove-btn';

            // Store the index in a data attribute
            span.dataset.index = index;

            span.onclick = function() {
                removeVideo(parseInt(this.dataset.index));
            };

            div.appendChild(video);
            div.appendChild(span);
            previewContainer.appendChild(div);
        });

        // Update the actual form input (for new videos only)
        updateInputVideos();
    }

    function setupRemoveButtons() {
        // Set up event listeners for existing remove buttons
        document.querySelectorAll('.remove-btn').forEach(button => {
            button.addEventListener('click', function() {
                const index = parseInt(this.dataset.index);
                removeVideo(index);
            });
        });
    }

    function removeVideo(index) {
        if (index >= 0 && index < selectedVideos.length) {
            // Remove the video from our array
            selectedVideos.splice(index, 1);

            // Refresh all previews to update the UI and indices
            refreshVideoPreviews();
        }
    }

    function updateInputVideos() {
        const input = document.getElementById('{{ $name }}');

        // Create a new DataTransfer object
        const dataTransfer = new DataTransfer();

        // Add only the actual File objects from our array
        selectedVideos.forEach(item => {
            if (!item.isExisting && item.file) {
                dataTransfer.items.add(item.file);
            }
        });

        // Set the files property
        input.files = dataTransfer.files;

        // Add hidden inputs for tracking existing videos
        const existingVideos = selectedVideos.filter(item => item.isExisting).map(item => item.url);

        // Add hidden input for existing videos
        let hiddenInput = document.getElementById('{{ $name }}_existing');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.id = '{{ $name }}_existing';
            hiddenInput.name = '{{ $name }}_existing';
            input.parentNode.appendChild(hiddenInput);
        }
        hiddenInput.value = JSON.stringify(existingVideos);
    }
</script>
