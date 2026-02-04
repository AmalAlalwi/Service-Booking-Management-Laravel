<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

trait HasProviderImage
{
    /**
     * Get the image attribute with full URL.
     *
     * @param string $value
     * @return string|null
     */
    public function getImageAttribute($value)
    {
        return $value ? Storage::url($value) : null;
    }

    /**
     * Set the image attribute with provider-specific naming.
     *
     * @param string|UploadedFile|null $value
     * @return void
     */
    public function setImageAttribute($value)
    {
        if ($value instanceof UploadedFile) {
            // Generate provider-specific image name
            $providerName = $this->getProviderName();
            $fileName = $this->generateProviderImageName($providerName, $value);
            
            // Store the file with the new name
            $path = $value->storeAs('provider-images', $fileName, 'public');
            $this->attributes['image'] = $path;
        } elseif (is_string($value)) {
            $this->attributes['image'] = $value;
        } else {
            $this->attributes['image'] = null;
        }
    }

    /**
     * Generate a provider-specific image name.
     *
     * @param string $providerName
     * @param UploadedFile $file
     * @return string
     */
    protected function generateProviderImageName($providerName, UploadedFile $file)
    {
        $slug = Str::slug($providerName);
        $timestamp = now()->format('YmdHis');
        $extension = $file->getClientOriginalExtension();
        
        return "{$slug}-{$timestamp}.{$extension}";
    }

    /**
     * Get the provider name for image naming.
     * Override this method in your model to customize the provider name.
     *
     * @return string
     */
    protected function getProviderName()
    {
        // Default implementation - try to get from user relationship
        if (method_exists($this, 'user') && $this->user) {
            return $this->user->first_name . ' ' . $this->user->last_name;
        }
        
        // Fallback to title or a default name
        return $this->title ?? 'provider';
    }

    /**
     * Delete the old image when updating.
     *
     * @param string|UploadedFile|null $newValue
     * @return void
     */
    protected function deleteOldImage($newValue)
    {
        if ($newValue instanceof UploadedFile && $this->getOriginal('image')) {
            $oldPath = str_replace(Storage::url(''), '', $this->getOriginal('image'));
            Storage::disk('public')->delete($oldPath);
        }
    }

    /**
     * Handle image updates.
     *
     * @return void
     */
    protected static function bootHasProviderImage()
    {
        static::updating(function ($model) {
            if ($model->isDirty('image') && request()->hasFile('image')) {
                $model->deleteOldImage(request()->file('image'));
            }
        });

        static::deleting(function ($model) {
            if ($model->image) {
                $path = str_replace(Storage::url(''), '', $model->image);
                Storage::disk('public')->delete($path);
            }
        });
    }

    /**
     * Get image URL or default placeholder.
     *
     * @return string
     */
    public function getImageUrlOrDefault()
    {
        return $this->image ?? asset('images/default-provider.png');
    }
}
