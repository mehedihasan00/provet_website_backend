<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

abstract class Controller
{
    public function imageUpload($request, $name, $directory)
    {
        $doUpload = function ($image) use ($directory) {
            $name = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $imageName = $name . '_' . uniqId() . '.' . $extension;
            $image->move($directory, $imageName);

            return $directory . '/' . $imageName;
        };

        if (!empty($name) && $request->hasFile($name)) {
            $file = $request->file($name);
            if (is_array($file) && count($file)) {
                $imagesPath = [];
                foreach ($file as $key => $image) {
                    $imagesPath[] = $doUpload($image);
                }
                return $imagesPath;
            } else {
                return $doUpload($file);
            }
        }

        return false;
    }

    public function fileUpload($request, $name, $directory)
    {
        $doUpload = function ($file) use ($directory) {
            $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileName = $name . '_' . uniqId() . ' .' . $extension;
            $file->move($directory, $fileName);

            return $directory . '/' . $fileName;
        };

        if (!empty($name) && $request->hasFile($name)) {
            $file = $request->file($name);
            if (is_array($file) && count($file)) {
                $filesPath = [];
                foreach ($file as $key => $file) {
                    $filesPath[] = $doUpload($file);
                }
                return $filesPath;
            } else {
                return $doUpload($file);
            }
        }

        return false;
    }

    public function generateSlug($model, $title, $id = null)
    {
        $slug = Str::slug($title);

        $originalSlug = $slug;
        $count = 1;

        while (
            $model::withTrashed()
            ->where('slug', $slug)
                ->when($id, function ($query) use ($id) {
                    return $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}
