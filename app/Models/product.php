<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    use HasFactory;
    protected $fillable=[
        'id',
        'category_id',
        'name_ar',
        'name_en',
        'desc_ar',
        'desc_en',
        'main_price',
        'price_discount',
        'color',
        'size',
        'stock',
        'outOfStock',
        'barcode',
        'image',
        'otherImage',
        'created_at',
        'updated_at'
    ];

    public $timestamps= true;

    public function getImageAttribute($val)
    {
        return ($val != null) ? asset('assets/images/product/'.$val):null;
    }

    public function getOtherImageAttribute($val)
    {
        if ($val != null) {
            $images = json_decode($val, true); // فك تشفير JSON إلى Array
            if (is_array($images)) {
                return array_map(function ($image) {
                    return asset('assets/images/product/' . $image); // تعديل المسار لإضافة المجلد الناقص
                }, $images);
            }
        }
        return [];
    }


    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    protected $casts = [
    'size' => 'array',
    'otherImage' => 'array',
    'color' => 'array',
    ];

    // public function getSizeAttribute($val)
    // {
    //     if (is_array($val)) {
    //         return $val; // إذا كان الحقل بالفعل مصفوفة، قم بإعادته كما هو
    //     }

    //     return ($val != null) ? json_decode($val, true) : [];
    // }

    // public function getColorsAttribute($val)
    // {
    //     if (is_array($val)) {
    //         return $val; // إذا كان الحقل بالفعل مصفوفة، قم بإعادته كما هو
    //     }

    //     return ($val != null) ? json_decode($val, true) : [];
    // }


}
