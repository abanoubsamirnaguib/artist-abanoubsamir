<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class testimonials extends Model
{
    use HasFactory;

    public $guarded = [];
    

    public function getImagePathAttribute()
    {
        // return (asset('uploads/testimonials_images/'. $this->image));
        
        // if(asset('uploads/testimonials_images/'. $this->image))
        // {return (asset('uploads/testimonials_images/'. $this->image));}  
                
        return asset('uploads/testimonials_images/'. $this->image);

        //  return response($rawData, 200)
        //  ->header('ContentType', $file['mimetype'])
        //  ->header('Content-Disposition', "attachment; filename='$filename'");
     

        
        
       

     
    }

}

