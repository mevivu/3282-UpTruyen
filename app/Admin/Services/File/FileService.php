<?php

namespace App\Admin\Services\File;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileService
{
    private $disk = 'uploads';

    private $folder = '/';

    private $folderPrefix = 'public/uploads/';

    private $file;

    private $instance;

    private $status = true;

    public function setDisk($disk)
    {
        $this->disk = $disk;
        return $this;
    }

    public function setFolder($folder)
    {
        $this->folder = Str::finish($folder, '/');
        return $this;
    }

    public function setFolderForUser($path = '/')
    {
        $path = $path == '/' ? '/' : '/' . Str::finish($path, '/');
        return $this->setFolder('users/' . auth()->user()->id . $path);
    }

    public function setFolderPrefix($folderPrefix)
    {
        $this->folderPrefix = Str::finish($folderPrefix, '/');
        return $this;
    }

    public function setFile($file)
    {
        $this->file = $file;
        return $this;
    }

    public function upload()
    {
        $path = $this->file->storeAs($this->folder, $this->file->hashName(), $this->disk);
        $this->instance = $this->folderPrefix . $path;
        return $this;
    }

    public function uploadFilepondEncode()
    {
        $file = json_decode($this->file, true);

        return $this->uploadFileBase64($file);
    }

    public function uploadCheckFilepondEncode($fileExists)
    {
        $file = json_decode($this->file, true);
        if (array_key_exists($file['id'], $fileExists)) {
            $this->instance = Str::after($fileExists[$file['id']], url('/'));
            return $this;
        }
        return $this->uploadFileBase64($file);
    }

    private function uploadFileBase64($file)
    {
        $fileContent = base64_decode($file['data']);

        $pathFile = $this->folder . uniqid_real() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);

        Storage::disk($this->disk)->put($pathFile, $fileContent);

        $this->instance = $this->folderPrefix . $pathFile;
        return $this;
    }

    public function move($pathFile, $newPath)
    {
        $newPath = $newPath . basename($pathFile);
        Storage::disk($this->disk)->move($pathFile, $newPath . basename($pathFile));
        $this->instance = $newPath;
        return $this;
    }

    public function delete($pathFile)
    {
        if ($pathFile != null && $pathFile != '') {
            Storage::disk($this->disk)->delete(Str::after($pathFile, $this->folderPrefix));
        }
        return $this;
    }

    public function deleteSimpleFiles(array $files)
    {

        $files = array_map(function ($value) {
            $value = Str::after(Str::after($value, url('/')), 'public/uploads/');
            return $value;
        }, $files);

        $files = array_filter($files, function ($value) {
            return !Str::startsWith($value, 'files/');
        });

        Storage::disk($this->disk)->delete(array_values($files));
        return $this;
    }

    public function getInstance()
    {
        return $this->instance;
    }

    public function getStatus(): bool
    {
        return $this->status;
    }


    /**
     * Upload a new avatar and replace the old one if it exists.
     *
     * @param string $folder Folder to store the avatar.
     * @param UploadedFile $newFile New avatar file.
     * @param string|null $currentAvatarPath Path to the current avatar to be replaced.
     * @return string New avatar path.
     */
    public function uploadAvatar(string $folder, UploadedFile $newFile, ?string $currentAvatarPath = null): string
    {
        // Set the storage folder
        $this->setFolder($folder);

        // Delete the existing avatar if it exists
        if ($currentAvatarPath) {
            $this->delete($currentAvatarPath);
        }

        // Upload the new file
        $path = $newFile->storeAs($this->folder, $newFile->hashName(), $this->disk);
        $this->instance = $this->folderPrefix . $path;

        return $this->instance;
    }

    public function uploadBase64File(string $folder, string $base64String, ?string $currentFilePath = null): string
    {
        // Set the storage folder
        $this->setFolder($folder);

        // Delete the existing file if it exists
        if ($currentFilePath) {
            $this->delete($currentFilePath);
        }

        // Parse base64 string
        if (preg_match('/^data:(.*?);base64,(.*)$/', $base64String, $matches)) {
            $mimeType = $matches[1];
            $base64Data = base64_decode($matches[2]);

            // Determine extension
            $extension = explode('/', $mimeType)[1] ?? 'png';

            // Create a temporary file
            $tmpFilePath = sys_get_temp_dir() . '/' . Str::random(16) . '.' . $extension;
            file_put_contents($tmpFilePath, $base64Data);

            // Create UploadedFile instance
            $uploadedFile = new UploadedFile(
                $tmpFilePath,
                basename($tmpFilePath),
                $mimeType,
                null,
                true // Mark as test file
            );

            // Store using existing logic
            $path = $uploadedFile->storeAs($this->folder, $uploadedFile->hashName(), $this->disk);
            $this->instance = $this->folderPrefix . $path;

            return $this->instance;
        }

        throw new \Exception('Invalid base64 string format');
    }


    public function uploadMultipleImages(string $folder, array $images): array
    {
        $uploadedPaths = [];

        foreach ($images as $image) {
            $uploadedPaths[] = $this->uploadAvatar($folder, $image);
        }

        return $uploadedPaths;
    }


    public function uploadVideos(string $folder, array $videos, Model $model = null, string $field = 'videos'): array
    {
        $videoPaths = [];
        $uploadPath = public_path("uploads/$folder"); // Đường dẫn tới thư mục public/uploads/

        // Đảm bảo thư mục tồn tại
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0775, true, true);
        }

        // Nếu có model và field, xóa video cũ
        if ($model && !empty($model->$field)) {
            $oldVideos = $model->$field;

            foreach ($oldVideos as $oldVideo) {
                $oldVideoPath = public_path($oldVideo);
                if (File::exists($oldVideoPath)) {
                    File::delete($oldVideoPath);
                }
            }
        }

        foreach ($videos as $video) {
            if ($video instanceof UploadedFile) {
                // Tạo tên file mới để tránh trùng lặp
                $fileName = uniqid() . '.' . $video->getClientOriginalExtension();
                $video->move($uploadPath, $fileName);

                // Lưu đường dẫn tương đối
                $videoPaths[] = "uploads/$folder/$fileName";
            }
        }

        return $videoPaths;
    }
}
