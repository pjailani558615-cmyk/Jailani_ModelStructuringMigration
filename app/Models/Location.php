<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Location extends Model {
    protected $fillable = ['street_address', 'postal_code', 'city', 'state_province', 'country_id'];
    
    public function country() {
        return $this->belongsTo(Country::class);
    }
    
    public function departments() {
        return $this->hasMany(Department::class);
    }
}

