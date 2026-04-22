<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $filleable = [
        'name',
        'description',
        'price',
        'image',
        'available'
    ];
    
    public function getImageUrlAttribute()
    {
        $basePath = public_path('css/img/store/');
        $baseName = $this->image;
        $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    
        foreach ($extensions as $ext) {
            $filePath = $basePath . $baseName . '.' . $ext;
            if (file_exists($filePath)) {
                return asset('css/img/store/' . $baseName . '.' . $ext);
            }
        }
    
        // Si no encuentra ninguna, devuelve una imagen por defecto
        return asset('css/img/store/default.png');
    }
    
    
    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('available')->withTimestamps();
    }


}
