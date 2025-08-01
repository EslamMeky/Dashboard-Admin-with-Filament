<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class Category extends Model
{
    use HasFactory;
     protected $fillable=[
            'id',
            'name_ar',
            'name_en',
            'image',
            'created_at',
            'updated_at'
    ];
     public $timestamps = true;

    public function getImageAttribute($val)
    {
        return ($val!=null)? asset('assets/images/category/'.$val):null;
    }

    // protected static function booted()
    // {
    //     static::deleting(function ($category) {
    //     $imagePath = public_path('assets/images/category/' . $category->image);
    //     if (File::exists($imagePath)) {
    //         File::delete($imagePath);
    //         Log::info("Image deleted: " . $imagePath);
    //     } else {
    //         Log::warning("Image file not found: " . $imagePath);
    //     }
    // });
    // }


}
